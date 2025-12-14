<?php
include 'koneksi.php';
// Ambil semua data penjualan dan detailnya
// Menggunakan GROUP_CONCAT untuk menggabungkan detail barang per transaksi
$penjualan = mysqli_query($koneksi, "
    SELECT 
        p.id AS penjualan_id, 
        p.nama_pelanggan, 
        p.tanggal, 
        p.alamat,
        GROUP_CONCAT(CONCAT(d.nama_barang, ' (', d.banyak, 'x Rp.', d.harga, ')') SEPARATOR '<br>') AS detail_barang,
        SUM(d.total) AS grand_total
    FROM penjualan p
    JOIN detail_penjualan d ON p.id = d.penjualan_id
    GROUP BY p.id
    ORDER BY p.tanggal DESC, p.id DESC
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Penjualan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Riwayat Penjualan</h2>
<div class="btn-group">
    <a href="index.php" class="btn">← Kembali ke Nota</a>
</div>
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>ID Transaksi</th>
            <th>Nama Pelanggan</th>
            <th>Tanggal</th>
            <th>Alamat</th>
            <th>Detail Barang</th>
            <th>Grand Total</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php $no = 1; while ($row = mysqli_fetch_assoc($penjualan)) { ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $row['penjualan_id'] ?></td>
        <td><?= $row['nama_pelanggan'] ?></td>
        <td><?= $row['tanggal'] ?></td>
        <td><?= $row['alamat'] ?></td>
        <td style="text-align: left;"><?= $row['detail_barang'] ?></td>
        <td>Rp <?= number_format($row['grand_total'], 0, ',', '.') ?></td>
        <td>
             <a href="hapus_transaksi.php?id=<?= $row['penjualan_id'] ?>" 
               class="btn-kecil btn-hapus" 
               onclick="return confirm('Yakin ingin menghapus seluruh transaksi ini?')">Hapus</a>
        </td>
    </tr>
    <?php } ?>
    </tbody>
</table>

</div>
</body>
</html>