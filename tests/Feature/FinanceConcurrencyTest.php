<?php

namespace Tests\Feature;

use App\Enums\ServiceStatus;
use App\Models\FinanceEntry;
use App\Models\Service;
use App\Models\User;
use App\Services\ServiceIntake;
use App\Services\ServiceWorkflow;
use Database\Seeders\DemoServiceSeeder;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Symfony\Component\Process\Process;
use Tests\TestCase;

class FinanceConcurrencyTest extends TestCase
{
    use DatabaseMigrations;

    private ?string $sqliteFile = null;

    protected function beforeRefreshingDatabase(): void
    {
        if (config('database.default') === 'sqlite') {
            $this->sqliteFile = tempnam(sys_get_temp_dir(), 'cilingir-finance-');
            config([
                'database.connections.sqlite.database' => $this->sqliteFile,
                'database.connections.sqlite.busy_timeout' => 5000,
                'database.connections.sqlite.journal_mode' => 'WAL',
            ]);
        }
    }

    protected function tearDown(): void
    {
        try {
            parent::tearDown();
        } finally {
            if ($this->sqliteFile && is_file($this->sqliteFile)) {
                unlink($this->sqliteFile);
            }
        }
    }

    public function test_two_independent_processes_cannot_book_the_same_service_twice(): void
    {
        if (config('database.default') === 'sqlite' && PHP_VERSION_ID < 80400) {
            // Laravel, SQLite IMMEDIATE işlem kipini yalnızca PHP 8.4+ ile uygular; 8.3'te test kararsızdır.
            // Üretim veritabanı MySQL'dir ve bu test MySQL üzerinde her PHP sürümünde çalışır.
            $this->markTestSkipped('SQLite eşzamanlılık testi PHP 8.4 veya üzerini gerektirir. MySQL ile çalıştırın.');
        }

        config(['site.demo' => true]);
        $this->seed(DemoServiceSeeder::class);
        $admin = User::factory()->create(['is_admin' => true]);
        $job = app(ServiceIntake::class)->create([
            'name' => 'Sentetik Test', 'phone' => '+12025550100', 'district' => 'Örnek İlçe',
            'address' => 'Sentetik adres', 'service_id' => Service::firstOrFail()->id,
        ], $admin);

        foreach ([ServiceStatus::Accepted, ServiceStatus::InProgress, ServiceStatus::Completed] as $status) {
            app(ServiceWorkflow::class)->changeStatus($job, $admin, $status);
        }

        $barrier = tempnam(sys_get_temp_dir(), 'cilingir-race-');
        unlink($barrier);
        $slots = ['first', 'second'];
        $processes = array_map(fn ($slot) => new Process([
            PHP_BINARY, base_path('tests/Support/finance-payment-worker.php'), $job->id, $admin->id, $barrier, $slot,
        ], base_path(), [
            'APP_ENV' => 'testing',
            'FINANCE_TEST_CONNECTION' => json_encode(config('database.connections.'.config('database.default')), JSON_THROW_ON_ERROR),
        ], timeout: 15), $slots);

        try {
            foreach ($processes as $process) {
                $process->start();
            }
            $deadline = microtime(true) + 5;
            while ((! is_file($barrier.'.first') || ! is_file($barrier.'.second')) && microtime(true) < $deadline) {
                usleep(10000);
            }
            $this->assertFileExists($barrier.'.first');
            $this->assertFileExists($barrier.'.second');
            touch($barrier);

            $results = [];
            foreach ($processes as $process) {
                $this->assertSame(0, $process->wait(), 'Tahsilat test işlemi başarısız oldu.');
                $results[] = $process->getOutput();
            }

            $this->assertEqualsCanonicalizing(['booked', 'duplicate'], $results);
            $this->assertSame(1, FinanceEntry::booked()->where('service_request_id', $job->id)->count());
            $this->assertSame(1515, $job->fresh()->amount_minor);
        } finally {
            foreach ($processes as $process) {
                $process->stop();
            }
            foreach ([$barrier, $barrier.'.first', $barrier.'.second'] as $file) {
                if (is_file($file)) {
                    unlink($file);
                }
            }
        }
    }
}
