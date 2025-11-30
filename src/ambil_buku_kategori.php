<?php
require_once '../config/koneksi.php';

if (isset($_GET['category_id'])) {
    // Ambil ID kategori yang dipilih
    $category_id = $_GET['category_id'];

    // Gunakan prepared statement untuk mencegah SQL Injection
    $sql = "SELECT id, judul, penulis, cover FROM buku WHERE kategori_id = ? AND is_populer = 1";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $category_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    // Ambil data buku dalam bentuk array
    $buku = fetch_all($result);

    // Mengirimkan data buku dalam format JSON
    echo json_encode($buku);
}
?>
