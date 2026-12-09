<?php

namespace Tests\Feature;

use App\Enums\FinanceKind;
use App\Enums\ServiceStatus;
use App\Filament\Pages\FinanceDashboard;
use App\Filament\Resources\FinanceEntry\Pages\ManageFinanceEntries;
use App\Filament\Resources\ServiceRequest\Pages\ViewServiceRequest;
use App\Models\FinanceEntry;
use App\Models\Service;
use App\Models\ServiceRequest;
use App\Models\User;
use App\Services\FinanceLedger;
use App\Services\FinanceReport;
use App\Services\ServiceIntake;
use App\Services\ServiceWorkflow;
use App\Support\Lira;
use Carbon\CarbonImmutable;
use Database\Seeders\DemoServiceSeeder;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\TestCase;

class FinanceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        config(['site.demo' => true]);
        $this->seed(DemoServiceSeeder::class);
    }

    public function test_manual_income_and_expense_with_turkish_integer_arithmetic(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->get('/admin/finans-hareketleri')->assertOk();

        $table = Livewire::test(ManageFinanceEntries::class);
        $income = $this->entry(['amount' => '1200,10', 'submission_key' => (string) Str::uuid()]);
        $table->callAction('income', $income)->assertHasNoActionErrors();
        $table->callAction('income', $income)->assertHasNoActionErrors();
        $this->assertDatabaseCount('finance_entries', 1);
        $table->callAction('expense', $this->entry(['amount' => '2,59', 'category' => 'fuel', 'payment_method' => null]))
            ->assertHasNoActionErrors();
        $expense = FinanceEntry::where('kind', FinanceKind::Expense)->sole();
        $table->callAction(TestAction::make('edit')->table($expense), [
            'amount' => '2,51', 'description' => 'Güncel yakıt gideri',
        ])->assertHasNoActionErrors();
        $this->assertSame('Güncel yakıt gideri', $expense->fresh()->description);
        $this->assertSame(251, $expense->fresh()->amount_minor);

        $this->get('/admin/finans')->assertOk()->assertSee('1.200,10 TL')->assertSee('1.197,59 TL');
        $result = app(FinanceReport::class)->summary(CarbonImmutable::today(), CarbonImmutable::today());
        $this->assertSame(['income' => 120010, 'expense' => 251], $result['totals']);
        $this->assertSame(119759, $result['net']);
        $this->assertSame(['cash' => 120010, 'card' => 0, 'transfer' => 0], $result['methods']);
        $this->assertSame('−0,09 TL', Lira::format(-9));

        Livewire::test(FinanceDashboard::class)
            ->set('customFrom', today()->subDays(3)->format('d.m.Y'))
            ->set('customTo', today()->subDay()->format('d.m.Y'))
            ->call('applyDateRange')->assertHasNoErrors()->assertSee('Bu dönemde gelir veya gider kaydı yok.')
            ->set('customFrom', today()->format('d.m.Y'))->call('applyDateRange')->assertHasErrors(['customTo']);
    }

    public function test_invalid_amounts_categories_and_unauthorized_finance_are_rejected(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->get('/admin/finans')->assertRedirect('/admin/login');
        $this->get('/admin/finans-hareketleri')->assertRedirect('/admin/login');
        $this->actingAs(User::factory()->create());
        $this->get('/admin/finans')->assertForbidden();
        $this->get('/admin/finans-hareketleri')->assertForbidden();

        $ledger = app(FinanceLedger::class);
        foreach ([['amount' => '-2'], ['amount' => '0'], ['amount' => '3,141'], ['amount' => '1e3'], ['category' => 'service'], ['payment_method' => null]] as $bad) {
            try {
                $ledger->saveManual($admin, FinanceKind::Income, $this->entry($bad));
                $this->fail('Geçersiz finans hareketi kabul edildi.');
            } catch (ValidationException) {
                $this->assertDatabaseCount('finance_entries', 0);
            }
        }
    }

    public function test_service_booking_pending_cancellation_and_payment_correction_history(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $workflow = app(ServiceWorkflow::class);
        $job = $this->job($admin);
        $cancelled = $this->job($admin, false);
        $workflow->changeStatus($cancelled, $admin, ServiceStatus::Cancelled, 'Sentetik iptal');
        $workflow->savePayment($job, $admin, ['amount' => '750,05', 'paid' => false, 'payment_method' => null]);
        $this->assertDatabaseCount('finance_entries', 0);
        $this->assertSame(75005, (int) ServiceRequest::pendingCollection()->sum('amount_minor'));

        $workflow->savePayment($job, $admin, ['amount' => '750,05', 'paid' => true, 'payment_method' => 'card']);
        $job->refresh();
        $initialRevision = $job->payment_revision;
        $this->assertDatabaseHas('finance_entries', ['service_request_id' => $job->id, 'amount_minor' => 75005, 'payment_method' => 'card', 'voided_at' => null]);
        $this->assertDatabaseCount('finance_entries', 1);

        $this->actingAs($admin)->get('/admin/servis-talepleri/'.$job->id)->assertOk();
        Livewire::test(ViewServiceRequest::class, ['record' => $job->id])
            ->callAction('correct_payment', ['amount' => '700,03', 'paid' => true, 'payment_method' => 'transfer', 'reason' => 'Yanlış tutar düzeltildi'])
            ->assertHasNoActionErrors();

        $job->refresh();
        $saved = $job->paymentCorrections()->sole();
        $this->assertSame(75005, $saved->before['amount_minor']);
        $this->assertSame(70003, $saved->after['amount_minor']);
        $this->assertSame($saved->before['paid_at'], $saved->after['paid_at']);
        $this->assertSame($admin->id, $saved->user_id);
        $this->assertDatabaseHas('finance_entries', ['service_request_id' => $job->id, 'amount_minor' => 70003, 'payment_method' => 'transfer']);
        $this->get('/admin/servis-talepleri/'.$job->id)->assertSee('Yanlış tutar düzeltildi');

        try {
            $workflow->correctPayment($job, $admin, [
                'amount' => '99', 'paid' => false, 'reason' => 'Eski ekran', 'revision' => $initialRevision,
            ]);
            $this->fail('Eski sürüm ile düzeltme kabul edildi.');
        } catch (ValidationException) {
            $this->assertSame(70003, $job->fresh()->amount_minor);
        }

        $workflow->correctPayment($job, $admin, [
            'amount' => '700,03', 'paid' => false, 'reason' => 'Tahsilat geri alındı', 'revision' => $job->payment_revision,
        ]);
        $this->assertDatabaseCount('finance_entries', 1);
        $this->assertSame(0, FinanceEntry::booked()->count());
        $this->assertSame(70003, (int) ServiceRequest::pendingCollection()->sum('amount_minor'));
        $workflow->savePayment($job, $admin, ['amount' => '700,03', 'paid' => true, 'payment_method' => 'cash']);
        $this->assertDatabaseCount('finance_entries', 1);
        $this->assertSame(1, FinanceEntry::booked()->count());
        $this->assertSame(2, $job->paymentCorrections()->count());
    }

    public function test_turkish_period_dates_and_monday_buckets_exclude_outside_entries(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-09 12:00:00', 'Europe/Istanbul'));
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin);
        foreach (['2026-11-30' => '900', '2026-12-01' => '10', '2026-12-06' => '2', '2026-12-07' => '3', '2026-12-31' => '5', '2027-01-01' => '800'] as $date => $amount) {
            app(FinanceLedger::class)->saveManual($admin, FinanceKind::Income, $this->entry(['occurred_on' => $date, 'amount' => $amount]));
        }

        Livewire::test(FinanceDashboard::class)
            ->assertSet('customFrom', '01.12.2026')->assertSet('customTo', '31.12.2026')
            ->call('selectPeriod', 'day')->assertSet('customFrom', '09.12.2026')->assertSet('customTo', '09.12.2026')
            ->call('selectPeriod', 'week')->assertSet('customFrom', '07.12.2026')->assertSet('customTo', '13.12.2026')
            ->call('selectPeriod', 'year')->assertSet('customFrom', '01.01.2026')->assertSet('customTo', '31.12.2026');

        $result = app(FinanceReport::class)->summary(CarbonImmutable::parse('2026-12-01'), CarbonImmutable::parse('2026-12-31'));
        $this->assertSame(['income' => 2000, 'expense' => 0], $result['totals']);
        $this->assertSame([
            '01.12' => ['income' => 1200, 'expense' => 0],
            '07.12' => ['income' => 300, 'expense' => 0],
            '28.12' => ['income' => 500, 'expense' => 0],
        ], $result['buckets']);
    }

    private function entry(array $overrides = []): array
    {
        return array_replace([
            'occurred_on' => today()->toDateString(), 'description' => 'Sentetik hareket',
            'category' => 'labor', 'payment_method' => 'cash', 'amount' => '1200,10',
        ], $overrides);
    }

    private function job(User $admin, bool $complete = true): ServiceRequest
    {
        $job = app(ServiceIntake::class)->create([
            'name' => 'Sentetik Test', 'phone' => '+12025550100', 'district' => 'Örnek İlçe',
            'address' => 'Sentetik adres', 'service_id' => Service::firstOrFail()->id,
        ], $admin);

        $workflow = app(ServiceWorkflow::class);
        if ($complete) {
            foreach ([ServiceStatus::Accepted, ServiceStatus::InProgress, ServiceStatus::Completed] as $status) {
                $workflow->changeStatus($job, $admin, $status);
            }
        }

        return $job->fresh();
    }
}
