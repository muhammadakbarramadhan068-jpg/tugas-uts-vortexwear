# VortexWear

Aplikasi web custom baju (kaos, hoodie, jersey) berbasis **Laravel 12 + Bootstrap 5**. Customer memilih produk, bahan, ukuran, dan mengunggah desain; admin mengelola kategori, bahan, produk, dan memantau status produksi pesanan.

Tugas Pengganti UTS — Teknologi Internet, Semester 5.

## Fitur

- Autentikasi (login, register, logout, reset password) — `laravel/ui` + Bootstrap 5
- CRUD **Kategori** (`categories`)
- CRUD **Bahan** (`materials`) dengan harga tambahan
- CRUD **Produk** (`products`) dengan upload gambar mockup
- **Pesanan** (`orders`): customer buat pesanan + upload desain, total harga dihitung dari `(base_price + additional_price) x quantity`
- **Role**: `admin` melihat semua pesanan dan boleh mengubah status produksi; `customer` hanya melihat pesanannya sendiri
- Status produksi: `Pending` → `Cutting` → `Sewing` → `Shipped`
- **Authorization**: middleware `admin` (`app/Http/Middleware/EnsureUserIsAdmin.php`) membatasi CRUD kategori/bahan/produk ke admin; customer hanya bisa membuat, melihat, dan menghapus pesanannya sendiri
- UI monokrom (hitam/putih/abu), font DM Sans, tombol pill — konsisten dengan mockup statis di `web/mockup/custom-baju-bw.html`
- Proteksi CSRF (`@csrf`, `@method`), validasi form server-side, pesan error per-field

## Stack

| Komponen | Versi |
|---|---|
| PHP | 8.2+ |
| Laravel | 12 |
| Database | MySQL / SQLite |
| Frontend | Bootstrap 5.3.3 (CDN) + Blade + DM Sans |
| Auth scaffold | `laravel/ui` |

## Struktur database

```
users        id, name, email, password, role (admin|customer)
categories   id, name, description
materials    id, name, additional_price
products     id, category_id, name, description, base_price, mockup_image
orders       id, user_id, product_id, material_id, size, quantity, total_price, custom_design_image, status
```

Relasi: `products.category_id → categories.id`, `orders.user_id → users.id`, `orders.product_id → products.id`, `orders.material_id → materials.id`.

## Instalasi

```bash
composer install
cp .env.example .env
php artisan key:generate

# pilih salah satu: MySQL (isi DB_* di .env) atau SQLite
touch database/database.sqlite

php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Buka `http://localhost:8000`.

## Akun demo (hasil seeder)

| Role | Email | Password |
|---|---|---|
| Admin | `admin@cwear.com` | `password` |
| Customer | `user@cwear.com` | `password` |

Seeder juga membuat 3 kategori, 4 bahan, dan 3 produk contoh (gambar mockup SVG dibuat otomatis oleh seeder).

## Route utama

| Method | URI | Keterangan |
|---|---|---|
| GET | `/` | Katalog produk |
| GET/POST | `/login`, `/register` | Autentikasi |
| POST | `/logout` | Keluar |
| GET | `/home` | Redirect setelah login |
| resource | `/categories` | CRUD kategori (middleware `admin`) |
| resource | `/materials` | CRUD bahan (middleware `admin`) |
| resource | `/products` | CRUD produk (middleware `admin`) |
| GET/POST | `/orders`, `/orders/create`, `/orders` (store) | Pesanan customer |
| GET/PUT | `/orders/{order}/edit`, `/orders/{order}` | Update status (admin only) |
| DELETE | `/orders/{order}` | Hapus pesanan (admin atau pemilik) |

Semua route CRUD & pesanan dilindungi middleware `auth`.

## Test

```bash
php artisan test
```

`tests/Feature/VortexFlowTest.php` memverifikasi: guest ditolak dari `/orders`, admin bisa login dan membuka `/orders` + `/categories`, dan total harga pesanan dihitung benar.

## Struktur kode penting

```
app/Models/                     Category, Material, Product, Order, User
app/Http/Controllers/           CategoryController, MaterialController, ProductController, OrderController
app/Http/Controllers/Auth/      Login, Register, ForgotPassword, ResetPassword, ConfirmPassword, Verification
database/migrations/            tabel users, categories, materials, products, orders
database/seeders/               DatabaseSeeder (akun demo + data contoh)
resources/views/layouts/        app.blade.php (Bootstrap 5 + tema monokrom)
resources/views/{categories,materials,products,orders,auth}/
routes/web.php
```

## Catatan keamanan

- `.env` tidak di-commit (sudah ada di `.gitignore`)
- Upload file divalidasi tipe dan ukuran di controller
- Semua form memakai CSRF token; method spoofing (`@method('PUT')`) untuk update

## Nama Anggota
- Rifki Zaki Rabbani - 10124102
- Muhammmad Akbar Ramadhan - 10124117
