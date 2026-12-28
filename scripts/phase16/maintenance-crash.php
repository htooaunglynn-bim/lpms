<?php

declare(strict_types=1);

use App\Models\Central\CentralAdmin;
use App\Models\Central\DurableOperation;
use App\Services\Central\DurableOperationRegistry;
use App\Services\Central\MaintenanceCommandRunner;
use App\Services\Central\SystemMaintenanceService;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Redis;

function verifyMaintenanceWorkerCrash(CentralAdmin $actor, string $token, Closure $request, Closure $prepareRequest, Closure $checkResponse): void
{
    $process = proc_open([
        PHP_BINARY, '-d', 'variables_order=EGPCS', __FILE__, (string) $actor->id,
    ], [
        0 => ['file', '/dev/null', 'r'],
        1 => ['file', '/qa/results/maintenance-worker.log', 'a'],
        2 => ['file', '/qa/results/maintenance-worker.log', 'a'],
    ], $pipes);
    if (! is_resource($process)) {
        throw new RuntimeException('Could not start the independent synthetic maintenance process.');
    }

    try {
        $deadline = microtime(true) + 12;
        while ((int) Redis::get('qa:maintenance:handler-entered') !== 1) {
            if (! proc_get_status($process)['running'] || microtime(true) >= $deadline) {
                throw new RuntimeException('The synthetic maintenance process did not reach its handler.');
            }
            usleep(50000);
        }
        if (! proc_terminate($process, SIGKILL)) {
            throw new RuntimeException('Could not terminate the synthetic maintenance process.');
        }
        proc_close($process);
        $process = null;

        $record = app(DurableOperationRegistry::class)->byKey($actor, null, 'maintenance.cache-clear', 'qa-maintenance-crash');
        $path = '/api/central/v1/system/maintenance';
        $recover = $request('central.phase16.test', 'POST', "$path/operations/{$record->uuid}/recover", 409, [], $token);
        $repeat = $prepareRequest('central.phase16.test', 'POST', "$path/cache-clear", [], $token,
            syntheticHeaders: ['Idempotency-Key: qa-maintenance-crash']);
        $replay = $checkResponse($repeat, curl_exec($repeat), 409);
        $unapproved = $prepareRequest('central.phase16.test', 'POST', "$path/qa-disallowed", [], $token,
            syntheticHeaders: ['Idempotency-Key: qa-disallowed']);
        $checkResponse($unapproved, curl_exec($unapproved), 404);
        $request('central.phase16.test', 'POST', "$path/run-all", 409, [], $token);

        if (($recover['error_code'] ?? null) !== 'MAINTENANCE_OPERATION_UNRESOLVED'
            || ($replay['error_code'] ?? null) !== 'MAINTENANCE_OPERATION_UNRESOLVED'
            || (int) Redis::get('qa:maintenance:handler-entered') !== 1
            || DurableOperation::findOrFail($record->uuid)->steps()->sole()->attempts !== 1) {
            throw new RuntimeException('Interrupted maintenance was rerun or lost its unresolved state.');
        }
        echo "Maintenance process SIGKILL: one synthetic handler invocation, duplicates and unsafe recovery denied.\n";
    } finally {
        if (is_resource($process)) {
            proc_terminate($process, SIGKILL);
            proc_close($process);
        }
    }
}

if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    require 'vendor/autoload.php';
    $app = require 'bootstrap/app.php';
    $app->make(Kernel::class)->bootstrap();
    $database = config('database.connections.mysql.database');
    if (! $app->environment('testing') || config('database.connections.mysql.host') !== 'mysql'
        || ! preg_match('/^test_[a-f0-9]{16}_central$/D', $database) || $database !== getenv('LPMS_TEST_DATABASE')) {
        throw new RuntimeException('Synthetic maintenance requires the disposable verification stack.');
    }

    config([
        'lpms.maintenance.execution_enabled' => true,
        'lpms.maintenance.command_permissions.cache-clear' => 'system.maintain',
    ]);
    $app->instance(MaintenanceCommandRunner::class, new class implements MaintenanceCommandRunner
    {
        public function run(string $key, string $command): array
        {
            if ($key !== 'cache-clear' || $command !== 'cache:clear') {
                throw new RuntimeException('Unexpected synthetic maintenance handler.');
            }
            Redis::incr('qa:maintenance:handler-entered');
            sleep(25);

            return ['ok' => false, 'output' => 'Synthetic process termination was not injected.'];
        }
    });
    $actor = CentralAdmin::findOrFail($argv[1]);
    $app->make(SystemMaintenanceService::class)->execute($actor, 'cache-clear', 'qa-maintenance-crash');
}
