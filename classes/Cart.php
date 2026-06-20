<?php

class Cart
{
    public function __construct()
    {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    public function add(array $product, int $quantity, string $size, string $color): void
    {
        $quantity = max(1, $quantity);
        $key = implode(':', [$product['id_produk'], $size ?: '-', $color ?: '-']);

        if (isset($_SESSION['cart'][$key])) {
            $_SESSION['cart'][$key]['jumlah'] += $quantity;
        } else {
            $_SESSION['cart'][$key] = [
                'id_produk' => (int) $product['id_produk'],
                'nama_produk' => $product['nama_produk'],
                'harga' => (float) $product['harga'],
                'gambar' => $product['gambar'],
                'jumlah' => $quantity,
                'ukuran' => $size,
                'warna' => $color,
            ];
        }
    }

    public function items(): array
    {
        return array_values($_SESSION['cart']);
    }

    public function update(array $quantities): void
    {
        foreach ($quantities as $key => $qty) {
            if (!isset($_SESSION['cart'][$key])) {
                continue;
            }

            $value = max(0, (int) $qty);
            if ($value === 0) {
                unset($_SESSION['cart'][$key]);
                continue;
            }

            $_SESSION['cart'][$key]['jumlah'] = $value;
        }
    }

    public function remove(string $key): void
    {
        unset($_SESSION['cart'][$key]);
    }

    public function subtotal(): float
    {
        $total = 0;
        foreach ($this->items() as $item) {
            $total += $item['harga'] * $item['jumlah'];
        }
        return $total;
    }

    public function count(): int
    {
        $count = 0;
        foreach ($this->items() as $item) {
            $count += $item['jumlah'];
        }
        return $count;
    }

    public function clear(): void
    {
        $_SESSION['cart'] = [];
    }
}
