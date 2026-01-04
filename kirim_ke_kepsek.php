<?php
include('../../config/koneksi.php');

if (!isset($_GET['id'])) {
    die('ID arsip tidak valid');
}

$id = (int) $_GET['id'];

/* pastikan arsip ada */
$cek = mysqli_query($conn, "
    SELECT id_arsip
    FROM arsip_dokumen
    WHERE id_arsip = $id
      AND asal_role = 'bendahara'
      AND jenis_dokumen = 'Laporan Keuangan'
");

if (mysqli_num_rows($cek) == 0) {
    die('Data arsip tidak ditemukan atau bukan milik bendahara');
}

/* kirim ke kepsek */
$update = mysqli_query($conn, "
    UPDATE arsip_dokumen
    SET 
        status_kepsek = 'menunggu'
    WHERE id_arsip = $id
");

if (!$update) {
    die('Gagal kirim ke kepsek: ' . mysqli_error($conn));
}

header("Location: laporan_keuangan.php");
exit;
