<?php

declare(strict_types=1);

use App\Models\Central\CentralAdmin;
use App\Models\Central\Tenant;
use App\Models\Central\TenantBackupEvidence;
use App\Models\Central\TenantLocation;
use App\Models\Central\TenantPurgePlan;
use App\Models\Tenant\Customer;
use App\Models\Tenant\NotificationLog;
use App\Models\Tenant\PointTransaction;
use App\Models\Tenant\PolicyAndTerm;
use App\Models\Tenant\PolicyAndTermVersion;
use App\Models\Tenant\Redemption;
use App\Models\Tenant\Reward;
use App\Models\Tenant\Setting;
use App\Models\Tenant\Tier;
use App\Models\Tenant\TierHistory;
use App\Models\Tenant\User;
use App\Models\Tenant\Wallet;
use App\Models\Tenant\WalletRefundReview;
use App\Models\Tenant\WalletTransaction;
use App\Services\Content\PolicyAndTermService;
use App\Services\Content\RewardService;
use App\Services\Notifications\NotificationDeliveryLedger;
use App\Services\Points\PointsService;
use App\Services\QR\QrCodeService;
use App\Services\Wallet\RefundReviewService;
use App\Services\Wallet\WalletService;
use App\Support\Lpms\LpmsToken;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();
$cases = [];
$verified = false;
$failure = 'Verification ended before its final assertion.';
register_shutdown_function(static function () use (&$cases, &$verified, &$failure): void {
    $results = new SimpleXMLElement('<testsuite name="Disposable HTTP"> </testsuite>');
    $results['tests'] = count($cases) + 1;
    $results['failures'] = $verified ? 0 : 1;
    foreach ($cases as $name) {
        $results->addChild('testcase')['name'] = $name;
    }
    $summary = $results->addChild('testcase');
    $summary['name'] = 'HTTP and database effect assertions';
    if (! $verified) {
        $summary->addChild('failure')['message'] = $failure;
    }
    $results->asXML('/qa/results/http-smoke.xml');
});
set_exception_handler(static function (Throwable $error) use (&$failure): never {
    fwrite(STDERR, $error::class.' in '.$error->getFile().':'.$error->getLine()."\n");
    if ($error instanceof RuntimeException && in_array($error->getFile(), [
        __FILE__, __DIR__.'/retier-crash.php', __DIR__.'/provisioning-crash.php', __DIR__.'/maintenance-crash.php', __DIR__.'/purge-crash.php',
    ], true)) {
        $failure = $error->getMessage();
        fwrite(STDERR, $failure."\n");
    }
    exit(1);
});

$central = $argv[1] ?? '';
if ($central !== 'central.phase16.test') {
    throw new RuntimeException('Supply the exact disposable Central hostname.');
}
$tenantHosts = ['qa-alpha.phase16.test' => 'qa-alpha', 'qa-beta.phase16.test' => 'qa-beta'];
$db = config('database.connections.mysql.database');
if (! $app->environment('testing')
    || config('database.connections.mysql.host') !== 'mysql'
    || ! preg_match('/^(test_[a-f0-9]{16}_)central$/D', $db, $match)
    || config('tenancy.database.prefix') !== $match[1]
    || config('sms.driver') !== 'log'
    || config('mail.default') !== 'array'
    || getenv('QA_FIXTURE_PASSWORD') === false) {
    throw new RuntimeException('Disposable fixture environment could not be verified.');
}

$prepareRequest = static function (
    string $host,
    string $method,
    string $path,
    ?array $payload = null,
    ?string $token = null,
    int $port = 8080,
    array $syntheticHeaders = [],
) use ($central, $tenantHosts): CurlHandle {
    if (! in_array($port, [8080, 8081], true) || ($host !== $central && ! isset($tenantHosts[$host]))
        || ! preg_match('~^/(up|api/[a-z0-9/_-]+|webhook/notification-receipts/synthetic)(?:\?redemption_uuid=[a-f0-9-]{36}&status=true&location_id=[0-9]+)?$~D', $path)) {
        throw new RuntimeException('HTTP target outside the disposable allowlist.');
    }

    $headers = ['Accept: application/json', 'Content-Type: application/json', ...$syntheticHeaders];
    if ($token !== null) {
        $headers[] = 'Authorization: Bearer '.$token;
    }
    $curl = curl_init("http://$host:$port$path");
    curl_setopt_array($curl, [
        CURLOPT_RESOLVE => ["$host:$port:127.0.0.1"],
        CURLOPT_PROXY => '',
        CURLOPT_NOPROXY => '*',
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_POSTFIELDS => $payload === null ? null : json_encode($payload, JSON_THROW_ON_ERROR),
    ]);

    return $curl;
};

$checkResponse = static function (CurlHandle $curl, string|false $response, int $expected) use (&$cases): array {
    $url = (string) curl_getinfo($curl, CURLINFO_EFFECTIVE_URL);
    $path = (string) parse_url($url, PHP_URL_PATH);
    $host = (string) parse_url($url, PHP_URL_HOST);
    $method = curl_getinfo($curl, CURLINFO_EFFECTIVE_METHOD);
    $status = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
    $ip = curl_getinfo($curl, CURLINFO_PRIMARY_IP);
    curl_close($curl);
    if (! is_string($response) || $ip !== '127.0.0.1' || $status !== $expected) {
        throw new RuntimeException("$method $host$path returned HTTP $status, expected $expected.");
    }
    $cases[] = "$method $host$path HTTP $status";
    echo end($cases)."\n";

    return $path === '/up' || $status === 204 ? [] : json_decode($response, true, flags: JSON_THROW_ON_ERROR);
};

$request = static function (
    string $host,
    string $method,
    string $path,
    int $expected,
    ?array $payload = null,
    ?string $token = null,
) use ($prepareRequest, $checkResponse): array {
    $curl = $prepareRequest($host, $method, $path, $payload, $token);

    return $checkResponse($curl, curl_exec($curl), $expected);
};

$password = getenv('QA_FIXTURE_PASSWORD');
$staffEmail = 'staff@phase16.test';
$phone = '+959600100001';
$staffUuid = Str::uuid()->toString();
$customerUuid = Str::uuid()->toString();

$request($central, 'GET', '/up', 200);
foreach ($tenantHosts as $host => $id) {
    $tenant = Tenant::create(['id' => $id, 'slug' => $id, 'name' => $id, 'status' => 'active']);
    $tenant->domains()->create(['domain' => $host]);
}
foreach ($tenantHosts as $host => $id) {
    $deadline = microtime(true) + 120;
    do {
        $tenant = Tenant::whereHas('domains', fn ($query) => $query->where('domain', $host))->sole();
        $state = data_get($tenant->getAttribute('provisioning'), 'state');
        if ($tenant->id !== $id || $state === 'failed' || microtime(true) >= $deadline) {
            throw new RuntimeException("Disposable tenant $id did not provision: ".($state ?? 'unknown'));
        }
        usleep(250000);
    } while ($state !== 'ready');
    echo "Worker provisioned $id\n";
    $tenant->mergeData(['sms_otp_mode' => 'test', 'features' => ['rewards_catalog' => true, 'pos_integration' => true]]);
    if ($id === 'qa-alpha') {
        $tenant->run(function () use ($staffEmail, $staffUuid, $phone, $customerUuid, $password): void {
            User::create([
                'uuid' => $staffUuid, 'name' => 'QA Staff', 'email' => $staffEmail,
                'password' => $password, 'role' => 'Staff', 'is_active' => true,
            ]);
            $tier = Tier::create([
                'name_en' => 'QA Bronze', 'name_my' => 'QA Bronze', 'slug' => 'qa-bronze',
                'min_points' => 0, 'points_multiplier' => 1, 'is_active' => true, 'sort_order' => 1,
            ]);
            Setting::set('points', 'minimum_invoice_amount', 5000, 'integer');
            Customer::create([
                'tier_id' => $tier->id,
                'uuid' => $customerUuid, 'member_code' => 'QA-CUSTOMER', 'name' => 'QA Customer',
                'phone' => $phone, 'phone_verified_at' => now(), 'is_active' => true, 'points_balance' => 1000,
            ]);
        });
    }
}

foreach ([true, false] as $superAdmin) {
    $email = $superAdmin ? 'admin@phase16.test' : 'viewer@phase16.test';
    CentralAdmin::create(['name' => 'QA Central', 'email' => $email, 'password' => $password, 'is_super_admin' => $superAdmin]);
    $token = $request($central, 'POST', '/api/central/v1/auth/login', 200, compact('email', 'password'))['data']['access_token'];
    $request($central, 'GET', '/api/central/v1/auth/me', 200, token: $token);
    $request($central, 'GET', '/api/central/v1/tenants', $superAdmin ? 200 : 403, token: $token);
    $request($central, 'POST', '/api/central/v1/auth/logout', 200, token: $token);
    $request($central, 'GET', '/api/central/v1/auth/me', 401, token: $token);
}

$alpha = 'qa-alpha.phase16.test';
$beta = 'qa-beta.phase16.test';
$staff = '/api/v1/staff';
$customer = '/api/v1/customer';
$token = $request($alpha, 'POST', "$staff/login", 200, ['email' => $staffEmail, 'password' => $password])['data']['access_token'];
if ($request($alpha, 'GET', "$staff/me", 200, token: $token)['data']['uuid'] !== $staffUuid) {
    throw new RuntimeException('Staff identity differs from the fixture.');
}
$request($beta, 'GET', "$staff/me", 401, token: $token);
$request($alpha, 'POST', "$staff/logout", 200, token: $token);
$request($alpha, 'GET', "$staff/me", 401, token: $token);

$otp = ['phone' => $phone, 'purpose' => 'login'];
$request($alpha, 'POST', "$customer/otp/request", 200, $otp);
$token = $request($alpha, 'POST', "$customer/otp/verify", 200, $otp + ['code' => config('sms.test_otp.code')])['data']['access_token'];
if ($request($alpha, 'GET', "$customer/me", 200, token: $token)['data']['uuid'] !== $customerUuid) {
    throw new RuntimeException('Customer identity differs from the fixture.');
}
$request($beta, 'GET', "$customer/me", 401, token: $token);
Tenant::findOrFail('qa-alpha')->run(fn () => Customer::where('uuid', $customerUuid)->sole()->deviceTokens()->create([
    'device_id' => 'phase16-firebase-fixture',
    'token' => 'qa-firebase-device',
    'platform' => 'android',
    'is_active' => true,
]));
$request($alpha, 'POST', "$customer/firebase/validate", 422, ['device_token' => 'unowned-device'], $token);
$firebaseResult = $request($alpha, 'POST', "$customer/firebase/validate", 200, ['device_token' => 'qa-firebase-device'], $token);
if ($firebaseResult['data']['project_id'] !== 'qa-firebase' || (int) Redis::get('qa:synthetic-firebase:qa-alpha') !== 1) {
    throw new RuntimeException('Synthetic Firebase validation did not reach exactly one fake provider.');
}
echo "Synthetic Firebase: unowned device denied, one fake validation and no external provider request.\n";

// The caller holds a DB lock while HTTP processes reach the production lock boundary.
$releaseAfterQueries = static function (array $requests, string $table, ?Closure $beforeCommit = null): array {
    $connection = DB::connection();
    $connectionId = $connection->selectOne('SELECT CONNECTION_ID() AS id')->id;
    $multi = curl_multi_init();
    foreach ($requests as $request) {
        curl_multi_add_handle($multi, $request);
    }

    try {
        $deadline = microtime(true) + 8;
        do {
            curl_multi_exec($multi, $running);
            $waiting = 0;
            $waitStates = [];
            foreach ($connection->select('SHOW FULL PROCESSLIST') as $process) {
                $query = strtolower($process->Info ?? '');
                if ($process->Id !== $connectionId && $query !== '') {
                    preg_match('/^(?:select .*? from|update|insert into|delete from) `?([a-z][a-z0-9_]*)/s', $query, $tableMatch);
                    $waitStates[] = ($tableMatch[1] ?? $process->Command).':'.$process->State;
                }
                if (str_contains($query, $table) && str_contains($query, 'for update')) {
                    $waiting++;
                }
            }
            if ($waiting === count($requests)) {
                break;
            }
            if ($running) {
                curl_multi_select($multi, 0.05);
            }
        } while ($running && microtime(true) < $deadline);

        if ($waiting !== count($requests)) {
            $statuses = array_map(static fn (CurlHandle $curl): int => curl_getinfo($curl, CURLINFO_RESPONSE_CODE), $requests);
            $codes = array_map(static fn (CurlHandle $curl): mixed => json_decode((string) curl_multi_getcontent($curl), true)['error_code'] ?? null, $requests);
            throw new RuntimeException('Expected '.count($requests)." HTTP processes at $table (HTTP ".implode(', ', $statuses).'; codes '.json_encode($codes).'; processes '.json_encode($waitStates).').');
        }
        $beforeCommit?->__invoke();
        $connection->commit();

        do {
            curl_multi_exec($multi, $running);
            if ($running) {
                curl_multi_select($multi, 0.05);
            }
        } while ($running);

        return array_map(curl_multi_getcontent(...), $requests);
    } finally {
        if ($connection->transactionLevel() > 0) {
            $connection->rollBack();
        }
        foreach ($requests as $request) {
            curl_multi_remove_handle($multi, $request);
        }
        curl_multi_close($multi);
    }
};

$tenant = Tenant::findOrFail('qa-alpha');
$tenant->run(function () use ($alpha, $customer, $token, $prepareRequest, $checkResponse, $releaseAfterQueries): void {
    $reward = Reward::create([
        'name_en' => 'QA Race Reward', 'name_my' => 'QA Race Reward',
        'points_required' => 0, 'stock_quantity' => 1, 'status' => Reward::STATUS_PUBLISHED,
    ]);
    $curl = $prepareRequest($alpha, 'POST', "$customer/rewards/{$reward->id}/redeem", token: $token);
    DB::beginTransaction();
    app(RewardService::class)->delete($reward);
    [$response] = $releaseAfterQueries([$curl], 'rewards');
    $result = $checkResponse($curl, $response, 422);
    if (($result['error_code'] ?? null) !== 'REWARD_UNAVAILABLE'
        || Redemption::where('reward_id', $reward->id)->exists()
        || ! $reward->fresh()->trashed()
        || (int) $reward->fresh()->stock_quantity !== 1) {
        throw new RuntimeException('Reward archive/issuance effect did not reconcile.');
    }
    echo "Independent reward race: archive committed, zero new redemption rows, stock unchanged.\n";
});

// Exercise role deletion against assignment over independent HTTP connections.
$roleToken = CentralAdmin::where('email', 'admin@phase16.test')->sole()->createToken('qa-role-race', ['central'])->plainTextToken;
$roleBase = '/api/central/v1/tenants/qa-alpha/roles';
$roleName = 'qa_race_role';
$role = $request($central, 'POST', $roleBase, 201, ['name' => $roleName, 'reason' => 'Create race fixture'], $roleToken)['data'];
$roleStaffUuid = Str::uuid()->toString();
$tenant->run(function () use ($roleStaffUuid, $password): void {
    $user = User::create([
        'uuid' => $roleStaffUuid, 'name' => 'QA Role Race', 'email' => 'role-race@phase16.test',
        'password' => $password, 'role' => 'cashier', 'is_active' => true,
    ]);
    $user->assignRole('cashier');
});
$roleUrl = "$roleBase/{$role['id']}";
$assignUrl = "/api/central/v1/tenants/qa-alpha/staff/$roleStaffUuid/role";
$roleRequests = [
    $prepareRequest($central, 'DELETE', $roleUrl, ['reason' => 'Race role deletion'], $roleToken),
    $prepareRequest($central, 'PUT', $assignUrl, ['role' => $roleName, 'reason' => 'Race role assignment'], $roleToken, port: 8081),
];
$tenant->run(function () use ($role, $roleRequests, $releaseAfterQueries, $checkResponse, $roleStaffUuid): void {
    DB::beginTransaction();
    DB::table('roles')->where('id', $role['id'])->lockForUpdate()->first();
    $responses = $releaseAfterQueries($roleRequests, 'roles');
    $statuses = array_map(static fn ($handle): int => curl_getinfo($handle, CURLINFO_RESPONSE_CODE), $roleRequests);
    if ($statuses === [200, 422]) {
        $checkResponse($roleRequests[0], $responses[0], 200);
        $checkResponse($roleRequests[1], $responses[1], 422);
    } elseif ($statuses === [422, 200]) {
        $checkResponse($roleRequests[0], $responses[0], 422);
        $checkResponse($roleRequests[1], $responses[1], 200);
    } else {
        throw new RuntimeException('Role deletion and assignment did not serialize: '.json_encode($statuses));
    }
    $storedRole = DB::table('roles')->where('id', $role['id'])->first();
    $user = User::where('uuid', $roleStaffUuid)->sole();
    if (($storedRole->deleted_at !== null) === ($user->role === $role['name'])) {
        throw new RuntimeException('Role deletion left a hidden holder or lost the assignment.');
    }
});
$dep = $request($central, 'GET', "$roleUrl/dependencies", 200, token: $roleToken)['data'];
if ($dep['role']['deleted_at'] === null) {
    $request($central, 'PUT', $assignUrl, 200, ['role' => 'cashier', 'reason' => 'Move race holder'], $roleToken);
    $request($central, 'DELETE', $roleUrl, 200, ['reason' => 'Delete unassigned role'], $roleToken);
    $dep = $request($central, 'GET', "$roleUrl/dependencies", 200, token: $roleToken)['data'];
}
$restore = $prepareRequest($central, 'POST', "$roleUrl/restore", [
    'holder_revision' => $dep['revision'], 'reason' => 'Restore race role',
], $roleToken);
$tenant->run(function () use ($role, $restore, $releaseAfterQueries, $checkResponse, $central, $assignUrl, $roleName, $roleToken, $request): void {
    DB::beginTransaction();
    DB::table('roles')->where('id', $role['id'])->lockForUpdate()->first();
    $request($central, 'PUT', $assignUrl, 422, ['role' => $roleName, 'reason' => 'Assign while deleted'], $roleToken);
    [$response] = $releaseAfterQueries([$restore], 'roles');
    $checkResponse($restore, $response, 200);
});
$raceEmail = 'role-race@phase16.test';
$raceToken = $request($alpha, 'POST', "$staff/login", 200, ['email' => $raceEmail, 'password' => $password])['data']['access_token'];
$request($alpha, 'GET', "$staff/me", 200, token: $raceToken);
$request($central, 'PUT', $assignUrl, 200, ['role' => $roleName, 'reason' => 'Assign restored role'], $roleToken);
$request($alpha, 'GET', "$staff/me", 401, token: $raceToken);
$raceToken = $request($alpha, 'POST', "$staff/login", 200, ['email' => $raceEmail, 'password' => $password])['data']['access_token'];
$staffBase = "/api/central/v1/tenants/qa-alpha/staff/$roleStaffUuid";
$request($central, 'PUT', "$staffBase/password", 200, ['password' => $password.'2', 'reason' => 'Verify password revocation'], $roleToken);
$request($alpha, 'GET', "$staff/me", 401, token: $raceToken);
$raceToken = $request($alpha, 'POST', "$staff/login", 200, ['email' => $raceEmail, 'password' => $password.'2'])['data']['access_token'];
$request($central, 'PUT', "$staffBase/status", 200, ['is_active' => false, 'reason' => 'Verify status revocation'], $roleToken);
$request($alpha, 'GET', "$staff/me", 401, token: $raceToken);
echo "Independent role races and tenant session revocation verified.\n";

$incumbent = CentralAdmin::where('email', 'admin@phase16.test')->sole();
$peer = CentralAdmin::create([
    'name' => 'QA Peer', 'email' => 'peer@phase16.test', 'password' => $password, 'is_super_admin' => true,
]);
$admins = [$incumbent, $peer];
$tokens = array_map(static fn (CentralAdmin $admin): string => $admin->createToken('qa-race', ['central'])->plainTextToken, $admins);
$adminPath = '/api/central/v1/central-admins/';
$requests = [];
foreach ($admins as $index => $admin) {
    $requests[] = $prepareRequest($central, 'PUT', $adminPath.$admin->uuid, ['is_super_admin' => false], $tokens[$index], port: 8080 + $index);
}

DB::beginTransaction();
DB::table('central_admin_security_locks')->where('id', 1)->lockForUpdate()->first();
$responses = $releaseAfterQueries($requests, 'central_admin_security_locks');
if (CentralAdmin::where('is_super_admin', true)->count() !== 1) {
    throw new RuntimeException('Concurrent demotions did not preserve exactly one super administrator.');
}
foreach ($admins as $index => $admin) {
    if ($admin->fresh()->isSuperAdmin()) {
        $result = $checkResponse($requests[$index], $responses[$index], 409);
        if (($result['error_code'] ?? null) !== 'LAST_SUPER_ADMIN') {
            throw new RuntimeException('Concurrent demotion was denied for an unexpected reason.');
        }
        $survivor = $admin;
        $survivingToken = $tokens[$index];
    } else {
        $checkResponse($requests[$index], $responses[$index], 200);
        $request($central, 'GET', '/api/central/v1/auth/me', 401, token: $tokens[$index]);
    }
}
echo "Concurrent Central demotions: one effective change, one revoked token, one eligible super administrator.\n";

$curl = $prepareRequest($central, 'PUT', $adminPath.$survivor->uuid, ['name' => 'Stale token mutation'], $survivingToken);
DB::beginTransaction();
DB::table('central_admin_security_locks')->where('id', 1)->lockForUpdate()->first();
[$response] = $releaseAfterQueries([$curl], 'central_admin_security_locks', fn () => $survivor->tokens()->delete());
$checkResponse($curl, $response, 401);
if ($survivor->fresh()->name !== $survivor->name) {
    throw new RuntimeException('A revoked in-flight bearer token committed an administrator change.');
}
echo "Central stale bearer race: zero committed administrator changes.\n";
$deletionPeer = CentralAdmin::create([
    'name' => 'QA Deletion Peer', 'email' => 'deletion-peer@phase16.test', 'password' => $password, 'is_super_admin' => true,
]);
$deletionTokens = array_map(
    static fn (CentralAdmin $admin): string => $admin->createToken('qa-delete-race', ['central'])->plainTextToken,
    [$survivor, $deletionPeer],
);
$deletions = [
    $prepareRequest($central, 'DELETE', $adminPath.$deletionPeer->uuid, null, $deletionTokens[0]),
    $prepareRequest($central, 'DELETE', $adminPath.$survivor->uuid, null, $deletionTokens[1], port: 8081),
];
DB::beginTransaction();
DB::table('central_admin_security_locks')->where('id', 1)->lockForUpdate()->firstOrFail();
$deletionResponses = $releaseAfterQueries($deletions, 'central_admin_security_locks');
$winner = $survivor->fresh() !== null ? 0 : 1;
$checkResponse($deletions[$winner], $deletionResponses[$winner], 200);
$checkResponse($deletions[1 - $winner], $deletionResponses[1 - $winner], 403);
$request($central, 'GET', '/api/central/v1/auth/me', 401, token: $deletionTokens[1 - $winner]);
if (CentralAdmin::where('is_super_admin', true)->count() !== 1) {
    throw new RuntimeException('Concurrent Central deletion did not preserve one eligible administrator.');
}
$survivor = [$survivor, $deletionPeer][$winner];
echo "Concurrent Central deletions: one target deleted, its in-flight authority rejected and one super administrator retained.\n";
// Both real HTTP writers wait for the same Central row, even though staff is persisted in a tenant database.
$location = $tenant->locations()->create(['name' => 'QA Branch', 'code' => 'QA', 'is_active' => true]);
$tenant->run(function () use ($staffUuid): void {
    $staffUser = User::where('uuid', $staffUuid)->sole();
    $staffUser->update(['role' => 'admin']);
    $staffUser->assignRole('admin');
});
$staffToken = $request($alpha, 'POST', "$staff/login", 200, ['email' => $staffEmail, 'password' => $password])['data']['access_token'];
$locAdminToken = $survivor->createToken('qa-location-race', ['central'])->plainTextToken;
$rolePath = '/api/central/v1/roles';
$roleBody = ['name' => 'qa_sensitive_review', 'permissions' => ['tenant.impersonate']];
$impact = $request($central, 'POST', $rolePath, 409, $roleBody, $locAdminToken);
if (($impact['error_code'] ?? null) !== 'PERMISSION_IMPACT_REVIEW_REQUIRED'
    || ($impact['errors']['permission_impact']['sensitive_permissions'] ?? []) !== ['tenant.impersonate']) {
    throw new RuntimeException('Sensitive Central role creation did not require permission-impact review.');
}
$header = 'Permission-Impact-Revision: '.$impact['errors']['permission_impact']['revision'];
$stale = $prepareRequest($central, 'POST', $rolePath, [...$roleBody, 'permissions' => ['tenant.purge']], $locAdminToken,
    syntheticHeaders: [$header]);
$checkResponse($stale, curl_exec($stale), 409);
$reviewed = $prepareRequest($central, 'POST', $rolePath, $roleBody, $locAdminToken, syntheticHeaders: [$header]);
$checkResponse($reviewed, curl_exec($reviewed), 201);
echo "Central sensitive role review: changed permissions invalidated the revision and the reviewed request succeeded.\n";
$requests = [
    $prepareRequest($alpha, 'PUT', "$staff/users/$staffUuid", ['location_id' => $location->id], $staffToken),
    $prepareRequest($central, 'DELETE', "/api/central/v1/tenants/qa-alpha/locations/{$location->id}", ['reason' => 'Verify location race'], $locAdminToken, port: 8081),
];
DB::beginTransaction();
TenantLocation::whereKey($location->id)->lockForUpdate()->firstOrFail();
$responses = $releaseAfterQueries($requests, 'tenant_locations');
$assigned = $tenant->run(fn () => (int) User::where('uuid', $staffUuid)->sole()->location_id === $location->id);
$active = $location->fresh()->is_active;
if ($active !== $assigned) {
    throw new RuntimeException('The location archive and staff assignment did not reconcile.');
}
$checkResponse($requests[0], $responses[0], $assigned ? 200 : 422);
$checkResponse($requests[1], $responses[1], $assigned ? 409 : 200);
echo 'Independent location race: '.($assigned ? 'staff assignment committed and archive blocked.' : 'archive committed and staff assignment blocked.')."\n";
$archivedLocation = $tenant->locations()->create(['name' => 'QA Retired Branch', 'code' => 'QA-RETIRED', 'is_active' => false]);
$registration = $request($alpha, 'POST', "$customer/register", 422, [
    'name' => 'QA Rejected Registration',
    'phone' => '+959600100010',
    'registered_at_location_id' => $archivedLocation->id,
]);
if (($registration['error_code'] ?? null) !== 'LOCATION_UNAVAILABLE'
    || $tenant->run(fn (): bool => Customer::where('registered_at_location_id', $archivedLocation->id)->exists())) {
    throw new RuntimeException('Customer registration wrote a reference to an archived location.');
}
echo "Customer registration at an archived location was denied with zero customer rows.\n";

$origin = 'https://qa-alpha.phase16.test';
$issued = $request($central, 'POST', "/api/central/v1/tenants/qa-alpha/staff/$staffUuid/impersonate", 200, [
    'audience' => $origin, 'reason' => 'Verify synthetic exchange serialization',
], $locAdminToken)['data'];
$exchange = array_map(
    fn (int $port): CurlHandle => $prepareRequest($alpha, 'POST', "$staff/impersonation/exchange", null, $issued['exchange_token'],
        port: $port, syntheticHeaders: ['Host: '.$alpha, 'Origin: '.$origin]),
    [8080, 8081],
);
DB::beginTransaction();
DB::table('central_admin_security_locks')->where('id', 1)->lockForUpdate()->firstOrFail();
$exchangeResponses = $releaseAfterQueries($exchange, 'central_admin_security_locks');
$winner = curl_getinfo($exchange[0], CURLINFO_RESPONSE_CODE) === 200 ? 0 : 1;
$session = $checkResponse($exchange[$winner], $exchangeResponses[$winner], 200)['data']['session_token'];
$checkResponse($exchange[1 - $winner], $exchangeResponses[1 - $winner], 401);
$request($alpha, 'GET', "$staff/me", 401, token: $session);
foreach ([['GET', 200], ['DELETE', 200], ['GET', 401]] as [$method, $status]) {
    $handle = $prepareRequest($alpha, $method, "$staff/impersonation", null, $session,
        syntheticHeaders: ['Host: '.$alpha, 'Origin: '.$origin]);
    $view = $checkResponse($handle, curl_exec($handle), $status);
    if ($method === 'GET' && $status === 200
        && ($view['data']['actor_uuid'] !== $survivor->uuid || $view['data']['staff_uuid'] !== $staffUuid)) {
        throw new RuntimeException('Impersonation attribution did not match the synthetic actor and target.');
    }
}
echo "Concurrent synthetic impersonation exchange: one session, isolated staff access, correct attribution and immediate termination.\n";
// Exercise the customer, POS and Central contracts over the disposable listener.
$pos = '/api/v1/public/lpms';
$posCredential = LpmsToken::issue($tenant);
$request($alpha, 'GET', "$pos/health", 200, token: $posCredential);
$request($beta, 'GET', "$pos/health", 401, token: $posCredential);
$posLocation = $tenant->locations()->create(['name' => 'QA POS Branch', 'code' => 'QA-POS', 'is_active' => true]);
$scan = $request($alpha, 'GET', "$customer/pos-scan", 200, token: $token)['data']['qr_string'];
$earnBody = [
    'qr_content' => $scan, 'type' => 'earn', 'amount' => 10000, 'reference' => 'qa-bill-earn',
    'location_id' => $posLocation->id,
];
$earned = $request($alpha, 'POST', "$pos/points/process", 200, $earnBody, $posCredential)['data'];
$scan = $request($alpha, 'GET', "$customer/pos-scan", 200, token: $token)['data']['qr_string'];
$redeemed = $request($alpha, 'POST', "$pos/points/process", 200, [
    'qr_content' => $scan, 'type' => 'redeem', 'points' => 10, 'reference' => 'qa-bill-redeem',
    'location_id' => $posLocation->id,
], $posCredential)['data'];
$request($central, 'DELETE', "/api/central/v1/tenants/qa-alpha/locations/{$posLocation->id}", 200, ['reason' => 'Verify retained POS attribution'], $locAdminToken);
$replayedEarn = $request($alpha, 'POST', "$pos/points/process", 200, $earnBody, $posCredential)['data'];
$scan = $request($alpha, 'GET', "$customer/pos-scan", 200, token: $token)['data']['qr_string'];
$archiveDenial = $request($alpha, 'POST', "$pos/points/process", 422, [
    ...$earnBody, 'qr_content' => $scan, 'reference' => 'qa-archived-location-attempt',
], $posCredential);
if (($archiveDenial['error_code'] ?? null) !== 'LOCATION_UNAVAILABLE'
    || ! isset($earned['transaction']['uuid'])
    || ($replayedEarn['transaction']['uuid'] ?? null) !== ($earned['transaction']['uuid'] ?? null)) {
    throw new RuntimeException('POS archived-location denial and prior posting replay did not reconcile.');
}
$cancel = $request($alpha, 'POST', "$pos/bill/cancel", 200, [
    'bill_id' => 'qa-bill-earn', 'redemption_id' => 'qa-bill-redeem',
    'location_id' => $posLocation->id,
], $posCredential)['data'];

$tenant->run(function () use ($customerUuid, $earned, $redeemed, $cancel): void {
    $member = Customer::where('uuid', $customerUuid)->sole();
    if ((float) $earned['points_balance'] !== 1100.0 || (float) $redeemed['points_balance'] !== 1090.0
        || (float) $cancel['points_balance_after'] !== 1000.0 || (float) $member->points_balance !== 1000.0
        || PointTransaction::where('customer_id', $member->id)->count() !== 4 || count($cancel['reversals']) !== 2) {
        throw new RuntimeException('POS earn, redemption and cancellation did not reconcile.');
    }
});
echo "POS and bill cancellation: original balance restored with exactly four distinct ledger entries.\n";

// Race a real QR settlement callback against archiving its Central location.
$tenant->mergeData(['features' => ['point_payment_qr' => true]]);
$qrLocation = $tenant->locations()->create(['name' => 'QA QR Settlement', 'code' => 'QA-QR-SETTLE', 'is_active' => true]);
[$intent, $beforePoints] = $tenant->run(function () use ($customerUuid): array {
    $member = Customer::where('uuid', $customerUuid)->sole();

    return [app(QrCodeService::class)->createPointPaymentIntent($member, 10), (float) $member->points_balance];
});
$claimPath = "$pos/point-payments/claim?redemption_uuid={$intent->uuid}&status=true&location_id={$qrLocation->id}";
$qrRequests = [
    $prepareRequest($alpha, 'GET', $claimPath, token: $posCredential),
    $prepareRequest($central, 'DELETE', "/api/central/v1/tenants/qa-alpha/locations/{$qrLocation->id}",
        ['reason' => 'Verify QR settlement location race'], $locAdminToken, port: 8081),
];
DB::beginTransaction();
TenantLocation::whereKey($qrLocation->id)->lockForUpdate()->firstOrFail();
$qrResponses = $releaseAfterQueries($qrRequests, 'tenant_locations');
$claimStatus = curl_getinfo($qrRequests[0], CURLINFO_RESPONSE_CODE);
if (! in_array($claimStatus, [200, 422], true)) {
    throw new RuntimeException("Unexpected QR settlement status $claimStatus.");
}
$checkResponse($qrRequests[0], $qrResponses[0], $claimStatus);
$checkResponse($qrRequests[1], $qrResponses[1], 200);
$tenant->run(function () use ($intent, $customerUuid, $beforePoints, $claimStatus): void {
    $stored = Redemption::where('uuid', $intent->uuid)->sole();
    $balance = (float) Customer::where('uuid', $customerUuid)->sole()->points_balance;
    if (($stored->status === 'validated') !== ($claimStatus === 200)
        || $balance !== $beforePoints - ($claimStatus === 200 ? 10 : 0)) {
        throw new RuntimeException('QR settlement and location archive did not reconcile.');
    }
});
if ($claimStatus === 200) {
    $request($alpha, 'GET', $claimPath, 200, token: $posCredential);
} else {
    $denied = $request($alpha, 'GET', $claimPath, 422, token: $posCredential);
    if (($denied['error_code'] ?? null) !== 'LOCATION_UNAVAILABLE') {
        throw new RuntimeException('Archived QR settlement was not denied.');
    }
}
echo "Independent QR settlement/location archive: one posting or denial, with safe replay.\n";

$pdf = "%PDF-1.4\n% Phase 16 synthetic fixture\n%%EOF\n";
[$policy, $version] = $tenant->run(function () use ($pdf): array {
    $policy = app(PolicyAndTermService::class)->create(PolicyAndTerm::TYPE_POLICY, [
        'title_en' => 'QA Historical Policy', 'title_my' => 'QA Historical Policy', 'status' => 'inactive',
    ], ['file' => UploadedFile::fake()->createWithContent('fixture.pdf', $pdf)], null);
    $version = PolicyAndTermVersion::where('document_id', $policy->id)->sole();

    return [$policy->id, $version->uuid];
});
$historyUrl = "/api/central/v1/tenants/qa-alpha/policies/$policy/versions/$version/file";
$request($central, 'GET', $historyUrl, 401);
$curl = $prepareRequest($central, 'GET', $historyUrl, token: $locAdminToken);
$body = curl_exec($curl);
if ($body !== $pdf || curl_getinfo($curl, CURLINFO_RESPONSE_CODE) !== 200
    || curl_getinfo($curl, CURLINFO_PRIMARY_IP) !== '127.0.0.1'
    || curl_getinfo($curl, CURLINFO_CONTENT_TYPE) !== 'application/pdf') {
    throw new RuntimeException('Retained policy PDF did not match the fixture over HTTP.');
}
curl_close($curl);
echo "Authorized historical legal PDF matched the recorded fixture bytes.\n";
$publishUrl = "/api/central/v1/tenants/qa-alpha/policies/$policy/versions/$version/publish";
$request($central, 'POST', $publishUrl, 200, ['reason' => 'Review retained legal version'], $locAdminToken);
$active = $request($alpha, 'GET', "$customer/policy", 200)['data'];
$published = collect($active)->firstWhere('id', $policy)['published_version_uuid'] ?? null;
if ($published === null || $published === $version) {
    throw new RuntimeException('Legal publication did not create a fresh immutable version.');
}
$accept = "$customer/legal/versions/$published/accept";
$request($alpha, 'POST', $accept, 401);
$acceptance = $request($alpha, 'POST', $accept, 200, token: $token)['data'];
$replayAcceptance = $request($alpha, 'POST', $accept, 200, token: $token)['data'];
if ($acceptance['uuid'] !== $replayAcceptance['uuid'] || $acceptance['version_uuid'] !== $published
    || $tenant->run(fn () => DB::table('legal_document_acceptances')->where('version_uuid', $published)->count()) !== 1) {
    throw new RuntimeException('Legal acceptance replay did not retain one exact version linkage.');
}
echo "Reviewed legal publication: one immutable published revision and one idempotent customer acceptance.\n";
$tenant->run(function () use ($central, $locAdminToken, $prepareRequest, $checkResponse, $releaseAfterQueries, $published): void {
    $requests = [];
    foreach ([8080, 8081] as $port) {
        $draft = app(PolicyAndTermService::class)->create(PolicyAndTerm::TYPE_POLICY, [
            'title_en' => 'QA Concurrent Policy '.$port, 'title_my' => 'QA Concurrent Policy '.$port, 'status' => 'inactive',
        ], [], null);
        $version = PolicyAndTermVersion::where('document_id', $draft->id)->sole()->uuid;
        $requests[] = $prepareRequest($central, 'POST', "/api/central/v1/tenants/qa-alpha/policies/{$draft->id}/versions/$version/publish",
            ['reason' => 'Review competing drafts'], $locAdminToken, port: $port);
    }
    DB::beginTransaction();
    DB::table('legal_publication_locks')->where('type', PolicyAndTerm::TYPE_POLICY)->lockForUpdate()->firstOrFail();
    $responses = $releaseAfterQueries($requests, 'legal_publication_locks');
    foreach ($requests as $index => $handle) {
        $checkResponse($handle, $responses[$index], 200);
    }
    if (PolicyAndTerm::where('type', PolicyAndTerm::TYPE_POLICY)->where('status', 'active')->count() !== 1
        || DB::table('legal_document_acceptances')->where('version_uuid', $published)->count() !== 1
        || ! PolicyAndTermVersion::where('uuid', $published)->exists()) {
        throw new RuntimeException('Competing publications did not preserve a single active version and the earlier acceptance.');
    }
    echo "Concurrent legal publication: one active document and the accepted prior revision retained.\n";
});
$tenant->run(function () use ($alpha, $customer, $token, $central, $locAdminToken, $prepareRequest, $checkResponse, $releaseAfterQueries, $customerUuid): void {
    $current = PolicyAndTerm::where('type', PolicyAndTerm::TYPE_POLICY)->where('status', 'active')->sole();
    $currentVersion = PolicyAndTermVersion::where('document_id', $current->id)->orderByDesc('revision')->firstOrFail()->uuid;
    $draft = app(PolicyAndTermService::class)->create(PolicyAndTerm::TYPE_POLICY, [
        'title_en' => 'QA Acceptance Race', 'title_my' => 'QA Acceptance Race', 'status' => 'inactive',
    ], [], null);
    $draftVersion = PolicyAndTermVersion::where('document_id', $draft->id)->sole()->uuid;
    $requests = [
        $prepareRequest($alpha, 'POST', "$customer/legal/versions/$currentVersion/accept", token: $token),
        $prepareRequest($central, 'POST', "/api/central/v1/tenants/qa-alpha/policies/{$draft->id}/versions/$draftVersion/publish",
            ['reason' => 'Verify acceptance race'], $locAdminToken, port: 8081),
    ];
    DB::beginTransaction();
    DB::table('legal_publication_locks')->where('type', PolicyAndTerm::TYPE_POLICY)->lockForUpdate()->firstOrFail();
    $responses = $releaseAfterQueries($requests, 'legal_publication_locks');
    $acceptStatus = curl_getinfo($requests[0], CURLINFO_RESPONSE_CODE);
    if (! in_array($acceptStatus, [200, 409], true)) {
        throw new RuntimeException("Unexpected legal acceptance status $acceptStatus.");
    }
    $checkResponse($requests[0], $responses[0], $acceptStatus);
    $checkResponse($requests[1], $responses[1], 200);
    $count = DB::table('legal_document_acceptances')->where('customer_uuid', $customerUuid)
        ->where('version_uuid', $currentVersion)->count();
    if ($count !== ($acceptStatus === 200 ? 1 : 0)
        || PolicyAndTerm::where('type', PolicyAndTerm::TYPE_POLICY)->where('status', 'active')->sole()->id !== $draft->id) {
        throw new RuntimeException('Legal acceptance and publication did not serialize.');
    }
    echo "Independent legal acceptance/publication: only the current revision could be newly accepted.\n";
});

$tenant->run(function () use ($central, $locAdminToken, $prepareRequest, $checkResponse, $releaseAfterQueries): void {
    $tier = Tier::create([
        'name_en' => 'QA Restore Tier', 'name_my' => 'QA Restore Tier', 'slug' => 'qa-restore-tier',
        'min_points' => 20000, 'points_multiplier' => 1, 'is_active' => true, 'sort_order' => 3,
    ]);
    $reward = Reward::create([
        'name_en' => 'QA Restore Race', 'name_my' => 'QA Restore Race', 'points_required' => 1, 'status' => 'published',
    ]);
    $reward->tiers()->sync([$tier->id]);
    $reward->delete();
    $requests = [
        $prepareRequest($central, 'POST', "/api/central/v1/tenants/qa-alpha/rewards/{$reward->id}/restore",
            ['reason' => 'Verify reward restore race'], $locAdminToken),
        $prepareRequest($central, 'DELETE', "/api/central/v1/tenants/qa-alpha/tiers/{$tier->id}",
            ['reason' => 'Verify restore tier archive'], $locAdminToken, port: 8081),
    ];
    DB::beginTransaction();
    Tier::whereKey($tier->id)->lockForUpdate()->firstOrFail();
    $responses = $releaseAfterQueries($requests, 'tiers');
    $restoreStatus = curl_getinfo($requests[0], CURLINFO_RESPONSE_CODE);
    if (! in_array($restoreStatus, [200, 422], true)) {
        throw new RuntimeException("Unexpected reward restoration status $restoreStatus.");
    }
    $checkResponse($requests[0], $responses[0], $restoreStatus);
    $checkResponse($requests[1], $responses[1], 200);
    if ($tier->fresh()->is_active || Reward::withTrashed()->findOrFail($reward->id)->trashed() !== ($restoreStatus !== 200)
        || ! $reward->tiers()->whereKey($tier->id)->exists()) {
        throw new RuntimeException('Reward restoration and tier archive did not reconcile.');
    }
    echo "Independent reward restoration/tier archive: eligibility and retained audience reconciled.\n";
});

$tenant->run(function () use ($customerUuid, $central, $locAdminToken, $prepareRequest, $checkResponse, $releaseAfterQueries): void {
    $member = Customer::where('uuid', $customerUuid)->sole();
    $tier = Tier::create([
        'name_en' => 'QA Race Tier', 'name_my' => 'QA Race Tier', 'slug' => 'qa-race-tier',
        'min_points' => 10000, 'points_multiplier' => 1, 'is_active' => true, 'sort_order' => 2,
    ]);
    TierHistory::create([
        'uuid' => (string) Str::uuid(), 'customer_id' => $member->id,
        'from_tier_id' => $tier->id, 'to_tier_id' => $member->tier_id,
        'trigger_reason' => 'manual', 'lifetime_points_at_upgrade' => $member->lifetime_points, 'effective_date' => now(),
    ]);
    $rewardName = 'QA Tier Audience Race';
    $requests = [
        $prepareRequest($central, 'POST', '/api/central/v1/tenants/qa-alpha/rewards', [
            'name_en' => $rewardName, 'name_my' => $rewardName, 'tier_ids' => [$tier->id],
            'points_required' => 1, 'reason' => 'Verify tier audience race',
        ], $locAdminToken),
        $prepareRequest($central, 'DELETE', "/api/central/v1/tenants/qa-alpha/tiers/{$tier->id}", [
            'reason' => 'Verify tier archive race',
        ], $locAdminToken, port: 8081),
    ];

    DB::beginTransaction();
    Tier::whereKey($tier->id)->lockForUpdate()->firstOrFail();
    $responses = $releaseAfterQueries($requests, 'tiers');
    $created = Reward::where('name_en', $rewardName)->first();
    $checkResponse($requests[0], $responses[0], $created === null ? 422 : 201);
    $checkResponse($requests[1], $responses[1], 200);
    if ($tier->fresh()->is_active || ! TierHistory::where('from_tier_id', $tier->id)->exists()
        || ($created !== null && ! $created->tiers()->whereKey($tier->id)->exists())) {
        throw new RuntimeException('Tier archive lost historical or committed audience references.');
    }
    echo "Independent tier archive race: historical tier reference retained.\n";
});

// Apply the approved wallet model to a second synthetic tenant by configuration.
$walletTenant = Tenant::findOrFail('qa-beta');
$walletTenant->mergeData(['features' => ['wallet' => true]]);
$walletMember = $walletTenant->run(function () use ($password): string {
    foreach (['admin' => 'wallet.refund', 'reviewer' => 'wallet.refund.review.approve'] as $role => $permission) {
        $user = User::create([
            'uuid' => (string) Str::uuid(), 'name' => $role, 'role' => $role, 'is_active' => true,
            'email' => $role.'-wallet@phase16.test', 'password' => $password,
        ]);
        $user->givePermissionTo(Permission::findOrCreate($permission, 'web'));
        if ($role === 'admin') {
            $user->givePermissionTo(Permission::findOrCreate('customer.update', 'web'));
        }
    }
    $tier = Tier::create([
        'name_en' => 'Wallet Entry', 'name_my' => 'Wallet Entry', 'slug' => 'wallet-entry',
        'min_points' => 0, 'points_multiplier' => 1, 'sort_order' => 1, 'is_active' => true,
    ]);
    $member = Customer::create([
        'uuid' => (string) Str::uuid(), 'member_code' => 'QA-WALLET', 'name' => 'QA Wallet Customer',
        'tier_id' => $tier->id, 'is_active' => true, 'points_balance' => 0, 'lifetime_points' => 0,
        'phone' => '+959600100003', 'phone_verified_at' => now(),
    ]);
    app(PointsService::class)->awardPoints($member, 200, 'QA seed points', 'QA seed points', applyTierMultiplier: false);

    return $member->uuid;
});
$wallet = "$staff/customers/$walletMember/wallet";
$makerToken = $request($beta, 'POST', "$staff/login", 200, ['email' => 'admin-wallet@phase16.test', 'password' => $password])['data']['access_token'];
$reviewToken = $request($beta, 'POST', "$staff/login", 200, ['email' => 'reviewer-wallet@phase16.test', 'password' => $password])['data']['access_token'];
$topup = $request($beta, 'POST', "$wallet/topup", 201, ['amount' => 100000, 'reference' => 'qa-wallet-topup'], $makerToken)['data'];
$hold = $walletTenant->run(function () use ($walletMember): array {
    $member = Customer::where('uuid', $walletMember)->sole();
    if ((float) $member->points_balance !== 200.0) {
        throw new RuntimeException('Wallet top-up changed points.');
    }

    // Reconstruct a protected historical split and hold in the synthetic tenant only.
    $actor = User::where('email', 'admin-wallet@phase16.test')->sole();
    Setting::set('wallet', 'point_spend_mmk', 100, 'integer');
    Setting::set('points', 'minimum_invoice_amount', 10000000, 'integer');
    $payment = app(WalletService::class)->payBill($member, 120000, 80000, 50, 'QA-MIXED-BILL', null, $actor)['transaction'];
    $earn = app(PointsService::class)->awardPoints($member->refresh(), 11, 'Historical', 'Historical',
        referenceType: 'wallet_pay_bill', referenceId: 'QA-MIXED-BILL', applyTierMultiplier: false);
    $payment->update([
        'earn_point_transaction_id' => $earn->id, 'points_earned' => 11,
        'bill_details' => [
            'split' => [
                'wallet_amount' => 80000, 'bill_amount' => 120000, 'eligible_amount' => 120000,
                'points_redeemed' => 50, 'counter_amount' => 35000, 'counter_method' => 'cash',
            ],
            'spend_rate_mmk' => 100, 'earn_unit_mmk' => 10000, 'expiry_days' => 365,
        ],
    ]);
    if ((float) $member->fresh()->points_balance !== 161.0) {
        throw new RuntimeException('Historical wallet fixture has an unexpected point balance.');
    }
    app(PointsService::class)->redeemPoints($member->fresh(), 161, 'QA spent earnings', 'QA spent earnings');
    $hold = WalletTransaction::create([
        'uuid' => (string) Str::uuid(), 'wallet_id' => $payment->wallet_id, 'customer_id' => $payment->customer_id,
        'type' => 'refund', 'amount' => 0, 'balance_after' => $payment->balance_after,
        'reference' => 'QA-WALLET-REFUND', 'bill_reference' => $payment->reference, 'created_by' => $actor->id,
        'reverses_wallet_transaction_id' => $payment->id, 'bill_details' => ['status' => 'supervisor_review'],
    ]);
    DB::table('wallet_references')->insert(['reference' => $hold->reference, 'transaction_id' => $hold->id]);
    $review = WalletRefundReview::open($payment, $hold, 'Historical review');

    return ['refund_review_uuid' => $review->uuid, 'uuid' => $hold->uuid];
});

$review = "$staff/wallet/refund-reviews/".$hold['refund_review_uuid'];
$request($beta, 'POST', "$review/approve", 403, ['reason' => 'Verify self-review denial'], $makerToken);
$request($beta, 'POST', "$review/approve", 422, ['reason' => 'Verify trusted confirmation gate', 'counter_confirmation' => 'untrusted'], $reviewToken);
$approval = $request($beta, 'POST', "$review/approve", 202, ['reason' => 'Verify independent refund review'], $reviewToken);
if ($approval['data']['status'] !== 'awaiting_confirmation') {
    throw new RuntimeException('Refund review moved funds before independent confirmation.');
}
$walletTenant->run(function () use ($walletMember, $hold, $topup): void {
    $member = Customer::where('uuid', $walletMember)->sole();
    $wallet = Wallet::where('customer_id', $member->id)->sole();
    if ((float) $wallet->balance->formatByDecimal() !== 20000.0 || (float) $member->points_balance !== 0.0) {
        throw new RuntimeException('Refund hold altered the wallet or points before confirmation.');
    }
    $confirmation = ['reference' => 'QA-CASH-REFUND', 'amount' => 35000, 'method' => 'cash'];
    $service = app(RefundReviewService::class);
    $review = $service->confirmCounterRefund($hold['refund_review_uuid'], $confirmation);
    $replay = $service->confirmCounterRefund($hold['refund_review_uuid'], $confirmation);
    if ($review->refund_transaction_id !== $replay->refund_transaction_id
        || WalletTransaction::where('type', 'refund')->where('reverses_wallet_transaction_id', $review->original->id)->where('amount', '>', 0)->count() !== 1
        || $review->hold->uuid !== $hold['uuid'] || (float) $review->hold->amount->formatByDecimal() !== 0.0
        || ! WalletTransaction::where('uuid', $topup['uuid'])->exists()
        || (float) $wallet->fresh()->balance->formatByDecimal() !== 100000.0 || (float) $member->fresh()->points_balance !== 39.0) {
        $effect = [
            'state' => $review->status,
            'same_refund' => $review->refund_transaction_id === $replay->refund_transaction_id,
            'refund_postings' => WalletTransaction::where('type', 'refund')->where('reverses_wallet_transaction_id', $review->original->id)->where('amount', '>', 0)->count(),
            'same_hold' => $review->hold->uuid === $hold['uuid'],
            'original_topup_exists' => WalletTransaction::where('uuid', $topup['uuid'])->exists(),
            'wallet' => (float) $wallet->fresh()->balance->formatByDecimal(),
            'points' => (float) $member->fresh()->points_balance,
        ];
        throw new RuntimeException('Refund effect mismatch: '.json_encode($effect, JSON_THROW_ON_ERROR));
    }
});
$request($beta, 'GET', $review, 200, token: $reviewToken);
echo "Synthetic historical wallet: independent review, one refund posting and expected wallet/point balances.\n";

$smsUrl = '/api/central/v1/sms/test';
foreach (['platform' => 'SMS_TEST_RATE_LIMIT', 'qa-alpha' => 'SMS_TEST_BUDGET_LIMIT'] as $scope => $limit) {
    $payload = ['phone' => $phone, 'dry_run' => false];
    if ($scope !== 'platform') {
        $payload['tenant_id'] = $scope;
    }
    $requests = [
        $prepareRequest($central, 'POST', $smsUrl, $payload, $locAdminToken, syntheticHeaders: ['Idempotency-Key: qa-'.$scope.'-one']),
        $prepareRequest($central, 'POST', $smsUrl, $payload, $locAdminToken, port: 8081, syntheticHeaders: ['Idempotency-Key: qa-'.$scope.'-two']),
    ];
    DB::beginTransaction();
    DB::table('central_admin_security_locks')->where('id', 1)->lockForUpdate()->first();
    $responses = $releaseAfterQueries($requests, 'central_admin_security_locks');
    $statuses = [];
    foreach ($requests as $index => $requestHandle) {
        $status = curl_getinfo($requestHandle, CURLINFO_RESPONSE_CODE);
        if (! in_array($status, [200, 429], true)) {
            throw new RuntimeException("Unexpected HTTP $status in synthetic SMS quota race.");
        }
        $statuses[] = $status;
        $result = $checkResponse($requestHandle, $responses[$index], $status);
        if ($status === 429 && ($result['error_code'] ?? null) !== $limit) {
            throw new RuntimeException('The SMS request failed for a different reason than the intended quota.');
        }
    }
    sort($statuses);
    if ($statuses !== [200, 429] || (int) Redis::connection()->get('qa:synthetic-sms:'.$scope) !== 1) {
        throw new RuntimeException('Concurrent synthetic SMS tests did not reserve exactly one send.');
    }
}
echo "Concurrent synthetic SMS: one provider attempt per rate and budget race.\n";

[$notificationUuid, $attempt] = $tenant->run(function (): array {
    $uuid = (string) Str::uuid();
    NotificationLog::create(['uuid' => $uuid, 'channel' => 'sms', 'type' => 'fixture', 'content' => 'Synthetic disposable notification', 'status' => 'pending']);
    $ledger = app(NotificationDeliveryLedger::class);
    $attempt = $ledger->intent($uuid, 'synthetic', 'qa-receiver');
    $ledger->transition($attempt, 'queued');
    $ledger->transition($attempt, 'processing');
    $ledger->transition($attempt, 'provider_accepted', 'qa-message');

    return [$uuid, $attempt];
});
$deliveryUrl = "/api/central/v1/tenants/qa-alpha/logs/notifications/$notificationUuid/delivery";
$delivery = $request($central, 'GET', $deliveryUrl, 200, token: $locAdminToken);
if ($delivery['data'][0]['state'] !== 'provider_accepted') {
    throw new RuntimeException('Synthetic provider acceptance was misclassified.');
}
$receipt = [
    'account' => 'qa-receiver', 'attempt_uuid' => $attempt, 'event_id' => 'qa-confirmation',
    'message_id' => 'qa-message', 'sequence' => 2, 'state' => 'confirmed_receipt',
];
$sign = static fn (array $event): string => 'X-QA-Signature: '.hash_hmac('sha256', json_encode($event, JSON_THROW_ON_ERROR), $password);
$callbackPath = '/webhook/notification-receipts/synthetic';
foreach ([[$alpha, 204, $sign($receipt)], [$alpha, 204, $sign($receipt)], [$beta, 404, $sign($receipt)]] as [$host, $status, $signature]) {
    $handle = $prepareRequest($host, 'POST', $callbackPath, $receipt, syntheticHeaders: [$signature]);
    $checkResponse($handle, curl_exec($handle), $status);
}
$delayed = [...$receipt, 'event_id' => 'qa-delayed-failure', 'sequence' => 1, 'state' => 'failed'];
$handle = $prepareRequest($alpha, 'POST', $callbackPath, $delayed, syntheticHeaders: [$sign($delayed)]);
$checkResponse($handle, curl_exec($handle), 204);
$delivery = $request($central, 'GET', $deliveryUrl, 200, token: $locAdminToken);
if ($delivery['data'][0]['state'] !== 'confirmed_receipt'
    || $tenant->run(fn () => DB::table('notification_delivery_receipts')->where('attempt_uuid', $attempt)->count()) !== 2) {
    throw new RuntimeException('Synthetic receipt replay or ordering did not reconcile.');
}
echo "Signed synthetic receipt: cross-tenant denial, replay deduplication and out-of-order reconciliation passed.\n";

$tenant->mergeData([
    'status' => 'pending',
    'provisioning' => ['state' => 'failed', 'started_at' => now()->toISOString(), 'error' => 'Synthetic interruption'],
]);
$provisioning = '/api/central/v1/tenants/qa-alpha/provisioning';
$assessment = $request($central, 'GET', "$provisioning/recovery-assessment", 200, token: $locAdminToken)['data'];
if (! $assessment['database_exists'] || ! $assessment['eligible_for_nondestructive_resume']) {
    throw new RuntimeException('The populated disposable tenant was not eligible for nondestructive recovery.');
}
$payload = ['assessment_revision' => $assessment['revision'], 'reason' => 'Verify existing data during recovery'];
$operations = [];
foreach ([8080, 8081] as $port) {
    $operations[] = $prepareRequest($central, 'POST', "$provisioning/retry", $payload, $locAdminToken, port: $port,
        syntheticHeaders: ['Idempotency-Key: qa-provisioning-recovery']);
}
DB::beginTransaction();
DB::table('central_admin_security_locks')->where('id', 1)->lockForUpdate()->firstOrFail();
$responses = $releaseAfterQueries($operations, 'central_admin_security_locks');
$first = $checkResponse($operations[0], $responses[0], 202)['data']['operation']['uuid'];
$second = $checkResponse($operations[1], $responses[1], 202)['data']['operation']['uuid'];
if ($first !== $second) {
    throw new RuntimeException('Concurrent provisioning recovery created more than one operation.');
}

$deadline = microtime(true) + 45;
do {
    $record = DB::table('durable_operations')->where('uuid', $first)->first();
    if ($record === null || in_array($record->state, ['failed', 'unknown'], true) || microtime(true) >= $deadline) {
        throw new RuntimeException('The disposable provisioning recovery did not finish.');
    }
    usleep(100000);
} while ($record->state !== 'succeeded');

$lookup = $request($central, 'POST', '/api/central/v1/operations/lookup', 200, [
    'tenant_id' => $tenant->id, 'operation_type' => 'provisioning.recovery', 'idempotency_key' => 'qa-provisioning-recovery',
], $locAdminToken)['data'];
if ($lookup['uuid'] !== $first || $lookup['state'] !== 'succeeded'
    || $tenant->fresh()->provisioningStatus()['state'] !== 'ready'
    || ! $tenant->run(fn (): bool => User::where('uuid', $staffUuid)->exists() && Customer::where('uuid', $customerUuid)->exists())) {
    throw new RuntimeException('Provisioning recovery did not preserve identities and reconcile the original operation.');
}
echo "Provisioning: concurrent same-key requests shared one durable recovery, and the existing tenant database and identities were preserved.\n";
require __DIR__.'/provisioning-crash.php';
verifyProvisioningWorkerCrash($tenant, $survivor, $staffUuid, $customerUuid);
require __DIR__.'/maintenance-crash.php';
verifyMaintenanceWorkerCrash($survivor, $locAdminToken, $request, $prepareRequest, $checkResponse);

$purgeTenant = Tenant::withoutEvents(fn () => Tenant::create([
    'id' => 'qa-purge', 'slug' => 'qa-purge', 'name' => 'QA Purge Assessment', 'status' => 'pending', 'legal_hold' => false,
]));
Tenant::whereKey($purgeTenant->id)->update(['deleted_at' => now()->subDays(2)]);
TenantBackupEvidence::create([
    'uuid' => (string) Str::uuid(), 'tenant_id' => 'qa-purge',
    'backup_reference_hash' => hash('sha256', 'qa-fake-backup-reference'),
    'backup_checksum' => hash('sha256', 'qa-fake-backup-artifact'),
    'captured_at' => now()->subDays(3), 'retention_until' => now()->addDays(90),
    'status' => 'verified', 'verified_by_type' => CentralAdmin::class, 'verified_by_id' => (string) $survivor->id,
    'verified_at' => now()->subDay(),
]);
$purgePath = '/api/central/v1/tenants/qa-purge';
$assessment = $request($central, 'GET', "$purgePath/purge-assessment", 200, token: $locAdminToken);
$plan = $request($central, 'POST', "$purgePath/purge-plans", 201, [
    'assessment_revision' => $assessment['data']['assessment_revision'], 'reason' => 'Verify fake backup evidence and approvals',
], $locAdminToken)['data'];
$approvalUrl = "$purgePath/purge-plans/{$plan['uuid']}/approval";
$approvals = [];
foreach ([8080, 8081] as $port) {
    $approver = CentralAdmin::create([
        'name' => 'QA Approver', 'email' => "approver-$port@phase16.test", 'password' => $password, 'is_super_admin' => true,
    ]);
    $approverToken = $approver->createToken('qa-approval-race', ['central'])->plainTextToken;
    $approvals[] = $prepareRequest($central, 'POST', $approvalUrl, ['decision' => 'approved', 'reason' => 'Verify independent approval'], $approverToken, port: $port);
}
DB::beginTransaction();
DB::table('central_admin_security_locks')->where('id', 1)->lockForUpdate()->firstOrFail();
$approvalResponses = $releaseAfterQueries($approvals, 'central_admin_security_locks');
foreach ($approvals as $index => $approvalHandle) {
    $checkResponse($approvalHandle, $approvalResponses[$index], 200);
}
$approvedPlan = TenantPurgePlan::findOrFail($plan['uuid']);
$denial = $request($central, 'DELETE', "$purgePath/purge", 409, ['confirmation' => 'qa-purge', 'reason' => 'Check disabled purge'], $locAdminToken);
if ($approvedPlan->state !== 'approved' || $approvedPlan->approvals()->count() !== 2
    || ($denial['error_code'] ?? null) !== 'PURGE_EXECUTION_DISABLED'
    || ! Tenant::withTrashed()->whereKey('qa-purge')->exists()) {
    throw new RuntimeException('Concurrent approvals did not preserve the fake purge boundary.');
}
echo "Concurrent purge approvals: two distinct recorded approvals with fake backup evidence; execution stayed disabled.\n";
require __DIR__.'/purge-crash.php';
verifyPurgeDrillCrash($survivor, $approvedPlan);

require __DIR__.'/retier-crash.php';
verifyRetierWorkerCrashes($survivor, $prepareRequest, $checkResponse, $releaseAfterQueries);
$verified = true;
echo "Disposable HTTP verification passed.\n";
