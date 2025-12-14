<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Tambah Produk</h2>
<form action="proses.php?action=tambah" method="post">
    <label>Kode Produk</label>
    <input type="text" name="kode_produk" required>
    
    <label>Nama Produk</label>
    <input type="text" name="nama_produk" required>
    
    <label>Kategori</label>
    <input type="text" name="kategori" required>
    
    <label>Harga</label>
    <input type="number" name="harga" required min="0" step="1000">
    
    <label>Stok</label>
    <input type="number" name="stok" required>
    
    <button type="submit">Simpan</button>
</form>
<a href="produk.php">Kembali</a> </body>
</html>