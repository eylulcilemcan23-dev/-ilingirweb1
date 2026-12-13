@php($regions = \App\Models\ServiceRegion::visibleOnSite()->get())
@if ($regions->contains('is_demo', true))
    <p class="region-note">Örnek hizmet bölgeleri · Gerçek servis kapsamı henüz tanımlanmadı.</p>
@endif
@if ($regions->isNotEmpty())
    <ul class="region-list">
        @foreach ($regions as $region)
            @if($url = $region->pageUrl())
                <li class="has-page"><a href="{{ $url }}"><x-site.icon name="pin" /><span><strong>{{ $region->district }}</strong><small>{{ $region->province }} · Bölge sayfası</small></span></a></li>
            @else
                <li><x-site.icon name="pin" /><span><strong>{{ $region->district }}</strong><small>{{ $region->province }}@if($region->neighborhood) · {{ $region->neighborhood }}@endif</small></span></li>
            @endif
        @endforeach
    </ul>
@else
    <p>Güncel servis kapsamını iletişim sayfasından teyit edebilirsiniz.</p>
@endif
