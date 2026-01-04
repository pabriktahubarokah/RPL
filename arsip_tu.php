<title>Arsip Dokumen</title><style>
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
    margin-bottom: 18px;
}

/* =====================
   PESAN
===================== */
p {
    max-width: 650px;
    margin: 0 auto 20px auto;
    padding: 12px 16px;
    border-radius: 8px;
    font-size: 14px;
    text-align: center;
    background: #e5e7eb;
}

/* =====================
   FORM CONTAINER
===================== */
form {
    background: #ffffff;
    max-width: 650px;
    margin: 0 auto;
    padding: 30px 35px;
    border-radius: 14px;
    box-shadow: 0 12px 25px rgba(0,0,0,0.08);
}

/* =====================
   INPUT & SELECT
===================== */
select,
input[type="number"],
input[type="file"] {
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
select:focus,
input:focus {
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37,99,235,0.2);
}

/* =====================
   BUTTON
===================== */
button {
    width: 100%;
    padding: 14px;
    background: #1e3a8a;
    color: white;
    border: none;
    border-radius: 10px;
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
    margin-top: 18px;
    color: #1e40af;
    font-weight: 500;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}
</style>
<?php
session_start();
include('../../config/koneksi.php');

$pesan = '';
$id_user = $_SESSION['id_user'] ?? 1; // sementara

if (isset($_POST['arsipkan'])) {

    $jenis = $_POST['jenis_dokumen'] ?? '';

    if ($jenis == '') {
        $pesan = "❌ Jenis dokumen wajib dipilih";
    } elseif (!isset($_FILES['file']) || $_FILES['file']['error'] != 0) {
        $pesan = "❌ File belum dipilih";
    } else {

        // =============================
        // FOLDER TU
        // =============================
        $folder = '../../uploads/arsip_tu/';
        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        // =============================
        // PROSES FILE
        // =============================
        $nama_asli = $_FILES['file']['name'];
        $tmp       = $_FILES['file']['tmp_name'];
        $ext       = pathinfo($nama_asli, PATHINFO_EXTENSION);

        $nama_file = 'arsip_tu_' . time() . '.' . $ext;
        $path_file = 'uploads/arsip_tu/' . $nama_file;

        if (move_uploaded_file($tmp, '../../' . $path_file)) {

            mysqli_query($conn, "
                INSERT INTO arsip_dokumen (
                    nama_file,
                    jenis_dokumen,
                    sumber,
                    asal_role,
                    id_user,
                    path_file,
                    tanggal_arsip
                ) VALUES (
                    '$nama_file',
                    '$jenis',
                    'upload',
                    'tu',
                    '$id_user',
                    '$path_file',
                    NOW()
                )
            ");

            $pesan = "✅ File berhasil diarsipkan oleh TU";
        } else {
            $pesan = "❌ Gagal menyimpan file";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Arsip Dokumen TU</title>
</head>
<body>

<h2>📂 Arsip Dokumen Tata Usaha</h2>

<?php if ($pesan): ?>
<p><?= $pesan ?></p>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">

    Jenis Dokumen:<br>
    <select name="jenis_dokumen" required>
        <option value="">-- Pilih --</option>
        <option value="Surat Pengantar">Surat Pengantar</option>
        <option value="Laporan Administrasi">Laporan Administrasi</option>
        <option value="Dokumen Pendukung">Dokumen Pendukung</option>
    </select><br><br>

    Upload File:<br>
    <input type="file" name="file" required><br><br>

    <button name="arsipkan">📁 Arsipkan</button>
</form>

<br>
<a href="daftar_arsip_tu.php">📑 Lihat Arsip TU</a><br>
<a href="index.php">⬅ Dashboard TU</a>

</body>
</html>

