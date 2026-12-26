<?php

declare(strict_types=1);

namespace XoopsModules\Userlog;

/**
 * Keeps the database from filling up by accident: a setting stores to file
 * unless database storage is ticked on purpose.
 */
final class StorageDefaults
{
    /** Submitted and technical data: can hold private information, so the form keeps them apart. */
    public const DATA_FIELDS = ['post', 'zget', 'request', 'files', 'session', 'cookie', 'env', 'header', 'logger'];

    /**
     * The setting a fresh install creates: page views of everybody, to file.
     * Submitted form data, cookies and sessions are left out on purpose.
     */
    public const FIRST_SETTING = [
        'log_id', 'log_time', 'uid', 'uname', 'admin', 'groups', 'user_ip', 'user_agent', 'url', 'script', 'referer',
        'pagetitle', 'pageadmin', 'module', 'module_name', 'item_name', 'item_id', 'request_method',
        'active', 'inside', 'outside', 'unset_pass', 'store_file', 'views',
    ];

    /**
     * Turning database storage on needs an explicit confirmation; without it the setting stores to file.
     *
     * @param list<string> $options
     *
     * @return list<string>
     */
    public static function gateDatabase(array $options, bool $alreadyOn, bool $confirmed): array
    {
        if ($alreadyOn || $confirmed || !\in_array('store_db', $options, true)) {
            return $options;
        }

        return \array_values(\array_unique(\array_merge(\array_diff($options, ['store_db']), ['store_file'])));
    }

    /** Average bytes per entry of a JSON-lines log file, or $fallback when there is none. */
    public static function averageEntrySize(string $file, int $fallback = 2048): int
    {
        if (!\is_file($file) || !($size = \filesize($file))) {
            return $fallback;
        }
        $entries = \substr_count((string)\file_get_contents($file, false, null, 0, 1048576), "\n");

        return $entries ? (int)\ceil(\min($size, 1048576) / $entries) : $fallback;
    }

    /**
     * @param list<string> $ticked  options the admin ticked
     * @param list<string> $options the same list after "nothing ticked means all"
     *
     * @return list<string>
     */
    public static function apply(array $ticked, array $options): array
    {
        if (\in_array('store_db', $ticked, true) || \in_array('store_file', $ticked, true)) {
            return $options;
        }

        return \array_values(\array_unique(\array_merge(\array_diff($options, ['store_db']), ['store_file'])));
    }
}
