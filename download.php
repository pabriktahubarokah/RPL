<?php
// =============================
// DOWNLOAD FILE ARSIP (FINAL)
// =============================

// koneksi database (PATH FIX)
include 'config/koneksi.php';

// validasi id
if (!isset($_GET['id'])) {
    die('ID arsip tidak ditemukan');
}

$id = (int) $_GET['id'];

// ambil data arsip
$q = mysqli_query($conn, "
    SELECT nama_file, path_file
    FROM arsip_dokumen
    WHERE id_arsip = $id
");

if (mysqli_num_rows($q) == 0) {
    die('Data arsip tidak ditemukan');
}

$data = mysqli_fetch_assoc($q);

// path file fisik
$fullPath = __DIR__ . '/' . $data['path_file'];

if (!file_exists($fullPath)) {
    die('File tidak ditemukan di server');
}

// ambil info file
$filename = basename($fullPath);
$filesize = filesize($fullPath);

// =============================
// HEADER DOWNLOAD (UNIVERSAL)
// =============================
header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="'.$filename.'"');
header('Content-Length: ' . $filesize);
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Expires: 0');

// bersihkan buffer
ob_clean();
flush();

// kirim file
readfile($fullPath);
exit;
