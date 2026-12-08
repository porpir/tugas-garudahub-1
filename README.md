# Garuda-Hub (Refactored to Laravel MVC)

Aplikasi lelang proyek IT berbasis web yang telah di-refactor dari PHP Native (*spaghetti code*) menjadi arsitektur **MVC** menggunakan framework **Laravel** dan **Eloquent ORM**.

## Fitur Utama
- **Autentikasi & Multi-Role**: Registrasi dan login untuk peran `klien`, `developer`, dan `admin` menggunakan hashing password bawaan Laravel.
- **Manajemen Proyek (Full CRUD)**: Klien dapat membuat, melihat, mengedit, dan menghapus proyek lelang selama lelang masih terbuka (`isOpen()`).
- **Sistem Penawaran (Full CRUD)**: Developer dapat mengajukan, melihat, mengedit, dan menghapus penawaran harga, durasi pengerjaan, dan proposal selama lelang masih terbuka.
- **Pemilihan Pemenang**: Klien pemilik proyek dapat memilih satu penawaran pemenang yang otomatis menutup status lelang proyek dan memperbarui status penawaran (`Menang`, `Kalah`, `Menunggu`).
- **Dasbor & Panel Admin**: Dasbor khusus sesuai peran pengguna serta panel admin untuk mengelola peran/akun pengguna dan menghapus proyek.

## Arsitektur & Relasi Database (ERD)
```text
+------------------+       1:N       +-------------------+       1:N       +--------------------+
|      users       |---------------->|     projects      |---------------->|        bids        |
+------------------+                 +-------------------+                 +--------------------+
| id (PK)          |                 | id (PK)           |                 | id (PK)            |
| name             |                 | client_id (FK)    |                 | project_id (FK)    |
| email (UNIQUE)   |                 | judul             |                 | developer_id (FK)  |
| password         |                 | deskripsi         |                 | harga              |
| role (enum)      |                 | kategori          |                 | durasi             |
+------------------+                 | budget_min        |                 | proposal           |
         |                           | budget_max        |                 | is_winner (bool)   |
         |                           | batas_lelang      |                 +--------------------+
         |                           | status (enum)     |                           ^
         +---------------------------------------------------------------------------+
                                              1:N (developer_id)

````

## Pemenuhan Requirement UAS Praktikum PWEB
````
| Requirement | Implementasi |
|---|---|
| CRUD dengan database (min. 2 tabel berelasi) | Tabel `users`, `projects`, `bids` (relasi 1:N). CRUD proyek (`ProjectController`), CRUD penawaran (`BidController`), kelola user (`AdminController`). |
| Blade layouting | `layouts/app.blade.php` memakai `@yield('title')` & `@yield('content')`, serta `@include` untuk `partials/navbar`, `partials/flash`, dan `partials/footer`. Semua halaman memakai `@extends('layouts.app')` + `@section`. |
| Middleware | `auth` & `guest` (bawaan Laravel), `role` (kustom: `App\Http\Middleware\EnsureUserHasRole`), dan `SecurityHeaders`. |
| Role & hak akses | `klien`, `developer`, `admin`, dibatasi lewat middleware `role:...` di `routes/web.php` dan otorisasi kepemilikan data di controller. |

### Hak akses per role
| Role | Hak akses |
|---|---|
| Guest | Melihat daftar proyek & detail proyek, login, register |
| Klien | Dasbor, buat/edit/hapus proyek miliknya, pilih pemenang lelang |
| Developer | Dasbor, ajukan/edit/hapus penawaran miliknya |
| Admin | Panel admin: ubah role user, hapus user, hapus proyek |

### Akun demo (setelah `php artisan db:seed`, password semua: `password`)
- Admin: `admin@example.com`
- Klien: `budi@example.com`
- Developer: `dewi@example.com`

## Cara Menjalankan
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```
