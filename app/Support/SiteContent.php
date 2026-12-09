<?php

namespace App\Support;

use App\Models\SiteSetting;

class SiteContent
{
    public const PAGES = [
        'home' => 'Ana Sayfa',
        'services' => 'Hizmetler',
        'regions' => 'Hizmet Bölgeleri',
        'about' => 'Hakkımızda',
        'contact' => 'İletişim',
        'privacy' => 'Gizlilik ve KVKK',
    ];

    private ?array $data = null;

    public function get(string $key, mixed $fallback = null): mixed
    {
        $this->data ??= SiteSetting::find(1)?->data ?? [];

        return data_get($this->data, $key) ?? config('site.'.$key, $fallback);
    }
}
