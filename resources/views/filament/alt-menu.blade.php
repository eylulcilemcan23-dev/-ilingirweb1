@php
    $menu = [
        ['Panel', '/admin', 'heroicon-o-home'],
        ['Talepler', '/admin/servis-talepleri', 'heroicon-o-inbox-arrow-down'],
        ['Müşteriler', '/admin/musteriler', 'heroicon-o-users'],
        ['Finans', '/admin/finans', 'heroicon-o-banknotes'],
        ['Ayarlar', '/admin/site-ayarlari', 'heroicon-o-cog-6-tooth'],
    ];
@endphp
<nav class="alt-menu" aria-label="Hızlı menü">
    @foreach($menu as [$label, $url, $icon])
        @php($on = $url === '/admin' ? request()->is('admin') : request()->is(ltrim($url, '/').'*'))
        <a href="{{ $url }}" @class(['on' => $on])>
            <x-filament::icon :icon="$icon" style="width:22px;height:22px" />
            <span>{{ $label }}</span>
        </a>
    @endforeach
</nav>
<style>
    .alt-menu{display:none}
    @media(max-width:1023px){
        .alt-menu{display:flex;position:fixed;left:0;right:0;bottom:0;z-index:40;justify-content:space-around;padding:6px 4px calc(6px + env(safe-area-inset-bottom));background:rgba(255,255,255,.94);backdrop-filter:blur(10px);border-top:1px solid rgba(0,0,0,.08)}
        .dark .alt-menu{background:rgba(22,20,18,.94);border-top-color:rgba(255,255,255,.08)}
        .alt-menu a{flex:1;display:flex;flex-direction:column;align-items:center;gap:2px;font-size:10.5px;color:#6b7280;text-decoration:none;padding:4px 0;border-radius:10px}
        .dark .alt-menu a{color:#a8a29e}
        .alt-menu a.on{color:var(--primary-600)}
        .dark .alt-menu a.on{color:var(--primary-400)}
        body.fi-body{padding-bottom:72px}
    }
</style>
