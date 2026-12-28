<?php

declare(strict_types=1);

use App\Jobs\Central\ReviewTiers;
use App\Models\Central\Tenant;
use App\Models\Tenant\Customer;
use App\Models\Tenant\Tier;
use App\Services\Central\TenantRetierService;
use App\Services\Points\PointsService;
use App\Services\Tiers\Downgrade\Policies;
use App\Services\Tiers\Downgrade\Reviews;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Redis as Connections;
use Illuminate\Support\Str;
use Symfony\Component\Process\Process;

function ensureDrill(bool $result, string $message): void
{
    if (! $result) {
        throw new RuntimeException($message);
    }
}

function untilDrill(Closure $ready, string $message): void
{
    $end = microtime(true) + 30;
    while (! $ready()) {
        ensureDrill(microtime(true) < $end, $message);
        usleep(50000);
    }
}

function startDrill(string ...$args): Process
{
    $process = new Process([PHP_BINARY, '-d', 'variables_order=EGPCS', ...$args], getcwd());
    if (in_array('pause', $args, true)) {
        $process->setEnv(['LPMS_TIER_REVIEWS_PAUSED' => 'true']);
    }
    $process->setTimeout(60);
    $process->start();

    return $process;
}

function horizonDrill(): Process
{
    return startDrill('artisan', 'horizon:work', 'redis', '--queue=td-review', '--once', '--tries=1', '--timeout=60');
}

function awaitDrill(Process $process): void
{
    ensureDrill($process->wait() === 0, 'Child process failed.');
}

$prefix = getenv('TENANT_DB_PREFIX');
ensureDrill(preg_match('#^/tmp/td-http\.[a-zA-Z0-9]{10}$#D', getcwd()) === 1
    && preg_match('/^test_[a-f0-9]{16}_$/D', $prefix) === 1 && getenv('DB_DATABASE') === $prefix.'central'
    && getenv('REDIS_HOST') === getcwd().'/private.sock' && getenv('APP_ENV') === 'testing', 'Disposable fixture required.');
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();
set_exception_handler(static function (Throwable $failure): never {
    fwrite(STDERR, $failure::class.' at '.basename($failure->getFile()).':'.$failure->getLine().PHP_EOL);
    if ($failure::class === RuntimeException::class) {
        fwrite(STDERR, $failure->getMessage().PHP_EOL);
    }
    exit(1);
});
ensureDrill($app->environment('testing') && DB::connection()->getDatabaseName() === $prefix.'central'
    && config('queue.connections.redis.queue') === 'td-review' && config('sms.driver') === 'log'
    && (string) Connections::connection()->client()->info('server')['process_id'] === getenv('TD_REDIS_PID'), 'Fixture configuration changed.');
$tenant = Tenant::findOrFail('qa-retier');
ensureDrill($tenant->database()->getName() === $prefix.'qa-retier', 'Unexpected synthetic tenant name.');
$manual = app(TenantRetierService::class);
if (($argv[1] ?? '') === 'manual') {
    $manual->processDurableChunk($tenant, $argv[2]);
    exit(0);
}
if (($argv[1] ?? '') === 'pause') {
    ensureDrill(config('tier-downgrade.paused') === true, 'Pause was not applied.');
    ReviewTiers::schedule();
    $tenant->run(function (): void {
        ensureDrill(app(Reviews::class)->start('scheduler', 'Paused') === null, 'Paused review started.');
    });
    exit(0);
}
if (($argv[1] ?? '') === 'schedule') {
    ReviewTiers::schedule();
    exit(0);
}
$policies = app(Policies::class);
$operator = (string) Str::uuid();
$activate = static function (array $input) use ($policies, $operator): void {
    $preview = $policies->preview($input);
    ensureDrill($policies->activate($input, $preview['fingerprint'], $operator, 'Disposable review rehearsal')['changed'], 'No activation.');
};
$make = static function (int $number, int $balance = 0): Customer {
    return Customer::create([
        'uuid' => (string) Str::uuid(), 'member_code' => 'TD-'.$number, 'name' => 'Synthetic member',
        'tier_id' => Tier::where('slug', 'qa-target')->sole()->id, 'phone' => '+959700'.sprintf('%06d', $number),
        'points_balance' => $balance, 'lifetime_points' => $balance, 'is_active' => true, 'phone_verified_at' => now(),
    ]);
};
$target = ['downgrade_target' => 'highest_eligible'];
$memberId = $tenant->run(function () use ($activate, $make, $target): int {
    config(['queue.default' => 'sync']);
    $repair = $make(1, 600);
    $activate($target + ['mode' => 'immediate', 'downgrade_notification_enabled' => true]);
    $options = ['--customer' => $repair->id];
    ensureDrill(Artisan::call('points:reconcile-balance', $options) === 0 && (float) $repair->refresh()->points_balance === 600.0, 'Dry run changed points.');
    ensureDrill(Artisan::call('points:reconcile-balance', $options + ['--apply' => true]) === 0, 'Correction failed.');
    ensureDrill((float) $repair->refresh()->points_balance === 0.0 && $repair->tier->slug === 'qa-base'
        && DB::table('tier_cycles')->where('customer_id', $repair->id)->value('activity_at') === null, 'Invalid correction tier or activity.');
    $reviews = app(Reviews::class);
    $reviews->dispatchPending();
    $reviews->dispatchPending();
    ensureDrill(DB::table('notification_logs')->where(['event_code' => 'tier_downgraded', 'customer_id' => $repair->id, 'channel' => 'in_app'])->count() === 1, 'Expected one in-app completion.');
    echo "Repair dry run and debit preserved inactivity evidence. One in-app completion.\n";

    $member = $make(2);
    $activate($target + ['mode' => 'scheduled_review', 'warning_enabled' => true, 'warning_days' => 30]);
    $cycle = DB::table('tier_cycles')->where('customer_id', $member->id);
    $cycle->update(['warning_at' => now('UTC')->subSecond(), 'due_at' => now('UTC')->addDays(30)]);
    $reviews->execute($reviews->start('scheduler', 'Synthetic warning'));
    ensureDrill(DB::table('notification_logs')->where(['event_code' => 'tier_downgrade_warning', 'customer_id' => $member->id, 'channel' => 'in_app'])->count() === 1, 'Expected one in-app warning.');
    $cycle->update(['due_at' => now('UTC')->subSecond()]);

    config(['queue.default' => 'redis']);

    return $member->id;
});
$operation = (string) Str::uuid();
$manual->prepareDurablePlan($tenant, $operation, $manual->preview($tenant)['fingerprint']);
$tenant->run(function () use ($memberId, $operation): void {
    ensureDrill(DB::table('retier_operation_items')->where(['operation_uuid' => $operation, 'customer_id' => $memberId, 'state' => 'pending'])->exists(), 'No manual item.');
    DB::beginTransaction();
    try {
        Customer::whereKey($memberId)->lockForUpdate()->firstOrFail();
        $blocked = static fn (): int => (int) DB::selectOne("SELECT COUNT(*) AS n FROM information_schema.PROCESSLIST WHERE DB = DATABASE() AND ID <> CONNECTION_ID() AND INFO LIKE '%customers%for update%'")->n;
        $manualWorker = startDrill(__FILE__, 'manual', $operation);
        untilDrill(fn () => $blocked() >= 1, 'Manual worker never reached customer lock.');
        awaitDrill(startDrill(__FILE__, 'schedule'));
        $reviewWorker = horizonDrill();
        untilDrill(fn () => $blocked() >= 2, 'Review and manual workers did not overlap.');
    } finally {
        DB::rollBack();
    }
    awaitDrill($manualWorker);
    awaitDrill($reviewWorker);
    ensureDrill(DB::table('tier_histories')->where('customer_id', $memberId)->count() === 1
        && DB::table('tier_histories')->where('customer_id', $memberId)->value('trigger_reason') === 'manual'
        && DB::table('tier_review_runs')->where('state', 'failed')->doesntExist(), 'Manual plan and review conflict.');
    echo "One in-app warning. Two real blocked writers, one manual transition.\n";
});
$ids = $tenant->run(function () use ($activate, $target, $make): array {
    $ids = [];
    for ($i = 3; $i <= 253; $i++) {
        $ids[] = $make($i)->id;
    }
    $start = microtime(true);
    $activate($target + ['mode' => 'inactivity', 'period_days' => 7]);
    echo 'Preview and activation with 251 additional members took '.round(microtime(true) - $start, 3)." seconds.\n";
    DB::table('tier_cycles')->whereIn('customer_id', $ids)->update(['due_at' => now('UTC')->subMinute()]);

    return $ids;
});
ReviewTiers::schedule();
$tenant->run(function () use ($ids): void {
    $histories = DB::table('tier_histories')->whereIn('customer_id', $ids);
    config(['database.connections.td_observer' => DB::connection()->getConfig()]);
    $observer = DB::connection('td_observer');
    DB::beginTransaction();
    try {
        Customer::whereKey($ids[100])->lockForUpdate()->firstOrFail();
        $worker = horizonDrill();
        untilDrill(fn () => $observer->table('tier_histories')->whereIn('customer_id', $ids)->count() === 100, 'No partial progress.');
        $worker->signal(SIGKILL);
        $worker->wait();
        ensureDrill($worker->getTermSignal() === SIGKILL, 'Worker termination failed.');
    } finally {
        DB::rollBack();
    }
    ensureDrill((clone $histories)->count() === 100, 'Partial progress did not survive.');
    $stale = DB::table('tier_review_runs')->where('state', 'running')->sole();
    DB::table('tier_review_runs')->where('uuid', $stale->uuid)->update(['started_at' => now('UTC')->subHours(2)]);
    ensureDrill(app(Reviews::class)->details($stale->uuid)['recovery_eligible'], 'Lost run not recoverable.');
    $start = microtime(true);
    $first = startDrill(__FILE__, 'schedule');
    $second = startDrill(__FILE__, 'schedule');
    awaitDrill($first);
    awaitDrill($second);
    $a = horizonDrill();
    $b = horizonDrill();
    awaitDrill($a);
    awaitDrill($b);
    ensureDrill((clone $histories)->count() === 251 && (clone $histories)->distinct()->count('customer_id') === 251
        && DB::table('tier_decisions')->whereIn('customer_id', $ids)->count() === 251
        && DB::table('tier_cycles')->whereIn('customer_id', $ids)->where('due_at', '<=', now('UTC'))->doesntExist()
        && DB::table('tier_review_runs')->where('state', 'failed')->doesntExist()
        && DB::table('tier_review_runs')->where('state', 'completed')->count() === 4, 'Duplicate or lost review effects.');
    echo 'Horizon worker killed after 100 commits. Dual scheduler and replacement workers reconciled 251 unique effects in '.round(microtime(true) - $start, 3)." seconds.\n";
});

$tenant->run(function () use ($make): void {
    config(['queue.default' => 'sync']);
    $member = $make(254);
    $cycle = DB::table('tier_cycles')->where('customer_id', $member->id);
    $historyCount = DB::table('tier_histories')->count();
    $runCount = DB::table('tier_review_runs')->count();
    $policy = Policies::current();
    $points = app(PointsService::class);
    foreach (['earn' => 600, 'redeem' => 450] as $type => $balance) {
        $cycle->update(['due_at' => now('UTC')->subMinute(), 'inactivity_at' => now('UTC')->subDays(8)]);
        if ($type === 'earn') {
            awaitDrill(startDrill(__FILE__, 'pause'));
            ensureDrill(DB::table('tier_review_runs')->count() === $runCount && $cycle->value('due_at') < now('UTC')->toDateTimeString(), 'Pause consumed work.');
        } else {
            // The ledger stores whole seconds. Test an actual later posting.
            sleep(1);
        }
        awaitDrill(startDrill(__FILE__, 'schedule'));
        DB::beginTransaction();
        try {
            if ($type === 'earn') {
                $points->awardPoints($member, 600, 'Purchase', 'Purchase', referenceType: 'pos_earn');
            } else {
                $points->redeemPoints($member->refresh(), 150, 'Spend', 'Spend');
            }
            $worker = horizonDrill();
            untilDrill(fn () => (int) DB::selectOne("SELECT COUNT(*) AS n FROM information_schema.PROCESSLIST WHERE DB = DATABASE() AND ID <> CONNECTION_ID() AND INFO LIKE '%customers%for update%'")->n >= 1, 'Review failed to wait for posting.');
            DB::commit();
        } catch (Throwable $failure) {
            DB::rollBack();
            throw $failure;
        }
        awaitDrill($worker);
        $runCount++;
        ensureDrill((float) $member->refresh()->points_balance === (float) $balance
            && $member->tier->slug === 'qa-target' && $cycle->value('due_at') > now('UTC')->toDateTimeString()
            && DB::table('tier_review_runs')->count() === $runCount
            && DB::table('tier_review_runs')->where('state', 'failed')->doesntExist()
            && DB::table('tier_decisions')->where('customer_id', $member->id)->doesntExist()
            && DB::table('tier_histories')->count() === $historyCount && Policies::current() === $policy, 'Stale review committed after posting.');
    }
    echo 'Pause preserved due state. Resumed workers waited for real earn and redemption commits, no stale downgrade.'.PHP_EOL;
});

// Select only the Horizon profile. The process inherits APP_ENV=testing and the private socket.
$master = new Process([PHP_BINARY, '-d', 'variables_order=EGPCS', 'artisan', 'horizon', '--environment=uat'], getcwd(), ['REDIS_QUEUE' => 'default']);
$master->start();
try {
    untilDrill(static function () use ($master): bool {
        ensureDrill($master->isRunning(), 'Isolated Horizon master stopped.');
        Artisan::call('horizon:supervisors');
        $output = Artisan::output();

        return str_contains($output, 'supervisor-1') && str_contains($output, 'otp')
            && str_contains($output, 'default') && str_contains($output, 'notifications');
    }, 'The UAT supervisor did not expose all three queues.');
    $run = $tenant->run(fn () => app(Reviews::class)->start('scheduler', 'Private supervisor verification'));
    Queue::connection('redis')->pushOn('default', new ReviewTiers($tenant->id, $run));
    untilDrill(fn () => $tenant->run(fn () => DB::table('tier_review_runs')->where('uuid', $run)->value('state') === 'completed'), 'The default queue was not consumed.');
    echo 'UAT supervisor profile verified on private Redis. All three queues registered and default review completed.'.PHP_EOL;
} finally {
    $master->stop(20, SIGTERM);
}
