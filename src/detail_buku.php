<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_GET['id'])) {
    die('Buku tidak ditemukan.');
}

$id = (int) $_GET['id'];
if ($id <= 0) {
    die('Buku tidak valid.');
}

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

$coverPath = '../assets/default-cover.jpg';
if (!empty($buku['cover'])) {
    if (filter_var($buku['cover'], FILTER_VALIDATE_URL)) {
        $coverPath = $buku['cover'];
    } else {
        $coverPath = '../assets/img/' . $buku['cover'];
    }
}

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

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="../assets/detail_buku.css">
    <link rel="stylesheet" href="../assets/modal_pinjam_buku.css">
</head>
<body>

<?php if (isset($_SESSION['borrow_error'])): ?>
    <div id="errorModal" class="modal" style="display: block;">
        <div class="modal-content" style="max-width: 500px; text-align: center; padding: 40px;">
            <div style="font-size: 60px; color: #ef4444; margin-bottom: 20px;">
                <i class="fas fa-exclamation-circle"></i>
            </div>
            <h2 style="color: #1e293b; margin-bottom: 15px;">Akses Ditolak</h2>
            <p style="color: #64748b; font-size: 16px; margin-bottom: 30px;">
                <?php echo htmlspecialchars($_SESSION['borrow_error']); ?>
            </p>
            <button onclick="closeErrorModal()" class="btn btn-primary" style="padding: 12px 40px;">
                <i class="fas fa-check"></i> Mengerti
            </button>
        </div>
    </div>
    <?php unset($_SESSION['borrow_error']); ?>
<?php endif; ?>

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
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="dashboard_user.php" class="btn btn-primary">
                    <i class="fas fa-user"></i> Dashboard
                </a>
            <?php else: ?>
                <a href="login.php" class="btn btn-primary">Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<section class="book-detail-page">
    <div class="container detail-layout">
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
                            <button class="btn btn-primary" onclick="checkAdminAndOpenModal(<?php echo $buku['id']; ?>, '<?php echo addslashes($buku['judul']); ?>', <?php echo (int)$buku['stok']; ?>)">
                                <i class="fas fa-book-open"></i>
                                Pinjam Buku
                            </button>
                        <?php else: ?>
                            <button class="btn btn-disabled" disabled>
                                Tidak bisa dipinjam (Stok Habis)
                            </button>
                        <?php endif; ?>

                        <a href="../index.php#popular" class="btn btn-outline">
                            <i class="fas fa-arrow-left"></i>
                            Kembali ke Katalog
                        </a>
                    </div>
                </div>
            </div>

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

        <aside class="detail-sidebar">
            <h3>Buku Terkait</h3>

            <?php if (!empty($related)): ?>
                <ul class="related-list">
                    <?php foreach ($related as $r): ?>
                        <?php
                        $relCover = '../assets/default-cover.jpg';
                        if (!empty($r['cover'])) {
                            // Cek apakah cover adalah URL atau path lokal
                            if (filter_var($r['cover'], FILTER_VALIDATE_URL)) {
                                $relCover = $r['cover'];
                            } else {
                                $relCover = '../assets/img/' . $r['cover'];
                            }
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

<div id="pinjamModal" class="modal-overlay">
    <div class="modal-container">
        <button class="modal-close" onclick="closePinjamModal()">
            <i class="fas fa-times"></i>
        </button>

        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-icon">
                    <i class="fas fa-book-reader"></i>
                </div>
                <h2>Pinjam Buku Ini</h2>
                <p class="modal-subtitle">Pinjam buku untuk dibaca dalam waktu 7 hari</p>
            </div>

            <div class="modal-body">
                <div class="book-info-section">
                    <h3 id="modalBookTitle">Loading...</h3>
                </div>

                <div class="pinjam-info-cards">
                    <div class="pinjam-info-card">
                        <i class="fas fa-clock"></i>
                        <div class="label">Durasi Pinjam</div>
                        <div class="value">7 Hari</div>
                    </div>
                    <div class="pinjam-info-card">
                        <i class="fas fa-boxes"></i>
                        <div class="label">Stok Tersedia</div>
                        <div class="value" id="modalBookStock">0 Buku</div>
                    </div>
                    <div class="pinjam-info-card">
                        <i class="fas fa-money-bill-wave"></i>
                        <div class="label">Gratis</div>
                        <div class="value">Rp 0</div>
                    </div>
                </div>

                <div id="stockWarning" class="pinjam-warning" style="display: none;">
                    <i class="fas fa-exclamation-triangle"></i>
                    <div>
                        <strong>Perhatian!</strong> Stok buku terbatas. Segera pinjam sebelum kehabisan.
                    </div>
                </div>

                <div class="pinjam-rules">
                    <strong><i class="fas fa-info-circle"></i> Ketentuan Peminjaman:</strong>
                    <ul>
                        <li>Buku harus dikembalikan dalam waktu 7 hari</li>
                        <li>Denda keterlambatan Rp 1.000/hari</li>
                        <li>Ambil buku di perpustakaan dalam 24 jam</li>
                        <li>Bawa kartu identitas saat pengambilan</li>
                    </ul>
                </div>
            </div>

            <div class="modal-footer">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <button id="btnPinjam" class="btn-modal btn-primary" onclick="prosesPinjam()">
                        <i class="fas fa-book-open"></i>
                        Pinjam Sekarang
                    </button>
                    <button class="btn-modal btn-outline" onclick="closePinjamModal()">
                        Batal
                    </button>
                <?php else: ?>
                    <a href="login.php?redirect=detail_buku.php?id=<?php echo $buku['id']; ?>" class="btn-modal btn-primary">
                        <i class="fas fa-sign-in-alt"></i>
                        Login untuk Meminjam
                    </a>
                    <button class="btn-modal btn-outline" onclick="closePinjamModal()">
                        Batal
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
let currentBookId = null;
const userRole = '<?php echo strtolower($_SESSION['role'] ?? $_SESSION['ROLE'] ?? ''); ?>';

function checkAdminAndOpenModal(bookId, bookTitle, bookStock) {
    if (userRole === 'admin') {
        showAdminError();
    } else {
        openPinjamModal(bookId, bookTitle, bookStock);
    }
}

function showAdminError() {
    const modal = document.getElementById('pinjamModal');
    const modalDialog = modal.querySelector('.modal-dialog');
    modalDialog.innerHTML = `
        <div class="modal-content" style="text-align: center; padding: 50px 40px;">
            <div style="font-size: 70px; color: #ef4444; margin-bottom: 24px;">
                <i class="fas fa-exclamation-circle"></i>
            </div>
            <h2 style="color: #1e293b; margin-bottom: 16px; font-size: 28px; font-weight: 700;">Akses Ditolak</h2>
            <p style="color: #64748b; font-size: 17px; margin-bottom: 36px; line-height: 1.6;">
                Admin tidak dapat meminjam buku. Silakan login sebagai user.
            </p>
            <button onclick="closePinjamModal()" class="btn btn-primary" style="padding: 14px 48px; font-size: 16px; font-weight: 600;">
                <i class="fas fa-check"></i> Mengerti
            </button>
        </div>
    `;
    
    modal.classList.add('show');
    document.body.style.overflow = 'hidden';
}

function openPinjamModal(bookId, bookTitle, bookStock) {
    currentBookId = bookId;
    document.getElementById('modalBookTitle').textContent = bookTitle;
    document.getElementById('modalBookStock').textContent = bookStock + ' Buku';
    const warningEl = document.getElementById('stockWarning');
    if (bookStock <= 3) {
        warningEl.style.display = 'flex';
    } else {
        warningEl.style.display = 'none';
    }
    const modal = document.getElementById('pinjamModal');
    modal.classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closePinjamModal() {
    const modal = document.getElementById('pinjamModal');
    modal.classList.remove('show');
    document.body.style.overflow = 'auto';
    currentBookId = null;
}

function closeErrorModal() {
    const modal = document.getElementById('errorModal');
    modal.style.display = 'none';
    document.body.style.overflow = 'auto';
}

function prosesPinjam() {
    if (!currentBookId) return;
    window.location.href = 'pinjam_buku.php?id=' + currentBookId;
}

document.addEventListener('click', function(event) {
    const modal = document.getElementById('pinjamModal');
    if (event.target === modal) {
        closePinjamModal();
    }
});

document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closePinjamModal();
    }
});
</script>
</body>
</html>