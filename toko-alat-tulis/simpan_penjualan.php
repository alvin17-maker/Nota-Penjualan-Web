<?php
include 'koneksi.php';

$nama   = $_POST['nama_pelanggan'];
$tgl    = $_POST['tanggal'];
$alamat = $_POST['alamat'];

$kode   = $_POST['kode'];
$nama_p = $_POST['nama_barang'];
$qty    = $_POST['banyak'];
$harga  = $_POST['harga'];
$total  = $_POST['total'];

/* 1️⃣ SIMPAN KE TABEL PENJUALAN */
mysqli_query($koneksi, "
    INSERT INTO penjualan (nama_pelanggan, tanggal, alamat)
    VALUES ('$nama', '$tgl', '$alamat')
");

/* ambil ID transaksi */
$penjualan_id = mysqli_insert_id($koneksi);

/* 2️⃣ SIMPAN DETAIL BARANG */
foreach ($kode as $i => $k) {
    mysqli_query($koneksi, "
        INSERT INTO detail_penjualan 
        (penjualan_id, kode, nama_barang, banyak, harga, total)
        VALUES (
            '$penjualan_id',
            '$k',
            '{$nama_p[$i]}',
            '{$qty[$i]}',
            '{$harga[$i]}',
            '{$total[$i]}'
        )
    ");
}

/* 3️⃣ REDIRECT KE RIWAYAT */
header("Location: penjualan.php");
exit;
