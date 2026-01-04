<?php
include('../../config/koneksi.php');

if (!isset($_FILES['file_pdf'])) {
    die('File tidak ditemukan');
}

$file = $_FILES['file_pdf'];

/* validasi */
if ($file['error'] !== 0) {
    die('Upload gagal');
}

$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
if ($ext !== 'pdf') {
    die('File harus PDF');
}

/* folder upload */
$folder = '../../uploads/arsip_keuangan/';
if (!is_dir($folder)) {
    mkdir($folder, 0777, true);
}

/* nama file aman */
$nama_file = 'laporan_keuangan_' . date('Ymd_His') . '.pdf';
$path_file = 'uploads/arsip_keuangan/' . $nama_file;

/* simpan file */
move_uploaded_file($file['tmp_name'], '../../' . $path_file);

/* simpan ke database */
mysqli_query($conn, "
    INSERT INTO arsip_dokumen (
        nama_file,
        path_file,
        jenis_dokumen,
        asal_role,
        tanggal_arsip,
        status_kepsek,
        status_baca
    ) VALUES (
        '$nama_file',
        '$path_file',
        'Laporan Keuangan',
        'bendahara',
        NOW(),
        'menunggu',
        'belum'
    )
");

/* redirect */
header("Location: laporan_keuangan.php?upload=success");
exit;
