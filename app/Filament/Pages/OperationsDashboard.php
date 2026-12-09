<?php

namespace App\Filament\Pages;

use App\Enums\ServiceStatus;
use App\Models\AdminActivity;
use App\Models\CustomerReview;
use App\Models\Service;
use App\Models\ServiceRegion;
use App\Models\ServiceRequest;
use App\Support\Lira;
use App\Support\SiteContent;
use Filament\Pages\Dashboard;

class OperationsDashboard extends Dashboard
{
    protected string $view = 'filament.pages.operations-dashboard';

    protected static ?string $title = 'Kontrol Paneli';

    protected function getViewData(): array
    {
        $start = now()->startOfDay();
        $end = $start->copy()->addDay();

        return [
            'statistics' => [
                'Bugünkü servis talepleri' => ServiceRequest::where('created_at', '>=', $start)->where('created_at', '<', $end)->count(),
                'Bekleyen işler' => ServiceRequest::whereIn('status', [ServiceStatus::New, ServiceStatus::Accepted])->count(),
                'Devam eden işler' => ServiceRequest::whereIn('status', [ServiceStatus::EnRoute, ServiceStatus::InProgress])->count(),
                'Tamamlanan işler' => ServiceRequest::where('status', ServiceStatus::Completed)->count(),
                'İptal edilen işler' => ServiceRequest::where('status', ServiceStatus::Cancelled)->count(),
                'Bugünkü tahsilat' => Lira::format((int) ServiceRequest::where('paid_at', '>=', $start)->where('paid_at', '<', $end)->sum('amount_minor')),
                'Okunmamış talepler' => auth()->user()->unreadNotifications()->count(),
                'Kayıtlı hizmet' => Service::count(),
                'Sitede aktif bölge' => ServiceRegion::visibleOnSite()->count(),
                'Yayındaki yorum' => CustomerReview::where('is_published', true)->count(),
            ],
            'serviceActive' => app(SiteContent::class)->get('service_active', true),
            'requests' => ServiceRequest::latest('id')->limit(5)->get(),
            'activities' => AdminActivity::with('user')->latest('id')->limit(5)->get(),
        ];
    }
}
