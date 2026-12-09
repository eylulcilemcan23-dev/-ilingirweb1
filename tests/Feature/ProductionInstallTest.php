<?php

namespace Tests\Feature;

use App\Console\Commands\Install;
use App\Models\AdminActivity;
use App\Models\ServiceRegion;
use App\Models\User;
use App\Support\HostRequirements;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProductionInstallTest extends TestCase
{
    use RefreshDatabase;

    private string $credentials;

    protected function setUp(): void
    {
        parent::setUp();
        $this->credentials = storage_path(Install::CREDENTIAL_FILE);
        @unlink($this->credentials);
        // Test ortamında derleme çıktısı ve Filament dosyaları olmayabilir; gereksinimleri geçmiş say.
        $this->app->instance(HostRequirements::class, new class extends HostRequirements
        {
            public function checks(): array
            {
                return array_map(fn () => true, parent::checks());
            }
        });
    }

    protected function tearDown(): void
    {
        @unlink($this->credentials);
        parent::tearDown();
    }

    public function test_clean_install_creates_single_admin_with_private_one_time_credentials(): void
    {
        config(['site.demo' => false]);
        $this->assertTrue(ServiceRegion::where('is_demo', true)->exists());

        $this->artisan('cilingirweb:kurulum')->expectsOutputToContain('--eposta')->assertFailed();
        $this->assertSame(0, User::count());

        $this->artisan('cilingirweb:kurulum', ['--eposta' => 'Yonetici@Ornek.test', '--ad' => 'İşletme'])
            ->expectsOutputToContain('İlk yönetici oluşturuldu')
            ->expectsOutputToContain('[EKSİK] İlk yönetici parola dosyası silindi')
            ->assertSuccessful();

        $admin = User::sole();
        $this->assertTrue($admin->is_admin);
        $this->assertSame('yonetici@ornek.test', $admin->email);
        $this->assertSame('600', substr(sprintf('%o', fileperms($this->credentials)), -3));
        preg_match('/Geçici parola: (\S+)/', file_get_contents($this->credentials), $match);
        $this->assertSame(24, strlen($match[1]));
        $this->assertTrue(Hash::check($match[1], $admin->password));
        $this->assertFalse(ServiceRegion::where('is_demo', true)->exists());

        $this->artisan('cilingirweb:kurulum', ['--eposta' => 'ikinci@ornek.test'])
            ->expectsOutputToContain('Yönetici hesabı mevcut')
            ->doesntExpectOutputToContain($match[1])
            ->assertSuccessful();
        $this->assertSame(1, User::count());
    }

    public function test_install_refuses_when_host_requirements_are_missing(): void
    {
        $this->app->instance(HostRequirements::class, new class extends HostRequirements
        {
            public function checks(): array
            {
                return ['PHP eklentisi: pdo_mysql' => false];
            }
        });

        $this->artisan('cilingirweb:kurulum', ['--eposta' => 'a@ornek.test'])
            ->expectsOutputToContain('[EKSİK] PHP eklentisi: pdo_mysql')->assertFailed();
        $this->assertSame(0, User::count());
    }

    public function test_requirements_list_covers_cpanel_extensions_and_build_files(): void
    {
        $labels = implode("\n", array_keys((new HostRequirements)->checks()));
        foreach (['pdo_mysql', 'intl', 'fileinfo', 'mbstring', 'zip', 'public/build/manifest.json', 'bootstrap/cache'] as $needle) {
            $this->assertStringContainsString($needle, $labels);
        }
    }

    public function test_launch_check_requires_two_factor_for_every_admin(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->artisan('cilingirweb:yayin-kontrol')->expectsOutputToContain('[EKSİK] Tüm yöneticilerde 2FA kurulu')->assertFailed();

        $this->actingAs($admin);
        $admin->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');
        $admin->saveAppAuthenticationRecoveryCodes(['a']);
        $admin->saveAppAuthenticationRecoveryCodes(['b']);
        $this->artisan('cilingirweb:yayin-kontrol')->expectsOutputToContain('[TAMAM] Tüm yöneticilerde 2FA kurulu');
        $this->assertSame(['2FA açıldı', 'Kurtarma kodları yenilendi'], AdminActivity::pluck('action')->all());
        $this->assertSame('veya', __('filament-panels::auth/multi-factor/recovery-codes-modal-content.actions.1'));
    }
}
