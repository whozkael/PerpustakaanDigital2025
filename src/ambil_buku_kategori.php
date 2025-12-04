<?php
require_once '../config/koneksi.php';

if (isset($_GET['category_id'])) {
    $category_id = $_GET['category_id'];

    $sql = "SELECT id, judul, penulis, cover FROM buku WHERE kategori_id = ? AND is_populer = 1";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $category_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $buku = fetch_all($result);

    echo json_encode($buku);
}
?>
