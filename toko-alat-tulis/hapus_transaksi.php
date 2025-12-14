<?php
include 'koneksi.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    // 1. Hapus detail penjualan yang terkait
    mysqli_query($koneksi, "DELETE FROM detail_penjualan WHERE penjualan_id='$id'");
    
    // 2. Hapus data utama penjualan
    mysqli_query($koneksi, "DELETE FROM penjualan WHERE id='$id'");
}

header("location:penjualan.php");
exit();
?>