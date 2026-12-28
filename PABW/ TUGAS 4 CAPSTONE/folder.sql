CREATE DATABASE db_penglipuran;
USE db_penglipuran;

CREATE TABLE paket_wisata (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_paket VARCHAR(100),
    deskripsi TEXT,
    gambar VARCHAR(255),
    youtube VARCHAR(255)
);

INSERT INTO paket_wisata (nama_paket, deskripsi, gambar, youtube) VALUES
('Paket 1 Hari - Jelajah Desa Adat', 'Menjelajahi Desa Adat Penglipuran, rumah tradisional Bali, dan Hutan Bambu.', 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=600', 'https://www.youtube.com/embed/1La4QzGeaaQ'),
('Paket 2 Hari - Budaya & Alam', 'Menginap di homestay warga, belajar membatik, dan trekking Hutan Bambu.', 'https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?w=600', 'https://www.youtube.com/embed/2b2gJu-g3qE'),
('Paket 3 Hari - Penglipuran Explorer', 'Paket lengkap: wisata budaya, kuliner Bali, dan air terjun Tukad Cepung.', 'https://images.unsplash.com/photo-1512100356356-de1b84283e18?w=600', 'https://www.youtube.com/embed/5qap5aO4i9A');

CREATE TABLE pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    phone VARCHAR(20),
    tanggal_pesan DATE,
    jumlah_hari INT,
    akomodasi TINYINT(1),
    transportasi TINYINT(1),
    servis TINYINT(1),
    jumlah_peserta INT,
    harga_paket BIGINT,
    total_tagihan BIGINT
);
