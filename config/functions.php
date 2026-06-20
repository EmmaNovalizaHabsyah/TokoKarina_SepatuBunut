<?php

function base_url(string $path = ''): string
{
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    if ($scriptDir === '/' || $scriptDir === '.') {
        $scriptDir = '';
    }

    if (str_ends_with($scriptDir, '/admin')) {
        $scriptDir = substr($scriptDir, 0, -6);
    }

    $prefix = rtrim($scriptDir, '/');
    return $prefix . ($path === '' ? '/' : '/' . ltrim($path, '/'));
}

function asset_url(string $path): string
{
    return base_url('assets/' . ltrim($path, '/'));
}

function site_config(): array
{
    return [
        'name' => APP_NAME,
        'tagline' => 'Warisan kriya Sepatu Bunut dari Kabupaten Asahan',
        'phone' => '0821-7777-2026',
        'whatsapp' => '6282177772026',
        'email' => 'halo@sepatubunutasahan.id',
        'address' => 'Jl. Sentra Kerajinan Bunut, Kisaran Timur, Kabupaten Asahan, Sumatera Utara',
    ];
}

function money(float $amount): string
{
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

function slugify(string $text): string
{
    $slug = preg_replace('/[^a-z0-9]+/i', '-', strtolower(trim($text))) ?: '';
    return trim($slug, '-') ?: 'kategori';
}

function generated_image_url(string $prompt, string $size = 'landscape_4_3'): string
{
    return 'https://coresg-normal.trae.ai/api/ide/v1/text_to_image?prompt=' . rawurlencode($prompt) . '&image_size=' . $size;
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function pull_flash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

function current_customer(): ?array
{
    return $_SESSION['customer'] ?? null;
}

function current_admin(): ?array
{
    return $_SESSION['admin'] ?? null;
}

function require_customer(): void
{
    if (!current_customer()) {
        set_flash('warning', 'Silakan login terlebih dahulu untuk melanjutkan.');
        header('Location: ' . base_url('login.php'));
        exit;
    }
}

function require_admin(): void
{
    if (!current_admin()) {
        set_flash('warning', 'Silakan login sebagai admin.');
        header('Location: ' . base_url('admin/login.php'));
        exit;
    }
}

function request_method(): string
{
    return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
}

function clean_input(?string $value): string
{
    return trim((string) $value);
}

function selected(string $left, string $right): string
{
    return $left === $right ? 'selected' : '';
}

function checked(string $left, string $right): string
{
    return $left === $right ? 'checked' : '';
}

function active_menu(string $path): string
{
    $current = basename(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '');
    return $current === $path ? 'active' : '';
}

function demo_categories(): array
{
    return [
        ['id_kategori' => 1, 'nama_kategori' => 'Pantofel Pria', 'slug' => 'pantofel-pria', 'deskripsi' => 'Sepatu formal premium untuk acara resmi.'],
        ['id_kategori' => 2, 'nama_kategori' => 'Kasual Kulit', 'slug' => 'kasual-kulit', 'deskripsi' => 'Model santai dengan karakter lokal yang kuat.'],
        ['id_kategori' => 3, 'nama_kategori' => 'Loafer Premium', 'slug' => 'loafer-premium', 'deskripsi' => 'Nyaman dipakai harian dengan detail elegan.'],
        ['id_kategori' => 4, 'nama_kategori' => 'Sandal Kulit', 'slug' => 'sandal-kulit', 'deskripsi' => 'Fleksibel untuk kegiatan santai dan semi formal.'],
    ];
}

function demo_products(): array
{
    return [
        [
            'id_produk' => 1,
            'id_kategori' => 1,
            'nama_produk' => 'Bunut Heritage Oxford',
            'harga' => 485000,
            'stok' => 18,
            'ukuran_tersedia' => '39,40,41,42,43',
            'warna_tersedia' => 'Coklat Tua,Hitam',
            'gambar' => generated_image_url('luxury handcrafted men leather oxford shoes on warm studio background, brown leather, Indonesian artisan craftsmanship, realistic product photography', 'landscape_4_3'),
            'deskripsi' => 'Sepatu formal berbahan kulit sintetis premium dengan jahitan kokoh dan siluet klasik untuk tampilan profesional.',
            'unggulan' => 1,
        ],
        [
            'id_produk' => 2,
            'id_kategori' => 3,
            'nama_produk' => 'Bunut Golden Loafer',
            'harga' => 435000,
            'stok' => 14,
            'ukuran_tersedia' => '38,39,40,41,42',
            'warna_tersedia' => 'Tan,Hitam',
            'gambar' => generated_image_url('premium handcrafted leather loafers with elegant gold accent, clean luxury product shot, Indonesian local brand, realistic studio lighting', 'landscape_4_3'),
            'deskripsi' => 'Loafer ringan dengan bantalan empuk dan detail emas halus untuk gaya modern yang tetap nyaman dipakai seharian.',
            'unggulan' => 1,
        ],
        [
            'id_produk' => 3,
            'id_kategori' => 2,
            'nama_produk' => 'Bunut Urban Casual',
            'harga' => 369000,
            'stok' => 24,
            'ukuran_tersedia' => '39,40,41,42,43,44',
            'warna_tersedia' => 'Coklat Muda,Navy',
            'gambar' => generated_image_url('modern casual leather shoes for men, warm brown tone, handcrafted, lifestyle product photography, elegant and realistic', 'landscape_4_3'),
            'deskripsi' => 'Pilihan kasual berkarakter kuat dengan outsole fleksibel dan detail tekstur kulit yang menonjol.',
            'unggulan' => 1,
        ],
        [
            'id_produk' => 4,
            'id_kategori' => 4,
            'nama_produk' => 'Bunut Sandal Artisan',
            'harga' => 229000,
            'stok' => 30,
            'ukuran_tersedia' => '38,39,40,41,42,43',
            'warna_tersedia' => 'Coklat,Hitam',
            'gambar' => generated_image_url('artisan leather sandals with premium straps, warm brown and black, clean e-commerce product photo, realistic', 'landscape_4_3'),
            'deskripsi' => 'Sandal kulit fleksibel dengan finishing rapi, cocok untuk aktivitas santai maupun kunjungan kasual.',
            'unggulan' => 0,
        ],
        [
            'id_produk' => 5,
            'id_kategori' => 1,
            'nama_produk' => 'Bunut Executive Derby',
            'harga' => 519000,
            'stok' => 10,
            'ukuran_tersedia' => '40,41,42,43',
            'warna_tersedia' => 'Hitam,Coffee',
            'gambar' => generated_image_url('executive derby leather shoes, black and coffee tones, luxury e-commerce shot, artisan fashion product, realistic', 'landscape_4_3'),
            'deskripsi' => 'Derby premium untuk kebutuhan kantor, wisuda, dan acara resmi dengan kenyamanan langkah yang stabil.',
            'unggulan' => 1,
        ],
        [
            'id_produk' => 6,
            'id_kategori' => 2,
            'nama_produk' => 'Bunut Weekend Moccasin',
            'harga' => 345000,
            'stok' => 16,
            'ukuran_tersedia' => '39,40,41,42',
            'warna_tersedia' => 'Olive,Coklat',
            'gambar' => generated_image_url('comfortable handcrafted moccasin shoes, earthy tones, elegant studio shot, realistic men footwear product', 'landscape_4_3'),
            'deskripsi' => 'Moccasin lembut dan ringan untuk aktivitas akhir pekan dengan tampilan santai yang tetap berkelas.',
            'unggulan' => 0,
        ],
    ];
}

function demo_customers(): array
{
    return [
        [
            'id_pelanggan' => 1,
            'nama' => 'Rizky Asahan',
            'email' => 'rizky@example.com',
            'password' => '$2y$12$mUh52ujAyxvQ.mQJDridDey6UHpsBgH/DsQydYE.kGgfGPYC1HDd2',
            'telepon' => '081234567890',
            'alamat' => 'Jl. Imam Bonjol, Kisaran',
            'dibuat_pada' => date('Y-m-d H:i:s'),
        ],
    ];
}

function demo_admins(): array
{
    return [
        [
            'id_admin' => 1,
            'nama' => 'Admin Sepatu Bunut',
            'email' => 'admin@sepatubunutasahan.id',
            'password' => '$2y$12$CnIb7WFKcr6AskhDt12i2ezq72U1wam.qIuHwi5dsU23Z7aV8b4/i',
            'dibuat_pada' => date('Y-m-d H:i:s'),
        ],
    ];
}

function demo_orders(): array
{
    return [
        [
            'id_pesanan' => 1,
            'id_pelanggan' => 1,
            'kode_pesanan' => 'SBN-20260614-001',
            'tanggal_pesanan' => date('Y-m-d H:i:s', strtotime('-3 days')),
            'subtotal' => 485000,
            'ongkir' => 20000,
            'total' => 505000,
            'metode_pembayaran' => 'Transfer Bank',
            'status_pesanan' => 'dikirim',
            'status_pembayaran' => 'diverifikasi',
            'alamat_pengiriman' => 'Jl. Imam Bonjol, Kisaran',
            'telepon_penerima' => '081234567890',
            'items' => [
                [
                    'id_produk' => 1,
                    'nama_produk' => 'Bunut Heritage Oxford',
                    'harga' => 485000,
                    'jumlah' => 1,
                    'ukuran' => '42',
                    'warna' => 'Coklat Tua',
                    'subtotal' => 485000,
                ],
            ],
        ],
    ];
}

function demo_reviews(): array
{
    return [
        ['id_ulasan' => 1, 'id_produk' => 1, 'id_pelanggan' => 1, 'rating' => 5, 'komentar' => 'Kualitas jahitan rapi dan nyaman dipakai untuk kerja.', 'dibuat_pada' => date('Y-m-d H:i:s', strtotime('-4 days'))],
        ['id_ulasan' => 2, 'id_produk' => 2, 'id_pelanggan' => 1, 'rating' => 4, 'komentar' => 'Modelnya elegan, cocok untuk acara semi formal.', 'dibuat_pada' => date('Y-m-d H:i:s', strtotime('-2 days'))],
    ];
}

function initialize_demo_store(): void
{
    if (!isset($_SESSION['demo_store'])) {
        $_SESSION['demo_store'] = [
            'categories' => demo_categories(),
            'products' => demo_products(),
            'customers' => demo_customers(),
            'admins' => demo_admins(),
            'orders' => demo_orders(),
            'reviews' => demo_reviews(),
            'messages' => [],
        ];
    }
}

function demo_store(string $key): array
{
    initialize_demo_store();
    return $_SESSION['demo_store'][$key] ?? [];
}

function update_demo_store(string $key, array $value): void
{
    initialize_demo_store();
    $_SESSION['demo_store'][$key] = $value;
}
