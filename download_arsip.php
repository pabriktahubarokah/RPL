<?php
include('../../config/koneksi.php');

$id_arsip = $_GET['id'];

$data = mysqli_query($conn, "
    SELECT 
        a.nama_dokumen,
        a.tanggal_arsip,
        b.nama_barang,
        s.kondisi_barang,
        s.keterangan,
        u.username
    FROM arsip_dokumen a
    JOIN survei_aset s ON a.id_survei = s.id_survei
    JOIN barang b ON s.id_barang = b.id_barang
    JOIN users u ON a.id_user = u.id_user
    WHERE a.id_arsip = '$id_arsip'
");

$row = mysqli_fetch_assoc($data);

header("Content-Type: application/pdf");
header("Content-Disposition: attachment; filename=arsip_survei_$id_arsip.pdf");

echo "
LAPORAN SURVEI ASET SEKOLAH

Nama Dokumen : {$row['nama_dokumen']}
Tanggal Arsip: {$row['tanggal_arsip']}
Petugas      : {$row['username']}

------------------------------------
Barang       : {$row['nama_barang']}
Kondisi      : {$row['kondisi_barang']}
Keterangan   : {$row['keterangan']}
------------------------------------

Dokumen ini dihasilkan otomatis oleh sistem inventaris.
";
