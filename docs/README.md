# 📚 PustakaMaya - Perpustakaan Digital

Selamat datang di **PustakaMaya**, sistem perpustakaan digital modern yang memudahkan pengelolaan koleksi buku dan peminjaman secara online. Aplikasi ini dibangun dengan PHP native dan MySQL, dirancang khusus untuk memberikan pengalaman yang smooth dan user-friendly.

## 👥 Tim Pengembang

Proyek ini dikembangkan oleh tim yang berdedikasi untuk menciptakan solusi perpustakaan digital yang efisien:

**Fullstack = Ni Komang Ayu Citra Lestari**

---

## ✨ Fitur Utama

### Untuk User (Peminjam)
- 🔐 Registrasi dan login dengan sistem keamanan password yang terenkripsi
- 📖 Browse katalog buku dengan kategori yang beragam
- 🔍 Pencarian buku berdasarkan judul
- 🎠 Carousel rekomendasi buku yang menarik
- 💳 Peminjaman buku dengan sistem real-time timestamp
- 📊 Dashboard pribadi untuk tracking buku yang dipinjam
- 👁️ Toggle password visibility untuk kemudahan login
- ⏰ Informasi waktu peminjaman dan jatuh tempo yang akurat

### Untuk Admin
- 🛡️ Login admin terpisah dengan keamanan tinggi
- 📚 Kelola buku (Create, Read, Update, Delete)
- 🏷️ Kelola kategori buku
- 👥 Kelola data pengguna
- 📈 Dashboard statistik lengkap (total buku, kategori, pengguna)
- 📋 Log aktivitas peminjaman real-time dengan timestamp
- 🎨 Interface modern dengan tema biru yang elegan
- ⚙️ Pengaturan sistem yang fleksibel

---

## 🗂️ Struktur Folder

Berikut adalah struktur folder dari project PustakaMaya:

```
PerpustakaanDigital/
│
├── admin/                          # Folder khusus admin panel
│   ├── buku.php                    # Kelola data buku (CRUD)
│   ├── kategori.php                # Kelola kategori buku (CRUD)
│   ├── pengguna.php                # Kelola data pengguna (CRUD)
│   ├── pengaturan.php              # Pengaturan sistem perpustakaan
│   ├── index.php                   # Dashboard admin utama
│   ├── dashboard_admin.php         # Dashboard alternatif dengan log aktivitas
│   ├── login_admin.php             # Halaman login khusus admin
│   └── create_admin.php            # Script pembuatan akun admin pertama
│
├── assets/                         # Semua file CSS, JavaScript, dan gambar
│   ├── dashboard_admin.css         # Style untuk admin panel
│   ├── dashboard_user.css          # Style untuk user dashboard
│   ├── detail_buku.css             # Style untuk halaman detail buku
│   ├── login.css                   # Style untuk login/register user
│   ├── login_admin.css             # Style untuk login admin
│   ├── modal_pinjam_buku.css       # Style untuk modal peminjaman
│   ├── peminjaman.css              # Style untuk halaman peminjaman
│   ├── style.css                   # Style utama aplikasi (navbar, hero, carousel)
│   ├── login.js                    # JavaScript untuk login
│   └── img/                        # Folder untuk menyimpan gambar
│       ├── cover/                  # Cover buku (upload dari admin)
│       └── README.md               # Panduan upload gambar
│
├── config/                         # Konfigurasi database dan koneksi
│   └── koneksi.php                 # Koneksi MySQL dan helper functions
│
├── docs/                           # Dokumentasi lengkap project
│   ├── README.md                   # Dokumentasi utama (file ini)
│   ├── FLOW_APP.md                 # Alur aplikasi dan flowchart
│   └── USER_GUIDE.md               # Panduan penggunaan untuk user & admin
│
├── src/                            # Source code utama aplikasi
│   ├── login.php                   # Login user (peminjam)
│   ├── register.php                # Registrasi user baru
│   ├── lupa_password.php           # Reset password
│   ├── logout.php                  # Proses logout (role-based redirect)
│   ├── dashboard_user.php          # Dashboard user dengan riwayat pinjaman
│   ├── detail_buku.php             # Detail lengkap informasi buku
│   ├── pinjam_buku.php             # Proses peminjaman buku (backend)
│   └── ambil_buku_kategori.php     # Filter buku berdasarkan kategori (AJAX)
│
└── index.php                       # Halaman utama (landing page dengan carousel)
```

**Penjelasan Folder:**

- **admin/** → Semua file yang berhubungan dengan admin panel dan management system
- **assets/** → File statis (CSS, JS, images) untuk styling dan interaktivitas
- **config/** → Konfigurasi koneksi database dan helper functions
- **docs/** → Dokumentasi lengkap project (README, FLOW, USER_GUIDE)
- **src/** → Source code untuk fitur user (login, register, dashboard, dll)
- **index.php** → Entry point aplikasi, landing page dengan carousel dan katalog buku

---

## 🚀 Cara Menjalankan Aplikasi

### Prasyarat
Sebelum menjalankan aplikasi, pastikan kamu sudah menginstall:
- **XAMPP** / **Laragon** / **WAMP** (atau web server PHP lainnya)
- **PHP** versi 7.4 atau lebih tinggi
- **MySQL** / **MariaDB**
- **Web Browser** modern (Chrome, Firefox, Edge, Safari)

### Langkah-Langkah Instalasi

#### 1️⃣ Clone atau Download Project
```bash
# Clone repository (jika menggunakan Git)
git clone https://github.com/whozkael/PerpustakaanDigital2025.git

# Atau download ZIP dan extract ke folder web server
# Contoh: C:/xampp/htdocs/ atau C:/laragon/www/
```

#### 2️⃣ Buat Database
1. Buka **Laragon** dan klik **"Database"** untuk membuka HeidiSQL atau phpMyAdmin
2. Klik **"New"** untuk membuat database baru
3. Beri nama database: `perpustakaan_digital`
4. Set Collation: `utf8mb4_general_ci`
5. Klik **"Create"**

#### 3️⃣ Import Struktur Database
1. Pilih database `perpustakaan_digital` yang baru dibuat
2. Klik tab **"Import"**
3. Klik **"Choose File"** dan pilih file SQL yang tersedia di repository
4. Klik **"Go"** untuk mengimport seluruh struktur database dan data awal

#### 4️⃣ Konfigurasi Database
1. Buka file `config/koneksi.php`
2. Sesuaikan konfigurasi database dengan setup kamu:

```php
$host = 'localhost';        // Biasanya localhost
$user = 'root';             // Username MySQL (default: root)
$pass = '';                 // Password MySQL (default: kosong di XAMPP)
$db   = 'perpustakaan_digital';  // Nama database
```

#### 5️⃣ Buat Akun Admin
Jalankan script `admin/create_admin.php` di browser untuk membuat akun admin pertama:
```
http://localhost/PerpustakaanDigital/admin/create_admin.php
```

#### 6️⃣ Jalankan Aplikasi
1. Pastikan **Apache** dan **MySQL** sudah running
2. Buka browser dan akses:
   - **Landing Page**: `http://localhost/PerpustakaanDigital/`
   - **Login User**: `http://localhost/PerpustakaanDigital/src/login.php`
   - **Login Admin**: `http://localhost/PerpustakaanDigital/admin/login_admin.php`

#### 7️⃣ Login Pertama Kali
**Admin:**
- Email: `admin@pustakamaya.com`
- Password: `password` (ganti setelah login pertama)

**User:**
- Registrasi akun baru melalui halaman register

---

## 🎨 Teknologi yang Digunakan

- **Backend**: PHP 7.4+
- **Database**: MySQL / MariaDB
- **Frontend**: HTML5, CSS3, JavaScript (Vanilla)
- **Icons**: Font Awesome 6.4.0
- **Font**: Google Fonts (Inter)
- **Design Pattern**: MVC-like structure
- **Security**: Password hashing dengan `password_hash()`, prepared statements

---

## 🔒 Keamanan

Aplikasi ini mengimplementasikan beberapa fitur keamanan:
- ✅ Password encryption menggunakan PHP `password_hash()`
- ✅ Session management untuk autentikasi
- ✅ Role-based access control (RBAC)
- ✅ SQL injection prevention dengan escape functions
- ✅ Validasi input di sisi server dan client
- ✅ Pemisahan login admin dan user

---

## 📝 Lisensi

Project ini dikembangkan untuk keperluan edukasi dan dapat digunakan secara bebas dengan tetap mencantumkan credit kepada pembuat.
