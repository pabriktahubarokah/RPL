<?php
include('../../config/koneksi.php');
require_once '../../dompdf/autoload.inc.php';

use Dompdf\Dompdf;

/* ===============================
   VALIDASI ID
================================ */
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('ID survei tidak valid');
}

$id_survei = (int) $_GET['id'];
$id_user = 1; // sementara (tanpa auth)

/* ===============================
   AMBIL DATA SURVEI
================================ */
$q = mysqli_query($conn, "
    SELECT s.*, b.nama_barang
    FROM survei_aset s
    JOIN barang b ON s.id_barang = b.id_barang
    WHERE s.id_survei = $id_survei
");

if (mysqli_num_rows($q) === 0) {
    die('Data survei tidak ditemukan');
}

$d = mysqli_fetch_assoc($q);

/* ===============================
   TEMPLATE SURAT
================================ */
$html = '
<style>
    body { font-family: "Times New Roman", serif; font-size: 12pt; }
    h3 { text-align: center; margin-bottom: 5px; }
    hr { margin-bottom: 20px; }
    table { width: 100%; }
    td { padding: 4px 0; vertical-align: top; }
</style>

<h3>SURAT PENGANTAR</h3>
<hr>

<p>Dengan hormat,</p>

<p>
Sehubungan dengan kegiatan inventarisasi barang yang telah dilaksanakan,
bersama ini kami sampaikan laporan hasil inventarisasi sebagai bahan
pertimbangan dan tindak lanjut.
</p>

<table>
    <tr>
        <td width="30%">Nama Barang</td>
        <td width="5%">:</td>
        <td width="65%"><b>'.$d['nama_barang'].'</b></td>
    </tr>
    <tr>
        <td>Kondisi Barang</td>
        <td>:</td>
        <td>'.$d['kondisi_barang'].'</td>
    </tr>
    <tr>
        <td>Tanggal Survei</td>
        <td>:</td>
        <td>'.$d['tanggal_survei'].'</td>
    </tr>
    <tr>
        <td>Status Pengajuan</td>
        <td>:</td>
        <td>'.$d['status_validasi'].'</td>
    </tr>
    <tr>
        <td>Keterangan</td>
        <td>:</td>
        <td>'.$d['keterangan'].'</td>
    </tr>
</table>

<br>

<p>
Demikian surat pengantar ini kami sampaikan.
Atas perhatian Bapak/Ibu, kami ucapkan terima kasih.
</p>

<br><br>

<div style="text-align:right">
    Tata Usaha<br><br><br>
    ______________________
</div>
';

/* ===============================
   GENERATE PDF
================================ */
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

/* ===============================
   SIMPAN KE ARSIP TU
================================ */
if (!is_dir('../../uploads/arsip_tu')) {
    mkdir('../../uploads/arsip_tu', 0777, true);
}

$nama_file = 'surat_pengantar_'.$id_survei.'_'.time().'.pdf';
$path = '../../uploads/arsip_tu/'.$nama_file;

file_put_contents($path, $dompdf->output());

mysqli_query($conn, "
    INSERT INTO arsip_dokumen
    (nama_file, jenis_dokumen, sumber, asal_role, id_survei, id_user, path_file, tanggal_arsip)
    VALUES
    ('$nama_file', 'Surat Pengantar', 'system', 'tu', '$id_survei', '$id_user', '$path', NOW())
");

/* ===============================
   TAMPILKAN PDF
================================ */
$dompdf->stream($nama_file, ["Attachment" => false]);
exit;
