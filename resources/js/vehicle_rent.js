import { Ziggy } from "./ziggy";
import { route as route } from "ziggy-js";
import axios from "axios";
import moment from "moment";
import { initializeDxDataGrid } from "@js/helpers/DevextremeHelper";
import GlobalComponentsData from "@js/helpers/GlobalComponentsData";
import DateHelper from "./helpers/DateHelper";
import { Terbilang } from "./helpers/TerbilangHelper";
import Alpine from "alpinejs";
import TomSelect from "tom-select";

window.moment = moment;
window.Terbilang = Terbilang;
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
            alignment: "center",
        },
        {
            caption: "Vehicle Company Number",
            dataField: "vehicle_company_number",
            allowHeaderFiltering: false,
            width: "auto",
        },
        {
            caption: "Rent Status",
            dataField: "rent_status",
            allowHeaderFiltering: false,
            width: "auto",
        },
        {
            caption: "Fuel Type",
            dataField: "fuel_type",
            allowHeaderFiltering: false,
            allowExporting: true,
            hidingPriority: 0,
            visible: false,
        },
        {
            caption: "Vehicle Type",
            dataField: "vehicle_type",
            allowHeaderFiltering: false,
            allowExporting: true,
            hidingPriority: 1,
            visible: false,
        },
        {
            caption: "Vehicle Merk",
            dataField: "vehicle_merk",
            allowHeaderFiltering: false,
            allowExporting: true,
            hidingPriority: 2,
            visible: false,
        },
        {
            caption: "Vehicle Model",
            dataField: "vehicle_model",
            allowHeaderFiltering: false,
            allowExporting: true,
            hidingPriority: 3,
            visible: false,
        },
        {
            caption: "Vendor Name",
            dataField: "vendor_name",
            allowHeaderFiltering: false,
        },
        {
            caption: "SPK Number",
            dataField: "spk_number",
            allowHeaderFiltering: false,
            width: 250,
        },
        {
            caption: "Start Contract",
            dataField: "start_rent",
            allowHeaderFiltering: false,
            width: "auto",
            dataType: "date",
            format: "dd MMM yyyy",
            alignment: "center",
        },
        {
            caption: "End Contract",
            dataField: "end_rent",
            allowHeaderFiltering: false,
            width: "auto",
            dataType: "date",
            format: "dd MMM yyyy",
            alignment: "center",
        },
        {
            caption: "Rent Price",
            dataField: "rent_price",
            allowHeaderFiltering: false,
            width: "auto",
            dataType: "number",
            format: "#,##0.##",
            alignment: "right",
        },
        {
            caption: "Note",
            dataField: "note",
            allowHeaderFiltering: false,
            width: 300,
        },
        {
            dataField: "aksi",
            fixedPosition: "right",
            ...GlobalComponentsData.actionColumnDefaultProperties,
            cellTemplate: function (container, options) {
                if (options.value && options.value.length > 0) {
                    let actionList = options.value.filter(
                        (a) => a.action != "detail"
                    );
                    let detailAction = options.value.filter(
                        (a) => a.action == "detail"
                    );

                    let jq = jQuery.noConflict();

                    // Buat container flex agar tombol sejajar
                    let $wrapper = jq("<div>")
                        .addClass("flex items-center gap-2")
                        .appendTo(container);

                    if (detailAction.length > 0) {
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
                                        new CustomEvent("vehicleRentAction", {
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
                            items: actionList,
                            displayExpr: (item) => item && item.name,
                            onButtonClick: (e) => {
                                e.event.stopPropagation();
                            },
                            onItemClick: (e) => {
                                window.dispatchEvent(
                                    new CustomEvent("vehicleRentAction", {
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
        onCellPrepared: function (e) {
            if (e.rowType === "data" && e.column.dataField === "rent_status") {
                let status = e.data.rent_status;
                let bgColor;

                switch (status) {
                    case "Active":
                        bgColor = "#4CAF50"; // Green 
                        break;
                    case "Expired":
                        bgColor = "#F44336"; // Red 
                        break;
                    case "Extended":
                        bgColor = "#FFC107"; // Yellow 
                        break;
                    default:
                        status = "Unknown"
                        bgColor = "#9E9E9E"; // Grey 
                }

                // Hapus konten teks bawaan sel
                e.cellElement.empty();

                const badge = $("<span>").text(status).css({
                    "background-color": bgColor,
                    color: "white",
                    padding: "3px 8px",
                    "border-radius": "12px",
                    "font-size": "12px",
                    "font-weight": "600",
                    display: "inline-block",
                });

                e.cellElement.append(badge);
            }
        },
    };
    window.dxDataGridInstance = initializeDxDataGrid(
        gridContainer,
        route("app.vehicle-rent.fetch", {}, true, Ziggy),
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
            spk_number: null,
            vehicle_id: null,
            location_id: null,
            user_work_unit_id: null,
            start_rent: null,
            end_rent: null,
            rent_price: 0,
            rent_price_formatted: 0,
            rent_status: null,
            note: null,
            previous_id: null,
            files: [],
        },
        detail: {},
        detailId: null,
        tsRentStatus: null,
        tsVehicle: null,
        tsLocation: null,
        tsUserWorkUnit: null,
        tsPreviousId: null,
        dpStartRent: null,
        dpEndRent: null,
        initJob() {
            window.addEventListener("vehicleRentAction", (event) => {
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
                this.tsPreviousId = new TomSelect("#previous_contract_id", {
                    create: false,
                    valueField: "id",
                    labelField: "id",
                    searchField: ["id", "spk_number"],
                    plugins: {
                        dropdown_input: {}, // Tetap bisa mengetik untuk filter lokal
                    },
                    preload: true,
                    highlight: true,
                    render: {
                        option: function (data, escape) {
                            return (
                                '<div class="flex flex-row items-center p-2">' +
                                '<span class="text-base font-semibold text-slate-700">' +
                                escape(data.id) +
                                "</span>" +
                                '<span class="mx-2 text-slate-400">-</span>' +
                                '<span class="text-slate-500">' +
                                escape(data.spk_number) +
                                "</span>" +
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
                                    "app.vehicle-rent.fetch",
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
                this.tsRentStatus = new TomSelect("#rent_status", {
                    create: false,
                    options: [
                        { value: "Active", text: "Active" },
                        { value: "Extended", text: "Extended" },
                        { value: "Expired", text: "Expired" },
                    ],
                    onInitialize: function () {
                        this.control_input.setAttribute("readonly", true);
                    },
                });

                this.tsVehicle = new TomSelect("#vehicle_id", {
                    valueField: "id",
                    labelField: "vehicle_company_number",
                    searchField: [
                        "vehicle_company_number",
                        "license_plate",
                        "vendor_name",
                    ],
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
                                escape(data.license_plate) +
                                "  [ " +
                                escape(data.vehicle_company_number) +
                                " ]</div>" +
                                '<div class="text-slate-500 mt-1"> <i data-tw-merge="" data-lucide="star"></i> ' +
                                escape(data.vehicle_merk) +
                                " - " +
                                escape(data.vehicle_model) +
                                " - " +
                                escape(data.vendor_name) +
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
                                route("app.vehicle.fetch", {}, true, Ziggy),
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

                this.tsLocation = new TomSelect("#location_id", {
                    valueField: "id",
                    labelField: "location",
                    searchField: "location",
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
                                route("app.location.fetch", {}, true, Ziggy),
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

                this.tsUserWorkUnit = new TomSelect("#user_work_unit_id", {
                    valueField: "id",
                    labelField: "work_unit_name",
                    searchField: ["work_unit_name", "work_unit_code"],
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
                                escape(data.work_unit_name) +
                                "</div>" +
                                '<div class="text-slate-500 mt-1"> <i data-tw-merge="" data-lucide="star"></i> ' +
                                escape(data.work_unit_code) +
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
                });
            }

            if (window.Litepicker) {
                this.defaultOptionsLitepicker.dropdowns.minYear = 1990;
                this.defaultOptionsLitepicker.dropdowns.maxYear = moment()
                    .add(20, "years")
                    .year();
                this.dpEndRent = this.initLitepicker(
                    this.defaultOptionsLitepicker,
                    "#end_rent",
                    (startDate, endDate) => {
                        this.form.end_rent = startDate
                            ? startDate.format("YYYY-MM-DD")
                            : null;
                    }
                );
                this.dpStartRent = this.initLitepicker(
                    this.defaultOptionsLitepicker,
                    "#start_rent",
                    (startDate, endDate) => {
                        this.form.start_rent = startDate
                            ? startDate.format("YYYY-MM-DD")
                            : null;
                        this.dpEndRent.setOptions({
                            minDate: startDate ? startDate : null,
                        });
                    }
                );
            }

            // FORCE TO DETAIL
            const params = new URLSearchParams(window.location.search);
            if (params.has("vid")) {
                this.detailId = params.get("vid");

                this.$nextTick(() => {
                    this.findData(this.detailId, true);
                });
            }
        },
        unformatMoney(e) {
            this.form.rent_price = this.form.rent_price_formatted.replace(
                /\./g,
                ""
            );
        },
        resetForm() {
            (this.form = {
                id: null,
                spk_number: null,
                vehicle_id: null,
                location_id: null,
                user_work_unit_id: null,
                start_rent: null,
                end_rent: null,
                rent_price: 0,
                rent_price_formatted: 0,
                rent_status: null,
                note: null,
                files: [],
            }),
                (this.detail = {});
            this.detailId = null;
            this.tsRentStatus.clear();
            this.tsVehicle.clear();
            this.tsLocation.clear();
            this.tsUserWorkUnit.clear();
            this.tsPreviousId.clear();
            this.dpStartRent.clearSelection();
            this.dpEndRent.clearSelection();
        },
        async findData(ids, isDetail = false) {
            let routeUrl = route(
                "app.vehicle-rent.find",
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
                            console.log(this.detail.vehicle.attachment);
                        } else {
                            this.form.id = res.data.data.id;
                            this.form.spk_number = res.data.data.spk_number;
                            this.form.vehicle_id = res.data.data.vehicle_id;
                            this.form.location_id = res.data.data.location_id;
                            this.form.user_work_unit_id =
                                res.data.data.user_work_unit_id;
                            this.form.start_rent = res.data.data.start_rent;
                            this.form.end_rent = res.data.data.end_rent;
                            this.form.rent_price = res.data.data.rent_price;
                            this.form.rent_price_formatted =
                                new Intl.NumberFormat("id-ID", {
                                    style: "decimal",
                                    minimumFractionDigits: 3,
                                }).format(res.data.data.rent_price);
                            this.form.rent_status = res.data.data.rent_status;
                            this.form.previous_id = res.data.data.previous_id;
                            this.form.note = res.data.data.note;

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

                            this.tsRentStatus.setValue(this.form.rent_status);
                            this.tsVehicle.setValue(this.form.vehicle_id);
                            this.tsLocation.setValue(this.form.location_id);
                            this.tsPreviousId.setValue(this.form.previous_id);
                            this.tsUserWorkUnit.setValue(
                                this.form.user_work_unit_id
                            );
                            this.dpStartRent.setDate(this.form.start_rent);
                            this.dpEndRent.setDate(this.form.end_rent);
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
                    ? route("app.vehicle-rent.store", {}, true, Ziggy)
                    : type == "store" && this.form.id
                    ? route("app.vehicle-rent.update", {}, true, Ziggy)
                    : route("app.vehicle-rent.delete", {}, true, Ziggy);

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
