<x-site.page :title="$service->title" :description="$service->summary" :seo="['title' => $service->seo_title, 'description' => $service->seo_description, 'image' => $service->seo_image]" :schema="app(\App\Support\StructuredData::class)->service($service)">
    <article class="prose-site">
        @if($service->is_demo)<p class="region-note">Bu hizmet açıklaması örnek içeriktir.</p>@endif
        <h2>İşlem nasıl ilerler?</h2>
        @if($image = \App\Support\SiteImage::url($service->image))
            <img class="mb-4 rounded-xl" src="{{ $image }}" alt="{{ $service->title }}" width="600" height="400" loading="lazy" decoding="async">
        @endif
        <p class="whitespace-pre-line">{{ $service->description }}</p>
        @if($service->price)<p>{{ $service->price }}</p>@endif
        <a class="button button-gold" href="{{ route('site.contact') }}#servis-talebi">Servis Talebi <x-site.icon name="arrow" :size="18" /></a>
        @php($districts = \App\Models\ServiceRegion::visibleOnSite()->pluck('district')->unique())
        @if ($districts->isNotEmpty())
            <h2>Hizmet verilen bölgeler</h2>
            <p>{{ $service->title }} için mobil ekibimiz {{ $districts->implode(', ') }} bölgelerinde adresinize gelir. <a class="underline" href="{{ route('site.regions') }}">Tüm bölgeler</a></p>
        @endif
        @php($others = \App\Models\Service::visibleOnSite()->whereKeyNot($service->getKey())->get(['slug', 'title']))
        @if ($others->isNotEmpty())
            <h2>Diğer hizmetler</h2>
            <ul>@foreach ($others as $other)<li><a class="underline" href="{{ route('site.service', $other->slug) }}">{{ $other->title }}</a></li>@endforeach</ul>
        @endif
        <p><a class="text-link" href="{{ route('site.services') }}">Tüm Hizmetleri Gör</a></p>
    </article>
</x-site.page>
