<?php

declare(strict_types=1);

// Run: php tests/export_test.php
error_reporting(E_ALL);
require dirname(__DIR__) . '/class/Json.php';
require dirname(__DIR__) . '/class/LogExporter.php';

use XoopsModules\Userlog\LogExporter;

$row = [
    'log_id' => '7', 'log_time' => '1798189200', 'uid' => '1', 'admin' => '1', 'last_login' => '0', 'item_id' => '',
    'groups' => '[1,2]', 'url' => '[not json] =1+1', 'post' => '{"q":"x","pass":"***"}', 'cookie' => '', 'uname' => 'admin',
];
$doc = json_decode(LogExporter::toJson([7 => $row, 8 => ['log_id' => 8, 'groups' => 'g1g3', 'post' => ['a' => 1]]]), true, 512, JSON_THROW_ON_ERROR);
[$first, $second] = $doc['logs'];

$checks = [
    'total'          => 2 === $doc['total'],
    'list'           => array_is_list($doc['logs']),
    'numbers'        => 7 === $first['log_id'] && 1 === $first['uid'] && 1 === $first['admin'],
    'time'           => date(DATE_ATOM, 1798189200) === $first['log_time'],
    'no time'        => null === $first['last_login'],
    'empty number'   => null === $first['item_id'],
    'payload nested' => 'x' === $first['post']['q'],
    'empty payload'  => null === $first['cookie'],
    'groups'         => [1, 2] === $first['groups'],
    'legacy groups'  => [1, 3] === $second['groups'],
    'array payload'  => 1 === $second['post']['a'],
    'text untouched' => '[not json] =1+1' === $first['url'],
    'no logs'        => [] === json_decode(LogExporter::toJson([]), true)['logs'],
];
$failed = array_keys(array_filter($checks, static fn (bool $ok): bool => !$ok));
echo count($checks) - count($failed), '/', count($checks), ' passed', PHP_EOL;
if ($failed) {
    echo 'FAILED: ', implode(', ', $failed), PHP_EOL;
    exit(1);
}