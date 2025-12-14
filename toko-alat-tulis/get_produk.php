<?php
include 'koneksi.php';

// Fungsi untuk membersihkan input
function clean_input($koneksi, $data) {
    return mysqli_real_escape_string($koneksi, $data);
}

$kode = isset($_GET['kode']) ? clean_input($koneksi, $_GET['kode']) : '';

// Menggunakan kode_produk untuk pencarian
$result = mysqli_query($koneksi, "SELECT nama_produk, harga FROM produk WHERE kode_produk='$kode'"); 
$row = mysqli_fetch_assoc($result);

header('Content-Type: application/json'); // Penting untuk JSON

if ($row) {
    echo json_encode([
        "success" => true,
        "nama_produk" => $row['nama_produk'],
        "harga" => $row['harga']
    ]);
} else {
    echo json_encode(["success" => false]);
}
?>