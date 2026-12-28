<?php
include 'config.php';
$error = isset($_GET['error']) ? $_GET['error'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Form Pemesanan Paket Wisata</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
    <h1>Form Pemesanan Paket Wisata</h1>
</div>

<div class="navbar">
    <a href="index.php">Beranda</a>
    <a href="index.php#paket">Daftar Paket Wisata</a>
    <a href="form_pesan.php">Pemesanan</a>
    <a href="daftar_pesanan.php">Modifikasi Pesanan</a>
</div>

<div class="container">
<?php if($error): ?>
    <div class="alert alert-error"><?= $error ?></div>
<?php endif; ?>

<div class="form-box">
    <h2>Form Pemesanan Paket Wisata</h2>
    <form method="POST" action="simpan.php" id="formPesan">
        <div class="form-group">
            <label>Nama Pemesan:</label>
            <input type="text" name="nama" id="nama">
        </div>
        <div class="form-group">
            <label>Nomor HP/Telp:</label>
            <input type="tel" name="phone" id="phone">
        </div>
        <div class="form-group">
            <label>Tanggal Pesan:</label>
            <input type="date" name="tanggal_pesan" id="tanggal_pesan">
        </div>
        <div class="form-group">
            <label>Waktu Pelaksanaan Perjalanan (Hari):</label>
            <input type="number" name="jumlah_hari" id="jumlah_hari" min="1" value="1">
        </div>
        <div class="form-group checkbox-group">
            <label>Pelayanan Paket Perjalanan:</label>
            <label><input type="checkbox" name="akomodasi" id="akomodasi" value="1" onchange="hitung()"> Penginapan (Rp 1.000.000)</label>
            <label><input type="checkbox" name="transportasi" id="transportasi" value="1" onchange="hitung()"> Transportasi (Rp 1.200.000)</label>
            <label><input type="checkbox" name="servis" id="servis" value="1" onchange="hitung()"> Servis/Makan (Rp 500.000)</label>
        </div>
        <div class="form-group">
            <label>Jumlah Peserta:</label>
            <input type="number" name="jumlah_peserta" id="jumlah_peserta" min="1" value="1" onchange="hitung()">
        </div>
        <div class="form-group">
            <label>Harga Paket Perjalanan:</label>
            <input type="number" name="harga_paket" id="harga_paket" readonly>
        </div>
        <div class="form-group">
            <label>Jumlah Tagihan:</label>
            <input type="number" name="total_tagihan" id="total_tagihan" readonly>
        </div>
        <div class="btn-group">
            <button type="button" class="btn btn-warning" onclick="hitung()">Hitung</button>
            <button type="submit" class="btn" onclick="return validasi()">Simpan</button>
            <button type="reset" class="btn btn-danger" onclick="resetForm()">Reset</button>
        </div>
    </form>
</div>
</div>

<script>
function hitung() {
    const hari = parseInt(document.getElementById('jumlah_hari').value) || 0;
    const peserta = parseInt(document.getElementById('jumlah_peserta').value) || 0;

    let hargaPaket = 0;
    if (document.getElementById('akomodasi').checked) hargaPaket += 1000000;
    if (document.getElementById('transportasi').checked) hargaPaket += 1200000;
    if (document.getElementById('servis').checked) hargaPaket += 500000;

    const total = hari * peserta * hargaPaket;

    document.getElementById('harga_paket').value = hargaPaket;
    document.getElementById('total_tagihan').value = total;
}

function validasi() {
    const nama = document.getElementById('nama').value.trim();
    const phone = document.getElementById('phone').value.trim();
    const tanggal = document.getElementById('tanggal_pesan').value;
    const peserta = document.getElementById('jumlah_peserta').value;

    if (!nama || !phone || !tanggal || !peserta) {
        alert('Data form pemesanan harus terisi!');
        return false;
    }
    return true;
}

function resetForm() {
    document.getElementById('harga_paket').value = '';
    document.getElementById('total_tagihan').value = '';
}
</script>

</body>
</html>
