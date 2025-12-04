<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    $redirect = isset($_GET['id']) ? 'detail_buku.php?id=' . (int)$_GET['id'] : 'index.php';
    header('Location: login.php?redirect=' . urlencode($redirect));
    exit;
}

$user_role = $_SESSION['role'] ?? $_SESSION['ROLE'] ?? '';
if (strtolower($user_role) === 'admin') {
    $_SESSION['borrow_error'] = 'Admin tidak dapat meminjam buku. Silakan login sebagai user.';
    header('Location: detail_buku.php?id=' . (int)$_GET['id']);
    exit;
}

if (!isset($_GET['id'])) {
    die('Buku tidak ditemukan.');
}

$id_buku = (int) $_GET['id'];
$user_id = (int) $_SESSION['user_id'];

if ($id_buku <= 0) {
    die('ID buku tidak valid.');
}

$sql_buku = "SELECT id, judul, stok FROM buku WHERE id = $id_buku LIMIT 1";
$result_buku = query($sql_buku);

if (mysqli_num_rows($result_buku) === 0) {
    die('Buku tidak ditemukan.');
}

$buku = fetch_one($result_buku);

if ($buku['stok'] <= 0) {
    $success = false;
    $error = 'Maaf, stok buku ini sudah habis.';
} else {
    $sql_cek_pinjam = "
        SELECT id FROM peminjaman
        WHERE user_id = $user_id AND buku_id = $id_buku AND status = 'dipinjam'
        LIMIT 1
    ";
    $result_cek = query($sql_cek_pinjam);

    if (mysqli_num_rows($result_cek) > 0) {
        $success = false;
        $error = 'Anda sudah meminjam buku ini dan belum mengembalikannya.';
    } else {
        $tanggal_pinjam = date('Y-m-d');
        $waktu_pinjam = date('H:i:s');
        $tanggal_kembali = date('Y-m-d', strtotime('+7 days'));

        $sql_pinjam = "
            INSERT INTO peminjaman (user_id, buku_id, tanggal_pinjam, waktu_pinjam, tanggal_kembali, status)
            VALUES ($user_id, $id_buku, '$tanggal_pinjam', '$waktu_pinjam', '$tanggal_kembali', 'dipinjam')
        ";

        if (query($sql_pinjam)) {
            $id_peminjaman = mysqli_insert_id($conn);

            $stok_baru = $buku['stok'] - 1;
            $sql_update_stok = "UPDATE buku SET stok = $stok_baru WHERE id = $id_buku";
            query($sql_update_stok);

            $aktivitas = addslashes("Meminjam buku: " . $buku['judul']);
            $sql_log = "
                INSERT INTO log_aktivitas (user_id, aktivitas, tanggal)
                VALUES ($user_id, '$aktivitas', NOW())
            ";
            @query($sql_log);

            $success = true;
        } else {
            $success = false;
            $error = 'Terjadi kesalahan saat memproses peminjaman.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proses Peminjaman - PustakaMaya</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="../assets/peminjaman.css">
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
            <li><a href="../index.php#katalog">Rekomendasi</a></li>
            <li><a href="../index.php#aturan">Aturan</a></li>
        </ul>

        <div class="nav-actions">
            <span class="user-greeting">Halo, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
            <a href="dashboard_user.php" class="btn btn-outline">Dashboard</a>
            <a href="logout.php" class="btn btn-outline">Logout</a>
        </div>
    </div>
</nav>

<section class="peminjaman-section">
    <div class="container">
        <div class="peminjaman-container">
            <?php if ($success): ?>
                <div class="peminjaman-result success">
                    <div class="result-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h2>Peminjaman Berhasil!</h2>
                    <p>Buku <strong>"<?php echo htmlspecialchars($buku['judul']); ?>"</strong> telah berhasil dipinjam.</p>

                    <div class="peminjaman-details">
                        <div class="detail-item">
                            <i class="fas fa-calendar-plus"></i>
                            <span><strong>Tanggal Pinjam:</strong> <?php echo date('d F Y', strtotime($tanggal_pinjam)); ?></span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-calendar-times"></i>
                            <span><strong>Jatuh Tempo:</strong> <?php echo date('d F Y', strtotime($tanggal_kembali)); ?></span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-clock"></i>
                            <span><strong>Durasi:</strong> 7 hari</span>
                        </div>
                    </div>

                    <div class="peminjaman-instructions">
                        <h3><i class="fas fa-info-circle"></i> Instruksi Selanjutnya:</h3>
                        <ul>
                            <li>Silakan ambil buku di perpustakaan dalam waktu 24 jam</li>
                            <li>Bawa kartu pelajar saat mengambil buku</li>
                            <li>Kembalikan buku tepat waktu untuk menghindari denda</li>
                        </ul>
                    </div>

                    <div class="peminjaman-actions">
                        <a href="dashboard_user.php" class="btn btn-primary">
                            <i class="fas fa-tachometer-alt"></i>
                            Lihat Dashboard
                        </a>
                        <a href="../index.php#katalog" class="btn btn-outline">
                            <i class="fas fa-search"></i>
                            Cari Buku Lain
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div class="peminjaman-result error">
                    <div class="result-icon">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <h2>Peminjaman Gagal</h2>
                    <p><?php echo htmlspecialchars($error); ?></p>

                    <div class="peminjaman-actions">
                        <a href="detail_buku.php?id=<?php echo $id_buku; ?>" class="btn btn-primary">
                            <i class="fas fa-arrow-left"></i>
                            Kembali ke Detail Buku
                        </a>
                        <a href="dashboard_user.php" class="btn btn-outline">
                            <i class="fas fa-tachometer-alt"></i>
                            Lihat Dashboard
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

</body>
</html>
