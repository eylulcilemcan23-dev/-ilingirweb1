<?php

namespace Tests\Feature;

use App\Models\ServiceRegion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DistrictPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_district_page_is_published_only_when_enabled(): void
    {
        $region = ServiceRegion::query()->create(['province' => 'Antalya', 'district' => 'Muratpaşa', 'is_active' => true, 'is_demo' => false]);
        $this->assertSame('muratpasa', $region->slug);

        $this->get('/muratpasa-cilingir')->assertNotFound();

        $region->update(['has_page' => true, 'page_text' => "Muratpaşa'ya özel tanıtım."]);
        $this->get('/muratpasa-cilingir')->assertOk()
            ->assertSee('Muratpaşa Çilingir')
            ->assertSee("Muratpaşa'ya özel tanıtım.");
        $this->get('/hizmet-bolgeleri')->assertSee('/muratpasa-cilingir', false);
    }

    public function test_hidden_or_demo_regions_have_no_page(): void
    {
        ServiceRegion::query()->create(['province' => 'Antalya', 'district' => 'Kepez', 'is_active' => false, 'is_demo' => false, 'has_page' => true]);
        $this->get('/kepez-cilingir')->assertNotFound();
    }
}
