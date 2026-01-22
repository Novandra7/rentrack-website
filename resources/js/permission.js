import { Ziggy } from "./ziggy";
import { route as route } from "ziggy-js";
import axios from "axios";
import { initializeDxDataGrid } from "@js/helpers/DevextremeHelper";
import GlobalComponentsData from "@js/helpers/GlobalComponentsData";
import { Alpine } from "alpinejs";

window.dxDataGridInstance = null;
window.isExporting = false;
let gridContainer = "gridContainer";

if ($.fn.dxDataGrid) {
    let columns = [
        {
            groupIndex: 0,
            caption: "Group",
            dataField: "group",
            allowHeaderFiltering: false,
        },
        {
            caption: "Permission Name",
            dataField: "name",
            allowHeaderFiltering: false,
        },
        {
            caption: "Description",
            dataField: "description",
            allowHeaderFiltering: false,
        },
        {
            dataField: "aksi",
            fixedPosition: "right",
            ...GlobalComponentsData.actionColumnDefaultProperties,
            cellTemplate: function (container, options) {
                if (options.value && options.value.length > 0) {
                    let jq = jQuery.noConflict();
                    jq(container).dxDropDownButton({
                        ...GlobalComponentsData.dxDropDownButtonActionDefaultProperties,
                        items: options.value,
                        displayExpr: (item) => item && item.name,
                        onButtonClick: (e) => {
                            e.event.stopPropagation();
                        },
                        onItemClick: (e) => {
                            window.dispatchEvent(
                                new CustomEvent("tableAction", {
                                    detail: e.itemData,
                                })
                            );
                        },
                    });
                }
            },
        },
    ];
    let additionalOptions = {
        exportFileName: "Data Permission",
        grouping: {
            autoExpandAll: true,
        },
    };
    window.dxDataGridInstance = initializeDxDataGrid(
        gridContainer,
        route("app.permission.fetch", {}, true, Ziggy),
        "id",
        columns,
        additionalOptions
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
            group: null,
        },
        tsGroupPermission: null,
        initJob() {
            window.addEventListener("tableAction", (event) => {
                let item = event.detail;
                if (item.action == "delete") {
                    this.deleteData(item.id);
                } else {
                    this.findData(item.id);
                }
            });

            if (window.TomSelect) {
                this.tsGroupPermission = new TomSelect("#groupPermission", {
                    create: false,
                    sortField: { field: "text", direction: "asc" },
                });
            }
        },
        formatPermissionName(event) {
            this.form.name = event.target.value
                .replace(/\s+/g, "-") // Ganti 1+ spasi dengan dash
                .toUpperCase(); // Konversi ke uppercase
        },
        resetForm() {
            this.form = {
                id: null,
                name: null,
                description: null,
                group: null,
            };

            this.tsGroupPermission.clear();
        },
        async findData(ids) {
            let routeUrl = route(
                "app.permission.find",
                { id: ids },
                true,
                Ziggy
            );

            this.isSave = true;
            await axios
                .get(routeUrl, {
                    headers: this.axiosHeaders,
                    timeout: 60000,
                })
                .then((res) => {
                    this.isSave = false;
                    this.resetForm();
                    if (res.data) {
                        this.form.id = res.data.data.id;
                        this.form.name = res.data.data.name;
                        this.form.description = res.data.data.description;
                        this.form.group = res.data.data.group;
                        this.tsGroupPermission.setValue(this.form.group);
                    }
                    this.toggleView("form");
                })
                .catch((error) => {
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
        async submitForm(e, type, ids = null) {
            let routeUrl =
                type == "store" && !this.form.id
                    ? route("app.permission.store", {}, true, Ziggy)
                    : type == "store" && this.form.id
                    ? route("app.permission.update", {}, true, Ziggy)
                    : route("app.permission.delete", {}, true, Ziggy);

            let formData =
                type == "store" || type == "update" ? this.form : ids;

            if (
                (type === "store" || type === "update") &&
                !this.validateForm(this.$refs.formData)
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
                    this.isSave = false;
                    this.notify("success", res.data.message);
                    if (this.form.id && type == "store") {
                        this.toggleView("list");
                        return;
                    }
                    window.dxDataGridInstance.clearSelection();
                    window.dxDataGridInstance.refresh();
                    this.resetForm();
                })
                .catch((error) => {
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