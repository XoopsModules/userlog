<?php

declare(strict_types=1);

// Run: php tests/stats_rules_test.php

namespace Xmf\Module {
    class Helper
    {
    }
}

namespace {
    error_reporting(E_ALL);
    define('XOOPS_ROOT_PATH', __DIR__);
    require dirname(__DIR__) . '/class/helper.php';

    $helper = (new ReflectionClass(\XoopsModules\Userlog\Helper::class))->newInstanceWithoutConstructor();
    $hits   = static function (int|string $percent) use ($helper): int {
        mt_srand(1);
        $count = 0;
        for ($i = 0; $i < 10000; ++$i) {
            $count += $helper->probCheck($percent) ? 1 : 0;
        }

        return $count;
    };

    $checks = [
        '0 percent never'    => 0 === $hits(0),
        '100 percent always' => 10000 === $hits(100),
        '10 percent is rare' => abs($hits(10) - 1000) < 150,
        'config string'      => abs($hits('20') - 2000) < 200,
    ];
    $failed = array_keys(array_filter($checks, static fn (bool $ok): bool => !$ok));
    echo count($checks) - count($failed), '/', count($checks), ' passed', PHP_EOL;
    if ($failed) {
        echo 'FAILED: ', implode(', ', $failed), PHP_EOL;
        exit(1);
    }
}
