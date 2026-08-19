# 📚 Sistem Informasi Perpustakaan

Aplikasi manajemen perpustakaan berbasis web menggunakan Laravel — mengelola data buku, kategori, peminjaman/pengembalian via QR Code, serta hak akses user berbasis role.

## Fitur

- Autentikasi (Login, Register, Logout, Lupa Password via email)
- Role & hak akses: Admin, Petugas, Anggota
- CRUD data buku & kategori
- Peminjaman & pengembalian buku dengan validasi stok otomatis
- Pinjam/kembalikan cepat lewat scan QR Code (kamera browser)
- Kelola user (khusus Admin)
- Dashboard ringkasan data
- Desain custom tema biru navy dengan layout sidebar

## Tech Stack

- **Backend:** Laravel 12 (PHP 8.3)
- **Database:** MySQL
- **Frontend:** Blade + CSS custom (font Poppins), tanpa Bootstrap/Tailwind
- **QR Code:** package `endroid/qr-code`
- **QR Scanner:** library JS `html5-qrcode`
- **Email:** SMTP via Mailtrap (untuk fitur lupa password saat development)

## Requirement

- PHP >= 8.3
- Composer
- MySQL
- Laragon / XAMPP / server lokal serupa

## Instalasi

```bash
# 1. Clone project
git clone <url-repo> perpustakaan
cd perpustakaan

# 2. Install dependency
composer install

# 3. Setup environment
cp .env.example .env
php artisan key:generate

# 4. Konfigurasi database di .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=perpustakaan
DB_USERNAME=root
DB_PASSWORD=

# 5. (Opsional) Konfigurasi email untuk fitur lupa password
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=isi_dari_mailtrap
MAIL_PASSWORD=isi_dari_mailtrap
MAIL_FROM_ADDRESS="noreply@perpustakaan.test"
MAIL_FROM_NAME="Perpustakaan"

# 6. Jalankan migration
php artisan migrate

# 7. (Opsional) Isi data contoh: 100 buku dari 10 kategori
php artisan db:seed

# 8. Copy CSS ke folder public
mkdir public/css
cp resources/css/app.css public/css/app.css

# 9. Jalankan server
php artisan serve
```

Buka `http://127.0.0.1:8000` di browser.

## Membuat Akun Admin

Registrasi hanya menghasilkan role `petugas` atau `anggota`. Untuk membuat admin, jalankan:

```bash
php artisan tinker
```

```php
App\Models\User::create(['name' => 'Admin', 'email' => 'admin@perpustakaan.test', 'password' => bcrypt('password123'), 'role' => 'admin']);
```

Atau, kalau sudah punya akun terdaftar, ubah role-nya:
```php
App\Models\User::where('email', 'email_anda@contoh.com')->update(['role' => 'admin']);
```

## Hak Akses

| Fitur                     | Admin | Petugas | Anggota                  |
|---                        |:---:  |:-----:  |:-----------------------: |
| Lihat Buku & Kategori     | ✅    | ✅     | ✅                       |
| Kelola Buku & Kategori    | ✅    | ❌     | ❌                       | 
| Meminjam Buku             | ✅    | ✅     | ✅                       |
| Proses Pengembalian       | ✅    | ✅     | ❌                       |
| Lihat Semua Peminjaman    | ✅    | ✅     | ❌ (hanya milik sendiri) |
| Kelola User               | ✅    | ❌     | ❌                       |

## Aturan Peminjaman

- Buku hanya bisa dipinjam kalau stok tersedia
- Satu user tidak bisa meminjam buku yang sama dua kali sebelum dikembalikan
- Maksimal 3 buku dipinjam sekaligus per user
- Batas pengembalian 7 hari sejak tanggal pinjam
- Stok otomatis berkurang/bertambah saat pinjam/kembali
- Hanya Admin & Petugas yang bisa memproses pengembalian

## Fitur QR Code

Setiap buku memiliki QR Code unik (terlihat di halaman Detail Buku) yang mengarah ke halaman aksi cepat:
- **Anggota** yang scan → langsung bisa pinjam buku (kalau stok tersedia & belum meminjam)
- **Admin/Petugas** yang scan → melihat daftar peminjam aktif buku tersebut & bisa memproses pengembalian

Scan bisa dilakukan lewat menu **Scan QR** menggunakan kamera browser.

## Struktur Folder Penting

app/
├── Http/Controllers/ → Auth, Dashboard, Buku, Category, Peminjaman, User, Qr
├── Http/Middleware/ → AdminMiddleware
└── Models/ → User, Category, Buku, Peminjaman

database/
├── migrations/ → Riwayat struktur tabel
└── seeders/BukuSeeder.php → 100 buku contoh dari 10 kategori

resources/
├── css/app.css → Sistem desain (token warna navy, font Poppins)
└── views/
├── layouts/ → app.blade.php (sidebar), guest.blade.php (auth)
├── auth/ → login, register, forgot-password, reset-password
├── buku/ → index, create, edit, show, scan
├── categories/ → index, create, edit
├── peminjaman/ → index
├── users/ → index
└── dashboard.blade.php, scan.blade.php

## Troubleshooting

**Halaman blank/kosong setelah login**

Cek apakah file view (`.blade.php`) yang relevan benar-benar berisi kode (bukan file kosong), lalu bersihkan cache:
```bash
php artisan view:clear
php artisan config:clear
```

**Style/CSS tidak muncul**

Pastikan `public/css/app.css` sudah ada dan sinkron dengan `resources/css/app.css`:
```bash
cp resources/css/app.css public/css/app.css
```

**Error terkait tabel/kolom tidak ditemukan**

Pastikan migration sudah dijalankan:
```bash
php artisan migrate
```

**Ikon pagination tampil terlalu besar**

Ini karena komponen pagination bawaan Laravel memakai class Tailwind, sedangkan project ini tidak memakai Tailwind. Sudah ditambal lewat CSS custom di `resources/css/app.css` (bagian `nav[role="navigation"]`).

## Lisensi

Project ini dibuat untuk keperluan pembelajaran.