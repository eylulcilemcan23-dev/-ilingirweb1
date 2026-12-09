<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\SiteSetting;
use Database\Seeders\DemoServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_public_pages_render_demo_content_without_invented_contact_details(): void
    {
        config(['site.demo' => true, 'site.phone' => null, 'site.whatsapp' => null]);
        $this->seed(DemoServiceSeeder::class);

        $this->get('/')
            ->assertOk()
            ->assertSee('7/24 Acil')
            ->assertSee('Kapısı Açma')
            ->assertSee('noindex, nofollow')
            ->assertDontSee('Müşteri yorumları')
            ->assertSee('images/ev-kapisi-acma.webp')
            ->assertSee('href="#servis-talebi"', false)
            ->assertDontSee('tel:+');
        $this->get('/hizmetler')->assertOk()->assertSee('örnek içeriktir');
        $this->get('/hizmetler/ev-kapisi-acma')->assertOk()->assertSee('İşlem nasıl ilerler?');
        $this->get('/hizmet-bolgeleri')->assertOk()->assertSee('Örnek hizmet bölgeleri');
        $this->get('/hakkimizda')->assertOk()->assertSee('Servis süreci');
        $this->get('/iletisim')->assertOk()->assertSee('Servis Talebini Gönder')->assertSee('İlçe')->assertSee('Açık Adres')->assertSee('Numara henüz tanımlanmadı.');
        $this->get('/gizlilik-ve-kvkk')->assertOk()->assertSee('İşletme aydınlatma metni');
        $this->post('/iletisim', ['name' => 'Test'])->assertMethodNotAllowed();
    }

    public function test_demo_and_unpublished_records_are_excluded_when_appropriate(): void
    {
        config(['site.demo' => false]);
        $this->seed(DemoServiceSeeder::class);
        SiteSetting::whereKey(1)->update(['data' => json_encode(['privacy' => str_repeat('Aydınlatma metni. ', 20)])]);

        $service = Service::query()->where('slug', 'ev-kapisi-acma')->sole();
        $this->get('/hizmetler/ev-kapisi-acma')->assertNotFound();
        $this->get('/hizmetler')->assertDontSee($service->title);

        $service->update(['is_demo' => false]);
        $this->get('/hizmetler/ev-kapisi-acma')->assertOk();
        $this->get('/hizmetler')->assertSee($service->title)->assertDontSee('noindex, nofollow');

        $service->update(['is_published' => false]);
        $this->get('/hizmetler/ev-kapisi-acma')->assertNotFound();
        $this->get('/hizmetler')->assertDontSee($service->title);
    }
}
