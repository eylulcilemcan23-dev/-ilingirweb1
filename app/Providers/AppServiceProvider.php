<?php

namespace App\Providers;

use App\Models\Customer;
use App\Models\CustomerReview;
use App\Models\FinanceEntry;
use App\Models\Service;
use App\Models\ServiceRegion;
use App\Models\ServiceRequest;
use App\Models\SiteSetting;
use App\Models\User;
use App\Observers\AdminActivityObserver;
use App\Policies\AdminContentPolicy;
use App\Support\SiteContent;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(SiteContent::class);
    }

    public function boot(): void
    {
        \Filament\Tables\Table::configureUsing(fn (\Filament\Tables\Table $table) => $table->stackedOnMobile());
        if ($this->app->isProduction() && config('app.debug')) {
            // Üretimde hata ayrıntıları ve ortam bilgileri asla gösterilmez.
            config(['app.debug' => false]);
        }

        $publicUrl = config('app.url');
        if (parse_url($publicUrl, PHP_URL_SCHEME) === 'https') {
            URL::useOrigin($publicUrl);
            URL::forceHttps();
        }

        RateLimiter::for('service-intake', fn (Request $request) => Limit::perMinute(5)->by($request->ip()));

        foreach ([Service::class, ServiceRegion::class, CustomerReview::class, Customer::class, ServiceRequest::class, FinanceEntry::class] as $model) {
            Gate::policy($model, AdminContentPolicy::class);
        }

        foreach ([Service::class, ServiceRegion::class, CustomerReview::class, SiteSetting::class, User::class, FinanceEntry::class] as $model) {
            $model::observe(AdminActivityObserver::class);
        }
    }
}
