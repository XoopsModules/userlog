<?php

declare(strict_types=1);

namespace XoopsModules\Userlog;

/**
 * Masks secrets in a log entry before it is written to any target.
 */
final class Redactor
{
    public const MASK = '***';

    private const SENSITIVE_KEY = '/pass|pwd|secret|token|authorization|cookie|session_?id|phpsessid|api_?key|salt|pfp|fingerprint|debugbar/i';

    /** Request data kept as key/value pairs; secrets are found by key name. */
    private const KEYED = ['zget', 'post', 'request', 'env', 'session', 'files'];

    /**
     * @param array<string,mixed> $entry
     *
     * @return array<string,mixed>
     */
    public function redact(array $entry): array
    {
        foreach (self::KEYED as $field) {
            if (isset($entry[$field]) && is_array($entry[$field])) {
                $entry[$field] = $this->redactKeys($entry[$field]);
            }
        }
        // Cookie values are credentials more often than not: keep the names only.
        if (isset($entry['cookie']) && is_array($entry['cookie'])) {
            $entry['cookie'] = array_fill_keys(array_keys($entry['cookie']), self::MASK);
        }
        if (isset($entry['header']) && is_array($entry['header'])) {
            $entry['header'] = array_map(
                static fn ($line) => preg_replace('/^(\s*(?:set-cookie|cookie|authorization|proxy-authorization)\s*:).*$/is', '$1 ' . self::MASK, (string)$line),
                $entry['header']
            );
        }
        foreach (['url', 'referer'] as $field) {
            if (isset($entry[$field]) && is_string($entry[$field])) {
                $entry[$field] = $this->redactQuery($entry[$field]);
            }
        }

        return $entry;
    }

    private function redactKeys(array $data): array
    {
        foreach ($data as $key => $value) {
            if (preg_match(self::SENSITIVE_KEY, (string)$key)) {
                $data[$key] = self::MASK;
            } elseif (is_array($value)) {
                $data[$key] = $this->redactKeys($value);
            }
        }

        return $data;
    }

    private function redactQuery(string $url): string
    {
        return (string)preg_replace_callback(
            '/([?&])([^=&#]+)=([^&#]*)/',
            static fn (array $m): string => preg_match(self::SENSITIVE_KEY, urldecode($m[2])) ? $m[1] . $m[2] . '=' . self::MASK : $m[0],
            $url
        );
    }
}
