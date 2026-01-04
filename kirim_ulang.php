<?php
include('../../config/koneksi.php');

$id         = $_POST['id'] ?? null;
$catatan_tu = $_POST['catatan_tu'] ?? '';

if (!$id) {
    die("ID tidak valid");
}

/* HANDLE FILE UPLOAD */
$file_name = null;

if (!empty($_FILES['file_revisi']['name'])) {
    $folder = '../../uploads/revisi/';
    $ext    = pathinfo($_FILES['file_revisi']['name'], PATHINFO_EXTENSION);

    $file_name = 'revisi_' . time() . '_' . rand(100,999) . '.' . $ext;
    move_uploaded_file($_FILES['file_revisi']['tmp_name'], $folder . $file_name);
}

/* UPDATE DATABASE */
$query = mysqli_query($conn, "
    UPDATE survei_aset
    SET
        status_laporan = 'dikirim',
        catatan_tu     = '$catatan_tu',
        file_revisi    = '$file_name'
    WHERE id_survei = '$id'
");

if (!$query) {
    die("Gagal kirim ulang: " . mysqli_error($conn));
}

header("Location: revisi_tu.php");
exit;
