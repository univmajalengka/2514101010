<?php
require 'koneksi.php';
$malls = mysqli_fetch_all(mysqli_query($conn, "SELECT * FROM mall ORDER BY id ASC"), MYSQLI_ASSOC);
$kontak = mysqli_fetch_all(mysqli_query($conn, "SELECT * FROM kontak ORDER BY id ASC"), MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cirebon City | Destinasi Belanja & Hiburan</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth;scroll-padding-top:90px}
body{font-family:'Montserrat',sans-serif;background:#0a0a0a;color:#fff;line-height:1.6;overflow-x:hidden}
a{color:inherit;text-decoration:none}
header{position:fixed;top:0;left:0;width:100%;z-index:1000;padding:18px 50px;display:flex;justify-content:space-between;align-items:center;background:rgba(0,0,0,.85);backdrop-filter:blur(15px);border-bottom:1px solid rgba(212,175,55,.25)}
.logo{font-family:'Playfair Display',serif;font-size:24px;font-weight:900;background:linear-gradient(135deg,#d4af37,#f9e076,#d4af37);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;display:flex;align-items:center;gap:10px}
.logo i{color:#d4af37;-webkit-text-fill-color:#d4af37}
nav{display:flex;gap:30px}
nav a{font-size:14px;font-weight:500;letter-spacing:1px;text-transform:uppercase;transition:.3s}
nav a:hover{color:#d4af37}
.hero{position:relative;height:100vh;display:flex;align-items:center;justify-content:center;text-align:center;background:linear-gradient(135deg,rgba(0,0,0,.85),rgba(0,0,0,.55)),url('https://images.unsplash.com/photo-1555992336-fb0d29498b13?q=80&w=2070&auto=format&fit=crop') center/cover;padding:0 25px}
.hero h1{font-family:'Playfair Display',serif;font-size:90px;font-weight:900;background:linear-gradient(135deg,#fff,#d4af37,#fff);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;margin-bottom:20px}
.hero p{font-size:22px;color:#ddd;margin-bottom:40px;letter-spacing:3px;font-weight:300}
.btn-gold{display:inline-flex;align-items:center;gap:10px;padding:16px 48px;background:linear-gradient(135deg,#d4af37,#b8960f);color:#0a0a0a;font-weight:700;letter-spacing:2px;text-transform:uppercase;border-radius:50px;transition:.4s;box-shadow:0 0 30px rgba(212,175,55,.5);border:none;cursor:pointer;font-family:'Montserrat',sans-serif}
.btn-gold:hover{transform:scale(1.05);box-shadow:0 0 50px rgba(212,175,55,.8)}
section{padding:100px 60px}
.section-title{font-family:'Playfair Display',serif;font-size:48px;text-align:center;margin-bottom:20px;background:linear-gradient(135deg,#d4af37,#f5e6a3,#d4af37);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
.section-sub{text-align:center;color:#aaa;font-size:18px;margin-bottom:60px;letter-spacing:2px;font-weight:300}
.mall-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:35px;max-width:1300px;margin:0 auto}
.mall-card{background:#1a1a1a;border-radius:20px;overflow:hidden;transition:.5s;border:1px solid rgba(212,175,55,.2);display:block}
.mall-card:hover{transform:translateY(-15px);border-color:#d4af37;box-shadow:0 25px 60px rgba(212,175,55,.3)}
.mall-img{height:280px;background-size:cover;background-position:center;position:relative;transition:.6s}
.mall-card:hover .mall-img{transform:scale(1.05)}
.mall-img::after{content:'';position:absolute;bottom:0;left:0;width:100%;height:60%;background:linear-gradient(to top,#1a1a1a,transparent)}
.mall-body{padding:30px}
.mall-body .tag{display:inline-block;color:#d4af37;font-size:12px;letter-spacing:2px;text-transform:uppercase;background:rgba(212,175,55,.1);padding:5px 14px;border-radius:20px;border:1px solid rgba(212,175,55,.3);margin-bottom:15px}
.mall-body h3{font-family:'Playfair Display',serif;font-size:28px;margin-bottom:12px}
.mall-body p{color:#aaa;font-size:15px;line-height:1.7;margin-bottom:20px}
.mall-link{color:#d4af37;font-weight:600;font-size:14px;letter-spacing:1px;display:inline-flex;align-items:center;gap:8px}
.contact-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:30px;max-width:1100px;margin:50px auto 0}
.contact-box{background:rgba(255,255,255,.03);border:1px solid rgba(212,175,55,.2);border-radius:20px;padding:35px 25px;transition:.4s;text-align:center}
.contact-box:hover{border-color:#d4af37;transform:translateY(-8px)}
.contact-box i{font-size:36px;color:#d4af37;margin-bottom:15px}
.contact-box h4{font-family:'Playfair Display',serif;font-size:20px;margin-bottom:10px}
.contact-box p{color:#aaa;font-size:14px;line-height:1.7}
footer{background:#050505;border-top:1px solid rgba(212,175,55,.2);text-align:center;padding:40px 20px;color:#666;font-size:14px}
footer i{color:#d4af37;margin:0 5px}
@media(max-width:768px){
header{padding:15px 20px}
nav{display:none}
.hero h1{font-size:44px}
.hero p{font-size:15px;letter-spacing:1px}
section{padding:70px 20px}
.section-title{font-size:32px}
}
</style>
</head>
<body>

<header>
<div class="logo"><i class="fas fa-crown"></i> CIREBON CITY</div>
<nav>
<a href="#mall">Mall</a>
<a href="pesanan.php" style="color:#d4af37">Pesanan</a>
<a href="#kontak">Kontak</a>
</nav>
</header>

<div class="hero">
<div>
<h1>CIREBON CITY</h1>
<p>PUSAT BELANJA, KULINER & HIBURAN TERLENGKAP</p>
<a href="#mall" class="btn-gold"><i class="fas fa-shopping-bag"></i> Jelajahi Mall</a>
</div>
</div>

<section id="mall">
<h2 class="section-title">Pilih Destinasi Anda</h2>
<p class="section-sub">Tiga mall terbaik di jantung kota Cirebon</p>
<div class="mall-grid">
<?php foreach ($malls as $m): ?>
<a href="<?= htmlspecialchars($m['link']) ?>" class="mall-card">
<div class="mall-img" style="background-image:url('<?= htmlspecialchars($m['gambar']) ?>');"></div>
<div class="mall-body">
<span class="tag"><?= htmlspecialchars($m['tag']) ?></span>
<h3><?= htmlspecialchars($m['nama']) ?></h3>
<p><?= htmlspecialchars($m['deskripsi']) ?></p>
<span class="mall-link">Masuk <i class="fas fa-arrow-right"></i></span>
</div>
</a>
<?php endforeach; ?>
</div>
</section>

<section id="kontak" style="background:linear-gradient(180deg,#0f0f0f,#0a0a0a)">
<h2 class="section-title">Hubungi Kami</h2>
<p class="section-sub">Kami siap membantu Anda</p>
<div class="contact-grid">
<?php foreach ($kontak as $k): ?>
<div class="contact-box">
<i class="fas <?= htmlspecialchars($k['icon']) ?>"></i>
<h4><?= htmlspecialchars($k['label']) ?></h4>
<p><?= $k['isi'] ?></p>
</div>
<?php endforeach; ?>
</div>
</section>

<footer>
<p>&copy; 2025 Cirebon City. Semua hak cipta dilindungi. <i class="fas fa-crown"></i> Dibuat dengan kemewahan.</p>
</footer>

</body>
</html>