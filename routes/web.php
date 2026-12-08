<?php

use App\Models\Service;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('site.home', ['services' => Service::visibleOnSite()->get()]))->name('site.home');
Route::get('/hizmetler', fn () => view('site.services', ['services' => Service::visibleOnSite()->get()]))->name('site.services');
Route::get('/hizmetler/{slug}', fn (string $slug) => view('site.service', [
    'service' => Service::visibleOnSite()->where('slug', $slug)->firstOrFail(),
]))->name('site.service');
Route::view('/hizmet-bolgeleri', 'site.regions')->name('site.regions');
Route::view('/hakkimizda', 'site.about')->name('site.about');
Route::get('/iletisim', fn () => view('site.contact', ['services' => Service::visibleOnSite()->get()]))->name('site.contact');
Route::view('/gizlilik-ve-kvkk', 'site.privacy')->name('site.privacy');
