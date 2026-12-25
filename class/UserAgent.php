<?php

declare(strict_types=1);

namespace XoopsModules\Userlog;

/**
 * Browser and platform family of a user agent string, for statistics.
 * Local and deterministic: no database file and no network request.
 */
final class UserAgent
{
    private const BROWSERS = [
        'Edge'              => '~Edg(e|A|iOS)?/~',
        'Opera'             => '~OPR/|Opera~',
        'Samsung Internet'  => '~SamsungBrowser/~',
        'Firefox'           => '~Firefox/|FxiOS/~',
        'Chrome'            => '~Chrome/|CriOS/~',
        'Safari'            => '~Version/.*Safari/~',
        'Internet Explorer' => '~MSIE |Trident/~',
    ];
    private const PLATFORMS = [
        'Windows'  => '~Windows~',
        'Android'  => '~Android~',
        'iOS'      => '~iPhone|iPad|iPod~',
        'macOS'    => '~Mac OS X|Macintosh~',
        'ChromeOS' => '~CrOS~',
        'Linux'    => '~Linux~',
    ];

    public static function browser(string $agent): string
    {
        if (\preg_match('~bot\b|bot/|crawl|spider|slurp|curl/|wget/|python-requests~i', $agent)) {
            return 'crawler';
        }

        return self::match(self::BROWSERS, $agent);
    }

    public static function platform(string $agent): string
    {
        return self::match(self::PLATFORMS, $agent);
    }

    /** @param array<string, string> $patterns */
    private static function match(array $patterns, string $agent): string
    {
        foreach ($patterns as $name => $pattern) {
            if (\preg_match($pattern, $agent)) {
                return $name;
            }
        }

        return 'unknown';
    }
}
