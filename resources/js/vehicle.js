import { Ziggy } from "./ziggy";
import { route as route } from "ziggy-js";
import axios from "axios";
import { initializeDxDataGrid } from "@js/helpers/DevextremeHelper";
import GlobalComponentsData from "@js/helpers/GlobalComponentsData";
import DateHelper from "./helpers/DateHelper";
import Alpine from "alpinejs";

window.DateHelper = DateHelper;
window.dxDataGridInstance = null;
window.isExporting = false;
let gridContainer = "gridContainer";

if ($.fn.dxDataGrid) {
    let columns = [
        {
            caption: "License Plate",
            dataField: "license_plate",
            allowHeaderFiltering: false,
        },
        {
            caption: "Manucfacture Year",
            dataField: "manufacture_year",
            allowHeaderFiltering: false,
        },
        {
            caption: "Vehicle Company Number",
            dataField: "vehicle_company_number",
            allowHeaderFiltering: false,
        },
        {
            caption: "Fuel Type",
            dataField: "fuel_type",
            allowHeaderFiltering: false,
            groupIndex: 0,
        },
        {
            caption: "Vehicle Type",
            dataField: "vehicle_type",
            allowHeaderFiltering: false,
        },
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
            caption: "Vendor Name",
            dataField: "vendor_name",
            allowHeaderFiltering: false,
            width: 400,
        },
        {
            dataField: "aksi",
            fixedPosition: "right",
            ...GlobalComponentsData.actionColumnDefaultProperties,
            cellTemplate: function (container, options) {
                if (options.value && options.value.length > 0) {
                    let detailAction = options.value.filter(
                        (a) => a.action == "detail"
                    );

                    let jq = jQuery.noConflict();

                    // Buat container flex agar tombol sejajar
                    let $wrapper = jq("<div>")
                        .addClass("flex items-center gap-2")
                        .appendTo(container);

                    if (detailAction.length > 0) {
                        // Tombol eye (view)
                        jq("<div>")
                            .appendTo($wrapper)
                            .dxButton({
                                focusStateEnabled: false,
                                hoverStateEnabled: false,
                                type: "default",
                                stylingMode: "text",
                                icon: '<svg data-v-14c8c335="" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-eye lucide-icon customizable"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"></path><circle cx="12" cy="12" r="3"></circle></svg>',
                                onClick: (e) => {
                                    e.event.stopPropagation();
                                    window.dispatchEvent(
                                        new CustomEvent("vehicleAction", {
                                            detail: detailAction[0],
                                        })
                                    );
                                },
                            });
                    }

                    jq("<div>")
                        .appendTo($wrapper)
                        .dxDropDownButton({
                            ...GlobalComponentsData.dxDropDownButtonActionDefaultProperties,
                            icon: '<svg data-v-14c8c335="" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-ellipsis-vertical lucide-icon customizable"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg>',
                            items: options.value,
                            displayExpr: (item) => item && item.name,
                            onButtonClick: (e) => {
                                e.event.stopPropagation();
                            },
                            onItemClick: (e) => {
                                window.dispatchEvent(
                                    new CustomEvent("vehicleAction", {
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
        exportFileName: "Vehicle Rent",
        grouping: {
            autoExpandAll: true,
        },
    };
    window.dxDataGridInstance = initializeDxDataGrid(
        gridContainer,
        route("app.vehicle.fetch", {}, true, Ziggy),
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
            fuel_type_id: null,
            vehicle_type_id: null,
            vehicle_model_id: null,
            vendor_id: null,
            manufacture_year: null,
            license_plate: null,
            vehicle_company_number: null,
            files: [],
        },
        tsFuelType: null,
        tsVehicleType: null,
        tsVehicleModel: null,
        tsVendor: null,
        initJob() {
            window.addEventListener("vehicleAction", (event) => {
                let item = event.detail;
                if (item.action == "delete") {
                    this.deleteData(item.id);
                } else if (item.action == "detail") {
                    this.findData(item.id, true);
                } else {
                    this.findData(item.id);
                }
            });

            if (window.TomSelect) {
                this.tsFuelType = new TomSelect("#fuel_type_id", {
                    valueField: "id",
                    labelField: "fuel_type",
                    searchField: "fuel_type",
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
                                route("app.fuel-type.fetch", {}, true, Ziggy),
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
                });

                this.tsVehicleType = new TomSelect("#vehicle_type_id", {
                    valueField: "id",
                    labelField: "vehicle_type",
                    searchField: "vehicle_type",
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
                                    "app.vehicle-type.fetch",
                                    {},
                                    true,
                                    Ziggy
                                ),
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
                });

                this.tsVehicleModel = new TomSelect("#vehicle_model_id", {
                    valueField: "id",
                    labelField: "vehicle_model",
                    searchField: ["vehicle_model", "vehicle_merk"],
                    preload: true, // Preload semua data saat pertama kali dimuat
                    highlight: true,
                    plugins: {
                        dropdown_input: {}, // Tetap bisa mengetik untuk filter lokal
                    },
                    render: {
                        option: function (data, escape) {
                            return (
                                '<div class="flex flex-col">' +
                                '<div class="text-base font-medium">' +
                                escape(data.vehicle_model) +
                                "</div>" +
                                '<div class="text-slate-500 mt-1"> <i data-tw-merge="" data-lucide="star"></i> ' +
                                escape(data.vehicle_merk) +
                                "</div>" +
                                "</div>"
                            );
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
                                route(
                                    "app.vehicle-model.fetch",
                                    {},
                                    true,
                                    Ziggy
                                ),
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
                });

                this.tsVendor = new TomSelect("#vendor_id", {
                    valueField: "id",
                    labelField: "vendor_name",
                    searchField: "vendor_name",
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
                                route("app.vendor.fetch", {}, true, Ziggy),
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
                });
            }
        },
        resetForm() {
            this.form = {
                id: null,
                fuel_type_id: null,
                vehicle_type_id: null,
                vehicle_model_id: null,
                vendor_id: null,
                manufacture_year: null,
                license_plate: null,
                vehicle_company_number: null,
                files: [],
            };
            this.tsFuelType.clear();
            this.tsVehicleType.clear();
            this.tsVehicleModel.clear();
            this.tsVendor.clear();
        },
        async findData(ids, isDetail = false) {
            let routeUrl = route(
                "app.vehicle.find",
                { id: ids, q: isDetail ? "detail" : "" },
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
                        if (isDetail) {
                            let data = res.data.data;
                            this.detail = { ...data };
                        } else {
                            this.form.id = res.data.data.id;
                            this.form.fuel_type_id = res.data.data.fuel_type_id;
                            this.form.vehicle_type_id =
                                res.data.data.vehicle_type_id;
                            this.form.vehicle_model_id =
                                res.data.data.vehicle_model_id;
                            this.form.vendor_id = res.data.data.vendor_id;
                            this.form.manufacture_year =
                                res.data.data.manufacture_year;
                            this.form.license_plate =
                                res.data.data.license_plate;
                            this.form.vehicle_company_number =
                                res.data.data.vehicle_company_number;

                            this.form.files = res.data.data.attachment.map(
                                (item) => {
                                    return {
                                        id: item.id,
                                        file: null,
                                        name: item.file_name,
                                        url: !item.is_external
                                            ? `${window.location.origin}/filehub/${item.file_path}`
                                            : item.url_external,
                                        type: item.mime_type,
                                        isExternal: item.is_external,
                                        description: item.description,
                                    };
                                }
                            );

                            this.tsFuelType.setValue(this.form.fuel_type_id);
                            this.tsVehicleType.setValue(
                                this.form.vehicle_type_id
                            );
                            this.tsVehicleModel.setValue(
                                this.form.vehicle_model_id
                            );
                            this.tsVendor.setValue(this.form.vendor_id);
                        }
                    }
                    this.toggleView(isDetail ? "detail" : "form");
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
                    ? route("app.vehicle.store", {}, true, Ziggy)
                    : type == "store" && this.form.id
                    ? route("app.vehicle.update", {}, true, Ziggy)
                    : route("app.vehicle.delete", {}, true, Ziggy);

            // let formData = type == 'store' || type == 'update' ? this.form : ids;
            let formData = null;
            if (type === "store" || type === "update") {
                formData = new FormData();
                for (let key in this.form) {
                    if (key !== "files") {
                        formData.append(key, this.form[key]);
                    }
                }

                this.form.files.forEach((item, index) => {
                    formData.append(
                        `attachment[${index}][id]`,
                        item.id ? item.id : ""
                    );
                    formData.append(
                        `attachment[${index}][file]`,
                        item.file ? item.file : ""
                    );
                    formData.append(
                        `attachment[${index}][description]`,
                        item.description ? item.description : ""
                    );
                    formData.append(
                        `attachment[${index}][is_external]`,
                        item.isExternal ? 1 : 0
                    );
                    formData.append(
                        `attachment[${index}][url_external]`,
                        item.isExternal ? item.url : ""
                    );
                    formData.append(
                        `attachment[${index}][deleted_at]`,
                        item.deletedAt ? item.deletedAt : ""
                    );
                });
            } else {
                formData = ids;
            }

            if (
                (type === "store" || type === "update") &&
                !this.validateForm(this.$refs.formData)
            ) {
                return;
            }

            this.isSave = true;
            await axios
                .post(routeUrl, formData, {
                    headers: {
                        ...Object.fromEntries(
                            Object.entries(this.axiosHeaders).filter(
                                ([key, value]) => key !== "Content-Type"
                            )
                        ),
                        "Content-Type": "multipart/form-data",
                    },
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
