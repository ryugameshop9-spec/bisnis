# Ruang Digital - E-commerce Platform

Ruang Digital adalah platform e-commerce yang dibangun menggunakan Laravel 12, Livewire 3, Filament 4, dan integrasi pembayaran Midtrans.

## 📋 Prerequisites

Pastikan sistem Anda memiliki:

1. Local Server
2. Composer
3. Git
4. Node.js
5. php version >= 8.3

### Configure Environment Variables

Edit file `.env` dan sesuaikan konfigurasi berikut:

APP_NAME="Ruang Digital"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ruang_digital
DB_USERNAME=root
DB_PASSWORD=

### Database Setup

jalankan di terminal :
1. php artisan migrate
2. php artisan db:seed atau import file ruang_digital.sql pada projek ini
3. php artisan storage:link
4. php artisan serve

Aplikasi akan berjalan di: `http://127.0.0.1:8000`
Dashboard admin di: `http://127.0.0.1:8000/admin`| email : admin@gmail.com | password : password

### Setup Notification URL Midtrans

# Midtrans Payment Gateway
MIDTRANS_SERVER_KEY=your_midtrans_server_key
MIDTRANS_CLIENT_KEY=your_midtrans_client_key
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_SANITIZE=true
MIDTRANS_3DS=true

Di dashboard Midtrans:
Pilih **Settings** > **Payment** > **Notification URL**
Set **Notification URL Endpoint**: `https://domain.com/payment/midtrans/notification`


## 📧 Konfigurasi Email
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your_email@gmail.com
MAIL_PASSWORD=your_app_password
MAIL_FROM_ADDRESS="example@gmail.com"
MAIL_FROM_NAME="Ruang Digital"
```

## Konfigurasi Notifikasi whatsapp (Fonnte)
Daftar akun fonnte  => https://fonnte.com/
daftarkan device dan setelah itu copy tokennya dan paste di .env

```env
WA_API_TOKEN=
WA_API_URL=https://api.fonnte.com
```

## 📁 Struktur Proyek

```
ruang-digital/
├── app/
│   ├── Filament/          # Admin panel components
│   ├── Http/Controllers/  # HTTP controllers
│   ├── Livewire/         # Livewire components
│   ├── Mail/             # Email templates
│   ├── Models/           # Eloquent models
│   └── Services/         # Business logic services
├── config/               # Configuration files
├── database/
│   ├── migrations/       # Database migrations
│   └── seeders/         # Database seeders
├── resources/
│   ├── views/           # Blade templates
│   ├── css/             # Stylesheets
│   └── js/              # JavaScript files
└── routes/              # Route definitions
```