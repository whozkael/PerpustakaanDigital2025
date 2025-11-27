<?php
session_start();
require_once '../config/koneksi.php';

// cek id buku
if (!isset($_GET['id'])) {
    die('Buku tidak ditemukan.');
}

$id = (int) $_GET['id'];
if ($id <= 0) {
    die('Buku tidak valid.');
}

// ambil data buku utama
$sql = "
    SELECT b.*, k.nama_kategori 
    FROM buku b
    LEFT JOIN kategori_buku k ON b.kategori_id = k.id
    WHERE b.id = $id
    LIMIT 1
";
$result = query($sql);

if (mysqli_num_rows($result) === 0) {
    die('Buku tidak ditemukan.');
}

$buku = fetch_one($result);

// cover (fallback kalau null/kosong)
$coverPath = '../assets/default-cover.jpg';
if (!empty($buku['cover'])) {
    // kalau kamu simpan nama file saja di DB
    $coverPath = '../uploads/' . $buku['cover'];
    // kalau kamu simpan URL penuh, pakai ini:
    // $coverPath = $buku['cover'];
}

// ambil buku terkait (kategori sama, beda id)
$related = fetch_all(
    query("
        SELECT id, judul, penulis, cover
        FROM buku
        WHERE kategori_id = " . (int)$buku['kategori_id'] . "
        AND id <> $id
        LIMIT 4
    ")
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($buku['judul']); ?> - PustakaMaya</title>

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- CSS Utama -->
    <link rel="stylesheet" href="../assets/style.css">

    <!-- CSS khusus detail buku -->
    <link rel="stylesheet" href="../assets/detail_buku.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
    <div class="container">
        <a href="../index.php" class="logo">
            <i class="fas fa-book-open"></i>
            <span>PustakaMaya</span>
        </a>

        <ul class="nav-menu">
            <li><a href="../index.php#beranda">Beranda</a></li>
            <li><a href="../index.php#katalog">Rekomendasi</a></li>
            <li><a href="../index.php#tentang">Aturan</a></li>
        </ul>

        <div class="nav-actions">
            <a href="login.php" class="btn btn-outline">Login</a>
        </div>
    </div>
</nav>

<!-- DETAIL BUKU -->
<section class="book-detail-page">
    <div class="container detail-layout">

        <!-- Kiri: Cover + Info -->
        <div class="detail-main">
            <div class="detail-top">
                <div class="detail-cover">
                    <img src="<?php echo htmlspecialchars($coverPath); ?>"
                        alt="<?php echo htmlspecialchars($buku['judul']); ?>">
                </div>

                <div class="detail-info">
                    <p class="detail-breadcrumb">
                        <a href="../index.php">Beranda</a> /
                        <span><?php echo htmlspecialchars($buku['nama_kategori'] ?? 'Tanpa Kategori'); ?></span> /
                        <span><?php echo htmlspecialchars($buku['judul']); ?></span>
                    </p>

                    <h1 class="detail-title"><?php echo htmlspecialchars($buku['judul']); ?></h1>

                    <p class="detail-author">
                        Penulis: <span><?php echo htmlspecialchars($buku['penulis']); ?></span>
                    </p>

                    <p class="detail-meta">
                        <span><i class="fas fa-calendar"></i> Tahun: <?php echo htmlspecialchars($buku['tahun_terbit']); ?></span>
                        <?php if (!empty($buku['nama_kategori'])): ?>
                            <span><i class="fas fa-tag"></i> Kategori: <?php echo htmlspecialchars($buku['nama_kategori']); ?></span>
                        <?php endif; ?>
                    </p>

                    <p class="detail-stock">
                        Status:
                        <?php if ($buku['stok'] > 0): ?>
                            <span class="badge-tersedia">Tersedia (Stok: <?php echo (int)$buku['stok']; ?>)</span>
                        <?php else: ?>
                            <span class="badge-habis">Stok Habis</span>
                        <?php endif; ?>
                    </p>

                    <div class="detail-actions">
                        <?php if ($buku['stok'] > 0): ?>
                            <!-- nanti bisa diarahkan ke proses peminjaman -->
                            <button class="btn btn-primary">
                                <i class="fas fa-book-open"></i>
                                Pinjam Buku
                            </button>
                        <?php else: ?>
                            <button class="btn btn-disabled" disabled>
                                Tidak bisa dipinjam (Stok Habis)
                            </button>
                        <?php endif; ?>

                        <a href="../index.php#katalog" class="btn btn-outline">
                            <i class="fas fa-arrow-left"></i>
                            Kembali ke katalog
                        </a>
                    </div>
                </div>
            </div>

            <!-- Deskripsi / Detail lain -->
            <div class="detail-description-card">
                <h2>Deskripsi Buku</h2>
                <p>
                    <?php
                    if (!empty($buku['deskripsi'])) {
                        echo nl2br(htmlspecialchars($buku['deskripsi']));
                    } else {
                        echo 'Belum ada deskripsi untuk buku ini.';
                    }
                    ?>
                </p>

                <table class="detail-table">
                    <tr>
                        <th>Judul Buku</th>
                        <td><?php echo htmlspecialchars($buku['judul']); ?></td>
                    </tr>
                    <tr>
                        <th>Penulis</th>
                        <td><?php echo htmlspecialchars($buku['penulis']); ?></td>
                    </tr>
                    <tr>
                        <th>Kategori</th>
                        <td><?php echo htmlspecialchars($buku['nama_kategori'] ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <th>Tahun Terbit</th>
                        <td><?php echo htmlspecialchars($buku['tahun_terbit']); ?></td>
                    </tr>
                    <tr>
                        <th>Stok</th>
                        <td><?php echo (int)$buku['stok']; ?></td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Kanan: Buku Terkait -->
        <aside class="detail-sidebar">
            <h3>Buku Terkait</h3>

            <?php if (!empty($related)): ?>
                <ul class="related-list">
                    <?php foreach ($related as $r): ?>
                        <?php
                        $relCover = '../assets/default-cover.jpg';
                        if (!empty($r['cover'])) {
                            $relCover = '../uploads/' . $r['cover'];
                        }
                        ?>
                        <li class="related-item"
                            onclick="window.location.href='detail_buku.php?id=<?php echo $r['id']; ?>'">
                            <div class="related-cover">
                                <img src="<?php echo htmlspecialchars($relCover); ?>"
                                    alt="<?php echo htmlspecialchars($r['judul']); ?>">
                            </div>
                            <div class="related-info">
                                <p class="related-title"><?php echo htmlspecialchars($r['judul']); ?></p>
                                <p class="related-author"><?php echo htmlspecialchars($r['penulis']); ?></p>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>Tidak ada buku terkait.</p>
            <?php endif; ?>
        </aside>
    </div>
</section>

</body>
</html>
