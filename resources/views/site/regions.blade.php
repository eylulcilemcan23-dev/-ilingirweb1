@php
    $regionNames = \App\Models\ServiceRegion::visibleOnSite()->pluck('district')->unique()->take(6)->implode(', ');
    $description = $regionNames
        ? "Mobil çilingir servisimizin ulaştığı bölgeler: {$regionNames}. Kapı açma ve kilit değişimi için servis talebi oluşturun."
        : 'Mobil çilingir servis kapsamını ve bulunduğunuz bölge için iletişim seçeneklerini inceleyin.';
@endphp
<x-site.page title="Hizmet Bölgeleri" :description="$description">
    <p class="mb-6">Fiziksel bir dükkânımız yoktur; ekibimiz aşağıdaki bölgelerde bulunduğunuz adrese gelir. Varış süresi ve ekip uygunluğu görüşme sırasında netleşir.</p>
    <x-site.regions />
    @if (($services = \App\Models\Service::visibleOnSite()->get(['slug', 'title']))->isNotEmpty())
        <h2 class="mt-10 mb-3 text-xl font-bold">Bu bölgelerde verilen hizmetler</h2>
        <ul class="flex flex-wrap gap-2">
            @foreach ($services as $item)
                <li><a class="text-link" href="{{ route('site.service', $item->slug) }}">{{ $item->title }}</a></li>
            @endforeach
        </ul>
    @endif
    <p class="follow-link"><a class="text-link" href="{{ route('site.contact') }}#servis-talebi">Konum Paylaşımı <x-site.icon name="arrow" :size="18" /></a></p>
</x-site.page>
