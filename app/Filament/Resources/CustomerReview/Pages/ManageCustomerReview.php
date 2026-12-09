<?php

namespace App\Filament\Resources\CustomerReview\Pages;

use App\Filament\Resources\CustomerReviewResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageCustomerReview extends ManageRecords
{
    protected static string $resource = CustomerReviewResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->label('Müşteri Yorumu Ekle')];
    }
}
