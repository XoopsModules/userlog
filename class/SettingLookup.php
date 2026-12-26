<?php

declare(strict_types=1);

namespace XoopsModules\Userlog;

/**
 * Finds the logging setting for a visitor: user first, then group, then IP address, then "everybody".
 */
final class SettingLookup
{
    /** A setting with id 0 applies to everybody, whatever it is named after. */
    public static function key(string $logBy, string $id): string
    {
        return '0' === $id || '' === $id ? 'all' : $logBy . ' ' . $id;
    }

    /**
     * @param array<string, array{0: string, 1: string}> $settings key() => [options, scope]
     * @param array<int|string>                          $groups
     *
     * @return array{0: string, 1: string}|false
     */
    public static function find(array $settings, int $uid, array $groups, string $ip): array|false
    {
        $keys = ['uid ' . $uid];
        foreach ($groups as $group) {
            $keys[] = 'gid ' . $group;
        }
        $keys[] = 'ip ' . $ip;
        $keys[] = 'all';
        foreach ($keys as $key) {
            if (isset($settings[$key])) {
                return $settings[$key];
            }
        }

        return false;
    }
}
