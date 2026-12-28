<?php

declare(strict_types=1);

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Redis as Connections;

$socket = getcwd().'/private.sock';
if (getenv('REDIS_HOST') !== $socket || getenv('REDIS_URL') !== false || filetype($socket) !== 'socket'
    || ! preg_match('#^/tmp/td-http\.[a-zA-Z0-9]{10}$#D', getcwd())) {
    throw new RuntimeException('Private socket required.');
}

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
$db = getenv('TENANT_DB_PREFIX').'central';
if (! $app->environment('testing') || ! preg_match('/^test_[a-f0-9]{16}_central$/D', $db)
    || config('database.connections.mysql.database') !== $db || config('database.connections.mysql.host') !== 'mysql'
    || config('sms.driver') !== 'log' || config('mail.default') !== 'array' || config('cache.default') !== 'redis'
    || config('fcm.enabled') || config('queue.default') !== 'redis') {
    throw new RuntimeException('Unsafe test configuration.');
}
foreach (['default' => 0, 'cache' => 1] as $name => $index) {
    $settings = config('database.redis.'.$name);
    if ($settings['host'] !== $socket || $settings['url'] || (int) $settings['port'] !== 0 || (int) $settings['database'] !== $index) {
        throw new RuntimeException('Redis connection mismatch.');
    }
    $client = Connections::connection($name)->client();
    $info = $client->info('server');
    if ($client->getHost() !== $socket || $client->getDBNum() !== $index || (int) $info['tcp_port'] !== 0
        || (string) $info['process_id'] !== getenv('TD_REDIS_PID') || $client->dbSize() !== 0
        || array_filter($client->rawCommand('COMMAND', 'INFO', 'FLUSHDB', 'FLUSHALL'))) {
        throw new RuntimeException('Unexpected process, nonempty database or unsafe commands.');
    }
}
echo "Private Redis PID and socket verified, shared host rejected, both flush commands disabled.\n";
