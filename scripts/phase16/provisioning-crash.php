<?php

declare(strict_types=1);

use App\Exceptions\ApiException;
use App\Jobs\Central\ProvisionTenant;
use App\Models\Central\CentralAdmin;
use App\Models\Central\DurableOperation;
use App\Models\Central\Tenant;
use App\Models\Tenant\Customer;
use App\Models\Tenant\User;
use App\Services\Central\TenantProvisioningService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;

/** Called only after the HTTP harness has verified disposable database ownership. */
function verifyProvisioningWorkerCrash(Tenant $tenant, CentralAdmin $actor, string $staffUuid, string $customerUuid): void
{
    $queue = 'qa-provisioning-crash';
    $priorQueue = config('queue.default');
    config([
        'queue.default' => 'qa-provisioning-redis',
        'queue.connections.qa-provisioning-redis' => [...config('queue.connections.redis'), 'queue' => $queue],
    ]);
    $start = static function () use ($queue) {
        $process = proc_open([
            PHP_BINARY, '-d', 'variables_order=EGPCS', 'artisan', 'queue:work', 'redis', '--once', '--queue='.$queue, '--tries=1',
        ], [
            0 => ['file', '/dev/null', 'r'],
            1 => ['file', '/qa/results/provisioning-worker.log', 'a'],
            2 => ['file', '/qa/results/provisioning-worker.log', 'a'],
        ], $pipes);

        return is_resource($process) ? $process : throw new RuntimeException('Could not start the disposable provisioning worker.');
    };
    $waitForExit = static function ($process): void {
        $deadline = microtime(true) + 12;
        while (proc_get_status($process)['running']) {
            if (microtime(true) >= $deadline) {
                throw new RuntimeException('The disposable provisioning worker did not exit.');
            }
            usleep(50000);
        }
    };

    $crashing = $duplicate = $restarted = null;
    try {
        $tenant->mergeData(['provisioning' => ['state' => 'failed', 'error' => 'Synthetic prior failure']]);
        $service = app(TenantProvisioningService::class);
        $revision = $service->recoveryAssessment($tenant)['revision'];
        $uuid = $service->retry($tenant, $actor, 'qa-provisioning-crash', $revision)['operation']['uuid'];
        $central = DB::connection('mysql');
        $tenantDb = DB::connectUsing('qa_provisioning_observer', $tenant->database()->connection());
        try {
            $tenantDb->statement('LOCK TABLES migrations WRITE');
            try {
                $crashing = $start();
                $deadline = microtime(true) + 12;
                do {
                    $waiting = collect($central->select('SHOW FULL PROCESSLIST'))->contains(
                        fn ($query): bool => str_contains(strtolower($query->State ?? ''), 'metadata lock')
                            && str_contains(strtolower($query->Info ?? ''), 'migrations'),
                    );
                    if ($waiting) {
                        break;
                    }
                    usleep(50000);
                } while (microtime(true) < $deadline);
                if (! $waiting) {
                    throw new RuntimeException('The provisioning worker did not reach the migration lock.');
                }

                Queue::connection('qa-provisioning-redis')->pushOn($queue, new ProvisionTenant($tenant, $uuid));
                $duplicate = $start();
                $waitForExit($duplicate);
                if (DurableOperation::findOrFail($uuid)->steps()->where('step_key', 'tenant_migrations')->value('attempts') !== 1
                    || ! proc_get_status($crashing)['running'] || ! proc_terminate($crashing, SIGKILL)) {
                    throw new RuntimeException('A duplicate delivery affected the active provisioning step.');
                }
                proc_close($crashing);
                $crashing = null;
            } finally {
                $tenantDb->statement('UNLOCK TABLES');
            }
        } finally {
            DB::purge('qa_provisioning_observer');
        }
        Queue::connection('qa-provisioning-redis')->pushOn($queue, new ProvisionTenant($tenant, $uuid));
        $restarted = $start();
        $waitForExit($restarted);
        $operation = DurableOperation::findOrFail($uuid);
        $step = $operation->steps()->where('step_key', 'tenant_migrations')->sole();
        $preserved = $tenant->run(fn (): bool => User::where('uuid', $staffUuid)->exists()
            && Customer::where('uuid', $customerUuid)->exists());
        if ($operation->state !== 'unknown' || $step->state !== 'unknown' || $step->attempts !== 1 || ! $preserved
            || $tenant->fresh()->provisioningStatus()['state'] !== 'failed') {
            throw new RuntimeException('Interrupted provisioning did not preserve data and its unresolved step.');
        }
        try {
            $service->retry($tenant->fresh(), $actor, 'qa-provisioning-conflicting-recovery', $revision);
            throw new RuntimeException('A new provisioning operation replaced an unresolved operation.');
        } catch (ApiException $exception) {
            if ($exception->errorCode !== 'PROVISIONING_RECOVERY_UNRESOLVED') {
                throw $exception;
            }
        }
        echo "Provisioning worker duplicate and SIGKILL: one migration attempt, unknown outcome retained, identities preserved and a second recovery blocked.\n";
    } finally {
        foreach ([$crashing, $duplicate, $restarted] as $process) {
            if (is_resource($process)) {
                if (proc_get_status($process)['running']) {
                    proc_terminate($process, SIGKILL);
                }
                proc_close($process);
            }
        }
        config(['queue.default' => $priorQueue]);
    }
}
