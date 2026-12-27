<div class="mx-auto max-w-lg">
    <h1 class="text-2xl font-bold text-maroon"><?= e($title) ?></h1>
    <form method="post" action="<?= url($action) ?>" class="card mt-4 space-y-4 p-5">
        <?= csrf_field() ?>
        <?php
        $fields = [
            'code'  => ['Kode barang', 'text'],
            'name'  => ['Nama barang', 'text'],
            'price' => ['Harga (Rp)', 'number'],
            'stock' => ['Stok', 'number'],
        ];
        ?>
        <?php foreach ($fields as $key => [$label, $type]): ?>
            <label class="block">
                <span class="label"><?= $label ?></span>
                <input class="field" type="<?= $type ?>" name="<?= $key ?>" value="<?= e($item[$key] ?? '') ?>" <?= $type === 'number' ? 'min="0"' : '' ?> required>
                <?php if (isset($errors[$key])): ?><span class="error"><?= e($errors[$key]) ?></span><?php endif; ?>
            </label>
        <?php endforeach; ?>
        <label class="block">
            <span class="label">Kategori</span>
            <select class="field" name="category" required>
                <option value="">Pilih kategori</option>
                <?php foreach (Product::CATEGORIES as $option): ?>
                    <option <?= ($item['category'] ?? '') === $option ? 'selected' : '' ?>><?= e($option) ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['category'])): ?><span class="error"><?= e($errors['category']) ?></span><?php endif; ?>
        </label>
        <div class="flex gap-3">
            <button class="btn-primary flex-1">Simpan</button>
            <a href="<?= url('/barang') ?>" class="btn-secondary flex-1">Batal</a>
        </div>
    </form>
</div>
