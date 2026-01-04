<head><title>Halmaan Survei</title></head><style>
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
   FORM CONTAINER
===================== */
form {
    background: #ffffff;
    max-width: 600px;
    margin: 0 auto;
    padding: 30px 35px;
    border-radius: 12px;
    box-shadow: 0 12px 25px rgba(0,0,0,0.08);
}

/* =====================
   SELECT & TEXTAREA
===================== */
select,
textarea {
    width: 100%;
    padding: 11px 12px;
    border-radius: 6px;
    border: 1px solid #cbd5e1;
    font-size: 14px;
    margin-top: 6px;
    margin-bottom: 18px;
    transition: border 0.2s ease, box-shadow 0.2s ease;
}

textarea {
    min-height: 90px;
    resize: vertical;
}

/* Focus effect */
select:focus,
textarea:focus {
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
<?php
session_start();
include('../../config/koneksi.php');

$_SESSION['id_user'] = 1;
$_SESSION['role'] = 'operator';

$id_user = $_SESSION['id_user'];

if (isset($_POST['simpan'])) {

    $id_barang = $_POST['id_barang'];
    $kondisi   = $_POST['kondisi_barang'];
    $ket       = $_POST['keterangan'];

    mysqli_query($conn, "
        INSERT INTO survei_aset (
            id_barang,
            id_user,
            tanggal_survei,
            kondisi_barang,
            keterangan
        ) VALUES (
            '$id_barang',
            '$id_user',
            CURDATE(),
            '$kondisi',
            '$ket'
        )
    ");

    header("Location: hasil_survei.php");
    exit;
}
?>

<h2>📝 Survei Aset Baru</h2>

<form method="POST">
    Barang:<br>
    <select name="id_barang" required>
        <option value="">-- Pilih Barang --</option>
        <?php
        $barang = mysqli_query($conn, "SELECT id_barang, nama_barang FROM barang");
        while ($b = mysqli_fetch_assoc($barang)):
        ?>
        <option value="<?= $b['id_barang'] ?>">
            <?= $b['nama_barang'] ?>
        </option>
        <?php endwhile; ?>
    </select>
    <br><br>

    Kondisi Barang:<br>
    <select name="kondisi_barang" required>
        <option value="">-- Pilih Kondisi --</option>
        <option value="Baik">Baik</option>
        <option value="Rusak Ringan">Rusak Ringan</option>
        <option value="Rusak Berat">Rusak Berat</option>
    </select>
    <br><br>

    Keterangan:<br>
    <textarea name="keterangan" required></textarea>
    <br><br>

    <button type="submit" name="simpan">💾 Simpan Survei</button>
</form>

<br>
<a href="hasil_survei.php">⬅ Kembali</a>
