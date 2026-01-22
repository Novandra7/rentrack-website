import moment from "moment";

const DateHelper = {
    formatDate: (date, format = "YYYY-MM-DD") => {
        return moment(date).format(format);
    },

    formatFullDate: (date) => {
        return moment(date).format('dddd, D MMMM YYYY'); // Contoh: Jumat, 20 Maret 1990
    },

    formatFullDateLocale: (date) => {
        return moment(date).locale("id").format('dddd, D MMMM YYYY');
    },

    formatFullDateTime: (date) => {
        return moment(date).format('dddd, D MMMM YYYY HH:mm:ss');
    },

    formatFullDateTimeLocale: (date) => {
        return moment(date).locale("id").format('dddd, D MMMM YYYY HH:mm:ss');
    },

    formatDateTime: (date, format = "YYYY-MM-DD HH:mm:ss") => {
        return moment(date).format(format);
    },

    fromNow: (date) => {
        return moment(date).fromNow();
    },

    toUnix: (date) => {
        return moment(date).unix();
    },

    fromUnix: (timestamp, format = "YYYY-MM-DD HH:mm:ss") => {
        return moment.unix(timestamp).format(format);
    },

    addDays: (date, days) => {
        return moment(date).add(days, 'days').format("YYYY-MM-DD");
    },

    subtractDays: (date, days) => {
        return moment(date).subtract(days, 'days').format("YYYY-MM-DD");
    },

    isBefore: (date1, date2) => {
        return moment(date1).isBefore(moment(date2));
    },

    isAfter: (date1, date2) => {
        return moment(date1).isAfter(moment(date2));
    },
};

export default DateHelper;
