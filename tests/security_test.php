<?php

declare(strict_types=1);

// Run: php tests/security_test.php
error_reporting(E_ALL);
foreach (['FailedLogins', 'ProtectorBridge', 'AdminActions', 'SettingLookup'] as $class) {
    require dirname(__DIR__) . "/class/{$class}.php";
}

use XoopsModules\Userlog\AdminActions;
use XoopsModules\Userlog\FailedLogins;
use XoopsModules\Userlog\ProtectorBridge;
use XoopsModules\Userlog\SettingLookup;

$site     = 'http://site.test/modules/';
$describe = static fn (array $row): string => implode('|', AdminActions::describe($row + ['module' => 'news', 'module_name' => 'News']));
$post     = ['uname' => 'joe', 'pass' => 'x'];
$base     = ['uid' => 1, 'uname' => 'admin', 'request_method' => 'POST', 'pageadmin' => 1, 'module' => 'news', 'log_time' => 5];

$checks = [
    'refused login'          => FailedLogins::isRefusal('POST', $post, 'Incorrect Login!', 'Incorrect Login!'),
    'other message'          => !FailedLogins::isRefusal('POST', $post, 'Thank you', 'Incorrect Login!'),
    'message not loaded'     => !FailedLogins::isRefusal('POST', $post, '', ''),
    'not a form'             => !FailedLogins::isRefusal('GET', $post, 'Incorrect Login!', 'Incorrect Login!'),
    'no name typed'          => !FailedLogins::isRefusal('POST', ['uname' => ''], 'Incorrect Login!', 'Incorrect Login!'),
    'name sent as a list'    => !FailedLogins::isRefusal('POST', ['uname' => ['a']], 'Incorrect Login!', 'Incorrect Login!'),
    'blocking is off'        => !ProtectorBridge::shouldBlock(1000, 0),
    'below the limit'        => !ProtectorBridge::shouldBlock(29, 30),
    'limit reached'          => ProtectorBridge::shouldBlock(30, 30),
    'limit too low is 5'     => !ProtectorBridge::shouldBlock(4, 1) && ProtectorBridge::shouldBlock(5, 1),
    'no Protector'           => null === ProtectorBridge::create(),
    'saved, from form page'  => 'saved|article 5|News' === $describe(['url' => '/modules/news/admin/articles.php', 'referer' => $site . 'news/admin/articles.php?article_id=5&op=edit']),
    'deleted'                => 'deleted|story 7|News' === $describe(['url' => '/modules/news/admin/index.php?op=delete&storyid=7', 'referer' => '']),
    'form wins over referer' => 'deleted|item 3|News' === $describe(['url' => '/x.php', 'referer' => $site . 'x.php?op=edit&id=9', 'post' => ['op' => 'del', 'id' => '3']]),
    'form stored as text'    => 'deleted|item 3|News' === $describe(['url' => '/x.php', 'post' => '{"op":"del","id":3}']),
    'nothing known'          => 'saved||News' === $describe(['url' => '/x.php']),
    'module update'          => 'updated|userlog|' === $describe(['url' => '/modules/system/admin.php', 'referer' => $site . 'system/admin.php?fct=modulesadmin&op=update&module=userlog']),
    'module uninstall'       => 'uninstalled|news|' === $describe(['url' => '/a.php', 'post' => ['fct' => 'modulesadmin', 'op' => 'uninstall_ok', 'module' => 'news']]),
    'system area'            => 'saved||System > preferences' === $describe(['module_name' => 'System', 'url' => '/modules/system/admin.php?fct=preferences&op=save']),
    'preferences page'       => 'saved||System > preferences' === $describe(['module_name' => 'System', 'url' => '/modules/system/admin.php?fct=preferences', 'referer' => $site . 'system/admin.php?fct=preferences&op=show&confcat_id=1']),
    'setting for everybody'  => ['a', ''] === SettingLookup::find(['all' => ['a', '']], 0, [3], '5') && 'all' === SettingLookup::key('uid', '0'),
    'user before group'      => ['u', ''] === SettingLookup::find(['all' => ['a', ''], 'gid 2' => ['g', ''], 'uid 7' => ['u', '']], 7, [2], '5'),
    'group before address'   => ['g', ''] === SettingLookup::find(['ip 5' => ['i', ''], 'gid 2' => ['g', '']], 7, ['1', '2'], '5'),
    'no setting'             => false === SettingLookup::find(['uid 8' => ['u', '']], 7, [2], '5'),
    'only admin forms'       => 1 === count(AdminActions::fromRows([$base, ['request_method' => 'GET'] + $base, ['pageadmin' => 0] + $base, ['uid' => 0] + $base])),
    'limit'                  => 2 === count(AdminActions::fromRows([$base, $base, $base], 2)),
];
$failed = array_keys(array_filter($checks, static fn (bool $ok): bool => !$ok));
echo count($checks) - count($failed), '/', count($checks), ' passed', PHP_EOL;
if ($failed) {
    echo 'FAILED: ', implode(', ', $failed), PHP_EOL;
    exit(1);
}
