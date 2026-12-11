<?php
declare(strict_types=1);

/**
 * Front controller. On cPanel, public/ is deployed as public_html and app/ is deployed
 * one level up (outside the web root). For local development both live in the repo.
 */
define('PUBLIC_DIR', __DIR__);
$appCandidates = [
    getenv('DP_APP_DIR') ?: null,
    dirname(__DIR__) . '/dubaipergola_app', // cPanel: ~/dubaipergola_app next to ~/public_html
    dirname(__DIR__) . '/app',              // repository layout
];
foreach ($appCandidates as $dir) {
    if ($dir && is_file($dir . '/src/bootstrap.php')) {
        require $dir . '/src/bootstrap.php';
        break;
    }
}
if (!function_exists('config')) {
    http_response_code(500);
    exit('Application files not found.');
}

// Built-in PHP server (local dev / CI): serve static files directly.
if (PHP_SAPI === 'cli-server') {
    $file = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_file($file) && !str_ends_with($file, '.php')) {
        return false;
    }
}

try {
    Router::dispatch();
} catch (Throwable $e) {
    log_line('php-error.log', get_class($e) . ': ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
    http_response_code(500);
    if (config('debug')) {
        echo '<pre>' . e((string) $e) . '</pre>';
    } else {
        readfile(__DIR__ . '/500.html');
    }
}
