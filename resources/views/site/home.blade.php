@php($content = app(\App\Support\SiteContent::class))
<x-site.layout title="7/24 Acil Çilingir Hizmeti" description="Kapı açma, kilit değiştirme, kilit göbeği değiştirme ve acil çilingir hizmetleri.">
    @php($regionCount = \App\Models\ServiceRegion::visibleOnSite()->count())
    @php($channelCount = collect([$content->get('phone'), $content->get('whatsapp'), $content->get('email')])->filter()->count())
    @php($features = $services->take(2))
    @php($chips = $services->slice(2, 3))
    <section class="hero">
        <div class="shell hero-grid">
            <div class="hero-copy">
                @if(config('site.demo'))
                    <span class="hero-badge"><x-site.icon name="shield" :size="17" /> Demo site</span>
                @else
                    <span class="hero-badge"><x-site.icon name="shield" :size="17" /> {{ $content->get('badge', 'Güvenilir çilingir hizmeti') }}</span>
                @endif
                @if($content->get('service_active', true))
                    <span class="live-badge"><i aria-hidden="true"></i> Şu an hizmetteyiz · 7/24</span>
                @endif
                @php($shineText = $content->get('headline') ? trim(preg_replace('/\s+/u', ' ', $content->get('headline').' '.$content->get('headline_accent').' '.$content->get('headline_end'))) : 'Kapı, kilit ve anahtar ihtiyaçlarınız için 7/24 çilingir desteği.')
                <h1 data-shine="{{ $shineText }}">
                    @if($headline = $content->get('headline'))
                        {{ $headline }}@if($accent = $content->get('headline_accent')) <em>{{ $accent }}</em>@endif @if($end = $content->get('headline_end')){{ $end }}@endif
                    @else
                        Kapı, kilit ve anahtar ihtiyaçlarınız için <em>7/24 çilingir</em> desteği.
                    @endif
                </h1>
                <p>{{ $content->get('intro', 'Kapıda kaldığınızda ya da kilidinizi yenilemek istediğinizde ihtiyacınıza uygun çilingir desteği.') }}</p>
                @if(! $content->get('service_active', true))
                    <p>Servis şu anda geçici olarak kapalı.</p>
                @endif
                <x-site.actions />
                <a class="hero-request" href="#servis-talebi">Servis Talebi <x-site.icon name="arrow" :size="17" /></a>
                @if($chips->isNotEmpty())
                    <ul class="hero-chips">
                        @foreach($chips as $chip)
                            <li><a href="{{ route('site.service', $chip->slug) }}"><x-site.icon :name="$chip->icon ?: 'key'" :size="17" /> {{ $chip->title }}</a></li>
                        @endforeach
                    </ul>
                @endif
                <div class="hero-note"><x-site.icon name="shield" :size="17" /> @if(! $content->get('phone') && ! $content->get('whatsapp')) İletişim bilgileri henüz tanımlanmadı. @else İşlem öncesi kapsam ve ücret bilgisi. @endif</div>
            </div>
            <div class="hero-card">
                @if($features->isNotEmpty())
                    <div class="hero-features">
                        @foreach($features as $feature)
                            <a href="{{ route('site.service', $feature->slug) }}">
                                <strong>{{ $feature->title }}</strong>
                                <span><x-site.icon :name="$feature->icon ?: 'key'" :size="15" /> {{ \Illuminate\Support\Str::limit($feature->summary, 70) }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif
                @php($slides = collect($content->get('slides') ?? [])->map(fn ($p) => \App\Support\SiteImage::url($p))->filter()->values())
                @if($slides->isEmpty())
                    @php($slides = collect([\App\Support\SiteImage::url($content->get('cover')) ?? asset('images/door.webp')])->merge($services->map(fn ($s) => \App\Support\SiteImage::url($s->image) ?? asset('images/'.(config('site.service_images')[$s->slug] ?? 'door.webp'))))->unique()->values())
                @endif
                <figure class="hero-image" data-slider aria-roledescription="slayt gösterisi">
                    @foreach($slides as $i => $src)
                        <img src="{{ $src }}" alt="" width="1200" height="800" decoding="async" class="{{ $i === 0 ? 'is-active' : '' }}" @if($i === 0) fetchpriority="high" @else loading="lazy" @endif>
                    @endforeach
                    @if($slides->count() > 1)
                        <div class="slider-dots">
                            @foreach($slides as $i => $src)
                                <button type="button" class="{{ $i === 0 ? 'is-active' : '' }}" aria-label="{{ $i + 1 }}. resim"></button>
                            @endforeach
                        </div>
                    @endif
                </figure>
                <dl class="hero-stats">
                    @if($experience = (int) $content->get('experience'))<div><dt>Yıl deneyim</dt><dd>{{ $experience }}+</dd></div>@endif
                    <div><dt>Hizmet</dt><dd>{{ $services->count() }}</dd></div>
                    <div><dt>Hizmet bölgesi</dt><dd>{{ $regionCount }}</dd></div>
                    @unless($experience)<div><dt>İletişim kanalı</dt><dd>{{ $channelCount }}</dd></div>@endunless
                </dl>
            </div>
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
    <section class="cta-band" aria-labelledby="cta-title">
        <div class="shell cta-row">
            <div>
                <h2 id="cta-title">{{ $content->get('cta_title', '7/24 Hizmet, Bir Telefon Kadar Yakın') }}</h2>
                <p>{{ $content->get('cta_text', 'Kapıda kaldığınızda veya kilidiniz bozulduğunda hemen arayın.') }}</p>
            </div>
            <x-site.actions />
        </div>
    </section>
    <section class="section shell steps" aria-labelledby="steps-title">
        <div class="section-head"><div><h2 id="steps-title">Nasıl çalışıyoruz?</h2><p>Kapıda kaldığınız andan işin bitimine kadar üç kolay adım.</p></div></div>
        <ol class="steps-grid">
            <li><span class="step-no">1</span><x-site.icon name="phone" :size="26" /><h3>Bizi arayın</h3><p>Telefon veya WhatsApp'tan ulaşın; adresinizi ve kapınızın durumunu kısaca anlatın.</p></li>
            <li><span class="step-no">2</span><x-site.icon name="check" :size="26" /><h3>Ücreti öğrenin</h3><p>Yapılacak işlemi ve ücreti işlemden önce sizinle netleştiririz; sürpriz yok.</p></li>
            <li><span class="step-no">3</span><x-site.icon name="key" :size="26" /><h3>Ustamız gelsin</h3><p>Ustamız adresinize gelir, yetki kontrolünden sonra kapınızı açar veya kilidinizi değiştirir.</p></li>
        </ol>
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
