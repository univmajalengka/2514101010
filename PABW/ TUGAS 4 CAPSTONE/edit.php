<?php
include 'config.php';

$id = (int)($_POST['id'] ?? 0);
$nama = trim($_POST['nama'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$tanggal = $_POST['tanggal_pesan'] ?? '';
$hari = (int)($_POST['jumlah_hari'] ?? 0);
$akomodasi = isset($_POST['akomodasi']) ? 1 : 0;
$transportasi = isset($_POST['transportasi']) ? 1 : 0;
$servis = isset($_POST['servis']) ? 1 : 0;
$peserta = (int)($_POST['jumlah_peserta'] ?? 0);

$hargaPaket = 0;
if ($akomodasi) $hargaPaket += 1000000;
if ($transportasi) $hargaPaket += 1200000;
if ($servis) $hargaPaket += 500000;
$total = $hari * $peserta * $hargaPaket;

$stmt = $conn->prepare("UPDATE pesanan SET 
    nama=?, phone=?, tanggal_pesan=?, jumlah_hari=?,
    akomodasi=?, transportasi=?, servis=?, jumlah_peserta=?,
    harga_paket=?, total_tagihan=? WHERE id=?");
$stmt->bind_param("sssiiiiiisi", $nama, $phone, $tanggal, $hari,
    $akomodasi, $transportasi, $servis, $peserta, $hargaPaket, $total, $id);
$stmt->execute();

header("Location: daftar_pesanan.php?msg=Data berhasil diupdate");
exit;
?>
