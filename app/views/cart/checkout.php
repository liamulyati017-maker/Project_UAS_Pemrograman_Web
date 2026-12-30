<h1 class="text-2xl font-bold text-maroon">Checkout</h1>

<form method="post" action="<?= url('/checkout') ?>" class="mt-4 grid items-start gap-4 lg:grid-cols-[1fr_20rem]">
    <?= csrf_field() ?>
    <div class="card space-y-4 p-5">
        <h2 class="font-bold text-maroon">📍 Alamat Pengiriman</h2>
        <?php foreach (['name' => ['Nama penerima', 'text'], 'phone' => ['Nomor HP', 'tel']] as $key => [$label, $type]): ?>
            <label class="block">
                <span class="label"><?= $label ?></span>
                <input class="field" type="<?= $type ?>" name="<?= $key ?>" value="<?= e($old[$key] ?? '') ?>" required>
                <?php if (isset($errors[$key])): ?><span class="error"><?= e($errors[$key]) ?></span><?php endif; ?>
            </label>
        <?php endforeach; ?>
        <label class="block">
            <span class="label">Alamat lengkap</span>
            <textarea class="field" name="address" rows="3" maxlength="255" required><?= e($old['address'] ?? '') ?></textarea>
            <?php if (isset($errors['address'])): ?><span class="error"><?= e($errors['address']) ?></span><?php endif; ?>
        </label>
    </div>
    <aside class="card p-5">
        <h2 class="font-bold text-maroon">Pesananmu</h2>
        <?php foreach ($items as $item): ?>
            <div class="mt-3 flex justify-between gap-3 text-sm">
                <span><?= e($item['name']) ?> × <?= $item['qty'] ?></span>
                <span class="shrink-0"><?= rupiah($item['subtotal']) ?></span>
            </div>
        <?php endforeach; ?>
        <div class="mt-3 flex justify-between border-t border-silver pt-3 text-lg font-bold text-maroon">
            <span>Total</span><span><?= rupiah($total) ?></span>
        </div>
        <p class="mt-3 rounded-xl bg-blush px-3 py-2 text-sm text-maroon">Pembayaran QRIS · batas 60 menit</p>
        <button class="btn-primary mt-4 w-full">Buat Pesanan</button>
        <a href="<?= url('/keranjang') ?>" class="btn-secondary mt-2 w-full">Kembali</a>
    </aside>
</form>
