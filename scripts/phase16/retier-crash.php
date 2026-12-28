<?php

declare(strict_types=1);

use App\Jobs\Central\RetierTenant;
use App\Models\Central\CentralAdmin;
use App\Models\Central\DurableOperation;
use App\Models\Central\Tenant;
use App\Models\Central\TenantRetierRun;
use App\Models\Tenant\Customer;
use App\Models\Tenant\PointTransaction;
use App\Models\Tenant\Setting;
use App\Models\Tenant\Tier;
use App\Models\Tenant\TierHistory;
use App\Services\Central\DurableOperationRegistry;
use App\Services\Central\TenantRetierRunCoordinator;
use App\Services\Central\TenantRetierService;
use Illuminate\Database\Connection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Str;

/** Called by the HTTP harness after it verifies disposable Compose and database ownership. */
function verifyRetierWorkerCrashes(CentralAdmin $actor, Closure $prepareRequest, Closure $checkResponse, Closure $releaseAfterQueries): void
{
    $tenant = Tenant::create(['id' => 'qa-retier', 'slug' => 'qa-retier', 'name' => 'QA re-tier', 'status' => 'active']);
    $deadline = microtime(true) + 120;
    do {
        $tenant->refresh();
        if ($tenant->provisioningStatus()['state'] === 'failed' || microtime(true) >= $deadline) {
            throw new RuntimeException('The disposable re-tier fixture did not provision.');
        }
        usleep(100000);
    } while (($tenant->getAttribute('provisioning')['state'] ?? null) !== 'ready');

    [$memberId, $baseId, $targetId, $originalBill, $registeredServices] = $tenant->run(function (): array {
        $base = Tier::create(['name_en' => 'QA Base', 'name_my' => 'QA Base', 'slug' => 'qa-base', 'min_points' => 0, 'points_multiplier' => 1, 'sort_order' => 1, 'is_active' => true]);
        $target = Tier::create(['name_en' => 'QA Target', 'name_my' => 'QA Target', 'slug' => 'qa-target', 'min_points' => 500, 'points_multiplier' => 1, 'sort_order' => 2, 'is_active' => true]);
        $member = Customer::create([
            'uuid' => (string) Str::uuid(), 'member_code' => 'QA-RETIER', 'name' => 'QA Re-tier Customer',
            'tier_id' => $base->id, 'is_active' => true, 'phone' => '+959600100002',
            'points_balance' => 600, 'lifetime_points' => 600, 'phone_verified_at' => now(),
        ]);

        Setting::set('points', 'department_formulas', [
            ['department' => 'QA LAB', 'formula' => 'amount / 100'],
            ['department' => 'QA IMAGING', 'formula' => 'amount / 100'],
        ], 'json');
        $services = Setting::get('points', 'department_formulas');
        if (count(array_unique(array_column($services, 'service_id'))) !== 2) {
            throw new RuntimeException('The re-tier fixture did not register distinct service identities.');
        }
        $bill = PointTransaction::create([
            'uuid' => (string) Str::uuid(), 'customer_id' => $member->id, 'type' => 'earn', 'status' => 'success',
            'points' => 600, 'balance_after' => 600, 'reference_type' => 'invoice_bid', 'reference_id' => 'qa-original-retier-bill',
            'department' => 'QA LAB',
        ])->fresh();

        return [$member->id, $base->id, $target->id, $bill->getRawOriginal(), $services];
    });

    $queue = 'qa-retier-crash';
    config([
        'lpms.retier.execution_enabled' => true,
        'queue.default' => 'qa-retier-redis',
        'queue.connections.qa-retier-redis' => [...config('queue.connections.redis'), 'queue' => $queue],
    ]);
    $coordinator = app(TenantRetierRunCoordinator::class);
    $fingerprint = app(TenantRetierService::class)->preview($tenant)['fingerprint'];
    $body = ['fingerprint' => $fingerprint, 'reason' => 'Disposable worker exit verification', 'idempotency_key' => 'qa-retier-crash'];
    $adminToken = $actor->createToken('qa-retier-concurrent', ['central'])->plainTextToken;
    $requests = [];
    foreach ([8080, 8081] as $port) {
        $requests[] = $prepareRequest('central.phase16.test', 'POST', '/api/central/v1/tenants/qa-retier/tiers/retier', $body,
            $adminToken, port: $port, syntheticHeaders: ['Idempotency-Key: qa-retier-crash']);
    }

    DB::beginTransaction();
    Tenant::whereKey('qa-retier')->lockForUpdate()->firstOrFail();
    $responses = $releaseAfterQueries($requests, 'tenants');
    $first = $checkResponse($requests[0], $responses[0], 202)['data']['operation_uuid'];
    $second = $checkResponse($requests[1], $responses[1], 202)['data']['operation_uuid'];
    $run = TenantRetierRun::findOrFail($first);

    if ($first !== $second || Queue::connection('qa-retier-redis')->size($queue) !== 1) {
        throw new RuntimeException('Concurrent re-tier submission did not return the original run and single delivery.');
    }
    echo "Concurrent re-tier submission: one durable run and one initial delivery.\n";

    $startWorker = static function () use ($queue) {
        $process = proc_open([
            PHP_BINARY, '-d', 'variables_order=EGPCS', 'artisan', 'queue:work', 'redis', '--once', '--queue='.$queue,
        ], [
            0 => ['file', '/dev/null', 'r'],
            1 => ['file', '/qa/results/retier-worker.log', 'a'],
            2 => ['file', '/qa/results/retier-worker.log', 'a'],
        ], $pipes, null, [...getenv(), 'LPMS_RETIER_EXECUTION_ENABLED' => 'true']);

        if (! is_resource($process)) {
            throw new RuntimeException('Could not start the independent re-tier worker.');
        }

        return $process;
    };
    $killWorker = static function ($process): void {
        if (! proc_get_status($process)['running'] || ! proc_terminate($process, SIGKILL)) {
            throw new RuntimeException('The independent re-tier worker exited before the injected termination.');
        }
        proc_close($process);
    };
    $waitForLock = static function (Connection $observer, string $table): void {
        $deadline = microtime(true) + 12;
        do {
            foreach ($observer->select('SHOW FULL PROCESSLIST') as $process) {
                $query = strtolower($process->Info ?? '');
                if (str_contains($query, '`'.$table.'`') && str_contains($query, 'for update')) {
                    return;
                }
            }
            usleep(50000);
        } while (microtime(true) < $deadline);

        throw new RuntimeException("The re-tier worker did not reach the $table lock.");
    };

    $tenant->run(function () use ($run, $memberId, $baseId, $targetId, $queue, $startWorker, $killWorker, $waitForLock): void {
        $tenantConnection = DB::connection('tenant');
        $centralConnection = DB::connection('mysql');
        $process = null;

        try {
            $tenantConnection->beginTransaction();
            Customer::whereKey($memberId)->lockForUpdate()->firstOrFail();
            $process = $startWorker();
            $waitForLock($tenantConnection, 'customers');
            $killWorker($process);
            $process = null;
            $tenantConnection->rollBack();

            if ((int) Customer::whereKey($memberId)->value('tier_id') !== $baseId
                || TierHistory::where('customer_id', $memberId)->exists()) {
                throw new RuntimeException('Termination before the tenant commit produced a tier effect.');
            }
            echo "Re-tier worker terminated before tenant commit: no history or assignment change.\n";

            tenancy()->central(fn () => Queue::connection('qa-retier-redis')->pushOn($queue, new RetierTenant($run->uuid, $run->tenant_id)));
            $tenantConnection = DB::connection('tenant');
            $tenantConnection->beginTransaction();
            Customer::whereKey($memberId)->lockForUpdate()->firstOrFail();
            $process = $startWorker();
            $waitForLock($tenantConnection, 'customers');

            $centralConnection->beginTransaction();
            $centralConnection->table('tenant_retier_runs')->where('uuid', $run->uuid)->lockForUpdate()->first();
            $tenantConnection->rollBack();
            $waitForLock($centralConnection, 'tenant_retier_runs');
            $killWorker($process);
            $process = null;
            $centralConnection->rollBack();

            if ((int) Customer::whereKey($memberId)->value('tier_id') !== $targetId
                || (float) Customer::whereKey($memberId)->value('points_balance') !== 600.0
                || TierHistory::where('customer_id', $memberId)->count() !== 1
                || $tenantConnection->table('operation_effect_receipts')->where('operation_uuid', $run->uuid)->count() !== 1
                || $centralConnection->table('tenant_retier_runs')->where('uuid', $run->uuid)->value('state') !== 'running') {
                throw new RuntimeException('Termination after the tenant commit did not preserve one tenant effect and stale Central progress.');
            }
            echo "Re-tier worker terminated after tenant commit but before Central progress: one history and one effect receipt.\n";
        } finally {
            if (is_resource($process)) {
                proc_terminate($process, SIGKILL);
                proc_close($process);
            }
            if ($tenantConnection->transactionLevel() > 0) {
                $tenantConnection->rollBack();
            }
            if ($centralConnection->transactionLevel() > 0) {
                $centralConnection->rollBack();
            }
        }
    });

    if (config('database.redis.cache.host') !== 'redis'
        || config('database.redis.cache.database') === config('database.redis.default.database')) {
        throw new RuntimeException('Disposable application cache is not isolated from the queue.');
    }
    Redis::connection('cache')->flushdb();
    echo "Discarded only the disposable Redis cache database before recovery.\n";

    $recovered = $coordinator->recover(DurableOperation::findOrFail($run->uuid), $actor);
    if ($recovered->state !== 'done' || $recovered->updated !== 1) {
        throw new RuntimeException('Explicit re-tier recovery did not reconcile the persisted tenant effect.');
    }
    $tenant->run(function () use ($memberId, $originalBill, $registeredServices): void {
        $bill = PointTransaction::where('customer_id', $memberId)->sole();
        if ($bill->getRawOriginal() !== $originalBill
            || Setting::get('points', 'department_formulas') !== $registeredServices
            || (float) Customer::whereKey($memberId)->value('points_balance') !== 600.0) {
            throw new RuntimeException('Re-tier recovery changed financial or registered service history.');
        }
    });
    echo "Re-tier recovery reconciled Central progress and preserved points, the original bill and both registered service UUIDs.\n";

    $members = $tenant->run(function () use ($baseId): array {
        return array_map(static fn (int $index): int => Customer::create([
            'uuid' => (string) Str::uuid(), 'member_code' => 'QA-DISPATCH-'.$index, 'name' => 'QA Dispatch Customer '.$index,
            'tier_id' => $baseId, 'is_active' => true, 'phone' => '+95960020000'.$index,
            'points_balance' => 600, 'lifetime_points' => 600,
        ])->id, [1, 2]);
    });
    $fingerprint = app(TenantRetierService::class)->preview($tenant)['fingerprint'];
    $reason = 'Recover the committed operation before dispatch';
    $key = 'qa-retier-before-dispatch';
    $operation = app(DurableOperationRegistry::class)->begin(
        $actor, $tenant->id, 'tenant.retier', $key,
        ['fingerprint' => $fingerprint, 'reason' => $reason],
        plan: ['preview_fingerprint' => $fingerprint],
    )['operation'];
    // Start from the durable state left by a process that exited after the Central commit.
    if (TenantRetierRun::whereKey($operation->uuid)->exists()) {
        throw new RuntimeException('The pre-dispatch fixture already has a materialized run.');
    }
    $dispatchQueue = 'qa-retier-before-dispatch';
    config([
        'queue.default' => 'qa-retier-resume',
        'queue.connections.qa-retier-resume' => [...config('queue.connections.redis'), 'queue' => $dispatchQueue],
    ]);
    $resumed = $coordinator->recover($operation, $actor);
    $replay = $coordinator->submit($tenant, $actor, $fingerprint, $key, $reason);
    if ($resumed->uuid !== $operation->uuid || $replay['run']->uuid !== $operation->uuid || ! $replay['replayed']
        || Queue::connection('qa-retier-resume')->size($dispatchQueue) !== 1) {
        throw new RuntimeException('The pre-dispatch operation was not recovered with exactly one new delivery.');
    }

    $tenant->run(fn () => Customer::whereKey($members[1])->update(['tier_id' => $targetId]));
    $worker = proc_open([
        PHP_BINARY, '-d', 'variables_order=EGPCS', 'artisan', 'queue:work', 'redis', '--once', '--queue='.$dispatchQueue,
    ], [
        0 => ['file', '/dev/null', 'r'],
        1 => ['file', '/qa/results/retier-worker.log', 'a'],
        2 => ['file', '/qa/results/retier-worker.log', 'a'],
    ], $pipes, null, [...getenv(), 'LPMS_RETIER_EXECUTION_ENABLED' => 'true']);
    if (! is_resource($worker)) {
        throw new RuntimeException('Could not start the recovered re-tier delivery.');
    }
    try {
        $deadline = microtime(true) + 30;
        while (proc_get_status($worker)['running'] && microtime(true) < $deadline) {
            usleep(50000);
        }
        $completed = $resumed->fresh();
        if ($completed->state !== 'done' || $completed->updated !== 1 || $completed->skipped !== 1
            || ! $tenant->run(fn (): bool => TierHistory::where('customer_id', $members[0])->count() === 1
                && ! TierHistory::where('customer_id', $members[1])->exists()
                && DB::table('operation_effect_receipts')->where('operation_uuid', $operation->uuid)->count() === 2)) {
            throw new RuntimeException('The recovered worker did not preserve a newer membership change.');
        }
        echo "Re-tier recovered a committed operation before dispatch and preserved a newer membership assignment: one update, one skip.\n";
    } finally {
        if (proc_get_status($worker)['running']) {
            proc_terminate($worker, SIGKILL);
        }
        proc_close($worker);
    }
}
