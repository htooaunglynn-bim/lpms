<?php

declare(strict_types=1);

use App\Models\Central\Tenant;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Artisan;

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$db = config('database.connections.mysql.database');
if (! $app->environment('testing')
    || config('database.connections.mysql.host') !== 'mysql'
    || config('queue.default') !== 'sync'
    || ! preg_match('/^(test_[a-f0-9]{16}_)central$/D', $db, $match)
    || config('tenancy.database.prefix') !== $match[1]) {
    fwrite(STDERR, "Disposable schema ownership could not be verified.\n");
    exit(1);
}

try {
    $tenant = Tenant::create(['id' => 'qa-openapi', 'slug' => 'qa-openapi', 'name' => 'QA OpenAPI', 'status' => 'active']);
    if (! $tenant->fresh()->isProvisioned()) {
        throw new RuntimeException('Disposable OpenAPI tenant did not provision.');
    }

    tenancy()->initialize($tenant);
    $status = Artisan::call('scramble:export', ['--path' => '/qa/results/openapi-tenant-schema.json']);
    echo Artisan::output();
} catch (Throwable $failure) {
    fwrite(STDERR, 'Tenant schema export failed: '.$failure::class."\n");
    $status = 1;
} finally {
    tenancy()->end();
}
exit($status);
