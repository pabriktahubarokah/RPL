<head><title>Halaman Arsip Dokumen</title></head><style>
/* =====================
   GLOBAL
===================== */
body {
    font-family: Arial, Helvetica, sans-serif;
    background: #f1f5f9;
    padding: 40px 20px;
    color: #0f172a;
}

/* =====================
   JUDUL
===================== */
h2 {
    text-align: center;
    color: #1e3a8a;
    margin-bottom: 25px;
}

/* =====================
   PESAN
===================== */
p {
    max-width: 650px;
    margin: 0 auto 18px auto;
    padding: 12px 16px;
    border-radius: 6px;
    font-size: 14px;
    background: #e5e7eb;
}

p:has(❌),
p:has(❗) {
    background: #fee2e2;
    color: #991b1b;
}

p:has(✅) {
    background: #dcfce7;
    color: #166534;
}

/* =====================
   FORM CONTAINER
===================== */
form {
    background: #ffffff;
    max-width: 650px;
    margin: 0 auto;
    padding: 30px 35px;
    border-radius: 12px;
    box-shadow: 0 12px 25px rgba(0,0,0,0.08);
}

/* =====================
   INPUT & SELECT
===================== */
input[type="number"],
input[type="file"],
select {
    width: 100%;
    padding: 11px 12px;
    border-radius: 6px;
    border: 1px solid #cbd5e1;
    font-size: 14px;
    margin-top: 6px;
    margin-bottom: 18px;
    transition: border 0.2s ease, box-shadow 0.2s ease;
}

input[type="file"] {
    background: #f8fafc;
}

/* Focus effect */
input:focus,
select:focus {
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37,99,235,0.2);
}

/* =====================
   BUTTON
===================== */
button {
    width: 100%;
    padding: 13px;
    background: #1e3a8a;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
    transition: background 0.25s ease, transform 0.2s ease;
}

button:hover {
    background: #2563eb;
    transform: translateY(-2px);
}

/* =====================
   LINK
===================== */
a {
    display: inline-block;
    margin-top: 16px;
    color: #1e40af;
    font-weight: 500;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}

/* =====================
   LINK GROUP
===================== */
a + br + a {
    margin-top: 10px;
}
/* =====================
   BUTTON LINK BAWAH
===================== */
a[href*="daftar_arsip.php"],
a[href*="index.php"] {
    display: inline-block;
    padding: 12px 22px;
    margin: 10px 8px 0 0;
    border-radius: 10px;
    font-size: 14px;
    font-weight: bold;
    text-decoration: none;
    color: #ffffff !important;
    background: #2563eb;
    box-shadow: 0 8px 18px rgba(37,99,235,0.35);
    transition: background 0.25s ease, transform 0.2s ease;
}

/* Hover efek */
a[href*="daftar_arsip.php"]:hover,
a[href*="index.php"]:hover {
    background: #1e3a8a;
    transform: translateY(-2px);
}

/* Warna khusus tombol Kembali */
a[href*="index.php"] {
    background: #475569; /* abu formal */
}

a[href*="index.php"]:hover {
    background: #334155;
}

</style>
<?php
session_start();
include('../../config/koneksi.php');

$pesan = '';

if (isset($_POST['upload'])) {

    $jenis = $_POST['jenis_dokumen'];
    $role  = $_SESSION['role'] ?? 'unknown';

    if ($_FILES['file']['error'] != 0) {
        $pesan = "❌ File belum dipilih";
    } else {

        $folder = '../../uploads/arsip/';
        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $nama_asli = $_FILES['file']['name'];
        $ext = pathinfo($nama_asli, PATHINFO_EXTENSION);
        $nama_file = time().'_'.$nama_asli;

        $path_fisik = $folder.$nama_file;
        $path_db = 'uploads/arsip/'.$nama_file;

        move_uploaded_file($_FILES['file']['tmp_name'], $path_fisik);

        mysqli_query($conn,"
            INSERT INTO arsip_dokumen
            (nama_file, path_file, jenis_dokumen, asal_role, tanggal_arsip)
            VALUES
            ('$nama_asli','$path_db','$jenis','$role',NOW())
        ");

        $pesan = "✅ Dokumen berhasil diupload";
    }
}
?>

<h2>📤 Upload Dokumen</h2>

<?php if ($pesan): ?>
<p><?= $pesan ?></p>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
    Jenis Dokumen:<br>
    <select name="jenis_dokumen" required>
        <option value="">-- Pilih --</option>
        <option value="Laporan Keuangan">Laporan Keuangan</option>
        <option value="Surat Pengantar">Surat Pengantar</option>
        <option value="Dokumen Pendukung">Dokumen Pendukung</option>
    </select><br><br>

    File (PDF / DOCX):<br>
    <input type="file" name="file" required><br><br>

    <button name="upload">📎 Upload</button>
</form>

<br>
<a href="daftar_arsip.php">📂 Daftar Arsip Dokumen</a>

<a href="index.php">⬅ Kembali</a>

