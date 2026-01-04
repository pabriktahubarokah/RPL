<?php
session_start();
include('../../config/koneksi.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'bendahara') {
    header("Location: ../../login.php");
    exit;
}

$id_pengajuan = (int)$_POST['id_pengajuan'];
$aksi         = $_POST['aksi'];
$nominal      = isset($_POST['nominal_dana']) ? (int)$_POST['nominal_dana'] : null;

if ($aksi === 'setujui') {

    mysqli_query($conn, "
        UPDATE pengajuan_uang
        SET 
            nominal_dana = $nominal,
            status_dana = 'disetujui',
            status_laporan = 'dicetak',
            tanggal_proses = NOW()
        WHERE id_pengajuan = $id_pengajuan
    ");

} elseif ($aksi === 'tolak') {

    mysqli_query($conn, "
        UPDATE pengajuan_uang
        SET 
            status_dana = 'ditolak',
            status_laporan = 'draft'
        WHERE id_pengajuan = $id_pengajuan
    ");
}

header("Location: pengajuan_masuk.php");
exit;
