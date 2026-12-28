<?php

declare(strict_types=1);

use App\Exceptions\ApiException;
use App\Models\Central\CentralAdmin;
use App\Models\Central\Tenant;
use App\Models\Central\TenantBackupEvidence;
use App\Models\Central\TenantPurgePlan;
use App\Services\Central\TenantBackupEvidenceVerifier;
use App\Services\Central\TenantPurgeDrill;
use App\Services\Central\TenantPurgeStepProbe;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Redis;

function bindSyntheticPurgePolicy(Application $app): void
{
    config([
        'lpms.tenant_purge.retention_days' => 1,
        'lpms.tenant_purge.backup_retention_days' => 30,
        'lpms.tenant_purge.required_approvals' => 2,
    ]);
    $app->instance(TenantBackupEvidenceVerifier::class, new class implements TenantBackupEvidenceVerifier
    {
        public function verifies(TenantBackupEvidence $evidence): bool
        {
            return $evidence->tenant_id === 'qa-purge'
                && hash_equals(hash('sha256', 'qa-fake-backup-reference'), $evidence->backup_reference_hash)
                && hash_equals(hash('sha256', 'qa-fake-backup-artifact'), $evidence->backup_checksum);
        }
    });
    $app->instance(TenantPurgeStepProbe::class, new class implements TenantPurgeStepProbe
    {
        public function inspect(string $planUuid, string $stepKey, string $attempt): string
        {
            return $stepKey === 'write_tombstone' && Redis::get('qa:purge:probe-visible')
                && Redis::get('qa:purge:effect:'.$planUuid) === $attempt ? 'applied' : 'unknown';
        }
    });
}

function verifyPurgeDrillCrash(CentralAdmin $actor, TenantPurgePlan $plan): void
{
    bindSyntheticPurgePolicy(app());
    $process = proc_open([
        PHP_BINARY, '-d', 'variables_order=EGPCS', __FILE__, (string) $actor->id, (string) $plan->uuid,
    ], [
        0 => ['file', '/dev/null', 'r'],
        1 => ['file', '/qa/results/purge-worker.log', 'a'],
        2 => ['file', '/qa/results/purge-worker.log', 'a'],
    ], $pipes);
    if (! is_resource($process)) {
        throw new RuntimeException('Could not start the disposable purge drill process.');
    }

    try {
        $deadline = microtime(true) + 12;
        while (($attempt = Redis::get('qa:purge:effect:'.$plan->uuid)) === null || $attempt === false) {
            if (! proc_get_status($process)['running'] || microtime(true) >= $deadline) {
                throw new RuntimeException('The fake purge handler did not record its synthetic effect.');
            }
            usleep(50000);
        }
        if (! proc_terminate($process, SIGKILL)) {
            throw new RuntimeException('Could not terminate the disposable purge drill process.');
        }
        proc_close($process);
        $process = null;

        $drill = app(TenantPurgeDrill::class);
        if ($drill->reconcile($actor, $plan->uuid, $attempt)->state !== 'unknown') {
            throw new RuntimeException('The purge drill advanced without accessible effect evidence.');
        }
        try {
            $drill->claim($actor, $plan->uuid);
            throw new RuntimeException('The unresolved purge step was reclaimed.');
        } catch (ApiException $exception) {
            if ($exception->errorCode !== 'PURGE_STEP_UNRESOLVED') {
                throw $exception;
            }
        }

        Redis::set('qa:purge:probe-visible', 'true');
        $reconciled = $drill->reconcile($actor, $plan->uuid, $attempt);
        if ($reconciled->ordered_steps[0]['state'] !== 'succeeded'
            || $drill->claim($actor, $plan->uuid)['key'] !== 'disable_tenant_domains'
            || (int) Redis::get('qa:purge:effect-count') !== 1
            || ! Tenant::withTrashed()->whereKey('qa-purge')->exists()) {
            throw new RuntimeException('The purge drill failed to reconcile exactly one fake effect.');
        }
        echo "Purge drill process SIGKILL: missing evidence blocked progress and one verified fake effect permitted the next step.\n";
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
        throw new RuntimeException('Synthetic purge requires the disposable verification stack.');
    }
    bindSyntheticPurgePolicy($app);
    $plan = TenantPurgePlan::where('tenant_id', 'qa-purge')->findOrFail($argv[2]);
    $actor = CentralAdmin::findOrFail($argv[1]);
    $step = $app->make(TenantPurgeDrill::class)->claim($actor, $plan->uuid);
    if ($step['key'] !== 'write_tombstone') {
        throw new RuntimeException('Unexpected synthetic purge step.');
    }
    Redis::incr('qa:purge:effect-count');
    Redis::set('qa:purge:effect:'.$plan->uuid, $step['attempt']);
    sleep(25);
}
