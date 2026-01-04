<?php
include('../../config/koneksi.php');

$query = mysqli_query($conn, "
    UPDATE survei_aset
    SET status_laporan = 'dikirim'
    WHERE status_validasi = 'disetujui'
      AND status_laporan = 'draft'
");

if ($query) {
    header("Location: laporan_admin.php?notif=terkirim");
} else {
    header("Location: laporan_admin.php?notif=gagal");
}
exit;
