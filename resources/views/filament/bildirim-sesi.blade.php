{{-- Yeni veritabanı bildirimi geldiğinde (okunmamış sayısı artınca) kısa bir uyarı sesi çalar. --}}
<script>
    (() => {
        if (window.__bildirimSesi) return;
        window.__bildirimSesi = true;
        const AC = window.AudioContext || window.webkitAudioContext;
        if (!AC) return;
        const ctx = new AC();
        const unlock = () => { if (ctx.state === 'suspended') ctx.resume(); };
        ['pointerdown', 'keydown', 'touchstart'].forEach((e) => document.addEventListener(e, unlock, { passive: true }));

        const ding = () => {
            unlock();
            const now = ctx.currentTime;
            [[880, 0], [1320, 0.18]].forEach(([freq, delay]) => {
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.type = 'sine';
                osc.frequency.value = freq;
                gain.gain.setValueAtTime(0.0001, now + delay);
                gain.gain.exponentialRampToValueAtTime(0.35, now + delay + 0.02);
                gain.gain.exponentialRampToValueAtTime(0.0001, now + delay + 0.45);
                osc.connect(gain).connect(ctx.destination);
                osc.start(now + delay);
                osc.stop(now + delay + 0.5);
            });
        };

        const count = () => {
            const btn = document.querySelector('.fi-topbar-database-notifications-btn, .fi-sidebar-database-notifications-btn');
            if (!btn) return null;
            const badge = btn.querySelector('.fi-badge, [class*="badge"]');
            const n = parseInt((badge?.textContent || '').replace(/\D/g, ''), 10);
            return Number.isNaN(n) ? 0 : n;
        };

        let last = null;
        setInterval(() => {
            const n = count();
            if (n === null) return;
            if (last !== null && n > last) ding();
            last = n;
        }, 1500);
    })();
</script>
