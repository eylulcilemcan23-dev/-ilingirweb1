<x-site.layout title="7/24 Acil Çilingir Hizmeti" description="Kapı açma, kilit değiştirme, kilit göbeği değiştirme ve acil çilingir hizmetleri.">
    <section class="hero">
        <div class="shell hero-grid">
            <div class="hero-copy">
                @if(config('site.demo'))<span class="hero-label"><span></span> Demo site</span>@endif
                <h1>7/24 Acil<br><em>Çilingir Hizmeti</em></h1>
                <p>Kapıda kaldığınızda ya da kilidinizi yenilemek istediğinizde ihtiyacınıza uygun çilingir desteği.</p>
                <x-site.actions />
                <div class="hero-note"><x-site.icon name="shield" :size="17" /> @if(config('site.demo')) İletişim bilgileri henüz tanımlanmadı. @else İşlem öncesi kapsam ve ücret bilgisi. @endif</div>
            </div>
            <figure class="hero-image">
                <img src="{{ asset('images/door.webp') }}" alt="Lacivert ahşap kapıda pirinç kapı kolu ve kilit" width="1200" height="800" fetchpriority="high">
            </figure>
        </div>
    </section>
    <section class="section shell" aria-labelledby="services-title">
        <div class="section-head">
            <div><h2 id="services-title">Çilingir Hizmetlerimiz</h2><p>Kapınız ve kilidiniz için ihtiyacınıza uygun hizmeti inceleyin.</p></div>
            <a class="text-link" href="{{ route('site.services') }}">Tüm Hizmetler <x-site.icon name="arrow" :size="18" /></a>
        </div>
        <div class="service-grid">
            @forelse ($services as $service)
                <x-site.service-card :$service />
            @empty
                <p>Hizmet bilgileri henüz yayınlanmadı.</p>
            @endforelse
        </div>
    </section>
    <section class="section why" aria-labelledby="why-title">
        <div class="shell">
            <div class="section-head"><div><h2 id="why-title">Neden bizi tercih etmelisiniz?</h2><p>Servis görüşmesinden işlem sonuna kadar neler bekleyebilirsiniz?</p></div></div>
            <div class="why-grid">
                <div><x-site.icon name="clock" :size="28" /><h3>7/24 iletişim</h3><p>Acil durumunuz ve bulunduğunuz bölgeye göre ekip uygunluğu görüşmede belirlenir.</p></div>
                <div><x-site.icon name="shield" :size="28" /><h3>Yetki kontrolü</h3><p>Kapı açılmadan önce adrese erişim yetkisi doğrulanır.</p></div>
                <div><x-site.icon name="check" :size="28" /><h3>İşlem öncesi bilgi</h3><p>Yöntemi, gereken parçaları ve ücreti işlemden önce teyit edebilirsiniz.</p></div>
            </div>
        </div>
    </section>
    <section class="section shell" aria-labelledby="regions-title">
        <div class="section-head"><h2 id="regions-title">Hizmet verilen bölgeler</h2><a class="text-link" href="{{ route('site.regions') }}">Bölgeleri İncele <x-site.icon name="arrow" :size="18" /></a></div>
        <x-site.regions />
    </section>
    <div class="section shell request-wrap"><x-site.request :$services /></div>
    <section class="section shell faq" aria-labelledby="faq-title">
        <h2 id="faq-title">Sıkça sorulan sorular</h2>
        <div>
            @foreach (config('site.questions') as $question => $answer)
                <details><summary>{{ $question }} <x-site.icon name="plus" :size="19" /></summary><p>{{ $answer }}</p></details>
            @endforeach
        </div>
    </section>
    <section class="section reviews" aria-labelledby="reviews-title"><div class="shell"><h2 id="reviews-title">Müşteri yorumları</h2><p>Henüz yayınlanmış müşteri yorumu bulunmuyor.</p></div></section>
</x-site.layout>
