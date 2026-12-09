<?php

namespace App\Filament\Resources\ServiceRequest\Pages;

use App\Filament\Resources\ServiceRequestResource;
use App\Models\Service;
use App\Models\ServiceRequest;
use App\Services\ServiceIntake;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Gate;

class ManageServiceRequests extends ListRecords
{
    protected static string $resource = ServiceRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('manual')->label('Telefon Talebi Oluştur')->icon('heroicon-o-plus')
                ->schema([
                    TextInput::make('name')->label('Ad soyad')->required()->maxLength(120),
                    TextInput::make('phone')->label('Telefon')->inputMode('tel')->required()->maxLength(32),
                    TextInput::make('district')->label('İlçe')->required()->maxLength(100),
                    Textarea::make('address')->label('Açık adres')->required()->maxLength(1000),
                    Select::make('service_id')->label('Hizmet')->options(fn () => Service::visibleOnSite()->pluck('title', 'id'))->required(),
                    Textarea::make('description')->label('Açıklama')->maxLength(2000),
                ])->action(function (array $data) {
                    Gate::authorize('create', ServiceRequest::class);

                    $record = app(ServiceIntake::class)->create($data, auth()->user());

                    return redirect(ServiceRequestResource::getUrl('view', ['record' => $record]));
                }),
        ];
    }
}
