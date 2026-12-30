<?php
$status = $order['status'];
$info = [
    Order::WAITING   => ['⏳', 'Silakan bayar sebelum batas waktu.'],
    Order::CHECKING  => ['🔎', 'Pembayaran sedang dicek oleh admin.'],
    Order::PROCESS   => ['📦', 'Pesanan Anda sedang diproses.'],
    Order::DONE      => ['✅', 'Pesanan selesai. Terima kasih!'],
    Order::CANCELLED => ['✖️', 'Pesanan dibatalkan.'],
];
$steps = [Order::WAITING => 'Dipesan', Order::CHECKING => 'Dibayar', Order::PROCESS => 'Diproses', Order::DONE => 'Selesai'];
$current = array_search($status, array_keys($steps), true);

// Tombol aksi: [path, label, class]
$actions = [];
if (Auth::isAdmin()) {
    if ($status === Order::CHECKING) $actions[] = ['konfirmasi', 'Konfirmasi Pembayaran', 'btn-primary'];
    if ($status === Order::PROCESS) $actions[] = ['selesai', 'Tandai Selesai', 'btn-primary'];
    if (!in_array($status, [Order::DONE, Order::CANCELLED], true)) $actions[] = ['batal', 'Batalkan Pesanan', 'btn-secondary'];
} elseif ($status === Order::WAITING) {
    $actions[] = ['bayar', 'Saya Sudah Bayar', 'btn-primary'];
    $actions[] = ['batal', 'Batalkan Pesanan', 'btn-secondary'];
}
?>
<div class="mx-auto max-w-4xl space-y-4">
    <div class="rounded-3xl bg-maroon p-6 text-center text-white shadow-lg">
        <p class="text-4xl"><?= $info[$status][0] ?? '' ?></p>
        <h1 class="mt-2 text-xl font-bold"><?= e($status) ?></h1>
        <p class="text-sm text-white/80"><?= $info[$status][1] ?? '' ?></p>
    </div>

    <?php if ($current !== false): ?>
        <ol class="card grid grid-cols-4 p-4 text-center text-xs">
            <?php foreach (array_values($steps) as $i => $label): ?>
                <li>
                    <span class="mx-auto flex h-8 w-8 items-center justify-center rounded-full font-bold <?= $i <= $current ? 'bg-maroon text-white' : 'bg-blush text-maroon' ?>"><?= $i + 1 ?></span>
                    <span class="mt-1 block <?= $i <= $current ? 'font-semibold text-maroon' : 'text-ink/50' ?>"><?= $label ?></span>
                </li>
            <?php endforeach; ?>
        </ol>
    <?php endif; ?>

    <div class="grid items-start gap-4 lg:grid-cols-2">
        <div class="space-y-4">
            <?php if ($status === Order::WAITING): ?>
                <div class="card p-5 text-center">
                    <p class="text-sm text-ink/60">Bayar sebelum</p>
                    <p class="text-3xl font-bold text-maroon"><?= date('H:i', strtotime($order['pay_before'])) ?> WIB</p>
                    <p class="text-sm text-ink/60"><?= date('d/m/Y', strtotime($order['pay_before'])) ?> · sisa <span class="font-semibold text-cherry" data-deadline="<?= strtotime($order['pay_before']) ?>"></span></p>
                    <?php if (!Auth::isAdmin()): ?>
                        <img src="<?= url('/assets/img/qris-contoh.png') ?>" alt="Contoh kode QRIS" class="mx-auto mt-4 w-56 rounded-2xl border border-silver">
                        <p class="mt-2 text-xs text-cherry">QR contoh untuk tugas kuliah, bukan untuk pembayaran asli.</p>
                        <a href="<?= url('/assets/img/qris-contoh.png') ?>" download class="btn-secondary mt-3 w-full">⬇ Download QR</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="card p-5">
                <h2 class="font-bold text-maroon">📍 Alamat Pengiriman</h2>
                <p class="mt-2 font-semibold"><?= e($order['customer_name']) ?></p>
                <p class="text-sm text-ink/60"><?= e($order['phone']) ?></p>
                <p class="mt-1 text-sm"><?= e($order['address']) ?></p>
            </div>
        </div>

        <div class="space-y-4">
            <div class="card p-5">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="font-bold text-maroon">🧾 Detail Transaksi</h2>
                    <span class="rounded-full bg-blush px-3 py-1 text-xs font-semibold text-maroon">CC-<?= str_pad((string) $order['id'], 5, '0', STR_PAD_LEFT) ?></span>
                </div>
                <p class="mt-1 text-xs text-ink/60"><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?> WIB · QRIS</p>
                <ul class="mt-3 divide-y divide-silver border-y border-silver">
                    <?php foreach ($items as $item): ?>
                        <li class="flex justify-between gap-3 py-3 text-sm">
                            <span>
                                <span class="block font-semibold"><?= e($item['product_name']) ?></span>
                                <span class="text-ink/60"><?= e($item['qty']) ?> × <?= rupiah($item['price']) ?></span>
                            </span>
                            <span class="shrink-0"><?= rupiah($item['price'] * $item['qty']) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <div class="mt-3 flex justify-between text-lg font-bold text-maroon">
                    <span>Total bayar</span><span><?= rupiah($order['total']) ?></span>
                </div>
            </div>

            <?php foreach ($actions as [$path, $label, $class]): ?>
                <form method="post" action="<?= url("/pesanan/$path/" . $order['id']) ?>" onsubmit="return confirm('<?= $label ?>?')">
                    <?= csrf_field() ?>
                    <button class="<?= $class ?> w-full"><?= $label ?></button>
                </form>
            <?php endforeach; ?>
            <a href="<?= url('/pesanan') ?>" class="block text-center text-sm text-maroon underline">← Kembali ke daftar pesanan</a>
        </div>
    </div>
</div>

<script>
    // Hitung mundur, dan muat ulang berkala agar status terbaru terlihat.
    const timer = document.querySelector('[data-deadline]');
    if (timer) {
        let left = Number(timer.dataset.deadline) - <?= time() ?>;
        const tick = () => {
            if (left <= 0) return location.reload();
            timer.textContent = Math.floor(left / 60) + ' menit ' + (left % 60) + ' detik';
            left--;
        };
        tick();
        setInterval(tick, 1000);
    }
    <?php if (!Auth::isAdmin() && in_array($status, [Order::CHECKING, Order::PROCESS], true)): ?>
    setTimeout(() => location.reload(), 30000);
    <?php endif; ?>
</script>
