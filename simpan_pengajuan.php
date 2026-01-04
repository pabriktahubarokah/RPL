<?php
session_start();
include('../../config/koneksi.php');

if (!isset($_POST['id_survei'])) {
    die('Data tidak lengkap');
}

$id_survei = (int)$_POST['id_survei'];
$nominal   = (int)$_POST['nominal_dana'];

mysqli_query($conn, "
    INSERT INTO pengajuan_uang
    (id_survei, nominal_dana, status_laporan)
    VALUES
    ($id_survei, $nominal, 'draft')
");

header("Location: index.php");
exit;
