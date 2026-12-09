{{-- Veritabanına bağlı olmayan, bağımsız Türkçe hata sayfası. --}}
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title }} | {{ config('site.name') }}</title>
    @if (is_file(public_path('build/manifest.json')))
        @vite(['resources/css/app.css'])
    @endif
</head>
<body style="--navy:#0b1424;--gold:#e7b760">
    <main class="error-page">
        <span class="error-code">HATA {{ $code }}</span>
        <h1 class="text-3xl font-bold">{{ $title }}</h1>
        <p>{{ $message }}</p>
        <a class="button button-gold" href="{{ url('/') }}">Ana Sayfaya Dön</a>
    </main>
</body>
</html>
