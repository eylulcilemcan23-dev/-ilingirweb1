<?php

namespace App\Filament\Pages;

use App\Models\AdminActivity;
use App\Models\CustomerReview;
use App\Models\Service;
use App\Models\ServiceRegion;
use App\Support\SiteContent;
use Filament\Pages\Dashboard;

class OperationsDashboard extends Dashboard
{
    protected string $view = 'filament.pages.operations-dashboard';

    protected static ?string $title = 'Kontrol Paneli';

    protected function getViewData(): array
    {
        return [
            'statistics' => [
                'Kayıtlı hizmet' => Service::count(),
                'Sitede aktif bölge' => ServiceRegion::visibleOnSite()->count(),
                'Yayındaki yorum' => CustomerReview::where('is_published', true)->count(),
            ],
            'serviceActive' => app(SiteContent::class)->get('service_active', true),
            'activities' => AdminActivity::with('user')->latest('id')->limit(5)->get(),
        ];
    }
}
