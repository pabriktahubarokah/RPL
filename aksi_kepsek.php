<?php
include('../../config/koneksi.php');

$id   = (int)$_GET['id'];
$aksi = $_GET['aksi'];

if ($aksi == 'setujui') {
    $status = 'disetujui_kepsek';
} elseif ($aksi == 'tolak') {
    $status = 'ditolak_kepsek';
} else {
    die('Aksi tidak valid');
}

$status = ($_GET['aksi'] == 'setujui') ? 'disetujui' : 'ditolak';

mysqli_query($conn,"
    UPDATE arsip_dokumen
    SET status_kepsek='$status'
    WHERE id_arsip='$id'
");


header("Location: laporan_masuk.php");
exit;
