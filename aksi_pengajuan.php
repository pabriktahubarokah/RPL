<?php
include('../../config/koneksi.php');

if(!isset($_GET['id'], $_GET['aksi'])) {
    die('Aksi tidak valid');
}

$id = $_GET['id'];
$aksi = $_GET['aksi'];

$status = ($aksi == 'setujui') 
    ? 'disetujui_waka' 
    : 'ditolak_waka';

mysqli_query($conn, "
    UPDATE survei_aset 
    SET status_validasi = '$status'
    WHERE id_survei = '$id'
");

header('Location: pengajuan_masuk.php');
exit;
