<?php

class CartController extends Controller
{
    public function __construct()
    {
        Auth::requireLogin();
        if (Auth::isAdmin()) {
            abort(403); // keranjang khusus role user
        }
    }

    public function index(): void
    {
        [$items, $total] = Cart::detail();
        self::render('cart/index', ['title' => 'Keranjang', 'items' => $items, 'total' => $total]);
    }

    public function add(int $id): void
    {
        $product = (new Product())->find($id) ?? abort(404);
        $qty = (Cart::all()[$id] ?? 0) + 1;

        if ($qty > $product['stock']) {
            flash('success', 'Jumlah di keranjang sudah mencapai stok yang tersedia.');
        } else {
            Cart::set($id, $qty);
            flash('success', $product['name'] . ' masuk keranjang.');
        }
        redirect('/barang');
    }

    // Ubah jumlah dari halaman keranjang (0 = hapus).
    public function update(int $id): void
    {
        $product = (new Product())->find($id) ?? abort(404);
        Cart::set($id, min((int) input($_POST, 'qty'), (int) $product['stock']));
        redirect('/keranjang');
    }

    public function checkout(array $old = [], array $errors = []): void
    {
        [$items, $total] = Cart::detail();
        if (!$items) {
            redirect('/keranjang');
        }
        self::render('cart/checkout', compact('items', 'total', 'old', 'errors') + ['title' => 'Checkout']);
    }

    public function store(): void
    {
        $old = [
            'name'    => input($_POST, 'name'),
            'phone'   => input($_POST, 'phone'),
            'address' => input($_POST, 'address'),
        ];
        $errors = [];
        if ($old['name'] === '' || mb_strlen($old['name']) > 100) {
            $errors['name'] = 'Nama wajib diisi, maksimal 100 karakter.';
        }
        if (!preg_match('/^[0-9+]{8,15}$/', $old['phone'])) {
            $errors['phone'] = 'Nomor HP 8-15 angka.';
        }
        if (mb_strlen($old['address']) < 10 || mb_strlen($old['address']) > 255) {
            $errors['address'] = 'Alamat wajib diisi, 10-255 karakter.';
        }

        [$items] = Cart::detail();
        if (!$errors && $items) {
            $id = (new Order())->place($items, (int) Auth::user()['id'], $old);
            if ($id !== null) {
                Cart::clear();
                flash('success', 'Pesanan berhasil dibuat. Silakan lakukan pembayaran.');
                redirect("/pesanan/$id");
            }
            flash('success', 'Stok berubah, periksa lagi keranjangmu.');
            redirect('/keranjang');
        }
        $this->checkout($old, $errors);
    }
}
