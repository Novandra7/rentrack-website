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

if ($.fn.dxDataGrid && $.fn.dxSelectBox) {
    let columns = [
        {
            caption: "Vehicle Merk",
            dataField: "vehicle_merk",
            allowHeaderFiltering: false,
        },
        {
            caption: "Vehicle Model",
            dataField: "vehicle_model",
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
                                new CustomEvent("vehicleModelAction", {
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
        exportFileName: "Vehicle Model",
        grouping: {
            autoExpandAll: true,
        },
    };
    window.dxDataGridInstance = initializeDxDataGrid(
        gridContainer,
        route("app.vehicle-model.fetch", {}, true, Ziggy),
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
            vehicle_merk_id: null,
            vehicle_model: null,
        },
        tsVehicleMerk: null,
        merkList: [],
        initJob() {
            window.addEventListener("vehicleModelAction", (event) => {
                let item = event.detail;
                if (item.action == "delete") {
                    this.deleteData(item.id);
                } else {
                    this.findData(item.id);
                }
            });

            if (window.TomSelect) {
                this.tsVehicleMerk = new TomSelect("#vehicle_merk_id", {
                    valueField: "id",
                    labelField: "vehicle_merk",
                    searchField: "vehicle_merk",
                    preload: true, // Preload semua data saat pertama kali dimuat
                    highlight: true,
                    plugins: {
                        dropdown_input: {}, // Tetap bisa mengetik untuk filter lokal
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
                                route(
                                    "app.vehicle-merk.fetch",
                                    {},
                                    true,
                                    Ziggy
                                ),
                                {},
                                {
                                    headers: this.axiosHeaders,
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
                });
            }
        },
        resetForm() {
            this.form = {
                id: null,
                vehicle_model: null,
                vehicle_model_detail: null,
            };
            this.tsVehicleMerk.clear();
        },
        async findData(ids) {
            let routeUrl = route(
                "app.vehicle-model.find",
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
                        this.form.vehicle_merk_id =
                            res.data.data.vehicle_merk_id;
                        this.form.vehicle_model = res.data.data.vehicle_model;

                        this.tsVehicleMerk.setValue(this.form.vehicle_merk_id);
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
                    ? route("app.vehicle-model.store", {}, true, Ziggy)
                    : type == "store" && this.form.id
                    ? route("app.vehicle-model.update", {}, true, Ziggy)
                    : route("app.vehicle-model.delete", {}, true, Ziggy);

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