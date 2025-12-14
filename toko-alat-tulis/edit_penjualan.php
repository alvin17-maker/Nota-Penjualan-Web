<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM detail_penjualan WHERE id='$id'");
$row = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Penjualan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Edit Detail Penjualan</h2>
<form action="proses_penjualan.php?action=edit" method="post">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">

    <label>Kode</label>
    <input type="text" name="kode" value="<?= $row['kode'] ?>" required>

    <label>Nama Barang</label>
    <input type="text" name="nama_barang" value="<?= $row['nama_barang'] ?>" required>

    <label>Banyak</label>
    <input type="number" name="banyak" value="<?= $row['banyak'] ?>" required>

    <label>Harga</label>
    <input type="number" name="harga" value="<?= $row['harga'] ?>" required>

    <label>Total</label>
    <input type="number" name="total" value="<?= $row['total'] ?>" required>

    <button type="submit">Update</button>
</form>

<a href="penjualan.php">Kembali</a>

</body>
</html>