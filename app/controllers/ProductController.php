<?php

class ProductController extends Controller
{
    private const PER_PAGE = 5;

    private Product $products;

    public function __construct()
    {
        Auth::requireLogin(); // semua halaman barang wajib login
        (new Order())->expire(); // kembalikan stok pesanan yang lewat waktu
        $this->products = new Product();
        (new Order())->expire(); // stok pesanan yang lewat batas waktu dikembalikan
    }

    public function home(): void
    {
        self::render('home/index', [
            'title'   => 'Beranda',
            'summary' => $this->products->summary(),
            'latest'  => $this->products->paginate('', '', 3, 0),
        ]);
    }

    public function index(): void
    {
        $keyword  = input($_GET, 'q');
        $category = input($_GET, 'kategori');
        if (!in_array($category, Product::CATEGORIES, true)) {
            $category = '';
        }

        $total = $this->products->count($keyword, $category);
        $pages = max(1, (int) ceil($total / self::PER_PAGE));
        $page  = min($pages, max(1, (int) input($_GET, 'page')));
        $offset = ($page - 1) * self::PER_PAGE;

        self::render('products/index', [
            'title'    => 'Data Barang',
            'items'    => $this->products->paginate($keyword, $category, self::PER_PAGE, $offset),
            'keyword'  => $keyword,
            'category' => $category,
            'total'    => $total,
            'pages'    => $pages,
            'page'     => $page,
            'offset'   => $offset,
        ]);
    }

    public function create(): void
    {
        Auth::requireAdmin();
        $this->showForm('Tambah Barang', '/barang/tambah', []);
    }

    public function store(): void
    {
        Auth::requireAdmin();
        [$data, $errors] = $this->validate();
        if ($errors) {
            $this->showForm('Tambah Barang', '/barang/tambah', $data, $errors);
            return;
        }
        $this->products->create($data);
        flash('success', 'Barang berhasil ditambahkan.');
        redirect('/barang');
    }

    public function edit(int $id): void
    {
        Auth::requireAdmin();
        $item = $this->products->find($id) ?? abort(404);
        $this->showForm('Ubah Barang', "/barang/ubah/$id", $item);
    }

    public function update(int $id): void
    {
        Auth::requireAdmin();
        $this->products->find($id) ?? abort(404);
        [$data, $errors] = $this->validate($id);
        if ($errors) {
            $this->showForm('Ubah Barang', "/barang/ubah/$id", $data, $errors);
            return;
        }
        $this->products->update($id, $data);
        flash('success', 'Barang berhasil diubah.');
        redirect('/barang');
    }

    public function destroy(int $id): void
    {
        Auth::requireAdmin();
        $this->products->find($id) ?? abort(404);
        $this->products->delete($id);
        flash('success', 'Barang berhasil dihapus.');
        redirect('/barang');
    }

    private function showForm(string $title, string $action, array $item, array $errors = []): void
    {
        self::render('products/form', compact('title', 'action', 'item', 'errors'));
    }

    // Validasi input form tambah/ubah.
    private function validate(int $exceptId = 0): array
    {
        $data = [];
        foreach (['code', 'name', 'category', 'price', 'stock'] as $field) {
            $data[$field] = input($_POST, $field);
        }
        $data['code'] = strtoupper($data['code']);

        $errors = [];
        if (!preg_match('/^[A-Z0-9-]{3,20}$/', $data['code'])) {
            $errors['code'] = 'Kode 3-20 karakter: huruf, angka, atau tanda minus.';
        } elseif ($this->products->codeExists($data['code'], $exceptId)) {
            $errors['code'] = 'Kode sudah dipakai barang lain.';
        }
        if ($data['name'] === '' || mb_strlen($data['name']) > 100) {
            $errors['name'] = 'Nama wajib diisi, maksimal 100 karakter.';
        }
        if (!in_array($data['category'], Product::CATEGORIES, true)) {
            $errors['category'] = 'Pilih kategori.';
        }
        foreach (['price' => 'Harga', 'stock' => 'Stok'] as $field => $label) {
            $options = ['options' => ['min_range' => 0, 'max_range' => 1000000000]];
            if (filter_var($data[$field], FILTER_VALIDATE_INT, $options) === false) {
                $errors[$field] = "$label harus angka bulat 0 sampai 1 miliar.";
            }
        }
        return [$data, $errors];
    }
}
