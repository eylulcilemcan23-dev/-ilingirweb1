@props(['title' => null, 'seo' => [], 'schema' => null, 'description' => 'Ev kapısı açma, kilit ve göbek değişimi için çilingir servis bilgileri.'])
@php
    $content = app(\App\Support\SiteContent::class);
    $page = str_replace('site.', '', request()->route()?->getName() ?? '');
    $seo = array_filter($seo) + ($content->get('seo.'.$page, []) ?? []);
    $title = $seo['title'] ?? $title;
    $description = $seo['description'] ?? $description;
    $shareImage = \App\Support\SiteImage::url($seo['image'] ?? null) ?? asset('images/door.webp');
    $name = app(\App\Support\SiteContent::class)->get('name');
    $nav = ['site.home' => 'Ana Sayfa', 'site.services' => 'Hizmetler', 'site.regions' => 'Hizmet Bölgeleri', 'site.about' => 'Hakkımızda', 'site.contact' => 'İletişim'];
    $navy = preg_match('/^#[a-f\d]{6}$/iD', app(\App\Support\SiteContent::class)->get('navy')) ? app(\App\Support\SiteContent::class)->get('navy') : '#0b1424';
    $gold = preg_match('/^#[a-f\d]{6}$/iD', app(\App\Support\SiteContent::class)->get('gold')) ? app(\App\Support\SiteContent::class)->get('gold') : '#e7b760';
    $pageTitle = ($title ? $title.' | ' : '').$name;
    $description = \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/u', ' ', (string) $description)), 160, '…');
    $indexable = app(\App\Support\LaunchReadiness::class)->isIndexable();
    $canonical = url()->current();
    $structured = app(\App\Support\StructuredData::class);
    $schemas = array_values(array_filter([$structured->business(), $schema]));
    $verification = (string) $content->get('google_site_verification', config('site.google_site_verification'));
    $analyticsId = (string) $content->get('google_analytics_id', config('site.google_analytics_id'));
    $analyticsId = ! config('site.demo') && preg_match('/^G-[A-Z0-9]{4,15}$/D', $analyticsId) ? $analyticsId : null;
@endphp
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <script>document.documentElement.classList.add('js')</script>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $description }}">
    <meta name="theme-color" content="{{ $navy }}">
    <meta name="robots" content="{{ $indexable ? 'index, follow, max-image-preview:large' : 'noindex, nofollow' }}">
    @if (preg_match('/^[A-Za-z0-9_-]{10,100}$/D', $verification))
        <meta name="google-site-verification" content="{{ $verification }}">
    @endif
    <meta property="og:type" content="website">
    <meta property="og:locale" content="tr_TR">
    <meta property="og:site_name" content="{{ $name }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ $shareImage }}">
    <meta name="twitter:card" content="summary_large_image">
    @if($favicon = \App\Support\SiteImage::url($content->get('favicon')))
        <link rel="icon" href="{{ $favicon }}">
    @endif
    <link rel="canonical" href="{{ $canonical }}">
    <title>{{ $pageTitle }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @foreach ($schemas as $data)
        <script type="application/ld+json">{!! \App\Support\StructuredData::encode($data) !!}</script>
    @endforeach
</head>
<body style="--navy:{{ $navy }};--gold:{{ $gold }}">
    @if($content->get('fx_intro', true))
        {{-- Anahtar deliği açılış animasyonu: oturumda bir kez, JS yoksa veya hareket azaltılmışsa hiç çıkmaz --}}
        <script>
            (function () {
                try {
                    if (sessionStorage.getItem('intro-seen') || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                    sessionStorage.setItem('intro-seen', '1');
                } catch (e) { return; }
                document.documentElement.classList.add('intro-on');
                document.write('<div class="site-intro" aria-hidden="true"><div class="intro-half intro-left"></div><div class="intro-half intro-right"></div><div class="intro-lock"><svg viewBox="0 0 64 64" width="88" height="88"><circle cx="32" cy="32" r="29" fill="none" stroke="currentColor" stroke-width="2.5"/><circle cx="32" cy="26" r="7" fill="currentColor"/><path d="M28 30h8l2.5 16h-13z" fill="currentColor"/></svg><span class="intro-glow"></span></div></div>');
                setTimeout(function () { document.documentElement.classList.add('intro-open'); }, 900);
                setTimeout(function () { document.documentElement.classList.remove('intro-on', 'intro-open'); var el = document.querySelector('.site-intro'); if (el) el.remove(); }, 1800);
            })();
        </script>
    @endif
    @if(($content->get('maintenance')) && auth()->user()?->is_admin)<div class="maintenance-banner">Bakım modu açık: ziyaretçiler bakım sayfasını görüyor. Siz yönetici olduğunuz için siteyi normal görüyorsunuz. <a href="{{ url('/admin/site-ayarlari') }}" style="text-decoration:underline">Kapatmak için tıklayın</a></div>@endif
    <a class="skip-link" href="#icerik">İçeriğe geç</a>
    @php($phoneRaw = (string) $content->get('phone'))
    @php($phoneDigits = preg_replace('/[^0-9]/', '', $phoneRaw))
    @php($phoneShown = preg_match('/^90(\d{3})(\d{3})(\d{2})(\d{2})$/', $phoneDigits, $m) ? "0{$m[1]} {$m[2]} {$m[3]} {$m[4]}" : $phoneRaw)
    @php($waDigits = preg_replace('/[^0-9]/', '', (string) $content->get('whatsapp')))
    <header class="site-header">
        <div class="shell header-row">
            <x-site.brand />
            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-nav" hidden>
                <x-site.icon name="menu" /> Menü
            </button>
            <nav id="site-nav" class="main-nav" aria-label="Ana menü">
                @foreach ($nav as $route => $label)
                    @php($active = request()->routeIs($route) || ($route === 'site.services' && request()->routeIs('site.service')))
                    <a href="{{ route($route) }}" @if($active) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </nav>
            @if($phoneDigits)
                <a class="button header-cta" href="tel:+{{ $phoneDigits }}"><x-site.icon name="phone" :size="18" /> {{ $phoneShown }}</a>
            @else
                <a class="button header-cta" href="{{ route('site.contact') }}#servis-talebi">Servis Talebi <x-site.icon name="arrow" :size="17" /></a>
            @endif
        </div>
    </header>
    <main id="icerik" tabindex="-1">{{ $slot }}</main>
    <footer class="site-footer">
        <div class="shell footer-grid">
            <div class="footer-intro">
                <x-site.brand />
                <p>{{ $content->get('footer', 'Ev kapısı, kilit değişimi ve acil çilingir hizmetleri.') }}</p>
            </div>
            <nav aria-label="Alt bilgi menüsü">
                <h2>Sayfalar</h2>
                <ul>
                    <li><a href="{{ route('site.services') }}">Hizmetler</a></li>
                    <li><a href="{{ route('site.regions') }}">Hizmet Bölgeleri</a></li>
                    <li><a href="{{ route('site.about') }}">Hakkımızda</a></li>
                    <li><a href="{{ route('site.tracking') }}">Talep Takip</a></li>
                </ul>
            </nav>
            <div class="footer-contact">
                <h2>İletişim</h2>
                <a href="{{ route('site.contact') }}#servis-talebi" class="footer-request">
                    <span class="footer-icon"><x-site.icon name="pin" :size="19" /></span>
                    <span>Servis Talebi</span>
                    <x-site.icon name="arrow" :size="17" />
                </a>
                @foreach(['phone', 'phone2'] as $phoneKey)
                    @if($footerPhone = \App\Support\PhoneFormat::digits($content->get($phoneKey)))
                        <a class="footer-channel footer-phone" href="tel:+{{ $footerPhone }}"><x-site.icon name="phone" :size="16" /> {{ \App\Support\PhoneFormat::display($footerPhone) }}</a>
                    @endif
                @endforeach
                <a class="footer-channel" href="{{ route('site.contact') }}#kanallar">İletişim kanalları</a>
                @if($hours = $content->get('hours'))<p>{{ $hours }}</p>@endif
                @foreach ($content->get('socials', []) as $social)
                    @if (preg_match('~^https://~i', $social['url']))
                        <a class="footer-channel" href="{{ $social['url'] }}">{{ $social['label'] }}</a>
                    @endif
                @endforeach
            </div>
        </div>
        <div class="shell">
            <div class="footer-end">
                <span>© {{ now()->year }} {{ $name }}</span>
                @if(config('site.demo'))<span>Demo site · Hizmet ve bölge bilgileri örnektir.</span>@endif
                <a href="{{ route('site.privacy') }}">Gizlilik ve KVKK</a>
            </div>
        </div>
    </footer>
    <x-site.actions mobile />
    @if($phoneDigits || $waDigits)
        @if($waDigits && $content->get('fx_wa_bubble', true))
            <div class="wa-bubble" data-wa-bubble hidden>
                <button type="button" class="wa-bubble-close" aria-label="Kapat" data-wa-close>×</button>
                <a href="https://wa.me/{{ $waDigits }}?text={{ rawurlencode((string) $content->get('whatsapp_message', 'Merhaba, çilingir hizmeti için yazıyorum.')) }}" target="_blank" rel="noopener noreferrer">
                    <strong>{{ $content->get('wa_bubble_text', 'Kapıda mı kaldınız? 👋') }}</strong>
                    <span>WhatsApp'tan hemen yazın, hızlıca dönelim.</span>
                </a>
            </div>
        @endif
        <div class="float-actions" role="region" aria-label="Hızlı iletişim düğmeleri">
            @if($phoneDigits)<a class="float-call" href="tel:+{{ $phoneDigits }}" aria-label="Telefonla ara"><x-site.icon name="phone" :size="24" /></a>@endif
            @if($waDigits)<a class="float-wa" href="https://wa.me/{{ $waDigits }}{{ ($waText = (string) app(\App\Support\SiteContent::class)->get('whatsapp_message', 'Merhaba, çilingir hizmeti için yazıyorum.')) !== '' ? '?text='.rawurlencode($waText) : '' }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp ile yaz"><x-site.icon name="chat" :size="24" /></a>@endif
        </div>
    @endif
    @if ($analyticsId)
        <div class="consent-bar" data-analytics="{{ $analyticsId }}" role="region" aria-label="Çerez tercihi" hidden>
            <p>Ziyaret istatistikleri için Google Analytics çerezlerini yalnızca onay verirseniz kullanırız. <a href="{{ route('site.privacy') }}">Ayrıntılar</a></p>
            <div><button type="button" class="button button-gold" data-consent="granted">Kabul Et</button><button type="button" class="button button-light" data-consent="denied">Reddet</button></div>
        </div>
    @endif
    <button type="button" class="to-top" aria-label="Sayfanın başına dön" data-to-top><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19V5M5 12l7-7 7 7"/></svg></button>
</body>
</html>
