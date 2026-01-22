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
            caption: "Vendor Name",
            dataField: "vendor_name",
            allowHeaderFiltering: false,
        },
        {
            caption: "Vendor Phone",
            dataField: "vendor_phone",
            allowHeaderFiltering: false,
        },
        {
            caption: "Vendor Email",
            dataField: "vendor_email",
            allowHeaderFiltering: false,
        },
        {
            caption: "Vendor Address",
            dataField: "vendor_address",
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
                                new CustomEvent("vendorAction", {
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
        exportFileName: "Vendor",
        grouping: {
            autoExpandAll: true,
        },
    };
    window.dxDataGridInstance = initializeDxDataGrid(
        gridContainer,
        route("app.vendor.fetch", {}, true, Ziggy),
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
            vendor_name: null,
            vendor_address: null,
            vendor_phone: null,
            vendor_email: null,
        },
        initJob() {
            window.addEventListener("vendorAction", (event) => {
                let item = event.detail;
                if (item.action == "delete") {
                    this.deleteData(item.id);
                } else {
                    this.findData(item.id);
                }
            });
        },
        resetForm() {
            this.form = {
                id: null,
                vendor_name: null,
                vendor_address: null,
                vendor_phone: null,
                vendor_email: null,
            };
        },
        async findData(ids) {
            let routeUrl = route("app.vendor.find", { id: ids }, true, Ziggy);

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
                        this.form.vendor_name = res.data.data.vendor_name;
                        this.form.vendor_address = res.data.data.vendor_address;
                        this.form.vendor_phone = res.data.data.vendor_phone;
                        this.form.vendor_email = res.data.data.vendor_email;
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
                    ? route("app.vendor.store", {}, true, Ziggy)
                    : type == "store" && this.form.id
                    ? route("app.vendor.update", {}, true, Ziggy)
                    : route("app.vendor.delete", {}, true, Ziggy);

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