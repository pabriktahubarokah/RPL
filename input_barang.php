<head>
    <title>Input Barang</title><style>
/* =====================
   GLOBAL
===================== */
body {
    font-family: Arial, Helvetica, sans-serif;
    background: #f1f5f9;
    margin: 0;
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
   NOTIFIKASI
===================== */
p {
    max-width: 700px;
    margin: 0 auto 15px auto;
    padding: 12px 16px;
    border-radius: 6px;
    font-size: 14px;
}

p[style*="red"] {
    background: #fee2e2;
    color: #991b1b;
}

p[style*="green"] {
    background: #dcfce7;
    color: #166534;
}

/* =====================
   FORM CONTAINER
===================== */
form {
    background: #ffffff;
    max-width: 700px;
    margin: 0 auto;
    padding: 30px 35px;
    border-radius: 12px;
    box-shadow: 0 12px 25px rgba(0,0,0,0.08);
}

/* =====================
   LABEL STYLE
===================== */
form br + input,
form br + select,
form br + textarea {
    margin-top: 6px;
}

/* =====================
   INPUT, SELECT, TEXTAREA
===================== */
input[type="text"],
input[type="number"],
select,
textarea {
    width: 100%;
    padding: 11px 12px;
    border-radius: 6px;
    border: 1px solid #cbd5e1;
    font-size: 14px;
    margin-bottom: 18px;
    transition: border 0.2s ease, box-shadow 0.2s ease;
}

textarea {
    resize: vertical;
    min-height: 90px;
}

input:focus,
select:focus,
textarea:focus {
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37,99,235,0.2);
}

input[readonly] {
    background: #f8fafc;
    color: #475569;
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
   LINK KEMBALI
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
</head>
<?php
include('../../config/koneksi.php');

$error = '';
$sukses = '';
$kode_barang = '';

if (isset($_POST['simpan'])) {

    $kategori = $_POST['kategori'] ?? '';

    if ($kategori == '') {
        $error = "❌ Kategori belum dipilih";
    } else {

        // generate kode barang unik
        $prefix = strtoupper(substr($kategori, 0, 3));
        $kode_barang = $prefix . '-' . time();

        // ambil data
        $nama_barang = $_POST['nama_barang'];
        $jumlah = $_POST['jumlah'];
        $kondisi = $_POST['kondisi'];
        $lokasi = $_POST['lokasi'];
        $tahun = $_POST['tahun_perolehan'];
        $sumber = $_POST['sumber_dana'];
        $ket = $_POST['keterangan'];

        // INSERT ke database
        $sql = "INSERT INTO barang (
            kode_barang, nama_barang, kategori, jumlah,
            kondisi, lokasi, tahun_perolehan,
            sumber_dana, keterangan, created_at
        ) VALUES (
            '$kode_barang','$nama_barang','$kategori','$jumlah',
            '$kondisi','$lokasi','$tahun','$sumber','$ket', NOW()
        )";

        if (mysqli_query($conn, $sql)) {
            $sukses = "✅ Barang berhasil diinput ke sistem inventaris";
            $kode_barang = '';
        } else {
            $error = "❌ Gagal menyimpan data: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Input Barang</title>
</head>
<body>

<h2>➕ Input Barang</h2>

<?php if ($error): ?>
    <p style="color:red; font-weight:bold;">
        <?= $error ?>
    </p>
<?php endif; ?>

<?php if ($sukses): ?>
    <p style="color:green; font-weight:bold;">
        <?= $sukses ?>
    </p>
<?php endif; ?>

<form method="POST">

    Kode Barang:<br>
    <input type="text" value="<?= $kode_barang ?>" readonly><br><br>

    Nama Barang:<br>
    <input type="text" name="nama_barang" required><br><br>

    Kategori:<br>
    <select name="kategori" required>
        <option value="">-- Pilih --</option>
        <option value="Perabot">Perabot</option>
        <option value="Elektronik">Elektronik</option>
        <option value="ATK">ATK</option>
        <option value="Laboratorium">Laboratorium</option>
        <option value="Olahraga">Olahraga</option>
        <option value="Kendaraan">Kendaraan</option>
        <option value="Bangunan">Bangunan</option>
    </select><br><br>

    Jumlah:<br>
    <input type="number" name="jumlah" required><br><br>

    Kondisi:<br>
    <select name="kondisi">
        <option value="Baik">Baik</option>
        <option value="Rusak Ringan">Rusak Ringan</option>
        <option value="Rusak Berat">Rusak Berat</option>
    </select><br><br>

    Lokasi:<br>
    <input type="text" name="lokasi"><br><br>

    Tahun Perolehan:<br>
    <input type="number"
           name="tahun_perolehan"
           min="1980"
           max="<?= date('Y') ?>"
           placeholder="Contoh: 2022"
           required><br><br>

    Sumber Dana:<br>
    <input type="text" name="sumber_dana"><br><br>

    Keterangan:<br>
    <textarea name="keterangan"></textarea><br><br>

    <button type="submit" name="simpan">💾 Simpan Barang</button>

</form>

<br>
<a href="index.php">⬅ Kembali</a>

</body>
</html>
