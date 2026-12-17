<?php
/**
 * Check the live website: every sitemap URL returns 200 with a title, meta description,
 * canonical and one H1. Used by the weekly GitHub Actions audit.
 *   php scripts/live-check.php https://dubaipergola.ae
 */
$site = rtrim($argv[1] ?? '', '/');
if (!$site) {
    fwrite(STDERR, "Usage: php scripts/live-check.php https://example.com\n");
    exit(1);
}
$get = function (string $url): array {
    $ch = curl_init($url);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => false, CURLOPT_TIMEOUT => 20, CURLOPT_USERAGENT => 'DubaiPergola-site-audit']);
    $body = (string) curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    $time = (float) curl_getinfo($ch, CURLINFO_TOTAL_TIME);
    curl_close($ch);
    return [$code, $body, $time];
};
[$code, $xml] = $get("$site/sitemap.xml");
if ($code !== 200) {
    echo "::error::sitemap.xml returned $code\n";
    exit(1);
}
preg_match_all('#<loc>([^<]+)</loc>#', $xml, $m);
$errors = 0;
$slow = 0;
$report = "| URL | Status | Time (s) | Issues |\n|---|---|---|---|\n";
foreach ($m[1] as $u) {
    [$c, $html, $t] = $get($u);
    $issues = [];
    if ($c !== 200) $issues[] = "HTTP $c";
    if (!preg_match('#<title>.+</title>#s', $html)) $issues[] = 'no title';
    if (!preg_match('#<meta name="description" content="[^"]{50,}"#', $html)) $issues[] = 'meta description';
    if (substr_count($html, '<h1') !== 1) $issues[] = 'H1 count';
    if (!str_contains($html, '<link rel="canonical" href="' . $u . '">')) $issues[] = 'canonical';
    if (str_contains($html, 'name="robots" content="noindex')) $issues[] = 'noindex';
    $errors += count($issues) ? 1 : 0;
    // Shared hosting gives the odd slow response; re-time once and only warn, never fail the audit.
    if ($t > 2.5) {
        $t = min($t, $get($u)[2]);
        if ($t > 2.5) { $issues[] = 'slow (warning)'; $slow++; }
    }
    $report .= "| $u | $c | " . number_format($t, 2) . ' | ' . ($issues ? implode(', ', $issues) : 'ok') . " |\n";
}
echo $report;
if ($f = getenv('GITHUB_STEP_SUMMARY')) file_put_contents($f, "## Live site audit\n\n" . $report, FILE_APPEND);
echo "\n" . count($m[1]) . " URLs checked, $errors with issues, $slow slow (warning only)\n";
exit($errors ? 1 : 0);
