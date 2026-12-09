<?php

namespace App\Filament\Resources\ServiceRequest\Pages;

use App\Enums\PaymentMethod;
use App\Enums\ServiceStatus;
use App\Filament\Resources\ServiceRequestResource;
use App\Models\ServiceRequest;
use App\Services\ServiceWorkflow;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Support\Facades\Gate;

class ViewServiceRequest extends ViewRecord
{
    protected static string $resource = ServiceRequestResource::class;

    protected string $view = 'filament.pages.service-request';

    public function getTitle(): string
    {
        return 'Servis talebi';
    }

    protected function getHeaderActions(): array
    {
        /** @var ServiceRequest $record */
        $record = $this->getRecord();

        return [
            Action::make('accept')->label('Servisi Kabul Et')->visible(fn () => $record->status === ServiceStatus::New)
                ->action(fn () => $this->applyStatus(ServiceStatus::Accepted)),
            Action::make('complete')->label('Servisi Tamamla')->visible(fn () => $record->status === ServiceStatus::InProgress)
                ->action(fn () => $this->applyStatus(ServiceStatus::Completed)),
            Action::make('status')->label('Durumu Güncelle')->color('gray')->visible(fn () => $record->status->next() !== [])
                ->schema([
                    Select::make('status')->label('Yeni durum')->options(fn () => collect($record->status->next())
                        ->mapWithKeys(fn (ServiceStatus $status) => [$status->value => $status->getLabel()]))->required()->live(),
                    Textarea::make('cancel_reason')->label('İptal nedeni')->required()->maxLength(1000)
                        ->visible(fn (Get $get) => $get('status') === ServiceStatus::Cancelled->value),
                ])->action(fn (array $data) => $this->applyStatus(ServiceStatus::from($data['status']), $data['cancel_reason'] ?? null)),
            Action::make('notes')->label('Yönetici Notu')->color('gray')
                ->fillForm(fn () => ['admin_notes' => $record->admin_notes])
                ->schema([Textarea::make('admin_notes')->label('Yönetici notları')->maxLength(3000)])
                ->action(function (array $data) use ($record) {
                    Gate::authorize('update', $record);
                    $record->update(['admin_notes' => $data['admin_notes']]);
                    Notification::make()->title('Not kaydedildi')->success()->send();
                }),
            Action::make('payment')->label('Ücret ve Tahsilat')->visible(fn () => $record->status === ServiceStatus::Completed && ! $record->paid_at)
                ->fillForm(fn () => [
                    'amount' => $record->amount_minor !== null ? number_format($record->amount_minor / 100, 2, '.', '') : null,
                    'payment_method' => $record->payment_method?->value,
                    'paid' => false,
                ])->schema([
                    TextInput::make('amount')->label('Ücret (TL)')->inputMode('decimal')->required(),
                    Select::make('payment_method')->label('Ödeme yöntemi')->options(PaymentMethod::class),
                    Toggle::make('paid')->label('Tahsil edildi')->default(false),
                ])->action(function (array $data) use ($record) {
                    app(ServiceWorkflow::class)->savePayment($record, auth()->user(), $data);
                    $record->refresh();
                    Notification::make()->title('Ücret bilgisi kaydedildi')->success()->send();
                }),
        ];
    }

    private function applyStatus(ServiceStatus $status, ?string $reason = null): void
    {
        $record = $this->getRecord();
        app(ServiceWorkflow::class)->changeStatus($record, auth()->user(), $status, $reason);
        $record->refresh();
        Notification::make()->title('Servis durumu güncellendi')->success()->send();
    }
}
