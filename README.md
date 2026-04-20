# web pengeluaran uang Melati (CRUD Pengeluaran)

web pengeluaran uang Melati adalah sebuah sistem pencatatan berbasis Laravel yang digunakan untuk mengelola data pengeluaran. Aplikasi ini mencakup fitur dasar CRUD (Create, Read, Update, Delete) sehingga memudahkan pengguna dalam melacak aliran dana keluar.

## Persyaratan Sistem

Pastikan di perangkat Anda telah ter-install:
- PHP >= 8.2
- Composer
- MySQL / MariaDB
- Node.js & NPM

---

## Langkah Persiapan Umum

Sebelum melanjutkan ke setup database, jalankan langkah-langkah persiapan berikut ini:

1. Buka terminal di dalam folder proyek.
2. Install semua library PHP yang dibutuhkan:
   ```bash
   composer install
   ```
3. Salin konfigurasi standar untuk membuat file environment:
   ```bash
   cp .env.example .env
   ```
   *(Di OS Windows, Anda dapat menyalin file `.env.example` secara manual dan me-rename hasil salinannya menjadi `.env`)*
4. Buat kunci aplikasi Laravel (Application Key):
   ```bash
   php artisan key:generate
   ```
5. Buka file `.env` dengan text editor, lalu atur konfigurasi bagian database sesuai dengan sistem MySQL Anda:
   ```ini
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=melati_db   # (ganti dengan nama database yang Anda inginkan)
   DB_USERNAME=root        # (ganti jika username Anda berbeda)
   DB_PASSWORD=            # (isi jika ada password)
   ```
6. Buat database baru di MySQL dengan nama sesuai isian `DB_DATABASE` (misal: `melati_db`).

---

## Cara Instalasi

Terdapat dua cara untuk menyiapkan database hingga aplikasi bisa dijalankan. Silakan **pilih salah satu** cara di bawah ini!

### Cara 1: Menggunakan Migration (Direkomendasikan)

Cara ini akan meng-generate tabel-tabel secara otomatis dari kode struktur tabel (migrations) di dalam Laravel.

1. Jalankan perintah berikut untuk menjalankan migrasi pembuatan tabel (dan seeder jika ada data otomatis):
   ```bash
   php artisan migrate --seed
   ```
2. Install library frontend dan compile asetnya (seperti CSS & Javascript):
   ```bash
   npm install
   npm run build
   ```
3. Jalankan development server bawaan Laravel:
   ```bash
   php artisan serve
   ```
4. Buka browser dan akses aplikasi melalui rute default: **[http://localhost:8000](http://localhost:8000)**


### Cara 2: Import Langsung File SQL

Cara ini biasa digunakan jika Anda ingin memperoleh skema lengkap (termasuk dummy data awal) yang sudah diexport sebelumnya.

1. Buka aplikasi manajemen MySQL (seperti phpMyAdmin, DBeaver, dsb).
2. Masuk ke database yang tadi sudah Anda buat pada _Langkah Persiapan Umum (Nomor 6)_.
3. Pilih fitur **Import**, lalu pilih dan import file `crud_pengeluaran.sql` yang terletak di dalam folder utama direktori ini.
4. Install library frontend dan compile asetnya:
   ```bash
   npm install
   npm run build
   ```
5. Jalankan development server bawaan Laravel:
   ```bash
   php artisan serve
   ```
6. Buka browser dan kunjungi: **[http://localhost:8000](http://localhost:8000)**

   
## Pembuat
Nama: Melati Nur Sabila
NIM: [240180044]
