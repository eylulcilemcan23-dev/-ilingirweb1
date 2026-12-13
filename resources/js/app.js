const toggle = document.querySelector('.menu-toggle');
const menu = document.querySelector('#site-nav');

if (toggle && menu) {
    const mobile = window.matchMedia('(max-width: 960px)');
    const setMenu = (open) => {
        toggle.setAttribute('aria-expanded', String(open));
        menu.hidden = mobile.matches && !open;
        menu.classList.toggle('is-open', open);
    };
    const syncMenu = () => {
        toggle.hidden = !mobile.matches;
        setMenu(false);
    };

    syncMenu();
    mobile.addEventListener('change', syncMenu);
    toggle.addEventListener('click', () => setMenu(toggle.getAttribute('aria-expanded') === 'false'));
    menu.closest('header').addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
            setMenu(false);
            toggle.focus();
        }
    });
}

for (const button of document.querySelectorAll('[data-location]')) {
    const controls = button.closest('.location-controls');
    const status = controls.querySelector('[data-location-status]');
    const map = controls.querySelector('[data-map]');
    const copy = controls.querySelector('[data-copy]');
    const latitude = controls.querySelector('[data-latitude]');
    const longitude = controls.querySelector('[data-longitude]');
    const remove = controls.querySelector('[data-remove-location]');

    remove.addEventListener('click', () => {
        latitude.value = longitude.value = '';
        map.hidden = copy.hidden = remove.hidden = true;
        status.textContent = 'Konum talebe eklenmeyecek.';
    });

    button.addEventListener('click', () => {
        map.hidden = true;
        copy.hidden = true;
        if (!window.isSecureContext || !navigator.geolocation) {
            status.textContent = 'Konum erişimi bu tarayıcıda kullanılamıyor. Adresinizi açıklama alanına yazabilirsiniz.';
            return;
        }

        button.disabled = true;
        status.textContent = 'Tarayıcınızdan konum izni bekleniyor…';
        navigator.geolocation.getCurrentPosition(({ coords }) => {
            latitude.value = coords.latitude.toFixed(6);
            longitude.value = coords.longitude.toFixed(6);
            map.href = 'https://www.google.com/maps/search/?api=1&query=' +
                encodeURIComponent(latitude.value + ',' + longitude.value);
            remove.hidden = false;
            map.hidden = false;
            copy.hidden = !navigator.clipboard;
            button.disabled = false;
            status.textContent = 'Konum talebe eklendi. İsterseniz kaldırabilirsiniz.';
        }, () => {
            button.disabled = false;
            status.textContent = 'Konum alınamadı. İzinleri kontrol edin veya adresinizi açıklama alanına yazın.';
        }, { timeout: 10000 });
    });

    copy.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(map.href);
            status.textContent = 'Konum bağlantısı kopyalandı.';
        } catch {
            status.textContent = 'Bağlantı kopyalanamadı. Harita bağlantısını doğrudan açabilirsiniz.';
        }
    });
}

document.querySelector('#servis-hatalari')?.focus();

for (const form of document.querySelectorAll('[data-request-form]')) {
    const submit = form.querySelector('button[type="submit"]');
    form.addEventListener('submit', () => {
        submit.disabled = true;
    });
    window.addEventListener('pageshow', () => {
        submit.disabled = false;
    });
}

const consent = document.querySelector('[data-analytics]');
if (consent) {
    const id = consent.dataset.analytics;
    const key = 'cilingirweb-analytics-consent';
    const load = () => {
        window.dataLayer = window.dataLayer || [];
        window.gtag = function gtag() { window.dataLayer.push(arguments); };
        window.gtag('js', new Date());
        window.gtag('config', id, { anonymize_ip: true });
        const script = document.createElement('script');
        script.async = true;
        script.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(id);
        document.head.append(script);
    };
    let choice = null;
    try { choice = localStorage.getItem(key); } catch { /* depolama kapalı */ }
    if (choice === 'granted') {
        load();
    } else if (choice !== 'denied') {
        consent.hidden = false;
    }
    consent.addEventListener('click', (event) => {
        const value = event.target.closest('[data-consent]')?.dataset.consent;
        if (!value) return;
        try { localStorage.setItem(key, value); } catch { /* depolama kapalı */ }
        consent.hidden = true;
        if (value === 'granted') load();
    });
}

// Kaydırınca beliren bölümler ve sayaçlar (animasyon azaltma tercihine saygı duyar)
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
if (!reduceMotion && 'IntersectionObserver' in window) {
    const targets = document.querySelectorAll([
        'main .section-head', '.service-card', '.cta-band .cta-row', '.why-grid > div', '.steps-grid li', '.region-list li',
        '.request-panel', '.faq details', '.faq h2', 'main blockquote', '.channel-list li', '.prose-site', '.sub-hero h1', '.sub-hero p',
    ].join(','));
    const observer = new IntersectionObserver((entries) => {
        for (const entry of entries) {
            if (entry.isIntersecting) {
                const el = entry.target;
                el.classList.add('is-in');
                observer.unobserve(el);
                setTimeout(() => { el.classList.remove('reveal', 'is-in'); el.style.removeProperty('--reveal-delay'); }, 1500);
            }
        }
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

    for (const el of targets) {
        if (el.getBoundingClientRect().top < window.innerHeight) continue; // ilk ekranda görünenler beklemesin
        const index = [...el.parentElement.children].indexOf(el);
        el.style.setProperty('--reveal-delay', `${Math.min(index, 6) * 90}ms`);
        el.classList.add('reveal');
        observer.observe(el);
    }

    for (const dd of document.querySelectorAll('.hero-stats dd')) {
        const match = dd.textContent.trim().match(/^(\d+)(.*)$/);
        if (!match) continue;
        const end = Number(match[1]);
        const suffix = match[2];
        const start = performance.now() + 450;
        const duration = 1400;
        dd.textContent = `0${suffix}`;
        const tick = (now) => {
            const t = Math.min(Math.max((now - start) / duration, 0), 1);
            dd.textContent = `${Math.round(end * (1 - Math.pow(1 - t, 3)))}${suffix}`;
            if (t < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    }
}

// Kopyala düğmeleri: https olmayan yerel adreslerde de çalışan yedekli kopyalama
const copyText = async (text) => {
    if (navigator.clipboard && window.isSecureContext) {
        try { await navigator.clipboard.writeText(text); return true; } catch { /* yedek yönteme geç */ }
    }
    const area = Object.assign(document.createElement('textarea'), { value: text, readOnly: true });
    area.style.cssText = 'position:fixed;top:0;left:0;opacity:0;';
    document.body.appendChild(area);
    area.select();
    area.setSelectionRange(0, text.length);
    let ok = false;
    try { ok = document.execCommand('copy'); } catch { ok = false; }
    area.remove();
    return ok;
};
for (const button of document.querySelectorAll('[data-copy-text]')) {
    const label = button.querySelector('span');
    button.addEventListener('click', async () => {
        const ok = await copyText(button.dataset.copyText);
        label.textContent = ok ? 'Kopyalandı' : 'Kodu seçip kopyalayın';
        button.classList.toggle('is-copied', ok);
        setTimeout(() => { label.textContent = 'Kopyala'; button.classList.remove('is-copied'); }, 2200);
    });
}

// Ana sayfa slaytı: 4 sn'de bir değişir, fare üstündeyken veya dokunulunca durur
document.querySelectorAll('[data-slider]').forEach((slider) => {
    const imgs = [...slider.querySelectorAll('img')];
    const dots = [...slider.querySelectorAll('.slider-dots button')];
    if (imgs.length < 2) return;
    let i = 0, paused = false;
    const show = (n) => {
        i = (n + imgs.length) % imgs.length;
        imgs.forEach((im, k) => im.classList.toggle('is-active', k === i));
        dots.forEach((d, k) => d.classList.toggle('is-active', k === i));
    };
    dots.forEach((d, k) => d.addEventListener('click', () => show(k)));
    slider.addEventListener('mouseenter', () => { paused = true; });
    slider.addEventListener('mouseleave', () => { paused = false; });
    let x0 = null;
    slider.addEventListener('touchstart', (e) => { x0 = e.touches[0].clientX; paused = true; }, { passive: true });
    slider.addEventListener('touchend', (e) => {
        const dx = e.changedTouches[0].clientX - (x0 ?? 0);
        if (Math.abs(dx) > 40) show(i + (dx < 0 ? 1 : -1));
        setTimeout(() => { paused = false; }, 3000);
    });
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    setInterval(() => { if (!paused && !document.hidden) show(i + 1); }, 4000);
});

// Yukarı çık butonu ve kayarken menü gölgesi
(() => {
    const top = document.querySelector('[data-to-top]');
    const header = document.querySelector('.site-header');
    const onScroll = () => {
        const y = window.scrollY;
        top?.classList.toggle('is-visible', y > 700);
        header?.classList.toggle('is-scrolled', y > 10);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
    top?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' }));
})();

// Hizmet kartlarında 3D eğilme (yalnızca fare olan cihazlarda)
if (window.matchMedia('(hover: hover) and (pointer: fine)').matches && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    document.querySelectorAll('.service-card').forEach((card) => {
        card.classList.add('tilt');
        card.addEventListener('pointermove', (e) => {
            const r = card.getBoundingClientRect();
            const x = (e.clientX - r.left) / r.width;
            const y = (e.clientY - r.top) / r.height;
            card.style.transform = `perspective(800px) rotateX(${(0.5 - y) * 8}deg) rotateY(${(x - 0.5) * 10}deg) translateY(-4px)`;
            card.style.setProperty('--mx', `${x * 100}%`);
            card.style.setProperty('--my', `${y * 100}%`);
        });
        card.addEventListener('pointerleave', () => { card.style.transform = ''; });
    });
}

// WhatsApp balonu: 20 sn sonra bir kez, kapatılırsa bir daha çıkmaz
(() => {
    const bubble = document.querySelector('[data-wa-bubble]');
    if (!bubble) return;
    let dismissed = false;
    try { dismissed = localStorage.getItem('wa-bubble-closed') === '1'; } catch { /* yok say */ }
    if (dismissed) return;
    const close = () => { bubble.hidden = true; try { localStorage.setItem('wa-bubble-closed', '1'); } catch { /* yok say */ } };
    bubble.querySelector('[data-wa-close]')?.addEventListener('click', close);
    bubble.querySelector('a')?.addEventListener('click', close);
    setTimeout(() => { if (!document.hidden) bubble.hidden = false; }, 20000);
})();
