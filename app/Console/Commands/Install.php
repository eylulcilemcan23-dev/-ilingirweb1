<?php

namespace App\Console\Commands;

use App\Models\Service;
use App\Models\ServiceRegion;
use App\Models\User;
use App\Support\HostRequirements;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

/**
 * SSH olmadan cPanel "Cron Jobs" ile bir kez çalıştırılabilen, tekrar çalıştırılması güvenli kurulum komutu.
 * Parola ekrana veya cron e-postasına yazılmaz; yalnızca izni 600 olan özel dosyaya yazılır.
 */
class Install extends Command
{
    protected $signature = 'cilingirweb:kurulum
        {--eposta= : İlk yönetici e-posta adresi (yalnızca hiç yönetici yoksa kullanılır)}
        {--ad=Yönetici : İlk yönetici adı}';

    protected $description = 'Üretim kurulumunu yapar: gereksinimler, uygulama anahtarı, migration, demo temizliği, ilk yönetici ve önbellekler';

    public const CREDENTIAL_FILE = 'app/private/ilk-yonetici-bilgisi.txt';

    public function handle(HostRequirements $requirements): int
    {
        $this->info('CilingirWeb kurulumu başlıyor.');

        $missing = array_keys(array_filter($requirements->checks(), fn (bool $ok) => ! $ok));
        foreach ($missing as $label) {
            $this->error("[EKSİK] $label");
        }
        if ($missing !== []) {
            $this->error('Hosting gereksinimleri karşılanmadan kurulum yapılmadı.');

            return self::FAILURE;
        }
        $this->line('<info>[TAMAM]</info> Hosting gereksinimleri');

        if (blank(config('app.key'))) {
            if (! is_writable(base_path('.env'))) {
                $this->error('.env dosyası bulunamadı veya yazılamıyor. .env.uretim.example dosyasını .env olarak kopyalayın.');

                return self::FAILURE;
            }
            $this->call('key:generate', ['--force' => true]);
        }

        $this->call('config:clear');
        if ($this->call('migrate', ['--force' => true]) !== self::SUCCESS) {
            return self::FAILURE;
        }

        if (! config('site.demo')) {
            $services = Service::query()->where('is_demo', true)->delete();
            $regions = ServiceRegion::query()->where('is_demo', true)->delete();
            $this->line("<info>[TAMAM]</info> Demo kayıtları temizlendi ($services hizmet, $regions bölge)");
        }

        if (! User::query()->where('is_admin', true)->exists()) {
            $result = $this->createFirstAdmin();
            if ($result !== self::SUCCESS) {
                return $result;
            }
        } else {
            $this->line('<info>[TAMAM]</info> Yönetici hesabı mevcut; yeni hesap oluşturulmadı.');
        }

        if (app()->isProduction()) {
            $this->call('optimize');
        }

        $this->newLine();
        $this->info('Kurulum tamamlandı. Yayın öncesi durum:');
        $this->call('cilingirweb:yayin-kontrol');

        return self::SUCCESS;
    }

    private function createFirstAdmin(): int
    {
        $email = Str::lower(trim((string) $this->option('eposta')));
        $name = trim((string) $this->option('ad')) ?: 'Yönetici';
        $validator = Validator::make(compact('email', 'name'), ['email' => ['required', 'email', 'max:255'], 'name' => ['required', 'max:255']]);
        if ($validator->fails()) {
            $this->error('İlk yönetici için geçerli bir --eposta değeri verin. Örnek: --eposta=ad@alanadiniz.com');

            return self::FAILURE;
        }

        $password = Str::password(24, symbols: false);
        $user = new User(['name' => $name, 'email' => $email, 'password' => $password]);
        $user->is_admin = true;
        $user->save();

        $path = storage_path(self::CREDENTIAL_FILE);
        File::ensureDirectoryExists(dirname($path), 0700);
        $old = umask(0077);
        File::put($path, "CilingirWeb ilk yönetici bilgisi\nE-posta: $email\nGeçici parola: $password\n\n"
            ."1. /admin/login adresinden giriş yapın.\n2. İki aşamalı doğrulamayı kurun ve kurtarma kodlarını saklayın.\n"
            ."3. Hesap Güvenliği sayfasından parolayı değiştirin.\n4. BU DOSYAYI SİLİN.\n");
        umask($old);
        chmod($path, 0600);

        $this->line('<info>[TAMAM]</info> İlk yönetici oluşturuldu. Geçici parola yalnızca şu dosyada: storage/'.self::CREDENTIAL_FILE);
        $this->warn('Girişten sonra parolayı değiştirin ve bu dosyayı silin.');

        return self::SUCCESS;
    }
}
