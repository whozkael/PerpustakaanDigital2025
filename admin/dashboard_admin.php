<?php
include('../config/koneksi.php');

$query = "SELECT id, judul, penulis, kategori, status, added_date FROM buku ORDER BY added_date DESC LIMIT 5";
$result = query($query);
$buku_terbaru = fetch_all($result);

$query_count = "SELECT COUNT(*) AS total_buku FROM buku";
$result_count = query($query_count);
$total_buku = mysqli_fetch_assoc($result_count)['total_buku'];

$query_log = "
    SELECT p.*, u.username, b.judul
    FROM peminjaman p
    JOIN users u ON p.user_id = u.id
    JOIN buku b ON p.buku_id = b.id
    ORDER BY p.tanggal_pinjam DESC
    LIMIT 10
";
$result_log = query($query_log);
$log_aktivitas = fetch_all($result_log);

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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <h2><i class="fas fa-book-open"></i> Admin Dashboard</h2>
            <ul>
                <li><a href="index.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="buku.php"><i class="fas fa-book"></i> Buku</a></li>
                <li><a href="kategori.php"><i class="fas fa-tags"></i> Kategori</a></li>
                <li><a href="pengaturan.php"><i class="fas fa-cog"></i> Pengaturan</a></li>
                <li><a href="../src/logout.php" style="margin-top: 20px;"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="header">
                <h1><i class="fas fa-tachometer-alt"></i>Dashboard Admin</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i> Admin
                </div>
            </div>

            <div class="stats">
                <div class="stat-item">
                    <i class="fas fa-book"></i>
                    <h3>Total Buku</h3>
                    <p><?php echo $total_buku; ?></p>
                </div>
                <div class="stat-item">
                    <i class="fas fa-book-reader"></i>
                    <h3>Sedang Dipinjam</h3>
                    <p><?php 
                        $query_dipinjam = "SELECT COUNT(*) AS total FROM peminjaman WHERE status = 'dipinjam'";
                        $result_dipinjam = query($query_dipinjam);
                        echo mysqli_fetch_assoc($result_dipinjam)['total'];
                    ?></p>
                </div>
                <div class="stat-item">
                    <i class="fas fa-users"></i>
                    <h3>Total User</h3>
                    <p><?php 
                        $query_users = "SELECT COUNT(*) AS total FROM users WHERE ROLE != 'admin'";
                        $result_users = query($query_users);
                        echo mysqli_fetch_assoc($result_users)['total'];
                    ?></p>
                </div>
                <div class="stat-item">
                    <i class="fas fa-clock"></i>
                    <h3>Terlambat</h3>
                    <p><?php 
                        $query_terlambat = "SELECT COUNT(*) AS total FROM peminjaman WHERE status = 'dipinjam' AND tanggal_kembali < CURDATE()";
                        $result_terlambat = query($query_terlambat);
                        echo mysqli_fetch_assoc($result_terlambat)['total'];
                    ?></p>
                </div>
            </div>

            <div class="recent-books">
                <h2><i class="fas fa-clock"></i> Buku Terbaru</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Tanggal Tambah</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($buku_terbaru as $buku): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($buku['id']); ?></td>
                                <td><?php echo htmlspecialchars($buku['judul']); ?></td>
                                <td><?php echo htmlspecialchars($buku['penulis']); ?></td>
                                <td><?php echo htmlspecialchars($buku['kategori']); ?></td>
                                <td><?php echo htmlspecialchars($buku['status']); ?></td>
                                <td><?php echo htmlspecialchars($buku['added_date']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="recent-books" style="margin-top: 30px;">
                <h2><i class="fas fa-history"></i> Log Aktivitas Peminjaman</h2>
                <table>
                <thead>
                    <tr>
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
                            <td><?php echo htmlspecialchars($aktivitas['username']); ?></td>
                            <td><?php echo htmlspecialchars($aktivitas['judul']); ?></td>
                            <td><?php echo htmlspecialchars($aktivitas['status_display']); ?></td>
                            <td><?php echo htmlspecialchars($aktivitas['tanggal_pinjam']); ?></td>
                            <td><?php echo $aktivitas['waktu_pinjam'] ? date('H:i', strtotime($aktivitas['waktu_pinjam'])) : '-'; ?></td>
                            <td><?php echo htmlspecialchars($aktivitas['tanggal_kembali']); ?></td>
                            <td>Rp <?php echo number_format($aktivitas['denda'], 0, ',', '.'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        </div>
    </div>
</body>
</html>
