import { Ziggy } from "./ziggy";
import { route as route } from "ziggy-js";
import axios from "axios";
import { devExtremeLoadPanel } from "@js/helpers/DevextremeHelper";
import GlobalComponentsData from "@js/helpers/GlobalComponentsData";
import { Alpine } from "alpinejs";

window.dxDataGridInstance = null;
window.isExporting = false;
window.loadPanel1 = null;
window.loadPanel2 = null;
let gridContainer = "gridContainer";

if ($.fn.dxDataGrid) {
    window.loadPanel1 = devExtremeLoadPanel(
        "#customLoadingPanel1",
        "#customLoadingPanelTarget1"
    );
    window.loadPanel2 = devExtremeLoadPanel(
        "#customLoadingPanel2",
        "#customLoadingPanelTarget2"
    );
}

document.addEventListener("alpine:init", () => {
    Alpine.store("globalComponent", {});
    Alpine.data("appData", () => ({
        ...GlobalComponentsData,
        form: {
            id: null,
            name: null,
            description: null,
        },
        selectedRole: null,
        dsRoleRaw: [],
        dsRole: [],
        dsPermissionRaw: [],
        dsPermission: [],
        dsRolePermission: [],
        validatorFormHeader: null,
        initJob() {
            window.addEventListener("userAction", (event) => {
                let item = event.detail;
                if (item.action == "delete") {
                    this.deleteData(item.id);
                } else {
                    this.findData(item.id);
                }
            });
            this.validatorFormHeader = new Pristine(this.$refs.formData, {
                classTo: "input-form",
                errorClass: "has-error",
                errorTextParent: "input-form",
                errorTextClass: "text-danger mt-2",
            });
            this.$nextTick(() => {
                this.fetchRoleAndPermission();
            });
        },
        resetForm() {
            this.form = {
                id: null,
                name: null,
                description: null,
                permission: [],
            };
        },
        filterRole(event) {
            let query = event.target.value.trim();
            if (!query) {
                this.dsRole = [...this.dsRoleRaw];
            } else {
                this.dsRole = this.dsRole.filter(
                    (v) =>
                        v.name?.includes(query) ||
                        v.description?.includes(query)
                );
            }
        },
        filterPermission(event) {
            let query = event.target.value.trim();
            if (!query) {
                this.dsPermission = this.dsPermissionRaw.map((group) => ({
                    ...group,
                    permissions: [...group.permissions],
                }));
            } else {
                let raw = this.dsPermissionRaw.map((group) => ({
                    ...group,
                    permissions: [...group.permissions],
                }));
                this.dsPermission = raw.filter(
                    (v) =>
                        v.group?.includes(query) ||
                        v.permissions.filter(
                            (p) =>
                                p.name?.includes(query) ||
                                p.description?.includes(query)
                        ).length > 0
                );
                this.dsPermission = this.dsPermission.map((v) => {
                    v.permissions = v.permissions.filter(
                        (p) =>
                            p.name?.includes(query) ||
                            p.description?.includes(query)
                    );
                    return v;
                });
            }
        },
        assignPermission(event, permissionId) {
            let target = event.currentTarget;

            if (!target.checked) {
                let indexPermission =
                    this.selectedRole.permission.indexOf(permissionId);
                if (indexPermission > -1) {
                    this.selectedRole.permission.splice(indexPermission, 1);
                }
            } else {
                if (!this.selectedRole.permission.includes(permissionId)) {
                    this.selectedRole.permission.push(permissionId);
                }
            }
        },
        isHasPermission(permissionId) {
            return this.selectedRole?.permission.includes(permissionId);
        },
        showLoadPanel(pos = "all") {
            if (pos === "all") {
                window.loadPanel1.show();
                window.loadPanel2.show();
            } else if (pos === "1") {
                window.loadPanel1.show();
            } else if (pos === "2") {
                window.loadPanel2.show();
            }
        },
        hideLoadPanel(pos = "all") {
            if (pos === "all") {
                window.loadPanel1.hide();
                window.loadPanel2.hide();
            } else if (pos === "1") {
                window.loadPanel1.hide();
            } else if (pos === "2") {
                window.loadPanel2.hide();
            }
        },
        async fetchRoleAndPermission() {
            this.showLoadPanel("all");
            let vm = this;
            let routeUrl = route("app.role.permission.fetch", {}, true, Ziggy);

            this.isSave = true;
            await axios
                .post(
                    routeUrl,
                    {},
                    {
                        headers: this.axiosHeaders,
                        timeout: 60000,
                    }
                )
                .then((res) => {
                    this.isSave = false;
                    if (res.data) {
                        this.dsRoleRaw = res.data.data.role;
                        this.dsPermissionRaw = res.data.data.permission;
                        this.dsRole = this.dsRoleRaw;
                        this.dsPermission = this.dsPermissionRaw;
                        this.resetForm();
                    }
                    this.hideLoadPanel("all");
                })
                .catch((error) => {
                    this.hideLoadPanel("all");
                    console.log(error);
                    this.isSave = false;
                    this.notify(
                        "error",
                        error.response
                            ? this.translateError(
                                  error.status,
                                  error.response.data
                              )
                            : "Whoops... Something went wrong."
                    );
                });
        },
        async findPermission(ids) {
            this.showLoadPanel("2");

            let routeUrl = route(
                "app.role.permission.find",
                { id: ids },
                true,
                Ziggy
            );

            await axios
                .get(routeUrl, {
                    headers: this.axiosHeaders,
                    timeout: 60000,
                })
                .then((res) => {
                    this.resetForm();
                    if (res.data) {
                        this.selectedRole = res.data.data;
                    }
                    this.hideLoadPanel("2");
                })
                .catch((error) => {
                    this.hideLoadPanel("2");

                    this.notify(
                        "error",
                        error.response
                            ? this.translateError(
                                  error.status,
                                  error.response.data
                              )
                            : "Whoops... Something went wrong."
                    );
                });
        },
        async editData() {
            this.resetForm();
            this.form.id = this.selectedRole.role.id;
            this.form.name = this.selectedRole.role.name;
            this.form.description = this.selectedRole.role.description;
            this.showModal("#roleModal");
        },
        async submitForm(e, type, ids = null) {
            this.showLoadPanel("all");

            let routeUrl =
                type == "store" && !this.form.id
                    ? route("app.role.store", {}, true, Ziggy)
                    : type == "store" && this.form.id
                    ? route("app.role.update", {}, true, Ziggy)
                    : route("app.role.delete", {}, true, Ziggy);

            let formData =
                type == "store" || type == "update" ? this.form : ids;

            if (
                (type === "store" || type === "update") &&
                !this.validatorFormHeader.validate()
            ) {
                return;
            }

            this.isSave = true;
            await axios
                .post(routeUrl, formData, {
                    headers: this.axiosHeaders,
                    timeout: 60000,
                })
                .then((res) => {
                    this.hideLoadPanel("all");
                    this.isSave = false;
                    this.notify("success", res.data.message);
                    this.closeModal("#roleModal");
                    this.resetForm();
                    this.fetchRoleAndPermission();
                    this.selectedRole = null;
                })
                .catch((error) => {
                    this.hideLoadPanel("all");
                    this.isSave = false;
                    this.notify(
                        "error",
                        error.response
                            ? this.translateError(
                                  error.status,
                                  error.response.data
                              )
                            : "Whoops... Something went wrong."
                    );
                });
        },
        async syncPermission() {
            this.showLoadPanel("all");

            let routeUrl = route("app.role.assign-permission", {}, true, Ziggy);

            let formData = {
                ...this.selectedRole,
                id: this.selectedRole.role.id,
            };

            this.isSave = true;
            await axios
                .post(routeUrl, formData, {
                    headers: this.axiosHeaders,
                    timeout: 60000,
                })
                .then((res) => {
                    this.hideLoadPanel("all");
                    this.isSave = false;
                    this.notify("success", res.data.message);
                    this.resetForm();
                    this.fetchRoleAndPermission();
                    this.selectedRole = null;
                })
                .catch((error) => {
                    this.hideLoadPanel("all");

                    this.isSave = false;
                    this.notify(
                        "error",
                        error.response
                            ? this.translateError(
                                  error.status,
                                  error.response.data
                              )
                            : "Whoops... Something went wrong."
                    );
                });
        },
        async deleteData(ids) {
            let id = { id: !ids ? this.selectedData : ids };
            await this.confirmDelete(() => this.submitForm(null, "delete", id));
        },
    }));
});

Alpine.start(); 