<?php
include('../../config/koneksi.php');

$q = mysqli_query($conn, "
    SELECT 
        s.id_survei,
        b.nama_barang,
        s.kondisi_barang,
        s.tanggal_survei,
        s.status_laporan
    FROM survei_aset s
    JOIN barang b ON s.id_barang = b.id_barang
    WHERE s.status_laporan = 'dikirim'
    ORDER BY s.tanggal_survei DESC
");
?>

<h2>📥 Laporan Barang Masuk (Waka Sarpras)</h2>

<?php if (mysqli_num_rows($q) == 0): ?>
    <p>Tidak ada laporan masuk</p>
<?php else: ?>
<table border="1" cellpadding="8" width="100%">
<tr>
    <th>No</th>
    <th>Barang</th>
    <th>Kondisi</th>
    <th>Tanggal</th>
    <th>Aksi</th>
</tr>

<?php $no=1; while($d=mysqli_fetch_assoc($q)): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= htmlspecialchars($d['nama_barang']) ?></td>
    <td><?= htmlspecialchars($d['kondisi_barang']) ?></td>
    <td><?= $d['tanggal_survei'] ?></td>
    <td>
        <a href="verifikasi_waka.php?id=<?= $d['id_survei'] ?>">🔍 Verifikasi</a>
    </td>
</tr>
<?php endwhile; ?>
</table>
<?php endif; ?>

<a href="index.php">⬅ Kembali</a>
