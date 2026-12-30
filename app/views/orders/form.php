<div class="mx-auto max-w-lg">
    <h1 class="text-2xl font-bold text-maroon">Pesan Barang</h1>
    <div class="card mt-4 p-5">
        <p class="font-semibold"><?= e($product['name']) ?></p>
        <p class="text-sm text-ink/60"><?= rupiah($product['price']) ?> · Stok <?= e($product['stock']) ?></p>
    </div>
    <form method="post" action="<?= url('/barang/pesan/' . $product['id']) ?>" class="card mt-4 space-y-4 p-5">
        <?= csrf_field() ?>
        <?php foreach (['name' => ['Nama pemesan', 'text'], 'phone' => ['Nomor HP', 'tel'], 'qty' => ['Jumlah', 'number']] as $key => [$label, $type]): ?>
            <label class="block">
                <span class="label"><?= $label ?></span>
                <input class="field" type="<?= $type ?>" name="<?= $key ?>" value="<?= e($old[$key] ?? '') ?>" <?= $key === 'qty' ? 'min="1"' : '' ?> required>
                <?php if (isset($errors[$key])): ?><span class="error"><?= e($errors[$key]) ?></span><?php endif; ?>
            </label>
        <?php endforeach; ?>
        <label class="block">
            <span class="label">Alamat pengiriman</span>
            <textarea class="field" name="address" rows="3" maxlength="255" required><?= e($old['address'] ?? '') ?></textarea>
            <?php if (isset($errors['address'])): ?><span class="error"><?= e($errors['address']) ?></span><?php endif; ?>
        </label>
        <p class="text-sm text-ink/60">Pembayaran: QRIS (batas waktu 60 menit)</p>
        <div class="flex gap-3">
            <button class="btn-primary flex-1">Kirim Pesanan</button>
            <a href="<?= url('/barang') ?>" class="btn-secondary flex-1">Batal</a>
        </div>
    </form>
</div>
