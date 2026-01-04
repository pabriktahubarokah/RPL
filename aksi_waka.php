<?php
include('../../config/koneksi.php');

if (!isset($_GET['id'], $_GET['aksi'])) {
    die('Aksi tidak valid');
}

$id   = (int) $_GET['id'];
$aksi = $_GET['aksi'];

if ($aksi === 'setujui') {

    // 1. Update status laporan survei
    mysqli_query($conn, "
        UPDATE survei_aset 
        SET status_laporan = 'disetujui_waka'
        WHERE id_survei = $id
    ");

    // 2. Buat pengajuan uang ke bendahara (BELUM DIPROSES)
    mysqli_query($conn, "
        INSERT INTO pengajuan_uang (
            id_survei,
            status_dana,
            status_laporan
        ) VALUES (
            $id,
            'menunggu',
            'draft'
        )
    ");

} elseif ($aksi === 'tolak') {

    mysqli_query($conn, "
        UPDATE survei_aset 
        SET status_laporan = 'ditolak_waka'
        WHERE id_survei = $id
    ");

} else {
    die('Aksi tidak valid');
}

header("Location: verifikasi_waka.php");
exit;
