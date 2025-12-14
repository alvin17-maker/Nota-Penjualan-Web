<?php
$nama   = $_POST['nama_pelanggan'] ?? '';
$tgl    = $_POST['tanggal'] ?? '';
$alamat = $_POST['alamat'] ?? '';

$kode   = $_POST['kode'] ?? [];
$nama_p = $_POST['nama_barang'] ?? [];
$qty    = $_POST['banyak'] ?? [];
$harga  = $_POST['harga'] ?? [];
$total  = $_POST['total'] ?? [];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Konfirmasi Nota Penjualan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Konfirmasi Nota Penjualan</h2>

<p><b>Nama Pelanggan:</b> <?= htmlspecialchars($nama) ?></p>
<p><b>Tanggal:</b> <?= htmlspecialchars($tgl) ?></p>
<p><b>Alamat:</b> <?= htmlspecialchars($alamat) ?></p>

<form action="simpan_penjualan.php" method="post">

<!-- data utama -->
<input type="hidden" name="nama_pelanggan" value="<?= htmlspecialchars($nama) ?>">
<input type="hidden" name="tanggal" value="<?= htmlspecialchars($tgl) ?>">
<input type="hidden" name="alamat" value="<?= htmlspecialchars($alamat) ?>">

<h3>Barang Dibeli</h3>

<table>
    <tr>
        <th>No</th>
        <th>Kode</th>
        <th>Nama Barang</th>
        <th>Banyak</th>
        <th>Harga</th>
    </tr>

<?php
$grandTotal = 0;

foreach ($kode as $i => $k):
    $subtotal = $total[$i];
    $grandTotal += $subtotal;
?>
<tr>
    <td><?= $i + 1 ?></td>
    <td><?= htmlspecialchars($k) ?></td>
    <td><?= htmlspecialchars($nama_p[$i]) ?></td>
    <td><?= (int)$qty[$i] ?></td>
    <td>Rp <?= number_format($harga[$i], 0, ',', '.') ?></td>
</tr>

<!-- hidden detail -->
<input type="hidden" name="kode[]" value="<?= htmlspecialchars($k) ?>">
<input type="hidden" name="nama_barang[]" value="<?= htmlspecialchars($nama_p[$i]) ?>">
<input type="hidden" name="banyak[]" value="<?= $qty[$i] ?>">
<input type="hidden" name="harga[]" value="<?= $harga[$i] ?>">
<input type="hidden" name="total[]" value="<?= $subtotal ?>">

<?php endforeach; ?>

<tr>
    <th colspan="4">Grand Total</th>
    <th>Rp <?= number_format($grandTotal, 0, ',', '.') ?></th>
</tr>

</table>

<div class="btn-group">
    <a href="index.php" class="btn">← Kembali</a>
    <button type="submit" class="btn">Simpan Transaksi</button>
    <button type="button" onclick="window.print()" class="btn">Cetak</button>
</div>

</form>

</body>
</html>
