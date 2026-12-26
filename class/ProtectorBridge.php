<?php

declare(strict_types=1);

namespace XoopsModules\Userlog;

/**
 * Reads the state of the Protector module and hands it addresses to block.
 * Protector does not know about UserLog and works the same without it.
 */
final class ProtectorBridge
{
    /** Period in which failed logins of one address are added up. */
    public const WINDOW = 86400;

    /** Fewer refused logins than this can be one forgetful person. */
    public const MIN_LIMIT = 5;

    private function __construct(private readonly \Protector $protector, private readonly array $conf)
    {
    }

    /** @return self|null null when Protector is not installed or is switched off */
    public static function create(): ?self
    {
        // XOOPS has loaded the class by now when Protector is in use
        if (!\class_exists('Protector', false)) {
            return null;
        }
        $protector = \Protector::getInstance();
        $conf      = (array)$protector->getConf();

        return [] === $conf || !empty($conf['global_disabled']) ? null : new self($protector, $conf);
    }

    public static function shouldBlock(int $failures, int $limit): bool
    {
        return $limit > 0 && $failures >= \max(self::MIN_LIMIT, $limit);
    }

    /** Login attempts that Protector itself allows one address in 10 minutes. */
    public function attemptLimit(): int
    {
        return (int)($this->conf['bf_count'] ?? 0);
    }

    /**
     * Block the address of this request, for the time set in Protector.
     */
    public function blockVisitor(string $ip, int $failures): bool
    {
        $trusted = @\unserialize((string)($this->conf['reliable_ips'] ?? ''), ['allowed_classes' => false]);
        if ('' === $ip || (\is_array($trusted) && $this->protector->reliableIpMatches($trusted, (string)($_SERVER['REMOTE_ADDR'] ?? '')))) {
            return false;
        }
        if (!$this->protector->register_bad_ips(\time() + (int)($this->conf['banip_time0'] ?? 86400), $ip)) {
            return false;
        }
        $this->protector->message .= "UserLog counted {$failures} failed logins from this address in 24 hours.\n";
        $this->protector->output_log('BRUTE FORCE', 0, false, 1);

        return true;
    }

    /** @return array<string, int> blocked address => end of the block */
    public function blocked(): array
    {
        return \array_map('intval', (array)$this->protector->get_bad_ips(true));
    }
}
