<?php

declare(strict_types=1);

namespace XoopsModules\Userlog;

/**
 * Deletes rotated log files (<name>_Y-m-d_H-i-s.<ext>) beyond the age and count limits.
 * The working file and files under any other name are never touched.
 */
final class LogRetention
{
    /**
     * @param int $keep newest rotated files to keep, at least 1
     * @param int $days delete rotated files older than this; 0 = no age limit
     *
     * @return int number of files deleted
     */
    public static function prune(string $folder, string $name, string $ext, int $keep, int $days, ?int $now = null): int
    {
        if (!\is_dir($folder)) {
            return 0;
        }
        $pattern = '/^' . \preg_quote($name, '/') . '_(\d{4}-\d{2}-\d{2})_(\d{2})-(\d{2})-(\d{2})\.' . \preg_quote($ext, '/') . '$/';
        $rotated = [];
        foreach (\scandir($folder) ?: [] as $file) {
            if (\preg_match($pattern, $file, $m)) {
                $rotated[$file] = (int)\strtotime("{$m[1]} {$m[2]}:{$m[3]}:{$m[4]}");
            }
        }
        \arsort($rotated);

        $oldest  = $days > 0 ? ($now ?? \time()) - $days * 86400 : null;
        $deleted = 0;
        $kept    = 0;
        foreach ($rotated as $file => $time) {
            if ($kept < \max(1, $keep) && (null === $oldest || $time >= $oldest)) {
                ++$kept;
                continue;
            }
            // another request may have removed it already
            if (\is_file($folder . '/' . $file) && \unlink($folder . '/' . $file)) {
                ++$deleted;
            }
        }

        return $deleted;
    }
}
