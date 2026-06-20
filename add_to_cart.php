<?php
session_start();
require_once __DIR__ . '/config/app.php';

// Menangkap data dari JavaScript di produk.php
$id = (int)($_POST['id'] ?? 0);
$ukuran = clean_input($_POST['ukuran'] ?? '-');
$jumlah = (int)($_POST['jumlah'] ?? 1);

$productModel = new Product();
$item = $productModel->find($id);

if ($item && $jumlah > 0) {
    if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) { $_SESSION['cart'] = []; }
    
    // Membuat kunci unik berdasarkan ID dan Ukuran agar tidak menumpuk (misal: 1_38)
    $key = $id . '_' . $ukuran;
    
    if (isset($_SESSION['cart'][$key])) {
        // Jika sudah ada, tambahkan jumlahnya
        $_SESSION['cart'][$key]['jumlah'] += $jumlah;
    } else {
        // Jika belum ada, buat entri baru
        $_SESSION['cart'][$key] = [
            'id_produk'    => $id, // <--- INI BAGIAN YANG DITAMBAHKAN
            'nama_produk'  => $item['nama_produk'],
            'harga'        => (float)$item['harga'],
            'gambar'       => $item['gambar'],
            'jumlah'       => $jumlah,
            'ukuran'       => $ukuran,
            'warna'        => $item['warna_tersedia'] ?? '-'
        ];
    }
}

// Menghitung total jumlah barang untuk memperbarui badge di navbar
$total = 0;
if (isset($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $c) {
        if (is_array($c)) $total += $c['jumlah'];
    }
}
echo $total;
?>