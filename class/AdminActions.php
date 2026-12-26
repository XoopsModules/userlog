<?php

declare(strict_types=1);

namespace XoopsModules\Userlog;

/**
 * Turns submitted admin forms from the logs into "who did what".
 */
final class AdminActions
{
    public const DELETED     = 'deleted';
    public const SAVED       = 'saved';
    public const INSTALLED   = 'installed';
    public const UPDATED     = 'updated';
    public const UNINSTALLED = 'uninstalled';

    /**
     * @param iterable<array<string, mixed>> $rows newest first
     *
     * @return list<array{time: int, uid: int, uname: string, ip: string, action: string, object: string, module: string}>
     */
    public static function fromRows(iterable $rows, int $limit = 30): array
    {
        $actions = [];
        foreach ($rows as $row) {
            if ('POST' !== ($row['request_method'] ?? '') || empty($row['pageadmin']) || empty($row['uid'])) {
                continue;
            }
            $actions[] = [
                'time'  => (int)($row['log_time'] ?? 0),
                'uid'   => (int)$row['uid'],
                'uname' => (string)($row['uname'] ?? ''),
                'ip'    => (string)($row['user_ip'] ?? ''),
            ] + self::describe($row);
            if (\count($actions) === $limit) {
                break;
            }
        }

        return $actions;
    }

    /**
     * @return array{action: string, object: string, module: string}
     */
    public static function describe(array $row): array
    {
        $post = $row['post'] ?? [];
        $post = \is_string($post) ? \json_decode($post, true) : $post;
        // the form itself says most, then its address, then the page it came from
        $values = self::scalars(\is_array($post) ? $post : []) + self::query((string)($row['url'] ?? '')) + self::query((string)($row['referer'] ?? ''));
        $op     = \strtolower($values['op'] ?? '');
        $module = (string)(($row['module_name'] ?? '') ?: ($row['module'] ?? ''));

        if ('modulesadmin' === ($values['fct'] ?? '') && '' !== ($values['module'] ?? '')) {
            $action = match (true) {
                \str_contains($op, 'uninstall') => self::UNINSTALLED,
                \str_contains($op, 'install')   => self::INSTALLED,
                \str_contains($op, 'update')    => self::UPDATED,
                default                         => '',
            };
            if ('' !== $action) {
                return ['action' => $action, 'object' => $values['module'], 'module' => ''];
            }
        }

        return [
            'action' => 1 === \preg_match('/^(del|remove|purge)|delete/', $op) ? self::DELETED : self::SAVED,
            'object' => self::item($values),
            'module' => $module . (isset($values['fct']) ? ' > ' . $values['fct'] : ''),
        ];
    }

    /** "article 5" for article_id=5, "item 5" for id=5 */
    private static function item(array $values): string
    {
        foreach ($values as $name => $value) {
            if (!\str_starts_with((string)$name, 'conf') && \ctype_digit($value) && (int)$value > 0 && \preg_match('/^(\w*?)_?id$/i', (string)$name, $m)) {
                return (\in_array(\strtolower($m[1]), ['', 'item'], true) ? 'item' : \strtolower($m[1])) . ' ' . $value;
            }
        }

        return '';
    }

    /** @return array<string, string> */
    private static function query(string $url): array
    {
        \parse_str((string)\parse_url($url, \PHP_URL_QUERY), $values);

        return self::scalars($values);
    }

    /** @return array<string, string> */
    private static function scalars(array $values): array
    {
        return \array_map('strval', \array_filter($values, 'is_scalar'));
    }
}
