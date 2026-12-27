<?php

class Product extends Model
{
    public const CATEGORIES = ['Kamera', 'Lensa', 'Aksesori', 'Memori'];

    // Membuat klausa WHERE dari filter pencarian (selalu pakai parameter).
    private function where(string $keyword, string $category): array
    {
        $clauses = [];
        $params = [];
        if ($keyword !== '') {
            $clauses[] = '(name LIKE ? OR code LIKE ?)';
            $like = '%' . addcslashes($keyword, '%_\\') . '%';
            array_push($params, $like, $like);
        }
        if ($category !== '') {
            $clauses[] = 'category = ?';
            $params[] = $category;
        }
        return [$clauses ? ' WHERE ' . implode(' AND ', $clauses) : '', $params];
    }

    public function count(string $keyword = '', string $category = ''): int
    {
        [$where, $params] = $this->where($keyword, $category);
        return (int) $this->run("SELECT COUNT(*) FROM products$where", $params)->fetchColumn();
    }

    public function paginate(string $keyword, string $category, int $limit, int $offset): array
    {
        [$where, $params] = $this->where($keyword, $category);
        $sql = "SELECT * FROM products$where ORDER BY id DESC LIMIT $limit OFFSET $offset";
        return $this->run($sql, $params)->fetchAll();
    }

    public function summary(): array
    {
        return $this->run(
            'SELECT COUNT(*) AS items, COALESCE(SUM(stock), 0) AS stock,
                    COALESCE(SUM(price * stock), 0) AS value FROM products'
        )->fetch();
    }

    public function find(int $id): ?array
    {
        return $this->run('SELECT * FROM products WHERE id = ?', [$id])->fetch() ?: null;
    }

    public function codeExists(string $code, int $exceptId = 0): bool
    {
        $sql = 'SELECT COUNT(*) FROM products WHERE code = ? AND id <> ?';
        return (int) $this->run($sql, [$code, $exceptId])->fetchColumn() > 0;
    }

    public function create(array $data): void
    {
        $this->run(
            'INSERT INTO products (code, name, category, price, stock)
             VALUES (:code, :name, :category, :price, :stock)',
            $data
        );
    }

    public function update(int $id, array $data): void
    {
        $this->run(
            'UPDATE products SET code = :code, name = :name, category = :category,
             price = :price, stock = :stock WHERE id = :id',
            $data + ['id' => $id]
        );
    }

    public function delete(int $id): void
    {
        $this->run('DELETE FROM products WHERE id = ?', [$id]);
    }
}
