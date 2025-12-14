<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Nota Penjualan</title>
    <link rel="stylesheet" href="style.css">

<script>
// ambil data produk via AJAX
function cariProduk(input) {
    const kode = input.value;
    const row = input.closest('tr');

    if (kode.length > 0) {
        fetch(`get_produk.php?kode=${kode}`)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    row.querySelector('input[name="nama_barang[]"]').value = data.nama_produk;
                    row.querySelector('input[name="harga[]"]').value = data.harga;
                    hitung(row);
                } else {
                    row.querySelector('input[name="nama_barang[]"]').value = 'Produk tidak ditemukan';
                    row.querySelector('input[name="harga[]"]').value = 0;
                    hitung(row);
                }
            });
    }
}

// hitung jumlah (qty × harga)
function hitung(row) {
    const qty   = parseInt(row.querySelector('input[name="banyak[]"]').value) || 0;
    const harga = parseInt(row.querySelector('input[name="harga[]"]').value) || 0;
    row.querySelector('input[name="jumlah[]"]').value = qty * harga;
}

document.addEventListener('DOMContentLoaded', () => {
    const tabel = document.querySelector('table');

    tabel.addEventListener('input', (e) => {
        if (e.target.name === 'kode[]') {
            cariProduk(e.target);
        }
        if (e.target.name === 'banyak[]') {
            hitung(e.target.closest('tr'));
        }
    });
});
</script>
</head>

<body>

<h1>Nota Penjualan</h1>

<form action="konfirmasi.php" method="post">

<label>Nama Pelanggan</label>
<input type="text" name="nama_pelanggan" required>

<label>Tanggal</label>
<input type="date" name="tanggal" value="<?= date('Y-m-d') ?>" required>

<label>Alamat</label>
<input type="text" name="alamat" required>

<h2>Daftar Barang</h2>

<table>
<thead>
<tr>
    <th>Kode</th>
    <th>Nama Barang</th>
    <th>Banyak</th>
    <th>Harga Satuan</th>
    <th>Jumlah</th>
</tr>
</thead>

<tbody>
<tr>
    <td><input type="text" name="kode[]" required></td>
    <td><input type="text" name="nama_barang[]" readonly></td>
    <td><input type="number" name="banyak[]" min="1" value="1" required></td>
    <td><input type="number" name="harga[]" readonly></td>
    <td><input type="number" name="jumlah[]" readonly></td>
</tr>
</tbody>
</table>

<br>

<div class="btn-group">
    <button type="submit" class="btn">Konfirmasi</button>
    <a href="produk.php" class="btn">Kelola Produk</a>
    <a href="penjualan.php" class="btn" style="background:#007bff;">Riwayat Penjualan</a>
</div>

</form>

</body>
</html>
