<x-site.page title="Servis talebiniz alındı" description="Takip kodunuzu saklayın; talebinizin durumunu bu kodla görebilirsiniz.">
    <div class="prose-site">
        <h2>Takip kodunuz</h2>
        @php($trackCode = \App\Http\Controllers\RequestTrackingController::code($receipt['number']))
        <div class="code-row">
            <p class="tracking-big" id="takip-kodu">{{ $trackCode }}</p>
            <button type="button" class="button button-light copy-button" data-copy-text="{{ $trackCode }}" aria-describedby="takip-kodu"><x-site.icon name="check" :size="18" /> <span>Kopyala</span></button>
        </div>
        <p>Bu kodu ve telefon numaranızı <a class="font-bold underline underline-offset-4" href="{{ route('site.tracking', ['kod' => $trackCode]) }}">Talep Takip</a> sayfasına girerek talebinizin durumunu görebilirsiniz. Kodu not alın veya ekran görüntüsü alın.</p>
        <p>Talep zamanı: {{ $receipt['date'] }}</p>
        <p>Talebiniz kayda alındı. Servis planı iletişim sırasında netleşecektir.</p>
        <a class="button button-gold" href="{{ route('site.tracking', ['kod' => $trackCode]) }}">Talep Takip</a>
        <a class="text-link" href="{{ route('site.home') }}">Ana Sayfaya Dön</a>
    </div>
</x-site.page>
