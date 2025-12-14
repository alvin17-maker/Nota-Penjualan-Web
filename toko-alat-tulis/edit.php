<?php
include 'koneksi.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$data = mysqli_query($koneksi, "SELECT * FROM produk WHERE id='$id'");
$row = mysqli_fetch_assoc($data);
if (!$row) { die("Produk tidak ditemukan."); }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Edit Produk</h2>
<form action="proses.php?action=edit" method="post">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">

    <label>Kode Produk</label>
    <input type="text" name="kode_produk" value="<?= $row['kode_produk'] ?>" required>
    
    <label>Nama Produk</label>
    <input type="text" name="nama_produk" value="<?= $row['nama_produk'] ?>" required>
    
    <label>Kategori</label>
    <input type="text" name="kategori" value="<?= $row['kategori'] ?>" required>
    
    <label>Harga</label>
    <input type="number" name="harga" value="<?= $row['harga'] ?>" required min="0" step="1000">
    
    <label>Stok</label>
    <input type="number" name="stok" value="<?= $row['stok'] ?>" required>
    
    <button type="submit">Update</button>
</form>
<a href="produk.php">Kembali</a> </body>
</html>