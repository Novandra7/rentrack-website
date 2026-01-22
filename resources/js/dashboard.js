import { Ziggy } from "./ziggy";
import { route as route } from "ziggy-js";
import axios from "axios";
import GlobalComponentsData from "@js/helpers/GlobalComponentsData";
import DateHelper from "./helpers/DateHelper";
import moment from "moment";
import { TruncateTerbilang } from "./helpers/TerbilangHelper";
import Alpine from "alpinejs";
import mask from '@alpinejs/mask'
 
Alpine.plugin(mask)

window.TruncateTerbilang = TruncateTerbilang;
window.DateHelper = DateHelper;
window.dxDataGridInstance = null;
window.isExporting = false;
let gridContainer = "gridContainer";
console.log(GlobalComponentsData);


document.addEventListener('alpine:init', () => {
    Alpine.store('globalComponent', {

    });
    Alpine.data("appData", () => ({
        ...GlobalComponentsData,
        currentTime: '',
        currentDate: '',
        weatherData: {},
        currentIndex: 0,
        loading: true,
        async fetchWeather() {
            this.isLoading = true;
            let routeUrl = route("app.dashboard.weather", {}, true, Ziggy);
            
            await axios.get(routeUrl, {
                headers: this.axiosHeaders,
                timeout: 60000
            }).then(res => {
                this.isLoading = false;
                this.weatherData = {...res.data};
            }).catch((error) => {
                this.isLoading = false;
                this.notify('error', error.response ? this.translateError(error.status, error.response.data) : "Whoops... Something went wrong.")
            });
        },
        updateTime() {
            let now = new Date();
            let options = { timeZone: "Asia/Makassar", weekday: 'long', day: 'numeric', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit' };
            this.currentTime = now.toLocaleString('en-US', options);
        },
        prevDay() {
            if (this.currentIndex > 0) this.currentIndex--;
        },
        nextDay() {
            if (this.currentIndex < this.weatherData.length - 1) this.currentIndex++;
        },
        initJob(){
            window.addEventListener("locationAction", (event) => {
                let item = event.detail;
                if (item.action == 'delete') {
                    this.deleteData(item.id);
                } else {
                    this.findData(item.id);
                }
            });
            this.fetchWeather();
            this.initClock();
        },
        initClock(){
            setInterval(() => {
                moment.locale('id');
                this.currentDate = moment().format('dddd, DD MMMM YYYY');
                this.currentTime = moment().format('HH:mm:ss');
            }, 1000)
        },
        goToDetailRent(id){
            if(id){
                window.location.href = route("app.vehicle-rent.index", {vid: id}, true, Ziggy);
            }
        }
        // async findData(ids){
        //     let routeUrl = route("app.location.find", { id: ids }, true, Ziggy);

        //     this.isSave = true;
        //     await axios.get(routeUrl, {
        //         headers: this.axiosHeaders,
        //         timeout: 60000
        //     }).then(res => {
        //         this.isSave = false;
        //         this.resetForm();
        //         if(res.data){
        //             this.form.id = res.data.data.id;
        //             this.form.location = res.data.data.location;
        //             this.form.location_detail = res.data.data.location_detail;
        //         }
        //         this.toggleView('form');
        //     }).catch((error) => {
        //         this.isSave = false;
        //         this.notify('error', error.response ? this.translateError(error.status, error.response.data) : "Whoops... Something went wrong.")
        //     });
        // },
        // async submitForm(e, type, ids = null){
        //     let routeUrl = type == 'store' && !this.form.id ? route("app.location.store", {}, true, Ziggy) :
        //                 type == 'store' && this.form.id ? route("app.location.update", {}, true, Ziggy) :
        //                 route("app.location.delete", {}, true, Ziggy);

        //     let formData = type == 'store' || type == 'update' ? this.form : ids;

        //     if ((type === 'store' || type === 'update') && !this.validateForm(this.$refs.formData)) {
        //         return;
        //     }

        //     this.isSave = true;
        //     await axios.post(routeUrl, formData, {
        //         headers: this.axiosHeaders,
        //         timeout: 60000
        //     }).then(res => {
        //         this.isSave = false;
        //         window.dxDataGridInstance.refresh();
        //         if(this.form.id){
        //             this.toggleView('list');
        //         }
        //         this.notify('success', res.data.message)
        //         this.resetForm();
        //     }).catch((error) => {
        //         this.isSave = false;
        //         this.notify('error', error.response ? this.translateError(error.status, error.response.data) : "Whoops... Something went wrong.")
        //     });
        // },
        // async deleteData(ids) {
        //     let id = { id: !ids ? this.selectedData : ids };
        //     await this.confirmDelete(() => this.submitForm(null, 'delete', id));
        // }
    }));
});

Alpine.start();