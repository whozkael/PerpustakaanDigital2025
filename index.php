<?php
session_start();
require_once 'config/koneksi.php';

$user_role = isset($_SESSION['role']) ? strtolower($_SESSION['role']) : (isset($_SESSION['ROLE']) ? strtolower($_SESSION['ROLE']) : '');

$buku_rekomendasi = fetch_all(
    query("SELECT id, judul, penulis, cover FROM buku ORDER BY RAND() LIMIT 30")
);

$kategori_buku = fetch_all(
    query("SELECT id, nama_kategori FROM kategori_buku")
);

$buku_populer = [];
foreach ($kategori_buku as $kategori) {
    $buku_populer[$kategori['id']] = fetch_all(
        query("SELECT id, judul, penulis, cover FROM buku WHERE kategori_id = " . $kategori['id'] . " AND is_populer = 1 LIMIT 20")
    );
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PustakaMaya - Perpustakaan Sekolah Digital</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css?v=<?php echo time(); ?>">
</head>
<body>

    <nav class="navbar">
        <div class="container">
            <a href="#beranda" class="logo">
                <i class="fas fa-book-open"></i>
                <span>PustakaMaya</span>
            </a>

            <ul class="nav-menu">
                <li><a href="#beranda">Beranda</a></li>
                <li><a href="#rekomendasi">Rekomendasi</a></li>
                <li><a href="#aturan">Aturan</a></li>
                <?php if (isset($_SESSION['user_id']) && $user_role !== 'admin'): ?>
                    <li><a href="src/dashboard_user.php">Dashboard</a></li>
                <?php endif; ?>
            </ul>

            <div class="nav-actions">
                <?php if (isset($_SESSION['user_id']) && $user_role !== 'admin'): ?>
                    <div class="user-welcome">
                        <i class="fas fa-user-circle"></i>
                        <span>Selamat Datang, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    </div>
                    <a href="src/logout.php" class="btn btn-outline">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                <?php else: ?>
                    <a href="src/login.php" class="btn btn-primary">Login</a>
                    <a href="admin/login_admin.php" class="btn btn-outline admin-login-btn">
                        <i class="fas fa-shield-alt"></i> Admin
                    </a>
                <?php endif; ?>
                <button class="menu-toggle">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </nav>

    <section class="hero" id="beranda">
        <div class="container">
            <div class="hero-content">
                <div class="badge">
                    <i class="fas fa-chart-line"></i>
                    Platform Perpustakaan Digital #1
                </div>

                <h1>Temukan Buku Favoritmu di PustakaMaya</h1>

                <p>Akses ribuan koleksi buku fiksi, non-fiksi, dan manga. Membaca jadi lebih seru dengan PustakaMaya - teman setia pencinta buku!</p>

                <div class="hero-buttons">
                    <a href="#popular" class="btn btn-primary">
                        <i class="fas fa-th-large"></i>
                        Jelajahi Kategori
                    </a>
                    <?php if (!isset($_SESSION['user_id'])): ?>
                        <a href="src/register.php" class="btn btn-outline">Daftar Gratis</a>
                    <?php endif; ?>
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

<section class="rekomendasi-buku" id="rekomendasi">
    <div class="container">
        <div class="section-header">
            <h2>Rekomendasi Buku</h2>
            <p>Koleksi buku pilihan yang wajib kamu baca</p>
        </div>

        <div class="book-carousel-wrapper">
            <div class="book-carousel carousel-right">
                <div class="carousel-track">
                    <?php if (!empty($buku_rekomendasi)): ?>
                        <?php foreach ($buku_rekomendasi as $buku): ?>
                            <div class="book-item" data-id="<?php echo $buku['id']; ?>">
                                <?php
                                $cover = 'assets/default-cover.jpg';
                                if (!empty($buku['cover'])) {
                                    if (filter_var($buku['cover'], FILTER_VALIDATE_URL)) {
                                        $cover = $buku['cover'];
                                    } else {
                                        $cover = 'assets/img/' . $buku['cover'];
                                    }
                                }
                                ?>
                                <img src="<?php echo htmlspecialchars($cover); ?>"
                                    alt="<?php echo htmlspecialchars($buku['judul']); ?>">
                                <div class="book-overlay">
                                    <h4><?php echo htmlspecialchars($buku['judul']); ?></h4>
                                    <p><?php echo htmlspecialchars($buku['penulis']); ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        <!-- Duplicate untuk infinite scroll -->
                        <?php foreach ($buku_rekomendasi as $buku): ?>
                            <div class="book-item" data-id="<?php echo $buku['id']; ?>">
                                <?php
                                $cover = 'assets/default-cover.jpg';
                                if (!empty($buku['cover'])) {
                                    if (filter_var($buku['cover'], FILTER_VALIDATE_URL)) {
                                        $cover = $buku['cover'];
                                    } else {
                                        $cover = 'assets/img/' . $buku['cover'];
                                    }
                                }
                                ?>
                                <img src="<?php echo htmlspecialchars($cover); ?>"
                                    alt="<?php echo htmlspecialchars($buku['judul']); ?>">
                                <div class="book-overlay">
                                    <h4><?php echo htmlspecialchars($buku['judul']); ?></h4>
                                    <p><?php echo htmlspecialchars($buku['penulis']); ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="book-carousel carousel-left">
                <div class="carousel-track">
                    <?php if (!empty($buku_rekomendasi)): ?>
                        <?php foreach ($buku_rekomendasi as $buku): ?>
                            <div class="book-item" data-id="<?php echo $buku['id']; ?>">
                                <?php
                                $cover = 'assets/default-cover.jpg';
                                if (!empty($buku['cover'])) {
                                    if (filter_var($buku['cover'], FILTER_VALIDATE_URL)) {
                                        $cover = $buku['cover'];
                                    } else {
                                        $cover = 'assets/img/' . $buku['cover'];
                                    }
                                }
                                ?>
                                <img src="<?php echo htmlspecialchars($cover); ?>"
                                    alt="<?php echo htmlspecialchars($buku['judul']); ?>">
                                <div class="book-overlay">
                                    <h4><?php echo htmlspecialchars($buku['judul']); ?></h4>
                                    <p><?php echo htmlspecialchars($buku['penulis']); ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        <?php foreach ($buku_rekomendasi as $buku): ?>
                            <div class="book-item" data-id="<?php echo $buku['id']; ?>">
                                <?php
                                $cover = 'assets/default-cover.jpg';
                                if (!empty($buku['cover'])) {
                                    if (filter_var($buku['cover'], FILTER_VALIDATE_URL)) {
                                        $cover = $buku['cover'];
                                    } else {
                                        $cover = 'assets/img/' . $buku['cover'];
                                    }
                                }
                                ?>
                                <img src="<?php echo htmlspecialchars($cover); ?>"
                                    alt="<?php echo htmlspecialchars($buku['judul']); ?>">
                                <div class="book-overlay">
                                    <h4><?php echo htmlspecialchars($buku['judul']); ?></h4>
                                    <p><?php echo htmlspecialchars($buku['penulis']); ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>Belum ada data buku di database.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

    <section class="popular-books" id="popular">
        <div class="container">
            <div class="section-top">
                <div>
                    <h2>Buku Populer</h2>
                    <p style="color: #6b7280;">Buku yang paling banyak dibaca bulan ini</p>
                </div>
            </div>

            <div class="popular-search-bar">
                <i class="fas fa-search"></i>
                <input type="text" id="popularSearchInput" placeholder="Cari judul buku atau penulis...">
                <button class="btn btn-primary" onclick="searchPopularBooks()">
                    <i class="fas fa-search"></i> Cari
                </button>
            </div>

            <div class="active-category-label" id="activeCategoryLabel" style="display: none;">
                <i class="fas fa-filter"></i>
                <span id="categoryName">Semua Kategori</span>
            </div>

            <div class="category-filter">
    <button class="category-btn active" data-category="all" onclick="filterByCategory('all')">
        <i class="fas fa-th"></i> Semua Kategori
    </button>
    <?php foreach ($kategori_buku as $kategori): ?>
        <button class="category-btn" data-category="<?php echo $kategori['id']; ?>" onclick="filterByCategory(<?php echo $kategori['id']; ?>, '<?php echo htmlspecialchars($kategori['nama_kategori']); ?>')">
            <?php echo htmlspecialchars($kategori['nama_kategori']); ?>
        </button>
    <?php endforeach; ?>
</div>

<div class="books-grid" id="booksGrid">
            <?php foreach ($buku_populer as $kategori_id => $books): ?>
                <?php foreach ($books as $book): ?>
                    <div class="book-card" data-id="<?php echo $book['id']; ?>" data-kategori-id="<?php echo $kategori_id; ?>" data-judul="<?php echo strtolower(htmlspecialchars($book['judul'])); ?>" data-penulis="<?php echo strtolower(htmlspecialchars($book['penulis'])); ?>">
                        <?php
                        $cover = 'assets/default-cover.jpg';
                        if (!empty($book['cover'])) {
                            // Cek apakah cover adalah URL atau path lokal
                            if (filter_var($book['cover'], FILTER_VALIDATE_URL)) {
                                $cover = $book['cover'];
                            } else {
                                $cover = 'assets/img/' . $book['cover'];
                            }
                        }
                        ?>
                        <img src="<?php echo htmlspecialchars($cover); ?>" alt="<?php echo htmlspecialchars($book['judul']); ?>">
                        <div class="book-overlay">
                            <h4><?php echo htmlspecialchars($book['judul']); ?></h4>
                            <p><?php echo htmlspecialchars($book['penulis']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </div>
    </section>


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
                    <p>3.500+ buku dari berbagai kategori: misteri, fiksi, non-fiksi, manga, dan fantasi</p>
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

    <section class="rules" id="aturan">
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
                    <p class="testimonial-text">"PustakaMaya sangat membantu buat nyari referensi tugas! Katalog digitalnya bikin cari buku jadi gampang banget."</p>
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
                    <p class="testimonial-text">"Suka banget sama koleksi manga di perpus. Ruang bacanya juga nyaman, cocok buat belajar kelompok."</p>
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
                    <p class="testimonial-text">"PustakaMaya adalah perpustakaan digital yang memudahkan pengguna mencari, meminjam, dan mengelola buku secara online dengan antarmuka yang sederhana dan aksesibilitas tinggi."</p>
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
document.querySelectorAll('.book-item, .book-card, .book-overlay').forEach(function(item) {
    item.addEventListener('click', function () {
        const id = this.dataset.id || this.parentElement.dataset.id;

        if (!id) {
            console.warn('book-item atau book-card ini belum punya data-id');
            return;
        }

        window.location.href = 'src/detail_buku.php?id=' + encodeURIComponent(id);
    });
});

function filterByCategory(categoryId) {
    fetch('src/ambil_buku_kategori.php?category_id=' + categoryId)
        .then(response => response.json())
        .then(data => {
            console.log(data);
            let booksContainer = document.querySelector('.books-grid');
            booksContainer.innerHTML = '';

            data.forEach(book => {
                let bookItem = document.createElement('div');
                bookItem.classList.add('book-card');

                let cover = 'assets/default-cover.jpg';
                if (book.cover) {
                    // Cek apakah cover adalah URL atau path lokal
                    if (book.cover.startsWith('http://') || book.cover.startsWith('https://')) {
                        cover = book.cover;
                    } else {
                        cover = 'assets/img/' + book.cover;
                    }
                }

                bookItem.setAttribute('data-id', book.id);
                bookItem.innerHTML = `
                    <img src="${cover}" alt="${book.judul}">
                    <div class="book-overlay">
                        <h4>${book.judul}</h4>
                        <p>${book.penulis}</p>
                    </div>
                `;

                bookItem.addEventListener('click', function () {
                    const id = this.dataset.id;
                    if (!id) {
                        console.warn('book-card ini belum punya data-id');
                        return;
                    }
                    window.location.href = 'src/detail_buku.php?id=' + encodeURIComponent(id);
                });

                booksContainer.appendChild(bookItem);
            });
        })
        .catch(error => console.error('Error:', error));
}

function searchPopularBooks() {
    const searchTerm = document.getElementById('popularSearchInput').value.toLowerCase().trim();
    const bookCards = document.querySelectorAll('.book-card');
    let visibleCount = 0;

    bookCards.forEach(card => {
        const judul = card.getAttribute('data-judul');
        const penulis = card.getAttribute('data-penulis');
        
        if (judul.includes(searchTerm) || penulis.includes(searchTerm) || searchTerm === '') {
            card.style.display = 'block';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });

    showSearchResult(visibleCount, bookCards.length);
}

document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('popularSearchInput');
    if (searchInput) {
        searchInput.addEventListener('input', searchPopularBooks);
    }
});

function showSearchResult(visible, total) {
    let existingMsg = document.querySelector('.search-result-msg');
    if (existingMsg) {
        existingMsg.remove();
    }

    const booksGrid = document.getElementById('booksGrid');
    
    if (visible === 0) {
        const msg = document.createElement('div');
        msg.className = 'search-result-msg no-results';
        msg.innerHTML = '<i class="fas fa-search"></i> <p>Tidak ada buku yang sesuai dengan pencarian</p>';
        booksGrid.before(msg);
    }
}

function filterByCategory(categoryId, categoryName = 'Semua Kategori') {
    const bookCards = document.querySelectorAll('.book-card');
    const categoryButtons = document.querySelectorAll('.category-btn');
    const activeCategoryLabel = document.getElementById('activeCategoryLabel');
    const categoryNameSpan = document.getElementById('categoryName');
    
    categoryButtons.forEach(btn => btn.classList.remove('active'));
    if (categoryId === 'all') {
        document.querySelector('[data-category="all"]').classList.add('active');
        activeCategoryLabel.style.display = 'none';
        
        bookCards.forEach(card => {
            card.style.display = 'block';
        });
    } else {
        document.querySelector(`[data-category="${categoryId}"]`).classList.add('active');
        activeCategoryLabel.style.display = 'flex';
        categoryNameSpan.textContent = categoryName;
        
        bookCards.forEach(card => {
            const cardCategoryId = card.getAttribute('data-kategori-id');
            if (cardCategoryId === categoryId.toString()) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    }
    
    document.getElementById('popularSearchInput').value = '';
}

window.onload = function() {
    filterByCategory('all');
}
</script>
</body>
</html>

