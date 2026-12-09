<?php

namespace App\Filament\Pages;

use App\Services\FinanceReport;
use BackedEnum;
use Carbon\CarbonImmutable;
use Filament\Pages\Page;
use Livewire\Attributes\Locked;

class FinanceDashboard extends Page
{
    public const PERIODS = [
        'day' => 'Bugün',
        'week' => 'Bu hafta',
        'month' => 'Bu ay',
        'year' => 'Bu yıl',
    ];

    protected static ?string $title = 'Finans Paneli';

    protected static ?string $slug = 'finans';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar-square';

    protected static ?int $navigationSort = 6;

    protected string $view = 'filament.pages.finance-dashboard';

    #[Locked]
    public string $period = 'month';

    #[Locked]
    public string $from;

    #[Locked]
    public string $to;

    public string $customFrom;

    public string $customTo;

    public function mount(): void
    {
        $this->selectPeriod('month');
    }

    public function selectPeriod(string $period): void
    {
        abort_unless(array_key_exists($period, self::PERIODS), 422);

        $now = CarbonImmutable::today();
        [$from, $to] = match ($period) {
            'day' => [$now, $now],
            'week' => [$now->startOfWeek(CarbonImmutable::MONDAY), $now->endOfWeek(CarbonImmutable::SUNDAY)],
            'month' => [$now->startOfMonth(), $now->endOfMonth()],
            'year' => [$now->startOfYear(), $now->endOfYear()],
        };

        $this->period = $period;
        $this->customFrom = $this->from = $from->toDateString();
        $this->customTo = $this->to = $to->toDateString();
        $this->resetValidation();
    }

    public function applyDateRange(): void
    {
        $data = $this->validate([
            'customFrom' => ['required', 'date_format:Y-m-d'],
            'customTo' => ['required', 'date_format:Y-m-d', 'after_or_equal:customFrom'],
        ], [], ['customFrom' => 'başlangıç tarihi', 'customTo' => 'bitiş tarihi']);

        $this->period = 'custom';
        $this->from = $data['customFrom'];
        $this->to = $data['customTo'];
    }

    protected function getViewData(): array
    {
        $from = CarbonImmutable::parse($this->from);
        $to = CarbonImmutable::parse($this->to);

        return app(FinanceReport::class)->summary($from, $to) + [
            'rangeLabel' => $from->format('d.m.Y').' – '.$to->format('d.m.Y'),
        ];
    }
}
