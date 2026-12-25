<?php

declare(strict_types=1);

namespace XoopsModules\Userlog;

/**
 * Keeps the database from filling up by accident: a setting stores to file
 * unless database storage is ticked on purpose.
 */
final class StorageDefaults
{
    /** Ticked when a new setting form opens. */
    public const NEW_SETTING = ['active', 'inside', 'outside', 'unset_pass', 'store_file'];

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
