<?php

require dirname(__DIR__) . '/class/Json.php';
require dirname(__DIR__) . '/class/UserAgent.php';

use XoopsModules\Userlog\Json;
use XoopsModules\Userlog\UserAgent;

$ua = [
    'edge'    => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Safari/537.36 Edg/130.0',
    'iphone'  => 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.0 Mobile/15E148 Safari/604.1',
    'android' => 'Mozilla/5.0 (Linux; Android 14) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Mobile Safari/537.36',
    'bot'     => 'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)',
];
$matches = static function (int $id, string $json): bool {
    foreach (Json::groupPatterns($id) as $pattern) {
        if (preg_match('/^' . str_replace('%', '.*', preg_quote($pattern, '/')) . '$/', $json)) {
            return true;
        }
    }

    return false;
};
$cases = [
    'list from JSON'            => ['a', 'b'] === Json::decodeList('["a","b"]'),
    'list from legacy string'   => ['uid', 'url'] === Json::decodeList('uid,url'),
    'empty list'                => [] === Json::decodeList(''),
    'broken JSON'               => [] === Json::decodeList('["a"'),
    'groups from JSON'          => [1, 20] === Json::decodeGroups('[1,20]'),
    'groups from legacy'        => [1, 20] === Json::decodeGroups('g1g20'),
    'group found anywhere'      => $matches(2, '[2]') && $matches(2, '[2,3]') && $matches(2, '[1,2,3]') && $matches(2, '[1,2]'),
    'group 2 is not 20 or 12'   => !$matches(2, '[20]') && !$matches(2, '[1,12]') && !$matches(2, '[1,20,3]'),
    'invalid UTF-8 still encodes' => str_starts_with(Json::encode(["a\xff"]), '["a'),
    'edge on Windows'           => 'Edge' === UserAgent::browser($ua['edge']) && 'Windows' === UserAgent::platform($ua['edge']),
    'safari on iOS'             => 'Safari' === UserAgent::browser($ua['iphone']) && 'iOS' === UserAgent::platform($ua['iphone']),
    'chrome on Android'         => 'Chrome' === UserAgent::browser($ua['android']) && 'Android' === UserAgent::platform($ua['android']),
    'crawler'                   => 'crawler' === UserAgent::browser($ua['bot']),
    'unknown'                   => 'unknown' === UserAgent::browser('') && 'unknown' === UserAgent::platform(''),
];
$failed = array_keys(array_filter($cases, static fn (bool $ok): bool => !$ok));
foreach ($failed as $name) {
    echo "FAIL {$name}\n";
}
echo count($cases) - count($failed), '/', count($cases), " passed\n";
exit($failed ? 1 : 0);
