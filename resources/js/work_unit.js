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
            caption: "Work Unit Code",
            dataField: "work_unit_code",
            allowHeaderFiltering: false,
        },
        {
            caption: "Work Unit Name",
            dataField: "work_unit_name",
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
        route("app.work-unit.fetch", {}, true, Ziggy),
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
            work_unit_name: null,
            work_unit_code: null,
        },
        initJob() {
            window.addEventListener("workUnitAction", (event) => {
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
                work_unit_name: null,
                work_unit_code: null,
            };
        },
        async findData(ids) {
            let routeUrl = route(
                "app.work-unit.find",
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
                        this.form.work_unit_name = res.data.data.work_unit_name;
                        this.form.work_unit_code = res.data.data.work_unit_code;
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
                    ? route("app.work-unit.store", {}, true, Ziggy)
                    : type == "store" && this.form.id
                    ? route("app.work-unit.update", {}, true, Ziggy)
                    : route("app.work-unit.delete", {}, true, Ziggy);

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