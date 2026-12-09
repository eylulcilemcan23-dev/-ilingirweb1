<?php

use App\Http\Controllers\PublicServiceRequestController;
use App\Models\CustomerReview;
use App\Models\Service;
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
Route::view('/hakkimizda', 'site.about')->name('site.about');
Route::get('/iletisim', fn () => view('site.contact', ['services' => Service::visibleOnSite()->get()]))->name('site.contact');
Route::view('/gizlilik-ve-kvkk', 'site.privacy')->name('site.privacy');

Route::get('/medya/{image}', [SiteImage::class, 'show'])
    ->where('image', '[a-f0-9-]{36}\.(jpg|png|webp)')->name('site.media');

Route::get('/robots.txt', function (SiteContent $content) {
    $robots = "User-agent: *\nDisallow: /admin\n";
    if (config('site.demo') || ! $content->get('indexable', true)) {
        return response($robots."Disallow: /\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    return response($robots.'Sitemap: '.route('site.sitemap')."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
})->name('site.robots');

Route::get('/sitemap.xml', function (SiteContent $content) {
    $links = [];
    if (! config('site.demo') && $content->get('indexable', true)) {
        $links = array_map(fn ($page) => route('site.'.$page), array_keys(SiteContent::PAGES));
        foreach (Service::visibleOnSite()->pluck('slug') as $slug) {
            $links[] = route('site.service', $slug);
        }
    }

    return response()->view('site.sitemap', compact('links'), 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
})->name('site.sitemap');

Route::post('/servis-talebi', [PublicServiceRequestController::class, 'store'])
    ->middleware('throttle:service-intake')->name('site.request.store');
Route::get('/servis-talebi/alindi', [PublicServiceRequestController::class, 'receipt'])
    ->name('site.request.receipt');
