<?php

namespace App\Filament\Resources\Customer\Pages;

use App\Filament\Resources\CustomerResource;
use Filament\Resources\Pages\ListRecords;

class ManageCustomers extends ListRecords
{
    protected static string $resource = CustomerResource::class;
}
