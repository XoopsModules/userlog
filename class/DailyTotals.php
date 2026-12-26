<?php

declare(strict_types=1);

namespace XoopsModules\Userlog;

/**
 * Page views and visitors per day. The totals outlive the log files and hold no personal data:
 * a visitor is only a keyed one-way code for one day, deleted on the next.
 */
final class DailyTotals
{
    public const SITE     = 'site';
    public const PAGE     = 'page';
    public const REFERRAL = 'referral';
    public const BROWSER  = 'browser';
    public const SYSTEM   = 'OS';

    /** Longest time to keep totals. */
    public const MAX_DAYS = 365;

    private readonly string $totals;
    private readonly string $visitors;

    public function __construct(private readonly \XoopsDatabase $db, private readonly string $secret = '')
    {
        $this->totals   = $db->prefix(USERLOG_DIRNAME . '_daily');
        $this->visitors = $db->prefix(USERLOG_DIRNAME . '_visitor');
    }

    /**
     * @param int $keepDays days to keep totals
     */
    public function record(PageView $view, string $siteUrl, int $keepDays, ?int $now = null): void
    {
        $now       = $now ?? \time();
        $day       = \date('Y-m-d', $now);
        $firstSeen = $this->isNewVisitor($day, $view->visitor, self::SITE);
        $this->add($day, self::SITE, '', '', '', $firstSeen);
        $this->add($day, self::PAGE, $view->link, $view->title, $view->module, $this->isNewVisitor($day, $view->visitor, self::PAGE . $view->link));
        $this->add($day, self::BROWSER, UserAgent::browser($view->agent), '', '', $firstSeen);
        $this->add($day, self::SYSTEM, UserAgent::platform($view->agent), '', '', $firstSeen);
        if ('' !== $referrer = $view->referrer($siteUrl)) {
            $this->add($day, self::REFERRAL, $referrer, '', '', $firstSeen);
        }
        if ($firstSeen) {
            $this->prune($keepDays, $now);
        }
    }

    public function prune(int $keepDays, ?int $now = null): void
    {
        $now      = $now ?? \time();
        $keepDays = \max(1, \min(self::MAX_DAYS, $keepDays));
        $this->db->exec("DELETE FROM {$this->visitors} WHERE day < " . $this->db->quote(\date('Y-m-d', $now)));
        $this->db->exec("DELETE FROM {$this->totals} WHERE day <= " . $this->db->quote(\date('Y-m-d', \strtotime("-{$keepDays} days", $now))));
    }

    /**
     * @return array<string, array{views: int, visitors: int}> every day from $from to $to, also the empty ones
     */
    public function perDay(string $from, string $to): array
    {
        $days = [];
        for ($time = \strtotime($from . ' 12:00'); \date('Y-m-d', $time) <= $to; $time = \strtotime('+1 day', $time)) {
            $days[\date('Y-m-d', $time)] = ['views' => 0, 'visitors' => 0];
        }
        foreach ($this->rows("SELECT day, views, visitors FROM {$this->totals} WHERE kind = 'site' AND " . $this->range($from, $to)) as $row) {
            $days[$row['day']] = ['views' => (int)$row['views'], 'visitors' => (int)$row['visitors']];
        }

        return $days;
    }

    /**
     * @param string $sort views, visitors, name or day (last seen)
     *
     * @return list<array{name: string, title: string, module: string, views: int, visitors: int, day: string}>
     */
    public function top(string $kind, string $from, string $to, int $limit = 10, string $sort = 'views', string $order = 'DESC'): array
    {
        $sort  = \in_array($sort, ['views', 'visitors', 'name', 'day'], true) ? $sort : 'views';
        $order = 'ASC' === $order ? 'ASC' : 'DESC';

        return \array_map(static fn (array $row): array => ['views' => (int)$row['views'], 'visitors' => (int)$row['visitors']] + $row, $this->rows(
            "SELECT t.name, MAX(t.title) AS title, MAX(t.module) AS module, SUM(t.views) AS views, SUM(t.visitors) AS visitors, MAX(t.day) AS day
             FROM {$this->totals} t WHERE t.kind = " . $this->db->quote($kind) . ' AND ' . $this->range($from, $to)
            . " GROUP BY t.name ORDER BY {$sort} {$order}, name ASC",
            $limit
        ));
    }

    /**
     * @return array<string, int> module dirname => views
     */
    public function modules(string $from, string $to, int $limit = 10): array
    {
        $rows = $this->rows("SELECT module, SUM(views) AS total FROM {$this->totals} WHERE kind = 'page' AND " . $this->range($from, $to) . ' GROUP BY module ORDER BY total DESC, module ASC', $limit);

        return \array_map('intval', \array_column($rows, 'total', 'module'));
    }

    /** First day with totals, or an empty string. */
    public function since(): string
    {
        return (string)($this->rows("SELECT MIN(day) AS day FROM {$this->totals}")[0]['day'] ?? '');
    }

    private function isNewVisitor(string $day, string $visitor, string $what): bool
    {
        $code = \substr(\hash_hmac('sha256', "{$day}|{$visitor}|{$what}", $this->secret), 0, 32);

        return $this->db->exec("INSERT IGNORE INTO {$this->visitors} (day, code) VALUES (" . $this->db->quote($day) . ', ' . $this->db->quote($code) . ')')
               && $this->db->getAffectedRows() > 0;
    }

    private function add(string $day, string $kind, string $name, string $title, string $module, bool $newVisitor): void
    {
        $title  = $this->db->quote(\mb_substr($title, 0, 255, 'UTF-8'));
        $values = \implode(', ', [
            $this->db->quote($day),
            $this->db->quote($kind),
            $this->db->quote(\mb_substr($name, 0, 190, 'UTF-8')),
            $title,
            $this->db->quote(\mb_substr($module, 0, 25, 'UTF-8')),
        ]);
        $plus = (int)$newVisitor;
        // the newest title wins, so a renamed article shows its current name
        $this->db->exec("INSERT INTO {$this->totals} (day, kind, name, title, module, views, visitors) VALUES ({$values}, 1, {$plus})
            ON DUPLICATE KEY UPDATE views = views + 1, visitors = visitors + {$plus}, title = {$title}");
    }

    private function range(string $from, string $to): string
    {
        return 'day BETWEEN ' . $this->db->quote($from) . ' AND ' . $this->db->quote($to);
    }

    /** @return list<array<string, mixed>> */
    private function rows(string $sql, int $limit = 0): array
    {
        $result = $this->db->query($sql, $limit ?: null, $limit ? 0 : null);
        $rows   = [];
        if ($this->db->isResultSet($result)) {
            while (\is_array($row = $this->db->fetchArray($result))) {
                $rows[] = $row;
            }
        }

        return $rows;
    }
}
