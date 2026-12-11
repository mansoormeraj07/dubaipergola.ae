<?php
declare(strict_types=1);

final class Security
{
    public static function startSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }
        $secure = str_starts_with((string) config('base_url'), 'https://') && (($_SERVER['HTTPS'] ?? '') !== '' || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
        session_name('dp_sid');
        session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'secure' => $secure, 'httponly' => true, 'samesite' => 'Lax']);
        session_save_path(APP_DIR . '/storage/cache');
        session_start();
    }

    public static function headers(): void
    {
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
        // GA4 loads from googletagmanager.com and sends hits to regional *.google-analytics.com endpoints.
        $ga = config('analytics.ga4_id') ? ' https://*.googletagmanager.com https://*.google-analytics.com https://*.analytics.google.com' : '';
        $ts = config('turnstile.site_key') ? ' https://challenges.cloudflare.com' : '';
        header("Content-Security-Policy: default-src 'self'; img-src 'self' data: https:; style-src 'self' 'unsafe-inline'; "
            . "script-src 'self' 'unsafe-inline'$ga$ts; connect-src 'self'$ga; frame-src 'self' https://www.google.com$ts; "
            . "font-src 'self'; form-action 'self'; base-uri 'self'; frame-ancestors 'self'");
        if (str_starts_with((string) config('base_url'), 'https://')) {
            header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
        }
    }

    public static function csrfToken(): string
    {
        self::startSession();
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }

    public static function csrfField(): string
    {
        return '<input type="hidden" name="_csrf" value="' . e(self::csrfToken()) . '">';
    }

    public static function checkCsrf(): bool
    {
        self::startSession();
        $t = $_POST['_csrf'] ?? '';
        return is_string($t) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $t);
    }

    public static function ipHash(): string
    {
        return hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '0') . '|' . (config('health_token') ?: 'dp'));
    }

    /** Fixed-window rate limit. Returns true when the action is allowed. */
    public static function rateLimit(string $bucket, int $max, int $windowSeconds): bool
    {
        $k = $bucket . ':' . self::ipHash();
        $now = time();
        $row = DB::one('SELECT hits, window_start FROM rate_limits WHERE k = ?', [$k]);
        if (!$row || $now - (int) $row['window_start'] > $windowSeconds) {
            DB::run('DELETE FROM rate_limits WHERE k = ?', [$k]);
            DB::insert('rate_limits', ['k' => $k, 'hits' => 1, 'window_start' => $now]);
            return true;
        }
        if ((int) $row['hits'] >= $max) {
            return false;
        }
        DB::run('UPDATE rate_limits SET hits = hits + 1 WHERE k = ?', [$k]);
        return true;
    }

    public static function verifyTurnstile(): bool
    {
        $secret = config('turnstile.secret_key');
        if (!$secret) {
            return true;
        }
        $token = $_POST['cf-turnstile-response'] ?? '';
        if (!$token) {
            return false;
        }
        $ctx = stream_context_create(['http' => [
            'method' => 'POST', 'timeout' => 8,
            'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
            'content' => http_build_query(['secret' => $secret, 'response' => $token, 'remoteip' => $_SERVER['REMOTE_ADDR'] ?? '']),
        ]]);
        $res = @file_get_contents('https://challenges.cloudflare.com/turnstile/v0/siteverify', false, $ctx);
        return $res !== false && (json_decode($res, true)['success'] ?? false) === true;
    }

    public static function isAdmin(): bool
    {
        self::startSession();
        return !empty($_SESSION['admin']) && ($_SESSION['admin_ua'] ?? '') === hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? '');
    }

    public static function login(string $user, string $pass): bool
    {
        $hash = (string) config('admin.password_hash');
        if ($hash === '' || !hash_equals((string) config('admin.username'), $user) || !password_verify($pass, $hash)) {
            return false;
        }
        session_regenerate_id(true);
        $_SESSION['admin'] = true;
        $_SESSION['admin_ua'] = hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? '');
        return true;
    }
}
