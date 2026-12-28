<?php
include 'config.php';
$paket = $conn->query("SELECT * FROM paket_wisata");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Desa Wisata Penglipuran</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Header -->
<div class="header">
    <h1>Selamat Datang di Desa Wisata Penglipuran</h1>
    <p>Bangli, Bali — Desa Adat Terbersih di Dunia</p>
</div>

<!-- Navbar -->
<div class="navbar">
    <a href="index.php">Beranda</a>
    <a href="index.php#paket">Daftar Paket Wisata</a>
    <a href="form_pesan.php">Pemesanan</a>
    <a href="daftar_pesanan.php">Modifikasi Pesanan</a>
</div>

<!-- Daftar Paket -->
<div class="container" id="paket">
    <h2 style="text-align:center;color:#2c3e50;margin-bottom:25px;">Paket Wisata Kami</h2>
    <div class="cards">
    <?php while($row = $paket->fetch_assoc()): ?>
        <div class="card">
            <img src="<?= $row['gambar'] ?>" alt="<?= $row['nama_paket'] ?>">
            <div class="card-body">
                <h3><?= $row['nama_paket'] ?></h3>
                <p><?= $row['deskripsi'] ?></p>
                <a href="form_pesan.php?paket=<?= $row['id'] ?>" class="btn">Daftar Paket</a>
                <br><br>
                <iframe width="100%" height="180"
                    src="<?= $row['youtube'] ?>" 
                    title="Video Promosi" frameborder="0"
                    allowfullscreen></iframe>
            </div>
        </div>
    <?php endwhile; ?>
    </div>
</div>

<!-- Footer -->
<div class="footer">
    <div>
        <h4>Tentang Kami</h4>
        <p>Desa Wisata Penglipuran adalah desa adat yang mempertahankan budaya Bali dan kelestarian alam.</p>
    </div>
    <div>
        <h4>Link Cepat</h4>
        <a href="index.php">Home</a>
        <a href="form_pesan.php">Pemesanan</a>
        <a href="daftar_pesanan.php">Daftar Pesanan</a>
    </div>
    <div>
        <h4>Kontak</h4>
        <p>Penglipuran, Bangli, Bali</p>
        <p>Telp: (0366) 123456</p>
    </div>
</div>

</body>
</html>
