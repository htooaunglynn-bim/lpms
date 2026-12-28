<?php

declare(strict_types=1);

$lock = json_decode(file_get_contents('composer.lock'), true, flags: JSON_THROW_ON_ERROR);
$installed = json_decode(file_get_contents('vendor/composer/installed.json'), true, flags: JSON_THROW_ON_ERROR);

$index = static function (array $packages): array {
    $result = [];
    foreach ($packages as $package) {
        $result[$package['name']] = [
            $package['version'],
            $package['source']['reference'] ?? null,
            $package['dist']['reference'] ?? null,
        ];
    }
    ksort($result);

    return $result;
};

if ($index(array_merge($lock['packages'], $lock['packages-dev'])) !== $index($installed['packages'])) {
    fwrite(STDERR, "Supplied vendor metadata does not match composer.lock.\n");
    exit(1);
}
require 'vendor/autoload.php';
echo 'Exact-lock install verified ('.count($installed['packages'])." packages).\n";
