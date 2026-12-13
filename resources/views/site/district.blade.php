@php
    $content = app(\App\Support\SiteContent::class);
    $name = $content->get('name');
    $d = $region->district;
    $title = $d.' Çilingir';
    $description = $d.' ve çevresinde 7/24 ev kapısı açma, kilit ve kilit göbeği değiştirme. İşlem öncesi ücret bilgisi. Hemen arayın.';
    $experience = (int) $content->get('experience');
    $text = trim((string) $region->page_text);
@endphp
<x-site.page :$title :$description :seo="['title' => $d.' Çilingir 7/24 | Ev Kapısı Açma, Kilit Değiştirme']" :schema="app(\App\Support\StructuredData::class)->district($region)">
    <div class="district-intro">
        <div class="prose-site">
            @if($text !== '')
                @foreach(preg_split('/\R{2,}/', $text) as $para)<p>{{ $para }}</p>@endforeach
            @else
                <p>{{ $d }}'da kapıda mı kaldınız, anahtarınızı mı kaybettiniz ya da kilidiniz mi bozuldu? {{ $name }} olarak {{ $d }} ve çevresinde günün her saati ev kapısı açma, kilit değiştirme ve kilit göbeği değiştirme hizmeti veriyoruz.</p>
                <p>Bizi aradığınızda adresinizi ve kapınızın durumunu kısaca dinliyor, yapılacak işlemi ve ücreti işlemden önce size söylüyoruz. Ustamız {{ $d }}'daki adresinize gelir, kapıya erişim yetkinizi kontrol ettikten sonra işleme başlar.@if($experience) {{ $experience }} yıllık tecrübemizle önceliğimiz kapınıza ve kilidinize zarar vermeden çözüm bulmaktır.@endif</p>
            @endif
        </div>
        <aside class="district-call">
            <span class="live-badge" style="margin-left:0"><i aria-hidden="true"></i> {{ $d }}'da 7/24 hizmetteyiz</span>
            <h2>{{ $d }}'da çilingir mi lazım?</h2>
            <p>Hemen arayın veya WhatsApp'tan yazın; adresinizi iletin.</p>
            <x-site.actions />
        </aside>
    </div>

    @if($services->isNotEmpty())
        <h2 class="district-h2">{{ $d }}'da verdiğimiz hizmetler</h2>
        <div class="service-grid">
            @foreach($services as $service)
                <x-site.service-card :$service />
            @endforeach
        </div>
    @endif

    <h2 class="district-h2">{{ $d }} için sık sorulanlar</h2>
    <div class="faq">
        <div>
            <details><summary>{{ $d }}'daki adresime ne kadar sürede gelirsiniz? <x-site.icon name="plus" :size="19" /></summary><p>Varış süresi bulunduğunuz yere, saate ve trafiğe göre değişir. Aradığınızda o anki tahmini süreyi size söyleriz.</p></details>
            <details><summary>{{ $d }}'da gece de hizmet veriyor musunuz? <x-site.icon name="plus" :size="19" /></summary><p>Evet, 7/24 hizmet veriyoruz. Gece veya hafta sonu da bizi arayabilirsiniz.</p></details>
            <details><summary>Ücreti önceden öğrenebilir miyim? <x-site.icon name="plus" :size="19" /></summary><p>Evet. Kapı ve kilit türüne göre yapılacak işlemi ve ücreti işlem başlamadan önce sizinle netleştiririz.</p></details>
        </div>
    </div>

    @if($others->isNotEmpty())
        <h2 class="district-h2">Diğer hizmet bölgelerimiz</h2>
        <ul class="district-links">
            @foreach($others as $other)
                <li><a href="{{ route('site.district', $other->slug) }}"><x-site.icon name="pin" :size="16" /> {{ $other->district }} Çilingir</a></li>
            @endforeach
            <li><a href="{{ route('site.regions') }}">Tüm bölgeler <x-site.icon name="arrow" :size="16" /></a></li>
        </ul>
    @endif
</x-site.page>
