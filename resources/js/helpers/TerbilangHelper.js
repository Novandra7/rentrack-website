export function Terbilang(number)  {
    let angka = parseFloat(number);
    if (typeof angka !== "number" || isNaN(angka)) return "Input must be a number";

    const satuan = ["", "Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas"];

    function toWords(n) {
        if (n < 12) {
            return satuan[n];
        } else if (n < 20) {
            return toWords(n - 10) + " Belas";
        } else if (n < 100) {
            return toWords(Math.floor(n / 10)) + " Puluh " + toWords(n % 10);
        } else if (n < 200) {
            return "Seratus " + toWords(n - 100);
        } else if (n < 1000) {
            return toWords(Math.floor(n / 100)) + " Ratus " + toWords(n % 100);
        } else if (n < 2000) {
            return "Seribu " + toWords(n - 1000);
        } else if (n < 1000000) {
            return toWords(Math.floor(n / 1000)) + " Ribu " + toWords(n % 1000);
        } else if (n < 1000000000) {
            return toWords(Math.floor(n / 1000000)) + " Juta " + toWords(n % 1000000);
        } else if (n < 1000000000000) {
            return toWords(Math.floor(n / 1000000000)) + " Miliar " + toWords(n % 1000000000);
        } else {
            return "Angka terlalu besar";
        }
    }

    return toWords(angka).trim() + ' Rupiah';
}

export function TruncateTerbilang(num) {
    if (num < 1e9) {
        return new Intl.NumberFormat('id-ID').format(num); // Format angka biasa untuk < 1 miliar
    }

    const units = [
        { value: 1e12, short: 'T', full: 'Triliun' },
        { value: 1e9, short: 'M', full: 'Miliar' }
    ];

    for (let unit of units) {
        if (num >= unit.value) {
            let formatted = (num / unit.value).toFixed(2); // Ambil 2 desimal
            return `${parseFloat(formatted)} ${unit.short}`; // Hapus nol desimal yang tidak perlu
        }
    }

    return num.toString();
}
