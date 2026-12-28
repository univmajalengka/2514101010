<?php
include 'config.php';
$data = $conn->query("SELECT * FROM pesanan ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar Pesanan</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
    <h1>Daftar Pesanan Paket Wisata</h1>
</div>

<div class="navbar">
    <a href="index.php">Beranda</a>
    <a href="index.php#paket">Daftar Paket Wisata</a>
    <a href="form_pesan.php">Pemesanan</a>
    <a href="daftar_pesanan.php">Modifikasi Pesanan</a>
</div>

<div class="container">
<?php if(isset($_GET['msg'])): ?>
    <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
<?php endif; ?>

<table>
    <tr>
        <th>Nama</th><th>Phone</th><th>Jumlah Peserta</th><th>Jumlah Hari</th>
        <th>Akomodasi</th><th>Transportasi</th><th>Service/Makanan</th>
        <th>Harga Paket</th><th>Total Tagihan</th><th>Aksi</th>
    </tr>
    <?php while($r = $data->fetch_assoc()): ?>
    <tr>
        <td><?= htmlspecialchars($r['nama']) ?></td>
        <td><?= htmlspecialchars($r['phone']) ?></td>
        <td><?= $r['jumlah_peserta'] ?></td>
        <td><?= $r['jumlah_hari'] ?></td>
        <td><?= $r['akomodasi'] ? 'Y' : 'N' ?></td>
        <td><?= $r['transportasi'] ? 'Y' : 'N' ?></td>
        <td><?= $r['servis'] ? 'Y' : 'N' ?></td>
        <td>Rp <?= number_format($r['harga_paket'],0,',','.') ?></td>
        <td>Rp <?= number_format($r['total_tagihan'],0,',','.') ?></td>
        <td>
            <a href="edit.php?id=<?= $r['id'] ?>" class="btn btn-warning">Edit</a>
            <a href="hapus.php?id=<?= $r['id'] ?>" class="btn btn-danger"
               onclick="return confirm('Anda yakin akan hapus?')">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
</div>

<div class="footer">
    <div><h4>About Us</h4><p>Desa Wisata Penglipuran — Bangli, Bali.</p></div>
    <div><h4>Links</h4><a href="index.php">Home</a><a href="form_pesan.php">Pemesanan</a></div>
    <div><h4>Contact Us</h4><p>Penglipuran, Bangli, Bali</p></div>
</div>

</body>
</html>
