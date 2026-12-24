<?php

declare(strict_types=1);

namespace hkyss\Fixtures\Panel;

use hkyss\Fixtures\Console\Environment;

final class Writes
{
    /** @param list<string> $siteAddresses the addresses the site is configured with, never the request's own */
    public static function refusal(Environment $environment, array $siteAddresses, bool $allowed): ?string
    {
        if ($allowed || $environment->looksLikeDevelopment() || self::allLocal($siteAddresses)) {
            return null;
        }

        return sprintf(
            'This site does not look like a development one (%s, and no local address is configured), '
            . 'so the panel does not write to it. Set FIXTURES_PANEL_WRITES=true to allow it.',
            $environment->describe()
        );
    }

    /** @param list<string> $addresses */
    private static function allLocal(array $addresses): bool
    {
        foreach ($addresses as $address) {
            if (!self::isLocal($address)) {
                return false;
            }
        }

        return $addresses !== [];
    }

    private static function isLocal(string $address): bool
    {
        $address = trim($address);
        $host = parse_url(str_contains($address, '://') ? $address : 'http://' . $address, PHP_URL_HOST);

        if (!is_string($host)) {
            return false;
        }

        $host = strtolower(rtrim($host, '.'));

        return in_array($host, ['localhost', '127.0.0.1', '[::1]'], true)
            || str_ends_with($host, '.localhost')
            || str_ends_with($host, '.test');
    }
}
