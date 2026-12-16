<?php

namespace Tests\Feature;

use App\Filament\Resources\ServiceRequest\Pages\ManageServiceRequests;
use App\Models\Service;
use App\Models\User;
use App\Services\ServiceIntake;
use Database\Seeders\DemoServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ServiceRequestDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_delete_unpaid_request(): void
    {
        $this->withoutVite();
        config(['site.demo' => true]);
        $this->seed(DemoServiceSeeder::class);
        $admin = User::factory()->create(['is_admin' => true]);
        $request = app(ServiceIntake::class)->create([
            'name' => 'Sentetik Test', 'phone' => '+12025550123', 'district' => 'Örnek İlçe',
            'address' => 'Sentetik adres', 'service_id' => Service::firstOrFail()->id,
        ], $admin)->fresh();

        $this->actingAs($admin);
        Livewire::test(ManageServiceRequests::class)->callTableAction('delete', $request);
        $this->assertModelMissing($request);
    }
}
