import { Ziggy } from "@js/ziggy";
import { route as route } from "ziggy-js";
import axios from "axios";
import moment from "moment";
import Swal from "sweetalert2";

export default  {
 
    userData: JSON.parse(atob(window.pkgmgrx)),
    keywordSearch: null,
    globalSearchValue: {},
    userNotification: {
        currentPage: 1,
        hasMorePages: false,
        unread: 0,
        data: []
    },
    isListShown: true,
    isAllDisabled: false,
    isLoading: false,
    isSearching: false,
    isLoadMore: false,
    isSave: false,
    selectedData: [],
    actionColumnDefaultProperties: {
        caption: "",
        allowExporting: false,
        allowFiltering: false,
        allowSorting: false,
        allowGrouping: false,
        width: 100,
        alignment: 'center',
        fixed: true,
        showInColumnChooser: false,
    },
    dxDropDownButtonActionDefaultProperties: {
        text: "",
        dropDownOptions: { width: 150 },
        hoverStateEnabled:true,
        stylingMode: "text",
        icon: '<svg data-v-14c8c335="" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-ellipsis-vertical lucide-icon customizable"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg>',
        focusStateEnabled:false,
        showArrowIcon:false,
        useItemTextAsTitle:false,
        type:"default",
        noDataText:"No action authorized",
    },
    axiosHeaders: {
        Authorization: "Bearer ",
        "Content-Type": "application/json",
        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
    },
    modalPreview : {
        previewUrl: null,
        previewType: null,
        previewFile(modalContainer, isShow, type = null, url = null) {
            this.previewUrl = url;
            this.previewType = type;

            if(!type && !url && isShow){
                return;
            }
            if(!type && url){
                window.open(url, '_blank');
                return;
            }

            const el = document.querySelector(modalContainer);
            const modal = tailwind.Modal.getOrCreateInstance(el);
            if(isShow){
                modal.show();
            } else {
                modal.hide();
            }
        },
    },
    defaultOptionsLitepicker: {
        autoApply: false,
        singleMode: false,
        numberOfColumns: 2,
        numberOfMonths: 2,
        showWeekNumbers: true,
        format: "D MMM, YYYY",
        dropdowns: {
            minYear: 1950,
            maxYear: null,
            months: true,
            years: true,
        },
    },
    init() {
        this.initJob();
        this.fetchNotification();
        window.addEventListener("notificationListener", (event) => {
            let item = event.detail;
            this.fetchNotification(false, true);
        });


        this.$watch('isSave', (value) => {
            if(value){
                if(window.dxDataGridInstance){
                    window.dxDataGridInstance.beginCustomLoading();
                }
            } else {
                if(window.dxDataGridInstance){
                    window.dxDataGridInstance.endCustomLoading();
                }
            }
        });

    },
    validateForm(form) {
        let pristine = new Pristine(form, {
            classTo: "input-form",
            errorClass: "has-error",
            errorTextParent: "input-form",
            errorTextClass: "text-danger mt-2",
        });
        return pristine.validate();
    },
    initLitepicker(options,selector = ".datepicker", callbackLitepicker = null){
        let elm = document.querySelectorAll(selector);
        if(elm.length > 1){
            Array.from(elm).map((element) => {

                // Cek apakah elemen memiliki data-single-mode
                if (element.dataset.singleMode !== undefined) {
                    options.singleMode = true;
                    options.numberOfColumns = 1;
                    options.numberOfMonths = 1;
                }

                // Cek apakah elemen memiliki data-format
                if (element.dataset.format) {
                    options.format = element.dataset.format;
                }

                // Set nilai default jika kosong
                if (!element.value) {
                    let date = dayjs().format(options.format);
                    if (!options.singleMode) {
                        date += " - " + dayjs().add(1, "month").format(options.format);
                    }
                    element.value = date;
                }

                // Inisialisasi Litepicker
                const picker = new Litepicker({
                    element: element,
                    ...options,
                    setup: (picker) => {
                        picker.on('button:apply', (date1, date2) => {
                            if (typeof callbackLitepicker === "function") {
                                callbackLitepicker(date1, date2);
                            }
                        });
                    }
                });

                return picker;
            });
        } else {
            let element = document.querySelectorAll(selector)[0];
            // Cek apakah elemen memiliki data-single-mode
            if (element.dataset.singleMode !== undefined) {
                options.singleMode = true;
                options.numberOfColumns = 1;
                options.numberOfMonths = 1;
            }

            // Cek apakah elemen memiliki data-format
            if (element.dataset.format) {
                options.format = element.dataset.format;
            }

            // Set nilai default jika kosong
            if (!element.value) {
                let date = dayjs().format(options.format);
                if (!options.singleMode) {
                    date += " - " + dayjs().add(1, "month").format(options.format);
                }
                element.value = date;
            }

            // Inisialisasi Litepicker
            const picker = new Litepicker({
                element: element,
                ...options,
                setup: (picker) => {
                    picker.on('button:apply', (date1, date2) => {
                        if (typeof callbackLitepicker === "function") {
                            callbackLitepicker(date1, date2);
                        }
                    });
                }
            });

            return picker;
        }
    },
    async confirmDelete(callbackFunction){
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: "Yes, Delete",
            confirmButtonColor: "#cb3a31",
        }).then(async (result) => {
            if (result.isConfirmed) {
                await callbackFunction();
            }
        });
    },
    translateError(code, error) {
        let errorMessage = '';
        if(code == 422){
            if(error){
                if(Array.isArray(error.message)){
                    error.message.forEach(msg => {
                        errorMessage += `<li>${msg}</li>`;
                    });
                } else {
                    errorMessage = error.message;
                }
            }
        } else {
            errorMessage = error.message;
        }
        return errorMessage;
    },
    notify(type, message){
        Swal.fire({
            toast: true,
            icon: type,
            html: message,
            position: 'top',
            showConfirmButton: false,
            timer: 4000,
            timerProgressBar: true,
            didOpen: (toast) => {
              toast.addEventListener('mouseenter', Swal.stopTimer)
              toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });
    },
    toggleView(forceToggleTo = null) {
        if (this.isAllDisabled && this.isLoading) return;

        // Pastikan parameter bukan event
        if (forceToggleTo instanceof PointerEvent) {
            forceToggleTo = null;
        }

        const targetButton = forceToggleTo
            ? (forceToggleTo === 'form' ? 'buttonB' : (forceToggleTo === 'detail' ? 'buttonC' : 'buttonA'))
            : (this.isListShown ? 'buttonB' : 'buttonA');

        this.$nextTick(() => {
           this.$refs[targetButton].click();
        });
        this.isListShown = !this.isListShown;

        if(this.isListShown && window.dxDataGridInstance){
            window.dxDataGridInstance.refresh();
        }

        if (!forceToggleTo) {
            this.resetForm();
        }
    },
    async globalSearch(){
        if(this.keywordSearch.toString().trim() == ""){
            this.keywordSearch = null;
            return;
        }

        this.isSearching = true;
        let routeUrl = route("app.search", { keyword: this.keywordSearch }, true, Ziggy);

        await axios.get(routeUrl, {
            headers: {
                Authorization: "Bearer ",
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
            },
            timeout: 60000
        }).then(res => {
            this.globalSearchValue = res.data.data;
            setTimeout(()=> {
                this.isSearching = false;
            }, 700)
        }).catch((error) => {
            this.isSearching = false;
            this.notify('error', error.response ? this.translateError(error.status, error.response.data) : "Whoops... Something went wrong.")
        });
    },
    async fetchNotification(next = false, onlyNew = false){
        if(!this.userData.id){
            return;
        }
        this.isLoadMore = true;

        if(next){
            this.userNotification.currentPage++;
        }

        let firstLastDate = this.userNotification.data[0] ? this.userNotification.data[0].sent_at : null;
        let parameter = { userId: this.userData.id, page: this.userNotification.currentPage };
        if(onlyNew && firstLastDate){
            parameter.lastDate = firstLastDate;
        }

        let routeUrl = route("app.user-notification", parameter, true, Ziggy);

        await axios.get(routeUrl, {
            headers: {
                Authorization: "Bearer ",
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
            },
            timeout: 60000
        }).then(res => {
            this.isLoadMore = false;
            let response = res.data.data.first_page_url ? res.data.data : res.data;
            if(response){
                let raw = response;
                let rawData = raw.data;


                if(res.data.data.first_page_url){
                    this.userNotification.hasMorePages = raw.next_page_url !== null;
                }

                if(onlyNew){
                    this.userNotification.data = [...rawData, ...this.userNotification.data];
                } else {
                    this.userNotification.data = [...this.userNotification.data, ...rawData];
                }

                let unread = this.userNotification.data.filter((item) => item.isRead == false).length;
                this.userNotification.unread = unread;
                // this.playNotificationSound();
            }
        }).catch((error) => {
            console.log(error)
            this.isLoadMore = false;
            this.notify('error', error.response ? this.translateError(error.status, error.response.data) : "Whoops... Something went wrong.")
        });
    },
    handleFileUpload(event) {
        const selectedFiles = event.target.files;
        this.addFiles(selectedFiles);
    },
    handleDropFile(event) {
        event.preventDefault();
        const droppedFiles = event.dataTransfer.files;
        this.addFiles(droppedFiles);
    },
    addFiles(fileList) {
        if(fileList){
            for (let file of fileList) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    this.form.files.push({
                        id: null,
                        file: file,
                        url: file.type.startsWith("image/") ? e.target.result : null,
                        type: file.type,
                        description: "",
                        isExternal: false,
                        deletedAt: null,
                    });
                };
                reader.readAsDataURL(file);
            }
        } else {
            this.form.files.push({
                id: null,
                file: null,
                url: null,
                type: null,
                description: "",
                isExternal: true,
                deletedAt: null,
            });
        }
    },
    removeFile(index) {
        // this.form.files.splice(index, 1);
        this.form.files[index].deletedAt = moment().format("YYYY-MM-DD HH:mm:ss");
        console.log(this.form.files[index].deletedAt)
    },
    playNotificationSound() {
        new Audio("/assets/audio/notif2.mp3").play().then(() => {
        }).catch(error => console.error("Gagal memutar suara:", error));
    }
}
