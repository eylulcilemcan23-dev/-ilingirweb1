<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\ServiceRegion;
use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\DemoServiceSeeder;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Auth\Pages\Login;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use PragmaRX\Google2FA\Google2FA;
use Tests\TestCase;

class SecuritySeoTest extends TestCase
{
    use RefreshDatabase;

    public function createApplication()
    {
        // Panel rotaları açılışta kaydedildiği için zorunlu 2FA ayarı uygulama başlamadan verilmelidir.
        $required = $this->name() === 'test_required_two_factor_redirects_admin_without_setup';
        putenv('ADMIN_MFA_REQUIRED='.($required ? 'true' : 'false'));
        $_ENV['ADMIN_MFA_REQUIRED'] = $_SERVER['ADMIN_MFA_REQUIRED'] = $required ? 'true' : 'false';

        return parent::createApplication();
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function settings(array $data): void
    {
        SiteSetting::whereKey(1)->update(['data' => json_encode($data)]);
        app()->forgetScopedInstances();
    }

    private function liveBusiness(array $extra = []): Service
    {
        config(['site.demo' => false]);
        $this->settings([
            'name' => 'Örnek Anahtar Servisi',
            'phone' => '+905550000000',
            'whatsapp' => '+905550000000',
            'privacy' => str_repeat('Veri sorumlusu ve başvuru kanalları açıklaması. ', 6),
            ...$extra,
        ]);
        ServiceRegion::query()->update(['is_demo' => false]);

        return Service::create([
            'slug' => 'kapi-acma', 'title' => 'Kapı <b>Açma</b>', 'summary' => 'Kapı açma hizmeti özeti.',
            'description' => 'Açıklama', 'icon' => 'door', 'is_published' => true, 'is_demo' => false,
        ]);
    }

    private function jsonLd(string $html): array
    {
        preg_match_all('~<script type="application/ld\+json">(.*?)</script>~s', $html, $matches);

        return array_map(fn ($json) => json_decode($json, true, flags: JSON_THROW_ON_ERROR), $matches[1]);
    }

    public function test_security_headers_and_private_admin_caching(): void
    {
        $this->get('/')->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy', 'geolocation=(self), camera=(), microphone=(), payment=(), usb=()');

        $login = $this->get('/admin/login')->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $this->assertStringContainsString('no-store', $login->headers->get('Cache-Control'));
        $this->assertNull($login->headers->get('Strict-Transport-Security'));

        config(['app.url' => 'https://ornek.test']);
        $this->get('/')->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
    }

    public function test_two_factor_login_requires_valid_code_and_secrets_are_encrypted(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin);
        $secret = (new Google2FA)->generateSecretKey();
        $admin->saveAppAuthenticationSecret($secret);
        $admin->saveAppAuthenticationRecoveryCodes(['hash-1', 'hash-2']);

        $raw = DB::table('users')->where('id', $admin->id)->first();
        $this->assertStringNotContainsString($secret, $raw->app_authentication_secret);
        $this->assertStringNotContainsString('hash-1', $raw->app_authentication_recovery_codes);
        $this->assertArrayNotHasKey('app_authentication_secret', $admin->fresh()->toArray());
        $this->assertDatabaseHas('admin_activities', ['action' => '2FA açıldı']);
        auth()->logout();

        Livewire::test(Login::class)
            ->fillForm(['email' => $admin->email, 'password' => 'password'])
            ->call('authenticate');
        $this->assertGuest();

        Livewire::test(Login::class)
            ->fillForm(['email' => $admin->email, 'password' => 'password'])
            ->call('authenticate')
            ->set('data.multiFactor.app.code', '000000')
            ->call('authenticate')
            ->assertHasErrors();
        $this->assertGuest();

        Livewire::test(Login::class)
            ->fillForm(['email' => $admin->email, 'password' => 'password'])
            ->call('authenticate')
            ->assertSet('data.email', $admin->email)
            ->set('data.multiFactor.app.code', (new Google2FA)->getCurrentOtp($secret))
            ->call('authenticate');
        $this->assertAuthenticatedAs($admin);
    }

    public function test_required_two_factor_redirects_admin_without_setup(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->assertTrue(Filament::getPanel('admin')->isMultiFactorAuthenticationRequired());
        $this->actingAs($admin)->get('/admin')->assertRedirect();
        $admin->saveAppAuthenticationSecret((new Google2FA)->generateSecretKey());
        $this->get('/admin')->assertOk();
        $this->assertInstanceOf(AppAuthentication::class, Filament::getPanel('admin')->getMultiFactorAuthenticationProviders()['app']);
    }

    public function test_login_is_rate_limited_after_repeated_failures(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $page = Livewire::test(Login::class);
        for ($i = 0; $i < 6; $i++) {
            $page->fillForm(['email' => $admin->email, 'password' => 'yanlis-'.$i])->call('authenticate');
        }
        $page->fillForm(['email' => $admin->email, 'password' => 'password'])->call('authenticate');
        $this->assertGuest();
        $page->assertNotified();
    }

    public function test_demo_mode_blocks_indexing_and_structured_data(): void
    {
        config(['site.demo' => true]);
        $this->seed(DemoServiceSeeder::class);

        $home = $this->get('/?utm_source=x')->assertOk()->assertSee('noindex, nofollow', false)
            ->assertSee('<link rel="canonical" href="'.url('/').'">', false);
        $this->assertSame([], $this->jsonLd($home->getContent()));
        $this->get('/robots.txt')->assertSee("Disallow: /\n", false)->assertDontSee('Sitemap:');
        $this->get('/sitemap.xml')->assertOk()->assertDontSee('<loc>', false);
    }

    public function test_live_site_publishes_service_area_locksmith_schema_without_fake_data(): void
    {
        $service = $this->liveBusiness(['google_site_verification' => 'abcDEF123_-xyz', 'google_analytics_id' => 'G-ABC1234']);

        $home = $this->get('/')->assertOk()
            ->assertSee('index, follow', false)
            ->assertSee('<meta name="google-site-verification" content="abcDEF123_-xyz">', false)
            ->assertSee('data-analytics="G-ABC1234"', false)
            ->assertSee('og:site_name', false)
            ->assertDontSee('googletagmanager', false);
        [$business] = $this->jsonLd($home->getContent());
        $this->assertSame('Locksmith', $business['@type']);
        $this->assertSame('+905550000000', $business['telephone']);
        $this->assertNotEmpty($business['areaServed']);
        foreach (['address', 'aggregateRating', 'review', 'geo'] as $fake) {
            $this->assertArrayNotHasKey($fake, $business);
        }

        $page = $this->get('/hizmetler/kapi-acma')->assertOk()->assertDontSee('<b>Açma</b>', false);
        $schemas = $this->jsonLd($page->getContent());
        $this->assertSame('Service', $schemas[1]['@type']);
        $this->assertSame('Kapı <b>Açma</b>', $schemas[1]['name']);
        $this->assertStringNotContainsString('<b>', $page->getContent());

        $this->get('/sitemap.xml')->assertSee(route('site.service', $service->slug))->assertSee('<lastmod>', false);
        $this->get('/robots.txt')->assertSee('Sitemap: '.route('site.sitemap'))->assertSee('Disallow: /admin');
    }

    public function test_invalid_google_values_are_not_rendered(): void
    {
        $this->liveBusiness(['google_site_verification' => '"><script>', 'google_analytics_id' => 'UA-1"><x']);

        $this->get('/')->assertOk()->assertDontSee('google-site-verification', false)->assertDontSee('data-analytics', false);
    }

    public function test_live_site_without_final_privacy_notice_collects_no_personal_data(): void
    {
        $this->liveBusiness(['privacy' => 'Kısa taslak']);

        $this->get('/iletisim')->assertOk()->assertSee('noindex, nofollow', false)
            ->assertDontSee('name="phone"', false)->assertSee('Şu anda çevrimiçi servis talebi alınamıyor');
        $this->get('/sitemap.xml')->assertDontSee('<loc>', false);
        $this->post('/servis-talebi', [])->assertStatus(302);
        $this->artisan('cilingirweb:yayin-kontrol')->expectsOutputToContain('[EKSİK] Nihai KVKK aydınlatma metni girildi')->assertFailed();
    }

    public function test_contact_buttons_are_disabled_until_real_numbers_exist(): void
    {
        $this->get('/')->assertOk()->assertSee('aria-disabled="true"', false)->assertDontSee('href="tel:', false);

        $this->settings(['phone' => '+905551112233', 'whatsapp' => '905551112233']);
        $this->get('/')->assertSee('href="tel:+905551112233"', false)
            ->assertSee('href="https://wa.me/905551112233?text=Merhaba%2C%20%C3%A7ilingir%20hizmeti%20i%C3%A7in%20yaz%C4%B1yorum."', false)->assertDontSee('aria-disabled="true"', false);
    }

    public function test_turkish_error_pages_and_production_guards(): void
    {
        $this->get('/olmayan-sayfa')->assertNotFound()->assertSee('Sayfa bulunamadı')->assertSee('noindex', false);

        $this->app['env'] = 'production';
        $this->artisan('db:seed', ['--class' => DemoServiceSeeder::class, '--force' => true])->assertSuccessful();
        $this->assertSame(0, Service::count());
        $this->artisan('cilingirweb:yayin-kontrol')->expectsOutputToContain('[EKSİK] SITE_DEMO=false')->assertFailed();
    }

    public function test_public_form_rejects_tampered_values_and_escapes_output(): void
    {
        config(['site.demo' => true]);
        $this->seed(DemoServiceSeeder::class);
        Service::query()->first()->update(['title' => '<script>alert(1)</script>']);

        $this->get('/hizmetler')->assertOk()->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
        $this->get("/hizmetler/' OR 1=1 --")->assertNotFound();
        $this->get('/medya/..%2F..%2F.env')->assertNotFound();
    }
}
