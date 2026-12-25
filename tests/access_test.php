<?php
/**
 * Access rules from admin/addon/perm.php.
 *
 * Run: php tests/access_test.php
 */

define('XOOPS_ROOT_PATH', __DIR__);

class XoopsUser
{
    public function __construct(private int $uid, private array $groups) {}
    public function getVar(string $key): int { return $this->uid; }
    public function getGroups(): array { return $this->groups; }
}

require dirname(__DIR__) . '/class/Access.php';

$file = tempnam(sys_get_temp_dir(), 'perm');
$failed = 0;
$check = static function (string $label, bool $expected, mixed $user, array $uid, array $group) use ($file, &$failed): void {
    file_put_contents($file, '<?php return ' . var_export(['super' => ['uid' => $uid, 'group' => $group]], true) . ';');
    clearstatcache();
    if (function_exists('opcache_invalidate')) {
        opcache_invalidate($file, true);
    }
    $ok = $expected === \XoopsModules\Userlog\Access::isAllowed($user, $file);
    $failed += $ok ? 0 : 1;
    echo ($ok ? 'ok   ' : 'FAIL ') . $label . PHP_EOL;
};
$user = new XoopsUser(5, ['1', '4']);
$check('empty lists allow everyone', true, $user, [], []);
$check('listed uid', true, $user, [5], []);
$check('other uid', false, $user, [1], []);
$check('listed group', true, $user, [1], [4]);
$check('other group', false, $user, [], [7]);
$check('no user while restricted', false, null, [5], []);
$check('guest as XOOPS stores it', false, '', [5], []);
$check('guest, no restriction', true, '', [], []);
unlink($file);
echo 'ok   missing file allows: ' . var_export(\XoopsModules\Userlog\Access::isAllowed($user, $file), true) . PHP_EOL;
exit($failed > 0 ? 1 : 0);
