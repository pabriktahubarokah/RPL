<?php
include('../../config/koneksi.php');

// Validasi input
if (!isset($_POST['id'])) {
    die('Aksi tidak valid');
}

$id = mysqli_real_escape_string($conn, $_POST['id']);
$catatan = mysqli_real_escape_string($conn, $_POST['catatan'] ?? '');

// Update status laporan
$update = mysqli_query($conn, "
    UPDATE survei_aset
    SET 
        status_laporan = 'diajukan_ke_bendahara',
        catatan_waka = '$catatan'
    WHERE id_survei = '$id'
      AND status_laporan = 'disetujui_waka'
");

if ($update) {
    header("Location: verifikasi_waka.php?notif=terkirim_bendahara");
} else {
    header("Location: verifikasi_waka.php?notif=gagal");
}
exit;
