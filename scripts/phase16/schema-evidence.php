<?php

declare(strict_types=1);

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$db = config('database.connections.mysql.database');
if (! $app->environment('testing') || config('database.connections.mysql.host') !== 'mysql'
    || ! preg_match('/^(test_[a-f0-9]{16}_)central$/D', $db, $match)
    || config('tenancy.database.prefix') !== $match[1] || config('queue.default') !== 'sync') {
    throw new RuntimeException('Disposable schema ownership could not be verified.');
}

foreach (['qa_fresh' => 'fresh', 'qa_upgrade' => 'upgrade'] as $connection => $suffix) {
    $name = $match[1].$suffix;
    DB::connection('mysql')->statement("CREATE DATABASE `$name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    config(["database.connections.$connection" => [
        ...config('database.connections.mysql'), 'database' => $name, 'url' => null,
    ]]);
}

$files = glob(database_path('migrations/tenant/*.php'));
sort($files);
$before = array_values(array_filter($files, fn (string $file): bool => ! str_contains(basename($file), '2026_12_20_')));
$runMigrations = static function (string $connection, array $paths): void {
    $status = Artisan::call('migrate', ['--database' => $connection, '--path' => $paths, '--realpath' => true, '--force' => true]);
    if ($status !== 0) {
        throw new RuntimeException('Disposable migration failed: '.Artisan::output());
    }
};
$runMigrations('qa_fresh', $files);
$runMigrations('qa_upgrade', $before);

$customerUuid = (string) Str::uuid();
$billUuid = (string) Str::uuid();
$upgrade = DB::connection('qa_upgrade');
$customerId = $upgrade->table('customers')->insertGetId([
    'uuid' => $customerUuid, 'member_code' => 'QA-UPGRADE', 'name' => 'Synthetic upgrade',
    'points_balance' => 600, 'lifetime_points' => 600,
]);
$upgrade->table('point_transactions')->insert([
    'uuid' => $billUuid, 'customer_id' => $customerId, 'type' => 'earn', 'status' => 'success',
    'points' => 600, 'balance_after' => 600, 'reference_type' => 'invoice_bid', 'reference_id' => 'QA-ORIGINAL',
]);
$original = [
    'customer' => (array) $upgrade->table('customers')->where('uuid', $customerUuid)->first(),
    'bill' => (array) $upgrade->table('point_transactions')->where('uuid', $billUuid)->first(),
];
$runMigrations('qa_upgrade', $files);
if ($original['customer'] !== (array) $upgrade->table('customers')->where('uuid', $customerUuid)->first()
    || $original['bill'] !== (array) $upgrade->table('point_transactions')->where('uuid', $billUuid)->first()) {
    throw new RuntimeException('Historical identifiers or values changed during upgrade.');
}

$inventory = static function (string $connection): array {
    $schema = Schema::connection($connection);
    $tables = [];
    foreach ($schema->getTables() as $table) {
        $name = $table['name'];
        $foreignKeys = $schema->getForeignKeys($name);
        foreach ($foreignKeys as &$key) {
            if (($key['foreign_schema'] ?? null) === config("database.connections.$connection.database")) {
                $key['foreign_schema'] = 'self';
            }
        }
        unset($key);
        $tables[$name] = [
            'columns' => $schema->getColumns($name),
            'indexes' => $schema->getIndexes($name),
            'foreign_keys' => $foreignKeys,
        ];
    }
    ksort($tables);

    return $tables;
};
$fresh = $inventory('qa_fresh');
$upgraded = $inventory('qa_upgrade');
if ($fresh !== $upgraded) {
    throw new RuntimeException('Fresh and upgraded tenant schemas differ.');
}
$evidence = [
    'central' => $inventory('mysql'), 'tenant_fresh' => $fresh, 'tenant_upgraded' => $upgraded,
    'preserved_customer_uuid' => $customerUuid, 'preserved_bill_uuid' => $billUuid,
    'tenant_migrations' => count($files), 'pre_phase16_migrations' => count($before),
];
file_put_contents('/qa/results/effective-schema.json', json_encode($evidence, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));

// A disposable DDL interruption demonstrates that a resumable migration can finish.
$directory = '/qa/storage/schema-probe';
mkdir($directory, 0700, true);
$probe = $directory.'/2026_12_20_999999_schema_probe.php';
file_put_contents($probe, <<<'MIGRATION'
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        if (! Schema::hasTable('qa_migration_probe')) {
            Schema::create('qa_migration_probe', function (Blueprint $table): void { $table->id(); });
            throw new RuntimeException('Synthetic interruption after DDL.');
        }
    }
};
MIGRATION);
try {
    Artisan::call('migrate', ['--database' => 'qa_upgrade', '--path' => [$probe], '--realpath' => true, '--force' => true]);
    throw new LogicException('Expected the synthetic migration interruption.');
} catch (RuntimeException $exception) {
    if ($exception->getMessage() !== 'Synthetic interruption after DDL.') {
        throw $exception;
    }
}
$runMigrations('qa_upgrade', [$probe]);
if (! Schema::connection('qa_upgrade')->hasTable('qa_migration_probe')) {
    throw new RuntimeException('Migration recovery did not retain the committed DDL.');
}
echo "Fresh and upgraded schemas match. Historical identifiers and values preserved. Synthetic DDL interruption recovered.\n";
