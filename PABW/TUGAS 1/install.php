<?php
$host = 'localhost';
$user = 'root';
$pass = '';

$conn = mysqli_connect($host, $user, $pass);
if (!$conn) {
    die('<h2 style="color:red;font-family:sans-serif;padding:20px">Koneksi MySQL gagal: ' . mysqli_connect_error() . '</h2>');
}

mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS cirebon_city CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
mysqli_select_db($conn, 'cirebon_city');
mysqli_set_charset($conn, 'utf8mb4');

echo '<div style="font-family:sans-serif;background:#0a0a0a;color:#fff;min-height:100vh;padding:30px">';
echo '<h1 style="color:#d4af37">🔧 Instalasi Cirebon City</h1>';

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS mall (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    tag VARCHAR(100) NOT NULL,
    deskripsi TEXT NOT NULL,
    gambar VARCHAR(500) NOT NULL,
    link VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB");
echo '<p style="color:#0f0">✅ Tabel mall</p>';

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    mall_id INT NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    nama VARCHAR(150) NOT NULL,
    deskripsi TEXT NOT NULL,
    harga INT NOT NULL,
    satuan VARCHAR(20) DEFAULT 'pcs',
    badge VARCHAR(50) DEFAULT NULL,
    gambar VARCHAR(500) NOT NULL,
    foto_ulasan VARCHAR(500) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (mall_id) REFERENCES mall(id) ON DELETE CASCADE
) ENGINE=InnoDB");
echo '<p style="color:#0f0">✅ Tabel produk</p>';

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS film (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    durasi INT NOT NULL,
    genre VARCHAR(100) NOT NULL,
    harga INT NOT NULL,
    rating DECIMAL(2,1) DEFAULT 0.0,
    video_url VARCHAR(500) NOT NULL,
    poster VARCHAR(500) NOT NULL,
    foto_ulasan VARCHAR(500) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB");
echo '<p style="color:#0f0">✅ Tabel film</p>';

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS ulasan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipe ENUM('produk','film') NOT NULL,
    ref_id INT NOT NULL,
    nama_user VARCHAR(100) NOT NULL DEFAULT 'M Sheva',
    rating INT NOT NULL DEFAULT 5,
    teks TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB");
echo '<p style="color:#0f0">✅ Tabel ulasan</p>';

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS kontak (
    id INT AUTO_INCREMENT PRIMARY KEY,
    label VARCHAR(50) NOT NULL,
    icon VARCHAR(50) NOT NULL,
    isi TEXT NOT NULL
) ENGINE=InnoDB");
echo '<p style="color:#0f0">✅ Tabel kontak</p>';

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipe ENUM('produk','film') NOT NULL,
    ref_id INT NOT NULL,
    nama_item VARCHAR(200) NOT NULL,
    harga_satuan INT NOT NULL,
    jumlah INT NOT NULL DEFAULT 1,
    total INT NOT NULL,
    status ENUM('pending','selesai','batal') DEFAULT 'pending',
    tanggal DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB");
echo '<p style="color:#0f0">✅ Tabel pesanan</p>';

$cek = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM mall"));
if ($cek['total'] == 0) {
    mysqli_query($conn, "INSERT INTO mall (nama, tag, deskripsi, gambar, link) VALUES
    ('CSB Mall', 'Fashion & Elektronik', 'Cirebon Super Block Mall — pusat fashion dan gadget terlengkap. Temukan brand internasional Uniqlo dan Apple MacBook Neo di sini.', 'https://images.unsplash.com/photo-1519567241046-7f570eee3ce6?q=80&w=2070&auto=format&fit=crop', 'csb.php'),
    ('Cipto', 'Kuliner Jepang', 'Cipto memiliki banyak sekali pilihan makanan seperti ayam dan kangkung, namun saya hanya mampir di toko sushi untuk menikmati sushi, karage, dan ramen.', 'https://images.unsplash.com/photo-1579584425555-c3ce17fd4351?q=80&w=2070&auto=format&fit=crop', 'cipto.php'),
    ('Transmart', 'Bioskop CGV', 'Transmart Cirebon dengan bioskop CGV. Tonton film terbaru dengan pengalaman menonton yang nyaman dan berkesan.', 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?q=80&w=2070&auto=format&fit=crop', 'transmart.php')");

    mysqli_query($conn, "INSERT INTO produk (mall_id, kategori, nama, deskripsi, harga, satuan, badge, gambar, foto_ulasan) VALUES
    (1, 'Uniqlo', 'Uniqlo x Yoasobi T-Shirt', 'Kaos edisi khusus kolaborasi Uniqlo dengan Yoasobi. Desain eksklusif dengan bahan katun premium yang nyaman dipakai.', 299000, 'pcs', 'Limited Edition', 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?q=80&w=800&auto=format&fit=crop', 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?q=80&w=800&auto=format&fit=crop'),
    (1, 'Uniqlo', 'Uniqlo x Les Misérables T-Shirt', 'Kaos eksklusif kolaborasi Uniqlo dengan Les Misérables. Desain artistik yang menggambarkan kisah klasik legendaris.', 349000, 'pcs', 'Limited Edition', 'https://images.unsplash.com/photo-1503341504253-dff4815485f1?q=80&w=800&auto=format&fit=crop', 'https://images.unsplash.com/photo-1503341504253-dff4815485f1?q=80&w=800&auto=format&fit=crop'),
    (1, 'Apple', 'MacBook Neo 256 GB', 'MacBook Neo varian 256 GB dengan chip generasi terbaru. Layar Retina Liquid XDR dan performa luar biasa untuk kebutuhan sehari-hari.', 24999000, 'unit', '256 GB', 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?q=80&w=800&auto=format&fit=crop', 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?q=80&w=800&auto=format&fit=crop'),
    (1, 'Apple', 'MacBook Neo 512 GB', 'MacBook Neo varian 512 GB dengan ruang penyimpanan lebih luas. Cocok untuk produktivitas tinggi dan penyimpanan file besar.', 29999000, 'unit', '512 GB', 'https://images.unsplash.com/photo-1541807084-5c52b6b3adef?q=80&w=800&auto=format&fit=crop', 'https://images.unsplash.com/photo-1541807084-5c52b6b3adef?q=80&w=800&auto=format&fit=crop'),
    (2, 'Menu', 'Sushi', 'Sushi premium dengan topping salmon segar, nasi pulen, dan wasabi pilihan. Disajikan dengan kecap asin khas Jepang.', 55000, 'porsi', 'Best Seller', 'https://images.unsplash.com/photo-1579584425555-c3ce17fd4351?q=80&w=800&auto=format&fit=crop', 'https://images.unsplash.com/photo-1579584425555-c3ce17fd4351?q=80&w=800&auto=format&fit=crop'),
    (2, 'Menu', 'Karage', 'Ayam goreng khas Jepang dengan balutan tepung renyah dan bumbu gurih. Disajikan dengan saus spesial.', 40000, 'porsi', 'Favorit', 'https://images.unsplash.com/photo-1562967914-608f82629710?q=80&w=800&auto=format&fit=crop', 'https://images.unsplash.com/photo-1562967914-608f82629710?q=80&w=800&auto=format&fit=crop'),
    (2, 'Menu', 'Ramen', 'Ramen dengan kuah kaldu kaya rasa, mie kenyal, telur setengah matang, dan topping chashu lembut.', 60000, 'porsi', 'Signature', 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?q=80&w=800&auto=format&fit=crop', 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?q=80&w=800&auto=format&fit=crop')");

    mysqli_query($conn, "INSERT INTO film (judul, durasi, genre, harga, rating, video_url, poster, foto_ulasan) VALUES
    ('Spider-Man: Brand New Day', 130, 'Action, Adventure, Superhero', 50000, 9.0, 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4', 'https://images.unsplash.com/photo-1635805737707-575885ab0820?q=80&w=400&auto=format&fit=crop', 'https://images.unsplash.com/photo-1635805737707-575885ab0820?q=80&w=800&auto=format&fit=crop'),
    ('Ghost in the Cell', 120, 'Sci-Fi, Thriller, Mystery', 50000, 8.5, 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ElephantsDream.mp4', 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?q=80&w=400&auto=format&fit=crop', 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?q=80&w=800&auto=format&fit=crop'),
    ('Kimetsu no Yaiba: Infinity Castle', 145, 'Anime, Action, Fantasy', 55000, 9.5, 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerBlazes.mp4', 'https://images.unsplash.com/photo-1578632767115-351597cf2477?q=80&w=400&auto=format&fit=crop', 'https://images.unsplash.com/photo-1578632767115-351597cf2477?q=80&w=800&auto=format&fit=crop')");

    mysqli_query($conn, "INSERT INTO ulasan (tipe, ref_id, rating, teks) VALUES
    ('produk', 1, 5, 'Bahannya adem, jahitan rapi. Desain Yoasobi-nya keren banget, cocok buat daily wear!'),
    ('produk', 2, 5, 'Desainnya artistik dan penuh makna. Kualitas bahan premium, nyaman dipakai. Puas!'),
    ('produk', 3, 5, 'Performa kencang, baterai awet. Untuk kerja sehari-hari varian 256 GB sudah sangat cukup.'),
    ('produk', 4, 5, 'Varian 512 GB cocok buat yang butuh penyimpanan besar. Layar jernih, desain tipis elegan.'),
    ('produk', 5, 5, 'Salmonnya segar banget, tekstur lembut dan lumer di mulut. Recommended!'),
    ('produk', 6, 5, 'Karage-nya crispy di luar, juicy di dalam. Bumbunya pas, enak banget!'),
    ('produk', 7, 5, 'Kuahnya gurih dan kaya rasa. Chashu-nya lembut, mie-nya kenyal. Mantap!'),
    ('film', 1, 5, 'Adegan action-nya spektakuler! Efek visual keren banget, wajib nonton di CGV!'),
    ('film', 2, 5, 'Ceritanya bikin tegang sepanjang film. Plot twist-nya nggak ketebak!'),
    ('film', 3, 5, 'Animasi dan pertarungannya luar biasa! Fans Demon Slayer wajib nonton!')");

    mysqli_query($conn, "INSERT INTO kontak (label, icon, isi) VALUES
    ('Alamat', 'fa-map-marker-alt', 'Jl. Siliwangi No. 100<br>Cirebon, Jawa Barat 45123'),
    ('Telepon', 'fa-phone-alt', '+62 231 234 567<br>+62 812 3456 7890'),
    ('Email', 'fa-envelope', 'info@cireboncity.id<br>cs@cireboncity.id'),
    ('Jam Operasional', 'fa-clock', 'Senin - Minggu<br>10.00 - 22.00 WIB')");

    echo '<p style="color:#0f0">✅ Data awal berhasil diisi</p>';
} else {
    echo '<p style="color:#ff0">⚠️ Data sudah ada, tidak diisi ulang</p>';
}

mysqli_close($conn);
echo '<hr style="border-color:#333;margin:30px 0">';
echo '<h1 style="color:#d4af37">🎉 Instalasi Selesai!</h1>';
echo '<p style="font-size:18px">Database <b>cirebon_city</b> sudah siap digunakan.</p>';
echo '<a href="index.php" style="display:inline-block;padding:14px 32px;background:linear-gradient(135deg,#d4af37,#b8960f);color:#0a0a0a;font-weight:700;text-decoration:none;border-radius:50px;letter-spacing:1px;margin-top:15px">🚀 Buka Website</a>';
echo '<p style="color:#888;margin-top:25px;font-size:13px">⚠️ Hapus file install.php setelah selesai.</p>';
echo '</div>';
?>