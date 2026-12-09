<x-site.page title="Servis talebiniz alındı" description="Talep numaranızı sonraki görüşmeleriniz için saklayın.">
    <div class="prose-site">
        <h2>Talep numarası</h2>
        <p class="font-semibold break-all">{{ $receipt['number'] }}</p>
        <p>Talep zamanı: {{ $receipt['date'] }}</p>
        <p>Talebiniz kayda alındı. Servis planı iletişim sırasında netleşecektir.</p>
        <a class="text-link" href="{{ route('site.home') }}">Ana Sayfaya Dön</a>
    </div>
</x-site.page>
