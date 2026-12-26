<?php

declare(strict_types=1);

namespace XoopsModules\Userlog;

/**
 * Figures of the Statistics page, worked out from daily totals.
 */
final class StatsOverview
{
    public const PERIODS = [7, 30, 90, 365];

    /** @return array{0: string, 1: string} first and last day of a period that ends $back periods ago */
    public static function period(int $days, int $back = 0, ?int $now = null): array
    {
        $now = $now ?? \time();
        $end = $back * $days;

        return [\date('Y-m-d', \strtotime('-' . ($end + $days - 1) . ' days', $now)), \date('Y-m-d', \strtotime("-{$end} days", $now))];
    }

    /**
     * Change in percent, or null when the earlier period has no data to compare with.
     */
    public static function change(int $current, int $previous, bool $comparable = true): ?int
    {
        return $comparable && $previous > 0 ? (int)\round(($current - $previous) / $previous * 100) : null;
    }

    /** Next round number for the top of the axis. */
    public static function ceiling(int $value): int
    {
        if ($value <= 4) {
            return 4;
        }
        $unit = 10 ** (int)\floor(\log10($value));
        foreach ([1, 1.2, 1.6, 2, 3, 4, 5, 6, 8, 10] as $step) {
            $top = $step * $unit;
            // the axis also names the middle, so that must be a whole number
            if ($value <= $top && 0.0 === \fmod($top / 2, 1)) {
                return (int)$top;
            }
        }

        return $value;
    }

    /**
     * Columns of the chart: one per day, or one per week for periods over 90 days.
     *
     * @param array<string, array{views: int, visitors: int}> $perDay
     *
     * @return array{max: int, columns: list<array{from: string, to: string, views: int, visitors: int, height: float}>}
     */
    public static function chart(array $perDay): array
    {
        $size    = \count($perDay) > 90 ? 7 : 1;
        $columns = [];
        // full weeks are counted back from today, so a short first week is at the old end
        foreach (\array_chunk(\array_reverse($perDay, true), $size, true) as $chunk) {
            $days      = \array_keys($chunk);
            $columns[] = [
                'from'     => \end($days),
                'to'       => $days[0],
                'views'    => \array_sum(\array_column($chunk, 'views')),
                'visitors' => \array_sum(\array_column($chunk, 'visitors')),
            ];
        }
        $columns = \array_reverse($columns);
        $max     = self::ceiling($columns ? \max(\array_column($columns, 'views')) : 0);

        return [
            'max'     => $max,
            'columns' => \array_map(static fn (array $c): array => $c + ['height' => \round($c['views'] / $max * 100, 2)], $columns),
        ];
    }
}
