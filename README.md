# DONATECH

**Sistem Informasi Pengelolaan Donasi dan Penyaluran Bantuan Berbasis Web dengan Fitur Transparansi Dana**

Big Project Pemrograman Web: Program Studi Teknologi Informasi, Fakultas Teknik, Universitas Muhammadiyah Purworejo.

| Teknologi | Fungsi |
|---|---|
| Laravel 13 | Backend, autentikasi, CRUD |
| Blade | Template halaman (template utama) |
| Tailwind CSS 4 | Desain antarmuka |
| Vue.js 3 | Satu komponen kecil: tombol hapus + kotak konfirmasi |
| MySQL | Database |

Tidak memakai Livewire, Breeze, Jetstream, Filament, atau starter kit lain. Autentikasi ditulis sendiri.

---

## 1. Kebutuhan

- **PHP 8.3 atau lebih baru** (Laravel 13 tidak berjalan di PHP 8.2). Cek dengan `php -v`.
  Pengguna XAMPP: pakai XAMPP versi dengan PHP 8.3+, atau Laragon.
- Composer 2
- Node.js 20+ dan npm
- MySQL / MariaDB

## 2. Instalasi

```bash
# 1. Ekstrak ZIP / clone repository lalu masuk ke folder project
cd donatech-project

# 2. Install dependency PHP (folder vendor/)
composer install

# 3. Buat file .env
cp .env.example .env          # Windows CMD: copy .env.example .env
php artisan key:generate

# 4. Buat database "donatech" di phpMyAdmin, sesuaikan DB_* di .env, lalu:
php artisan migrate --seed

# 5. Install dependency frontend dan build CSS/JS
npm install
npm run build                 # atau "npm run dev" selama coding

# 6. Jalankan
php artisan serve
```

Buka http://localhost:8000

> File ZIP sudah berisi hasil build di `public/build`, jadi langkah 5 bisa dilewati kalau hanya ingin mencoba. Setelah mengubah file Blade/CSS/Vue, jalankan lagi `npm run build` (atau biarkan `npm run dev` berjalan).

Reset database ke data contoh kapan saja dengan `php artisan migrate:fresh --seed`.

### Akun demo (password semuanya: `password`)

| Email | Role | Akses |
|---|---|---|
| admin@donatech.test | Admin | Semua menu |
| pengelola@donatech.test | Pengelola Penyaluran | Dashboard, Penerima, Penyaluran |
| donatur@donatech.test | Donatur | Donasi & riwayat donasi |

---

## 3. Pembagian Modul CRUD

| Anggota | Modul | Controller | View |
|---|---|---|---|
| Anggota 1 | Program Donasi + Kategori | `Admin/ProgramController`, `Admin/CategoryController` | `admin/programs/*`, `admin/categories/*` |
| Anggota 2 | Penerima Bantuan | `Admin/BeneficiaryController` | `admin/beneficiaries/*` |
| Anggota 3 | Transaksi Donasi | `Admin/DonationController`, `DonationCheckoutController` | `admin/donations/*`, `donations/show` |
| Anggota 4 | Penyaluran Bantuan (+ Transparansi) | `Admin/DistributionController`, `TransparencyController` | `admin/distributions/*`, `transparency` |
| **Kelompok** | Register, Login, Lupa/Reset Password, Logout, Role | `Auth/*`, `Middleware/RoleMiddleware` | `auth/*`, `layouts/*` |

Setiap file modul diberi komentar `[ANGGOTA n]` di bagian atasnya. Migration dan model juga terpisah per modul:

- Anggota 1: `create_categories_table`, `create_programs_table`, `Models/Category`, `Models/Program`
- Anggota 2: `create_beneficiaries_table`, `Models/Beneficiary`
- Anggota 3: `create_donations_table`, `Models/Donation`
- Anggota 4: `create_distributions_table`, `Models/Distribution`

### Fitur halaman index (semua modul)
Tabel, kolom pencarian, pagination, tombol tambah, edit, dan hapus dengan dialog konfirmasi (komponen Vue).

### Aturan bisnis untuk transparansi
- Program yang sudah punya transaksi tidak bisa dihapus; statusnya diubah menjadi *Ditutup*.
- Transaksi berstatus *Berhasil* tidak bisa dihapus.
- Total penyaluran sebuah program tidak boleh melebihi dana yang sudah terkumpul.
- Kategori yang masih dipakai, dan penerima yang punya riwayat penyaluran, tidak bisa dihapus.

---

## 4. Alur donasi

1. Donatur membuka detail program, mengisi form donasi (form Blade biasa), lalu menekan **Donasi**.
2. Donasi tersimpan dengan status **Menunggu** dan donatur melihat nomor rekening tujuan.
3. Setelah dana diterima, admin membuka menu **Transaksi Donasi → Edit** dan mengubah status menjadi **Berhasil**.
4. Donasi berstatus Berhasil otomatis masuk ke halaman **Transparansi Dana**.

## 5. Vue.js

Blade adalah template utama. Vue hanya dipakai untuk satu komponen:

| Komponen | Dipakai di | Fungsi |
|---|---|---|
| `ConfirmDelete.vue` | Semua tabel admin | Tombol hapus + kotak konfirmasi |

---

## 6. Alur kerja GitHub

Repository: `donatech-project`. Disarankan:

1. Ketua membuat repo, lalu push **kerangka + autentikasi** (pekerjaan kelompok).
2. Setiap anggota membuat branch sendiri, misalnya `fitur/program-donasi`, lalu commit file modulnya secara bertahap:
   ```bash
   git checkout -b fitur/program-donasi
   git add app/Models/Program.php database/migrations/*programs* ...
   git commit -m "feat: add donation program CRUD"
   git push origin fitur/program-donasi
   ```
3. Buat Pull Request ke `main`, lalu anggota lain me-review.

Contoh pesan commit: `feat: add donor transaction module`, `feat: add beneficiary management`, `feat: add fund distribution module`, `fix: validate distribution amount`.

> Setiap anggota wajib memahami isi modulnya sendiri karena akan ditanya saat presentasi.

---

## 7. Struktur folder penting

```
app/
├── Http/Controllers/
│   ├── Admin/          CRUD panel admin (4 modul) + Dashboard
│   ├── Auth/           Register, Login, Lupa & Reset Password
│   ├── Account/        Riwayat donasi donatur
│   └── *.php           Halaman publik dan form donasi
├── Http/Middleware/RoleMiddleware.php
├── Models/             User, Category, Program, Beneficiary, Donation, Distribution
└── Support/helpers.php rupiah(), percent()
database/migrations, database/seeders/DatabaseSeeder.php
resources/views/        Blade (layouts, auth, admin, publik)
resources/js/components Komponen Vue
routes/web.php
```
