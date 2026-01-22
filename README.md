
# RenTrack

Aplikasi Monitoring Penyewaan Kendaraan 



## Screenshots

![App Screenshot](https://raw.githubusercontent.com/deltapx/bxtrans-mobile/e3dc7d03f4dbefa85cf632e3e80ce11f19277c0c/assets/images/logo.svg?token=AKKRHQFVNTTTISFPHZQ5MNLHRJUPO)



## Requirement

- Laravel 11
- MySQL
- Sanctum


## Run Locally

Clone projek

```bash
  git clone https://github.com/deltapx/bxtrans-mobile.git
```

Masuk ke direktori projek

```bash
  cd rentrack-web
```

Install dependencies

```bash
  composer install
```

```bash
  npm install
```

Build Aplikasi mode debug

```bash
  npm run dev
```

Jalankan Aplikasi mode release

```bash
  npm run prod
```

## Error Handling

- Jika terjadi error CSRF-TOKEN pastikan setting .env dan session.php sudah sesuai
- Jangan lupa untuk setup bootstrap/app.php
- jangan lupa setelah penyelesaian error clear cache dan cookie di browser melalui Developer Tab > application
