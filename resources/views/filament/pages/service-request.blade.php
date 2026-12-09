<x-filament-panels::page>
    @php
        $request = $this->getRecord();
        $corrections = $request->paymentCorrections()->with('user')->latest('id')->get();
    @endphp
    <div class="grid gap-4 lg:grid-cols-2">
        <x-filament::section heading="Talep bilgileri">
            <dl class="grid gap-3 text-sm">
                <div><dt class="font-semibold">Talep No</dt><dd class="break-all">{{ $request->number }}</dd></div>
                <div><dt class="font-semibold">Hizmet</dt><dd>{{ $request->service_title }}</dd></div>
                <div><dt class="font-semibold">Durum</dt><dd><x-filament::badge :color="$request->status->getColor()">{{ $request->status->getLabel() }}</x-filament::badge></dd></div>
                <div><dt class="font-semibold">Talep zamanı</dt><dd>{{ $request->created_at->format('d.m.Y H:i') }} · {{ $request->source === 'web' ? 'Web' : 'Telefon' }}</dd></div>
                @if($request->description)<div><dt class="font-semibold">Açıklama</dt><dd class="break-words whitespace-pre-line">{{ $request->description }}</dd></div>@endif
                @if($request->cancel_reason)<div><dt class="font-semibold">İptal nedeni</dt><dd class="break-words">{{ $request->cancel_reason }}</dd></div>@endif
                @if($request->admin_notes)<div><dt class="font-semibold">Yönetici notları</dt><dd class="break-words whitespace-pre-line">{{ $request->admin_notes }}</dd></div>@endif
            </dl>
        </x-filament::section>
        <x-filament::section heading="Müşteri ve konum">
            <p class="font-semibold">{{ $request->name }}</p>
            <p class="mt-2 break-words">{{ $request->address }} · {{ $request->district }}</p>
            <p class="mt-1">{{ $request->phone }}</p>
            <div class="mt-4 flex flex-wrap gap-2">
                <x-filament::button tag="a" :href="'tel:'.$request->phone">Müşteriyi Ara</x-filament::button>
                <x-filament::button tag="a" color="gray" :href="'https://wa.me/'.ltrim($request->phone, '+')" target="_blank" rel="noopener noreferrer">WhatsApp</x-filament::button>
                <x-filament::button tag="a" color="gray" :href="'https://www.google.com/maps/search/?api=1&query='.rawurlencode($request->destination())" target="_blank" rel="noopener noreferrer">Haritada Aç</x-filament::button>
                <x-filament::button tag="a" color="gray" :href="'https://www.google.com/maps/dir/?api=1&destination='.rawurlencode($request->destination()).'&dir_action=navigate'" target="_blank" rel="noopener noreferrer">Navigasyon</x-filament::button>
                <x-filament::button tag="a" color="gray" :href="\App\Filament\Resources\CustomerResource::getUrl('view', ['record' => $request->customer_id])">Müşteri Kaydı</x-filament::button>
            </div>
        </x-filament::section>
        <x-filament::section heading="Tahsilat">
            <p>{{ $request->amount_minor === null ? 'Ücret henüz kaydedilmedi.' : \App\Support\Lira::format($request->amount_minor) }}</p>
            @if($request->payment_method)<p>{{ $request->payment_method->getLabel() }}</p>@endif
            <p>{{ $request->paid_at ? 'Tahsil edildi · '.$request->paid_at->format('d.m.Y H:i') : 'Tahsil edilmedi' }}</p>
            @if($corrections->isNotEmpty())
            <h3 class="mt-4 font-semibold">Tahsilat düzeltmeleri</h3>
            <ul class="mt-3 grid gap-3 text-sm">
                @foreach($corrections as $correction)
                    @php
                        $before = $correction->before;
                        $after = $correction->after;
                    @endphp
                    <li>
                        <p class="font-semibold">{{ $correction->reason }}</p>
                        <p>{{ $correction->created_at->format('d.m.Y H:i') }} · {{ $correction->user?->name ?? 'Silinmiş hesap' }}</p>
                        <p>Önce: {{ \App\Support\Lira::format($before['amount_minor']) }} · {{ \App\Enums\PaymentMethod::tryFrom($before['payment_method'] ?? '')?->getLabel() ?? 'Yöntem yok' }} · {{ $before['paid_at'] ? 'Tahsil edildi' : 'Bekliyor' }}</p>
                        <p>Sonra: {{ \App\Support\Lira::format($after['amount_minor']) }} · {{ \App\Enums\PaymentMethod::tryFrom($after['payment_method'] ?? '')?->getLabel() ?? 'Yöntem yok' }} · {{ $after['paid_at'] ? 'Tahsil edildi' : 'Bekliyor' }}</p>
                    </li>
                @endforeach
            </ul>
            @endif
        </x-filament::section>
        <x-filament::section heading="Durum geçmişi">
            <ol class="grid gap-3 text-sm">
                @foreach($request->events()->with('user')->orderBy('id')->get() as $event)
                    <li><strong>{{ $event->status->getLabel() }}</strong> · {{ $event->created_at->format('d.m.Y H:i') }} · {{ $event->user?->name ?? 'Sistem' }}</li>
                @endforeach
            </ol>
        </x-filament::section>
    </div>
</x-filament-panels::page>
