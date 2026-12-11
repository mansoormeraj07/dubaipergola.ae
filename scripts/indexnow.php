<?php
/**
 * Submit every sitemap URL to IndexNow (Bing, Yandex, Seznam, Naver). Google does not use IndexNow;
 * for Google, submit the sitemap once in Search Console.
 *   php scripts/indexnow.php https://dubaipergola.ae <indexnow-key>
 * The key must also be configured as 'indexnow_key' so /<key>.txt is served by the site.
 */
[$_, $site, $key] = $argv + [null, null, null];
if (!$site || !$key) {
    fwrite(STDERR, "Usage: php scripts/indexnow.php https://example.com KEY\n");
    exit(1);
}
$site = rtrim($site, '/');
$xml = @file_get_contents("$site/sitemap.xml");
if (!$xml) {
    fwrite(STDERR, "Could not fetch sitemap\n");
    exit(1);
}
preg_match_all('#<loc>([^<]+)</loc>#', $xml, $m);
$payload = json_encode(['host' => parse_url($site, PHP_URL_HOST), 'key' => $key, 'keyLocation' => "$site/$key.txt", 'urlList' => $m[1]]);
$ctx = stream_context_create(['http' => ['method' => 'POST', 'header' => "Content-Type: application/json; charset=utf-8\r\n", 'content' => $payload, 'ignore_errors' => true, 'timeout' => 20]]);
$res = file_get_contents('https://api.indexnow.org/indexnow', false, $ctx);
echo ($http_response_header[0] ?? 'no response') . ' — submitted ' . count($m[1]) . " URLs\n";
