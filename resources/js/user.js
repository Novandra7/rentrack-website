import { Ziggy } from "./ziggy";
import { route as route } from "ziggy-js";
import axios from "axios";
import { initializeDxDataGrid } from "@js/helpers/DevextremeHelper";
import GlobalComponentsData from "@js/helpers/GlobalComponentsData";
import DateHelper from "./helpers/DateHelper";
import { Alpine } from "alpinejs";

window.DateHelper = DateHelper;
window.dxDataGridInstance = null;
window.isExporting = false;
let gridContainer = "gridContainer";

if ($.fn.dxDataGrid) {
    let columns = [
        {
            caption: "Name",
            dataField: "name",
            allowHeaderFiltering: false,
        },
        {
            caption: "Username",
            dataField: "username",
            allowHeaderFiltering: false,
        },
        {
            caption: "Work Unit",
            dataField: "workunit.work_unit_name",
            allowHeaderFiltering: false,
        },
        {
            caption: "Role",
            dataField: "roles",
            allowHeaderFiltering: false,
            allowFiltering: false,
            cssClass: "aksi-header-filter",
            cellTemplate: function (container, options) {
                const jq = jQuery.noConflict();
                const role = Array.isArray(options.value) ? options.value : [];
                const template = [];

                // Tampilkan satu nama pertama seperti biasa
                role.slice(0, 1).forEach((item) => {
                    template.push(
                        jq(`
                            <span class="text-xs px-2 py-0.5 border border-slate-300 rounded bg-slate-100 text-slate-600">
                                ${item.name}
                            </span>
                        `)
                    );
                });

                // Kalau lebih dari satu, cukup tampilkan "+N" tanpa tooltip
                if (role.length > 1) {
                    let more = jq(`
                        <span class="text-xs px-2 py-0.5 border border-slate-300 rounded bg-slate-100 text-slate-600">
                            +${role.length - 1}
                        </span>
                    `);
                    more.on("click", function (e) {
                        e.stopPropagation();
                        // vm.showMorePersonil(role);
                    });
                    template.push(more);
                }

                // Gabungkan dan append ke container
                jq("<div>")
                    .addClass("flex items-center gap-2 flex-wrap")
                    .append(template)
                    .appendTo(container);
            },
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
                                new CustomEvent("workUnitAction", {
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
        exportFileName: "Work Unit",
        grouping: {
            autoExpandAll: true,
        },
    };
    window.dxDataGridInstance = initializeDxDataGrid(
        gridContainer,
        route("app.user.fetch", {}, true, Ziggy),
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
            username: null,
            password: null,
            email: null,
            role_id: [],
            work_unit_id: null,
        },
        showPass: false,
        tsWorkUnit: null,
        tsRole: null,
        initJob() {
            window.addEventListener("workUnitAction", (event) => {
                let item = event.detail;
                if (item.action == "delete") {
                    this.deleteData(item.id);
                } else {
                    this.findData(item.id);
                }
            });

            if (window.TomSelect) {
                let vm = this;

                this.tsRole = new TomSelect("#role_id", {
                    valueField: "id",
                    labelField: "name",
                    searchField: ["name"],
                    preload: true, // Preload semua data saat pertama kali dimuat
                    highlight: true,
                    plugins: {
                        dropdown_input: {}, // Tetap bisa mengetik untuk filter lokal
                        clear_button: {}, // Clear button
                    },
                    render: {
                        option: function (item, escape) {
                            return `
                              <div class="ts__item flex flex-col items-start">
                                <div class="font-medium">${escape(
                                    item.name
                                )}</div>
                              </div>
                            `;
                        },
                        item: function (item, escape) {
                            return `
                              <div class="ts__item flex items-center">
                                <span class="font-medium">${escape(
                                    item.name
                                )}</span>
                              </div>
                            `;
                        },
                    },
                    load: function (query, callback) {
                        let self = this;

                        // block request jika sudah ada data
                        if (Object.keys(self.options).length > 0) {
                            callback();
                            return;
                        }

                        axios
                            .post(
                                route("app.role.fetch", {}, true, Ziggy),
                                {},
                                {
                                    headers: {
                                        Authorization: "Bearer ",
                                        "Content-Type": "application/json",
                                        "X-CSRF-TOKEN": document
                                            .querySelector(
                                                'meta[name="csrf-token"]'
                                            )
                                            .getAttribute("content"),
                                    },
                                    timeout: 60000,
                                }
                            )
                            .then((res) => {
                                callback(res.data.data.data);
                            })
                            .catch((error) => {
                                console.error("Error mengambil data:", error);
                                callback([]);
                            });
                    },
                    onChange: function (values) {
                        vm.form.role_id = values;
                    },
                });

                this.tsWorkUnit = new TomSelect("#work_unit_id", {
                    valueField: "id",
                    labelField: "work_unit_name",
                    searchField: ["work_unit_code", "work_unit_name"],
                    preload: true, // Preload semua data saat pertama kali dimuat
                    highlight: true,
                    plugins: {
                        dropdown_input: {}, // Tetap bisa mengetik untuk filter lokal
                        clear_button: {},
                    },
                    render: {
                        option: function (item, escape) {
                            return `
                              <div class="ts__item flex flex-col items-start">
                                <div class="font-medium">${escape(
                                    item.work_unit_name
                                )}</div>
                              </div>
                            `;
                        },
                        item: function (item, escape) {
                            return `
                              <div class="ts__item flex items-center">
                                <span class="font-medium">${escape(
                                    item.work_unit_name
                                )}</span>
                                <span class="ml-1 text-xs text-gray-400">(${escape(
                                    item.work_unit_code
                                )})</span>
                              </div>
                            `;
                        },
                    },
                    load: function (query, callback) {
                        let self = this;

                        // block request jika sudah ada data
                        if (Object.keys(self.options).length > 0) {
                            callback();
                            return;
                        }

                        axios
                            .post(
                                route("app.work-unit.fetch", {}, true, Ziggy),
                                {},
                                {
                                    headers: {
                                        Authorization: "Bearer ",
                                        "Content-Type": "application/json",
                                        "X-CSRF-TOKEN": document
                                            .querySelector(
                                                'meta[name="csrf-token"]'
                                            )
                                            .getAttribute("content"),
                                    },
                                    timeout: 60000,
                                }
                            )
                            .then((res) => {
                                callback(res.data.data.data);
                            })
                            .catch((error) => {
                                console.error("Error mengambil data:", error);
                                callback([]);
                            });
                    },
                    onItemAdd(value) {
                        vm.form.work_unit_id = value;
                    },
                });
            }
        },
        resetForm() {
            this.form = {
                id: null,
                name: null,
                username: null,
                password: null,
                email: null,
                role_id: [],
                work_unit_id: null,
            };

            this.tsRole.clear();
            this.tsWorkUnit.clear();
        },
        async findData(ids) {
            let routeUrl = route("app.user.find", { id: ids }, true, Ziggy);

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
                        this.form.username = res.data.data.username;
                        this.form.email = res.data.data.email;
                        this.form.role_id = res.data.data.role_id;
                        this.form.work_unit_id = res.data.data.work_unit_id;

                        this.tsRole.setValue(this.form.role_id);
                        this.tsWorkUnit.setValue(this.form.work_unit_id);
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
                    ? route("app.user.store", {}, true, Ziggy)
                    : type == "store" && this.form.id
                    ? route("app.user.update", {}, true, Ziggy)
                    : route("app.user.delete", {}, true, Ziggy);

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
                    window.dxDataGridInstance.refresh();
                    if (this.form.id) {
                        this.toggleView("list");
                    }
                    this.notify("success", res.data.message);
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