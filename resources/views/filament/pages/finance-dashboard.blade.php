<x-filament-panels::page>
    <div class="admin-summary">
        <div>
            <h2>Gelir ve gider görünümü</h2>
            <p>{{ $rangeLabel }}</p>
        </div>
        <x-filament::button tag="a" color="gray" :href="\App\Filament\Resources\FinanceEntryResource::getUrl()">Finans Hareketleri</x-filament::button>
    </div>

    <x-filament::section heading="Rapor dönemi">
        <div class="flex flex-wrap gap-2">
            @foreach(\App\Filament\Pages\FinanceDashboard::PERIODS as $key => $label)
                <x-filament::button :color="$period === $key ? 'primary' : 'gray'" wire:click="selectPeriod('{{ $key }}')" :aria-pressed="$period === $key ? 'true' : 'false'">{{ $label }}</x-filament::button>
            @endforeach
        </div>
        <form wire:submit="applyDateRange" class="mt-4 flex flex-wrap items-end gap-3">
            <label class="grid gap-1 text-sm" for="finance-from">Başlangıç
                <x-filament::input.wrapper><x-filament::input id="finance-from" type="text" placeholder="GG.AA.YYYY" maxlength="10" size="12" required wire:model="customFrom" /></x-filament::input.wrapper>
            </label>
            <label class="grid gap-1 text-sm" for="finance-to">Bitiş
                <x-filament::input.wrapper><x-filament::input id="finance-to" type="text" placeholder="GG.AA.YYYY" maxlength="10" size="12" required wire:model="customTo" /></x-filament::input.wrapper>
            </label>
            <x-filament::button type="submit" color="gray">Tarih Aralığını Uygula</x-filament::button>
            @foreach($errors->all() as $message)<p class="w-full text-sm text-red-600" role="alert">{{ $message }}</p>@endforeach
        </form>
    </x-filament::section>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach(['Toplam gelir' => $totals['income'], 'Toplam gider' => $totals['expense'], 'Net kazanç' => $net, 'Güncel bekleyen tahsilat' => $pendingTotal] as $label => $total)
            <x-filament::section>
                <p class="text-sm text-gray-600 dark:text-gray-300">{{ $label }}</p>
                <p class="mt-2 text-xl font-bold tabular-nums">{{ \App\Support\Lira::format($total) }}</p>
            </x-filament::section>
        @endforeach
    </div>

    <div class="grid gap-4 lg:grid-cols-2">
        <x-filament::section heading="Döneme göre gelir ve gider">
            <div class="grid gap-4">
                @forelse($buckets as $label => $bucket)
                    <div class="grid gap-1">
                        <h3 class="text-sm font-semibold">{{ $label }}</h3>
                        @foreach(['income' => 'Gelir', 'expense' => 'Gider'] as $kind => $heading)
                            <div class="flex justify-between gap-2 text-sm"><span>{{ $heading }}</span><span>{{ \App\Support\Lira::format($bucket[$kind]) }}</span></div>
                            <div class="finance-track" aria-hidden="true"><span @class(['finance-bar', 'finance-expense' => $kind === 'expense']) style="--fill: {{ intdiv($bucket[$kind] * 100, $peak) }}%"></span></div>
                        @endforeach
                    </div>
                @empty
                    <p class="text-sm">Bu dönemde gelir veya gider kaydı yok.</p>
                @endforelse
            </div>
        </x-filament::section>
        <x-filament::section heading="Ödeme yöntemlerine göre gelir">
            <div class="grid gap-4">
                @foreach(\App\Enums\PaymentMethod::cases() as $method)
                    <div>
                        <div class="mb-1 flex justify-between gap-2 text-sm"><span>{{ $method->getLabel() }}</span><span>{{ \App\Support\Lira::format($methods[$method->value]) }}</span></div>
                        <div class="finance-track" aria-hidden="true"><span class="finance-bar" style="--fill: {{ intdiv($methods[$method->value] * 100, max(1, $totals['income'])) }}%"></span></div>
                    </div>
                @endforeach
            </div>
        </x-filament::section>
    </div>

    <x-filament::section heading="Bekleyen tahsilatlar">
        <x-slot name="afterHeader">
            <x-filament::button tag="a" color="gray" :href="\App\Filament\Resources\ServiceRequestResource::getUrl(parameters: ['filters' => ['pending_collection' => ['isActive' => 1]]])">Tüm Bekleyenler</x-filament::button>
        </x-slot>
        <p class="mb-3 text-sm">{{ $pendingCount }} servis · {{ \App\Support\Lira::format($pendingTotal) }}</p>
        <ul class="grid gap-2 text-sm">
            @forelse($pendingRecent as $request)
                <li class="flex flex-wrap justify-between gap-2">
                    <a class="font-semibold underline" href="{{ \App\Filament\Resources\ServiceRequestResource::getUrl('view', ['record' => $request]) }}">{{ $request->service_title }} · {{ substr($request->number, -8) }}</a>
                    <span>{{ $request->amount_minor === null ? 'Ücret belirlenmedi' : \App\Support\Lira::format($request->amount_minor) }}</span>
                </li>
            @empty
                <li>Bekleyen tahsilat bulunmuyor.</li>
            @endforelse
        </ul>
    </x-filament::section>
</x-filament-panels::page>
