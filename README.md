# Gudangku: Aplikasi Inventaris Barang

> Project UAS Pemrograman Web, Universitas Pelita Bangsa

**Nama:** Nabila Lutfia Sari | **NIM:** 312510040 | **Kelas:** I253A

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
**Login**
<img width="1918" height="952" alt="02-login-admin" src="https://github.com/user-attachments/assets/9b40cd2e-0805-45dc-ac9d-ab0c703cebd5" />
**Login gagal**
<img width="1918" height="948" alt="01-login-gagal" src="https://github.com/user-attachments/assets/8e484b02-6fde-40e6-9654-3fd5bb90f99a" />

### Daftar dan Pagination
**Daftar admin**
<img width="1918" height="883" alt="03-daftar-admin" src="https://github.com/user-attachments/assets/5d28f121-be8e-4836-bd62-07b76f2dbe5b" />
**Pagination**
<img width="1918" height="943" alt="04-pagination" src="https://github.com/user-attachments/assets/1fe6540e-4542-429b-bf14-332e71562448" />
### Cari dan Filter
**Cari**
<img width="1918" height="928" alt="05-cari" src="https://github.com/user-attachments/assets/2cb8fff8-c5b8-4eb2-a3c7-c887f5101fd9" />
**Filter**
<img width="1918" height="942" alt="06-filter" src="https://github.com/user-attachments/assets/bb27c220-bfa6-4865-b6e3-6dbc487fa416" />
**Cari dan filter**<img width="1918" height="951" alt="07-cari-filter" src="https://github.com/user-attachments/assets/6f2bfaca-4315-455a-838b-c36d73679109" />
### Tambah 
**Form tambah**
<img width="1918" height="943" alt="08-tambah" src="https://github.com/user-attachments/assets/d8dfe769-abba-46f5-8d32-234b2b2c2329" />
**Hasil tambah**
<img width="1918" height="943" alt="09-tambah-hasil" src="https://github.com/user-attachments/assets/f889dc32-33dd-400d-8e47-405d2aa5bbdf" />

### Ubah
**Form ubah**
<img width="1914" height="955" alt="10-ubah" src="https://github.com/user-attachments/assets/ffd5e49b-c775-40b8-b8be-1bb562aed35a" />
**Hasil ubah**
<img width="1918" height="951" alt="11-ubah-hasil" src="https://github.com/user-attachments/assets/864e1b6c-d9e2-49d0-b5ce-b28ee550bf93" />
### Hapus
**Konfirmasi**
<img width="1918" height="951" alt="12-hapus-konfirmasi" src="https://github.com/user-attachments/assets/7b470920-e494-4bd8-a807-9574616ca961" />
**Hasil hapus**
<img width="1918" height="936" alt="13-hapus-hasil" src="https://github.com/user-attachments/assets/5c28d59b-1030-4cfd-835f-9ce01263b3aa" />

### Role User
**Login user**
<img width="1918" height="940" alt="14-login-user" src="https://github.com/user-attachments/assets/4d9cf5ab-6fb5-4778-8b38-277e10ab49c5" />
**Daftar user**
<img width="1918" height="889" alt="15-daftar-user" src="https://github.com/user-attachments/assets/c019cd78-ff81-4029-8d09-c1826baf1f3d" />

Akun **user** tidak memiliki tombol Tambah, Ubah, dan Hapus. User hanya dapat melihat, mencari, memfilter, dan berpindah halaman.

**Pagination user**
<img width="1918" height="942" alt="16-user-pagination" src="https://github.com/user-attachments/assets/d2eae4a8-1da1-44ca-9d0f-15e1288e794b" />
**Cari dan filter user**
<img width="1918" height="940" alt="17-user-cari-filter" src="https://github.com/user-attachments/assets/49f9d2f4-0f84-423b-8dd7-7a1a102194de" />
**Hasil kosong**
<img width="1918" height="940" alt="18-user-kosong" src="https://github.com/user-attachments/assets/498c4459-ef86-4cfc-a19a-a3559c200760" />

### Tampilan Mobile
<img src="screenshots/19-mobile-daftar.png" width="320" alt="Tampilan mobile">

### Buat Akun
**Link buat aku**
<img width="1918" height="946" alt="20-login-buat-akun" src="https://github.com/user-attachments/assets/8470a26d-2d7c-4ed2-af24-da244b66b918" />

**Username dipakai**
<img width="1918" height="946" alt="21-register-username-dipakai" src="https://github.com/user-attachments/assets/fa5fd329-e7da-40cd-a18d-dcf7a0fcda63" />

**Password pendek**
<img width="1918" height="948" alt="22-register-password-pendek" src="https://github.com/user-attachments/assets/464821a6-a27f-4d32-98bb-3dad13252aa2" />

**Form buat akun**
<img width="1918" height="945" alt="23-register-isi" src="https://github.com/user-attachments/assets/702e3dd4-8516-4ffa-8b44-f7a885007f86" />

**Berhasil**
<img width="1918" height="940" alt="24-register-berhasil" src="https://github.com/user-attachments/assets/b07b159b-2cc3-4443-bac3-4b0dcec4595d" />

### Dashboard
**Dashboard user**
<img width="1918" height="943" alt="25-dashboard-user" src="https://github.com/user-attachments/assets/f13d1eb3-72ee-471e-b90e-6f160c47f1eb" />

**Dashboard admin**
<img width="1918" height="943" alt="26-dashboard-admin" src="https://github.com/user-attachments/assets/d9313e3a-6aea-49ec-9b0f-f013c0c507b2" />

## Tautan
- Video YouTube: https://www.youtube.com/watch?v=9bDXAeC_CzE
- Laporan: https://github.com/user-attachments/files/37071538/Laporan_UAS_Gudangku.pdf
