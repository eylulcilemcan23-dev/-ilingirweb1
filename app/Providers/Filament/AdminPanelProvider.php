<?php

namespace App\Providers\Filament;

use App\Filament\Auth\ChangePassword;
use App\Filament\Support\LocalAvatarProvider;
use App\Models\SiteSetting;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Contracts\View\View;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->profile(ChangePassword::class, isSimple: false)
            ->multiFactorAuthentication(
                AppAuthentication::make()->brandName(config('site.name'))->recoverable()->recoveryCodeCount(8),
                isRequired: fn (): bool => (bool) config('site.admin_mfa_required'),
            )
            ->databaseTransactions()
            ->databaseNotifications()
            ->databaseNotificationsPollingInterval('10s')
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->brandName(fn (): string => ((string) (SiteSetting::query()->find(1)?->data['name'] ?? config('site.name'))).' Yönetim Paneli')
            ->renderHook(PanelsRenderHook::AUTH_LOGIN_FORM_AFTER, fn (): View => view('filament.giris-tema'))
            ->renderHook(PanelsRenderHook::HEAD_END, fn (): \Illuminate\Support\HtmlString => new \Illuminate\Support\HtmlString('<link rel="manifest" href="/panel.json"><link rel="apple-touch-icon" href="/apple-touch-icon.png"><meta name="apple-mobile-web-app-capable" content="yes"><meta name="mobile-web-app-capable" content="yes"><meta name="apple-mobile-web-app-title" content="Kilit Panel">'))
            ->renderHook(PanelsRenderHook::STYLES_AFTER, fn (): View => view('filament.panel-mobil'))
            ->renderHook(PanelsRenderHook::BODY_END, fn (): View => view('filament.bildirim-sesi'))
            ->renderHook(PanelsRenderHook::BODY_END, fn (): ?View => auth()->check() ? view('filament.alt-menu') : null)
            ->defaultAvatarProvider(LocalAvatarProvider::class)
            ->colors([
                'primary' => Color::Amber,
                'gray' => Color::Slate,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ], isPersistent: true);
    }
}
