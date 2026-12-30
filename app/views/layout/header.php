<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Aplikasi') ?> · Cherry Cam</title>
    <link rel="stylesheet" href="<?= url('/assets/css/app.css') ?>">
</head>
<body class="flex min-h-screen flex-col bg-cream text-ink antialiased">
<?php if ($user = Auth::user()): ?>
<header class="bg-maroon text-white shadow-md">
    <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-3 px-4 py-3">
        <a href="<?= url('/') ?>" class="text-lg font-bold tracking-wide">♥ Cherry Cam</a>
        <form method="post" action="<?= url('/logout') ?>" class="flex items-center gap-2 sm:order-last">
            <?= csrf_field() ?>
            <span class="rounded-full bg-white/15 px-3 py-1 text-xs font-semibold uppercase"><?= e($user['role']) ?></span>
            <button class="rounded-lg border border-white/40 px-3 py-1.5 text-sm hover:bg-white/10">Keluar</button>
        </form>
        <nav class="flex w-full flex-wrap gap-1 text-sm font-medium sm:w-auto">
            <a class="rounded-lg px-3 py-1.5 hover:bg-white/10" href="<?= url('/') ?>">Beranda</a>
            <a class="rounded-lg px-3 py-1.5 hover:bg-white/10" href="<?= url('/barang') ?>">Data Barang</a>
            <?php if (!Auth::isAdmin()): ?>
                <a class="rounded-lg px-3 py-1.5 hover:bg-white/10" href="<?= url('/keranjang') ?>">🛒 Keranjang<?php if (Cart::count()): ?> <span class="ml-1 rounded-full bg-cream px-2 text-xs font-bold text-maroon"><?= Cart::count() ?></span><?php endif; ?></a>
            <?php endif; ?>
            <a class="rounded-lg px-3 py-1.5 hover:bg-white/10" href="<?= url('/pesanan') ?>">Pesanan <span id="badge" class="ml-1 hidden rounded-full bg-cream px-2 text-xs font-bold text-maroon"></span></a>
        </nav>
    </div>
</header>
<?php endif; ?>
<main class="mx-auto w-full max-w-5xl flex-1 px-4 py-6">
<?php if (!empty($flash)): ?>
    <div role="status" class="mb-4 rounded-xl border border-cherry/30 bg-blush px-4 py-3 text-sm text-maroon">
        <?= e($flash['message']) ?>
    </div>
<?php endif; ?>
