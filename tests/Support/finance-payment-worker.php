<?php

declare(strict_types=1);

use App\Models\ServiceRequest;
use App\Models\User;
use App\Services\ServiceWorkflow;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Validation\ValidationException;

require dirname(__DIR__, 2).'/vendor/autoload.php';
$app = require dirname(__DIR__, 2).'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

if (! $app->environment('testing')) {
    exit(2);
}

$connection = json_decode((string) getenv('FINANCE_TEST_CONNECTION'), true, flags: JSON_THROW_ON_ERROR);
config(['database.default' => 'race', 'database.connections.race' => $connection]);
[, $jobId, $adminId, $barrier, $slot] = $argv;

$record = ServiceRequest::findOrFail($jobId);
$admin = User::findOrFail($adminId);
touch($barrier.'.'.$slot);

$deadline = microtime(true) + 8;
while (! is_file($barrier)) {
    if (microtime(true) >= $deadline) {
        exit(3);
    }
    usleep(10000);
}

try {
    $app->make(ServiceWorkflow::class)->savePayment($record, $admin, ['amount' => '15,15', 'paid' => true, 'payment_method' => 'card']);
    echo 'booked';
} catch (ValidationException $error) {
    if (! isset($error->errors()['amount'])) {
        throw $error;
    }
    echo 'duplicate';
}
