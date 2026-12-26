<?php

declare(strict_types=1);

namespace XoopsModules\Userlog;

/**
 * Emails the site administrator about blocked addresses and accounts under attack.
 * Limited, so an attack cannot flood the mailbox.
 */
final class SecurityAlerts
{
    /** Failed logins for one account in 24 hours, from any address, that count as an attack. */
    public const ACCOUNT_LIMIT = 10;

    /** Messages in 24 hours, all together. */
    public const MAX_PER_DAY = 10;

    private const DAY  = 86400;
    private const TYPE = 'alert';

    /** Why the last message was not sent. */
    public string $error = '';

    private readonly string $table;

    public function __construct(private readonly \XoopsDatabase $db)
    {
        // one row per address or account, with the time of its last message
        $this->table = $db->prefix(USERLOG_DIRNAME . '_stats');
    }

    /**
     * Reserve a message about this address or account.
     *
     * @return bool false when one was sent in the last 24 hours, or too many in total
     */
    public function claim(string $about, ?int $now = null): bool
    {
        $now   = $now ?? \time();
        $since = $now - self::DAY;
        $type  = $this->db->quote(self::TYPE);
        $link  = $this->db->quote(\mb_substr($about, 0, 255, 'UTF-8'));
        $this->db->exec("DELETE FROM {$this->table} WHERE stats_type = {$type} AND time_update <= {$since}");

        $result = $this->db->query("SELECT COUNT(*) FROM {$this->table} WHERE stats_type = {$type}");
        $sent   = $this->db->isResultSet($result) ? (int)($this->db->fetchRow($result)[0] ?? 0) : self::MAX_PER_DAY;
        if ($sent >= self::MAX_PER_DAY) {
            return false;
        }

        // the unique index lets only one of two simultaneous requests win
        return $this->db->exec("INSERT IGNORE INTO {$this->table} (stats_type, stats_link, stats_value, stats_period, time_update) VALUES ({$type}, {$link}, 1, 0, {$now})")
               && $this->db->getAffectedRows() > 0;
    }

    /**
     * @return bool false when XOOPS could not hand over the message; the login goes on either way
     */
    public function send(string $subject, string $body): bool
    {
        global $xoopsConfig;
        $address = (string)($xoopsConfig['adminmail'] ?? '');
        if ('' === $address) {
            $this->error = 'adminmail';

            return false;
        }
        try {
            $mailer = \xoops_getMailer();
            $mailer->useMail();
            $mailer->setToEmails($address);
            $mailer->setFromEmail($address);
            $mailer->setFromName((string)$xoopsConfig['sitename']);
            $mailer->setSubject($subject);
            $mailer->setBody($body);

            if ($mailer->send()) {
                return true;
            }
            $this->error = \trim(\strip_tags(\implode(' ', (array)$mailer->getErrors(false))));
        } catch (\Throwable $e) {
            $this->error = $e->getMessage();
            \trigger_error('UserLog could not send a security message: ' . $e->getMessage(), E_USER_WARNING);
        }

        return false;
    }
}
