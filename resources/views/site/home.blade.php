@php($content = app(\App\Support\SiteContent::class))
<x-site.layout title="7/24 Acil Çilingir Hizmeti" description="Kapı açma, kilit değiştirme, kilit göbeği değiştirme ve acil çilingir hizmetleri.">
    <section class="hero">
        <div class="shell hero-grid">
            <div class="hero-copy">
                @if(config('site.demo'))<span class="hero-label"><span></span> Demo site</span>@endif
                <h1>@if($headline = $content->get('headline')){{ $headline }}@else 7/24 Acil<br><em>Çilingir Hizmeti</em>@endif</h1>
                <p>{{ $content->get('intro', 'Kapıda kaldığınızda ya da kilidinizi yenilemek istediğinizde ihtiyacınıza uygun çilingir desteği.') }}</p>
                @if(! $content->get('service_active', true))
                    <p>Servis şu anda geçici olarak kapalı.</p>
                @endif
                <x-site.actions />
                <a class="hero-request" href="#servis-talebi">Servis Talebi <x-site.icon name="arrow" :size="17" /></a>
                <div class="hero-note"><x-site.icon name="shield" :size="17" /> @if(! $content->get('phone') && ! $content->get('whatsapp')) İletişim bilgileri henüz tanımlanmadı. @else İşlem öncesi kapsam ve ücret bilgisi. @endif</div>
            </div>
            <figure class="hero-image">
                @if($cover = \App\Support\SiteImage::url($content->get('cover')))
                    <img src="{{ $cover }}" alt="" width="1200" height="800" fetchpriority="high" decoding="async">
                @else
                    <img src="{{ asset('images/door.webp') }}" srcset="{{ asset('images/door-800.webp') }} 800w, {{ asset('images/door.webp') }} 1200w" sizes="(max-width: 960px) 100vw, 50vw" alt="" width="1200" height="800" fetchpriority="high" decoding="async">
                @endif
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
    @if($questions = $content->get('questions', []))
    <section class="section shell faq" aria-labelledby="faq-title">
        <h2 id="faq-title">Sıkça sorulan sorular</h2>
        <div>
            @foreach ($questions as $key => $item)
                @php($item = is_array($item) ? $item : ['question' => $key, 'answer' => $item])
                <details><summary>{{ $item['question'] }} <x-site.icon name="plus" :size="19" /></summary><p>{{ $item['answer'] }}</p></details>
            @endforeach
        </div>
    </section>
    @endif
    @if($reviews->isNotEmpty())
        <section class="section shell" aria-labelledby="reviews-title">
            <div class="section-head"><h2 id="reviews-title">Müşteri yorumları</h2></div>
            <div class="region-list">
                @foreach($reviews as $review)
                    <blockquote class="rounded-lg border border-[#e6dfd0] bg-white p-5">
                        <p>{{ $review->body }}</p>
                        <footer class="mt-3 font-semibold">{{ $review->display_name }}</footer>
                    </blockquote>
                @endforeach
            </div>
        </section>
    @endif
</x-site.layout>
