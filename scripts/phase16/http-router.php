<?php

declare(strict_types=1);

use App\Models\Central\TenantFirebaseCredential;
use App\Services\Notifications\DeliveryReceiptAdapter;
use App\Services\Notifications\TenantFirebase;
use App\Services\Sms\SmsTestTransport;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
use Kreait\Firebase\Contract\Messaging;

define('LARAVEL_START', microtime(true));

require __DIR__.'/../vendor/autoload.php';
require __DIR__.'/purge-crash.php';

/** @var Application $app */
$app = require __DIR__.'/../bootstrap/app.php';
$app->booted(static function (Application $app): void {
    $database = config('database.connections.mysql.database');
    $key = getenv('QA_FIXTURE_PASSWORD');
    if (! $app->environment('testing') || config('database.connections.mysql.host') !== 'mysql'
        || ! preg_match('/^test_[a-f0-9]{16}_central$/D', $database)
        || $database !== getenv('LPMS_TEST_DATABASE') || ! is_string($key)) {
        abort(404);
    }

    $app->instance(SmsTestTransport::class, new class implements SmsTestTransport
    {
        public function send(?string $tenantId, string $destination, string $message): bool
        {
            Redis::connection()->incr('qa:synthetic-sms:'.($tenantId ?? 'platform'));

            return true;
        }
    });
    $messaging = Mockery::mock(Messaging::class);
    $messaging->shouldReceive('validate')->with([
        'token' => 'qa-firebase-device',
        'data' => ['type' => 'firebase_test'],
    ])->andReturnUsing(static function (): array {
        Redis::connection()->incr('qa:synthetic-firebase:qa-alpha');

        return ['name' => 'projects/qa-firebase/messages/validated'];
    });
    $firebase = Mockery::mock(TenantFirebase::class)->makePartial();
    $firebase->shouldReceive('resolve')->with('qa-alpha')->andReturn(
        new TenantFirebaseCredential(['project_id' => 'qa-firebase']),
    );
    $firebase->shouldReceive('client')->with(Mockery::type(TenantFirebaseCredential::class))->andReturn($messaging);
    $app->instance(TenantFirebase::class, $firebase);
    $adapter = new class($key) implements DeliveryReceiptAdapter
    {
        public function __construct(private readonly string $key) {}

        public function verify(Request $request): ?array
        {
            if (! hash_equals(hash_hmac('sha256', $request->getContent(), $this->key), (string) $request->header('X-QA-Signature'))) {
                return null;
            }

            return $request->validate([
                'account' => ['required', 'string', 'max:64'],
                'attempt_uuid' => ['required', 'uuid'],
                'event_id' => ['required', 'string', 'max:64'],
                'message_id' => ['required', 'string', 'max:64'],
                'sequence' => ['required', 'integer', 'min:1'],
                'state' => ['required', 'in:confirmed_receipt,failed'],
            ]);
        }
    };
    $app->instance('qa-receipt-adapter', $adapter);
    bindSyntheticPurgePolicy($app);
    if (str_starts_with((string) ($_SERVER['REQUEST_URI'] ?? ''), '/api/central/v1/tenants/qa-retier/tiers/retier')) {
        config([
            'lpms.retier.execution_enabled' => true,
            'queue.default' => 'qa-retier-redis',
            'queue.connections.qa-retier-redis' => [...config('queue.connections.redis'), 'queue' => 'qa-retier-crash'],
        ]);
    }
    config([
        'lpms.impersonation.test_origins' => ['qa-alpha' => 'https://qa-alpha.phase16.test'],
        'lpms.notification_receipts.test_adapters.synthetic' => 'qa-receipt-adapter',
        'lpms.sms_test.enabled' => true,
        'lpms.sms_test.scopes' => [
            'platform' => ['destinations' => ['+959600100001'], 'per_minute' => 1, 'daily_budget_units' => 100, 'cost_units' => 2],
            'qa-alpha' => ['destinations' => ['+959600100001'], 'per_minute' => 10, 'daily_budget_units' => 2, 'cost_units' => 2],
        ],
    ]);
});

$request = Request::capture();
if ($request->headers->get('Host') === 'qa-alpha.phase16.test'
    && str_starts_with($request->getPathInfo(), '/api/v1/staff/impersonation')) {
    // Model TLS termination only for this fixture on the internal loopback listener.
    $request->server->set('HTTPS', 'on');
}
$app->handleRequest($request);
