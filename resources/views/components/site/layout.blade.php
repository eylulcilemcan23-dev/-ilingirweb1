@props(['title' => null, 'seo' => [], 'description' => 'Ev kapısı açma, kilit ve göbek değişimi için çilingir servis bilgileri.'])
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
@endphp
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $description }}">
    <meta name="theme-color" content="{{ $navy }}">
    @if (config('site.demo') || ! $content->get('indexable', true)) <meta name="robots" content="noindex, nofollow"> @endif
    <meta property="og:type" content="website">
    <meta property="og:locale" content="tr_TR">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $shareImage }}">
    @if($favicon = \App\Support\SiteImage::url($content->get('favicon')))
        <link rel="icon" href="{{ $favicon }}">
    @endif
    <link rel="canonical" href="{{ url()->current() }}">
    <title>{{ $pageTitle }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="--navy:{{ $navy }};--gold:{{ $gold }}">
    <a class="skip-link" href="#icerik">İçeriğe geç</a>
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
            <a class="button header-cta" href="{{ route('site.contact') }}#servis-talebi">Servis Talebi <x-site.icon name="arrow" :size="17" /></a>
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
                </ul>
            </nav>
            <div class="footer-contact">
                <h2>İletişim</h2>
                <a href="{{ route('site.contact') }}#servis-talebi" class="footer-request">
                    <span class="footer-icon"><x-site.icon name="pin" :size="19" /></span>
                    <span>Servis Talebi</span>
                    <x-site.icon name="arrow" :size="17" />
                </a>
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
</body>
</html>
