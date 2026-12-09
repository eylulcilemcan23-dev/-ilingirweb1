<?php

namespace App\Support;

use App\Console\Commands\Install;
use App\Models\Service;
use App\Models\ServiceRegion;
use App\Models\User;

class LaunchReadiness
{
    public function __construct(private SiteContent $content) {}

    /** Demo kapalıyken nihai KVKK metni girilmeden kişisel veri toplanmaz. */
    public function canCollectPersonalData(): bool
    {
        return (bool) config('site.demo') || $this->hasPrivacyNotice();
    }

    public function hasPrivacyNotice(): bool
    {
        return mb_strlen(trim((string) $this->content->get('privacy'))) >= 200;
    }

    public function isIndexable(): bool
    {
        return ! config('site.demo') && (bool) $this->content->get('indexable', true) && $this->hasPrivacyNotice();
    }

    /** @return array<string, bool> Kontrol adı => geçti mi */
    public function checks(): array
    {
        $phone = preg_replace('/\D/', '', (string) $this->content->get('phone'));
        $whatsapp = preg_replace('/\D/', '', (string) $this->content->get('whatsapp'));

        return [
            'APP_ENV=production' => app()->isProduction(),
            'APP_DEBUG=false' => ! config('app.debug'),
            'APP_KEY tanımlı' => filled(config('app.key')),
            'APP_URL HTTPS' => str_starts_with((string) config('app.url'), 'https://'),
            'SESSION_SECURE_COOKIE=true' => (bool) config('session.secure'),
            'SESSION_ENCRYPT=true' => (bool) config('session.encrypt'),
            'SITE_DEMO=false' => ! config('site.demo'),
            'Yönetici 2FA zorunlu' => (bool) config('site.admin_mfa_required'),
            'İşletme adı girildi' => ! in_array(trim((string) $this->content->get('name')), ['', 'CilingirWeb'], true),
            'Telefon veya WhatsApp girildi' => $phone !== '' || $whatsapp !== '',
            'Nihai KVKK aydınlatma metni girildi' => $this->hasPrivacyNotice(),
            'Gerçek hizmet yayında' => Service::query()->where('is_published', true)->where('is_demo', false)->exists(),
            'Demo hizmet/bölge kaydı yok' => ! Service::query()->where('is_demo', true)->exists()
                && ! ServiceRegion::query()->where('is_demo', true)->exists(),
            'Tüm yöneticilerde 2FA kurulu' => ! User::query()->where('is_admin', true)->whereNull('app_authentication_secret')->exists(),
            'İlk yönetici parola dosyası silindi' => ! is_file(storage_path(Install::CREDENTIAL_FILE)),
            'Gerçek hizmet bölgesi tanımlı' => ServiceRegion::query()->where('is_active', true)->where('is_demo', false)->exists(),
        ];
    }
}
