<?php

namespace App\Http\Middleware;

use App\Models\SiteSetting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Panelden açılan bakım modu: ziyaretçiler bakım sayfasını görür,
 * giriş yapmış yönetici siteyi normal gezer. Panel her zaman açıktır.
 */
class SiteMaintenance
{
    private const OPEN = ['admin', 'admin/*', 'livewire/*', 'livewire-*', 'filament/*', 'medya/*', 'build/*', 'up', 'robots.txt', 'storage/*', 'css/*', 'js/*', 'fonts/*', 'images/*'];

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->is(...self::OPEN)) {
            return $next($request);
        }

        try {
            $data = SiteSetting::query()->find(1)?->data ?? [];
        } catch (\Throwable) {
            return $next($request);
        }

        if (empty($data['maintenance']) || $request->user()?->is_admin) {
            return $next($request);
        }

        return response()->view('site.maintenance', ['data' => $data], 503, [
            'Retry-After' => '3600',
            'Cache-Control' => 'no-store',
            'X-Robots-Tag' => 'noindex',
        ]);
    }
}
