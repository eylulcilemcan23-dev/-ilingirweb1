<?php

use App\Http\Controllers\PublicServiceRequestController;
use App\Http\Controllers\RequestTrackingController;
use App\Models\CustomerReview;
use App\Models\Service;
use App\Models\ServiceRegion;
use App\Support\LaunchReadiness;
use App\Support\SiteContent;
use App\Support\SiteImage;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('site.home', [
    'services' => Service::visibleOnSite()->get(),
    'reviews' => CustomerReview::query()->where('is_published', true)->latest()->get(),
]))->name('site.home');
Route::get('/hizmetler', fn () => view('site.services', ['services' => Service::visibleOnSite()->get()]))->name('site.services');
Route::get('/hizmetler/{slug}', fn (string $slug) => view('site.service', [
    'service' => Service::visibleOnSite()->where('slug', $slug)->firstOrFail(),
]))->name('site.service');
Route::view('/hizmet-bolgeleri', 'site.regions')->name('site.regions');
Route::get('/{district}-cilingir', function (string $district) {
    $region = ServiceRegion::visibleOnSite()->where('has_page', true)->where('slug', $district)->firstOrFail();

    return view('site.district', [
        'region' => $region,
        'services' => Service::visibleOnSite()->get(),
        'others' => ServiceRegion::visibleOnSite()->where('has_page', true)->whereKeyNot($region->getKey())->get(),
    ]);
})->where('district', '[a-z0-9]+(?:-[a-z0-9]+)*')->name('site.district');
Route::view('/hakkimizda', 'site.about')->name('site.about');
Route::get('/iletisim', fn () => view('site.contact', ['services' => Service::visibleOnSite()->get()]))->name('site.contact');
Route::view('/gizlilik-ve-kvkk', 'site.privacy')->name('site.privacy');

Route::get('/medya/{image}', [SiteImage::class, 'show'])
    ->where('image', '[a-f0-9-]{36}\.(jpg|png|webp)')->name('site.media');

Route::get('/robots.txt', function (LaunchReadiness $readiness) {
    $robots = "User-agent: *\nDisallow: /admin\nDisallow: /servis-talebi\n";
    if (! $readiness->isIndexable()) {
        return response($robots."Disallow: /\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    return response($robots.'Sitemap: '.route('site.sitemap')."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
})->name('site.robots');

Route::get('/sitemap.xml', function (LaunchReadiness $readiness) {
    $links = [];
    if ($readiness->isIndexable()) {
        $links = array_map(fn ($page) => ['loc' => route('site.'.$page), 'lastmod' => null], array_keys(SiteContent::PAGES));
        foreach (ServiceRegion::visibleOnSite()->where('has_page', true)->get(['slug', 'updated_at']) as $region) {
            $links[] = ['loc' => route('site.district', $region->slug), 'lastmod' => $region->updated_at?->toAtomString()];
        }
        foreach (Service::visibleOnSite()->get(['slug', 'updated_at']) as $service) {
            $links[] = ['loc' => route('site.service', $service->slug), 'lastmod' => $service->updated_at?->toAtomString()];
        }
    }

    return response()->view('site.sitemap', compact('links'), 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
})->name('site.sitemap');

Route::post('/servis-talebi', [PublicServiceRequestController::class, 'store'])
    ->middleware('throttle:service-intake')->name('site.request.store');
Route::get('/talep-takip', [RequestTrackingController::class, 'show'])->name('site.tracking');
Route::post('/talep-takip', [RequestTrackingController::class, 'lookup'])->middleware('throttle:10,1')->name('site.tracking.lookup');
Route::get('/servis-talebi/alindi', [PublicServiceRequestController::class, 'receipt'])
    ->name('site.request.receipt');
