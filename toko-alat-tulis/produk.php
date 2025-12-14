<?php
include 'koneksi.php';
$query_produk = mysqli_query(
    $koneksi,
    "SELECT id, kode_produk, nama_produk, kategori, harga, stok 
    FROM produk 
    ORDER BY kategori ASC, nama_produk ASC"
);
if (!$query_produk) {
    die("Query Gagal: " . mysqli_error($koneksi));
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kelola Produk</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js"></script>
</head>
<body>
    <h1>Kelola Produk</h1>
    <div class="btn-group">
        <a href="tambah.php" class="btn">+ Tambah Produk</a>
        <a href="index.php" class="btn">← Kembali ke Nota</a> 
    </div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Produk</th> <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        
        <?php $no = 1; ?>
        <?php 
        while ($row = mysqli_fetch_assoc($query_produk)) { 
        ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $row['kode_produk'] ?></td> <td><?= $row['nama_produk'] ?></td>
                <td><?= $row['kategori'] ?></td>
                <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td> 
                <td><?= $row['stok'] ?></td>
                <td>
                    <a href="edit.php?id=<?= $row['id'] ?>" class="btn-kecil btn-edit">Edit</a>
                    <a href="hapus.php?id=<?= $row['id'] ?>" class="btn-kecil btn-hapus" onclick="return konfirmasi()" >Hapus</a>
                </td>
            </tr>
        <?php } ?>
        <?php if (mysqli_num_rows($query_produk) == 0) { ?>
            <tr>
                <td colspan="7">Tidak ada data produk yang tersedia.</td>
            </tr>-
        <?php } ?>
        </tbody>
    </table>
</body>
</html>