<?php

declare(strict_types=1);

// Run: php tests/filereport_test.php
error_reporting(E_ALL);
foreach (['Json', 'UserAgent', 'LogFile', 'LogRetention', 'FileReport', 'StorageDefaults'] as $class) {
    require dirname(__DIR__) . "/class/{$class}.php";
}

use XoopsModules\Userlog\FileReport;
use XoopsModules\Userlog\LogFile;
use XoopsModules\Userlog\StorageDefaults;

$dir = sys_get_temp_dir() . '/userlog_report_' . bin2hex(random_bytes(4));
mkdir($dir);
$line = static fn (int $time, array $more): string => json_encode(['log_id' => null, 'log_time' => $time] + $more) . "\n";
$news = ['module' => 'news', 'module_name' => 'News', 'script' => 'article.php', 'item_name' => 'storyid', 'item_id' => 7, 'uid' => 1, 'groups' => [1, 2]];
$home = ['module' => 'system-root', 'module_name' => 'System', 'script' => 'index.php', 'uid' => 0, 'groups' => [3]];

// oldest entries are in a gzipped rotated file, the newest in the working file
$old = $dir . '/nav_2026-12-24_00-00-00.log';
file_put_contents($old, $line(100, $home) . $line(200, $news + ['pagetitle' => 'Old title']));
LogFile::compress($old);
file_put_contents($dir . '/nav.log', $line(2000000000, $news + ['pagetitle' => 'New title']) . "broken\n" . $line(2000000001, ['uid' => 0, 'groups' => [20]] + $news));
$rows = static fn (int $max = 0, int $since = 0): array => iterator_to_array(FileReport::rows($dir, 'nav', 'log', $max, $since), false);

$link   = 'modules/news/article.php?storyid=7';
$views  = FileReport::views($rows());
$login  = static fn (int $time, array $post): array => ['log_time' => $time, 'uid' => 0, 'post' => ['uname' => 'joe', 'login_patch' => 1] + $post];
$logins = [
    $login(4, ['success' => 1, 'level' => 1, 'last_visit' => 9]),
    ['log_time' => 3, 'uid' => 0, 'post' => ['subject' => 'not a login']],
    $login(2, []),
    $login(1, ['vpass' => '***', 'success' => 1]),
];
$times = static fn (int ...$f): array => array_column(FileReport::logins($logins, 10, ...$f), 'log_time');

$checks = [
    'newest first, gz included' => [2000000001, 2000000000, 200, 100] === array_column($rows(), 'log_time'),
    'entry limit'               => [2000000001] === array_column($rows(1), 'log_time'),
    'period skips old files'    => [2000000001, 2000000000] === array_column($rows(0, 1999999999), 'log_time'),
    'missing folder'            => [] === iterator_to_array(FileReport::rows($dir . '/nope', 'nav', 'log'), false),
    'views counted per page'    => [$link => 3, 'index.php' => 1] === array_combine(array_keys($views), array_column($views, 'count')),
    'module total'              => 3 === $views[$link]['module_count'],
    'ascending'                 => 'index.php' === array_key_first(FileReport::views($rows(), 10, 0, 'count', 'ASC')),
    'limit and start'           => ['index.php'] === array_keys(FileReport::views($rows(), 1, 1)),
    'module filter'             => ['index.php'] === array_keys(FileReport::views($rows(), 10, 0, 'count', 'DESC', ['system-root' => null])),
    'item filter'               => [] === FileReport::views($rows(), 10, 0, 'count', 'DESC', ['news' => ['item_name' => ['topic_id'], 'script' => []]]),
    'user filter'               => 2 === FileReport::views($rows(), 10, 0, 'count', 'DESC', [], ['1'])[$link]['count'],
    'group 2 is not group 20'   => 2 === FileReport::views($rows(), 10, 0, 'count', 'DESC', [], [], ['2'])[$link]['count'],
    'all logins'                => [4, 2, 1] === $times(0, 0, 0, 0),
    'login only'                => [4, 2] === $times(1, 0, 0, 0),
    'register only'             => [1] === $times(2, 0, 0, 0),
    'failed only'               => [2] === $times(0, 1, 0, 0),
    'logins ascending'          => [1, 2] === array_column(FileReport::logins($logins, 2, 0, 0, 0, 0, 'ASC'), 'log_time'),
    'first setting is private'  => [] === array_intersect(StorageDefaults::FIRST_SETTING, ['store_db', 'post', 'request', 'cookie', 'session', 'env', 'header']),
];

array_map('unlink', glob($dir . '/*') ?: []);
rmdir($dir);
$failed = array_keys(array_filter($checks, static fn (bool $ok): bool => !$ok));
echo count($checks) - count($failed), '/', count($checks), ' passed', PHP_EOL;
if ($failed) {
    echo 'FAILED: ', implode(', ', $failed), PHP_EOL;
    exit(1);
}
