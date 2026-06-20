<?php
require_once __DIR__ . '/config/app.php';

// Pastikan hanya request POST yang diproses
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['bukti_pembayaran'])) {
    $id_pesanan = (int)$_POST['id_pesanan'];
    
    // Tentukan folder tujuan
    $targetDir = __DIR__ . '/assets/uploads/';
    
    // Pastikan nama file unik dengan timestamp agar tidak tertimpa
    $fileName = time() . '_' . basename($_FILES['bukti_pembayaran']['name']);
    $targetFilePath = $targetDir . $fileName;

    // 1. Pindahkan file fisik ke folder
    if (move_uploaded_file($_FILES['bukti_pembayaran']['tmp_name'], $targetFilePath)) {
        
        // 2. Update Database (Simpan nama file dan isi tanggal_bayar)
        $db = DatabaseConnection::getConnection();
        $sql = "UPDATE pembayaran SET 
                bukti_bayar = :bukti, 
                tanggal_bayar = NOW(), 
                status_verifikasi = 'menunggu' 
                WHERE id_pesanan = :id";
                
        $stmt = $db->prepare($sql);
        $stmt->execute([
            'bukti' => $fileName,
            'id'    => $id_pesanan
        ]);

        // 3. Beri notifikasi sukses dan kembali ke riwayat
        set_flash('success', 'Bukti pembayaran berhasil diunggah!');
        header('Location: riwayat.php');
        exit;
    } else {
        // Jika gagal
        set_flash('danger', 'Gagal mengunggah file. Pastikan folder uploads ada.');
        header('Location: riwayat.php');
        exit;
    }
} else {
    // Jika akses langsung ke file tanpa upload
    header('Location: riwayat.php');
    exit;
}
?>