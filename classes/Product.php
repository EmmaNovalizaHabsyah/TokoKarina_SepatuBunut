<?php

class Product
{
    private ?PDO $db;

    public function __construct()
    {
        $this->db = DatabaseConnection::getConnection();
    }

    public function getCategories(): array
    {
        if ($this->db) {
            $stmt = $this->db->query('SELECT * FROM kategori ORDER BY nama_kategori ASC');
            return $stmt->fetchAll();
        }

        return demo_store('categories');
    }

    public function getAll(string $keyword = '', ?int $categoryId = null): array
    {
        if ($this->db) {
            $sql = 'SELECT p.*, k.nama_kategori FROM produk p JOIN kategori k ON k.id_kategori = p.id_kategori WHERE 1=1';
            $params = [];

            if ($keyword !== '') {
                $sql .= ' AND (p.nama_produk LIKE :keyword OR p.deskripsi LIKE :keyword)';
                $params['keyword'] = '%' . $keyword . '%';
            }

            if ($categoryId) {
                $sql .= ' AND p.id_kategori = :category_id';
                $params['category_id'] = $categoryId;
            }

            $sql .= ' ORDER BY p.dibuat_pada DESC, p.id_produk DESC';
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        }

        $categories = [];
        foreach ($this->getCategories() as $category) {
            $categories[$category['id_kategori']] = $category['nama_kategori'];
        }

        $products = array_map(function (array $product) use ($categories): array {
            $product['nama_kategori'] = $categories[$product['id_kategori']] ?? 'Umum';
            return $product;
        }, demo_store('products'));

        return array_values(array_filter($products, function (array $product) use ($keyword, $categoryId): bool {
            $matchesKeyword = $keyword === ''
                || stripos($product['nama_produk'], $keyword) !== false
                || stripos($product['deskripsi'], $keyword) !== false;

            $matchesCategory = !$categoryId || (int) $product['id_kategori'] === $categoryId;
            return $matchesKeyword && $matchesCategory;
        }));
    }

    public function getFeatured(int $limit = 4): array
    {
        return array_slice(array_values(array_filter($this->getAll(), fn (array $product): bool => (int) ($product['unggulan'] ?? 0) === 1)), 0, $limit);
    }

    public function find(int $id): ?array
    {
        if ($this->db) {
            $stmt = $this->db->prepare('SELECT p.*, k.nama_kategori FROM produk p JOIN kategori k ON k.id_kategori = p.id_kategori WHERE p.id_produk = :id LIMIT 1');
            $stmt->execute(['id' => $id]);
            $product = $stmt->fetch();
            return $product ?: null;
        }

        foreach ($this->getAll() as $product) {
            if ((int) $product['id_produk'] === $id) {
                return $product;
            }
        }

        return null;
    }

    public function getReviews(int $productId): array
    {
        if ($this->db) {
            $stmt = $this->db->prepare('SELECT u.*, p.nama FROM ulasan u JOIN pelanggan p ON p.id_pelanggan = u.id_pelanggan WHERE u.id_produk = :id ORDER BY u.dibuat_pada DESC');
            $stmt->execute(['id' => $productId]);
            return $stmt->fetchAll();
        }

        $customers = [];
        foreach (demo_store('customers') as $customer) {
            $customers[$customer['id_pelanggan']] = $customer['nama'];
        }

        $reviews = array_filter(demo_store('reviews'), fn (array $review): bool => (int) $review['id_produk'] === $productId);
        return array_map(function (array $review) use ($customers): array {
            $review['nama'] = $customers[$review['id_pelanggan']] ?? 'Pelanggan';
            return $review;
        }, $reviews);
    }

    // FUNGSI BARU UNTUK MENGURANGI STOK
    public function kurangiStok(int $id, int $jumlah): void
    {
        if ($this->db) {
            $sql = 'UPDATE produk SET stok = stok - :jumlah WHERE id_produk = :id';
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['jumlah' => $jumlah, 'id' => $id]);
        }
    }

    public function save(array $data, ?array $uploadedFile = null): void
    {
        $imagePath = $data['gambar_lama'] ?? '';

        if ($uploadedFile && !empty($uploadedFile['name'])) {
            $extension = strtolower(pathinfo($uploadedFile['name'], PATHINFO_EXTENSION));
            $fileName = 'produk-' . time() . '-' . rand(100, 999) . '.' . ($extension ?: 'jpg');
            $target = __DIR__ . '/../uploads/produk/' . $fileName;
            if (move_uploaded_file($uploadedFile['tmp_name'], $target)) {
                $imagePath = 'uploads/produk/' . $fileName;
            }
        } elseif (!empty($data['gambar_url'])) {
            $imagePath = $data['gambar_url'];
        }

        $payload = [
            'id_kategori' => (int) ($data['id_kategori'] ?? 0),
            'nama_produk' => clean_input($data['nama_produk'] ?? ''),
            'harga' => (float) ($data['harga'] ?? 0),
            'stok' => (int) ($data['stok'] ?? 0),
            'ukuran_tersedia' => clean_input($data['ukuran_tersedia'] ?? ''),
            'warna_tersedia' => clean_input($data['warna_tersedia'] ?? ''),
            'gambar' => $imagePath,
            'deskripsi' => clean_input($data['deskripsi'] ?? ''),
            'unggulan' => isset($data['unggulan']) ? 1 : 0,
        ];

        if ($this->db) {
            if (!empty($data['id_produk'])) {
                $payload['id_produk'] = (int) $data['id_produk'];
                $sql = 'UPDATE produk SET id_kategori=:id_kategori, nama_produk=:nama_produk, harga=:harga, stok=:stok, ukuran_tersedia=:ukuran_tersedia, warna_tersedia=:warna_tersedia, gambar=:gambar, deskripsi=:deskripsi, unggulan=:unggulan WHERE id_produk=:id_produk';
            } else {
                $sql = 'INSERT INTO produk (id_kategori, nama_produk, harga, stok, ukuran_tersedia, warna_tersedia, gambar, deskripsi, unggulan) VALUES (:id_kategori, :nama_produk, :harga, :stok, :ukuran_tersedia, :warna_tersedia, :gambar, :deskripsi, :unggulan)';
            }

            $stmt = $this->db->prepare($sql);
            $stmt->execute($payload);
            return;
        }

        $products = demo_store('products');
        if (!empty($data['id_produk'])) {
            foreach ($products as &$product) {
                if ((int) $product['id_produk'] === (int) $data['id_produk']) {
                    $product = array_merge($product, $payload);
                    $product['id_produk'] = (int) $data['id_produk'];
                }
            }
            unset($product);
        } else {
            $payload['id_produk'] = count($products) + 1;
            $products[] = $payload;
        }
        update_demo_store('products', $products);
    }

    public function delete(int $id): void
    {
        if ($this->db) {
            $stmt = $this->db->prepare('DELETE FROM produk WHERE id_produk = :id');
            $stmt->execute(['id' => $id]);
            return;
        }

        $products = array_values(array_filter(demo_store('products'), fn (array $product): bool => (int) $product['id_produk'] !== $id));
        update_demo_store('products', $products);
    }

    public function saveCategory(array $data): void
    {
        $payload = [
            'nama_kategori' => clean_input($data['nama_kategori'] ?? ''),
            'slug' => slugify($data['nama_kategori'] ?? ''),
            'deskripsi' => clean_input($data['deskripsi'] ?? ''),
        ];

        if ($this->db) {
            if (!empty($data['id_kategori'])) {
                $payload['id_kategori'] = (int) $data['id_kategori'];
                $sql = 'UPDATE kategori SET nama_kategori=:nama_kategori, slug=:slug, deskripsi=:deskripsi WHERE id_kategori=:id_kategori';
            } else {
                $sql = 'INSERT INTO kategori (nama_kategori, slug, deskripsi) VALUES (:nama_kategori, :slug, :deskripsi)';
            }

            $stmt = $this->db->prepare($sql);
            $stmt->execute($payload);
            return;
        }

        $categories = demo_store('categories');
        if (!empty($data['id_kategori'])) {
            foreach ($categories as &$category) {
                if ((int) $category['id_kategori'] === (int) $data['id_kategori']) {
                    $category = array_merge($category, $payload);
                    $category['id_kategori'] = (int) $data['id_kategori'];
                }
            }
            unset($category);
        } else {
            $payload['id_kategori'] = count($categories) + 1;
            $categories[] = $payload;
        }
        update_demo_store('categories', $categories);
    }

    public function deleteCategory(int $id): void
    {
        if ($this->db) {
            $stmt = $this->db->prepare('DELETE FROM kategori WHERE id_kategori = :id');
            $stmt->execute(['id' => $id]);
            return;
        }

        $categories = array_values(array_filter(demo_store('categories'), fn (array $category): bool => (int) $category['id_kategori'] !== $id));
        update_demo_store('categories', $categories);
    }

    public function countAll(): int
    {
        return count($this->getAll());
    }
}