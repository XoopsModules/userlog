<?php

declare(strict_types=1);

namespace XoopsModules\Userlog;

/**
 * JSON is the storage format for every structured value of this module.
 * The decoders also read the comma separated and "g1g2" strings written before 1.21.
 */
final class Json
{
    private const FLAGS = \JSON_THROW_ON_ERROR | \JSON_UNESCAPED_UNICODE | \JSON_UNESCAPED_SLASHES | \JSON_INVALID_UTF8_SUBSTITUTE;

    public static function encode(mixed $value): string
    {
        return \json_encode($value, self::FLAGS | \JSON_PARTIAL_OUTPUT_ON_ERROR);
    }

    public static function pretty(mixed $value): string
    {
        return \json_encode($value, self::FLAGS | \JSON_PARTIAL_OUTPUT_ON_ERROR | \JSON_PRETTY_PRINT);
    }

    /** @return list<string> */
    public static function decodeList(?string $stored): array
    {
        $stored = \trim((string)$stored);
        if ('' === $stored) {
            return [];
        }
        $items = '[' === $stored[0] ? \json_decode($stored, true) : \explode(',', $stored);
        if (!\is_array($items)) {
            return [];
        }

        return \array_values(\array_filter(\array_map('strval', \array_filter($items, 'is_scalar')), static fn (string $item): bool => '' !== $item));
    }

    /** @return list<int> */
    public static function decodeGroups(?string $stored): array
    {
        \preg_match_all('/\d+/', (string)$stored, $matches);

        return \array_map('intval', $matches[0]);
    }

    /**
     * LIKE patterns that find one group id in a compact JSON list, without
     * matching longer ids (2 must not match 20). Works on MySQL and MariaDB.
     *
     * @return list<string>
     */
    public static function groupPatterns(int $id): array
    {
        return ["[{$id}]", "[{$id},%", "%,{$id},%", "%,{$id}]"];
    }
}
