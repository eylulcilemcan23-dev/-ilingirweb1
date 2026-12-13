<?php

namespace Tests\Feature;

use App\Enums\ServiceStatus;
use App\Http\Controllers\RequestTrackingController;
use App\Models\Customer;
use App\Models\FinanceEntry;
use App\Models\Service;
use App\Models\ServiceRequest;
use App\Models\User;
use App\Services\CustomerEraser;
use App\Services\ServiceIntake;
use App\Services\ServiceWorkflow;
use Database\Seeders\DemoServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrackingAndCustomerEraseTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        config(['site.demo' => true]);
        $this->seed(DemoServiceSeeder::class);
    }

    public function test_customer_tracks_request_with_code_and_phone_only(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $job = $this->job($admin, '+12025550100');
        app(ServiceWorkflow::class)->changeStatus($job, $admin, ServiceStatus::Accepted);
        app(ServiceWorkflow::class)->changeStatus($job, $admin, ServiceStatus::EnRoute);
        $code = RequestTrackingController::code($job->number);

        $this->get('/talep-takip')->assertOk()->assertSee('Takip kodu');
        $this->post('/talep-takip', ['code' => strtolower($code), 'phone' => '+1 202 555 0100'])
            ->assertOk()->assertSee('Yolda')->assertSee('Kabul edildi')->assertDontSee('Sentetik adres')
            ->assertHeader('Cache-Control', 'no-store, private');
        $this->post('/talep-takip', ['code' => $code, 'phone' => '+12025550199'])->assertOk()->assertSee('Talep bulunamadı')->assertDontSee('Yolda');
        $this->post('/talep-takip', ['code' => 'ABC', 'phone' => '+12025550100'])->assertOk()->assertSee('Talep bulunamadı');
    }

    public function test_tracking_is_rate_limited(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->post('/talep-takip', ['code' => 'ZZZZZZ', 'phone' => '+12025550100'])->assertOk();
        }
        $this->post('/talep-takip', ['code' => 'ZZZZZZ', 'phone' => '+12025550100'])->assertStatus(429);
    }

    public function test_customer_without_ledger_is_deleted_with_requests(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $job = $this->job($admin, '+12025550100');

        $this->assertSame(CustomerEraser::DELETED, app(CustomerEraser::class)->erase($job->customer));
        $this->assertDatabaseCount('customers', 0);
        $this->assertDatabaseCount('service_requests', 0);
    }

    public function test_customer_with_ledger_is_anonymized_and_finance_is_kept(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $job = $this->job($admin, '+12025550100');
        $workflow = app(ServiceWorkflow::class);
        foreach ([ServiceStatus::Accepted, ServiceStatus::InProgress, ServiceStatus::Completed] as $status) {
            $workflow->changeStatus($job, $admin, $status);
        }
        $workflow->savePayment($job->fresh(), $admin, ['amount' => '750', 'paid' => true, 'payment_method' => 'cash']);

        $this->assertSame(CustomerEraser::ANONYMIZED, app(CustomerEraser::class)->erase($job->customer));
        $customer = Customer::firstOrFail();
        $request = ServiceRequest::firstOrFail();
        $this->assertSame(CustomerEraser::PLACEHOLDER, $customer->name);
        $this->assertStringNotContainsString('2025550100', $customer->phone.$request->phone);
        $this->assertSame('', $request->address);
        $this->assertSame(75000, (int) FinanceEntry::booked()->sum('amount_minor'));
        $this->post('/talep-takip', ['code' => RequestTrackingController::code($request->number), 'phone' => '+12025550100'])->assertSee('Talep bulunamadı');
    }

    public function test_new_request_notification_link_is_relative_so_admin_session_is_kept(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->job(User::factory()->create(['is_admin' => true]), '+12025550100');

        $url = $admin->notifications()->firstOrFail()->data['actions'][0]['url'];
        $this->assertStringStartsWith('/admin/servis-talepleri/', $url);
    }

    private function job(User $admin, string $phone): ServiceRequest
    {
        return app(ServiceIntake::class)->create([
            'name' => 'Sentetik Test', 'phone' => $phone, 'district' => 'Örnek İlçe',
            'address' => 'Sentetik adres', 'service_id' => Service::firstOrFail()->id,
        ], $admin)->fresh();
    }
}
