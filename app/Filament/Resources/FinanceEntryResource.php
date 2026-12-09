<?php

namespace App\Filament\Resources;

use App\Enums\FinanceKind;
use App\Enums\PaymentMethod;
use App\Filament\Resources\FinanceEntry\Pages\ManageFinanceEntries;
use App\Models\FinanceEntry;
use App\Services\FinanceLedger;
use App\Support\Lira;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class FinanceEntryResource extends Resource
{
    protected static ?string $model = FinanceEntry::class;

    protected static ?string $slug = 'finans-hareketleri';

    protected static ?string $modelLabel = 'Finans hareketi';

    protected static ?string $pluralModelLabel = 'Finans Hareketleri';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-banknotes';

    protected static ?int $navigationSort = 7;

    public static function fields(FinanceKind $kind): array
    {
        return [
            DatePicker::make('occurred_on')->label('Tarih')->native(false)->displayFormat('d.m.Y')->default(today())->required(),
            TextInput::make('amount')->label('Tutar (TL)')->inputMode('decimal')->required()->rule(Lira::AMOUNT_RULE),
            Select::make('category')->label('Kategori')->options($kind->categories())->required(),
            Select::make('payment_method')->label('Ödeme yöntemi')->options(PaymentMethod::class)->required($kind === FinanceKind::Income),
            Textarea::make('description')->label('Açıklama')->required()->maxLength(500),
        ];
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('occurred_on')->label('Tarih')->date('d.m.Y')->sortable(),
            TextColumn::make('kind')->label('Tür')->badge(),
            TextColumn::make('category')->label('Kategori')->formatStateUsing(fn (FinanceEntry $record) => $record->categoryLabel()),
            TextColumn::make('description')->label('Açıklama')->searchable()->wrap(),
            TextColumn::make('payment_method')->label('Ödeme yöntemi')->placeholder('—'),
            TextColumn::make('amount_minor')->label('Tutar')->formatStateUsing(fn (int $state) => Lira::format($state))->sortable(),
            TextColumn::make('voided_at')->label('Durum')->dateTime('d.m.Y H:i')->prefix('Geri alındı · ')->placeholder('Kayıtlı'),
        ])->filters([
            SelectFilter::make('kind')->label('Tür')->options(FinanceKind::class),
            SelectFilter::make('payment_method')->label('Ödeme yöntemi')->options(PaymentMethod::class),
        ])->defaultSort('occurred_on', 'desc')->recordActions([
            EditAction::make()->visible(fn (FinanceEntry $record) => $record->service_request_id === null)
                ->schema(fn (FinanceEntry $record) => self::fields($record->kind))
                ->mutateRecordDataUsing(fn (array $data, FinanceEntry $record) => [
                    ...$data, 'amount' => Lira::input($record->amount_minor),
                ])->using(fn (FinanceEntry $record, array $data) => app(FinanceLedger::class)->saveManual(auth()->user(), $record->kind, $data, $record)),
            Action::make('service')->label('Servisi Aç')->icon('heroicon-o-arrow-top-right-on-square')
                ->visible(fn (FinanceEntry $record) => $record->service_request_id !== null)
                ->url(fn (FinanceEntry $record) => ServiceRequestResource::getUrl('view', ['record' => $record->service_request_id])),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageFinanceEntries::route('/')];
    }
}
