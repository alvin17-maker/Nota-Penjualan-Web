<?php
include 'koneksi.php';
// Fungsi untuk membersihkan input
function clean_input($koneksi, $data) {
    return mysqli_real_escape_string($koneksi, $data);
}
$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($action == "tambah") {
    // Ambil dan bersihkan data
    $kode_produk = clean_input($koneksi, $_POST['kode_produk']);
    $nama_produk = clean_input($koneksi, $_POST['nama_produk']);
    $kategori    = clean_input($koneksi, $_POST['kategori']);
    $harga       = clean_input($koneksi, $_POST['harga']);
    $stok        = clean_input($koneksi, $_POST['stok']);
    
    // QUERY DIPERBAIKI: HILANGKAN 'id' DAN 'NULL' KARENA AUTO INCREMENT
    $query = "INSERT INTO produk (kode_produk, nama_produk, kategori, harga, stok) VALUES (
        '$kode_produk',
        '$nama_produk',
        '$kategori',
        '$harga',
        '$stok'
    )";

    if (mysqli_query($koneksi, $query)) {
        header("location:produk.php");
        exit();
    } else {
        die("Error saat tambah data: " . mysqli_error($koneksi));
    }
} elseif ($action == "edit") {
    // Ambil dan bersihkan data
    $id          = (int)$_POST['id'];
    // Jika kode produk diizinkan diubah, ambil juga:
    // $kode_produk = clean_input($koneksi, $_POST['kode_produk']);
    
    $nama_produk = clean_input($koneksi, $_POST['nama_produk']);
    $kategori    = clean_input($koneksi, $_POST['kategori']);
    $harga       = clean_input($koneksi, $_POST['harga']);
    $stok        = clean_input($koneksi, $_POST['stok']);
    
    // QUERY DIPERBAIKI: Jika kode_produk ikut diupdate
    $query = "UPDATE produk SET
        nama_produk='$nama_produk',
        kategori='$kategori',
        harga='$harga',
        stok='$stok'
        WHERE id='$id'
    ";
    
    if (mysqli_query($koneksi, $query)) {
        header("location:produk.php");
        exit();
    } else {
        die("Error saat edit data: " . mysqli_error($koneksi));
    }
} else {
    header("location:index.php");
    exit();
}
?>