<x-site.page title="Hizmetler" description="Kapı açma, kilit yenileme ve acil servis seçeneklerini inceleyin.">
    @if(config('site.demo'))<p class="region-note">Aşağıdaki hizmetler örnek içeriktir.</p>@endif
    <div class="service-grid">
        @forelse ($services as $service)
            <x-site.service-card :$service />
        @empty
            <p>Hizmet bilgileri henüz yayınlanmadı.</p>
        @endforelse
    </div>
</x-site.page>
