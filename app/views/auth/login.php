<div class="mx-auto mt-6 max-w-sm overflow-hidden rounded-3xl border border-silver bg-white shadow-lg sm:mt-16">
    <div class="bg-maroon px-6 py-8 text-center text-white">
        <div class="text-4xl">♥</div>
        <h1 class="mt-2 text-2xl font-bold">Cherry Cam</h1>
        <p class="text-sm text-white/80">Sistem Data Barang Toko Kamera</p>
    </div>
    <form method="post" action="<?= url('/login') ?>" class="space-y-4 p-6">
        <?= csrf_field() ?>
        <?php if ($error): ?>
            <p role="alert" class="rounded-lg bg-blush px-3 py-2 text-sm text-cherry"><?= e($error) ?></p>
        <?php endif; ?>
        <label class="block">
            <span class="label">Username</span>
            <input class="field" name="username" value="<?= e($username) ?>" autocomplete="username" required autofocus>
        </label>
        <label class="block">
            <span class="label">Password</span>
            <input class="field" type="password" name="password" autocomplete="current-password" required>
        </label>
        <button class="btn-primary w-full">Masuk</button>
    </form>
</div>
