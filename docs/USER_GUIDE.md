# 📖 USER_GUIDE.md - Panduan Penggunaan PustakaMaya

Selamat datang di panduan lengkap penggunaan sistem perpustakaan digital **PustakaMaya**! Dokumen ini akan membantu kamu memahami cara menggunakan semua fitur yang tersedia, baik sebagai user (peminjam) maupun admin.

---

## 📋 Daftar Isi
1. [Panduan untuk User (Peminjam)](#panduan-untuk-user-peminjam)
2. [Panduan untuk Admin](#panduan-untuk-admin)
3. [Tips & Trik](#tips--trik)
4. [FAQ (Pertanyaan yang Sering Ditanyakan)](#faq)
5. [Troubleshooting](#troubleshooting)

---

## 👤 Panduan untuk User (Peminjam)

### 🚀 Langkah 1: Registrasi Akun

Sebelum bisa meminjam buku, kamu harus punya akun terlebih dahulu. Begini caranya:

1. **Buka halaman utama** PustakaMaya di browser kamu
   - URL: `http://localhost/PerpustakaanDigital/`

2. **Klik tombol "Daftar"** di navbar (pojok kanan atas)
   - Atau langsung ke: `http://localhost/PerpustakaanDigital/src/register.php`

3. **Isi form registrasi** dengan data lengkap:
   ```
   📝 Nama Lengkap    : Isi dengan nama lengkap kamu
   👤 Username        : Buat username unik (contoh: johndoe123)
   📧 Email           : Gunakan email aktif (contoh: john@email.com)
   🔒 Password        : Buat password yang kuat (min. 6 karakter)
   🔓 Konfirmasi Pass : Ketik ulang password yang sama
   ```

4. **Klik tombol "Daftar"**

5. **Tunggu pesan sukses**: "Registrasi berhasil! Silakan login."

6. Selesai! Akun kamu sudah dibuat dengan role **"peminjam"**

**💡 Tips Registrasi:**
- Gunakan email yang valid, mungkin akan digunakan untuk notifikasi di masa depan
- Buat password yang mudah diingat tapi sulit ditebak orang lain
- Username harus unik, jika sudah dipakai akan muncul error
- Pastikan password dan konfirmasi password sama persis

---

### 🔐 Langkah 2: Login ke Akun

Setelah registrasi, waktunya login:

1. **Klik tombol "Login"** di navbar
   - Atau ke: `http://localhost/PerpustakaanDigital/src/login.php`

2. **Masukkan kredensial:**
   ```
   📧 Email    : Email yang kamu daftarkan
   🔒 Password : Password kamu
   ```

3. **Toggle Password** (opsional):
   - Klik icon 👁️ (mata) di sebelah kanan field password
   - Untuk melihat password yang kamu ketik
   - Klik lagi untuk menyembunyikan

4. **Klik tombol "Masuk"**

5. Jika berhasil, kamu akan diarahkan ke **halaman utama**
   - Navbar sekarang menampilkan: "Selamat datang, [username kamu]"
   - Ada link baru: "Dashboard" untuk melihat riwayat pinjaman

**🚨 Perhatian:**
- Jika email/password salah, akan muncul pesan error
- Pastikan kamu login sebagai **user**, bukan admin
- Halaman login user berbeda dengan login admin

---

### 📚 Langkah 3: Browse Katalog Buku

Setelah login, mari explore koleksi buku yang tersedia:

#### A. Carousel Rekomendasi Buku

Di halaman utama, kamu akan lihat **2 baris carousel** yang menampilkan buku-buku terbaru:
- **Baris atas**: Bergerak dari kiri ke kanan
- **Baris bawah**: Bergerak dari kanan ke kiri
- Carousel berjalan **otomatis** dan **tidak berhenti**

**Cara menggunakan:**
1. Lihat buku yang menarik di carousel
2. **Klik cover buku** untuk melihat detail lengkap
3. Carousel akan terus berputar, jadi santai aja!

#### B. Section Buku Populer

Scroll ke bawah untuk melihat **grid buku populer**:

**Fitur Filter Kategori:**
1. Lihat tombol-tombol kategori di atas grid buku:
   ```
   [Semua] [Fiksi] [Non-Fiksi] [Sejarah] [Teknologi] dst...
   ```
2. **Klik kategori** yang kamu mau
   - Tombol akan berubah warna (biru) = kategori aktif
   - Buku di bawah akan otomatis difilter
3. Klik **"Semua"** untuk reset filter

**Fitur Search:**
1. Lihat search bar di atas grid buku
2. **Ketik judul buku** yang kamu cari
3. Hasil akan muncul **real-time** saat kamu mengetik
4. Kombinasikan dengan filter kategori untuk hasil lebih spesifik!

**Contoh Penggunaan:**
```
Mau cari buku "Harry Potter"?
1. Klik kategori "Fiksi"
2. Ketik "harry" di search bar
3. Voila! Buku Harry Potter muncul (kalau ada di database)
```

---

### 🔍 Langkah 4: Lihat Detail Buku

Setelah menemukan buku yang menarik:

1. **Klik cover buku** atau **judul buku**

2. Kamu akan dibawa ke **halaman detail buku** yang menampilkan:
   ```
   📖 Cover Buku (ukuran besar)
   📝 Judul Buku
   ✍️ Penulis
   🏢 Penerbit
   📅 Tahun Terbit
   🏷️ Kategori
   📄 Jumlah Halaman
   🔢 ISBN
   📊 Status Stok:
       ✅ "Tersedia" (badge hijau) = bisa dipinjam
       ❌ "Habis" (badge merah) = stok kosong
   📚 Sinopsis lengkap
   ```

3. **Tombol aksi** yang tersedia:
   - 📘 **"Pinjam Buku"** = Untuk meminjam buku (jika stok tersedia)
   - 🔙 **"Kembali ke Katalog"** = Kembali ke halaman utama

---

### 📤 Langkah 5: Meminjam Buku

Ini bagian yang paling seru! Mari pinjam buku:

#### Proses Peminjaman:

1. **Di halaman detail buku**, pastikan status stok **"Tersedia"**

2. **Klik tombol "Pinjam Buku"**

3. **Modal konfirmasi** akan muncul dengan info:
   ```
   📖 Cover & Judul Buku
   📅 Tanggal Pinjam    : Hari ini
   📅 Tanggal Kembali   : 7 hari dari sekarang
   ⏰ Waktu Peminjaman  : Otomatis tercatat (real-time)
   
   ⚠️ "Pastikan Anda mengembalikan buku tepat waktu untuk menghindari denda"
   ```

4. **Klik "Ya, Pinjam"** untuk konfirmasi
   - Atau **"Batal"** jika berubah pikiran

5. Sistem akan memproses:
   - ✅ Mencatat peminjaman dengan timestamp real-time
   - ✅ Mengurangi stok buku (stok - 1)
   - ✅ Menambahkan ke riwayat pinjaman kamu

6. **Redirect otomatis** ke dashboard kamu
   - Pesan sukses: "Buku berhasil dipinjam!"

#### 🚫 Kondisi Khusus:

**Jika kamu belum login:**
- Modal tidak akan muncul
- Kamu akan diarahkan ke halaman login
- Setelah login, balik lagi ke halaman buku dan ulangi

**Jika stok habis:**
- Tombol "Pinjam Buku" tidak aktif/disabled
- Status menampilkan badge merah "Habis"
- Kamu harus tunggu sampai ada yang mengembalikan

**Jika kamu login sebagai admin (by mistake):**
- Modal error akan muncul: "Admin tidak dapat meminjam buku"
- Admin hanya bisa mengelola, tidak bisa pinjam
- Gunakan akun user untuk meminjam

---

### 📊 Langkah 6: Melihat Dashboard Pribadi

Setelah berhasil meminjam buku, cek riwayat pinjaman kamu:

1. **Klik "Dashboard"** di navbar (setelah login)
   - Atau ke: `http://localhost/PerpustakaanDigital/src/dashboard_user.php`

2. **Dashboard menampilkan:**

   **A. Statistik Cepat:**
   ```
   📚 Total Buku Dipinjam    : Jumlah total semua peminjaman
   📖 Sedang Dipinjam        : Buku yang belum dikembalikan
   ⚠️ Buku Terlambat         : Buku yang melewati tanggal kembali
   ```

   **B. Riwayat Peminjaman:**
   
   Setiap card peminjaman menampilkan:
   ```
   📖 Cover Buku
   📝 Judul Buku
   📅 Tanggal Pinjam    : Format dd/mm/yyyy HH:mm (dengan waktu real-time!)
   📅 Tanggal Kembali   : Deadline pengembalian
   
   📊 Status (dengan badge berwarna):
       🟢 "Sudah Dikembalikan" = Buku sudah kembali
       🟡 "Sedang Dipinjam"    = Buku masih dipinjam, belum jatuh tempo
       🔴 "Terlambat"          = Melewati tanggal kembali + info denda
   
   💰 Denda (jika terlambat):
       "Denda: Rp X.XXX"
       Dihitung: (hari terlambat) × Rp 1.000
   ```

3. **Contoh Tampilan:**
   ```
   ┌─────────────────────────────────────┐
   │ 📖 Harry Potter and the...          │
   │                                      │
   │ 📅 Dipinjam : 01/12/2025 14:30      │
   │ 📅 Kembali  : 08/12/2025            │
   │                                      │
   │ Status: 🟡 Sedang Dipinjam          │
   └─────────────────────────────────────┘
   
   ┌─────────────────────────────────────┐
   │ 📖 The Lord of the Rings            │
   │                                      │
   │ 📅 Dipinjam : 20/11/2025 09:15      │
   │ 📅 Kembali  : 27/11/2025            │
   │                                      │
   │ Status: 🔴 Terlambat                │
   │ 💰 Denda: Rp 6.000 (6 hari)         │
   └─────────────────────────────────────┘
   ```

4. **Riwayat diurutkan** dari peminjaman terbaru ke terlama

---

### 🔓 Langkah 7: Logout

Selesai menggunakan aplikasi? Jangan lupa logout:

1. **Klik tombol "Logout"** di navbar (pojok kanan atas)

2. Sistem akan:
   - Menghapus semua session kamu
   - Redirect ke halaman login user
   - Navbar kembali menampilkan tombol "Login" dan "Daftar"

3. Selesai! Akun kamu aman.

**💡 Tips Keamanan:**
- Selalu logout jika menggunakan komputer/browser umum
- Jangan save password di browser publik
- Tutup semua tab browser setelah logout

---

### 🔄 Fitur Lupa Password

Lupa password? Tenang, ada solusinya:

1. **Di halaman login**, klik link **"Lupa Password?"**
   - Atau ke: `http://localhost/PerpustakaanDigital/src/lupa_password.php`

2. **Isi form reset password:**
   ```
   📧 Email terdaftar          : Email akun kamu
   🔑 Password baru            : Buat password baru
   🔓 Konfirmasi password baru : Ketik ulang password baru
   ```

3. **Toggle password** untuk melihat yang kamu ketik (icon 👁️)

4. **Klik "Reset Password"**

5. Sistem akan:
   - Cek email di database
   - Update password kamu dengan password baru (di-hash)
   - Tampilkan pesan sukses

6. **Login dengan password baru** kamu!

**⚠️ Catatan:**
- Email harus terdaftar di sistem
- Password baru harus sama dengan konfirmasi
- Password lama akan diganti permanen

---

## 👨‍💼 Panduan untuk Admin

### 🔐 Langkah 1: Login Admin

Admin punya portal login tersendiri:

1. **Akses halaman login admin:**
   - URL: `http://localhost/PerpustakaanDigital/admin/login_admin.php`
   - Atau klik link khusus admin (jika ada)

2. **Tampilan login admin** berbeda dari user:
   - Ada icon 🛡️ (shield) untuk indikasi admin
   - Title: "Admin Panel Login"
   - Background dengan tema admin

3. **Masukkan kredensial admin:**
   ```
   📧 Email Admin : Email dengan role 'admin'
   🔒 Password    : Password admin
   ```

4. **Toggle password** (icon 👁️) untuk lihat password

5. **Klik "Masuk ke Admin Panel"**

6. Jika berhasil, masuk ke **Dashboard Admin**

**🚨 Penting:**
- Hanya akun dengan role **"admin"** yang bisa login di sini
- Akun user biasa tidak bisa akses admin panel
- Jaga kredensial admin dengan baik!

---

### 📊 Langkah 2: Dashboard Admin

Setelah login, kamu akan melihat dashboard dengan overview lengkap:

#### A. Header Dashboard
```
🏠 Dashboard Admin
👤 Selamat datang, [username admin]
```

#### B. Statistik Cards

Tiga card utama menampilkan statistik real-time:

```
┌──────────────────┐  ┌──────────────────┐  ┌──────────────────┐
│ 📚 Total Buku    │  │ 🏷️ Total Kategori│  │ 👥 Total Pengguna│
│                  │  │                  │  │                  │
│      150         │  │       12         │  │       85         │
└──────────────────┘  └──────────────────┘  └──────────────────┘
```

**Arti statistik:**
- **Total Buku**: Jumlah semua buku di database
- **Total Kategori**: Jumlah kategori buku yang ada
- **Total Pengguna**: Jumlah user terdaftar (admin + peminjam)

#### C. Log Aktivitas Peminjaman

Tabel aktivitas real-time menampilkan **10 peminjaman terakhir**:

```
┌─────┬───────────┬──────────────────┬──────────────┬──────────────┬─────────────┬────────┐
│ No  │ Username  │ Judul Buku       │ Tgl Pinjam   │ Tgl Kembali  │ Status      │ Denda  │
├─────┼───────────┼──────────────────┼──────────────┼──────────────┼─────────────┼────────┤
│  1  │ john123   │ Harry Potter     │ 03/12/2025   │ 10/12/2025   │ Dipinjam    │ Rp 0   │
│     │           │                  │ 14:30        │              │             │        │
├─────┼───────────┼──────────────────┼──────────────┼──────────────┼─────────────┼────────┤
│  2  │ jane456   │ Lord of Rings    │ 01/12/2025   │ 08/12/2025   │ Terlambat   │ Rp 2K  │
│     │           │                  │ 09:15        │              │             │        │
└─────┴───────────┴──────────────────┴──────────────┴──────────────┴─────────────┴────────┘
```

**Fitur Log Aktivitas:**
- Menampilkan **timestamp real-time** (tanggal + jam peminjaman)
- Status otomatis: Dipinjam / Terlambat / Dikembalikan
- Denda otomatis dihitung untuk peminjaman terlambat
- Diurutkan dari aktivitas terbaru

#### D. Sidebar Menu

Menu navigasi di sebelah kiri:
```
🛡️ Admin Panel
├─ 📊 Dashboard (kamu di sini)
├─ 📚 Kelola Buku
├─ 🏷️ Kelola Kategori
├─ 👥 Kelola Pengguna
├─ ⚙️ Pengaturan
└─ 🚪 Logout (tombol merah)
```

---

### 📚 Langkah 3: Kelola Buku

Klik **"Kelola Buku"** di sidebar untuk masuk ke halaman CRUD buku.

#### A. Melihat Daftar Buku (Read)

**Tampilan utama:**
- Tabel dengan semua buku di database
- Kolom: No, Cover (thumbnail), Judul, Penulis, Kategori, Stok, Aksi

**Fitur filter:**
1. **Dropdown filter kategori** di atas tabel
2. Pilih kategori untuk filter buku
3. Pilih "Semua Kategori" untuk reset

**Contoh tabel:**
```
┌────┬─────────┬─────────────────────┬────────────┬──────────┬──────┬────────────┐
│ No │ Cover   │ Judul               │ Penulis    │ Kategori │ Stok │ Aksi       │
├────┼─────────┼─────────────────────┼────────────┼──────────┼──────┼────────────┤
│ 1  │ [img]   │ Harry Potter        │ J.K Rowling│ Fiksi    │  5   │ ✏️ Edit    │
│    │         │                     │            │          │      │ 🗑️ Hapus   │
├────┼─────────┼─────────────────────┼────────────┼──────────┼──────┼────────────┤
│ 2  │ [img]   │ Clean Code          │ Robert C.  │ Teknologi│  3   │ ✏️ Edit    │
│    │         │                     │ Martin     │          │      │ 🗑️ Hapus   │
└────┴─────────┴─────────────────────┴────────────┴──────────┴──────┴────────────┘
```

#### B. Menambah Buku Baru (Create)

**Langkah-langkah:**

1. **Klik tombol "Tambah Buku Baru"** (biasanya di atas tabel)

2. **Modal/Form akan muncul** dengan field berikut:
   ```
   📝 Judul Buku *        : [masukkan judul lengkap]
   ✍️ Penulis *           : [nama penulis]
   🏢 Penerbit            : [nama penerbit]
   📅 Tahun Terbit        : [YYYY, contoh: 2024]
   🔢 ISBN                : [nomor ISBN unik]
   🏷️ Kategori *          : [pilih dari dropdown]
   📄 Jumlah Halaman      : [angka]
   📚 Stok *              : [jumlah stok tersedia]
   📖 Sinopsis            : [deskripsi buku]
   🖼️ Cover Buku         : [upload file gambar]
   
   * = wajib diisi
   ```

3. **Isi semua field** dengan data yang benar

4. **Upload cover buku:**
   - Klik tombol "Choose File"
   - Pilih gambar dari komputer (JPG, JPEG, PNG)
   - Maksimal ukuran: 2MB
   - Rekomendasi: 300x400 px atau rasio 3:4

5. **Klik "Simpan"** atau "Tambah Buku"

6. **Sistem akan validasi:**
   - Field wajib terisi?
   - Format file gambar valid?
   - Ukuran file tidak melebihi batas?

7. **Jika valid:**
   - File cover diupload ke folder `assets/img/cover/`
   - Data buku disimpan ke database
   - Pesan sukses: "Buku berhasil ditambahkan!"
   - Tabel di-refresh, buku baru muncul

**💡 Tips Menambah Buku:**
- Pastikan ISBN unik (tidak duplikat)
- Gunakan gambar cover berkualitas baik
- Tulis sinopsis yang menarik (untuk menarik user)
- Set stok sesuai jumlah fisik buku yang ada

#### C. Mengedit Buku (Update)

**Langkah-langkah:**

1. **Pada buku yang mau diedit**, klik tombol **✏️ "Edit"**

2. **Modal/Form edit** akan muncul dengan **data buku sudah terisi**:
   - Semua field sudah otomatis terisi dengan data existing
   - Preview cover buku yang sekarang ditampilkan

3. **Ubah data** yang ingin kamu update:
   - Bisa ubah judul, penulis, stok, dll
   - Bisa ganti cover (upload file baru)
   - Atau hanya update stok saja

4. **Untuk ganti cover:**
   - Upload file gambar baru
   - Cover lama akan otomatis dihapus dan diganti

5. **Klik "Update"** atau "Simpan Perubahan"

6. **Sistem akan:**
   - Validasi input baru
   - Update database
   - Hapus cover lama jika ada upload baru
   - Simpan cover baru
   - Tampilkan pesan sukses: "Buku berhasil diperbarui!"

7. **Tabel di-refresh** dengan data yang sudah diupdate

**💡 Tips Edit Buku:**
- Jika tidak ganti cover, jangan upload file baru
- Hati-hati saat ubah stok (pastikan sesuai fisik)
- Double check sebelum klik Update

#### D. Menghapus Buku (Delete)

**Langkah-langkah:**

1. **Pada buku yang mau dihapus**, klik tombol **🗑️ "Hapus"**

2. **Modal konfirmasi** akan muncul:
   ```
   ⚠️ Peringatan!
   
   Apakah Anda yakin ingin menghapus buku:
   "Harry Potter and the Philosopher's Stone"?
   
   Tindakan ini tidak dapat dibatalkan!
   
   [Batal]  [Ya, Hapus]
   ```

3. **Klik "Ya, Hapus"** untuk konfirmasi
   - Atau **"Batal"** jika berubah pikiran

4. **Sistem akan cek:**
   - Apakah ada peminjaman aktif untuk buku ini?
   - Jika **YES** → Error: "Buku tidak dapat dihapus, masih ada peminjaman aktif"
   - Jika **NO** → Lanjutkan proses hapus

5. **Jika bisa dihapus:**
   - Data buku dihapus dari database
   - File cover dihapus dari folder
   - Pesan sukses: "Buku berhasil dihapus!"
   - Tabel di-refresh, buku hilang dari daftar

**🚨 Perhatian:**
- **Tidak bisa hapus buku yang sedang dipinjam!**
- Tunggu sampai semua peminjaman selesai
- Data yang dihapus tidak bisa dikembalikan
- Pastikan yakin sebelum hapus

---

### 🏷️ Langkah 4: Kelola Kategori

Klik **"Kelola Kategori"** di sidebar untuk masuk halaman CRUD kategori.

#### A. Melihat Daftar Kategori (Read)

**Tampilan tabel:**
```
┌────┬────────────────┬────────────────────────────────────────────┬────────────┐
│ No │ Nama Kategori  │ Deskripsi                                  │ Aksi       │
├────┼────────────────┼────────────────────────────────────────────┼────────────┤
│ 1  │ Fiksi          │ Buku cerita rekaan dan novel               │ ✏️ Edit    │
│    │                │                                            │ 🗑️ Hapus   │
├────┼────────────────┼────────────────────────────────────────────┼────────────┤
│ 2  │ Teknologi      │ Buku tentang programming, IT, dan gadget   │ ✏️ Edit    │
│    │                │                                            │ 🗑️ Hapus   │
└────┴────────────────┴────────────────────────────────────────────┴────────────┘
```

#### B. Menambah Kategori Baru (Create)

**Langkah-langkah:**

1. **Klik "Tambah Kategori Baru"**

2. **Isi form:**
   ```
   🏷️ Nama Kategori * : [contoh: "Science Fiction"]
   📝 Deskripsi       : [contoh: "Buku fiksi ilmiah tentang masa depan"]
   ```

3. **Klik "Simpan"**

4. **Sistem validasi:**
   - Nama kategori tidak boleh kosong
   - Nama kategori harus unik (tidak duplikat)

5. **Jika valid:**
   - Data disimpan ke tabel `kategori_buku`
   - Pesan sukses muncul
   - Kategori baru muncul di tabel dan dropdown filter

**💡 Tips:**
- Buat nama kategori yang jelas dan mudah dipahami
- Deskripsi membantu admin lain memahami kategori

#### C. Mengedit Kategori (Update)

**Langkah-langkah:**

1. **Klik ✏️ "Edit"** pada kategori yang mau diubah

2. **Form edit** muncul dengan data terisi

3. **Ubah nama atau deskripsi**

4. **Klik "Update"**

5. **Sistem update** database dan refresh tabel

#### D. Menghapus Kategori (Delete)

**Langkah-langkah:**

1. **Klik 🗑️ "Hapus"** pada kategori

2. **Konfirmasi** muncul

3. **Sistem cek:**
   - Apakah ada buku yang menggunakan kategori ini?
   - Jika **YES** → Error: "Kategori tidak dapat dihapus, masih digunakan oleh buku"
   - Jika **NO** → Kategori dihapus

**🚨 Perhatian:**
- Tidak bisa hapus kategori yang sedang dipakai buku
- Pindahkan buku ke kategori lain dulu, baru bisa hapus

---

### 👥 Langkah 5: Kelola Pengguna

Klik **"Kelola Pengguna"** di sidebar untuk manage user.

#### A. Melihat Daftar User (Read)

**Tampilan tabel:**
```
┌────┬───────────┬────────────┬──────────────────┬──────────┬──────────────┬────────────┐
│ No │ Username  │ Nama       │ Email            │ Role     │ Tgl Daftar   │ Aksi       │
├────┼───────────┼────────────┼──────────────────┼──────────┼──────────────┼────────────┤
│ 1  │ admin     │ Admin      │ admin@mail.com   │ admin    │ 01/12/2025   │ ✏️ Edit    │
│    │           │            │                  │          │              │ 🗑️ Hapus   │
├────┼───────────┼────────────┼──────────────────┼──────────┼──────────────┼────────────┤
│ 2  │ john123   │ John Doe   │ john@mail.com    │ peminjam │ 02/12/2025   │ ✏️ Edit    │
│    │           │            │                  │          │              │ 🗑️ Hapus   │
└────┴───────────┴────────────┴──────────────────┴──────────┴──────────────┴────────────┘
```

**Fitur filter:**
- Dropdown filter berdasarkan role: Semua / Admin / Peminjam

#### B. Menambah User Baru (Create)

**Langkah-langkah:**

1. **Klik "Tambah Pengguna Baru"**

2. **Isi form:**
   ```
   👤 Username *       : [username unik]
   📧 Email *          : [email valid]
   🔒 Password *       : [password]
   📝 Nama Lengkap *   : [nama user]
   🛡️ Role *           : [pilih: admin / peminjam]
   ```

3. **Klik "Simpan"**

4. **Sistem:**
   - Validasi input
   - Hash password
   - Insert ke database
   - Pesan sukses muncul

**💡 Tips:**
- Hati-hati saat set role "admin" (jangan sembarangan)
- Password akan di-hash otomatis
- Username dan email harus unik

#### C. Mengedit User (Update)

**Langkah-langkah:**

1. **Klik ✏️ "Edit"** pada user

2. **Form edit** muncul dengan data terisi

3. **Kamu bisa ubah:**
   - Nama lengkap
   - Email
   - Role (upgrade peminjam jadi admin, atau sebaliknya)
   - Password (jika perlu reset)

4. **Klik "Update"**

**💡 Use Case:**
- Promote user biasa jadi admin
- Reset password user yang lupa
- Update data kontak user

#### D. Menghapus User (Delete)

**Langkah-langkah:**

1. **Klik 🗑️ "Hapus"** pada user

2. **Konfirmasi** muncul

3. **Sistem cek:**
   - Apakah user punya peminjaman aktif?
   - Jika **YES** → Error atau warning
   - Jika **NO** → User dihapus

4. **Data user dihapus** dari database

**🚨 Perhatian:**
- Hati-hati hapus user, data peminjaman historis bisa hilang
- Jangan hapus akun admin sendiri yang sedang login!

---

### ⚙️ Langkah 6: Pengaturan Sistem

Klik **"Pengaturan"** di sidebar untuk konfigurasi sistem.

**Form pengaturan:**
```
🏢 Nama Perpustakaan      : [contoh: "Perpustakaan Kota"]
📍 Alamat                 : [alamat lengkap]
📞 No. Telepon            : [nomor kontak]
📧 Email Kontak           : [email perpustakaan]

📅 Durasi Peminjaman      : [default: 7 hari]
💰 Denda per Hari         : [default: Rp 1.000]
📚 Max Buku per User      : [default: 3 buku]

[Simpan Pengaturan]
```

**Cara menggunakan:**

1. **Ubah setting** sesuai kebutuhan perpustakaan kamu

2. **Klik "Simpan Pengaturan"**

3. **Sistem update** konfigurasi

4. **Efek perubahan:**
   - Durasi peminjaman: Semua peminjaman baru akan pakai durasi baru
   - Denda: Perhitungan denda otomatis pakai rate baru
   - Max buku: Validasi saat user mau pinjam

**💡 Tips:**
- Sesuaikan denda dengan kebijakan perpustakaan
- Jangan set durasi terlalu pendek (user butuh waktu baca)
- Max buku per user untuk menghindari penumpukan

---

### 🚪 Langkah 7: Logout Admin

Selesai mengelola sistem? Logout dengan aman:

1. **Klik tombol "Logout"** di sidebar (warna merah di paling bawah)

2. **Sistem akan:**
   - Destroy session admin
   - Redirect ke halaman login admin
   - Clear semua data session

3. Selesai! Admin panel aman.

**💡 Best Practice:**
- Selalu logout setelah selesai
- Jangan tinggalkan komputer dengan admin panel terbuka
- Logout otomatis setelah 30 menit idle (jika ada fitur)

---

## 💡 Tips & Trik

### Untuk User (Peminjam)

**1. Cara Cepat Cari Buku Favorit:**
```
Search bar + Filter kategori = Pencarian super cepat!

Contoh:
- Mau buku programming?
  → Filter: Teknologi
  → Search: "python" atau "javascript"
  
- Mau novel fantasi?
  → Filter: Fiksi
  → Search: "harry" atau "lord"
```

**2. Manfaatkan Dashboard:**
- Cek dashboard secara berkala
- Lihat tanggal kembali buku yang dipinjam
- Kembalikan sebelum deadline untuk hindari denda!

**3. Toggle Password:**
- Gunakan icon mata 👁️ untuk cek password yang kamu ketik
- Pastikan tidak ada typo sebelum submit

**4. Bookmark Halaman Penting:**
- Bookmark halaman dashboard kamu
- Bookmark kategori favorit
- Quick access kapan aja!

**5. Hindari Denda:**
```
Rumus denda: (hari terlambat) × Rp 1.000

Contoh:
- Terlambat 3 hari = Rp 3.000
- Terlambat 1 minggu = Rp 7.000
- Terlambat 1 bulan = Rp 30.000

Tips: Set reminder di HP kamu H-1 sebelum deadline!
```

### Untuk Admin

**1. Workflow Efisien:**
```
Pagi:
1. Login admin
2. Cek dashboard → lihat statistik
3. Cek log aktivitas → ada yang terlambat?

Harian:
1. Update stok buku (jika ada pengembalian)
2. Tambah buku baru (jika ada)
3. Response to issues (jika ada)

Mingguan:
1. Review user yang sering terlambat
2. Backup database
3. Update konten (sinopsis, cover)
```

**2. Bulk Upload Buku:**
- Persiapkan semua data di Excel dulu
- Rename cover image dengan konsisten (contoh: buku_001.jpg, buku_002.jpg)
- Upload satu per satu dengan data yang sudah siap
- Lebih cepat dari pada bolak-balik isi form

**3. Manajemen Kategori:**
```
Kategori yang Disarankan:
- Fiksi
- Non-Fiksi
- Biografi
- Sejarah
- Sains & Teknologi
- Agama & Filsafat
- Anak-anak
- Komik & Manga
- Referensi
- Bisnis & Ekonomi

Jangan terlalu banyak kategori (max 15) agar tidak membingungkan user.
```

**4. Backup Rutin:**
- Export database setiap minggu
- Backup folder cover image
- Simpan di tempat aman (cloud storage)
- Jaga-jaga jika terjadi error

**5. Monitoring User:**
```
User yang Perlu Diperhatikan:
- User dengan banyak keterlambatan → Beri peringatan
- User yang tidak aktif lama → Follow up
- User dengan peminjaman berlebihan → Check apakah abuse

Tools:
- Export data peminjaman ke Excel
- Analisis pattern user
- Buat report bulanan
```

---

## ❓ FAQ (Frequently Asked Questions)

### Pertanyaan User

**Q1: Berapa lama saya bisa meminjam buku?**
A: Default 7 hari dari tanggal pinjam. Cek tanggal kembali di dashboard kamu.

**Q2: Berapa denda jika terlambat mengembalikan?**
A: Rp 1.000 per hari keterlambatan. Contoh: 5 hari terlambat = Rp 5.000.

**Q3: Bisa pinjam buku lagi jika masih punya pinjaman aktif?**
A: Bisa! Kamu bisa pinjam maksimal 3 buku sekaligus (default setting).

**Q4: Bagaimana cara mengembalikan buku?**
A: Saat ini sistem belum ada fitur return online. Kembalikan buku ke perpustakaan, lalu admin akan update status di sistem.

**Q5: Kenapa tidak bisa pinjam buku tertentu?**
A: Kemungkinan:
- Stok habis (badge merah "Habis")
- Kamu belum login
- Kamu sudah pinjam max 3 buku (jika ada limit)

**Q6: Lupa password, bagaimana?**
A: Klik "Lupa Password?" di halaman login → Masukkan email → Buat password baru.

**Q7: Bisa ubah username atau email?**
A: Tidak bisa ubah sendiri. Hubungi admin untuk update data akun kamu.

**Q8: Apakah bisa download/baca buku online?**
A: Tidak. Ini sistem perpustakaan fisik. Kamu harus ambil buku fisik ke perpustakaan setelah peminjaman dicatat.

**Q9: Kenapa icon password tidak muncul?**
A: Pastikan browser kamu update dan JavaScript enabled. Clear cache dan refresh (Ctrl+F5).

**Q10: Bisa reservasi buku yang sedang dipinjam orang lain?**
A: Saat ini belum ada fitur reservasi. Cek stok secara berkala di katalog.

### Pertanyaan Admin

**Q1: Bagaimana cara membuat akun admin baru?**
A: 
- Opsi 1: Melalui menu "Kelola Pengguna" → Tambah user baru → Set role "admin"
- Opsi 2: Jalankan script `admin/create_admin.php`

**Q2: Buku yang sedang dipinjam bisa dihapus?**
A: Tidak! Sistem akan block delete jika ada peminjaman aktif. Tunggu sampai buku dikembalikan.

**Q3: Bagaimana cara mengembalikan buku (update status)?**
A: Saat ini belum ada fitur dedicated. Bisa manual via SQL:
```sql
UPDATE peminjaman SET status='dikembalikan' WHERE id=[id_peminjaman];
UPDATE buku SET stok=stok+1 WHERE id=[id_buku];
```
(Fitur return bisa ditambahkan di update berikutnya)

**Q4: Ukuran file cover maksimal berapa?**
A: Default 2MB. Bisa diubah di `php.ini`:
```ini
upload_max_filesize = 2M
post_max_size = 2M
```

**Q5: Format cover yang didukung?**
A: JPG, JPEG, PNG. Rekomendasi: PNG untuk kualitas terbaik, JPG untuk file size kecil.

**Q6: Bisa import buku dari Excel?**
A: Saat ini belum ada fitur import bulk. Harus input manual satu per satu.

**Q7: Bagaimana cara backup database?**
A: Via phpMyAdmin:
1. Pilih database `perpustakaan_digital`
2. Klik tab "Export"
3. Pilih format SQL
4. Klik "Go"
5. File `.sql` akan ter-download

**Q8: User yang dihapus, riwayat peminjamannya gimana?**
A: Tergantung setting foreign key. Jika `ON DELETE CASCADE`, riwayat ikut terhapus. Jika `ON DELETE SET NULL`, user_id jadi NULL tapi riwayat tetap ada.

**Q9: Bisa ubah durasi peminjaman untuk buku tertentu saja?**
A: Saat ini durasi global untuk semua buku. Custom duration per buku belum support.

**Q10: Log aktivitas bisa di-export ke Excel?**
A: Saat ini belum ada fitur. Workaround: Copy dari tabel → Paste ke Excel, atau export via SQL query.

---

## 🔧 Troubleshooting

### Masalah Umum & Solusi

#### 1. Tidak Bisa Login

**Problem:** Muncul error "Email atau password salah"

**Solusi:**
- ✅ Pastikan email benar (cek typo)
- ✅ Cek CAPS LOCK tidak aktif (password case-sensitive)
- ✅ Gunakan fitur toggle password (icon 👁️) untuk cek yang kamu ketik
- ✅ Jika lupa password, gunakan fitur "Lupa Password?"
- ✅ User dan admin punya halaman login berbeda, pastikan masuk ke halaman yang benar

#### 2. CSS Tidak Load / Tampilan Berantakan

**Problem:** Halaman terlihat tanpa style, text hitam putih

**Solusi:**
- ✅ Clear browser cache: Ctrl + Shift + Delete (pilih "Cached images and files")
- ✅ Hard refresh: Ctrl + F5
- ✅ Cek koneksi internet (untuk load Font Awesome & Google Fonts)
- ✅ Cek path CSS di source code (F12 → Network tab)
- ✅ Pastikan file CSS ada di folder `assets/`

#### 3. Upload Cover Gagal

**Problem:** Error saat upload gambar cover buku

**Solusi:**
- ✅ Cek ukuran file (max 2MB)
- ✅ Cek format file (harus JPG, JPEG, atau PNG)
- ✅ Cek permission folder `assets/img/cover/` (harus writable)
  ```bash
  # Di terminal/cmd, jalankan:
  chmod 755 assets/img/cover/  # Linux/Mac
  # Atau via FileZilla: Klik kanan folder → File permissions → 755
  ```
- ✅ Cek setting PHP upload size di `php.ini`:
  ```ini
  upload_max_filesize = 2M
  post_max_size = 2M
  ```

#### 4. Database Connection Error

**Problem:** "Database connection failed" atau error koneksi

**Solusi:**
- ✅ Pastikan MySQL/MariaDB running (cek XAMPP/Laragon control panel)
- ✅ Cek konfigurasi di `config/koneksi.php`:
  ```php
  $host = 'localhost';  // Biasanya localhost
  $user = 'root';       // Default root
  $pass = '';           // Default kosong di XAMPP
  $db   = 'perpustakaan_digital';  // Nama database
  ```
- ✅ Pastikan database `perpustakaan_digital` sudah dibuat di phpMyAdmin
- ✅ Test koneksi dengan buka file `test_db.php` (jika ada)

#### 5. Session Expired / Logout Otomatis

**Problem:** Sering logout sendiri atau session hilang

**Solusi:**
- ✅ Cek setting session di `php.ini`:
  ```ini
  session.gc_maxlifetime = 1440  # 24 menit (dalam detik)
  session.cookie_lifetime = 0    # 0 = sampai browser ditutup
  ```
- ✅ Jangan multi-tab dengan login berbeda (bisa overwrite session)
- ✅ Jika di shared hosting, session mungkin di-clean cepat oleh server

#### 6. Icon Font Awesome Tidak Muncul

**Problem:** Icon jadi kotak atau tidak ada

**Solusi:**
- ✅ Cek koneksi internet (Font Awesome load dari CDN)
- ✅ Cek source code, pastikan ada:
  ```html
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  ```
- ✅ Coba gunakan Font Awesome versi lokal (download file dan host sendiri)
- ✅ Clear cache browser

#### 7. Toggle Password Tidak Berfungsi

**Problem:** Klik icon mata tidak ada efek

**Solusi:**
- ✅ Pastikan JavaScript enabled di browser
- ✅ Cek console browser (F12 → Console tab) untuk error JavaScript
- ✅ Pastikan jQuery atau vanilla JS function `togglePassword()` ada di source code
- ✅ Clear cache dan hard refresh

#### 8. Filter Kategori Tidak Bekerja

**Problem:** Klik kategori tidak filter buku

**Solusi:**
- ✅ Cek JavaScript console untuk error
- ✅ Pastikan class/attribute buku sesuai dengan filter script
- ✅ Cek implementasi filter di file JavaScript atau inline script
- ✅ Test di browser berbeda

#### 9. Real-time Timestamp Tidak Muncul

**Problem:** Waktu peminjaman muncul 00:00 atau tidak ada

**Solusi:**
- ✅ Cek kolom `waktu_pinjam` di tabel `peminjaman` (tipe data harus TIME)
- ✅ Cek query INSERT, pastikan ada:
  ```php
  waktu_pinjam = '" . date('H:i:s') . "'
  ```
- ✅ Cek timezone server PHP:
  ```php
  date_default_timezone_set('Asia/Jakarta');
  ```
- ✅ Re-test dengan pinjam buku baru

#### 10. Admin Bisa Pinjam Buku

**Problem:** Seharusnya admin tidak bisa pinjam, tapi bisa

**Solusi:**
- ✅ Cek file `src/pinjam_buku.php`, pastikan ada validasi:
  ```php
  if(strtolower($user_role) === 'admin') {
      $_SESSION['error'] = "Admin tidak dapat meminjam buku";
      header('Location: ...');
      exit;
  }
  ```
- ✅ Cek JavaScript di `detail_buku.php`, pastikan ada check role sebelum buka modal
- ✅ Clear session dan login ulang

---

## 📞 Butuh Bantuan?

Jika masih mengalami masalah atau ada pertanyaan yang belum terjawab:

**📧 Email Support:**
- support@pustakamaya.com

**💬 Forum Diskusi:**
- GitHub Issues: [link repository]
- Forum: [jika ada]

**📱 Kontak Langsung:**
- WhatsApp: [nomor]
- Telegram: [@username]

**📚 Dokumentasi Tambahan:**
- README.md → Info project & instalasi
- FLOW_APP.md → Alur teknis aplikasi
- DOKUMENTASI_*.md → Dokumentasi fitur spesifik

---

## 🎓 Kesimpulan

Selamat! Kamu sudah menyelesaikan panduan lengkap PustakaMaya. Dengan membaca guide ini, kamu sekarang bisa:

**Sebagai User:**
- ✅ Registrasi dan login dengan aman
- ✅ Browse dan cari buku dengan efisien
- ✅ Meminjam buku dengan mudah
- ✅ Monitor riwayat peminjaman
- ✅ Menghindari denda keterlambatan

**Sebagai Admin:**
- ✅ Mengelola database buku (CRUD lengkap)
- ✅ Mengatur kategori buku
- ✅ Me-manage user perpustakaan
- ✅ Monitoring aktivitas peminjaman
- ✅ Konfigurasi sistem sesuai kebutuhan

---

**Selamat menggunakan PustakaMaya! Happy Reading! 📚**

*"Membaca adalah jendela dunia. Mari buka jendela itu lebih lebar dengan PustakaMaya!"*

---

*Dokumen ini terakhir diupdate: 3 Desember 2025*
*Versi Aplikasi: 1.0.0*
*Dibuat dengan ❤️ oleh Tim PustakaMaya*
