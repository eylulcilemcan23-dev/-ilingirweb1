<?php

namespace App\Filament\Resources\ServiceRegion\Pages;

use App\Filament\Resources\ServiceRegionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageServiceRegion extends ManageRecords
{
    protected static string $resource = ServiceRegionResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->label('Hizmet Bölgesi Ekle')];
    }
}
