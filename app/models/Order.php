<?php

class Order extends Model
{
    public const WAITING = 'Menunggu Pembayaran';
    public const CHECKING = 'Menunggu Konfirmasi';
    public const PROCESS = 'Diproses';
    public const DONE = 'Selesai';
    public const CANCELLED = 'Dibatalkan';

    private const PAY_MINUTES = 60;

    // Simpan pesanan beserta isinya dan kurangi stok dalam satu transaksi.
    public function place(array $items, int $userId, array $buyer): ?int
    {
        $this->db->beginTransaction();
        foreach ($items as $item) {
            $updated = $this->run(
                'UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?',
                [$item['qty'], $item['id'], $item['qty']]
            )->rowCount();

            if ($updated === 0) {
                $this->db->rollBack();
                return null;
            }
        }

        $this->run(
            'INSERT INTO orders (user_id, customer_name, phone, address, total, status, created_at, pay_before)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $userId, $buyer['name'], $buyer['phone'], $buyer['address'],
                array_sum(array_column($items, 'subtotal')), self::WAITING,
                date('Y-m-d H:i:s'), date('Y-m-d H:i:s', time() + self::PAY_MINUTES * 60),
            ]
        );
        $id = (int) $this->db->lastInsertId();

        foreach ($items as $item) {
            $this->run(
                'INSERT INTO order_items (order_id, product_id, product_name, price, qty) VALUES (?, ?, ?, ?, ?)',
                [$id, $item['id'], $item['name'], $item['price'], $item['qty']]
            );
        }
        $this->db->commit();
        return $id;
    }

    public function items(int $orderId): array
    {
        return $this->run('SELECT * FROM order_items WHERE order_id = ? ORDER BY id', [$orderId])->fetchAll();
    }

    public function find(int $id): ?array
    {
        return $this->run('SELECT * FROM orders WHERE id = ?', [$id])->fetch() ?: null;
    }

    // Admin melihat semua pesanan ($userId null), user hanya pesanannya sendiri.
    public function count(?int $userId): int
    {
        [$where, $params] = $this->owner($userId);
        return (int) $this->run("SELECT COUNT(*) FROM orders$where", $params)->fetchColumn();
    }

    public function paginate(?int $userId, int $limit, int $offset): array
    {
        [$where, $params] = $this->owner($userId);
        $items = "(SELECT GROUP_CONCAT(CONCAT(product_name, ' × ', qty) SEPARATOR ', ') FROM order_items WHERE order_id = orders.id)";
        return $this->run("SELECT *, $items AS items FROM orders$where ORDER BY id DESC LIMIT $limit OFFSET $offset", $params)->fetchAll();
    }

    // Pindah status hanya jika status sekarang sesuai. Batal = stok dikembalikan.
    public function move(int $id, array $from, string $to): bool
    {
        $marks = implode(',', array_fill(0, count($from), '?'));
        $paid = $to === self::CHECKING ? date('Y-m-d H:i:s') : null;

        $this->db->beginTransaction();
        $changed = $this->run(
            "UPDATE orders SET status = ?, paid_at = COALESCE(?, paid_at) WHERE id = ? AND status IN ($marks)",
            [$to, $paid, $id, ...$from]
        )->rowCount();

        if ($changed && $to === self::CANCELLED) {
            $this->run(
                'UPDATE products p JOIN order_items i ON i.product_id = p.id SET p.stock = p.stock + i.qty WHERE i.order_id = ?',
                [$id]
            );
        }
        $this->db->commit();
        return $changed > 0;
    }

    // Batalkan pesanan yang lewat batas waktu bayar.
    public function expire(): void
    {
        $late = $this->run(
            'SELECT id FROM orders WHERE status = ? AND pay_before < ?',
            [self::WAITING, date('Y-m-d H:i:s')]
        )->fetchAll(PDO::FETCH_COLUMN);

        foreach ($late as $id) {
            $this->move((int) $id, [self::WAITING], self::CANCELLED);
        }
    }

    // Ringkasan untuk notifikasi admin.
    public function notice(): array
    {
        $row = $this->run(
            'SELECT COALESCE(MAX(id), 0) AS last_id, COALESCE(SUM(status = ?), 0) AS checking,
                    COALESCE(SUM(status IN (?, ?)), 0) AS open FROM orders',
            [self::CHECKING, self::WAITING, self::CHECKING]
        )->fetch();
        return array_map('intval', $row);
    }

    private function owner(?int $userId): array
    {
        return $userId === null ? ['', []] : [' WHERE user_id = ?', [$userId]];
    }
}
