<?php
include('../config/koneksi.php');

// Mengambil data buku terbaru
$query = "SELECT id, judul, penulis, kategori, status, added_date FROM buku ORDER BY added_date DESC LIMIT 5";
$result = query($query);
$buku_terbaru = fetch_all($result);

// Menghitung jumlah buku
$query_count = "SELECT COUNT(*) AS total_buku FROM buku";
$result_count = query($query_count);
$total_buku = mysqli_fetch_assoc($result_count)['total_buku'];

// Menutup koneksi
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Perpustakaan Digital</title>
    <link rel="stylesheet" href="style.css">
    <!-- Bisa menambahkan library CSS seperti Bootstrap atau lainnya jika diperlukan -->
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <h2>Admin Dashboard</h2>
            <ul>
                <li><a href="#">Dashboard</a></li>
                <li><a href="#">Buku</a></li>
                <li><a href="#">Kategori</a></li>
                <li><a href="#">Pengaturan</a></li>
            </ul>
        </div>

        <div class="main-content">
            <h1>Dashboard Admin</h1>

            <div class="stats">
                <div class="stat-item">
                    <h3>Total Buku</h3>
                    <p><?php echo $total_buku; ?></p>
                </div>
            </div>

            <h2>Buku Terbaru</h2>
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
    </div>
</body>
</html>
