<?php

// Keranjang disimpan di session: [id barang => jumlah].
class Cart
{
    public static function all(): array
    {
        return $_SESSION['cart'] ?? [];
    }

    public static function count(): int
    {
        return array_sum(self::all());
    }

    public static function set(int $productId, int $qty): void
    {
        if ($qty < 1) {
            unset($_SESSION['cart'][$productId]);
            return;
        }
        $_SESSION['cart'][$productId] = $qty;
    }

    public static function clear(): void
    {
        unset($_SESSION['cart']);
    }

    // Isi keranjang lengkap dengan data barang terbaru dan totalnya.
    public static function detail(): array
    {
        $products = new Product();
        $items = [];
        $total = 0;
        foreach (self::all() as $id => $qty) {
            $product = $products->find($id);
            if (!$product || $product['stock'] < 1) {
                self::set($id, 0);
                continue;
            }
            $qty = min($qty, (int) $product['stock']);
            self::set($id, $qty);
            $items[] = $product + ['qty' => $qty, 'subtotal' => $product['price'] * $qty];
            $total += $product['price'] * $qty;
        }
        return [$items, $total];
    }
}
