<?php

namespace Tests\Feature;

use App\Filament\Auth\ChangePassword;
use App\Filament\Pages\ManageSite;
use App\Filament\Resources\CustomerReview\Pages\ManageCustomerReview;
use App\Filament\Resources\Service\Pages\ManageService;
use App\Filament\Resources\ServiceRegion\Pages\ManageServiceRegion;
use App\Models\CustomerReview;
use App\Models\Service;
use App\Models\ServiceRegion;
use App\Models\SiteSetting;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class AdminContentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_admin_routes_are_protected_and_gate_checks_records(): void
    {
        $user = User::factory()->create();

        foreach (['hizmetler', 'bolgeler', 'yorumlar', 'site-ayarlari', 'islem-gecmisi', 'profile'] as $page) {
            $this->get('/admin/'.$page)->assertRedirect('/admin/login');
        }

        $this->actingAs($user);
        foreach (['hizmetler', 'bolgeler', 'yorumlar', 'site-ayarlari', 'islem-gecmisi', 'profile'] as $page) {
            $this->get('/admin/'.$page)->assertForbidden();
        }
        $this->assertFalse($user->can('create', Service::class));
    }

    public function test_service_create_edit_delete_and_public_seo(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin);
        $this->get('/admin/hizmetler')->assertOk();
        config(['site.demo' => false]);

        $page = Livewire::test(ManageService::class)->callAction('create', $this->serviceData())
            ->assertHasNoActionErrors();
        $service = Service::where('slug', 'ornek-servis')->sole();

        $this->get('/hizmetler/ornek-servis')->assertOk()->assertSee('Örnek SEO başlığı')->assertSee('Parça durumuna göre');
        $this->get('/robots.txt')->assertOk()->assertSee("Disallow: /\n", false);
        SiteSetting::whereKey(1)->update(['data' => json_encode(['privacy' => str_repeat('Aydınlatma metni. ', 20)])]);
        app()->forgetScopedInstances();
        $this->get('/sitemap.xml')->assertOk()->assertSee('/hizmetler/ornek-servis');
        $this->get('/robots.txt')->assertOk()->assertSee('Sitemap:');

        $page->callAction(TestAction::make('edit')->table($service), ['is_published' => false])
            ->assertHasNoActionErrors();
        $this->get('/hizmetler/ornek-servis')->assertNotFound();
        $this->get('/sitemap.xml')->assertDontSee('/hizmetler/ornek-servis');

        $page->callAction(TestAction::make('delete')->table($service))->assertHasNoActionErrors();
        $this->assertModelMissing($service);
        $this->assertDatabaseHas('admin_activities', ['user_id' => $admin->id, 'subject' => 'Hizmet #'.$service->id, 'action' => 'Silindi']);
    }

    public function test_regions_and_approved_reviews_publish_and_can_be_removed(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->get('/admin/bolgeler')->assertOk();
        $regions = Livewire::test(ManageServiceRegion::class)->callAction('create', [
            'province' => 'İstanbul', 'district' => 'Örnek İlçe', 'neighborhood' => 'Örnek Mahalle',
            'position' => 1, 'is_active' => true,
        ])->assertHasNoActionErrors();
        $region = ServiceRegion::where('district', 'Örnek İlçe')->sole();
        $this->get('/hizmet-bolgeleri')->assertOk()->assertSee('Örnek Mahalle');
        $regions->callAction(TestAction::make('edit')->table($region), ['is_active' => false])->assertHasNoActionErrors();
        $this->get('/hizmet-bolgeleri')->assertDontSee('Örnek Mahalle');
        $regions->callAction(TestAction::make('delete')->table($region))->assertHasNoActionErrors();
        $this->assertModelMissing($region);

        $this->get('/admin/yorumlar')->assertOk();
        $reviews = Livewire::test(ManageCustomerReview::class)->callAction('create', [
            'display_name' => 'Sentetik Test', 'body' => '<script>Test metni</script>', 'is_published' => false,
        ])->assertHasNoActionErrors();
        $review = CustomerReview::sole();
        $this->get('/')->assertDontSee('Müşteri yorumları');
        $reviews->callAction(TestAction::make('edit')->table($review), ['is_published' => true])->assertHasNoActionErrors();
        $this->get('/')->assertSee('Müşteri yorumları')->assertSee('<script>Test metni</script>')->assertDontSee('<script>Test metni</script>', false);
        $reviews->callAction(TestAction::make('edit')->table($review), ['is_published' => false])->assertHasNoActionErrors();
        $this->get('/')->assertDontSee('Müşteri yorumları');
    }

    public function test_site_settings_are_validated_and_rendered_on_the_site(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->get('/admin/site-ayarlari')->assertOk();
        config(['site.demo' => false]);

        Livewire::test(ManageSite::class)->fillForm([
            'name' => 'Deneme İşletmesi',
            'headline' => 'Yeni ana başlık',
            'phone' => '+12025550100',
            'service_active' => false,
            'indexable' => false,
            'seo' => ['about' => ['title' => 'Yeni sayfa başlığı']],
        ])->call('save')->assertHasNoFormErrors();

        $this->assertSame('Deneme İşletmesi', SiteSetting::findOrFail(1)->data['name']);
        $this->get('/')->assertSee('Yeni ana başlık')->assertSee('Deneme İşletmesi')->assertSee('Servis şu anda geçici olarak kapalı.');
        $this->get('/hakkimizda')->assertSee('Yeni sayfa başlığı')->assertSee('noindex, nofollow');
        $this->get('/robots.txt')->assertSee('Disallow: /')->assertDontSee('Sitemap:');
        $this->get('/sitemap.xml')->assertDontSee('<loc>', false);
        $this->get('/admin')->assertOk()->assertSee('Servis pasif');
        $this->get('/admin/islem-gecmisi')->assertOk()->assertSee('Site ayarları');
    }

    public function test_image_upload_accepts_real_webp_and_rejects_svg_and_oversize_files(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->get('/admin/hizmetler')->assertOk();
        Storage::fake('local');

        $image = file_get_contents(public_path('images/door.webp'));
        Livewire::test(ManageService::class)->callAction('create', $this->serviceData() + [
            'image' => UploadedFile::fake()->createWithContent('ornek.webp', $image),
        ])->assertHasNoActionErrors();
        $service = Service::sole();
        $this->assertMatchesRegularExpression('~^site-media/[a-f0-9-]{36}\.webp$~', $service->image);
        Storage::disk('local')->assertExists($service->image);
        $this->get('/medya/'.basename($service->image))->assertOk()->assertHeader('Content-Type', 'image/webp')->assertHeader('X-Content-Type-Options', 'nosniff');

        Livewire::test(ManageService::class)->callAction('create', array_replace($this->serviceData(), [
            'slug' => 'gecersiz-svg',
            'image' => UploadedFile::fake()->createWithContent('ornek.png', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>'),
        ]))->assertHasActionErrors(['image']);
        Livewire::test(ManageService::class)->callAction('create', array_replace($this->serviceData(), [
            'slug' => 'buyuk-dosya',
            'image' => UploadedFile::fake()->createWithContent('ornek.webp', $image)->size(2049),
        ]))->assertHasActionErrors(['image']);

        $fakeName = Str::uuid().'.png';
        Storage::disk('local')->put('site-media/'.$fakeName, '<script>HTML</script>');
        $this->get('/medya/'.$fakeName)->assertNotFound();
        $this->get('/medya/test.svg')->assertNotFound();
        $this->assertDatabaseCount('services', 1);
    }

    public function test_site_image_path_is_retained_and_cannot_be_replaced_by_a_forged_path(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->get('/admin/site-ayarlari')->assertOk();
        Storage::fake('local');

        Livewire::test(ManageSite::class)->fillForm([
            'logo' => UploadedFile::fake()->createWithContent('logo.webp', file_get_contents(public_path('images/door.webp'))),
        ])->call('save')->assertHasNoFormErrors();
        $logo = SiteSetting::findOrFail(1)->data['logo'];
        $this->get('/')->assertSee('/medya/'.basename($logo));

        Livewire::test(ManageSite::class)->fillForm(['name' => 'Yeni isim'])
            ->call('save')->assertHasNoFormErrors();
        $this->assertSame($logo, SiteSetting::findOrFail(1)->data['logo']);

        $forged = 'site-media/'.Str::uuid().'.webp';
        Storage::disk('local')->put($forged, file_get_contents(public_path('images/door.webp')));
        Livewire::test(ManageSite::class)->fillForm(['logo' => [$forged]])
            ->call('save')->assertHasFormErrors(['logo']);
        $this->assertSame($logo, SiteSetting::findOrFail(1)->data['logo']);
    }

    public function test_password_change_requires_current_password_and_audits_without_values(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->get('/admin/profile')->assertOk();

        Livewire::test(ChangePassword::class)->fillForm([
            'password' => 'Sentetik yeni parola 42',
            'passwordConfirmation' => 'Sentetik yeni parola 42',
            'currentPassword' => 'hatalı parola',
        ])->call('save')->assertHasFormErrors(['currentPassword']);

        Livewire::test(ChangePassword::class)->fillForm([
            'password' => 'Sentetik yeni parola 42',
            'passwordConfirmation' => 'Sentetik yeni parola 42',
            'currentPassword' => 'password',
        ])->call('save')->assertHasNoFormErrors();

        $this->assertTrue(Hash::check('Sentetik yeni parola 42', $admin->fresh()->password));
        $this->assertDatabaseHas('admin_activities', ['user_id' => $admin->id, 'action' => 'Parola değiştirildi']);
    }

    private function serviceData(): array
    {
        return [
            'slug' => 'ornek-servis', 'title' => 'Örnek servis', 'summary' => 'Kısa test açıklaması',
            'description' => 'Sentetik hizmet metni', 'icon' => 'lock', 'position' => 1,
            'is_published' => true, 'price' => 'Parça durumuna göre', 'seo_title' => 'Örnek SEO başlığı',
        ];
    }
}
