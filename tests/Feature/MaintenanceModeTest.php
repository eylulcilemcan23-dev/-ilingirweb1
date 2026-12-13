<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MaintenanceModeTest extends TestCase
{
    use RefreshDatabase;

    public function test_maintenance_mode_shows_page_to_visitors_but_not_admins(): void
    {
        SiteSetting::query()->updateOrCreate(['id' => 1], ['data' => ['name' => 'Test Çilingir', 'phone' => '+905521736507', 'maintenance' => true]]);

        $this->get('/')->assertStatus(503)->assertSee('Sitemiz kısa bir bakımda')->assertSee('tel:+905521736507', false);
        $this->get('/iletisim')->assertStatus(503);
        $this->get('/admin/login')->assertOk();

        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->get('/')->assertOk()->assertSee('Bakım modu açık');
    }

    public function test_site_is_open_when_maintenance_is_off(): void
    {
        SiteSetting::query()->updateOrCreate(['id' => 1], ['data' => ['maintenance' => false]]);
        $this->get('/')->assertOk()->assertDontSee('Bakım modu açık');
    }
}
