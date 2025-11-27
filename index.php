<?php
require_once 'config/koneksi.php';

$buku_rekomendasi = fetch_all(
    query("SELECT id, judul, penulis, cover FROM buku ORDER BY id DESC LIMIT 10")
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PustakaMaya - Perpustakaan Sekolah Digital</title>
    
    <!-- Font Awesome untuk Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- CSS -->
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="container">
            <a href="#beranda" class="logo">
                <i class="fas fa-book-open"></i>
                <span>PustakaMaya</span>
            </a>

            <ul class="nav-menu">
                <li><a href="#beranda">Beranda</a></li>
                <li><a href="#katalog">Rekomendasi</a></li>
                <li><a href="#tentang">Aturan</a></li>
            </ul>

            <div class="nav-actions">
                <a href="src/login.php" class="btn btn-primary">Login</a>
                <button class="menu-toggle">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="beranda">
        <div class="container">
            <div class="hero-content">
                <div class="badge">
                    <i class="fas fa-chart-line"></i>
                    Platform Perpustakaan Digital #1
                </div>

                <h1>Temukan Buku Favoritmu di PustakaMaya</h1>

                <p>Akses ribuan koleksi buku fiksi, non-fiksi, dan manga. Membaca jadi lebih seru dengan PustakaMaya - teman setia pencinta buku!</p>

                <div class="search-bar">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Cari judul buku, penulis, atau kategori...">
                    <button class="btn btn-primary">Cari</button>
                </div>

                <div class="hero-buttons">
                    <button class="btn btn-primary">
                        <i class="fas fa-book-open"></i>
                        Jelajahi Katalog
                    </button>
                    <a href="src/register.php" class="btn btn-outline">Daftar Gratis</a>
                </div>

                <div class="hero-stats">
                    <div class="stat-item">
                        <h3>3.500+</h3>
                        <p>Koleksi Buku</p>
                    </div>
                    <div class="stat-item">
                        <h3>850+</h3>
                        <p>Siswa Aktif</p>
                    </div>
                    <div class="stat-item">
                        <h3>4.8★</h3>
                        <p>Rating</p>
                    </div>
                </div>
            </div>

            <div class="hero-image">
                <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?w=600&h=500&fit=crop" alt="Student reading">
                
                <div class="floating-card floating-card-1">
                    <div class="floating-icon">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <div>
                        <h4>+250</h4>
                        <p>Buku Baru</p>
                    </div>
                </div>

                <div class="floating-card floating-card-2">
                    <div class="floating-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div>
                        <h4>98%</h4>
                        <p>Kepuasan</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Rekomendasi Buku Section -->
    <section class="rekomendasi-buku" id="katalog">
        <div class="container">
            <div class="section-header">
                <h2>Rekomendasi Buku</h2>
                <p>Koleksi buku pilihan yang wajib kamu baca</p>
            </div>

            <div class="book-carousel-wrapper">
                <div class="book-carousel">
                    <!-- Row 1 -->
                    <div class="carousel-row">
                        <div class="book-item" data-id="1">
                            <img src="https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=300&h=450&fit=crop" alt="Buku 1">
                            <div class="book-overlay">
                                <h4>Laskar Pelangi</h4>
                                <p>Andrea Hirata</p>
                            </div>
                        </div>
                        <div class="book-item" data-id="2">
                            <img src="https://images.unsplash.com/photo-1543002588-bfa74002ed7e?w=300&h=450&fit=crop" alt="Buku 2">
                            <div class="book-overlay">
                                <h4>Bumi Manusia</h4>
                                <p>Pramoedya A.T.</p>
                            </div>
                        </div>
                        <div class="book-item">
                            <img src="https://images.unsplash.com/photo-1512820790803-83ca734da794?w=300&h=450&fit=crop" alt="Buku 3">
                            <div class="book-overlay">
                                <h4>Sang Pemimpi</h4>
                                <p>Andrea Hirata</p>
                            </div>
                        </div>
                        <div class="book-item">
                            <img src="https://images.unsplash.com/photo-1495446815901-a7297e633e8d?w=300&h=450&fit=crop" alt="Buku 4">
                            <div class="book-overlay">
                                <h4>Perahu Kertas</h4>
                                <p>Dee Lestari</p>
                            </div>
                        </div>
                        <div class="book-item">
                            <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?w=300&h=450&fit=crop" alt="Buku 5">
                            <div class="book-overlay">
                                <h4>Negeri 5 Menara</h4>
                                <p>Ahmad Fuadi</p>
                            </div>
                        </div>
                        
                        <div class="book-item">
                            <img src="https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=300&h=450&fit=crop" alt="Buku 1">
                            <div class="book-overlay">
                                <h4>Laskar Pelangi</h4>
                                <p>Andrea Hirata</p>
                            </div>
                        </div>
                        <div class="book-item">
                            <img src="https://images.unsplash.com/photo-1543002588-bfa74002ed7e?w=300&h=450&fit=crop" alt="Buku 2">
                            <div class="book-overlay">
                                <h4>Bumi Manusia</h4>
                                <p>Pramoedya A.T.</p>
                            </div>
                        </div>
                        <div class="book-item">
                            <img src="https://images.unsplash.com/photo-1512820790803-83ca734da794?w=300&h=450&fit=crop" alt="Buku 3">
                            <div class="book-overlay">
                                <h4>Sang Pemimpi</h4>
                                <p>Andrea Hirata</p>
                            </div>
                        </div>
                        <div class="book-item">
                            <img src="https://images.unsplash.com/photo-1495446815901-a7297e633e8d?w=300&h=450&fit=crop" alt="Buku 4">
                            <div class="book-overlay">
                                <h4>Perahu Kertas</h4>
                                <p>Dee Lestari</p>
                            </div>
                        </div>
                        <div class="book-item">
                            <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?w=300&h=450&fit=crop" alt="Buku 5">
                            <div class="book-overlay">
                                <h4>Negeri 5 Menara</h4>
                                <p>Ahmad Fuadi</p>
                            </div>
                        </div>
                    </div>

                    <!-- Row 2 -->
                    <div class="carousel-row">
                        <div class="book-item">
                            <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?w=300&h=450&fit=crop" alt="Buku 6">
                            <div class="book-overlay">
                                <h4>Ronggeng Dukuh Paruk</h4>
                                <p>Ahmad Tohari</p>
                            </div>
                        </div>
                        <div class="book-item">
                            <img src="https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=300&h=450&fit=crop" alt="Buku 7">
                            <div class="book-overlay">
                                <h4>Cantik Itu Luka</h4>
                                <p>Eka Kurniawan</p>
                            </div>
                        </div>
                        <div class="book-item">
                            <img src="https://images.unsplash.com/photo-1519682337058-a94d519337bc?w=300&h=450&fit=crop" alt="Buku 8">
                            <div class="book-overlay">
                                <h4>Pulang</h4>
                                <p>Leila S. Chudori</p>
                            </div>
                        </div>
                        <div class="book-item">
                            <img src="https://images.unsplash.com/photo-1516979187457-637abb4f9353?w=300&h=450&fit=crop" alt="Buku 9">
                            <div class="book-overlay">
                                <h4>Hujan</h4>
                                <p>Tere Liye</p>
                            </div>
                        </div>
                        <div class="book-item">
                            <img src="https://images.unsplash.com/photo-1532012197267-da84d127e765?w=300&h=450&fit=crop" alt="Buku 10">
                            <div class="book-overlay">
                                <h4>Bintang</h4>
                                <p>Tere Liye</p>
                            </div>
                        </div>
                        <!-- Duplikat untuk seamless loop -->
                        <div class="book-item">
                            <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?w=300&h=450&fit=crop" alt="Buku 6">
                            <div class="book-overlay">
                                <h4>Ronggeng Dukuh Paruk</h4>
                                <p>Ahmad Tohari</p>
                            </div>
                        </div>
                        <div class="book-item">
                            <img src="https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=300&h=450&fit=crop" alt="Buku 7">
                            <div class="book-overlay">
                                <h4>Cantik Itu Luka</h4>
                                <p>Eka Kurniawan</p>
                            </div>
                        </div>
                        <div class="book-item">
                            <img src="https://images.unsplash.com/photo-1519682337058-a94d519337bc?w=300&h=450&fit=crop" alt="Buku 8">
                            <div class="book-overlay">
                                <h4>Pulang</h4>
                                <p>Leila S. Chudori</p>
                            </div>
                        </div>
                        <div class="book-item">
                            <img src="https://images.unsplash.com/photo-1516979187457-637abb4f9353?w=300&h=450&fit=crop" alt="Buku 9">
                            <div class="book-overlay">
                                <h4>Hujan</h4>
                                <p>Tere Liye</p>
                            </div>
                        </div>
                        <div class="book-item">
                            <img src="https://images.unsplash.com/photo-1532012197267-da84d127e765?w=300&h=450&fit=crop" alt="Buku 10">
                            <div class="book-overlay">
                                <h4>Bintang</h4>
                                <p>Tere Liye</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Popular Books Section -->
    <section class="popular-books">
        <div class="container">
            <div class="section-top">
                <div>
                    <h2>Buku Populer</h2>
                    <p style="color: #6b7280;">Buku yang paling banyak dibaca bulan ini</p>
                </div>
                <button class="btn btn-outline">Lihat Semua</button>
            </div>

            <div class="books-grid">
                <!-- Book 1 -->
                <div class="book-card">
                    <div class="book-image">
                        <img src="https://images.unsplash.com/photo-1543002588-bfa74002ed7e?w=400&h=250&fit=crop" alt="Laskar Pelangi">
                        <button class="favorite-btn">
                            <i class="far fa-heart"></i>
                        </button>
                        <span class="book-badge">Fiksi</span>
                    </div>
                    <div class="book-info">
                        <h3>Laskar Pelangi</h3>
                        <p class="book-author">Andrea Hirata</p>
                        <div class="book-meta">
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <span>4.8</span>
                            </div>
                            <div class="views">
                                <i class="far fa-eye"></i>
                                <span>1240</span>
                            </div>
                        </div>
                        <button class="btn btn-primary">Pinjam Buku</button>
                    </div>
                </div>

                <!-- Book 2 -->
                <div class="book-card">
                    <div class="book-image">
                        <img src="https://images.unsplash.com/photo-1543002588-bfa74002ed7e?w=400&h=250&fit=crop" alt="Bumi Manusia">
                        <button class="favorite-btn">
                            <i class="far fa-heart"></i>
                        </button>
                        <span class="book-badge">Fiksi Sejarah</span>
                    </div>
                    <div class="book-info">
                        <h3>Bumi Manusia</h3>
                        <p class="book-author">Pramoedya Ananta Toer</p>
                        <div class="book-meta">
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <span>4.9</span>
                            </div>
                            <div class="views">
                                <i class="far fa-eye"></i>
                                <span>980</span>
                            </div>
                        </div>
                        <button class="btn btn-primary">Pinjam Buku</button>
                    </div>
                </div>

                <!-- Book 3 -->
                <div class="book-card">
                    <div class="book-image">
                        <img src="https://images.unsplash.com/photo-1543002588-bfa74002ed7e?w=400&h=250&fit=crop" alt="Sang Pemimpi">
                        <button class="favorite-btn">
                            <i class="far fa-heart"></i>
                        </button>
                        <span class="book-badge">Fiksi</span>
                    </div>
                    <div class="book-info">
                        <h3>Sang Pemimpi</h3>
                        <p class="book-author">Andrea Hirata</p>
                        <div class="book-meta">
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <span>4.7</span>
                            </div>
                            <div class="views">
                                <i class="far fa-eye"></i>
                                <span>856</span>
                            </div>
                        </div>
                        <button class="btn btn-disabled" disabled>Sedang Dipinjam</button>
                    </div>
                </div>

                <!-- Book 4 -->
                <div class="book-card">
                    <div class="book-image">
                        <img src="https://images.unsplash.com/photo-1543002588-bfa74002ed7e?w=400&h=250&fit=crop" alt="Ronggeng Dukuh Paruk">
                        <button class="favorite-btn">
                            <i class="far fa-heart"></i>
                        </button>
                        <span class="book-badge">Fiksi</span>
                    </div>
                    <div class="book-info">
                        <h3>Ronggeng Dukuh Paruk</h3>
                        <p class="book-author">Ahmad Tohari</p>
                        <div class="book-meta">
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <span>4.6</span>
                            </div>
                            <div class="views">
                                <i class="far fa-eye"></i>
                                <span>734</span>
                            </div>
                        </div>
                        <button class="btn btn-primary">Pinjam Buku</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <div class="section-header">
                <h2>Kenapa Pilih PustakaMaya?</h2>
                <p>Perpustakaan modern dengan berbagai kemudahan yang bikin pengalaman membaca jadi lebih menyenangkan</p>
            </div>

            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon" style="background: #dbeafe; color: #2563eb;">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <h3>Koleksi Lengkap</h3>
                    <p>3.500+ buku dari berbagai kategori: pelajaran, fiksi, non-fiksi, komik, dan majalah</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon" style="background: #e9d5ff; color: #9333ea;">
                        <i class="fas fa-qrcode"></i>
                    </div>
                    <h3>Pinjam dengan QR</h3>
                    <p>Cukup scan QR code di kartu pelajar untuk meminjam buku dengan cepat dan mudah</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon" style="background: #d1fae5; color: #059669;">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3>Katalog Digital</h3>
                    <p>Cari dan cek ketersediaan buku secara online kapan saja dan dimana saja</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon" style="background: #fed7aa; color: #ea580c;">
                        <i class="fas fa-bell"></i>
                    </div>
                    <h3>Notifikasi Otomatis</h3>
                    <p>Dapatkan pengingat otomatis sebelum waktu pengembalian buku berakhir</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon" style="background: #fce7f3; color: #ec4899;">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>Perpanjang Online</h3>
                    <p>Perpanjang masa peminjaman buku langsung dari aplikasi tanpa datang ke perpustakaan</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon" style="background: #fef3c7; color: #d97706;">
                        <i class="fas fa-award"></i>
                    </div>
                    <h3>Program Reward</h3>
                    <p>Kumpulkan poin dari setiap peminjaman dan tukar dengan hadiah menarik</p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="how-it-works">
        <div class="container">
            <div class="section-header">
                <h2>Cara Menggunakan</h2>
                <p>Mudah banget! Ikuti 4 langkah ini untuk mulai meminjam buku</p>
            </div>

            <div class="steps-grid">
                <div class="step-card">
                    <div class="step-number">01</div>
                    <div class="step-icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <h3>Daftar Anggota</h3>
                    <p>Daftar sebagai anggota perpustakaan dengan kartu pelajar</p>
                </div>

                <div class="step-card">
                    <div class="step-number">02</div>
                    <div class="step-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <h3>Cari Buku</h3>
                    <p>Browse katalog dan temukan buku yang kamu inginkan</p>
                </div>

                <div class="step-card">
                    <div class="step-number">03</div>
                    <div class="step-icon">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <h3>Pinjam & Baca</h3>
                    <p>Pinjam buku maksimal 3 buku selama 1 minggu</p>
                </div>

                <div class="step-card">
                    <div class="step-number">04</div>
                    <div class="step-icon">
                        <i class="fas fa-redo"></i>
                    </div>
                    <h3>Kembalikan</h3>
                    <p>Kembalikan tepat waktu atau perpanjang online</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Rules Section -->
    <section class="rules" id="tentang">
        <div class="container">
            <div class="rules-image">
                <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?w=800&h=600&fit=crop" alt="Perpustakaan">
            </div>

            <div class="rules-content">
                <h2>Aturan Perpustakaan</h2>
                <p>Yuk patuhi aturan agar semua bisa menikmati perpustakaan dengan nyaman</p>

                <div class="rule-box do">
                    <h4>Yang Boleh Dilakukan ✓</h4>
                    <div class="rule-item">
                        <i class="fas fa-check-circle"></i>
                        <span>Pinjam buku maksimal 3 buku</span>
                    </div>
                    <div class="rule-item">
                        <i class="fas fa-check-circle"></i>
                        <span>Durasi peminjaman 1 minggu</span>
                    </div>
                    <div class="rule-item">
                        <i class="fas fa-check-circle"></i>
                        <span>Baca di tempat tanpa batas waktu</span>
                    </div>
                    <div class="rule-item">
                        <i class="fas fa-check-circle"></i>
                        <span>Jaga kebersihan dan kerapian buku</span>
                    </div>
                    <div class="rule-item">
                        <i class="fas fa-check-circle"></i>
                        <span>Kembalikan tepat waktu</span>
                    </div>
                </div>

                <div class="rule-box dont">
                    <h4>Yang Tidak Boleh Dilakukan ✗</h4>
                    <div class="rule-item">
                        <i class="fas fa-times-circle"></i>
                        <span>Jangan mencoret atau merusak buku</span>
                    </div>
                    <div class="rule-item">
                        <i class="fas fa-times-circle"></i>
                        <span>Jangan makan atau minum di area perpustakaan</span>
                    </div>
                    <div class="rule-item">
                        <i class="fas fa-times-circle"></i>
                        <span>Jangan berisik agar tidak mengganggu yang lain</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="stats">
        <div class="container">
            <div class="stats-grid">
                <div class="stats-item">
                    <h3>3.500+</h3>
                    <p>Koleksi Buku</p>
                </div>
                <div class="stats-item">
                    <h3>850+</h3>
                    <p>Siswa Terdaftar</p>
                </div>
                <div class="stats-item">
                    <h3>200+</h3>
                    <p>Pengunjung/Bulan</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials">
        <div class="container">
            <div class="section-header">
                <h2>Kata Mereka</h2>
                <p>Pengalaman siswa yang sudah menggunakan PustakaMaya</p>
            </div>

            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <div class="quote-icon">
                        <i class="fas fa-quote-left"></i>
                    </div>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">"BukuHub sangat membantu buat nyari referensi tugas! Katalog digitalnya bikin cari buku jadi gampang banget."</p>
                    <div class="testimonial-author">
                        <h4>Sarah Amelia</h4>
                        <p>Kelas 11 IPA</p>
                    </div>
                </div>

                <div class="testimonial-card">
                    <div class="quote-icon">
                        <i class="fas fa-quote-left"></i>
                    </div>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">"Suka banget sama koleksi komik dan novel di perpus. Ruang bacanya juga nyaman, cocok buat belajar kelompok."</p>
                    <div class="testimonial-author">
                        <h4>Rizky Pratama</h4>
                        <p>Kelas 12 IPS</p>
                    </div>
                </div>

                <div class="testimonial-card">
                    <div class="quote-icon">
                        <i class="fas fa-quote-left"></i>
                    </div>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">"Notifikasi pengingat pengembalian buku sangat berguna! Jadi nggak khawatir telat lagi."</p>
                    <div class="testimonial-author">
                        <h4>Nadia Putri</h4>
                        <p>Kelas 10</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> PustakaMaya - Perpustakaan Digital Sekolah</p>
        </div>
    </footer>

<script>
document.querySelectorAll('.book-item').forEach(function(item) {
    item.addEventListener('click', function () {
        const id = this.dataset.id;

        // Kalau book-item ini nggak punya data-id, jangan redirect
        if (!id) {
            console.warn('book-item ini belum punya data-id');
            return;
        }

        window.location.href = 'src/detail_buku.php?id=' + encodeURIComponent(id);
    });
});
</script>


</body>
</html>
