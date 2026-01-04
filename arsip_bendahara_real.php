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
</style><?php
session_start();
include('../../config/koneksi.php');

if ($_SESSION['role'] !== 'bendahara') {
    header("Location: ../../login.php");
    exit;
}

$pesan = '';

if (isset($_POST['upload'])) {

    if ($_FILES['file']['error'] != 0) {
        $pesan = "❌ File belum dipilih";
    } else {

        $folder = '../../uploads/arsip_bendahara/';
        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $nama_asli = $_FILES['file']['name'];
        $ext = pathinfo($nama_asli, PATHINFO_EXTENSION);
        $nama_file = time().'_'.$nama_asli;

        $path_db   = 'uploads/arsip_bendahara/'.$nama_file;
        $path_real = '../../'.$path_db;

        if (move_uploaded_file($_FILES['file']['tmp_name'], $path_real)) {

            mysqli_query($conn,"
                INSERT INTO arsip_dokumen
                (nama_file, jenis_dokumen, sumber, asal_role, path_file, tanggal_arsip)
                VALUES
                ('$nama_asli','Dokumen Bendahara','upload','bendahara','$path_db',NOW())
            ");

            $pesan = "✅ File berhasil diarsipkan";
        } else {
            $pesan = "❌ Gagal upload file";
        }
    }
}
?>

<h2>📂 Arsip Bendahara</h2>
<p><?= $pesan ?></p>

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="file" required><br><br>
    <button name="upload">📁 Upload Arsip</button>
</form>

<br>
<a href="daftar_arsip_bendahara.php">📑 Daftar Arsip</a><br>
<a href="index.php">⬅ Dashboard</a>
