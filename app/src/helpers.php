<?php
declare(strict_types=1);

/** HTML-escape. */
function e(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function site(?string $key = null)
{
    static $site;
    $site ??= require APP_DIR . '/content/site.php';
    return $key === null ? $site : ($site[$key] ?? null);
}

/** Absolute URL for a path on this site. */
function url(string $path = '/'): string
{
    return rtrim((string) config('base_url'), '/') . '/' . ltrim($path, '/');
}

/** Asset URL with cache-busting version from file mtime. */
function asset(string $path): string
{
    $file = PUBLIC_DIR . '/assets/' . ltrim($path, '/');
    $v = is_file($file) ? substr(md5((string) filemtime($file)), 0, 8) : '1';
    return '/assets/' . ltrim($path, '/') . '?v=' . $v;
}

function whatsapp_link(string $message = ''): string
{
    $msg = $message !== '' ? $message : 'Hello Dubai Pergola, I would like a quote for a pergola.';
    return 'https://wa.me/' . site('whatsapp_num') . '?text=' . rawurlencode($msg);
}

function image_manifest(): array
{
    static $m;
    $m ??= json_decode((string) file_get_contents(APP_DIR . '/content/image-manifest.json'), true)['images'] ?? [];
    return $m;
}

/** Info for an image key: alt, dir, and which width variants exist on disk (managed or uploaded). */
function image_info(string $key): array
{
    $m = image_manifest()[$key] ?? null;
    $dir = $m['dir'] ?? 'uploads';
    $alt = $m['alt'] ?? '';
    if (!$m) {
        try {
            $alt = (string) (DB::one('SELECT alt FROM media WHERE key_name = ?', [$key])['alt'] ?? '');
        } catch (Throwable $e) {
            $alt = '';
        }
    }
    $variants = [];
    foreach ([800, 1600] as $w) {
        $rel = "img/$dir/$key-$w.webp";
        if (is_file(PUBLIC_DIR . '/assets/' . $rel)) {
            $variants[$w] = '/assets/' . $rel;
        }
    }
    return ['key' => $key, 'alt' => $alt, 'variants' => $variants];
}

/**
 * Responsive <img> for a manifest key. Falls back to an elegant architectural placeholder
 * until scripts/import_assets.py has fetched the genuine photograph.
 */
function picture(string $key, string $class = '', string $sizes = '100vw', bool $eager = false, ?string $alt = null): string
{
    $info = image_info($key);
    $alt = $alt ?? $info['alt'];
    $loading = $eager ? 'eager" fetchpriority="high' : 'lazy';
    if ($info['variants']) {
        $srcset = [];
        foreach ($info['variants'] as $w => $src) {
            $srcset[] = e($src) . " {$w}w";
        }
        $src = end($info['variants']);
        $wh = 'width="1600" height="1067"';
        return '<img class="' . e($class) . '" src="' . e($src) . '" srcset="' . implode(', ', $srcset)
            . '" sizes="' . e($sizes) . '" alt="' . e($alt) . '" ' . $wh . ' loading="' . $loading . '" decoding="async">';
    }
    return '<div class="ph ' . e($class) . '" role="img" aria-label="' . e($alt) . '"><span>' . e($alt) . '</span></div>';
}

/** First available image URL for OG tags. */
function image_url(string $key): ?string
{
    $v = image_info($key)['variants'];
    return $v ? url(end($v)) : null;
}

function current_path(): string
{
    $p = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    return $p === '/' ? '/' : rtrim($p, '/');
}

function is_active(string $prefix): bool
{
    $p = current_path();
    return $prefix === '/' ? $p === '/' : str_starts_with($p, $prefix);
}

/** Render a view with variables, returning the HTML. */
function view(string $name, array $vars = []): string
{
    extract($vars, EXTR_SKIP);
    ob_start();
    require APP_DIR . '/views/' . $name . '.php';
    return (string) ob_get_clean();
}

/** Render a page inside the main layout and send it. */
function render(string $page, array $vars = [], int $status = 200): void
{
    http_response_code($status);
    $vars['content'] = view('pages/' . $page, $vars);
    echo view('layout', $vars);
}

function redirect(string $to, int $code = 302): void
{
    header('Location: ' . $to, true, $code);
    exit;
}

function flash(?string $msg = null): ?string
{
    if ($msg !== null) {
        $_SESSION['flash'] = $msg;
        return null;
    }
    $m = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $m;
}

function slugify(string $s): string
{
    $s = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $s), '-'));
    return $s !== '' ? $s : 'item';
}

function nl2p(string $text): string
{
    $out = '';
    foreach (preg_split('/\n\s*\n/', trim($text)) as $para) {
        $out .= '<p>' . nl2br(e(trim($para))) . '</p>';
    }
    return $out;
}

function log_line(string $file, string $line): void
{
    @file_put_contents(APP_DIR . '/storage/logs/' . $file, '[' . date('c') . '] ' . $line . PHP_EOL, FILE_APPEND | LOCK_EX);
}
