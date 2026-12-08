<x-site.page :title="$service->title" :description="$service->summary" :seo="['title' => $service->seo_title, 'description' => $service->seo_description, 'image' => $service->seo_image]">
    <article class="prose-site">
        @if($service->is_demo)<p class="region-note">Bu hizmet açıklaması örnek içeriktir.</p>@endif
        <h2>İşlem nasıl ilerler?</h2>
        @if($image = \App\Support\SiteImage::url($service->image))
            <img class="mb-4 rounded-xl" src="{{ $image }}" alt="" width="600" height="400">
        @endif
        <p class="whitespace-pre-line">{{ $service->description }}</p>
        @if($service->price)<p>{{ $service->price }}</p>@endif
        <a class="button button-gold" href="{{ route('site.contact') }}#servis-talebi">Servis Talebi <x-site.icon name="arrow" :size="18" /></a>
        <p><a class="text-link" href="{{ route('site.services') }}">Tüm Hizmetleri Gör</a></p>
    </article>
</x-site.page>
