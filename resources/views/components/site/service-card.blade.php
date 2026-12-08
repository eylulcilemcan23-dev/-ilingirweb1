@props(['service'])
<article class="service-card">
    <span class="icon-box"><x-site.icon :name="$service->icon" :size="24" /></span>
    <h3>{{ $service->title }}</h3>
    <p>{{ $service->summary }}</p>
    <a href="{{ route('site.service', $service->slug) }}" aria-label="{{ $service->title }} hakkında detaylı bilgi">Detaylı Bilgi <x-site.icon name="arrow" :size="17" /></a>
</article>
