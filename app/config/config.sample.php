<?php
/**
 * Copy this file to config.php on the server and fill in the values.
 * config.php is git-ignored and must never be committed.
 */
return [
    // Canonical base URL, no trailing slash. Change once the final domain is confirmed.
    'base_url'   => 'https://dubaipergola.ae', // brief mentioned dubaipergola.com: change here if that is the live domain
    'env'        => 'production', // production | development
    'debug'      => false,

    // Database. SQLite needs no setup on cPanel; switch to mysql if preferred.
    'db' => [
        'driver'   => 'sqlite',                      // sqlite | mysql
        'sqlite'   => __DIR__ . '/../storage/database.sqlite',
        'host'     => 'localhost',
        'name'     => '',
        'user'     => '',
        'pass'     => '',
        'charset'  => 'utf8mb4',
    ],

    // Admin login. Generate the hash with: php scripts/make-password.php 'your-password'
    'admin' => [
        'username'      => 'admin',
        'password_hash' => '',
        'path'          => '/admin', // public URL of the admin area
    ],

    // Where enquiry notifications are sent.
    'mail' => [
        'to'        => 'info@ecopergola.ae',
        'from'      => 'website@dubaipergola.ae', // must be a mailbox on the hosting domain for good deliverability
        'from_name' => 'Dubai Pergola Website',
        // Optional SMTP (recommended on cPanel). Leave host empty to use PHP mail().
        'smtp' => [
            'host'   => '',
            'port'   => 465,
            'secure' => 'ssl', // ssl | tls
            'user'   => '',
            'pass'   => '',
        ],
    ],

    // Optional integrations. Leave empty to disable.
    'analytics' => [
        'ga4_id'               => '',   // e.g. G-XXXXXXX
        'gsc_verification'     => '',   // Google Search Console meta token
        'bing_verification'    => '',   // Bing Webmaster msvalidate.01 token
    ],
    'indexnow_key' => '',              // any 32-char hex string; also served at /{key}.txt

    // Spam protection: Cloudflare Turnstile (optional, free). Leave empty to rely on honeypot + rate limiting.
    'turnstile' => [
        'site_key'   => '',
        'secret_key' => '',
    ],

    // Token for /health?token=... used by uptime monitoring.
    'health_token' => '',
];
