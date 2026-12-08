const toggle = document.querySelector('.menu-toggle');
const menu = document.querySelector('#site-nav');

if (toggle && menu) {
    const mobile = window.matchMedia('(max-width: 960px)');
    const setMenu = (open) => {
        toggle.setAttribute('aria-expanded', String(open));
        menu.hidden = mobile.matches && !open;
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
            map.href = 'https://www.google.com/maps/search/?api=1&query=' +
                encodeURIComponent(coords.latitude.toFixed(6) + ',' + coords.longitude.toFixed(6));
            map.hidden = false;
            copy.hidden = !navigator.clipboard;
            button.disabled = false;
            status.textContent = 'Konum hazır. Haritayı açabilir veya bağlantıyı kopyalayabilirsiniz.';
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
