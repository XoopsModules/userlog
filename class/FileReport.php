<?php

declare(strict_types=1);

namespace XoopsModules\Userlog;

/**
 * The reports that the blocks and the Statistics page need, computed from log file rows.
 * Same rules as the database queries in Log::getViews() and Query::loginregHistoryShow().
 */
final class FileReport
{
    /** Newest entries a block reads; the Statistics page reads all of them. */
    public const BLOCK_ENTRIES = 5000;

    /** Seconds a block result is reused, because blocks run on every page view. */
    public const BLOCK_CACHE = 300;

    /**
     * Newest entries first: the working file, then the rotated files.
     *
     * @param int $max   stop after this many entries; 0 = all
     * @param int $since skip entries before this time; 0 = all
     *
     * @return \Generator<int, array<string, mixed>>
     */
    public static function rows(string $folder, string $name, string $ext, int $max = 0, int $since = 0): \Generator
    {
        $files = [$name . '.' . $ext => \PHP_INT_MAX] + LogRetention::rotated($folder, $name, $ext);
        $count = 0;
        foreach ($files as $file => $rotatedAt) {
            // everything in a rotated file is older than its rotation
            if ($rotatedAt < $since) {
                return;
            }
            $data = LogFile::read($folder . '/' . $file);
            foreach (\array_reverse(\explode("\n", (string)$data)) as $line) {
                $row = '' === $line ? null : \json_decode($line, true);
                if (!\is_array($row) || ($since && (int)($row['log_time'] ?? 0) <= $since)) {
                    continue;
                }
                yield $row;
                if (++$count === $max) {
                    return;
                }
            }
        }
    }

    /**
     * @param iterable<array<string, mixed>> $rows    newest first
     * @param array<string, ?array>          $modules dirname => ['item_name' => [...], 'script' => [...]]; empty = all
     * @param array                          $users   user ids; empty = all
     * @param array                          $groups  group ids; empty = all
     * @param bool                           $withAdmin also count admin pages
     *
     * @return array<string, array<string, mixed>> link => view counts
     */
    public static function views(
        iterable $rows,
        int $limit = 10,
        int $start = 0,
        string $sort = 'count',
        string $order = 'DESC',
        array $modules = [],
        array $users = [],
        array $groups = [],
        bool $withAdmin = false
    ): array {
        $users       = \array_map('intval', $users);
        $groups      = \array_map('intval', $groups);
        $items       = [];
        $moduleViews = [];
        foreach ($rows as $row) {
            $module = (string)($row['module'] ?? '');
            if ('' === $module
                || (!$withAdmin && !empty($row['pageadmin']))
                || UserAgent::isCrawler((string)($row['user_agent'] ?? ''))
                || ($modules && !self::inModules($row, $module, $modules))
                || ($users && !\in_array((int)($row['uid'] ?? 0), $users, true))
                || ($groups && !\array_intersect($groups, self::groups($row)))) {
                continue;
            }
            $moduleViews[$module] = ($moduleViews[$module] ?? 0) + 1;
            $link                 = self::link($module, (string)($row['script'] ?? ''), (string)($row['item_name'] ?? ''), (int)($row['item_id'] ?? 0), !empty($row['pageadmin']));
            // the newest entry gives the title
            $items[$link] ??= [
                'count'       => 0,
                'pagetitle'   => (string)($row['pagetitle'] ?? ''),
                'module'      => $module,
                'module_name' => (string)($row['module_name'] ?? $module),
            ];
            ++$items[$link]['count'];
        }
        foreach ($items as $link => $item) {
            $items[$link]['module_count'] = $moduleViews[$item['module']];
        }
        $direction = 'ASC' === $order ? 1 : -1;
        \uasort($items, static fn (array $a, array $b): int => ($direction * (($a[$sort] ?? 0) <=> ($b[$sort] ?? 0))) ?: ($b['count'] <=> $a['count']));

        return \array_slice($items, $start, $limit ?: null, true);
    }

    /**
     * Login and register attempts. Filters: 0 = both, 1 = without, 2 = with.
     *
     * @param iterable<array<string, mixed>> $rows newest first
     *
     * @return list<array{log_time: int, post: array<string, mixed>}>
     */
    public static function logins(iterable $rows, int $limit, int $register, int $success, int $active, int $visited, string $order = 'DESC'): array
    {
        $found = [];
        foreach ($rows as $row) {
            $post = $row['post'] ?? null;
            if (!\is_array($post) || !isset($post['login_patch']) || !empty($row['uid'])) {
                continue;
            }
            foreach (['vpass' => $register, 'success' => $success, 'level' => $active, 'last_visit' => $visited] as $key => $want) {
                if ($want && \array_key_exists($key, $post) !== (2 === $want)) {
                    continue 2;
                }
            }
            $found[] = ['log_time' => (int)($row['log_time'] ?? 0), 'post' => $post];
            if ('ASC' !== $order && \count($found) === $limit) {
                break;
            }
        }

        return 'ASC' === $order ? \array_slice(\array_reverse($found), 0, $limit ?: null) : $found;
    }

    /**
     * @param iterable<array<string, mixed>> $rows
     * @param array<string, int>             $since name => first second of the period
     *
     * @return array<string, int>
     */
    public static function countSince(iterable $rows, array $since): array
    {
        $counts = \array_fill_keys(\array_keys($since), 0);
        foreach ($rows as $row) {
            foreach ($since as $name => $time) {
                $counts[$name] += (int)((int)($row['log_time'] ?? 0) >= $time);
            }
        }

        return $counts;
    }

    /**
     * Registered users by number of pages opened, admin pages included.
     *
     * @param iterable<array<string, mixed>> $rows newest first
     *
     * @return list<array{uid: int, uname: string, views: int, last: int}>
     */
    public static function users(iterable $rows, int $limit = 10): array
    {
        $users = [];
        foreach ($rows as $row) {
            if (0 === $uid = (int)($row['uid'] ?? 0)) {
                continue;
            }
            $users[$uid] ??= ['uid' => $uid, 'uname' => (string)($row['uname'] ?? ''), 'views' => 0, 'last' => (int)($row['log_time'] ?? 0)];
            ++$users[$uid]['views'];
        }
        \usort($users, static fn (array $a, array $b): int => [$b['views'], $a['uid']] <=> [$a['views'], $b['uid']]);

        return \array_slice($users, 0, $limit);
    }

    /**
     * Modules installed, updated or removed: submitted forms that came from the module administration.
     *
     * @param iterable<array<string, mixed>> $rows newest first
     *
     * @return list<array<string, mixed>> log rows
     */
    public static function moduleAdmin(iterable $rows, int $limit = 10, string $module = ''): array
    {
        $found = [];
        foreach ($rows as $row) {
            $referer = (string)($row['referer'] ?? '');
            if ('system' !== ($row['module'] ?? '') || 'POST' !== ($row['request_method'] ?? '')
                || !\str_contains($referer, 'modulesadmin&op=')
                || ('' !== $module && !\str_ends_with($referer, 'module=' . $module))) {
                continue;
            }
            $found[] = $row;
            if (\count($found) === $limit) {
                break;
            }
        }

        return $found;
    }

    public static function link(string $module, string $script, string $itemName, int $itemId, bool $admin): string
    {
        if ($itemId) {
            return "modules/{$module}/{$script}?{$itemName}={$itemId}";
        }
        if ('system-root' === $module) {
            return $script;
        }

        return "modules/{$module}" . ('system' !== $module && $admin ? '/admin/' : '/') . $script;
    }

    private static function inModules(array $row, string $module, array $modules): bool
    {
        if (!\array_key_exists($module, $modules)) {
            return false;
        }
        foreach (['item_name', 'script'] as $field) {
            if (!empty($modules[$module][$field]) && !\in_array((string)($row[$field] ?? ''), $modules[$module][$field], true)) {
                return false;
            }
        }

        return true;
    }

    /** @return list<int> */
    private static function groups(array $row): array
    {
        $groups = $row['groups'] ?? [];

        return \is_array($groups) ? \array_map('intval', $groups) : Json::decodeGroups((string)$groups);
    }
}
