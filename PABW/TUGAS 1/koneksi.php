<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'cirebon_city';

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die('<h2 style="color:red;font-family:sans-serif;padding:20px">Koneksi database gagal: ' . mysqli_connect_error() . '<br><br>Pastikan sudah buka <a href="install.php" style="color:#d4af37">install.php</a> dulu!</h2>');
}
mysqli_set_charset($conn, 'utf8mb4');

function rupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function durasi($menit) {
    return $menit . ' menit';
}

function getUlasan($conn, $tipe, $ref_id) {
    $tipe = mysqli_real_escape_string($conn, $tipe);
    $ref_id = (int)$ref_id;
    $q = mysqli_query($conn, "SELECT * FROM ulasan WHERE tipe = '$tipe' AND ref_id = $ref_id LIMIT 1");
    return mysqli_fetch_assoc($q);
}

function stars($rating) {
    $out = '';
    for ($i = 1; $i <= 5; $i++) {
        $out .= $i <= $rating ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>';
    }
    return $out;
}
?>