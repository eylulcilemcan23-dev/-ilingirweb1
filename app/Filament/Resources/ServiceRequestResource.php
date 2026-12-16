<?php

namespace App\Filament\Resources;

use App\Enums\ServiceStatus;
use App\Filament\Resources\ServiceRequest\Pages\ManageServiceRequests;
use App\Filament\Resources\ServiceRequest\Pages\ViewServiceRequest;
use App\Http\Controllers\RequestTrackingController;
use App\Models\ServiceRequest;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Illuminate\Support\Facades\DB;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ServiceRequestResource extends Resource
{
    protected static ?string $model = ServiceRequest::class;

    protected static ?string $slug = 'servis-talepleri';

    protected static ?string $modelLabel = 'Servis talebi';

    protected static ?string $pluralModelLabel = 'Servis Talepleri';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?int $navigationSort = -2;

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('number')->label('Takip Kodu')->searchable()->weight('bold')->copyable()->copyMessage('Takip kodu kopyalandı')
                ->formatStateUsing(fn (string $state): string => RequestTrackingController::code($state))->tooltip(fn (ServiceRequest $record) => 'Talep No: '.$record->number),
            TextColumn::make('name')->label('Müşteri')->searchable(['name', 'phone'])->wrap(),
            TextColumn::make('service_title')->label('Hizmet')->wrap()->toggleable(),
            TextColumn::make('district')->label('İlçe')->searchable()->toggleable(),
            TextColumn::make('status')->label('Durum')->badge(),
            TextColumn::make('created_at')->label('Talep zamanı')->dateTime('d.m.Y H:i')->sortable()->toggleable(),
        ])->filters([
            Filter::make('pending_collection')->label('Bekleyen tahsilat')->query(fn ($query) => $query->pendingCollection()),
            SelectFilter::make('status')->label('Durum')->options(ServiceStatus::options()),
            SelectFilter::make('source')->label('Kanal')->options(['web' => 'Web', 'phone' => 'Telefon']),
        ])->recordActions([
            Action::make('ara')->label('Ara')->icon('heroicon-o-phone')->url(fn (ServiceRequest $r): string => 'tel:+'.\App\Support\PhoneFormat::intl($r->phone))->extraAttributes(['class' => 'mobil-buton']),
            Action::make('wa')->label('WhatsApp')->icon('heroicon-o-chat-bubble-left-right')->url(fn (ServiceRequest $r): string => 'https://wa.me/'.\App\Support\PhoneFormat::intl($r->phone), true)->extraAttributes(['class' => 'mobil-buton']),
            ViewAction::make()->label('Aç'),
            static::deleteAction(),
        ])
            ->defaultSort('id', 'desc')->poll('10s');
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageServiceRequests::route('/'),
            'view' => ViewServiceRequest::route('/{record}'),
        ];
    }

    public static function canBeDeleted(ServiceRequest $record): bool
    {
        return ! DB::table('finance_entries')->where('service_request_id', $record->id)->exists()
            && ! DB::table('payment_corrections')->where('service_request_id', $record->id)->exists();
    }

    public static function deleteAction(): DeleteAction
    {
        return DeleteAction::make()->label('Sil')
            ->modalHeading('Talebi sil')
            ->modalDescription('Bu talep kalıcı olarak silinecek. Emin misiniz?')
            ->visible(fn (ServiceRequest $record): bool => static::canBeDeleted($record))
            ->successNotificationTitle('Talep silindi');
    }
}
