<?php

declare(strict_types=1);

// Run: php tests/logfile_test.php
error_reporting(E_ALL);
require dirname(__DIR__) . '/class/LogFile.php';
require dirname(__DIR__) . '/class/LogRetention.php';

use XoopsModules\Userlog\LogFile;
use XoopsModules\Userlog\LogRetention;

$dir = sys_get_temp_dir() . '/userlog_logfile_' . bin2hex(random_bytes(4));
mkdir($dir);
$now  = strtotime('2026-12-25 12:00:00');
$data = str_repeat('{"log_id":1,"url":"/index.php"}' . "\n", 200);
$file = $dir . '/nav_2026-12-24_00-00-00.log';

$checks = [];
file_put_contents($file, $data);
$packed                        = LogFile::compress($file);
$checks['compressed']          = $packed === $file . '.gz' && is_file($packed) && !is_file($file);
$checks['smaller']             = filesize($packed) < strlen($data) / 5;
$checks['reads back']          = $data === LogFile::read($packed);
file_put_contents($file, $data);
$checks['reads plain']         = $data === LogFile::read($file);
$checks['never overwrites gz'] = $file === LogFile::compress($file) && is_file($file);
unlink($file);
$checks['missing file']        = false === LogFile::read($file);

$keyed                        = LogFile::keyLines(['{"log_id":0,"url":"/a"}', '{"log_id":0,"url":"/b"}', '{"log_id":0,"url":"/a"}', '']);
$checks['every line has an id'] = 3 === count($keyed);
$checks['ids are stable']       = array_keys($keyed)[0] === array_key_first(LogFile::keyLines(['{"log_id":0,"url":"/a"}']));
$col                            = [3, 1, 2];
$sorted                         = $keyed;
array_multisort($col, SORT_ASC, $sorted);
$checks['sorting keeps ids']    = [] === array_diff_key($keyed, $sorted);

// 2026-12-24 (gz) plus three older plain files
foreach (['2026-11-27', '2026-12-20', '2026-12-22'] as $day) {
    touch("{$dir}/nav_{$day}_00-00-00.log");
}
$checks['nothing expiring']    = [] === LogRetention::expiring($dir, 'nav', 'log', 10, 0, 3, $now);
$checks['age warns ahead']     = ['nav_2026-11-27_00-00-00.log'] === LogRetention::expiring($dir, 'nav', 'log', 10, 30, 3, $now);
$checks['count warns ahead']   = ['nav_2026-11-27_00-00-00.log'] === LogRetention::expiring($dir, 'nav', 'log', 4, 0, 3, $now);
$checks['gz is pruned too']    = 3 === LogRetention::prune($dir, 'nav', 'log', 1, 0, $now) && is_file($packed);

array_map('unlink', glob($dir . '/*') ?: []);
rmdir($dir);
$failed = array_keys(array_filter($checks, static fn (bool $ok): bool => !$ok));
echo count($checks) - count($failed), '/', count($checks), ' passed', PHP_EOL;
if ($failed) {
    echo 'FAILED: ', implode(', ', $failed), PHP_EOL;
    exit(1);
}
