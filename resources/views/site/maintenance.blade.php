@php($name = $data['name'] ?? config('site.name'))
@php($phone = $data['phone'] ?? null)
@php($wa = \App\Support\PhoneFormat::digits($data['whatsapp'] ?? $phone ?? ''))
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Bakımdayız | {{ $name }}</title>
    @if (is_file(public_path('build/manifest.json')))
        @vite(['resources/css/app.css'])
    @endif
</head>
<body style="--navy:#0b1424;--gold:#e7b760">
    <main class="maintenance-page">
        <div class="maintenance-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="40" height="40" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 0 0 5.4-5.4l-2.5 2.5-2.4-.6-.6-2.4z"/></svg>
        </div>
        <p class="maintenance-brand">{{ $name }}</p>
        <h1>{{ $data['maintenance_title'] ?? 'Sitemiz kısa bir bakımda' }}</h1>
        <p>{{ $data['maintenance_text'] ?? 'Size daha iyi hizmet verebilmek için çalışıyoruz. Çok yakında geri döneceğiz. Acil durumlarda bize telefonla veya WhatsApp\'tan her zaman ulaşabilirsiniz.' }}</p>
        <div class="maintenance-actions">
            @if($phone)
                <a class="button button-gold" href="tel:+{{ \App\Support\PhoneFormat::digits($phone) }}">Hemen Ara · {{ \App\Support\PhoneFormat::display($phone) }}</a>
            @endif
            @if($wa)
                <a class="button button-outline" href="https://wa.me/{{ $wa }}?text={{ rawurlencode($data['whatsapp_message'] ?? 'Merhaba, çilingir hizmeti için yazıyorum.') }}">WhatsApp</a>
            @endif
        </div>
    </main>
</body>
</html>
