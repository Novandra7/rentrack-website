import moment from "moment";
import axios from "axios";
import { Ziggy } from "./../ziggy";
import { route as route } from "ziggy-js";

function initializeDxDataGrid(
    gridSelector,
    fetchUrl,
    keyField = "id",
    columns = [],
    additionalOptions = {}
) {
    window.jsPDF = window.jspdf.jsPDF;
    const dsDataGrid = new DevExpress.data.CustomStore({
        key: keyField,
        load: function (loadOptions) {
            return new Promise((resolve, reject) => {
                const args = {
                    _token: document
                        .querySelector("#token")
                        .getAttribute("content"),
                    orderby: loadOptions.sort
                        ? JSON.stringify(loadOptions.sort)
                        : undefined,
                    filter:
                        loadOptions.filter !== "undefined"
                            ? JSON.stringify(loadOptions.filter)
                            : undefined,
                    ...(!window.isExporting && {
                        skip: loadOptions.skip || 0,
                        take: loadOptions.take || 10,
                    }),
                };

                axios
                    .post(fetchUrl, args, { timeout: 60000 })
                    .then((response) => {
                        resolve(response.data.data);
                    })
                    .catch(() => reject("Data Loading Error"));
            });
        },
    });

    let dxDataGrid = $(`#${gridSelector}`)
        .dxDataGrid({
            columnAutoWidth: true,
            width: "100%",
            height: "auto",
            allowColumnResizing: true,
            allowColumnReordering: true,
            columnResizingMode: "widget",
            export: { enabled: true, formats: ["pdf", "xlsx"] },
            remoteOperations: { sorting: true, paging: true, filtering: true },
            showBorders: false,
            showColumnLines: false,
            showRowLines: true,
            hoverStateEnabled: true,
            filterRow: {
                visible: true,
                applyFilter: "auto",
            },
            selection: {
                mode: "multiple",
            },
            searchPanel: {
                visible: true,
                width: 240,
                placeholder: "Search...",
            },
            groupPanel: {
                emptyPanelText: "Drag header column to grouping",
                visible: true,
            },
            grouping: {
                autoExpandAll: false,
            },
            headerFilter: {
                visible: true,
            },
            pager: {
                allowedPageSizes: [5, 10, 15, 30],
                showInfo: true,
                showNavigationButtons: true,
                showPageSizeSelector: true,
                visible: true,
            },
            paging: {
                pageSize: 10,
            },
            columnChooser: {
                enabled: true,
                mode: "select",
                title: "Show/Hide Column",
            },
            loadPanel: {
                enabled: true,
                showIndicator: true,
                showPane: true,
                text: "Loading...",
                shading: true,
                shadingColor: "rgba(255, 255, 255, 0.5)",
                indicatorSrc: `/assets/loading-indicator.svg`,
            },
            dataSource: dsDataGrid,
            columns: columns,
            ...Object.fromEntries(
                Object.entries(additionalOptions).filter(
                    ([key, value]) => key !== "exportFileName"
                )
            ),
            onInitialized: function (e) {
                $(document).on("click", `.${gridSelector}Refresh`, function () {
                    e.component.refresh();
                });
            },
            onContentReady: function (e) {
                setTimeout(() => {
                    let grid = e.component;
                    let columnIndex = grid.getVisibleColumnIndex("aksi"); // Ambil index kolom "aksi"

                    if (columnIndex !== -1) {
                        // Cari elemen search header yang sesuai dan tambahkan class
                        $(
                            $(
                                ".dx-datagrid-headers table .dx-datagrid-filter-row"
                            ).find("td")[2]
                        ).addClass("aksi-header-filter");
                    }
                }, 100);
            },
            onSelectionChanged: function (selectedItems) {
                window.dispatchEvent(
                    new CustomEvent("selection-dxgrid", {
                        detail: { selectedData: this.getSelectedRowKeys() },
                    })
                );
            },
            onExporting: function (e) {
                window.isExporting = true;
                let format = e.format == "pdf" ? "pdf" : "xlsx";
                let fileName = `${
                    additionalOptions.exportFileName
                } Data - ${moment().format("DDMMYYYY")}.${format}`;
                if (e.format == "pdf") {
                    const doc = new jsPDF("l");
                    DevExpress.pdfExporter
                        .exportDataGrid({
                            jsPDFDocument: doc,
                            component: e.component,
                        })
                        .then(function () {
                            doc.save(fileName);
                        });
                } else {
                    let workbook = new ExcelJS.Workbook();
                    let worksheet = workbook.addWorksheet("Main sheet");
                    DevExpress.excelExporter
                        .exportDataGrid({
                            worksheet: worksheet,
                            component: e.component,
                            customizeCell: function (options) {
                                options.excelCell.font = {
                                    name: "Arial",
                                    size: 12,
                                };
                                options.excelCell.alignment = {
                                    horizontal: "left",
                                };
                            },
                        })
                        .then(function () {
                            workbook.xlsx.writeBuffer().then(function (buffer) {
                                saveAs(
                                    new Blob([buffer], {
                                        type: "application/octet-stream",
                                    }),
                                    fileName
                                );
                            });
                        });
                }
            },
            onExported: function (e) {
                window.isExporting = false;
            },
        })
        .dxDataGrid("instance");

    return dxDataGrid;
}

function devExtremeHTMLEditor(
    id,
    data,
    isImage = false,
    uploadURL = route("app.post.upload-image-editor", {}, true, Ziggy),
    uploadDirectory = `${window.origin}/filehub/attachment`
) {
    if (isImage == true) {
        // prettier-ignore
        let html_editor_img = $(`#${id}`)
            .dxHtmlEditor({
                height: 600,
                value: data,
                imageUpload: {
                    tabs: ["file", "url"],
                    fileUploadMode: "server",
                    fileUploaderOptions: {
                        maxFileSize: 5000000,
                        uploadHeaders: {
                            "X-CSRF-TOKEN": document
                                .querySelector('meta[name="csrf-token"]')
                                .getAttribute("content"),
                        },
                        // onUploaded: function (e) {
                        //     const response = JSON.parse(e.request.response);
                        //     if (response && response.url) {
                        //         // Update src gambar dengan URL dari response backend
                        //         console.log(e);
                        //         e.file.url = response.url;
                        //         e.file.name = response.fileName;
                        //     }
                        // },
                    },
                    uploadUrl: uploadURL,
                    uploadDirectory: uploadDirectory,
                },
                // onImageUpload: function (e) {
                //     const formData = new FormData();
                //     formData.append("file", e.file);

                //     fetch(uploadURL, {
                //         method: "POST",
                //         headers: {
                //             "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
                //         },
                //         body: formData
                //     })
                //     .then(res => res.json())
                //     .then(data => {
                //         if (data.url) {
                //             e.component.insertEmbed(e.index, "image", data.url);
                //         }
                //     })
                //     .catch(err => {
                //         console.error("Upload failed", err);
                //     });

                //     // Prevent default upload behavior
                //     e.cancel = true;
                // },
                toolbar: {
                    items: [
                        "undo",
                        "redo",
                        "separator",
                        {
                            name: "size",
                            acceptedValues: [
                                "8pt",
                                "10pt",
                                "12pt",
                                "14pt",
                                "18pt",
                                "24pt",
                                "36pt",
                                "42pt",
                            ],
                            options: {
                                inputAttr: { "aria-label": "Font size" },
                            },
                        },
                        {
                            name: "font",
                            acceptedValues: [
                                "Arial",
                                "Courier New",
                                "Georgia",
                                "Impact",
                                "Lucida Console",
                                "Tahoma",
                                "Times New Roman",
                                "Verdana",
                            ],
                            options: {
                                inputAttr: { "aria-label": "Font family" },
                            },
                        },
                        "separator",
                        "bold",
                        "italic",
                        "strike",
                        "underline",
                        "separator",
                        "alignLeft",
                        "alignCenter",
                        "alignRight",
                        "alignJustify",
                        "separator",
                        "orderedList",
                        "bulletList",
                        "separator",
                        {
                            name: "header",
                            acceptedValues: [false, 1, 2, 3, 4, 5],
                            options: { inputAttr: { "aria-label": "Header" } },
                        },
                        "separator",
                        "color",
                        "background",
                        "separator",
                        "link",
                        "image",
                        "separator",
                        "insertTable",
                        "deleteTable",
                        "insertRowAbove",
                        "insertRowBelow",
                        "deleteRow",
                        "insertColumnLeft",
                        "insertColumnRight",
                        "deleteColumn",
                        "cellProperties",
                        "tableProperties",
                    ],
                },
                mediaResizing: {
                    enabled: true,
                },
            })
            .dxHtmlEditor("instance");
        return html_editor_img;
    }

    // prettier-ignore
    let html_editor_not_img = $(`#${id}`)
        .dxHtmlEditor({
            height: 500,
            value: data,
            toolbar: {
                items: [
                    "undo",
                    "redo",
                    "separator",
                    {
                        name: "size",
                        acceptedValues: [
                            "8pt",
                            "10pt",
                            "12pt",
                            "14pt",
                            "18pt",
                            "24pt",
                            "36pt",
                        ],
                        options: { inputAttr: { "aria-label": "Font size" } },
                    },
                    {
                        name: "font",
                        acceptedValues: [
                            "Arial",
                            "Courier New",
                            "Georgia",
                            "Impact",
                            "Lucida Console",
                            "Tahoma",
                            "Times New Roman",
                            "Verdana",
                        ],
                        options: { inputAttr: { "aria-label": "Font family" } },
                    },
                    "separator",
                    "bold",
                    "italic",
                    "strike",
                    "underline",
                    "separator",
                    "alignLeft",
                    "alignCenter",
                    "alignRight",
                    "alignJustify",
                    "separator",
                    "orderedList",
                    "bulletList",
                    "separator",
                    {
                        name: "header",
                        acceptedValues: [false, 1, 2, 3, 4, 5],
                        options: { inputAttr: { "aria-label": "Header" } },
                    },
                    "separator",
                    "color",
                    "background",
                    "link",
                    "separator",
                    "insertTable",
                    "deleteTable",
                    "insertRowAbove",
                    "insertRowBelow",
                    "deleteRow",
                    "insertColumnLeft",
                    "insertColumnRight",
                    "deleteColumn",
                    "cellProperties",
                    "tableProperties",
                ],
            },
            mediaResizing: {
                enabled: true,
            },
        })
        .dxHtmlEditor("instance");
    return html_editor_not_img;
}

function devExtremeTreeList(
    gridSelector,
    fetchUrl,
    urlReorder,
    keyField = "id",
    parent_id = "parent_id",
    columns = [],
    additionalOptions = {}
) {
    const dsTreeList = new DevExpress.data.CustomStore({
        key: keyField,
        load: function (loadOptions) {
            return new Promise((resolve, reject) => {
                const args = {
                    _token: document
                        .querySelector("#token")
                        .getAttribute("content"),
                    // orderby: loadOptions.sort
                    //     ? JSON.stringify(loadOptions.sort)
                    //     : undefined,
                    // filter:
                    //     loadOptions.filter !== "undefined"
                    //         ? JSON.stringify(loadOptions.filter)
                    //         : undefined,
                    // ...(!window.isExporting && {
                    //     skip: loadOptions.skip || 0,
                    //     take: loadOptions.take || 10,
                    // }),
                };

                axios
                    .post(fetchUrl, args, { timeout: 60000 })
                    .then((response) => {
                        resolve(response.data.data.data);
                    })
                    .catch(() => reject("Data Loading Error"));
            });
        },
    });

    let dxTreeListGrid = $(`#${gridSelector}`)
        .dxTreeList({
            dataSource: dsTreeList,
            rootValue: null,
            keyExpr: "id",
            parentIdExpr: parent_id,
            autoExpandAll: true,
            columnAutoWidth: true,
            loadPanel: {
                enabled: true,
                showIndicator: true,
                showPane: true,
                text: "Loading...",
                shading: true,
                shadingColor: "rgba(255, 255, 255, 0.5)",
                indicatorSrc: `/assets/loading-indicator.svg`,
            },
            onInitialized: function (e) {
                $(document).on("click", `.${gridSelector}Refresh`, function () {
                    e.component.refresh();
                });
            },
            rowDragging: {
                allowDropInsideItem: true,
                allowReordering: true,
                onDragChange(e) {
                    const visibleRows = dxTreeListGrid.getVisibleRows();
                    const sourceNode = dxTreeListGrid.getNodeByKey(
                        e.itemData.id
                    );
                    let targetNode = visibleRows[e.toIndex].node;

                    while (targetNode && targetNode.data) {
                        if (targetNode.data.id === sourceNode.data.id) {
                            e.cancel = true;
                            break;
                        }
                        targetNode = targetNode.parent;
                    }
                },
                onReorder(e) {
                    const visibleRows = e.component.getVisibleRows();

                    let id_menu = e.itemData.id;
                    let oldIdParent = null;
                    let newIdParent = null;
                    let orderPosition = 1;
                    if (e.dropInsideItem) {
                        // drop inside menu
                        newIdParent = visibleRows[e.toIndex].key;
                    } else {
                        // drop inside menu and reorder position
                        const sourceData = e.itemData;
                        oldIdParent = sourceData[parent_id];
                        const toIndex =
                            e.fromIndex > e.toIndex ? e.toIndex - 1 : e.toIndex;
                        // data before after drop to new position
                        let targetData =
                            toIndex >= 0
                                ? visibleRows[toIndex].node.data
                                : null;

                        // check if new position has id parent then use the id parent, else then use the id menu
                        newIdParent = targetData
                            ? targetData.newIdParent
                                ? targetData.newIdParent
                                : targetData.id
                            : null;
                        // check if new position has id parent then use the order position with + 1, else then use the order position equal 1
                        orderPosition = targetData
                            ? targetData.newIdParent
                                ? targetData.order_position + 1
                                : 1
                            : 1;
                    }

                    this.isSave = true;
                    axios
                        .post(
                            urlReorder,
                            {
                                update: "position",
                                id: id_menu,
                                old_id_parent: oldIdParent,
                                new_id_parent: newIdParent,
                                order_position: orderPosition,
                            },
                            { timeout: 60000 }
                        )
                        .then((response) => {
                            this.isSave = false;
                            e.component.refresh();
                        })
                        .catch((error) => {
                            this.isSave = false;
                            Swal.fire({
                                toast: true,
                                icon: "error",
                                html: error.response.data.message,
                                position: "top",
                                showConfirmButton: false,
                                timer: 4000,
                                timerProgressBar: true,
                                didOpen: (toast) => {
                                    toast.addEventListener(
                                        "mouseenter",
                                        Swal.stopTimer
                                    );
                                    toast.addEventListener(
                                        "mouseleave",
                                        Swal.resumeTimer
                                    );
                                },
                            });
                        });
                },
            },
            columns: columns,
            ...Object.fromEntries(
                Object.entries(additionalOptions).filter(
                    ([key, value]) => key !== "exportFileName"
                )
            ),
            showRowLines: false,
            showBorders: false,
            columnAutoWidth: true,
            errorRowEnabled: true,
        })
        .dxTreeList("instance");

    return dxTreeListGrid;
}

function devExtremeLoadPanel(selector, target) {
    const customLoadPanel = $(selector)
        .dxLoadPanel({
            position: { of: target },
            showIndicator: true,
            showPane: true,
            text: "Loading...",
            shading: true,
            shadingColor: "rgba(255, 255, 255, 0.5)",
            indicatorSrc: `/assets/loading-indicator.svg`,
            wrapperAttr: {
                style: "z-index: 58 !important;",
            },
        })
        .dxLoadPanel("instance");

    return customLoadPanel;
}

export {
    initializeDxDataGrid,
    devExtremeHTMLEditor,
    devExtremeTreeList,
    devExtremeLoadPanel,
};
