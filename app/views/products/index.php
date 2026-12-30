<div class="flex flex-wrap items-center justify-between gap-3">
    <div>
        <h1 class="text-2xl font-bold text-maroon">Data Barang</h1>
        <p class="text-sm text-ink/60"><?= $total ?> barang ditemukan</p>
    </div>
    <?php if (Auth::isAdmin()): ?>
        <a href="<?= url('/barang/tambah') ?>" class="btn-primary">+ Tambah Barang</a>
    <?php endif; ?>
</div>

<form method="get" action="<?= url('/barang') ?>" class="card mt-4 grid gap-3 p-4 md:grid-cols-[1fr_12rem_auto_auto]">
    <input class="field" type="search" name="q" value="<?= e($keyword) ?>" placeholder="Cari nama atau kode..." aria-label="Kata kunci">
    <select class="field" name="kategori" aria-label="Kategori">
        <option value="">Semua kategori</option>
        <?php foreach (Product::CATEGORIES as $option): ?>
            <option <?= $option === $category ? 'selected' : '' ?>><?= e($option) ?></option>
        <?php endforeach; ?>
    </select>
    <button class="btn-primary">Cari</button>
    <a href="<?= url('/barang') ?>" class="btn-secondary">Reset</a>
</form>

<?php if ($items && !Auth::isAdmin()): ?>
    <div class="mt-4 grid grid-cols-2 gap-3 md:grid-cols-3 lg:grid-cols-5">
        <?php foreach ($items as $item): ?>
            <article class="card flex flex-col overflow-hidden">
                <div class="thumb h-28 rounded-none text-5xl"><?= icon($item['category']) ?></div>
                <div class="flex flex-1 flex-col p-3">
                    <p class="text-xs text-ink/50"><?= e($item['category']) ?> · <?= e($item['code']) ?></p>
                    <p class="text-sm font-semibold"><?= e($item['name']) ?></p>
                    <p class="mt-auto pt-2 font-bold text-maroon"><?= rupiah($item['price']) ?></p>
                    <p class="text-xs text-ink/50">Stok <?= e($item['stock']) ?></p>
                    <?php if ($item['stock'] > 0): ?>
                        <form method="post" action="<?= url('/keranjang/tambah/' . $item['id']) ?>" class="mt-2">
                            <?= csrf_field() ?>
                            <button class="btn-primary btn-small w-full">+ Keranjang</button>
                        </form>
                    <?php else: ?>
                        <p class="mt-2 text-center text-xs text-cherry">Stok habis</p>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php elseif (!$items): ?>
    <p class="card mt-4 p-8 text-center text-ink/60">Barang tidak ditemukan.</p>
<?php else: ?>
    <!-- Mobile first: kartu di layar kecil, baris tabel mulai ukuran md -->
    <div class="mt-4 md:overflow-hidden md:rounded-2xl md:border md:border-silver md:bg-white">
        <table class="block w-full text-sm md:table">
            <thead class="hidden bg-maroon text-left text-white md:table-header-group">
                <tr>
                    <th class="px-4 py-3">No</th>
                    <th class="px-4 py-3">Kode</th>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3 text-right">Harga</th>
                    <th class="px-4 py-3 text-right">Stok</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="block space-y-3 md:table-row-group">
            <?php foreach ($items as $i => $item): ?>
                <tr class="card block p-4 md:table-row md:rounded-none md:border-0 md:border-t md:shadow-none">
                    <td class="hidden px-4 py-3 md:table-cell"><?= $offset + $i + 1 ?></td>
                    <td class="cell" data-label="Kode"><?= e($item['code']) ?></td>
                    <td class="cell font-semibold" data-label="Nama"><?= e($item['name']) ?></td>
                    <td class="cell" data-label="Kategori"><span class="rounded-full bg-blush px-2.5 py-0.5 text-xs text-maroon"><?= e($item['category']) ?></span></td>
                    <td class="cell whitespace-nowrap md:text-right" data-label="Harga"><?= rupiah($item['price']) ?></td>
                    <td class="cell md:text-right" data-label="Stok"><?= e($item['stock']) ?></td>
                    <?php if (Auth::isAdmin()): ?>
                        <td class="block pt-3 md:table-cell md:px-4 md:py-3">
                            <div class="flex gap-2">
                                <a href="<?= url('/barang/ubah/' . $item['id']) ?>" class="btn-secondary btn-small">Ubah</a>
                                <form method="post" action="<?= url('/barang/hapus/' . $item['id']) ?>" onsubmit="return confirm('Hapus barang ini?')">
                                    <?= csrf_field() ?>
                                    <button class="btn-primary btn-small">Hapus</button>
                                </form>
                            </div>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php if ($pages > 1): ?>
    <?php $link = fn (int $p): string => url('/barang') . '?' . http_build_query(['q' => $keyword, 'kategori' => $category, 'page' => $p]); ?>
    <nav class="mt-5 flex flex-wrap justify-center gap-2" aria-label="Halaman">
        <?php if ($page > 1): ?>
            <a class="page" href="<?= e($link($page - 1)) ?>">‹ Sebelumnya</a>
        <?php endif; ?>
        <?php for ($p = 1; $p <= $pages; $p++): ?>
            <a class="page <?= $p === $page ? 'page-active' : '' ?>" href="<?= e($link($p)) ?>" <?= $p === $page ? 'aria-current="page"' : '' ?>><?= $p ?></a>
        <?php endfor; ?>
        <?php if ($page < $pages): ?>
            <a class="page" href="<?= e($link($page + 1)) ?>">Berikutnya ›</a>
        <?php endif; ?>
    </nav>
<?php endif; ?>
