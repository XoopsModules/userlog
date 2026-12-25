<?php

declare(strict_types=1);

// Run: php tests/retention_test.php
error_reporting(E_ALL);
require dirname(__DIR__) . '/class/LogRetention.php';

use XoopsModules\Userlog\LogRetention;

$dir = sys_get_temp_dir() . '/userlog_retention_' . bin2hex(random_bytes(4));
mkdir($dir);
$now   = strtotime('2026-12-25 12:00:00');
$old   = 'nav_2026-10-01_00-00-00.log';
$mine  = ['nav.log', 'nav_backup.log', 'other_2026-01-01_00-00-00.log'];
$dated = ['nav_2026-12-22_00-00-00.log', 'nav_2026-12-23_00-00-00.log', 'nav_2026-12-24_00-00-00.log'];
$reset = static function () use ($dir, $old, $mine, $dated): void {
    array_map('unlink', glob($dir . '/*') ?: []);
    foreach ([$old, ...$mine, ...$dated] as $name) {
        touch($dir . '/' . $name);
    }
};
$left = static fn (): array => array_values(array_diff(scandir($dir), ['.', '..']));
$has  = static fn (array $names): bool => [] === array_diff($names, $left());

$checks = [];
$reset();
$checks['age removes only old']  = 1 === LogRetention::prune($dir, 'nav', 'log', 10, 30, $now) && !in_array($old, $left(), true) && $has($dated);
$reset();
$checks['count keeps newest']    = 3 === LogRetention::prune($dir, 'nav', 'log', 1, 0, $now) && $has([$dated[2]]) && !in_array($dated[1], $left(), true);
$checks['other files untouched'] = $has($mine);
$reset();
$checks['zero days: no age cap'] = 0 === LogRetention::prune($dir, 'nav', 'log', 10, 0, $now);
$checks['missing folder']        = 0 === LogRetention::prune($dir . '/nope', 'nav', 'log', 1, 1, $now);

array_map('unlink', glob($dir . '/*') ?: []);
rmdir($dir);
$failed = array_keys(array_filter($checks, static fn (bool $ok): bool => !$ok));
echo count($checks) - count($failed), '/', count($checks), ' passed', PHP_EOL;
if ($failed) {
    echo 'FAILED: ', implode(', ', $failed), PHP_EOL;
    exit(1);
}
