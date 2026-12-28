<?php

declare(strict_types=1);

use App\Models\Central\Tenant;
use Composer\InstalledVersions;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Schema;
use Laravel\Telescope\Telescope;

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();
set_exception_handler(static function (Throwable $exception): never {
    fwrite(STDERR, "FAIL: removal verification; details withheld\n");
    exit(1);
});

if (! app()->environment('local') || env('COMPOSE_PROJECT_NAME') !== 'bim_lpms_verify_c288'
    || config('database.connections.mysql.database') !== 'bim_lpms_verify_central') {
    throw new RuntimeException('Only the disposable verification environment is allowed.');
}
Telescope::stopRecording();

foreach (['anousss007/vigilance', 'gehrisandro/tailwind-merge-laravel', 'gehrisandro/tailwind-merge-php'] as $package) {
    if (InstalledVersions::isInstalled($package)) {
        throw new RuntimeException('Removed package is still installed.');
    }
}
if (is_dir(resource_path('views/vendor/vigilance')) || is_file(config_path('vigilance.php'))) {
    throw new RuntimeException('Package overrides remain.');
}
foreach (Route::getRoutes() as $route) {
    if (str_contains($route->uri(), 'vigilance')) {
        throw new RuntimeException('Package route remains.');
    }
}
foreach (Schedule::events() as $event) {
    if (str_contains((string) ($event->command ?? ''), 'vigilance:')) {
        throw new RuntimeException('Package schedule remains.');
    }
}

$checkTables = static function (array $required): void {
    foreach (Schema::getTables() as $table) {
        if (str_starts_with($table['name'], 'vigilance_')) {
            throw new RuntimeException('Package table remains.');
        }
    }
    foreach ($required as $table) {
        if (! Schema::hasTable($table)) {
            throw new RuntimeException('Required application table is missing.');
        }
    }
};
$checkTables(['tenant_task_runs', 'tenant_issues', 'central_alerts', 'sms_gateway_configs', 'tenant_firebase_credentials', 'platform_firebase_credentials']);
foreach (['pinlon', 'aryu-local', 'test-hospital'] as $id) {
    Tenant::findOrFail($id)->run(fn () => $checkTables(['customers', 'point_transactions', 'device_tokens', 'settings']));
}
echo 'PASS: removed_packages=3 package_tables=0 central_contexts=1 tenant_contexts=3 routes='.count(Route::getRoutes())."\n";
