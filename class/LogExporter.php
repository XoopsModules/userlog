<?php

declare(strict_types=1);

namespace XoopsModules\Userlog;

/**
 * Turns stored log rows into a JSON document. Keys are the column names, so the
 * format does not change with the site language.
 */
final class LogExporter
{
    private const NUMBERS  = ['log_id', 'uid', 'admin', 'pageadmin', 'item_id'];
    private const TIMES    = ['log_time', 'last_login'];
    private const PAYLOADS = ['zget', 'post', 'request', 'files', 'env', 'session', 'cookie', 'header', 'logger'];

    /**
     * @param array<array<string,mixed>> $logs rows as stored, not prepared for display
     */
    public static function toJson(array $logs): string
    {
        $rows = \array_values(\array_map(self::normalize(...), $logs));

        return Json::pretty(['exported_at' => \date(\DATE_ATOM), 'total' => \count($rows), 'logs' => $rows]) . "\n";
    }

    /**
     * @param array<string,mixed> $row
     *
     * @return array<string,mixed>
     */
    private static function normalize(array $row): array
    {
        foreach ($row as $key => $value) {
            if (\in_array($key, self::NUMBERS, true)) {
                $row[$key] = \is_numeric($value) ? (int)$value : null;
            } elseif (\in_array($key, self::TIMES, true)) {
                $row[$key] = \is_numeric($value) && $value > 0 ? \date(\DATE_ATOM, (int)$value) : null;
            } elseif ('groups' === $key) {
                $row[$key] = Json::decodeGroups(\is_array($value) ? Json::encode($value) : (string)$value);
            } elseif (\in_array($key, self::PAYLOADS, true)) {
                $row[$key] = self::payload($value);
            }
        }

        return $row;
    }

    private static function payload(mixed $value): mixed
    {
        if ('' === $value || null === $value) {
            return null;
        }

        return \is_string($value) ? (\json_decode($value, true) ?? $value) : $value;
    }
}
