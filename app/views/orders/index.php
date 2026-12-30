<h1 class="text-2xl font-bold text-maroon"><?= Auth::isAdmin() ? 'Daftar Pesanan' : 'Pesanan Saya' ?></h1>

<?php if (!$orders): ?>
    <p class="card mt-4 p-8 text-center text-ink/60">Belum ada pesanan.</p>
<?php endif; ?>

<div class="mt-4 space-y-3">
    <?php foreach ($orders as $order): ?>
        <a href="<?= url('/pesanan/' . $order['id']) ?>" class="card flex flex-wrap items-center justify-between gap-3 p-4 hover:bg-blush/40">
            <div>
                <p class="text-xs text-ink/60">CC-<?= str_pad((string) $order['id'], 5, '0', STR_PAD_LEFT) ?> · <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></p>
                <p class="font-semibold"><?= e($order['items']) ?></p>
                <p class="text-sm text-ink/60"><?= e($order['customer_name']) ?> · <?= e($order['address']) ?></p>
            </div>
            <div class="text-right">
                <span class="rounded-full bg-blush px-3 py-1 text-xs font-semibold text-maroon"><?= e($order['status']) ?></span>
                <p class="mt-2 font-bold text-maroon"><?= rupiah($order['total']) ?></p>
            </div>
        </a>
    <?php endforeach; ?>
</div>

<?php if ($pages > 1): ?>
    <nav class="mt-5 flex flex-wrap justify-center gap-2" aria-label="Halaman">
        <?php for ($p = 1; $p <= $pages; $p++): ?>
            <a class="page <?= $p === $page ? 'page-active' : '' ?>" href="<?= url('/pesanan') ?>?page=<?= $p ?>"><?= $p ?></a>
        <?php endfor; ?>
    </nav>
<?php endif; ?>
