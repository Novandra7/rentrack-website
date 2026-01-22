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
            caption: "Fuel Type",
            dataField: "fuel_type",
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
                                new CustomEvent("fuelTypeAction", {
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
        exportFileName: "Fuel Type",
        grouping: {
            autoExpandAll: true,
        },
    };
    window.dxDataGridInstance = initializeDxDataGrid(
        gridContainer,
        route("app.fuel-type.fetch", {}, true, Ziggy),
        "id",
        columns,
        additionalOptions
    );
} else {
    console.log("error")
}


document.addEventListener("alpine:init", () => {
    Alpine.store("globalComponent", {});
    Alpine.data("appData", () => ({
        ...GlobalComponentsData,
        form: {
            id: null,
            fuel_type: null,
        },
        initJob() {
            window.addEventListener("fuelTypeAction", (event) => {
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
                fuel_type: null,
            };
        },
        async findData(ids) {
            let routeUrl = route(
                "app.fuel-type.find",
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
                        this.form.fuel_type = res.data.data.fuel_type;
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
            window.dxDataGridInstance.beginCustomLoading();
            let routeUrl =
                type == "store" && !this.form.id
                    ? route("app.fuel-type.store", {}, true, Ziggy)
                    : type == "store" && this.form.id
                    ? route("app.fuel-type.update", {}, true, Ziggy)
                    : route("app.fuel-type.delete", {}, true, Ziggy);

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
