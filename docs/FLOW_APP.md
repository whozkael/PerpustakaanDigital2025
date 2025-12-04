# 🔄 FLOW_APP.md - Alur Aplikasi PustakaMaya

Dokumen ini menjelaskan secara detail alur kerja aplikasi perpustakaan digital PustakaMaya, mulai dari proses autentikasi hingga interaksi antar role yang berbeda.

---

## 📋 Daftar Isi
1. [Alur Autentikasi](#alur-autentikasi)
2. [Alur User (Peminjam)](#alur-user-peminjam)
3. [Alur Admin](#alur-admin)
4. [Interaksi Antar Role](#interaksi-antar-role)
5. [Database Flow](#database-flow)

---

## 🔐 Alur Autentikasi

### 1. Registrasi User Baru

```
START
  ↓
User mengakses halaman Register (src/register.php)
  ↓
User mengisi form:
  - Nama Lengkap
  - Username
  - Email
  - Password
  - Konfirmasi Password
  ↓
Klik tombol "Daftar"
  ↓
Sistem melakukan validasi:
  ├─ Semua field terisi? ─→ NO ─→ Tampilkan error "Semua field wajib diisi"
  ├─ Format email valid? ─→ NO ─→ Tampilkan error "Format email tidak valid"
  ├─ Password = Konfirmasi? ─→ NO ─→ Tampilkan error "Konfirmasi password tidak sama"
  ├─ Username sudah ada? ─→ YES ─→ Tampilkan error "Username sudah digunakan"
  └─ Email sudah ada? ─→ YES ─→ Tampilkan error "Email sudah terdaftar"
  ↓
YES (semua validasi passed)
  ↓
Sistem hash password dengan password_hash()
  ↓
Insert ke database:
  - username
  - PASSWORD (hashed)
  - ROLE = 'peminjam'
  - nama_lengkap
  - email
  ↓
Tampilkan pesan sukses: "Registrasi berhasil! Silakan login."
  ↓
User diarahkan untuk login
  ↓
END
```

### 2. Login User (Peminjam)

```
START
  ↓
User mengakses halaman Login (src/login.php)
  ↓
User mengisi:
  - Email
  - Password (bisa di-toggle untuk melihat password)
  ↓
Klik tombol "Masuk"
  ↓
Sistem melakukan validasi:
  ├─ Email & password terisi? ─→ NO ─→ Error "Email dan password wajib diisi"
  ├─ Format email valid? ─→ NO ─→ Error "Format email tidak valid"
  └─ Query: SELECT * FROM users WHERE email='...' AND ROLE != 'admin'
      ├─ Email tidak ditemukan? ─→ Error "Email tidak ditemukan atau bukan akun user"
      └─ Email ditemukan
          ↓
        Ambil password hash dari database
          ↓
        password_verify(input_password, hash_from_db)
          ├─ Password salah? ─→ Error "Password salah"
          └─ Password benar
              ↓
            Buat session:
              - $_SESSION['user_id'] = user id
              - $_SESSION['username'] = username
              - $_SESSION['email'] = email
              - $_SESSION['role'] = ROLE
              ↓
            Redirect ke index.php (Landing Page)
              ↓
            END (Login Berhasil)
```

### 3. Login Admin

```
START
  ↓
Admin mengakses halaman Login Admin (admin/login_admin.php)
  ↓
Admin mengisi:
  - Email
  - Password (dengan toggle visibility)
  ↓
Klik tombol "Masuk ke Admin Panel"
  ↓
Sistem melakukan validasi:
  ├─ Email & password terisi? ─→ NO ─→ Error
  ├─ Format email valid? ─→ NO ─→ Error
  └─ Query: SELECT * FROM users WHERE email='...' AND ROLE = 'admin'
      ├─ Email tidak ditemukan? ─→ Error "Email tidak terdaftar sebagai admin"
      └─ Email ditemukan
          ↓
        password_verify(input_password, hash_from_db)
          ├─ Password salah? ─→ Error "Password salah"
          └─ Password benar
              ↓
            Buat session:
              - $_SESSION['user_id'] = admin id
              - $_SESSION['username'] = admin username
              - $_SESSION['email'] = admin email
              - $_SESSION['role'] = 'admin'
              ↓
            Redirect ke admin/index.php (Dashboard Admin)
              ↓
            END (Login Admin Berhasil)
```

### 4. Lupa Password

```
START
  ↓
User/Admin mengakses halaman Lupa Password (src/lupa_password.php)
  ↓
Input:
  - Email terdaftar
  - Password baru
  - Konfirmasi password baru
  ↓
Klik "Reset Password"
  ↓
Validasi:
  ├─ Semua field terisi? ─→ NO ─→ Error
  ├─ Format email valid? ─→ NO ─→ Error
  ├─ Password = Konfirmasi? ─→ NO ─→ Error
  └─ Email terdaftar di database? ─→ NO ─→ Error "Email tidak ditemukan"
  ↓
YES
  ↓
Hash password baru dengan password_hash()
  ↓
UPDATE users SET password='...' WHERE email='...'
  ↓
Tampilkan pesan sukses: "Password berhasil direset! Silakan login dengan password baru."
  ↓
END
```

### 5. Logout

```
START
  ↓
User/Admin klik tombol "Logout"
  ↓
Sistem mengakses src/logout.php
  ↓
Cek role dari session:
  ├─ ROLE = 'admin' ─→ Redirect ke admin/login_admin.php
  └─ ROLE = 'peminjam' ─→ Redirect ke src/login.php
  ↓
session_destroy()
  ↓
Clear semua session variables
  ↓
END (User/Admin logout)
```

---

## 👤 Alur User (Peminjam)

### 1. Browse Katalog Buku (Landing Page)

```
START (index.php)
  ↓
Tampilkan Navbar:
  ├─ Belum login? ─→ Tampilkan tombol "Login" dan "Daftar"
  └─ Sudah login? ─→ Tampilkan "Selamat datang, [username]" + link "Dashboard"
  ↓
Tampilkan Hero Section:
  - Gradient background biru
  - Tagline perpustakaan
  - Tombol "Jelajahi Kategori"
  ↓
Tampilkan Carousel Rekomendasi Buku (2 baris):
  ├─ Baris 1: Scroll ke kanan (60 detik per loop)
  └─ Baris 2: Scroll ke kiri (60 detik per loop)
  ↓
Query: SELECT * FROM buku ORDER BY created_at DESC LIMIT 10
  ↓
Render buku dalam carousel
  ↓
Tampilkan Section "Buku Populer":
  ├─ Filter berdasarkan kategori (JavaScript)
  ├─ Search bar untuk cari buku
  └─ Grid layout buku
  ↓
Query: SELECT b.*, k.nama_kategori FROM buku b 
       LEFT JOIN kategori_buku k ON b.kategori_id = k.id
  ↓
User bisa:
  ├─ Filter berdasarkan kategori
  ├─ Search berdasarkan judul
  └─ Klik buku untuk lihat detail
  ↓
END
```

### 2. Lihat Detail Buku

```
START
  ↓
User klik buku dari katalog
  ↓
Redirect ke src/detail_buku.php?id=[buku_id]
  ↓
Query: SELECT b.*, k.nama_kategori 
       FROM buku b 
       LEFT JOIN kategori_buku k ON b.kategori_id = k.id
       WHERE b.id = [buku_id]
  ↓
Tampilkan:
  ├─ Cover buku (300px width)
  ├─ Judul buku
  ├─ Penulis
  ├─ Penerbit
  ├─ Tahun terbit
  ├─ Kategori
  ├─ Jumlah halaman
  ├─ ISBN
  ├─ Status stok:
  │   ├─ Stok > 0 ─→ Badge hijau "Tersedia"
  │   └─ Stok = 0 ─→ Badge merah "Habis"
  ├─ Sinopsis
  └─ Tombol aksi:
      ├─ "Pinjam Buku" (jika tersedia dan user login)
      └─ "Kembali ke Katalog"
  ↓
User klik "Pinjam Buku"
  ↓
JavaScript check:
  ├─ User belum login? ─→ Redirect ke src/login.php
  └─ User sudah login
      ↓
    JavaScript check role:
      ├─ ROLE = 'admin'? ─→ Tampilkan modal error: "Admin tidak dapat meminjam buku"
      └─ ROLE = 'peminjam'? ─→ Tampilkan modal konfirmasi peminjaman
  ↓
Modal menampilkan:
  - Cover buku
  - Judul buku
  - Tanggal pinjam (hari ini)
  - Tanggal kembali (7 hari dari sekarang)
  - Form konfirmasi
  ↓
User klik "Ya, Pinjam"
  ↓
Submit ke src/pinjam_buku.php
  ↓
[Lanjut ke flow Proses Peminjaman]
```

### 3. Proses Peminjaman Buku

```
START (src/pinjam_buku.php)
  ↓
Cek session:
  └─ User belum login? ─→ Redirect ke src/login.php
  ↓
Ambil data dari POST:
  - buku_id
  - user_id (dari session)
  ↓
Query: SELECT * FROM buku WHERE id = [buku_id]
  ↓
Validasi:
  ├─ Buku tidak ditemukan? ─→ Error "Buku tidak ditemukan"
  ├─ Stok = 0? ─→ Error "Stok habis"
  └─ User role = 'admin'? ─→ Error "Admin tidak dapat meminjam buku"
  ↓
Semua validasi passed
  ↓
Hitung tanggal:
  - tanggal_pinjam = today (DATE)
  - waktu_pinjam = now (TIME dengan date('H:i:s'))
  - tanggal_kembali = today + 7 hari
  ↓
INSERT INTO peminjaman:
  - user_id
  - buku_id
  - tanggal_pinjam
  - waktu_pinjam (real-time)
  - tanggal_kembali
  - status = 'dipinjam'
  ↓
UPDATE buku SET stok = stok - 1 WHERE id = [buku_id]
  ↓
Set session sukses: "Buku berhasil dipinjam!"
  ↓
Redirect ke src/dashboard_user.php
  ↓
END
```

### 4. Dashboard User

```
START (src/dashboard_user.php)
  ↓
Cek session:
  └─ User belum login? ─→ Redirect ke src/login.php
  ↓
Query data peminjaman:
  SELECT p.*, b.judul, b.cover_image, p.tanggal_pinjam, p.waktu_pinjam, p.tanggal_kembali
  FROM peminjaman p
  JOIN buku b ON p.buku_id = b.id
  WHERE p.user_id = [user_id]
  ORDER BY p.tanggal_pinjam DESC, p.waktu_pinjam DESC
  ↓
Untuk setiap peminjaman:
  ├─ Tampilkan cover buku
  ├─ Judul buku
  ├─ Tanggal pinjam + waktu pinjam (format: d/m/Y H:i)
  ├─ Tanggal kembali
  ├─ Status:
  │   ├─ status = 'dikembalikan' ─→ Badge hijau "Sudah Dikembalikan"
  │   ├─ sekarang > tanggal_kembali ─→ Badge merah "Terlambat" + hitung denda
  │   └─ status = 'dipinjam' ─→ Badge kuning "Sedang Dipinjam"
  └─ Hitung denda (jika terlambat):
      - hari_terlambat = (sekarang - tanggal_kembali) / (60*60*24)
      - denda = hari_terlambat * 1000
  ↓
Tampilkan statistik:
  - Total buku dipinjam
  - Buku sedang dipinjam
  - Buku terlambat
  ↓
END
```

---

## 👨‍💼 Alur Admin

### 1. Dashboard Admin

```
START (admin/index.php)
  ↓
Cek session:
  ├─ User belum login? ─→ Redirect ke admin/login_admin.php
  └─ Role != 'admin'? ─→ Redirect ke admin/login_admin.php
  ↓
Query statistik:
  ├─ Total buku: SELECT COUNT(*) FROM buku
  ├─ Total kategori: SELECT COUNT(*) FROM kategori_buku
  └─ Total pengguna: SELECT COUNT(*) FROM users
  ↓
Tampilkan stat cards dengan icon:
  ├─ 📚 Total Buku
  ├─ 🏷️ Total Kategori
  └─ 👥 Total Pengguna
  ↓
Query log aktivitas (10 terakhir):
  SELECT p.*, u.username, b.judul, p.waktu_pinjam
  FROM peminjaman p
  JOIN users u ON p.user_id = u.id
  JOIN buku b ON p.buku_id = b.id
  ORDER BY p.tanggal_pinjam DESC, p.waktu_pinjam DESC
  LIMIT 10
  ↓
Untuk setiap aktivitas:
  ├─ Username peminjam
  ├─ Judul buku
  ├─ Tanggal pinjam + waktu (real-time)
  ├─ Tanggal kembali
  ├─ Status:
  │   ├─ 'dikembalikan' ─→ "Sudah Dikembalikan"
  │   ├─ Terlambat ─→ "Terlambat" + denda
  │   └─ 'dipinjam' ─→ "Sedang Dipinjam"
  └─ Denda (jika ada)
  ↓
Sidebar menu:
  ├─ Dashboard (aktif)
  ├─ Kelola Buku
  ├─ Kelola Kategori
  ├─ Kelola Pengguna
  ├─ Pengaturan
  └─ Logout
  ↓
END
```

### 2. Kelola Buku (CRUD)

#### 2a. Read (Lihat Data Buku)

```
START (admin/buku.php)
  ↓
Cek autentikasi admin
  ↓
Query semua buku:
  SELECT b.*, k.nama_kategori 
  FROM buku b
  LEFT JOIN kategori_buku k ON b.kategori_id = k.id
  ORDER BY b.created_at DESC
  ↓
Tampilkan dalam tabel:
  ├─ No
  ├─ Cover (thumbnail)
  ├─ Judul
  ├─ Penulis
  ├─ Kategori
  ├─ Stok
  └─ Aksi: [Edit] [Hapus]
  ↓
Filter kategori (JavaScript):
  - Dropdown kategori
  - Filter real-time berdasarkan pilihan
  ↓
Tombol "Tambah Buku Baru"
  ↓
END
```

#### 2b. Create (Tambah Buku)

```
START
  ↓
Admin klik "Tambah Buku Baru"
  ↓
Tampilkan form modal/halaman:
  ├─ Judul buku *
  ├─ Penulis *
  ├─ Penerbit
  ├─ Tahun terbit
  ├─ ISBN
  ├─ Kategori (dropdown) *
  ├─ Jumlah halaman
  ├─ Stok *
  ├─ Sinopsis (textarea)
  └─ Upload cover image
  ↓
Admin mengisi form dan klik "Simpan"
  ↓
Validasi:
  ├─ Field required terisi? ─→ NO ─→ Error
  ├─ Cover diupload? ─→ YES ─→ Validasi file:
  │   ├─ Ekstensi jpg/jpeg/png? ─→ NO ─→ Error
  │   ├─ Size < 2MB? ─→ NO ─→ Error
  │   └─ Upload ke assets/img/cover/
  └─ Kategori valid?
  ↓
INSERT INTO buku:
  - judul, penulis, penerbit, tahun_terbit, isbn
  - kategori_id, jumlah_halaman, stok, sinopsis
  - cover_image (filename)
  ↓
Tampilkan pesan sukses: "Buku berhasil ditambahkan!"
  ↓
Refresh halaman, tampilkan buku baru di tabel
  ↓
END
```

#### 2c. Update (Edit Buku)

```
START
  ↓
Admin klik tombol "Edit" pada buku tertentu
  ↓
Query data buku: SELECT * FROM buku WHERE id = [buku_id]
  ↓
Tampilkan form dengan data ter-populate:
  - Semua field terisi dengan data existing
  - Preview cover image yang ada
  ↓
Admin mengubah data yang diinginkan
  ↓
Klik "Update"
  ↓
Validasi sama seperti Create
  ↓
Jika upload cover baru:
  ├─ Hapus cover lama dari folder
  └─ Upload cover baru
  ↓
UPDATE buku SET 
  judul='...', penulis='...', etc
  WHERE id = [buku_id]
  ↓
Tampilkan pesan sukses: "Buku berhasil diperbarui!"
  ↓
Refresh tabel
  ↓
END
```

#### 2d. Delete (Hapus Buku)

```
START
  ↓
Admin klik tombol "Hapus" pada buku tertentu
  ↓
Tampilkan modal konfirmasi:
  "Apakah Anda yakin ingin menghapus buku '[judul_buku]'?"
  ↓
Admin klik "Ya, Hapus"
  ↓
Cek constraint:
  ├─ Ada peminjaman aktif untuk buku ini?
  │   └─ YES ─→ Error "Buku tidak dapat dihapus, masih ada peminjaman aktif"
  └─ NO
      ↓
    Ambil nama file cover dari database
      ↓
    DELETE FROM buku WHERE id = [buku_id]
      ↓
    Hapus file cover dari folder assets/img/cover/
      ↓
    Tampilkan pesan sukses: "Buku berhasil dihapus!"
      ↓
    Refresh tabel
      ↓
    END
```

### 3. Kelola Kategori (CRUD)

```
START (admin/kategori.php)
  ↓
[Flow mirip dengan Kelola Buku, namun lebih sederhana]
  ↓
Operasi yang tersedia:
  ├─ Read: Tampilkan semua kategori (id, nama_kategori, deskripsi)
  ├─ Create: Form tambah kategori (nama, deskripsi)
  ├─ Update: Edit kategori existing
  └─ Delete: Hapus kategori (cek jika ada buku yang menggunakan)
  ↓
Validasi delete:
  ├─ Ada buku dengan kategori_id ini?
  │   └─ YES ─→ Error "Kategori tidak dapat dihapus, masih digunakan oleh buku"
  └─ NO ─→ DELETE FROM kategori_buku WHERE id = [id]
  ↓
END
```

### 4. Kelola Pengguna (CRUD)

```
START (admin/pengguna.php)
  ↓
Query: SELECT * FROM users ORDER BY created_at DESC
  ↓
Tampilkan tabel:
  ├─ No
  ├─ Username
  ├─ Nama Lengkap
  ├─ Email
  ├─ Role (admin/peminjam)
  ├─ Tanggal Daftar
  └─ Aksi: [Edit] [Hapus]
  ↓
Filter by role (dropdown):
  - Semua
  - Admin
  - Peminjam
  ↓
Operasi CRUD:
  ├─ Create: Tambah user baru (username, password, role, nama, email)
  ├─ Read: Lihat data user
  ├─ Update: Edit data user (bisa ubah role)
  └─ Delete: Hapus user
      ├─ Cek jika user punya peminjaman aktif
      └─ Konfirmasi hapus
  ↓
END
```

### 5. Pengaturan Sistem

```
START (admin/pengaturan.php)
  ↓
Tampilkan form pengaturan:
  ├─ Nama Perpustakaan
  ├─ Alamat
  ├─ No. Telepon
  ├─ Email Kontak
  ├─ Durasi peminjaman (default 7 hari)
  ├─ Denda per hari (default Rp 1.000)
  └─ Max buku per user
  ↓
Admin ubah setting
  ↓
Klik "Simpan Pengaturan"
  ↓
Update ke database atau config file
  ↓
Tampilkan pesan sukses
  ↓
END
```

---

## 🔄 Interaksi Antar Role

### User ↔ Database

```
User Actions → Database Operations:

1. Registrasi:
   User Input → INSERT INTO users → Success Message

2. Login:
   User Credentials → SELECT FROM users → Verify → Create Session

3. Browse Buku:
   User View → SELECT FROM buku + kategori_buku → Display

4. Pinjam Buku:
   User Request → INSERT INTO peminjaman + UPDATE buku (stok-1) → Confirmation

5. Lihat Dashboard:
   User Access → SELECT FROM peminjaman + buku → Display History
```

### Admin ↔ Database

```
Admin Actions → Database Operations:

1. Login Admin:
   Admin Credentials → SELECT FROM users WHERE ROLE='admin' → Verify → Session

2. CRUD Buku:
   - Create: Form → INSERT INTO buku → Success
   - Read: Access → SELECT FROM buku → Display
   - Update: Form → UPDATE buku → Success
   - Delete: Confirm → DELETE FROM buku → Success

3. CRUD Kategori:
   - Similar flow dengan tabel kategori_buku

4. CRUD Pengguna:
   - Similar flow dengan tabel users

5. View Statistics:
   Admin Access → COUNT queries → Display Dashboard

6. View Log Aktivitas:
   Admin Access → SELECT peminjaman + JOIN → Display Activity Log
```

### Admin ↔ User (Indirect)

```
Admin Actions yang Mempengaruhi User:

1. Admin menambah buku baru:
   Admin → INSERT buku → Buku muncul di katalog user

2. Admin mengubah stok:
   Admin → UPDATE buku.stok → Availability berubah untuk user

3. Admin menghapus buku:
   Admin → DELETE buku → Buku tidak tersedia di katalog

4. Admin mengubah kategori:
   Admin → UPDATE kategori → Filter di user berubah

5. Admin mengubah role user:
   Admin → UPDATE users.ROLE → User akses berubah

6. Admin melihat aktivitas peminjaman:
   Admin → SELECT peminjaman → Monitor user activity
```

### System ↔ Database (Automated)

```
Automated Processes:

1. Session Management:
   Login → CREATE session → Timeout → DESTROY session

2. Timestamp Recording:
   Pinjam Buku → INSERT waktu_pinjam = date('H:i:s') → Auto timestamp

3. Status Calculation:
   Dashboard Access → Compare tanggal_kembali vs now() → Calculate status

4. Denda Calculation:
   View Peminjaman → IF terlambat → Calculate: days * 1000

5. Stock Management:
   Pinjam → stok - 1
   Kembalikan → stok + 1

6. Constraint Enforcement:
   Delete Attempt → CHECK foreign keys → Allow/Deny
```

---

## 💾 Database Flow

### Entity Relationship Flow

```
users (1) ──────── (N) peminjaman
  │
  └─ ROLE determines access level

kategori_buku (1) ────── (N) buku
  │
  └─ Categories organize books

buku (1) ──────── (N) peminjaman
  │
  └─ Stock affected by borrowing

peminjaman (transaction table)
  ├─ Links users and buku
  ├─ Records tanggal_pinjam (DATE)
  ├─ Records waktu_pinjam (TIME) - Real-time
  ├─ Records tanggal_kembali (DATE)
  └─ Tracks status (dipinjam/dikembalikan)
```

### Transaction Flow Example: Meminjam Buku

```
BEGIN TRANSACTION
  ↓
1. SELECT buku WHERE id = [buku_id]
   └─ Check stok > 0
  ↓
2. INSERT INTO peminjaman
   VALUES (user_id, buku_id, today, now(), today+7days, 'dipinjam')
  ↓
3. UPDATE buku
   SET stok = stok - 1
   WHERE id = [buku_id]
  ↓
COMMIT TRANSACTION
  ↓
Success: User has borrowed the book
```

### Data Flow Diagram

```
┌─────────────┐
│   Landing   │
│    Page     │
└──────┬──────┘
       │
       ├─────────┐
       ↓         ↓
   ┌──────┐  ┌──────┐
   │ User │  │Admin │
   │Login │  │Login │
   └──┬───┘  └───┬──┘
      │          │
      ↓          ↓
┌───────────┐ ┌──────────────┐
│   User    │ │    Admin     │
│ Dashboard │ │  Dashboard   │
└─────┬─────┘ └──────┬───────┘
      │              │
      ↓              ↓
┌───────────┐ ┌──────────────┐
│  Browse   │ │     CRUD     │
│   Books   │ │  Operations  │
└─────┬─────┘ └──────┬───────┘
      │              │
      ↓              ↓
┌───────────┐ ┌──────────────┐
│  Borrow   │ │   Manage     │
│   Book    │ │  Users/Books │
└─────┬─────┘ └──────┬───────┘
      │              │
      └──────┬───────┘
             ↓
      ┌────────────┐
      │  Database  │
      │   MySQL    │
      └────────────┘
```

---

## 🎯 Key Takeaways

1. **Pemisahan Role yang Jelas**
   - User (peminjam) hanya bisa browse dan pinjam buku
   - Admin punya full control untuk CRUD operations
   - Role diverifikasi di setiap akses halaman

2. **Security Measures**
   - Password di-hash dengan `password_hash()`
   - Session-based authentication
   - Role-based access control
   - Input validation di server dan client

3. **Real-time Features**
   - Timestamp peminjaman dengan waktu_pinjam (TIME)
   - Status otomatis berdasarkan tanggal
   - Denda otomatis dihitung

4. **User Experience**
   - Toggle password visibility
   - Filter dan search real-time
   - Modal confirmation untuk aksi penting
   - Feedback message untuk setiap aksi

5. **Data Integrity**
   - Foreign key constraints
   - Transaction untuk operasi peminjaman
   - Validasi stok sebelum pinjam
   - Check peminjaman aktif sebelum delete

---

**Catatan**: Flow ini bisa berkembang sesuai kebutuhan aplikasi. Pastikan untuk selalu dokumentasikan perubahan yang dilakukan!

*Terakhir diupdate: 3 Desember 2025*
