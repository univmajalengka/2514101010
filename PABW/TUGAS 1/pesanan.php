<?php
require 'koneksi.php';
$pesanan = mysqli_fetch_all(mysqli_query($conn, "SELECT * FROM pesanan ORDER BY id DESC"), MYSQLI_ASSOC);
$total_pendapatan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total) AS total FROM pesanan WHERE status='pending'"))['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar Pesanan | Cirebon City</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Montserrat',sans-serif;background:#0a0a0a;color:#fff;line-height:1.6;padding:40px 20px}
.container{max-width:1100px;margin:0 auto}
.header{text-align:center;margin-bottom:40px}
.header h1{font-family:'Playfair Display',serif;font-size:44px;background:linear-gradient(135deg,#d4af37,#f5e6a3);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;margin-bottom:10px}
.header p{color:#aaa;font-size:16px}
.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:20px;margin-bottom:35px}
.stat{background:#1a1a1a;border:1px solid rgba(212,175,55,.2);border-radius:16px;padding:25px;text-align:center}
.stat .num{font-family:'Playfair Display',serif;font-size:32px;color:#d4af37;font-weight:900}
.stat .lbl{color:#888;font-size:13px;text-transform:uppercase;letter-spacing:1px;margin-top:5px}
table{width:100%;border-collapse:collapse;background:#1a1a1a;border-radius:16px;overflow:hidden;border:1px solid rgba(212,175,55,.15)}
thead{background:rgba(212,175,55,.1)}
th{padding:15px;text-align:left;color:#d4af37;font-size:12px;text-transform:uppercase;letter-spacing:1px;border-bottom:1px solid rgba(212,175,55,.2)}
td{padding:15px;border-bottom:1px solid rgba(255,255,255,.05);font-size:14px;color:#ccc}
tr:last-child td{border-bottom:none}
tr:hover td{background:rgba(212,175,55,.03)}
.badge{display:inline-block;padding:4px 12px;border-radius:20px;font-size:11px;text-transform:uppercase;letter-spacing:1px;font-weight:600}
.badge.produk{background:rgba(212,175,55,.15);color:#d4af37;border:1px solid rgba(212,175,55,.3)}
.badge.film{background:rgba(155,89,182,.15);color:#b07cd6;border:1px solid rgba(155,89,182,.3)}
.badge.pending{background:rgba(255,193,7,.15);color:#ffc107;border:1px solid rgba(255,193,7,.3)}
.badge.selesai{background:rgba(40,167,69,.15);color:#28a745;border:1px solid rgba(40,167,69,.3)}
.gold{color:#d4af37;font-weight:700}
.btn{display:inline-flex;align-items:center;gap:8px;padding:12px 24px;background:linear-gradient(135deg,#d4af37,#b8960f);color:#0a0a0a;font-weight:700;letter-spacing:1px;text-transform:uppercase;border-radius:50px;text-decoration:none;font-size:13px;transition:.3s;margin-top:20px}
.btn:hover{transform:scale(1.05);box-shadow:0 0 30px rgba(212,175,55,.6)}
.empty{text-align:center;padding:60px 20px;color:#888}
.empty i{font-size:60px;color:#333;margin-bottom:20px;display:block}
@media(max-width:768px){
table{font-size:12px}
th,td{padding:10px 8px}
.header h1{font-size:28px}
}
</style>
</head>
<body>
<div class="container">
<div class="header">
<h1>Daftar Pesanan</h1>
<p>Semua pesanan yang masuk dari klik tombol Beli di web</p>
</div>

<div class="stats">
<div class="stat"><div class="num"><?= count($pesanan) ?></div><div class="lbl">Total Pesanan</div></div>
<div class="stat"><div class="num"><?= rupiah($total_pendapatan) ?></div><div class="lbl">Total Pendapatan</div></div>
<div class="stat"><div class="num"><?= date('d M Y') ?></div><div class="lbl">Hari Ini</div></div>
</div>

<?php if (count($pesanan) > 0): ?>
<table>
<thead>
<tr>
<th>ID</th>
<th>Tipe</th>
<th>Item</th>
<th>Harga</th>
<th>Qty</th>
<th>Total</th>
<th>Status</th>
<th>Tanggal</th>
</tr>
</thead>
<tbody>
<?php foreach ($pesanan as $p): ?>
<tr>
<td>#<?= str_pad($p['id'], 5, '0', STR_PAD_LEFT) ?></td>
<td><span class="badge <?= $p['tipe'] ?>"><?= $p['tipe'] ?></span></td>
<td><?= htmlspecialchars($p['nama_item']) ?></td>
<td><?= rupiah($p['harga_satuan']) ?></td>
<td><?= $p['jumlah'] ?>x</td>
<td class="gold"><?= rupiah($p['total']) ?></td>
<td><span class="badge <?= $p['status'] ?>"><?= $p['status'] ?></span></td>
<td><?= date('d/m H:i', strtotime($p['tanggal'])) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php else: ?>
<div class="empty">
<i class="fas fa-inbox"></i>
<p style="font-size:18px;margin-bottom:10px">Belum ada pesanan</p>
<p>Klik tombol Beli di halaman CSB, Cipto, atau Transmart untuk mulai memesan</p>
</div>
<?php endif; ?>

<div style="text-align:center">
<a href="index.php" class="btn"><i class="fas fa-home"></i> Kembali ke Beranda</a>
</div>
</div>
</body>
</html>