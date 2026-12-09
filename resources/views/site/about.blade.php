<x-site.page title="Hakkımızda" description="Kapı açma, kilit değişimi ve acil çilingir desteği için servis yaklaşımımız.">
    <div class="prose-site">
        @if(config('site.demo'))<p class="region-note">İşletme bilgileri henüz tanımlanmadı. Bu sayfa taslak içeriği gösterir.</p>@endif
        @if($text = app(\App\Support\SiteContent::class)->get('about'))
            <p class="whitespace-pre-line">{{ $text }}</p>
        @else
            <h2>Servis süreci</h2>
        <p>İlk görüşmede konumunuzu, kapı türünü ve karşılaştığınız sorunu paylaşabilirsiniz. Ekip uygunluğu ve servis kapsamı bu bilgilere göre değerlendirilir.</p>
        <p>Kapı açma işlemlerinde erişim yetkisi doğrulanır. Kilit veya göbek değişiminde parça uyumu ve işçilik kapsamı işlem öncesinde görüşülür.</p>
        @endif
        <a class="text-link" href="{{ route('site.services') }}">Hizmetleri İncele <x-site.icon name="arrow" :size="18" /></a>
    </div>
</x-site.page>
