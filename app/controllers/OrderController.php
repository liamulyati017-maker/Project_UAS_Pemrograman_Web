<?php

class OrderController extends Controller
{
    private const PER_PAGE = 5;

    private Order $orders;

    public function __construct()
    {
        Auth::requireLogin();
        $this->orders = new Order();
        $this->orders->expire();
    }

    public function index(): void
    {
        $userId = Auth::isAdmin() ? null : (int) Auth::user()['id'];
        $pages = max(1, (int) ceil($this->orders->count($userId) / self::PER_PAGE));
        $page = min($pages, max(1, (int) input($_GET, 'page')));

        self::render('orders/index', [
            'title'  => 'Pesanan',
            'orders' => $this->orders->paginate($userId, self::PER_PAGE, ($page - 1) * self::PER_PAGE),
            'page'   => $page,
            'pages'  => $pages,
        ]);
    }

    // Detail transaksi dan pembayaran.
    public function show(int $id): void
    {
        $order = $this->order($id);
        self::render('orders/show', ['title' => 'Detail Transaksi', 'order' => $order, 'items' => $this->orders->items($id)]);
    }

    // Data untuk notifikasi admin (dipanggil berkala oleh JavaScript).
    public function check(): void
    {
        Auth::requireAdmin();
        header('Content-Type: application/json');
        header('Cache-Control: no-store');
        echo json_encode($this->orders->notice());
    }

    // User menyatakan sudah membayar.
    public function pay(int $id): void
    {
        $this->order($id);
        $done = $this->orders->move($id, [Order::WAITING], Order::CHECKING);
        $this->back($id, $done, 'Terima kasih. Pembayaranmu menunggu konfirmasi admin.');
    }

    public function confirm(int $id): void
    {
        Auth::requireAdmin();
        $done = $this->orders->move($id, [Order::CHECKING], Order::PROCESS);
        $this->back($id, $done, 'Pembayaran dikonfirmasi, pesanan diproses.');
    }

    public function finish(int $id): void
    {
        Auth::requireAdmin();
        $done = $this->orders->move($id, [Order::PROCESS], Order::DONE);
        $this->back($id, $done, 'Pesanan selesai.');
    }

    // Admin bisa membatalkan pesanan yang belum selesai, user hanya yang belum dibayar.
    public function cancel(int $id): void
    {
        $this->order($id);
        $from = Auth::isAdmin() ? [Order::WAITING, Order::CHECKING, Order::PROCESS] : [Order::WAITING];
        $done = $this->orders->move($id, $from, Order::CANCELLED);
        $this->back($id, $done, 'Pesanan dibatalkan.');
    }

    private function back(int $id, bool $done, string $message): never
    {
        flash('success', $done ? $message : 'Status pesanan sudah berubah, tindakan tidak bisa dilakukan.');
        redirect("/pesanan/$id");
    }

    // User hanya boleh membuka pesanannya sendiri.
    private function order(int $id): array
    {
        $order = $this->orders->find($id) ?? abort(404);
        if (!Auth::isAdmin() && (int) $order['user_id'] !== (int) Auth::user()['id']) {
            abort(403);
        }
        return $order;
    }
}
