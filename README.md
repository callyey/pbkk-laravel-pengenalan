# PBKK — Pengenalan Framework Laravel (Routing, Controller, Blade View, Eloquent MVC & Form Validasi)

Repositori ini berisi implementasi tugas **Pengenalan Framework Laravel** ([materi referensi](https://fajarbaskoro.blogspot.com/2019/04/pbkk-laravel.html)) yang mencakup:
1. Instalasi proyek **Laravel (`v9.52.24`)** dan konfigurasi lingkungan lokal (PHP `8.0+`, SQLite3 & MySQL).
2. Implementasi **Hello World** & **Halo Bro** langsung melalui *Closure Router* (`routes/web.php`).
3. Pemisahan logika ke **Controller** (`SiteController`) dan tampilan ke **Blade Template Engine** (`resources/views/halo_juga.blade.php`).
4. Implementasi alur lengkap **MVC + Eloquent ORM** (*Route → `ProductController` → Model `Product` → `resources/views/product/display.blade.php`*) sesuai slide PPT perkuliahan.
5. Implementasi **Form Registrasi & Validasi Laravel** (`RegistrationController` + Model `Registrant`) sesuai referensi *id-laravel.com* pada materi.

---

## Dokumentasi

### 1. Halaman Utama / Hub Pengenalan Laravel (`/`)
![Beranda PBKK Laravel](./docs/screenshots/laravel-beranda.png)

### 2. Hello World via Closure Router (`/hello-world`)
![Hello World Laravel](./docs/screenshots/laravel-hello-world.png)

### 3. Halo Bro via Closure Router (`/halo`)
![Halo Bro via Router](./docs/screenshots/laravel-halo-bro.png)

### 4. Halo Juga Bro via `SiteController` & Blade View (`/halo-juga`)
![Halo Juga Bro Blade View](./docs/screenshots/laravel-halo-juga.png)

### 5. Display Produk — Alur Lengkap MVC Eloquent (`/products`)
![Display Produk MVC Eloquent](./docs/screenshots/laravel-products.png)

### 6. Form Registrasi Disertai Validasi & Daftar Pendaftar (`/registrasi`)
![Form Registrasi & Validasi Laravel](./docs/screenshots/laravel-registrasi.png)

---

## Daftar Rute (`php artisan route:list`)

| Metode | URL | Nama Rute | Handler | Konsep yang Didemonstrasikan |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/` | `home` | `HomeController@index` | Halaman utama & navigasi seluruh modul Laravel |
| `GET` | `/hello-world` | `hello.world` | Closure (`routes/web.php`) | Respons HTML `<h1>Hello, World!</h1>` langsung dari router |
| `GET` | `/halo` | `halo.bro` | Closure (`routes/web.php`) | Respons teks `Halo, bro` langsung dari router |
| `GET` | `/halo-controller` | `halo.controller` | `SiteController@haloController` | Pemindahan logika respons dari router ke Controller |
| `GET` | `/halo-juga` | `halo.juga` | `SiteController@haloJuga` | Pemisahan tampilan menggunakan Blade View (`halo_juga.blade.php`) & parameter query `?nama=` |
| `GET` | `/products` | `products.index` | `ProductController@index` | Alur lengkap MVC: Route → Controller → Eloquent Model (`Product`) → `product/display.blade.php` |
| `GET` | `/registrasi` | `registrasi.index` | `RegistrationController@index` | Form registrasi & tabel daftar pendaftar tervalidasi |
| `POST` | `/registrasi` | `registrasi.store` | `RegistrationController@store` | Validasi server-side Laravel (`required`, `email`, `unique`, `regex`, `confirmed`) + `@csrf` + `Hash::make()` |

---

## Struktur Direktori Utama

```text
pbkk-laravel-pengenalan/
├── app/
│   ├── Http/Controllers/
│   │   ├── HomeController.php         # Halaman utama & ringkasan lingkungan
│   │   ├── SiteController.php         # Implementasi /halo-controller & /halo-juga
│   │   ├── ProductController.php      # Contoh MVC Eloquent Display Produk
│   │   └── RegistrationController.php # Form Registrasi & Validasi Laravel
│   └── Models/
│       ├── Product.php                # Model Eloquent tabel products
│       └── Registrant.php             # Model Eloquent tabel registrants
├── database/
│   ├── migrations/
│   │   └── 2026_01_01_000001_create_pbkk_tables.php
│   └── seeders/
│       └── DatabaseSeeder.php         # 6 produk contoh + 2 data pendaftar awal
├── docs/screenshots/                  # 6 gambar dokumentasi hasil implementasi
├── resources/views/
│   ├── layouts/app.blade.php          # Layout utama Bootstrap 5 & Font Awesome 6
│   ├── home.blade.php                 # Halaman beranda Hello World & arsitektur MVC
│   ├── halo_juga.blade.php            # Blade view untuk /halo-juga
│   ├── product/display.blade.php      # Blade view untuk /products
│   └── registrasi.blade.php           # Blade view Form Registrasi & Validasi
├── routes/web.php                     # Definisi seluruh rute aplikasi
├── database.sql                       # Skema & data awal untuk MySQL/MariaDB
├── server.php                         # Router script untuk PHP built-in server
└── run-app.ps1                        # Skrip peluncur cepat untuk Windows / XAMPP
```

---

## Cara Menjalankan

### Prasyarat
- PHP `>= 8.0.2` (ekstensi `intl`, `mbstring`, `openssl`, `pdo_sqlite` atau `pdo_mysql`)
- Composer (`composer install`)

### Opsi A — Menggunakan Skrip Cepat (Windows / XAMPP)
```powershell
composer install --no-dev
.\run-app.ps1
```
Skrip otomatis menyiapkan `.env`, `APP_KEY`, database SQLite (`database/database.sqlite`), menjalankan migrasi + seeder, dan membuka server di `http://127.0.0.1:8000`.

### Opsi B — Manual via Artisan CLI
```bash
composer install --no-dev
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```
Buka browser ke `http://127.0.0.1:8000`.

### Opsi C — Menggunakan MySQL / MariaDB (XAMPP)
1. Buat database `db_pbkk_laravel` di phpMyAdmin lalu impor `database.sql` (atau jalankan `php artisan migrate --seed`).
2. Ubah `.env` pada bagian `DB_CONNECTION=mysql` dan sesuaikan `DB_DATABASE=db_pbkk_laravel`, `DB_USERNAME`, serta `DB_PASSWORD`.
3. Jalankan `php artisan serve`.
