<?php

return [
    /*
    |--------------------------------------------------------------------------
    | SSRF Challenge Configuration
    |--------------------------------------------------------------------------
    | Internal mock service URLs that the SSRF challenge can reach.
    | These are Docker-internal only. Real internet egress is blocked at the
    | application layer (SsrfService) and at the network layer (Docker network).
    */
    'ssrf' => [
        'internal_api_url' => env('SSRF_INTERNAL_API_URL', 'http://internal-api'),
        'metadata_url'     => env('SSRF_METADATA_URL', 'http://metadata.internal'),

        // Blocked IP ranges — link-local, loopback, RFC1918, metadata IPs
        'blocked_patterns' => array_filter(explode(',', env('SSRF_BLOCKED_PATTERNS',
            '169.254.0.0/16,10.0.0.0/8,172.16.0.0/12,192.168.0.0/16,127.0.0.0/8,::1,fd00::/8'
        ))),

        // Allowlist — only these hosts are permitted from the SSRF challenge endpoint
        'allowed_hosts' => [
            'internal-api',
            'metadata.internal',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Challenge Difficulty Levels
    |--------------------------------------------------------------------------
    */
    'difficulty_levels' => ['easy', 'medium', 'hard'],

    /*
    |--------------------------------------------------------------------------
    | Security Level Labels (DVWA-style per-challenge toggle)
    |--------------------------------------------------------------------------
    */
    'security_levels' => [
        'low'    => ['label' => 'Low',    'hints_open' => true,  'color' => 'danger'],
        'medium' => ['label' => 'Medium', 'hints_open' => false, 'color' => 'warning'],
        'high'   => ['label' => 'High',   'hints_open' => false, 'color' => 'success'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Flag prefix for auto-validation
    |--------------------------------------------------------------------------
    */
    'flag_prefix' => 'CW-',
];
