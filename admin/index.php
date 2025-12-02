<?php
session_start();
require_once '../config/koneksi.php';

// Cek apakah user sudah login dan role admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../src/login.php');
    exit;
}

// Mengambil statistik
$query_buku = "SELECT COUNT(*) AS total FROM buku";
$result_buku = query($query_buku);
$total_buku = mysqli_fetch_assoc($result_buku)['total'] ?? 0;

$query_kategori = "SELECT COUNT(*) AS total FROM kategori_buku";
$result_kategori = query($query_kategori);
$total_kategori = mysqli_fetch_assoc($result_kategori)['total'] ?? 0;

$query_pengguna = "SELECT COUNT(*) AS total FROM users";
$result_pengguna = query($query_pengguna);
$total_pengguna = mysqli_fetch_assoc($result_pengguna)['total'] ?? 0;

// Mengambil log aktivitas peminjam buku terbaru
$query_aktivitas = "
    SELECT la.id, la.aktivitas, la.tanggal, u.username, b.judul as buku_judul
    FROM log_aktivitas la
    LEFT JOIN users u ON la.user_id = u.id
    LEFT JOIN peminjaman p ON la.aktivitas LIKE CONCAT('%', p.id, '%')
    LEFT JOIN buku b ON p.buku_id = b.id
    ORDER BY la.tanggal DESC LIMIT 10
";
$result_aktivitas = query($query_aktivitas);
$log_aktivitas = fetch_all($result_aktivitas) ?? [];

// Menutup koneksi
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Perpustakaan Digital</title>
    <link rel="stylesheet" href="../assets/dashboard_admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <h2><i class="fas fa-tachometer-alt"></i> Admin Panel</h2>
            <ul>
                <li><a href="index.php" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="buku.php"><i class="fas fa-book"></i> Kelola Buku</a></li>
                <li><a href="kategori.php"><i class="fas fa-tags"></i> Kelola Kategori</a></li>
                <li><a href="pengguna.php"><i class="fas fa-users"></i> Kelola Pengguna</a></li>
                <li><a href="pengaturan.php"><i class="fas fa-cog"></i> Pengaturan</a></li>
                <li><a href="../src/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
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
                <h2><i class="fas fa-history"></i> Log Aktivitas Peminjam Buku</h2>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Pengguna</th>
                                <th>Aktivitas</th>
                                <th>Buku</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($log_aktivitas as $aktivitas): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($aktivitas['id']); ?></td>
                                    <td><?php echo htmlspecialchars($aktivitas['username'] ?? 'System'); ?></td>
                                    <td><?php echo htmlspecialchars($aktivitas['aktivitas']); ?></td>
                                    <td><?php echo htmlspecialchars($aktivitas['buku_judul'] ?? '-'); ?></td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($aktivitas['tanggal'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($log_aktivitas)): ?>
                                <tr>
                                    <td colspan="5" style="text-align: center; color: #666;">Belum ada aktivitas peminjaman</td>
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
