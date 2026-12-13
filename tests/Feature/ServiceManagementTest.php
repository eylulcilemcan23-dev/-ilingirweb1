<?php

namespace Tests\Feature;

use App\Enums\PaymentMethod;
use App\Enums\ServiceStatus;
use App\Filament\Resources\Customer\Pages\ManageCustomers;
use App\Filament\Resources\ServiceRequest\Pages\ManageServiceRequests;
use App\Filament\Resources\ServiceRequest\Pages\ViewServiceRequest;
use App\Http\Controllers\RequestTrackingController;
use App\Models\Customer;
use App\Models\Service;
use App\Models\ServiceRequest;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\ServiceIntake;
use App\Services\ServiceWorkflow;
use Database\Seeders\DemoServiceSeeder;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\TestCase;

class ServiceManagementTest extends TestCase
{
    use RefreshDatabase;

    private string $sessionToken = 'test-session-token';

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        config(['site.demo' => true]);
        $this->seed(DemoServiceSeeder::class);
    }

    public function test_public_intake_returns_private_receipt_and_notifies_administrators_once(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $regular = User::factory()->create();
        $input = $this->publicInput(['latitude' => '41.010000', 'longitude' => '29.020000']);

        $this->post('/servis-talebi', $input)->assertStatus(303)->assertRedirect('/servis-talebi/alindi');
        $request = ServiceRequest::sole();
        $this->assertSame('41.010000', $request->latitude);
        $this->assertSame('+12025550100', $request->customer->phone);
        $this->assertNotNull($request->privacy_acknowledged_at);
        $this->assertSame(ServiceStatus::New, $request->events()->sole()->status);
        $this->get('/servis-talebi/alindi')->assertOk()->assertSee(RequestTrackingController::code($request->number))
            ->assertDontSee($request->address)->assertDontSee($request->phone);
        $this->get('/servis-talebi/alindi')->assertRedirect('/iletisim');

        $this->post('/servis-talebi', $input)->assertStatus(303);
        $this->post('/servis-talebi', $this->publicInput())->assertStatus(303);
        $this->assertDatabaseCount('service_requests', 1);
        $notification = $admin->unreadNotifications()->sole();
        $this->assertStringNotContainsString($request->phone, json_encode($notification->data));
        $this->assertSame(0, $regular->notifications()->count());
    }

    public function test_invalid_input_inactive_service_spam_and_rate_limit_cannot_create_a_request(): void
    {
        $this->from('/iletisim')->post('/servis-talebi', $this->publicInput([
            'phone' => 'metin', 'privacy' => 0, 'latitude' => '91', 'website' => 'dolu',
        ]))->assertSessionHasErrors(['phone', 'privacy', 'latitude', 'longitude', 'website'], errorBag: 'intake');

        $this->post('/servis-talebi', $this->publicInput(['submission' => 'tum-gecersiz']))
            ->assertSessionHasErrors('submission', errorBag: 'intake');
        $hidden = Service::firstOrFail();
        $hidden->update(['is_published' => false]);
        $this->post('/servis-talebi', $this->publicInput(['service_id' => $hidden->id]))
            ->assertSessionHasErrors('service_id', errorBag: 'intake');
        $hidden->update(['is_published' => true]);

        $settings = SiteSetting::findOrFail(1);
        $settings->update(['data' => $settings->data + ['service_active' => false]]);
        $this->get('/iletisim')->assertSee('çevrimiçi servis talebi alınamıyor')->assertDontSee('Servis Talebini Gönder');
        $this->post('/servis-talebi', $this->publicInput())->assertSessionHasErrors('service_id', errorBag: 'intake');
        $this->post('/servis-talebi', $this->publicInput())->assertSessionHasErrors('service_id', errorBag: 'intake');
        $this->post('/servis-talebi', $this->publicInput())->assertTooManyRequests();
        $this->assertDatabaseCount('service_requests', 0);
        $this->assertDatabaseCount('customers', 0);
    }

    public function test_manual_request_reuses_normalized_customer_and_preserves_historical_address(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->get('/admin/servis-talepleri')->assertOk();
        Livewire::test(ManageServiceRequests::class)->callAction('manual', $this->input(['phone' => '0 (212) 555 01 00']))
            ->assertHasNoActionErrors();
        $manual = ServiceRequest::sole();
        $this->assertSame('phone', $manual->source);
        $this->assertSame($admin->id, $manual->events()->sole()->user_id);

        $this->post('/servis-talebi', $this->publicInput(['phone' => '+90 212 555 01 00', 'address' => 'Yeni örnek adres']))
            ->assertStatus(303);
        $customer = Customer::sole();
        $this->assertSame('+902125550100', $customer->phone);
        $this->assertSame(2, $customer->serviceRequests()->count());
        $this->get('/admin/musteriler/'.$customer->id)->assertOk()->assertSee('Toplam işlem: 2');
        $this->get('/admin/musteriler')->assertOk();
        Livewire::test(ManageCustomers::class)->callAction(TestAction::make('edit')->table($customer), ['address' => 'Düzenlenen müşteri adresi'])
            ->assertHasNoActionErrors();
        $this->assertSame('Düzenlenen müşteri adresi', $customer->fresh()->address);
        $this->assertSame('Sentetik adres 4', $manual->fresh()->address);
    }

    public function test_filament_workflow_progresses_and_payment_is_not_collected_twice(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $job = app(ServiceIntake::class)->create($this->input(), $admin);
        $this->actingAs($admin)->get('/admin/servis-talepleri/'.$job->id)->assertOk()
            ->assertSee('Müşteriyi Ara')->assertSee('Haritada Aç')->assertSee('Durum geçmişi');

        Livewire::test(ViewServiceRequest::class, ['record' => $job->id])
            ->callAction('accept')->assertHasNoActionErrors()
            ->callAction('status', ['status' => 'en_route'])->assertHasNoActionErrors()
            ->callAction('status', ['status' => 'in_progress'])->assertHasNoActionErrors()
            ->callAction('complete')->assertHasNoActionErrors()
            ->callAction('payment', ['amount' => '1200,50', 'payment_method' => 'cash', 'paid' => false])->assertHasNoActionErrors()
            ->callAction('payment', ['amount' => '1200,50', 'payment_method' => 'card', 'paid' => true])->assertHasNoActionErrors();

        $job->refresh();
        $this->assertSame(ServiceStatus::Completed, $job->status);
        $this->assertSame(5, $job->events()->count());
        $this->assertSame(120050, $job->amount_minor);
        $this->assertSame(PaymentMethod::Card, $job->payment_method);
        $this->assertNotNull($job->paid_at);
        $this->get('/admin')->assertOk()->assertSee('1.200,50 TL')->assertSee('Bugünkü tahsilat');

        $this->expectException(ValidationException::class);
        app(ServiceWorkflow::class)->savePayment($job, $admin, ['amount' => '12', 'payment_method' => 'cash', 'paid' => true]);
    }

    public function test_invalid_transitions_payment_and_non_admin_access_are_rejected(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $job = app(ServiceIntake::class)->create($this->input(), $admin);
        $workflow = app(ServiceWorkflow::class);

        foreach ([
            fn () => $workflow->changeStatus($job, $admin, ServiceStatus::Completed),
            fn () => $workflow->changeStatus($job, $admin, ServiceStatus::Cancelled),
            fn () => $workflow->savePayment($job, $admin, ['amount' => '100', 'payment_method' => 'cash', 'paid' => true]),
            fn () => $workflow->savePayment($job, $admin, ['amount' => '0', 'payment_method' => 'cash', 'paid' => true]),
        ] as $action) {
            try {
                $action();
                $this->fail('Geçersiz işlem kabul edildi.');
            } catch (ValidationException) {
                $this->assertSame(ServiceStatus::New, $job->fresh()->status);
            }
        }

        $workflow->changeStatus($job, $admin, ServiceStatus::Cancelled, 'Sentetik iptal nedeni');
        $this->assertEquals('Sentetik iptal nedeni', $job->fresh()->cancel_reason);
        $this->assertNull($job->fresh()->paid_at);
        foreach (['/admin/musteriler/'.$job->customer_id, '/admin/servis-talepleri/'.$job->id] as $url) {
            $this->get($url)->assertRedirect('/admin/login');
        }
        $this->actingAs(User::factory()->create());
        $this->get('/admin/musteriler/'.$job->customer_id)->assertForbidden();
        $this->get('/admin/servis-talepleri/'.$job->id)->assertForbidden();
    }

    private function input(array $overrides = []): array
    {
        return array_replace([
            'name' => 'Sentetik Test', 'phone' => '+12025550100', 'district' => 'Örnek İlçe',
            'address' => 'Sentetik adres 4', 'service_id' => Service::firstOrFail()->id,
            'description' => '<script>sentetik</script>',
        ], $overrides);
    }

    private function publicInput(array $overrides = []): array
    {
        $this->withSession(['_token' => $this->sessionToken]);

        return array_replace($this->input() + [
            'submission' => Crypt::encryptString(Str::uuid().'|'.$this->sessionToken),
            'privacy' => 1,
        ], $overrides);
    }
}
