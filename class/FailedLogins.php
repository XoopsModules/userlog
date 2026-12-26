<?php

declare(strict_types=1);

namespace XoopsModules\Userlog;

/**
 * Logins refused by XOOPS: when, from which address and for which account.
 * Kept apart from the logs, so no other form data has to be recorded.
 */
final class FailedLogins
{
    /** Days to keep entries: they hold IP addresses. */
    public const KEEP_DAYS = 30;

    /** Upper limit for the table, so an attack cannot fill the database. */
    public const MAX_ROWS = 20000;

    private readonly string $table;

    public function __construct(private readonly \XoopsDatabase $db)
    {
        $this->table = $db->prefix(USERLOG_DIRNAME . '_login');
    }

    /**
     * True when XOOPS is about to redirect because it refused a user name and password.
     *
     * @param array<string, mixed> $post $_POST
     */
    public static function isRefusal(string $method, array $post, string $message, string $refusedMessage): bool
    {
        return 'POST' === $method
               && '' !== $refusedMessage
               && $message === $refusedMessage
               && \is_string($post['uname'] ?? null)
               && '' !== $post['uname'];
    }

    /**
     * @param string $typedName the name of an account, or anything else that was typed; only the first is stored,
     *                          because people sometimes type their password into the name field
     *
     * @return string the account name, or an empty string
     */
    public function record(string $typedName, string $ip, ?int $now = null): string
    {
        $now  = $now ?? \time();
        $name = $this->accountName($typedName);
        $this->db->exec("INSERT INTO {$this->table} (login_time, uname, ip) VALUES ({$now}, " . $this->db->quote($name) . ', ' . $this->db->quote(\substr($ip, 0, 45)) . ')');
        $id = (int)$this->db->getInsertId();
        if (0 === $id % 50 || 1 === $id) {
            $this->prune($now, $id);
        }

        return $name;
    }

    public function prune(int $now, int $newestId = 0): void
    {
        $this->db->exec("DELETE FROM {$this->table} WHERE login_time < " . ($now - self::KEEP_DAYS * 86400) . ' OR login_id <= ' . \max(0, $newestId - self::MAX_ROWS));
    }

    public function count(int $since, string $ip = ''): int
    {
        return (int)($this->rows("SELECT COUNT(*) AS total FROM {$this->table} WHERE login_time >= {$since}" . ('' === $ip ? '' : ' AND ip = ' . $this->db->quote($ip)))[0]['total'] ?? 0);
    }

    /** Failures for one account from any address. */
    public function countAccount(int $since, string $uname): int
    {
        return (int)($this->rows("SELECT COUNT(*) AS total FROM {$this->table} WHERE login_time >= {$since} AND uname = " . $this->db->quote($uname))[0]['total'] ?? 0);
    }

    public function countAddresses(int $since): int
    {
        return (int)($this->rows("SELECT COUNT(DISTINCT ip) AS total FROM {$this->table} WHERE login_time >= {$since}")[0]['total'] ?? 0);
    }

    /**
     * @return list<array{ip: string, total: string, accounts: string, last: string}>
     */
    public function byAddress(int $since, int $limit = 20): array
    {
        return $this->rows("SELECT ip, COUNT(*) AS total, COUNT(DISTINCT NULLIF(uname, '')) AS accounts, MAX(login_time) AS last FROM {$this->table} WHERE login_time >= {$since} GROUP BY ip ORDER BY total DESC, last DESC", $limit);
    }

    /**
     * @return list<array{uname: string, total: string, addresses: string, last: string}> the empty name stands for all unknown names
     */
    public function byAccount(int $since, int $limit = 20): array
    {
        return $this->rows("SELECT uname, COUNT(*) AS total, COUNT(DISTINCT ip) AS addresses, MAX(login_time) AS last FROM {$this->table} WHERE login_time >= {$since} GROUP BY uname ORDER BY total DESC, last DESC", $limit);
    }

    private function accountName(string $typedName): string
    {
        $name = $this->db->quote($typedName);

        return (string)($this->rows('SELECT uname FROM ' . $this->db->prefix('users') . " WHERE uname = {$name} OR email = {$name}", 1)[0]['uname'] ?? '');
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
