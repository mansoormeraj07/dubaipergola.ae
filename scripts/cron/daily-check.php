<?php
/**
 * Daily maintenance: database integrity, disk space, log rotation, stale rate-limit rows,
 * and an email digest of the last 24 hours of enquiries (only if there were any or a check failed).
 * cPanel → Cron Jobs:  0 7 * * *  php $HOME/dubaipergola_app/scripts/cron/daily-check.php
 */
declare(strict_types=1);
define('PUBLIC_DIR', getenv('DP_WEB_DIR') ?: dirname(__DIR__, 3) . '/public_html');
$app = getenv('DP_APP_DIR') ?: dirname(__DIR__, 2) . '/app';
if (!is_file("$app/src/bootstrap.php")) {
    $app = dirname(__DIR__, 2); // deployed layout: scripts/ lives inside the app dir
}
require "$app/src/bootstrap.php";

$problems = [];
$integrity = DB::pdo()->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite' ? DB::one('PRAGMA integrity_check')['integrity_check'] ?? 'unknown' : 'ok';
if ($integrity !== 'ok') {
    $problems[] = "Database integrity check: $integrity";
}
$freeMb = (int) (disk_free_space(APP_DIR) / 1048576);
if ($freeMb < 500) {
    $problems[] = "Low disk space: {$freeMb} MB free";
}
DB::run('DELETE FROM rate_limits WHERE window_start < ?', [time() - 86400]);
foreach (glob(APP_DIR . '/storage/logs/*.log') ?: [] as $log) {
    if (filesize($log) > 5 * 1048576) {
        rename($log, $log . '.' . date('Ymd'));
    }
}
foreach (glob(APP_DIR . '/storage/logs/*.log.*') ?: [] as $old) {
    if (filemtime($old) < time() - 30 * 86400) {
        unlink($old);
    }
}
foreach (glob(APP_DIR . '/storage/cache/sess_*') ?: [] as $sess) {
    if (filemtime($sess) < time() - 2 * 86400) {
        unlink($sess);
    }
}
$leads = DB::all('SELECT * FROM leads WHERE created_at >= ? ORDER BY id', [date('Y-m-d H:i:s', time() - 86400)]);
if ($leads || $problems) {
    $body = $problems ? "ATTENTION:\n- " . implode("\n- ", $problems) . "\n\n" : '';
    $body .= count($leads) . " enquiries in the last 24 hours\n\n";
    foreach ($leads as $l) {
        $body .= "#{$l['id']} {$l['created_at']} {$l['name']} | {$l['phone']} | {$l['email']} | {$l['location']} | {$l['service']}\n";
    }
    $body .= "\nManage: " . url(rtrim((string) config('admin.path'), '/') . '/leads');
    Mailer::send(($problems ? '[Action needed] ' : '') . 'Dubai Pergola daily report', $body);
}
echo 'OK: ' . count($leads) . ' leads, ' . count($problems) . " problems\n";
