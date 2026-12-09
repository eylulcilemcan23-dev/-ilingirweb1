<x-filament-panels::page>
    <x-filament::section heading="Yönetici işlemleri">
        @include('filament.pages.activities')
        {{ $activities->links() }}
    </x-filament::section>
</x-filament-panels::page>
