<?php

declare(strict_types=1);

namespace XoopsModules\Userlog;

/**
 * One public page opened by a person: the unit that the daily totals count.
 */
final class PageView
{
    public function __construct(
        public readonly string $module,
        public readonly string $link,
        public readonly string $title,
        public readonly string $visitor,
        public readonly string $agent,
        public readonly string $referer
    ) {
    }

    /**
     * @param array<string, mixed> $entry    log values of this request
     * @param array<string, mixed> $server   $_SERVER
     * @param bool                 $redirect the request ends in a redirect
     *
     * @return self|null null when this request is not a page view
     */
    public static function fromEntry(array $entry, array $server, bool $redirect = false): ?self
    {
        $agent   = (string)($entry['user_agent'] ?? '');
        $purpose = \strtolower(($server['HTTP_SEC_PURPOSE'] ?? '') . ($server['HTTP_PURPOSE'] ?? ''));
        if ($redirect
            || 'GET' !== ($entry['request_method'] ?? '')
            || !empty($entry['pageadmin'])
            || '' === (string)($entry['module'] ?? '')
            || '' === $agent
            || UserAgent::isCrawler($agent)
            || 'xmlhttprequest' === \strtolower((string)($server['HTTP_X_REQUESTED_WITH'] ?? ''))
            || \str_contains($purpose, 'prefetch')) {
            return null;
        }
        $module = (string)$entry['module'];
        $uid    = (int)($entry['uid'] ?? 0);

        return new self(
            $module,
            FileReport::link($module, (string)($entry['script'] ?? ''), (string)($entry['item_name'] ?? ''), (int)($entry['item_id'] ?? 0), false),
            (string)($entry['pagetitle'] ?? ''),
            $uid > 0 ? 'uid ' . $uid : ($entry['user_ip'] ?? '') . ' ' . $agent,
            $agent,
            (string)($entry['referer'] ?? '')
        );
    }

    /** Folder of the module that a script such as /modules/news/admin/index.php belongs to; empty outside the modules. */
    public static function moduleOfScript(string $script): string
    {
        return 1 === \preg_match('~/modules/([\w-]+)/(?:[^/]+/)*[^/]+\.php$~', $script, $m) ? $m[1] : '';
    }

    /** Some modules say only later that a page belongs to their administration, but the folder tells it at once. */
    public static function isAdminScript(string $script): bool
    {
        return 1 === \preg_match('~/modules/[\w-]+/admin/~', $script);
    }

    /** Host of the site that linked here; empty for direct visits and links within this site. */
    public function referrer(string $siteUrl): string
    {
        $host = static fn (string $url): string => (string)\preg_replace('/^www\./', '', \strtolower((string)\parse_url($url, \PHP_URL_HOST)));
        $from = $host($this->referer);

        return $from === $host($siteUrl) ? '' : $from;
    }
}
