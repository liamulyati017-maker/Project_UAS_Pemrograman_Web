<h1 class="text-2xl font-bold text-maroon">Keranjang Belanja</h1>

<?php if (!$items): ?>
    <div class="card mt-4 p-10 text-center">
        <p class="text-5xl">🛒</p>
        <p class="mt-3 text-ink/60">Keranjangmu masih kosong.</p>
        <a href="<?= url('/barang') ?>" class="btn-primary mt-4">Mulai belanja</a>
    </div>
<?php else: ?>
    <div class="mt-4 grid items-start gap-4 lg:grid-cols-[1fr_20rem]">
        <div class="space-y-3">
            <?php foreach ($items as $item): ?>
                <article class="card flex gap-4 p-4">
                    <div class="thumb h-16 w-16 text-3xl"><?= icon($item['category']) ?></div>
                    <div class="flex-1">
                        <p class="font-semibold"><?= e($item['name']) ?></p>
                        <p class="text-sm text-ink/60"><?= rupiah($item['price']) ?></p>
                        <div class="mt-2 flex flex-wrap items-center justify-between gap-3">
                            <form method="post" action="<?= url('/keranjang/ubah/' . $item['id']) ?>" class="flex items-center gap-2">
                                <?= csrf_field() ?>
                                <button class="step" name="qty" value="<?= $item['qty'] - 1 ?>" aria-label="Kurangi">−</button>
                                <span class="w-8 text-center font-semibold"><?= $item['qty'] ?></span>
                                <button class="step" name="qty" value="<?= $item['qty'] + 1 ?>" aria-label="Tambah" <?= $item['qty'] >= $item['stock'] ? 'disabled' : '' ?>>+</button>
                            </form>
                            <p class="font-bold text-maroon"><?= rupiah($item['subtotal']) ?></p>
                        </div>
                        <form method="post" action="<?= url('/keranjang/ubah/' . $item['id']) ?>" class="mt-2">
                            <?= csrf_field() ?>
                            <button class="cursor-pointer text-xs text-cherry underline" name="qty" value="0">Hapus</button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <aside class="card p-5">
            <h2 class="font-bold text-maroon">Ringkasan Belanja</h2>
            <div class="mt-3 flex justify-between text-sm"><span>Jumlah barang</span><span><?= Cart::count() ?></span></div>
            <div class="mt-2 flex justify-between border-t border-silver pt-3 text-lg font-bold text-maroon">
                <span>Total</span><span><?= rupiah($total) ?></span>
            </div>
            <a href="<?= url('/checkout') ?>" class="btn-primary mt-4 w-full">Checkout</a>
            <a href="<?= url('/barang') ?>" class="btn-secondary mt-2 w-full">Tambah barang lain</a>
        </aside>
    </div>
<?php endif; ?>
