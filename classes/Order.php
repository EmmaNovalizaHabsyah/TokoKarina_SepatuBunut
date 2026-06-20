<?php
require_once __DIR__ . '/../config/app.php';

class Order
{
    private ?PDO $db;

    public function __construct()
    {
        $this->db = DatabaseConnection::getConnection();
    }

    public function checkout(int $customerId, array $payload, array $cartItems, float $subtotal): string
    {
        $ongkir = 20000;
        $kode = 'SBN-' . date('Ymd') . '-' . strtoupper(substr(md5((string) microtime(true)), 0, 4));

        if ($this->db) {
            $this->db->beginTransaction();
            try {
                $stmt = $this->db->prepare('INSERT INTO pesanan (id_pelanggan, kode_pesanan, subtotal, ongkir, total, metode_pembayaran, status_pesanan, status_pembayaran, alamat_pengiriman, telepon_penerima, is_read) VALUES (:id_pelanggan, :kode_pesanan, :subtotal, :ongkir, :total, :metode_pembayaran, :status_pesanan, :status_pembayaran, :alamat_pengiriman, :telepon_penerima, 0)');
                $stmt->execute([
                    'id_pelanggan' => $customerId,
                    'kode_pesanan' => $kode,
                    'subtotal' => $subtotal,
                    'ongkir' => $ongkir,
                    'total' => $subtotal + $ongkir,
                    'metode_pembayaran' => $payload['metode_pembayaran'],
                    'status_pesanan' => 'baru',
                    'status_pembayaran' => 'menunggu',
                    'alamat_pengiriman' => $payload['alamat_pengiriman'],
                    'telepon_penerima' => $payload['telepon'],
                ]);

                $orderId = (int) $this->db->lastInsertId();
                $detailStmt = $this->db->prepare('INSERT INTO detail_pesanan (id_pesanan, id_produk, nama_produk, harga, jumlah, ukuran, warna, subtotal) VALUES (:id_pesanan, :id_produk, :nama_produk, :harga, :jumlah, :ukuran, :warna, :subtotal)');

                foreach ($cartItems as $item) {
                    if (isset($item['id_produk'])) {
                        $detailStmt->execute([
                            'id_pesanan' => $orderId,
                            'id_produk' => $item['id_produk'],
                            'nama_produk' => $item['nama_produk'] ?? 'Produk',
                            'harga' => $item['harga'] ?? 0,
                            'jumlah' => $item['jumlah'] ?? 1,
                            'ukuran' => $item['ukuran'] ?? '-',
                            'warna' => $item['warna'] ?? '-',
                            'subtotal' => ($item['harga'] ?? 0) * ($item['jumlah'] ?? 0),
                        ]);
                    }
                }

                $paymentStmt = $this->db->prepare('INSERT INTO pembayaran (id_pesanan, metode, jumlah_bayar, status_verifikasi) VALUES (:id_pesanan, :metode, :jumlah_bayar, :status_verifikasi)');
                $paymentStmt->execute([
                    'id_pesanan' => $orderId,
                    'metode' => $payload['metode_pembayaran'],
                    'jumlah_bayar' => $subtotal + $ongkir,
                    'status_verifikasi' => 'menunggu',
                ]);

                $this->db->commit();
                return $kode;
            } catch (Throwable $exception) {
                $this->db->rollBack();
                throw $exception;
            }
        }
        return $kode;
    }

    // FUNGSI UNTUK MENGURANGI STOK
    public function kurangiStok(int $id, int $jumlah): void
    {
        if ($this->db) {
            $sql = 'UPDATE produk SET stok = stok - :jumlah WHERE id_produk = :id';
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['jumlah' => $jumlah, 'id' => $id]);
        }
    }

    // FUNGSI BARU UNTUK ADMIN MENAMPILKAN DETAIL BARANG
    public function getDetailByOrder(int $orderId): array
    {
        if ($this->db) {
            $stmt = $this->db->prepare('SELECT * FROM detail_pesanan WHERE id_pesanan = :id');
            $stmt->execute(['id' => $orderId]);
            return $stmt->fetchAll();
        }
        return [];
    }

    public function history(int $customerId): array
    {
        if ($this->db) {
            $stmt = $this->db->prepare('SELECT p.*, py.bukti_bayar 
                                        FROM pesanan p 
                                        LEFT JOIN pembayaran py ON p.id_pesanan = py.id_pesanan 
                                        WHERE p.id_pelanggan = :id 
                                        ORDER BY p.tanggal_pesanan DESC');
            $stmt->execute(['id' => $customerId]);
            $orders = $stmt->fetchAll();

            $detailStmt = $this->db->prepare('SELECT * FROM detail_pesanan WHERE id_pesanan = :id');
            foreach ($orders as &$order) {
                $detailStmt->execute(['id' => $order['id_pesanan']]);
                $order['items'] = $detailStmt->fetchAll();
            }
            unset($order);
            return $orders;
        }
        return [];
    }

    public function all(): array
    {
        if ($this->db) {
            $sql = 'SELECT p.*, c.nama, py.bukti_bayar 
                    FROM pesanan p 
                    JOIN pelanggan c ON c.id_pelanggan = p.id_pelanggan 
                    LEFT JOIN pembayaran py ON py.id_pesanan = p.id_pesanan
                    ORDER BY p.tanggal_pesanan DESC';
            return $this->db->query($sql)->fetchAll();
        }
        return [];
    }

    public function updateStatus(int $orderId, string $statusPesanan, string $statusPembayaran): void
    {
        if ($this->db) {
            $stmt = $this->db->prepare('UPDATE pesanan SET status_pesanan=:status_pesanan, status_pembayaran=:status_pembayaran WHERE id_pesanan=:id');
            $stmt->execute([
                'status_pesanan' => $statusPesanan,
                'status_pembayaran' => $statusPembayaran,
                'id' => $orderId,
            ]);
        }
    }

    public function countUnreadOrders(): int
    {
        if ($this->db) {
            $stmt = $this->db->query("SELECT COUNT(*) FROM pesanan WHERE is_read = 0");
            return (int) $stmt->fetchColumn();
        }
        return 0;
    }

    public function dashboardStats(Product $product, Auth $auth): array
    {
        $orders = $this->all();
        $revenue = 0;
        foreach ($orders as $order) {
            if (($order['status_pembayaran'] ?? '') !== 'ditolak') {
                $revenue += (float) $order['total'];
            }
        }
        return [
            'total_produk' => $product->countAll(),
            'total_pelanggan' => $auth->countCustomers(),
            'total_transaksi' => count($orders),
            'pendapatan' => $revenue,
        ];
    }

    public function salesSeries(): array
    {
        $series = [];
        foreach ($this->all() as $order) {
            $label = date('d M', strtotime($order['tanggal_pesanan']));
            if (!isset($series[$label])) $series[$label] = 0;
            $series[$label] += (float) $order['total'];
        }
        return $series;
    }

    public function reportByPeriod(string $period): array
    {
        if (!$this->db) return [];
        $sql = "SELECT p.*, c.nama FROM pesanan p JOIN pelanggan c ON c.id_pelanggan = p.id_pelanggan ";
        $today = date('Y-m-d'); $thisMonth = date('Y-m'); $thisYear = date('Y');
        $where = match ($period) {
            'harian'  => "WHERE DATE(p.tanggal_pesanan) = '$today'",
            'bulanan' => "WHERE DATE_FORMAT(p.tanggal_pesanan, '%Y-%m') = '$thisMonth'",
            'tahunan' => "WHERE YEAR(p.tanggal_pesanan) = '$thisYear'",
            default   => "",
        };
        $sql .= $where . " ORDER BY p.tanggal_pesanan DESC";
        return $this->db->query($sql)->fetchAll();
    }
}