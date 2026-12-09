<?php

namespace App\Filament\Pages;

use App\Models\AdminActivity;
use BackedEnum;
use Filament\Pages\Page;
use Livewire\WithPagination;

class ActivityHistory extends Page
{
    use WithPagination;

    protected static ?string $title = 'İşlem Geçmişi';

    protected static ?string $slug = 'islem-gecmisi';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clock';

    protected static ?int $navigationSort = 5;

    protected string $view = 'filament.pages.activity-history';

    protected function getViewData(): array
    {
        return ['activities' => AdminActivity::with('user')->latest('id')->paginate(20)];
    }
}
