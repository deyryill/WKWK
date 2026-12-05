# WKWK (We Keep What We Known)

## Deskripsi Aplikasi
WKWK adalah aplikasi web berbasis Laravel untuk berbagi pemikiran, opini, atau pengakuan (confession) secara terbuka maupun anonim dalam ruang diskusi komunitas. Pengguna dapat membaca postingan terbaru, mencari topik di seluruh database secara langsung, memberikan reaksi setuju atau tidak setuju, serta mengelola postingan dan profil masing-masing.

## Fitur Utama
- Autentikasi pengguna (Sign Up, Login, dan Log Out) menggunakan Laravel Authentication.
- Halaman utama (Home) menampilkan 10 postingan terbaru dengan fitur pencarian langsung (live search) ke database.
- Halaman Semua (Explore) dengan tampilan grid responsif (1 hingga 4 kolom), pencarian langsung, dan paginasi.
- Pembuatan postingan baru dengan opsi kirim secara anonim.
- Sistem reaksi Like dan Dislike yang menghitung persentase pengguna yang setuju secara real-time.
- Halaman Profil untuk mengubah data akun (nama, email, password) serta mengedit atau menghapus postingan milik sendiri.
- Panel Admin/Moderator (dilindungi middleware) untuk melakukan CRUD penuh terhadap seluruh postingan dan akun pengguna.

## Teknologi yang Digunakan
- PHP 8.3 & Laravel 13
- MySQL (Laragon)
- Bootstrap 5.3 & Bootstrap Icons (CDN)
- Blade Template Engine & JavaScript (Fetch API)

## Cara Menjalankan Aplikasi
1. Pastikan Laragon (Apache dan MySQL) sudah berjalan, lalu buat database kosong bernama `wkwkdb` di HeidiSQL / phpMyAdmin.
2. Clone repository ini ke folder `www` Laragon:
   ```bash
   git clone https://github.com/deyryill/WKWK.git wkwk
   cd wkwk
   ```
3. Install dependency PHP menggunakan Composer:
   ```bash
   composer install
   ```
4. Salin file `.env.example` menjadi `.env` dan generate application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
5. Buka file `.env`, lalu sesuaikan konfigurasi database dan session berikut:
   ```env
   APP_NAME=WKWK

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=wkwkdb
   DB_USERNAME=root
   DB_PASSWORD=

   SESSION_DRIVER=file
   CACHE_STORE=file
   ```
6. Jalankan migration untuk membuat tabel (`users`, `confess`, `react`) sekaligus membuat akun Admin/Moderator bawaan:
   ```bash
   php artisan migrate
   ```
   *(Opsional: jika ingin menggunakan data contoh, impor file SQL dummy ke database `wkwkdb`.)*
7. Jalankan server lokal Laravel:
   ```bash
   php artisan serve
   ```
8. Buka browser dan akses `http://127.0.0.1:8000`.
   - Akun Admin/Moderator bawaan (hasil migration): `admin@wkwkdb.local` / password: `12345678`

## Anggota Kelompok
- abi rachman chairaza 10124003
- deries raditya hohoy 10124037
