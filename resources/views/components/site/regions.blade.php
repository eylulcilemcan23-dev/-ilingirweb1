@if (config('site.demo'))
    <p class="region-note">Örnek hizmet bölgeleri · Gerçek servis kapsamı henüz tanımlanmadı.</p>
    <ul class="region-list">
        @foreach (config('site.regions') as $district => $side)
            <li><x-site.icon name="pin" /><span><strong>{{ $district }}</strong><small>{{ $side }}</small></span></li>
        @endforeach
    </ul>
@else
    <p>Güncel servis kapsamını iletişim sayfasından teyit edebilirsiniz.</p>
@endif
