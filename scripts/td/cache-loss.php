<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Redis as Connections;

// Reconnect the recovery observer to empty state. Never delete any key or reset a database.
$cacheClient = Connections::connection('cache')->client();
$queueClient = Connections::connection('default')->client();
foreach ([$cacheClient, $queueClient] as $client) {
    if ($client->getHost() !== getcwd().'/private.sock'
        || (string) $client->info('server')['process_id'] !== getenv('TD_REDIS_PID')) {
        throw new RuntimeException('Refusing a non-fixture connection.');
    }
}
if ($cacheClient->getDBNum() !== 1 || $queueClient->getDBNum() !== 0
    || ! $cacheClient->set('td:cache-proof', 'before') || ! $queueClient->set('td:queue-proof', 'before')
    || ! $cacheClient->select(2) || $cacheClient->dbSize() !== 0 || $cacheClient->get('td:cache-proof') !== false
    || $queueClient->get('td:queue-proof') !== 'before') {
    throw new RuntimeException('Cache loss simulation failed.');
}
echo "Recovery sees empty cache, queue canary intact.\n";
