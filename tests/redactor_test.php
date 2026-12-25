<?php

declare(strict_types=1);

// Run: php tests/redactor_test.php
error_reporting(E_ALL);
require dirname(__DIR__) . '/class/Redactor.php';

use XoopsModules\Userlog\Redactor;

$out = (new Redactor())->redact([
    'post'    => ['uname' => 'anna', 'pass' => 'a1', 'password' => 'b2', 'vpass' => 'c3', 'nested' => ['oldpass' => 'd4']],
    'request' => ['pass' => 'a1', 'topic_id' => '7'],
    'session' => ['XOOPS_TOKEN_SESSION' => ['t'], 'xoopsUserId' => 3, 'xoopsUserPfp' => 'f0f0', 'PHPDEBUGBAR_STACK_DATA' => ['x' => 'y']],
    'cookie'  => ['PHPSESSID' => 'abc', 'theme' => 'x'],
    'header'  => ['Set-Cookie: a=b', 'Content-Type: text/html'],
    'url'     => '/user.php?op=actv&token=abc&id=5',
    'uid'     => 3,
]);

$checks = [
    'post password'    => Redactor::MASK === $out['post']['password'],
    'post vpass'       => Redactor::MASK === $out['post']['vpass'],
    'nested'           => Redactor::MASK === $out['post']['nested']['oldpass'],
    'keys are kept'    => array_key_exists('pass', $out['post']) && 'anna' === $out['post']['uname'],
    'request'          => Redactor::MASK === $out['request']['pass'] && '7' === $out['request']['topic_id'],
    'session token'    => Redactor::MASK === $out['session']['XOOPS_TOKEN_SESSION'] && 3 === $out['session']['xoopsUserId'],
    'password print'   => Redactor::MASK === $out['session']['xoopsUserPfp'],
    'debug data'       => Redactor::MASK === $out['session']['PHPDEBUGBAR_STACK_DATA'],
    'cookies'          => ['PHPSESSID' => Redactor::MASK, 'theme' => Redactor::MASK] === $out['cookie'],
    'headers'          => ['Set-Cookie: ***', 'Content-Type: text/html'] === $out['header'],
    'url'              => '/user.php?op=actv&token=***&id=5' === $out['url'],
    'other untouched'  => 3 === $out['uid'],
];
$failed = array_keys(array_filter($checks, static fn (bool $ok): bool => !$ok));
echo count($checks) - count($failed), '/', count($checks), ' passed', PHP_EOL;
if ($failed) {
    echo 'FAILED: ', implode(', ', $failed), PHP_EOL;
    exit(1);
}
