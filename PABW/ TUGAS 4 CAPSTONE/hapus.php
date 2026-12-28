<?php
include 'config.php';
$id = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare("DELETE FROM pesanan WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: daftar_pesanan.php?msg=Data berhasil dihapus");
exit;
?>
