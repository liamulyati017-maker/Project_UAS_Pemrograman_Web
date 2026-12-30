<div id="notif" role="alert" class="fixed inset-x-4 bottom-4 z-10 mx-auto hidden max-w-sm rounded-2xl bg-maroon p-4 text-white shadow-xl">
    <p id="notif-text" class="font-semibold"></p>
    <div class="mt-3 flex gap-2">
        <a href="<?= url('/pesanan') ?>" class="rounded-lg bg-cream px-3 py-1.5 text-sm font-semibold text-maroon">Lihat pesanan</a>
        <button type="button" class="rounded-lg border border-white/40 px-3 py-1.5 text-sm" onclick="this.closest('#notif').classList.add('hidden')">Tutup</button>
    </div>
</div>
<script>
    // Notifikasi admin: cek pesanan baru setiap 15 detik.
    (() => {
        const key = 'cherrycam-notif';
        let seen = null;
        try { seen = JSON.parse(localStorage.getItem(key)); } catch (e) {}

        const show = (text) => {
            document.getElementById('notif-text').textContent = text;
            document.getElementById('notif').classList.remove('hidden');
        };

        const check = async () => {
            try {
                const response = await fetch('<?= url('/pesanan/cek') ?>', { cache: 'no-store' });
                const data = await response.json();
                const badge = document.getElementById('badge');
                badge.textContent = data.open;
                badge.classList.toggle('hidden', data.open === 0);

                if (!seen && data.open > 0) show('🔔 Ada ' + data.open + ' pesanan yang menunggu.');
                else if (seen && data.last_id > seen.last_id) show('🔔 Ada pesanan baru masuk!');
                else if (seen && data.checking > seen.checking) show('💰 Ada pembayaran yang perlu dikonfirmasi!');
                seen = data;
                try { localStorage.setItem(key, JSON.stringify(data)); } catch (e) {}
            } catch (e) {}
        };

        check();
        setInterval(check, 15000);
    })();
</script>
