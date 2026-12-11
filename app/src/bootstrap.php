<?php
declare(strict_types=1);

define('APP_DIR', dirname(__DIR__));
if (!defined('PUBLIC_DIR')) {
    define('PUBLIC_DIR', dirname(APP_DIR) . '/public');
}

$configFile = getenv('DP_TEST_CONFIG') ?: APP_DIR . '/config/config.php';
$GLOBALS['config'] = array_replace_recursive(
    require APP_DIR . '/config/config.sample.php',
    is_file($configFile) ? require $configFile : []
);
// Public settings (app/config/public.php) fill any value config.php leaves empty.
$fillEmpty = function (array $base, array $public) use (&$fillEmpty): array {
    foreach ($public as $k => $v) {
        if (is_array($v)) {
            $base[$k] = $fillEmpty(is_array($base[$k] ?? null) ? $base[$k] : [], $v);
        } elseif ($v !== '' && $v !== null && (($base[$k] ?? '') === '' || ($base[$k] ?? null) === null)) {
            $base[$k] = $v;
        }
    }
    return $base;
};
if (is_file(APP_DIR . '/config/public.php') && !getenv('DP_NO_PUBLIC_CONFIG')) {
    $GLOBALS['config'] = $fillEmpty($GLOBALS['config'], require APP_DIR . '/config/public.php');
}
unset($fillEmpty);
// Allow CI / local dev to override the base URL without a config file.
if ($env = getenv('DP_BASE_URL')) {
    $GLOBALS['config']['base_url'] = rtrim($env, '/');
}
if (getenv('DP_ENV') === 'development') {
    $GLOBALS['config']['env'] = 'development';
    $GLOBALS['config']['debug'] = true;
}

// Deploys never upload storage/, so create its folders on first request.
foreach (['', '/logs', '/cache', '/backups'] as $sub) {
    if (!is_dir(APP_DIR . '/storage' . $sub)) {
        @mkdir(APP_DIR . '/storage' . $sub, 0750, true);
    }
}
if (!is_file(APP_DIR . '/storage/.htaccess')) {
    @file_put_contents(APP_DIR . '/storage/.htaccess', "Require all denied\n");
}

ini_set('display_errors', config('debug') ? '1' : '0');
error_reporting(E_ALL);
ini_set('log_errors', '1');
ini_set('error_log', APP_DIR . '/storage/logs/php-error.log');
date_default_timezone_set('Asia/Dubai');

require __DIR__ . '/helpers.php';
require __DIR__ . '/Database.php';
require __DIR__ . '/Seo.php';
require __DIR__ . '/Security.php';
require __DIR__ . '/Mailer.php';
require __DIR__ . '/Markdown.php';
require __DIR__ . '/Content.php';
require __DIR__ . '/Router.php';

function config(string $key, $default = null)
{
    $value = $GLOBALS['config'];
    foreach (explode('.', $key) as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return $default;
        }
        $value = $value[$part];
    }
    return $value;
}
