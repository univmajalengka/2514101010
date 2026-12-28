<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $tanggal = $_POST['tanggal_pesan'] ?? '';
    $hari = (int)($_POST['jumlah_hari'] ?? 0);
    $akomodasi = isset($_POST['akomodasi']) ? 1 : 0;
    $transportasi = isset($_POST['transportasi']) ? 1 : 0;
    $servis = isset($_POST['servis']) ? 1 : 0;
    $peserta = (int)($_POST['jumlah_peserta'] ?? 0);

    // Validasi
    if ($nama === '' || $phone === '' || $tanggal === '' || $peserta <= 0) {
        header("Location: form_pesan.php?error=" . urlencode("Data form pemesanan harus terisi!"));
        exit;
    }

    // Hitung ulang di server agar aman
    $hargaPaket = 0;
    if ($akomodasi) $hargaPaket += 1000000;
    if ($transportasi) $hargaPaket += 1200000;
    if ($servis) $hargaPaket += 500000;

    $totalTagihan = $hari * $peserta * $hargaPaket;

    $stmt = $conn->prepare("INSERT INTO pesanan 
        (nama, phone, tanggal_pesan, jumlah_hari, akomodasi, transportasi, servis, jumlah_peserta, harga_paket, total_tagihan)
        VALUES (?,?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param("sssiiiiiis", $nama, $phone, $tanggal, $hari, $akomodasi, $transportasi, $servis, $peserta, $hargaPaket, $totalTagihan);
    $stmt->execute();

    header("Location: daftar_pesanan.php?msg=Data berhasil disimpan");
    exit;
}
?>
