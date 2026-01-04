<?php
include('../../config/koneksi.php');

$id_survei = $_POST['id_survei'];
$id_user   = $_SESSION['id_user']; // bendahara

// ambil data laporan
$q = mysqli_query($conn,"
    SELECT nama_file, path_file 
    FROM arsip_dokumen
    WHERE id_survei='$id_survei'
    AND asal_role='bendahara'
    LIMIT 1
");

$d = mysqli_fetch_assoc($q);

// INSERT BARU KHUSUS UNTUK KEPSEK
mysqli_query($conn,"
    INSERT INTO arsip_dokumen 
    (nama_file, path_file, jenis_dokumen, asal_role, status_kepsek, id_survei, id_user, tanggal_arsip)
    VALUES
    (
        '{$d['nama_file']}',
        '{$d['path_file']}',
        'Laporan Keuangan',
        'bendahara',
        'menunggu',
        '$id_survei',
        '$id_user',
        NOW()
    )
");

header("Location: laporan_keluar.php");
exit;
