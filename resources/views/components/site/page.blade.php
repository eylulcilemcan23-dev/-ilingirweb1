@props(['title', 'description', 'seo' => [], 'schema' => null])
<x-site.layout :$title :$description :$seo :$schema>
    <section class="sub-hero"><div class="shell"><a href="{{ route('site.home') }}">Ana Sayfa</a><h1>{{ $title }}</h1><p>{{ $description }}</p></div></section>
    <div class="shell section">{{ $slot }}</div>
</x-site.layout>
