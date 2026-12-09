@props(['service'])
@php($image = config('site.service_images')[$service->slug] ?? 'door.webp')
<article class="service-card">
    <div class="service-image">
        <img src="{{ \App\Support\SiteImage::url($service->image) ?? asset('images/'.$image) }}" alt="" width="600" height="400" loading="lazy" decoding="async">
    </div>
    <div class="service-content">
        <span class="icon-box"><x-site.icon :name="$service->icon" :size="22" /></span>
        <h3>{{ $service->title }}</h3>
        <p>{{ $service->summary }}</p>
        @if($service->price)<span class="text-sm font-semibold">{{ $service->price }}</span>@endif
        <a href="{{ route('site.service', $service->slug) }}" aria-label="{{ $service->title }} hakkında detaylı bilgi">Detaylı Bilgi <x-site.icon name="arrow" :size="17" /></a>
    </div>
</article>
