# Gudangku: Aplikasi Inventaris Barang

> Project UAS Pemrograman Web, Universitas Pelita Bangsa

**Nama:** ... | **NIM:** ... | **Kelas:** ...

![PHP](https://img.shields.io/badge/PHP-8-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?logo=mysql&logoColor=white)
![Tailwind](https://img.shields.io/badge/Tailwind_CSS-3-06B6D4?logo=tailwindcss&logoColor=white)

## Deskripsi
Aplikasi web untuk mengelola data barang, dibuat dengan PHP OOP, struktur modular, routing `.htaccess`, dan Tailwind CSS (*mobile first*).

## Fitur
- Dashboard ringkasan stok dan daftar akun (admin: tambah dan hapus akun)
- Buat akun baru dari halaman login (role user)
- Login dengan role **admin** dan **user**
- Tambah, lihat, ubah, hapus barang
- Pencarian nama dan filter kategori
- Pagination 5 data per halaman
- Password di-hash, prepared statement, token CSRF

## Struktur Direktori
```
uas_web/
├── .htaccess
├── index.php
├── config.php
├── database.sql
├── class/      Database.php, Auth.php, Barang.php, User.php
├── module/
│   ├── auth/   login.php, logout.php, register.php
│   ├── barang/ index.php, form.php, hapus.php
│   └── dashboard/ index.php, hapus.php
├── template/   header.php, footer.php
└── screenshots/
```

## Penjelasan Program
1. `.htaccess` mengarahkan request ke `index.php`, lalu alamat dibaca sebagai `/modul/halaman/id`.
2. `index.php` mengecek rute, login, dan role, lalu memuat file di `module/`.
3. `class/` berisi `Database` (koneksi dan query), `Auth` (login dan role), `Barang` (CRUD, cari, pagination), `User` (kelola akun).

## Cara Menjalankan
1. Salin folder ke `htdocs`, lalu nyalakan Apache dan MySQL.
2. Buat database `uas_web`, lalu import `database.sql`.
3. Buka `http://localhost/uas_web/` (perlu internet untuk Tailwind CDN).

## Akun Demo
| Role | Username | Password |
|---|---|---|
| Admin | `admin` | `admin123` |
| User | `user` | `user123` |

## Screenshot
### Login
![Login](screenshots/02-login-admin.png)
![Login gagal](screenshots/01-login-gagal.png)
### Daftar dan Pagination
![Daftar admin](screenshots/03-daftar-admin.png)
![Pagination](screenshots/04-pagination.png)
### Cari dan Filter
![Cari](screenshots/05-cari.png)
![Filter](screenshots/06-filter.png)
![Cari dan filter](screenshots/07-cari-filter.png)
### Tambah
![Form tambah](screenshots/08-tambah.png)
![Hasil tambah](screenshots/09-tambah-hasil.png)
### Ubah
![Form ubah](screenshots/10-ubah.png)
![Hasil ubah](screenshots/11-ubah-hasil.png)
### Hapus
![Konfirmasi](screenshots/12-hapus-konfirmasi.png)
![Hasil hapus](screenshots/13-hapus-hasil.png)
### Role User
![Login user](screenshots/14-login-user.png)
![Daftar user](screenshots/15-daftar-user.png)

Akun **user** tidak memiliki tombol Tambah, Ubah, dan Hapus. User hanya dapat melihat, mencari, memfilter, dan berpindah halaman.

![Pagination user](screenshots/16-user-pagination.png)
![Cari dan filter user](screenshots/17-user-cari-filter.png)
![Hasil kosong](screenshots/18-user-kosong.png)
### Tampilan Mobile
<img src="screenshots/19-mobile-daftar.png" width="320" alt="Tampilan mobile">

### Buat Akun
![Link buat akun](screenshots/20-login-buat-akun.png)
![Username dipakai](screenshots/21-register-username-dipakai.png)
![Password pendek](screenshots/22-register-password-pendek.png)
![Form buat akun](screenshots/23-register-isi.png)
![Berhasil](screenshots/24-register-berhasil.png)
### Dashboard
![Dashboard user](screenshots/25-dashboard-user.png)
![Dashboard admin](screenshots/26-dashboard-admin.png)

## Tautan
- Video YouTube: https://www.youtube.com/watch?v=9bDXAeC_CzE
- Laporan: [Laporan_UAS_Gudangku.pdf](Laporan_UAS_Gudangku.pdf)
