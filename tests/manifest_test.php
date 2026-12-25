<?php
/**
 * The module manifest is included inside XoopsModule::loadInfo(), so it shares that
 * method's variables and runs on every module list. It must only describe the module.
 *
 * Run: php tests/manifest_test.php
 */

$source = file_get_contents(dirname(__DIR__) . '/xoops_version.php');
$tokens = token_get_all($source);
$found  = [];

foreach ($tokens as $token) {
    if (!is_array($token)) {
        continue;
    }
    [$id, $text] = $token;
    if (T_VARIABLE === $id && !in_array($text, ['$modversion', '$moduleDirName'], true)) {
        $found[$text] = 'variable ' . $text;
    }
    if (T_GLOBAL === $id) {
        $found['global'] = 'global statement';
    }
    if (T_STRING === $id && 'redirect_header' === strtolower($text)) {
        $found['redirect'] = 'redirect_header()';
    }
}

if ([] !== $found) {
    echo 'FAIL: xoops_version.php has side effects: ' . implode(', ', $found) . PHP_EOL;
    exit(1);
}
echo 'OK: xoops_version.php only describes the module' . PHP_EOL;