<?php

declare(strict_types=1);

// Run: php tests/storage_test.php
error_reporting(E_ALL);
require dirname(__DIR__) . '/class/StorageDefaults.php';

use XoopsModules\Userlog\StorageDefaults;

$all    = ['uid', 'url', 'store_db', 'store_file'];
$checks = [
    'nothing ticked: file only' => ['uid', 'url', 'store_file'] === StorageDefaults::apply([], $all),
    'no storage ticked: file'   => ['uid', 'store_file'] === StorageDefaults::apply(['uid'], ['uid']),
    'database on purpose'       => ['uid', 'store_db'] === StorageDefaults::apply(['uid', 'store_db'], ['uid', 'store_db']),
    'both on purpose'           => $all === StorageDefaults::apply($all, $all),
    'new form stores to file'   => \in_array('store_file', StorageDefaults::FIRST_SETTING, true)
        && !\in_array('store_db', StorageDefaults::FIRST_SETTING, true),
    'database unconfirmed: file' => ['uid', 'store_file'] === StorageDefaults::gateDatabase(['uid', 'store_db'], false, false),
    'database confirmed'         => ['uid', 'store_db'] === StorageDefaults::gateDatabase(['uid', 'store_db'], false, true),
    'database already on stays'  => ['uid', 'store_db'] === StorageDefaults::gateDatabase(['uid', 'store_db'], true, false),
    'no log file: fallback size' => 2048 === StorageDefaults::averageEntrySize(__DIR__ . '/no-such.log'),
];
$tmp = tempnam(sys_get_temp_dir(), 'ul');
file_put_contents($tmp, str_repeat(str_repeat('x', 99) . "\n", 4));
$checks['average entry size'] = 100 === StorageDefaults::averageEntrySize($tmp);
unlink($tmp);
$failed = array_keys(array_filter($checks, static fn (bool $ok): bool => !$ok));
echo count($checks) - count($failed), '/', count($checks), ' passed', PHP_EOL;
if ($failed) {
    echo 'FAILED: ', implode(', ', $failed), PHP_EOL;
    exit(1);
}
