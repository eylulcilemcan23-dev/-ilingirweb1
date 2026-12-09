<x-filament-panels::page>
    @php($customer = $this->getRecord())
    @php($jobs = $customer->serviceRequests()->latest('id')->paginate(15))
    <x-filament::section heading="Müşteri bilgileri">
        <p class="font-semibold">{{ $customer->name }}</p>
        <p>{{ $customer->phone }}</p>
        <p class="break-words">{{ $customer->address }} · {{ $customer->district }}</p>
        <p class="mt-2">Toplam işlem: {{ $jobs->total() }}</p>
    </x-filament::section>
    <x-filament::section heading="Servis geçmişi">
        <ul class="grid gap-3 text-sm">
            @forelse($jobs as $job)
                <li>
                    <a class="font-semibold underline" href="{{ \App\Filament\Resources\ServiceRequestResource::getUrl('view', ['record' => $job]) }}">{{ $job->service_title }}</a>
                    <span> · {{ $job->created_at->format('d.m.Y H:i') }} · {{ $job->status->getLabel() }}</span>
                </li>
            @empty
                <li>Servis kaydı bulunmuyor.</li>
            @endforelse
        </ul>
        <div class="mt-3">{{ $jobs->links() }}</div>
    </x-filament::section>
</x-filament-panels::page>
