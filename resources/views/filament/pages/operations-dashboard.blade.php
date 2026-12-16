<x-filament-panels::page>
    <div class="admin-summary">
        <div>
            <h2>İşletme yönetimi</h2>
            <p>Hizmetleri, servis kapsamını ve site içeriğini yönetin.</p>
        </div>
        <x-filament::badge :color="$serviceActive ? 'success' : 'danger'">
            {{ $serviceActive ? 'Servis aktif' : 'Servis pasif' }}
        </x-filament::badge>
    </div>
    <div class="grid gap-4 sm:grid-cols-3 ozet-kartlar" wire:poll.10s>
        @foreach($statistics as $label => $count)
            <x-filament::section>
                <p class="text-sm text-gray-600 dark:text-gray-300">{{ $label }}</p>
                <p class="mt-2 text-3xl font-semibold tabular-nums">{{ $count }}</p>
            </x-filament::section>
        @endforeach
    </div>
    <x-filament::section heading="Hızlı işlemler">
        <div class="flex flex-wrap gap-3">
            <x-filament::button tag="a" color="gray" :href="\App\Filament\Pages\FinanceDashboard::getUrl()">Finans Paneli</x-filament::button>
            <x-filament::button tag="a" :href="\App\Filament\Resources\ServiceRequestResource::getUrl()">Servis Talepleri</x-filament::button>
            <x-filament::button tag="a" color="gray" :href="\App\Filament\Resources\ServiceResource::getUrl()">Hizmetleri Yönet</x-filament::button>
            <x-filament::button tag="a" color="gray" :href="\App\Filament\Resources\ServiceRegionResource::getUrl()">Bölgeleri Yönet</x-filament::button>
            <x-filament::button tag="a" color="gray" :href="\App\Filament\Pages\ManageSite::getUrl()">Site Ayarları</x-filament::button>
        </div>
    </x-filament::section>
    <x-filament::section heading="Son servis talepleri">
        <ul class="grid gap-3 text-sm">
            @forelse($requests as $request)
                <li><a class="font-semibold underline" href="{{ \App\Filament\Resources\ServiceRequestResource::getUrl('view', ['record' => $request]) }}">{{ $request->service_title }}</a> · {{ $request->status->getLabel() }} · {{ $request->created_at->format('d.m.Y H:i') }}</li>
            @empty
                <li>Henüz servis talebi yok.</li>
            @endforelse
        </ul>
    </x-filament::section>
    <x-filament::section heading="Son yönetici işlemleri">
        @include('filament.pages.activities')
        <x-filament::button tag="a" color="gray" :href="\App\Filament\Pages\ActivityHistory::getUrl()">İşlem Geçmişi</x-filament::button>
    </x-filament::section>
</x-filament-panels::page>
