<?php

namespace App\Filament\Resources\FinanceEntry\Pages;

use App\Enums\FinanceKind;
use App\Filament\Resources\FinanceEntryResource;
use App\Services\FinanceLedger;
use Filament\Actions\Action;
use Filament\Forms\Components\Hidden;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Str;

class ManageFinanceEntries extends ListRecords
{
    protected static string $resource = FinanceEntryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            $this->manualAction('income', FinanceKind::Income),
            $this->manualAction('expense', FinanceKind::Expense),
        ];
    }

    private function manualAction(string $name, FinanceKind $kind): Action
    {
        return Action::make($name)->label($kind->getLabel().' Ekle')->icon('heroicon-o-plus')
            ->fillForm(fn () => ['submission_key' => (string) Str::uuid(), 'occurred_on' => today()->toDateString()])
            ->schema([Hidden::make('submission_key')->required()->rule('uuid'), ...FinanceEntryResource::fields($kind)])
            ->action(function (array $data) use ($kind) {
                app(FinanceLedger::class)->saveManual(auth()->user(), $kind, $data);
                Notification::make()->title('Finans hareketi kaydedildi')->success()->send();
            });
    }
}
