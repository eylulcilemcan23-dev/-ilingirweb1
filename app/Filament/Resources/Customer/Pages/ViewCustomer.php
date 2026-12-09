<?php

namespace App\Filament\Resources\Customer\Pages;

use App\Filament\Resources\CustomerResource;
use Filament\Resources\Pages\ViewRecord;
use Livewire\WithPagination;

class ViewCustomer extends ViewRecord
{
    use WithPagination;

    protected static string $resource = CustomerResource::class;

    protected string $view = 'filament.pages.customer';
}
