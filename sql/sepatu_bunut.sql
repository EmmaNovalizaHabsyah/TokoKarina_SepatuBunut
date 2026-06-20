CREATE DATABASE IF NOT EXISTS sepatu_bunut CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sepatu_bunut;

DROP TABLE IF EXISTS ulasan;
DROP TABLE IF EXISTS pembayaran;
DROP TABLE IF EXISTS detail_pesanan;
DROP TABLE IF EXISTS pesanan;
DROP TABLE IF EXISTS keranjang;
DROP TABLE IF EXISTS produk;
DROP TABLE IF EXISTS kategori;
DROP TABLE IF EXISTS pelanggan;
DROP TABLE IF EXISTS admin;

CREATE TABLE admin (
    id_admin INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE pelanggan (
    id_pelanggan INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    telepon VARCHAR(20),
    alamat TEXT,
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE kategori (
    id_kategori INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL UNIQUE,
    deskripsi TEXT
);

CREATE TABLE produk (
    id_produk INT AUTO_INCREMENT PRIMARY KEY,
    id_kategori INT NOT NULL,
    nama_produk VARCHAR(150) NOT NULL,
    harga DECIMAL(12,2) NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    ukuran_tersedia VARCHAR(100),
    warna_tersedia VARCHAR(100),
    gambar VARCHAR(255),
    deskripsi TEXT,
    unggulan TINYINT(1) DEFAULT 0,
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_produk_kategori
        FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori)
        ON UPDATE CASCADE ON DELETE RESTRICT
);

CREATE TABLE keranjang (
    id_keranjang INT AUTO_INCREMENT PRIMARY KEY,
    id_pelanggan INT NOT NULL,
    id_produk INT NOT NULL,
    jumlah INT NOT NULL DEFAULT 1,
    ukuran VARCHAR(20),
    warna VARCHAR(50),
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_keranjang_pelanggan
        FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_keranjang_produk
        FOREIGN KEY (id_produk) REFERENCES produk(id_produk)
        ON UPDATE CASCADE ON DELETE CASCADE
);

CREATE TABLE pesanan (
    id_pesanan INT AUTO_INCREMENT PRIMARY KEY,
    id_pelanggan INT NOT NULL,
    kode_pesanan VARCHAR(30) NOT NULL UNIQUE,
    tanggal_pesanan DATETIME DEFAULT CURRENT_TIMESTAMP,
    subtotal DECIMAL(12,2) NOT NULL,
    ongkir DECIMAL(12,2) NOT NULL DEFAULT 0,
    total DECIMAL(12,2) NOT NULL,
    metode_pembayaran VARCHAR(50) NOT NULL,
    status_pesanan ENUM('baru','diproses','dikirim','selesai','dibatalkan') DEFAULT 'baru',
    status_pembayaran ENUM('menunggu','dibayar','diverifikasi','ditolak') DEFAULT 'menunggu',
    alamat_pengiriman TEXT NOT NULL,
    telepon_penerima VARCHAR(20) NOT NULL,
    CONSTRAINT fk_pesanan_pelanggan
        FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan)
        ON UPDATE CASCADE ON DELETE RESTRICT
);

CREATE TABLE detail_pesanan (
    id_detail INT AUTO_INCREMENT PRIMARY KEY,
    id_pesanan INT NOT NULL,
    id_produk INT NOT NULL,
    nama_produk VARCHAR(150) NOT NULL,
    harga DECIMAL(12,2) NOT NULL,
    jumlah INT NOT NULL,
    ukuran VARCHAR(20),
    warna VARCHAR(50),
    subtotal DECIMAL(12,2) NOT NULL,
    CONSTRAINT fk_detail_pesanan
        FOREIGN KEY (id_pesanan) REFERENCES pesanan(id_pesanan)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_detail_produk
        FOREIGN KEY (id_produk) REFERENCES produk(id_produk)
        ON UPDATE CASCADE ON DELETE RESTRICT
);

CREATE TABLE pembayaran (
    id_pembayaran INT AUTO_INCREMENT PRIMARY KEY,
    id_pesanan INT NOT NULL UNIQUE,
    metode VARCHAR(50) NOT NULL,
    jumlah_bayar DECIMAL(12,2) NOT NULL,
    tanggal_bayar DATETIME NULL,
    status_verifikasi ENUM('menunggu','valid','tidak_valid') DEFAULT 'menunggu',
    bukti_bayar VARCHAR(255),
    CONSTRAINT fk_pembayaran_pesanan
        FOREIGN KEY (id_pesanan) REFERENCES pesanan(id_pesanan)
        ON UPDATE CASCADE ON DELETE CASCADE
);

CREATE TABLE ulasan (
    id_ulasan INT AUTO_INCREMENT PRIMARY KEY,
    id_produk INT NOT NULL,
    id_pelanggan INT NOT NULL,
    rating INT NOT NULL,
    komentar TEXT,
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_ulasan_produk
        FOREIGN KEY (id_produk) REFERENCES produk(id_produk)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_ulasan_pelanggan
        FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan)
        ON UPDATE CASCADE ON DELETE CASCADE
);

INSERT INTO admin (nama, email, password) VALUES
('Admin Sepatu Bunut', 'admin@sepatubunutasahan.id', '$2y$12$CnIb7WFKcr6AskhDt12i2ezq72U1wam.qIuHwi5dsU23Z7aV8b4/i');

INSERT INTO pelanggan (nama, email, password, telepon, alamat) VALUES
('Rizky Asahan', 'rizky@example.com', '$2y$12$mUh52ujAyxvQ.mQJDridDey6UHpsBgH/DsQydYE.kGgfGPYC1HDd2', '081234567890', 'Jl. Imam Bonjol, Kisaran, Kabupaten Asahan');

INSERT INTO kategori (nama_kategori, slug, deskripsi) VALUES
('Pantofel Pria', 'pantofel-pria', 'Sepatu formal premium untuk acara resmi.'),
('Kasual Kulit', 'kasual-kulit', 'Model santai dengan karakter lokal yang kuat.'),
('Loafer Premium', 'loafer-premium', 'Nyaman dipakai harian dengan detail elegan.'),
('Sandal Kulit', 'sandal-kulit', 'Fleksibel untuk kegiatan santai dan semi formal.');

INSERT INTO produk (id_kategori, nama_produk, harga, stok, ukuran_tersedia, warna_tersedia, gambar, deskripsi, unggulan) VALUES
(1, 'Bunut Heritage Oxford', 485000, 18, '39,40,41,42,43', 'Coklat Tua,Hitam', 'https://coresg-normal.trae.ai/api/ide/v1/text_to_image?prompt=luxury%20handcrafted%20men%20leather%20oxford%20shoes%20on%20warm%20studio%20background%2C%20brown%20leather%2C%20Indonesian%20artisan%20craftsmanship%2C%20realistic%20product%20photography&image_size=landscape_4_3', 'Sepatu formal berbahan premium dengan jahitan rapi dan siluet klasik untuk tampilan profesional.', 1),
(3, 'Bunut Golden Loafer', 435000, 14, '38,39,40,41,42', 'Tan,Hitam', 'https://coresg-normal.trae.ai/api/ide/v1/text_to_image?prompt=premium%20handcrafted%20leather%20loafers%20with%20elegant%20gold%20accent%2C%20clean%20luxury%20product%20shot%2C%20Indonesian%20local%20brand%2C%20realistic%20studio%20lighting&image_size=landscape_4_3', 'Loafer ringan dengan bantalan empuk dan tampilan elegan untuk acara semi formal.', 1),
(2, 'Bunut Urban Casual', 369000, 24, '39,40,41,42,43,44', 'Coklat Muda,Navy', 'https://coresg-normal.trae.ai/api/ide/v1/text_to_image?prompt=modern%20casual%20leather%20shoes%20for%20men%2C%20warm%20brown%20tone%2C%20handcrafted%2C%20lifestyle%20product%20photography%2C%20elegant%20and%20realistic&image_size=landscape_4_3', 'Pilihan kasual berkarakter kuat dengan outsole fleksibel dan detail tekstur kulit yang menonjol.', 1),
(4, 'Bunut Sandal Artisan', 229000, 30, '38,39,40,41,42,43', 'Coklat,Hitam', 'https://coresg-normal.trae.ai/api/ide/v1/text_to_image?prompt=artisan%20leather%20sandals%20with%20premium%20straps%2C%20warm%20brown%20and%20black%2C%20clean%20e-commerce%20product%20photo%2C%20realistic&image_size=landscape_4_3', 'Sandal kulit fleksibel dengan finishing rapi untuk aktivitas santai maupun semi formal.', 0),
(1, 'Bunut Executive Derby', 519000, 10, '40,41,42,43', 'Hitam,Coffee', 'https://coresg-normal.trae.ai/api/ide/v1/text_to_image?prompt=executive%20derby%20leather%20shoes%2C%20black%20and%20coffee%20tones%2C%20luxury%20e-commerce%20shot%2C%20artisan%20fashion%20product%2C%20realistic&image_size=landscape_4_3', 'Derby premium untuk kebutuhan kantor, wisuda, dan acara resmi.', 1),
(2, 'Bunut Weekend Moccasin', 345000, 16, '39,40,41,42', 'Olive,Coklat', 'https://coresg-normal.trae.ai/api/ide/v1/text_to_image?prompt=comfortable%20handcrafted%20moccasin%20shoes%2C%20earthy%20tones%2C%20elegant%20studio%20shot%2C%20realistic%20men%20footwear%20product&image_size=landscape_4_3', 'Moccasin lembut dan ringan untuk aktivitas akhir pekan dengan tampilan santai berkelas.', 0);

INSERT INTO pesanan (id_pelanggan, kode_pesanan, tanggal_pesanan, subtotal, ongkir, total, metode_pembayaran, status_pesanan, status_pembayaran, alamat_pengiriman, telepon_penerima) VALUES
(1, 'SBN-20260614-001', DATE_SUB(NOW(), INTERVAL 3 DAY), 485000, 20000, 505000, 'Transfer Bank', 'dikirim', 'diverifikasi', 'Jl. Imam Bonjol, Kisaran, Kabupaten Asahan', '081234567890');

INSERT INTO detail_pesanan (id_pesanan, id_produk, nama_produk, harga, jumlah, ukuran, warna, subtotal) VALUES
(1, 1, 'Bunut Heritage Oxford', 485000, 1, '42', 'Coklat Tua', 485000);

INSERT INTO pembayaran (id_pesanan, metode, jumlah_bayar, tanggal_bayar, status_verifikasi, bukti_bayar) VALUES
(1, 'Transfer Bank', 505000, DATE_SUB(NOW(), INTERVAL 2 DAY), 'valid', 'bukti-transfer-demo.jpg');

INSERT INTO ulasan (id_produk, id_pelanggan, rating, komentar) VALUES
(1, 1, 5, 'Kualitas jahitan rapi dan nyaman dipakai untuk kerja.'),
(2, 1, 4, 'Modelnya elegan, cocok untuk acara semi formal.');
