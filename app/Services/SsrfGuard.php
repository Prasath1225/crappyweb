<?php

namespace App\Services;

/**
 * SsrfGuard enforces the SSRF challenge egress policy.
 *
 * The SSRF challenge is deliberately vulnerable to demonstrate SSRF concepts,
 * but is restricted to only reach the mocked internal services.
 * This prevents reaching the real internet or real cloud metadata endpoints.
 */
class SsrfGuard
{
    private array $allowedHosts;

    public function __construct()
    {
        $this->allowedHosts = config('crappyweb.ssrf.allowed_hosts', [
            'internal-api',
            'metadata.internal',
        ]);
    }

    public function isAllowed(string $url): bool
    {
        $parsed = @parse_url($url);
        if (!$parsed) {
            return false;
        }

        $host = strtolower($parsed['host'] ?? '');
        if (!$host) {
            return false;
        }

        // Only allow specifically whitelisted mock service hostnames
        return in_array($host, $this->allowedHosts, true);
    }
}
