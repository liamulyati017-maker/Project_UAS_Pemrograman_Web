<section class="rounded-3xl bg-maroon p-6 text-white shadow-lg">
    <h1 class="text-2xl font-bold">Halo, <?= e(Auth::user()['name']) ?> ♥</h1>
    <p class="mt-1 text-sm text-white/80">
        <?= Auth::isAdmin() ? 'Kamu bisa menambah, mengubah, dan menghapus data barang.' : 'Kamu bisa melihat, mencari, dan memesan barang.' ?>
    </p>
    <a href="<?= url('/barang') ?>" class="mt-4 inline-block rounded-xl bg-cream px-4 py-2 text-sm font-semibold text-maroon">Lihat data barang</a>
</section>

<section class="mt-6 grid gap-4 sm:grid-cols-3">
    <?php foreach (['Jenis barang' => $summary['items'], 'Total stok' => $summary['stock'], 'Nilai persediaan' => rupiah($summary['value'])] as $label => $value): ?>
        <div class="card p-5">
            <p class="text-sm text-ink/60"><?= e($label) ?></p>
            <p class="mt-1 text-2xl font-bold text-maroon"><?= e($value) ?></p>
        </div>
    <?php endforeach; ?>
</section>

<section class="card mt-6 p-5">
    <h2 class="font-bold text-maroon">Barang terbaru</h2>
    <ul class="mt-2 divide-y divide-silver">
        <?php foreach ($latest as $item): ?>
            <li class="flex items-center justify-between gap-3 py-3 text-sm">
                <span><?= e($item['name']) ?></span>
                <span class="shrink-0 font-semibold"><?= rupiah($item['price']) ?></span>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
