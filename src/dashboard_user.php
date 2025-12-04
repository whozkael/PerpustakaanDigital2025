<?php
session_start();
require_once '../config/koneksi.php';

$user_role = isset($_SESSION['role']) ? strtolower($_SESSION['role']) : (isset($_SESSION['ROLE']) ? strtolower($_SESSION['ROLE']) : '');

if (!isset($_SESSION['user_id']) || $user_role === 'admin') {
    header('Location: login.php');
    exit;
}

$user_id = (int) $_SESSION['user_id'];

$query_peminjaman = "
    SELECT p.*, b.judul, b.penulis, b.cover, b.tahun_terbit, k.nama_kategori,
           p.waktu_pinjam
    FROM peminjaman p
    LEFT JOIN buku b ON p.buku_id = b.id
    LEFT JOIN kategori_buku k ON b.kategori_id = k.id
    WHERE p.user_id = $user_id
    ORDER BY p.tanggal_pinjam DESC, p.waktu_pinjam DESC
";
$result_peminjaman = query($query_peminjaman);
$peminjaman_list = fetch_all($result_peminjaman);

$total_pinjam = count($peminjaman_list);
$sedang_pinjam = count(array_filter($peminjaman_list, function($p) {
    return $p['status'] === 'dipinjam';
}));
$telah_kembali = $total_pinjam - $sedang_pinjam;

$show_success = isset($_GET['success']) && $_GET['success'] == '1';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Saya - PustakaMaya</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="../assets/dashboard_user.css">
</head>
<body>

<nav class="navbar">
    <div class="container">
        <a href="../index.php" class="logo">
            <i class="fas fa-book-open"></i>
            <span>PustakaMaya</span>
        </a>

        <ul class="nav-menu">
            <li><a href="../index.php#beranda">Beranda</a></li>
            <li><a href="../index.php#rekomendasi">Rekomendasi</a></li>
            <li><a href="../index.php#aturan">Aturan</a></li>
            <li><a href="dashboard_user.php" class="active">Dashboard</a></li>
        </ul>

        <div class="nav-actions">
            <div class="user-welcome">
                <i class="fas fa-user-circle"></i>
                <span>Selamat Datang, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
            </div>
            <a href="logout.php" class="btn btn-outline">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>
</nav>

<section class="dashboard-section">
    <div class="container">
        <div class="dashboard-header">
            <h1><i class="fas fa-tachometer-alt"></i> Dashboard Saya</h1>
            <p>Kelola buku yang sedang Anda pinjam</p>
        </div>

        <?php if ($show_success): ?>
        <div class="success-message" id="successMessage">
            <i class="fas fa-check-circle"></i>
            Buku berhasil dipinjam! Silakan ambil buku di perpustakaan.
        </div>
        <?php endif; ?>

        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-book"></i>
                <h3>Total Peminjaman</h3>
                <p><?php echo $total_pinjam; ?></p>
            </div>
            <div class="stat-card">
                <i class="fas fa-clock"></i>
                <h3>Sedang Dipinjam</h3>
                <p><?php echo $sedang_pinjam; ?></p>
            </div>
            <div class="stat-card">
                <i class="fas fa-check-circle"></i>
                <h3>Telah Dikembalikan</h3>
                <p><?php echo $telah_kembali; ?></p>
            </div>
        </div>

        <div class="borrowed-books-section">
            <h2><i class="fas fa-book-open"></i> Buku yang Dipinjam</h2>

            <?php if (!empty($peminjaman_list)): ?>
                <div class="borrowed-books-grid">
                    <?php foreach ($peminjaman_list as $pinjam): ?>
                        <div class="borrowed-book-card <?php echo $pinjam['status'] === 'dipinjam' ? 'active' : 'returned'; ?>">
                            <div class="book-cover">
                                <?php
                                    $cover = '../assets/default-cover.jpg';
                                    if (!empty($pinjam['cover'])) {
                                        if (filter_var($pinjam['cover'], FILTER_VALIDATE_URL)) {
                                            $cover = $pinjam['cover'];
                                        } else {
                                            $cover = '../assets/img/' . $pinjam['cover'];
                                        }
                                    }
                                ?>
                                <img src="<?php echo htmlspecialchars($cover); ?>" alt="<?php echo htmlspecialchars($pinjam['judul']); ?>">
                            </div>

                            <div class="book-info">
                                <h3><?php echo htmlspecialchars($pinjam['judul']); ?></h3>
                                <p class="author"><strong>Penulis:</strong> <?php echo htmlspecialchars($pinjam['penulis']); ?></p>
                                <p class="category"><strong>Kategori:</strong> <?php echo htmlspecialchars($pinjam['nama_kategori'] ?? 'Tanpa Kategori'); ?></p>
                                <p class="year"><strong>Tahun:</strong> <?php echo htmlspecialchars($pinjam['tahun_terbit']); ?></p>

                                <div class="borrow-details">
                                    <p><i class="fas fa-calendar-plus"></i> <strong>Dipinjam:</strong> 
                                        <?php 
                                        if (!empty($pinjam['waktu_pinjam'])) {
                                            echo date('d/m/Y', strtotime($pinjam['tanggal_pinjam'])) . ' ' . date('H:i', strtotime($pinjam['waktu_pinjam']));
                                        } else {
                                            echo date('d/m/Y H:i', strtotime($pinjam['tanggal_pinjam']));
                                        }
                                        ?>
                                    </p>
                                    <p><i class="fas fa-calendar-times"></i> <strong>Jatuh Tempo:</strong> 
                                        <?php 
                                        if (!empty($pinjam['waktu_pinjam'])) {
                                            echo date('d/m/Y', strtotime($pinjam['tanggal_kembali'])) . ' ' . date('H:i', strtotime($pinjam['waktu_pinjam']));
                                        } else {
                                            echo date('d/m/Y', strtotime($pinjam['tanggal_kembali'])) . ' 23:59';
                                        }
                                        ?>
                                    </p>
                                    <p><i class="fas fa-info-circle"></i> <strong>Status:</strong>
                                        <span class="status-badge <?php echo $pinjam['status']; ?>">
                                            <i class="fas fa-<?php echo $pinjam['status'] === 'dipinjam' ? 'clock' : 'check'; ?>"></i>
                                            <?php echo ucfirst($pinjam['status']); ?>
                                        </span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-book-open"></i>
                    <h3>Belum Ada Buku yang Dipinjam</h3>
                    <p>Anda belum meminjam buku apapun. Mulai jelajahi katalog kami!</p>
                    <a href="../index.php#katalog" class="btn btn-primary">
                        <i class="fas fa-search"></i>
                        Jelajahi Buku
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<script>
<?php if ($show_success): ?>
setTimeout(function() {
    const successMessage = document.getElementById('successMessage');
    if (successMessage) {
        successMessage.style.display = 'none';
    }
}, 5000);
<?php endif; ?>
</script>
</body>
</html>
