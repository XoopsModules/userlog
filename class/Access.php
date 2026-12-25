<?php
/*
 You may not change or alter any portion of this comment or credits
 of supporting developers from this source code or any supporting source code
 which is considered copyrighted (c) material of the original comment or credit authors.

 This program is distributed in the hope that it will be useful,
 but WITHOUT ANY WARRANTY; without even the implied warranty of
 MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
*/

namespace XoopsModules\Userlog;

/**
 * Optional extra restriction, set in admin/addon/perm.php, on which webmasters may
 * manage UserLog. With both lists empty, or without the file, XOOPS permissions alone apply.
 */
final class Access
{
    public static function isAllowed(mixed $user, ?string $permFile = null): bool
    {
        $permFile ??= \dirname(__DIR__) . '/admin/addon/perm.php';
        if (!\is_file($permFile)) {
            return true;
        }
        // require, not require_once: a second call must get the array again.
        $perm   = require $permFile;
        $uids   = \array_map('\intval', (array) ($perm['super']['uid'] ?? []));
        $groups = \array_map('\intval', (array) ($perm['super']['group'] ?? []));
        if ([] === $uids && [] === $groups) {
            return true;
        }
        // XOOPS holds an empty string, not null, for a guest.
        if (!$user instanceof \XoopsUser) {
            return false;
        }

        return \in_array((int) $user->getVar('uid'), $uids, true)
            || [] !== \array_intersect(\array_map('\intval', $user->getGroups()), $groups);
    }
}
