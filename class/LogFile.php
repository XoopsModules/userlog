<?php

declare(strict_types=1);

namespace XoopsModules\Userlog;

/**
 * Log files on disk: the working file is plain JSON lines, rotated files are gzipped when zlib is there.
 */
final class LogFile
{
    public const GZ = '.gz';

    public static function isCompressed(string $path): bool
    {
        return \str_ends_with($path, self::GZ);
    }

    /**
     * Gzip a rotated file. The original is removed only after the copy is complete.
     *
     * @return string the file that now holds the data
     */
    public static function compress(string $path): string
    {
        $target = $path . self::GZ;
        if (!\function_exists('gzencode') || \file_exists($target)) {
            return $path;
        }
        $data   = \file_get_contents($path);
        $packed = false === $data ? false : \gzencode($data, 6);
        if (false === $packed || \strlen($packed) !== \file_put_contents($target, $packed, LOCK_EX)) {
            if (\is_file($target)) {
                \unlink($target);
            }

            return $path;
        }
        \unlink($path);

        return $target;
    }

    /**
     * Entries stored to file have no database id, so each line gets an id from its content.
     * It stays the same between requests while lines are only appended.
     *
     * @param list<string> $lines
     *
     * @return array<string, string> id => line
     */
    public static function keyLines(array $lines): array
    {
        $keyed = [];
        $seen  = [];
        foreach ($lines as $line) {
            if ('' === $line) {
                continue;
            }
            $hash = \substr(\sha1($line), 0, 16);
            // the prefix keeps the key a string, so sorting does not renumber it
            $keyed['f' . $hash . '-' . ($seen[$hash] = ($seen[$hash] ?? 0) + 1)] = $line;
        }

        return $keyed;
    }

    /**
     * @return string|false plain content of a plain or gzipped log file
     */
    public static function read(string $path): string|false
    {
        $data = \is_file($path) ? \file_get_contents($path) : false;
        if (false === $data || !self::isCompressed($path)) {
            return $data;
        }

        return \function_exists('gzdecode') ? @\gzdecode($data) : false;
    }
}
