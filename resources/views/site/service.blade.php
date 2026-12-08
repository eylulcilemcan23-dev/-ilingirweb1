<x-site.page :title="$service->title" :description="$service->summary">
    <article class="prose-site">
        @if($service->is_demo)<p class="region-note">Bu hizmet açıklaması örnek içeriktir.</p>@endif
        <h2>İşlem nasıl ilerler?</h2>
        <p>{{ $service->description }}</p>
        <a class="button button-gold" href="{{ route('site.contact') }}#servis-talebi">Servis Talebi <x-site.icon name="arrow" :size="18" /></a>
        <p><a class="text-link" href="{{ route('site.services') }}">Tüm Hizmetleri Gör</a></p>
    </article>
</x-site.page>
