<?php

namespace App\Support;

use App\Models\Service;
use App\Models\ServiceRegion;

/**
 * Fiziksel dükkânı olmayan mobil çilingir için schema.org verisi.
 * Adres, puan veya yorum üretilmez; yalnızca yönetici panelinde girilen gerçek bilgiler kullanılır.
 */
class StructuredData
{
    public function __construct(private SiteContent $content) {}

    public function businessId(): string
    {
        return route('site.home').'#isletme';
    }

    /** @return array<string, mixed>|null */
    public function business(): ?array
    {
        if (config('site.demo')) {
            return null;
        }

        $phone = preg_replace('/\D/', '', (string) $this->content->get('phone'));
        $areas = ServiceRegion::visibleOnSite()->get(['province', 'district'])
            ->map(fn (ServiceRegion $region) => [
                '@type' => 'AdministrativeArea',
                'name' => $region->district.', '.$region->province,
            ])->values()->all();

        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Locksmith',
            '@id' => $this->businessId(),
            'name' => $this->content->get('name'),
            'url' => route('site.home'),
            'telephone' => $phone ? '+'.$phone : null,
            'email' => $this->content->get('email') ?: null,
            'logo' => SiteImage::url($this->content->get('logo')),
            'image' => SiteImage::url($this->content->get('cover')) ?? asset('images/door.webp'),
            'areaServed' => $areas ?: null,
            'sameAs' => collect($this->content->get('socials', []))->pluck('url')
                ->filter(fn ($url) => is_string($url) && str_starts_with($url, 'https://'))->values()->all() ?: null,
        ], fn ($value) => $value !== null);
    }

    /** @return array<string, mixed>|null */
    public function service(Service $service): ?array
    {
        if (config('site.demo') || $service->is_demo) {
            return null;
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => $service->title,
            'description' => $service->summary,
            'serviceType' => 'Çilingir',
            'url' => route('site.service', $service->slug),
            'provider' => ['@id' => $this->businessId()],
        ];
    }

    /** @return array<string, mixed>|null */
    public function district(ServiceRegion $region): ?array
    {
        if (config('site.demo') || $region->is_demo) {
            return null;
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => $region->district.' Çilingir',
            'serviceType' => 'Çilingir',
            'url' => route('site.district', $region->slug),
            'areaServed' => ['@type' => 'AdministrativeArea', 'name' => $region->district.', '.$region->province],
            'provider' => ['@id' => $this->businessId()],
        ];
    }

    public static function encode(array $data): string
    {
        return json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR);
    }
}
