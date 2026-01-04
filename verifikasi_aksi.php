<?php
include('../../config/koneksi.php');

if (!isset($_GET['id_survei'], $_GET['aksi'])) {
    die('Aksi tidak valid');
}

$id_survei = $_GET['id_survei'];
$aksi      = $_GET['aksi'];

if ($aksi == 'setujui') {
    $status = 'disetujui';
} elseif ($aksi == 'tolak') {
    $status = 'ditolak';
} else {
    die('Aksi tidak valid');
}

$query = mysqli_query($conn, "
    UPDATE survei_aset 
    
    SET status_validasi = '$status'
    WHERE id_survei = '$id_survei'
");

if (!$query) {
    die('Query gagal: ' . mysqli_error($conn));
}

header("Location: status_pengajuan.php");
exit;
