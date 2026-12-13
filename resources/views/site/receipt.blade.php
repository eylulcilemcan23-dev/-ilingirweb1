<x-site.page title="Servis talebiniz alındı" description="Talep numaranızı sonraki görüşmeleriniz için saklayın.">
    <div class="prose-site">
        <h2>Takip kodunuz</h2>
        <p class="tracking-big">{{ \App\Http\Controllers\RequestTrackingController::code($receipt['number']) }}</p>
        <p>Bu kodu ve telefon numaranızı <a class="text-link" href="{{ route('site.tracking') }}">Talep Takip</a> sayfasına girerek talebinizin durumunu görebilirsiniz. Kodu not alın veya ekran görüntüsü alın.</p>
        <p class="text-sm break-all text-[#535967]">Talep numarası: {{ $receipt['number'] }}</p>
        <p>Talep zamanı: {{ $receipt['date'] }}</p>
        <p>Talebiniz kayda alındı. Servis planı iletişim sırasında netleşecektir.</p>
        <a class="button button-gold" href="{{ route('site.tracking') }}">Talep Takip</a>
        <a class="text-link" href="{{ route('site.home') }}">Ana Sayfaya Dön</a>
    </div>
</x-site.page>
