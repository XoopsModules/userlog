<?php

declare(strict_types=1);

// Run: php tests/statistics_test.php
error_reporting(E_ALL);
foreach (['Json', 'UserAgent', 'LogFile', 'LogRetention', 'FileReport', 'PageView', 'StatsOverview'] as $class) {
    require dirname(__DIR__) . "/class/{$class}.php";
}

use XoopsModules\Userlog\FileReport;
use XoopsModules\Userlog\PageView;
use XoopsModules\Userlog\StatsOverview;
use XoopsModules\Userlog\UserAgent;

$firefox = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:140.0) Gecko/20100101 Firefox/140.0';
$entry   = ['uid' => 0, 'user_ip' => '192.0.2.1', 'user_agent' => $firefox, 'script' => 'article.php', 'referer' => 'https://www.Example.org/a', 'pagetitle' => 'Hello', 'pageadmin' => 0, 'module' => 'news', 'request_method' => 'GET', 'item_name' => 'storyid', 'item_id' => 7];
$view    = static fn (array $more = [], array $server = [], bool $redirect = false): ?PageView => PageView::fromEntry($more + $entry, $server, $redirect);
$now     = strtotime('2026-12-25 12:00:00');
$days    = static function (int $n, int $views): array {
    $r = [];
    for ($i = $n - 1; $i >= 0; --$i) {
        $r[date('Y-m-d', strtotime("2026-12-25 12:00 -{$i} days"))] = ['views' => $views, 'visitors' => 1];
    }

    return $r;
};
$rows = [
    ['log_time' => 300, 'uid' => 1, 'uname' => 'admin', 'module' => 'news', 'script' => 'index.php', 'pageadmin' => 1, 'user_agent' => $firefox],
    ['log_time' => 200, 'uid' => 2, 'uname' => 'joe', 'module' => 'news', 'script' => 'index.php', 'pageadmin' => 0, 'user_agent' => $firefox],
    ['log_time' => 150, 'uid' => 1, 'uname' => 'admin', 'module' => 'system', 'request_method' => 'POST', 'referer' => 'http://x/admin.php?fct=modulesadmin&op=install&module=news', 'pageadmin' => 1],
    ['log_time' => 100, 'uid' => 0, 'module' => 'news', 'script' => 'index.php', 'pageadmin' => 0, 'user_agent' => 'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)'],
];
$year = StatsOverview::chart($days(365, 2));

$checks = [
    'page view'                => 'modules/news/article.php?storyid=7' === $view()?->link,
    'module of a script'       => ['news', 'news', ''] === array_map(PageView::moduleOfScript(...), ['/modules/news/admin/index.php', '/sub/modules/news/index.php', '/index.php']),
    'admin script'             => PageView::isAdminScript('/modules/news/admin/index.php') && !PageView::isAdminScript('/modules/news/admin.php'),
    'referrer host'            => 'example.org' === $view()->referrer('http://site.test'),
    'own site is no referrer'  => '' === $view(['referer' => 'http://www.site.test/x'])->referrer('http://site.test'),
    'no referrer'              => '' === $view(['referer' => ''])->referrer('http://site.test'),
    'admin page'               => null === $view(['pageadmin' => 1]),
    'form post'                => null === $view(['request_method' => 'POST']),
    'redirect'                 => null === $view([], [], true),
    'background request'       => null === $view([], ['HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest']),
    'prefetch'                 => null === $view([], ['HTTP_SEC_PURPOSE' => 'prefetch;prerender']),
    'crawler'                  => null === $view(['user_agent' => 'Mozilla/5.0 (compatible; bingbot/2.0; +http://www.bing.com/bingbot.htm)']),
    'no browser name'          => null === $view(['user_agent' => '']),
    'phone named Cubot'        => !UserAgent::isCrawler('Mozilla/5.0 (Linux; Android 14; CUBOT P80) AppleWebKit/537.36 Chrome/143.0 Mobile Safari/537.36'),
    'user is one visitor'      => $view(['uid' => 5])->visitor === $view(['uid' => 5, 'user_ip' => '198.51.100.9'])->visitor,
    'guests differ by address' => $view()->visitor !== $view(['user_ip' => '198.51.100.9'])->visitor,
    'period'                   => ['2026-12-19', '2026-12-25'] === StatsOverview::period(7, 0, $now),
    'period before'            => ['2026-12-12', '2026-12-18'] === StatsOverview::period(7, 1, $now),
    'change'                   => 50 === StatsOverview::change(15, 10) && -100 === StatsOverview::change(0, 10),
    'nothing to compare'       => null === StatsOverview::change(5, 0) && null === StatsOverview::change(5, 3, false),
    'axis'                     => [4, 8, 12, 160, 600] === array_map(StatsOverview::ceiling(...), [0, 7, 11, 130, 501]),
    'daily columns'            => 30 === count(StatsOverview::chart($days(30, 3))['columns']),
    'weekly columns'           => 53 === count($year['columns']) && 14 === end($year['columns'])['views'] && '2026-12-25' === end($year['columns'])['to'],
    'weeks add up'             => 730 === array_sum(array_column($year['columns'], 'views')),
    'views without admin/bots' => 1 === array_sum(array_column(FileReport::views($rows), 'count')),
    'views with admin pages'   => 3 === array_sum(array_column(FileReport::views($rows, 10, 0, 'count', 'DESC', [], [], [], true), 'count')),
    'entries per period'       => ['new' => 2, 'all' => 4] === FileReport::countSince($rows, ['new' => 200, 'all' => 0]),
    'active users'             => [[1, 2, 300], [2, 1, 200]] === array_map(static fn (array $u): array => [$u['uid'], $u['views'], $u['last']], FileReport::users($rows)),
    'module administration'    => [150] === array_column(FileReport::moduleAdmin($rows), 'log_time'),
];
$failed = array_keys(array_filter($checks, static fn (bool $ok): bool => !$ok));
echo count($checks) - count($failed), '/', count($checks), ' passed', PHP_EOL;
if ($failed) {
    echo 'FAILED: ', implode(', ', $failed), PHP_EOL;
    exit(1);
}
