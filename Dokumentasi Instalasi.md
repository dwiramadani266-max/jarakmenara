#  Dokumentasi Instalasi Web Persebaran Menara Telekomunikasi

## 1. Pendahuluan

Dokumentasi ini berisi langkah-langkah instalasi dan konfigurasi sistem **Web Persebaran Menara Telekomunikasi** berbasis **Laravel** dan **LeafletJS**.  
Panduan ini ditujukan untuk developer atau admin sistem yang ingin melakukan instalasi pada komputer lokal maupun server produksi.

---

## 2. Persyaratan Sistem

### 2.1 Software yang Dibutuhkan

Sebelum memulai, pastikan perangkat kamu sudah terpasang:

- [PHP 8.1+](https://www.php.net/)
- [Composer](https://getcomposer.org/)
- [Node.js & NPM](https://nodejs.org/)
- [MySQL / MariaDB](https://www.mysql.com/)
- [Git](https://git-scm.com/)
- Web Server (Apache / Nginx)
- Browser modern (Google Chrome / Firefox)

### 2.2 Spesifikasi Minimum

| Komponen | Minimal   | Rekomendasi |
| -------- | --------- | ----------- |
| RAM      | 2 GB      | 4 GB        |
| Storage  | 500 MB    | 1 GB        |
| PHP      | 8.1       | 8.2         |
| Database | MySQL 5.7 | MySQL 8.0   |

---

## 3. Langkah Instalasi

### 3.1 Clone Repository

Clone proyek ke dalam direktori server lokal:

```bash
git clone https://gitlab.com/prenkydimas/jarakmenara-master.git
cd web-gis-menara
```

## 3.2 Install Dependency Laravel

Jalankan perintah berikut untuk menginstal dependensi backend:

composer install

## 3.3 Install Dependency Frontend

Jalankan perintah berikut untuk menginstal semua package JavaScript (Leaflet, Bootstrap, DataTables, dsb):

npm install

Setelah selesai, build aset frontend:

npm run dev

Atau untuk mode produksi:

npm run build

## 3.4 Konfigurasi File Environment

Buat file konfigurasi .env dari template:

cp .env.example .env

Buka file .env dan sesuaikan isinya:

APP_NAME=Laravel
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

LOG_CHANNEL=stack

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=aplikasikominfo
DB_USERNAME=root
DB_PASSWORD=

# Konfigurasi tambahan jika ada

MAP_DEFAULT_LAT=-8.066
MAP_DEFAULT_LNG=111.902
MAP_DEFAULT_ZOOM=12

Lalu generate application key:

php artisan key:generate

## 3.5 Setup Database

Buat database baru di MySQL:

CREATE DATABASE aplikasikominfo;

Kemudian jalankan migrasi dan seeder:

php artisan migrate --seed

(Seeder akan otomatis menambahkan contoh data admin dan lokasi menara jika disertakan.)

## 3.6 Jalankan Server

Jalankan server lokal Laravel:

php artisan serve

Buka browser dan akses:

http://localhost:8000

Jika berhasil, halaman utama peta akan muncul

4. Struktur Proyek
   ├── app/
   │ ├── Http/Controllers/ # Controller utama (LokasiController, ActivityController)
   │ ├── Models/ # Model Eloquent (Place, Activity, User)
   │
   ├── resources/
   │ ├── views/ # Blade templates (dashboard, maps, admin)
   │ ├── js/ # File JavaScript (Leaflet init, event handler)
   │ ├── css/ # File styling custom
   │
   ├── public/
   │ ├── css/
   │ ├── js/
   │ └── images/
   │
   ├── database/
   │ ├── migrations/ # Struktur tabel database
   │ └── seeders/ # Data awal
   │
   ├── routes/
   │ ├── web.php # Rute halaman utama dan admin
   │
   ├── .env # Konfigurasi environment
   └── composer.json # Daftar dependency PHP

5. Akun Admin Default

Jika kamu menggunakan seeder bawaan, login dengan akun:

Email : admin@gmail.com
Password : admin123

Segera ubah password setelah login pertama kali.

6. Troubleshooting
   Masalah Penyebab Umum Solusi
   Peta tidak muncul Token Leaflet / tile tidak termuat Periksa koneksi internet & layer Leaflet
   Data tidak tampil Database kosong Jalankan php artisan migrate --seed
   Gagal login Cache lama Jalankan php artisan cache:clear dan php artisan config:clear
   Error 500 APP_KEY belum diisi Jalankan php artisan key:generate
7. Deploy ke Server Produksi

Upload semua file ke server (misal VPS / hosting).

Jalankan perintah:

composer install --no-dev
npm run build
php artisan migrate --force

Pastikan permission folder:

chmod -R 775 storage bootstrap/cache

Ubah konfigurasi .env agar sesuai dengan domain dan database server.

Restart service web server jika perlu.

8. Selesai

Website Persebaran Menara Telekomunikasi siap digunakan
Untuk dokumentasi penggunaan aplikasi, lihat file:
PANDUAN_PENGGUNAAN_WEB_MENARA.md

Dibuat oleh:
Tim Pengembang GIS Diskominfo Tulungagung
🗓️ Tahun: 2025
