<?php

declare(strict_types=1);

use App\Http\Middleware\EnsureCentralAdmin;
use App\Models\Central\CentralAdmin;
use App\Models\Central\PlatformFirebaseCredential;
use App\Models\Central\SmsGatewayConfig;
use App\Models\Central\Tenant;
use App\Models\Central\TenantFirebaseCredential;
use App\Services\Notifications\TenantFirebase;
use App\Services\Sms\SmsConfigResolver;
use App\Support\Audit\AuditRedactor;
use Database\Seeders\CentralPermissionsSeeder;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Laravel\Telescope\Telescope;

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

set_exception_handler(static function (Throwable $exception): never {
    fwrite(STDERR, "FAIL: credential verification; details withheld\n");
    exit(1);
});

if (! app()->environment('local') || config('database.connections.mysql.database') !== 'bim_lpms_verify_central'
    || env('COMPOSE_PROJECT_NAME') !== 'bim_lpms_verify_c288') {
    throw new RuntimeException('Only the dedicated disposable verification database is allowed.');
}

Telescope::stopRecording();
$mode = $argv[1] ?? 'check';
if (! in_array($mode, ['seed', 'check'], true)) {
    throw new InvalidArgumentException('Use seed or check.');
}

if ($mode === 'seed') {
    Artisan::call('db:seed', ['--class' => CentralPermissionsSeeder::class]);
    $admin = CentralAdmin::firstOrCreate(['email' => 'verify@example.test'], [
        'name' => 'Disposable verification', 'password' => 'local-verify-password', 'is_super_admin' => true,
    ]);
    $token = $admin->createToken('credential-verification', [EnsureCentralAdmin::ABILITY])->plainTextToken;
    $header = storage_path('app/verify-central.headers');
    file_put_contents($header, "Accept: application/json\nAuthorization: Bearer {$token}\n");
    chmod($header, 0600);

    openssl_pkey_export(openssl_pkey_new(['private_key_bits' => 2048]), $pem);
    $credentials = ['type' => 'service_account', 'project_id' => 'fake-platform', 'private_key_id' => 'fake-key-id',
        'private_key' => $pem, 'client_email' => 'fake@fake-platform.iam.gserviceaccount.com', 'token_uri' => 'https://oauth2.googleapis.com/token'];
    $file = storage_path('app/verify-firebase.json');
    file_put_contents($file, json_encode($credentials, JSON_THROW_ON_ERROR));
    chmod($file, 0600);
    PlatformFirebaseCredential::updateOrCreate(['id' => 1], ['project_id' => 'fake-platform', 'credentials' => $credentials]);
    SmsGatewayConfig::updateOrCreate(['tenant_id' => null], ['enabled' => true, 'sender_id' => 'Fake', 'api_key' => 'fake-platform-api-key', 'api_secret' => 'fake-platform-api-secret']);
    foreach (['pinlon', 'aryu-local'] as $id) {
        $tenant = Tenant::findOrFail($id);
        SmsGatewayConfig::updateOrCreate(['tenant_id' => $id], ['enabled' => true, 'sender_id' => 'Fake', 'api_key' => "fake-{$id}-api-key", 'api_secret' => "fake-{$id}-api-secret"]);
        TenantFirebaseCredential::updateOrCreate(['tenant_id' => $id], ['project_id' => "fake-{$id}", 'credentials' => [...$credentials, 'project_id' => "fake-{$id}"]]);
        $tenant->mergeData(['firebase_shared_allowed' => false]);
        $tenant->run(function (): void {
            $activity = activity()->log('disposable-legacy-fixture');
            DB::table('activity_log')->where('id', $activity->id)->update(['properties' => '{"private_key":"fake-history-private-key"}']);
        });
    }
    // Deliberate legacy values only in this disposable database, never in deployed environments.
    DB::table('sms_gateway_configs')->whereNull('tenant_id')->update(['api_key' => 'fake-platform-api-key']);
    DB::table('platform_firebase_credentials')->where('id', 1)->update(['credentials' => json_encode($credentials, JSON_THROW_ON_ERROR)]);
    $activity = activity()->log('disposable-legacy-fixture');
    DB::table('activity_log')->where('id', $activity->id)->update(['properties' => '{"api_secret":"fake-history-secret"}']);
    echo "Seeded: credential_records=6 legacy_fields=2 history_rows=3\n";
    exit(0);
}

$checked = 0;
foreach ([SmsGatewayConfig::class => ['api_key', 'api_secret'], TenantFirebaseCredential::class => ['credentials'], PlatformFirebaseCredential::class => ['credentials']] as $class => $fields) {
    foreach ($class::all() as $model) {
        foreach ($fields as $field) {
            if (! $class::hasEncryptedEnvelope($model->getRawOriginal($field)) || $model->{$field} === null) {
                throw new RuntimeException('Credential verification failed.');
            }
            if (array_key_exists($field, $model->toArray())) {
                throw new RuntimeException('Serialization exposed a credential field.');
            }
            $checked++;
        }
    }
}
$legacy = DB::table('activity_log')->where('description', 'disposable-legacy-fixture')->first();
if ($legacy !== null && json_decode($legacy->properties, true)['api_secret'] !== AuditRedactor::MASK) {
    throw new RuntimeException('Historical fixture has not been redacted.');
}
foreach (['pinlon', 'aryu-local'] as $id) {
    Tenant::findOrFail($id)->run(function () use ($id): void {
        if (app(SmsConfigResolver::class)->forTenant($id)?->apiKey !== "fake-{$id}-api-key"
            || app(TenantFirebase::class)->resolve($id)?->project_id !== "fake-{$id}") {
            throw new RuntimeException('Tenant credential isolation failed.');
        }
        foreach (DB::table('activity_log')->where('description', 'disposable-legacy-fixture')->get() as $row) {
            if (json_decode($row->properties, true)['private_key'] !== AuditRedactor::MASK) {
                throw new RuntimeException('Tenant historical redaction failed.');
            }
        }
    });
}
if (app(TenantFirebase::class)->resolve(null) !== null) {
    throw new RuntimeException('Central context must not resolve a tenant Firebase credential.');
}
echo "PASS: encrypted_and_hidden_fields={$checked} tenant_contexts=2 central_contexts=1\n";
