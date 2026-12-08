<?php

namespace App\Providers;

use App\Models\CustomerReview;
use App\Models\Service;
use App\Models\ServiceRegion;
use App\Models\SiteSetting;
use App\Models\User;
use App\Observers\AdminActivityObserver;
use App\Policies\AdminContentPolicy;
use App\Support\SiteContent;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(SiteContent::class);
    }

    public function boot(): void
    {
        foreach ([Service::class, ServiceRegion::class, CustomerReview::class] as $model) {
            Gate::policy($model, AdminContentPolicy::class);
        }

        foreach ([Service::class, ServiceRegion::class, CustomerReview::class, SiteSetting::class, User::class] as $model) {
            $model::observe(AdminActivityObserver::class);
        }
    }
}
