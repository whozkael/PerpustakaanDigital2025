<?php
session_start();
require_once '../config/koneksi.php';

$user_role = $_SESSION['role'] ?? $_SESSION['ROLE'] ?? '';
if (!isset($_SESSION['user_id']) || strtolower($user_role) !== 'admin') {
    header('Location: login_admin.php');
    exit;
}

$query_buku = "SELECT COUNT(*) AS total FROM buku";
$result_buku = query($query_buku);
$total_buku = mysqli_fetch_assoc($result_buku)['total'] ?? 0;

$query_kategori = "SELECT COUNT(*) AS total FROM kategori_buku";
$result_kategori = query($query_kategori);
$total_kategori = mysqli_fetch_assoc($result_kategori)['total'] ?? 0;

$query_pengguna = "SELECT COUNT(*) AS total FROM users";
$result_pengguna = query($query_pengguna);
$total_pengguna = mysqli_fetch_assoc($result_pengguna)['total'] ?? 0;

$query_aktivitas = "
    SELECT p.*, u.username, b.judul, p.waktu_pinjam
    FROM peminjaman p
    JOIN users u ON p.user_id = u.id
    JOIN buku b ON p.buku_id = b.id
    ORDER BY p.tanggal_pinjam DESC, p.waktu_pinjam DESC
    LIMIT 10
";
$result_aktivitas = query($query_aktivitas);
$log_aktivitas = fetch_all($result_aktivitas) ?? [];

foreach ($log_aktivitas as &$aktivitas) {
    $tanggal_kembali = strtotime($aktivitas['tanggal_kembali']);
    $sekarang = time();

    if ($aktivitas['status'] == 'dikembalikan') {
        $aktivitas['status_display'] = 'Sudah Dikembalikan';
        $aktivitas['denda'] = 0;
    } elseif ($sekarang > $tanggal_kembali) {
        $hari_terlambat = ceil(($sekarang - $tanggal_kembali) / (60 * 60 * 24));
        $aktivitas['status_display'] = 'Terlambat';
        $aktivitas['denda'] = $hari_terlambat * 1000;
    } else {
        $aktivitas['status_display'] = 'Sedang Dipinjam';
        $aktivitas['denda'] = 0;
    }
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Perpustakaan Digital</title>
    <link rel="stylesheet" href="../assets/dashboard_admin.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <h2><i class="fas fa-book-open"></i> Admin Panel</h2>
            <ul>
                <li><a href="index.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="buku.php"><i class="fas fa-book"></i> Kelola Buku</a></li>
                <li><a href="kategori.php"><i class="fas fa-tags"></i> Kelola Kategori</a></li>
                <li><a href="pengguna.php"><i class="fas fa-users"></i> Kelola Pengguna</a></li>
                <li><a href="pengaturan.php"><i class="fas fa-cog"></i> Pengaturan</a></li>
                <li><a href="../src/logout.php" style="margin-top: 20px;"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="header">
                <h1><i class="fas fa-tachometer-alt"></i> Dashboard Admin</h1>
                <div class="user-info">
                    <span>Selamat datang, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                </div>
            </div>

            <div class="stats">
                <div class="stat-item">
                    <i class="fas fa-book"></i>
                    <h3>Total Buku</h3>
                    <p><?php echo $total_buku; ?></p>
                </div>
                <div class="stat-item">
                    <i class="fas fa-tags"></i>
                    <h3>Total Kategori</h3>
                    <p><?php echo $total_kategori; ?></p>
                </div>
                <div class="stat-item">
                    <i class="fas fa-users"></i>
                    <h3>Total Pengguna</h3>
                    <p><?php echo $total_pengguna; ?></p>
                </div>
            </div>

            <div class="recent-books">
                <h2><i class="fas fa-history"></i> Log Aktivitas Peminjaman</h2>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Judul Buku</th>
                                <th>Status</th>
                                <th>Tanggal Pinjam</th>
                                <th>Waktu</th>
                                <th>Tanggal Kembali</th>
                                <th>Denda</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($log_aktivitas as $aktivitas): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($aktivitas['id']); ?></td>
                                    <td><?php echo htmlspecialchars($aktivitas['username']); ?></td>
                                    <td><?php echo htmlspecialchars($aktivitas['judul']); ?></td>
                                    <td><?php echo htmlspecialchars($aktivitas['status_display']); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($aktivitas['tanggal_pinjam'])); ?></td>
                                    <td><?php echo $aktivitas['waktu_pinjam'] ? date('H:i', strtotime($aktivitas['waktu_pinjam'])) : '-'; ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($aktivitas['tanggal_kembali'])); ?></td>
                                    <td>Rp <?php echo number_format($aktivitas['denda'], 0, ',', '.'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($log_aktivitas)): ?>
                                <tr>
                                    <td colspan="8" style="text-align: center; color: #666;">Belum ada aktivitas peminjaman</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        function confirmDelete(id, type) {
            if (confirm('Apakah Anda yakin ingin menghapus item ini?')) {
                window.location.href = type + '.php?action=delete&id=' + id;
            }
        }
    </script>
</body>
</html>
