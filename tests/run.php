<?php
/**
 * End-to-end smoke and SEO tests. Starts PHP's built-in server against a throwaway
 * database and checks every public URL, the SEO essentials, the enquiry form and the admin.
 *
 *   php tests/run.php
 */
declare(strict_types=1);

$root = dirname(__DIR__);
$port = 8099;
$base = "http://127.0.0.1:$port";
$tmp = sys_get_temp_dir() . '/dp-test-' . getmypid();
@mkdir($tmp, 0777, true);
$hash = password_hash('test-password-123', PASSWORD_DEFAULT);

// Test config: isolated SQLite file, known admin password, production mode so robots/noindex behave like live.
file_put_contents("$tmp/config.php", "<?php return ['base_url' => '$base', 'env' => 'production', 'db' => ['sqlite' => '$tmp/test.sqlite'],"
    . " 'admin' => ['password_hash' => " . var_export($hash, true) . "], 'mail' => ['to' => 'test@example.com']];");
$env = array_merge(getenv(), ['DP_TEST_CONFIG' => "$tmp/config.php"]);
$proc = proc_open([PHP_BINARY, '-S', "127.0.0.1:$port", '-t', "$root/public", "$root/public/index.php"], [1 => ['file', "$tmp/server.log", 'a'], 2 => ['file', "$tmp/server.log", 'a']], $pipes, $root, $env);
register_shutdown_function(function () use ($proc, $tmp) {
    proc_terminate($proc);
    array_map('unlink', glob("$tmp/*") ?: []);
    @rmdir($tmp);
});
for ($i = 0; $i < 50 && !@fsockopen('127.0.0.1', $port); $i++) {
    usleep(100000);
}

$fails = 0;
$passes = 0;
function check(bool $ok, string $msg): void
{
    global $fails, $passes;
    $ok ? $passes++ : $fails++;
    if (!$ok) {
        echo "  ✗ $msg\n";
    }
}

$jar = "$tmp/cookies.txt";
function http(string $url, array $post = null, bool $follow = false, array $headers = []): array
{
    global $jar;
    $ch = curl_init($url);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_HEADER => true, CURLOPT_FOLLOWLOCATION => $follow,
        CURLOPT_COOKIEJAR => $jar, CURLOPT_COOKIEFILE => $jar, CURLOPT_HTTPHEADER => $headers, CURLOPT_TIMEOUT => 15]);
    if ($post !== null) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post));
    }
    $res = (string) curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    $hs = (int) curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    curl_close($ch);
    return [$code, substr($res, 0, $hs), substr($res, $hs)];
}

// ---- 1. Sitemap: every URL returns 200 and passes on-page SEO checks ----
echo "Sitemap & on-page SEO\n";
[$code, , $xml] = http("$base/sitemap.xml");
check($code === 200, 'sitemap.xml returns 200');
preg_match_all('#<loc>([^<]+)</loc>#', $xml, $m);
$urls = $m[1];
check(count($urls) >= 25, 'sitemap lists at least 25 URLs (' . count($urls) . ')');
$titles = [];
$descs = [];
foreach ($urls as $u) {
    $path = substr($u, strlen($base)) ?: '/';
    [$c, $h, $html] = http($u);
    check($c === 200, "$path returns 200 (got $c)");
    check(!preg_match('/(Warning|Notice|Deprecated|Fatal error):/', $html), "$path has no PHP warnings");
    preg_match('#<title>(.*?)</title>#s', $html, $t);
    $title = html_entity_decode($t[1] ?? '');
    check($title !== '' && mb_strlen($title) <= 65, "$path title present and ≤ 65 chars (" . mb_strlen($title) . ')');
    check(!isset($titles[$title]), "$path title is unique");
    $titles[$title] = 1;
    preg_match('#<meta name="description" content="([^"]*)"#', $html, $d);
    $desc = html_entity_decode($d[1] ?? '');
    check(mb_strlen($desc) >= 50 && mb_strlen($desc) <= 170, "$path meta description 50–170 chars (" . mb_strlen($desc) . ')');
    check(!isset($descs[$desc]), "$path meta description is unique");
    $descs[$desc] = 1;
    check(substr_count($html, '<h1') === 1, "$path has exactly one H1");
    check(str_contains($html, '<link rel="canonical" href="' . $u . '">'), "$path canonical is self-referencing");
    check(!str_contains($html, 'noindex'), "$path is indexable");
    preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $ld);
    foreach ($ld[1] as $json) {
        check(json_decode($json, true) !== null, "$path JSON-LD is valid JSON");
    }
    check(str_contains($html, 'HomeAndConstructionBusiness'), "$path includes LocalBusiness schema");
    preg_match_all('#<img [^>]*>#', $html, $imgs);
    foreach ($imgs[0] as $img) {
        check((bool) preg_match('/alt="[^"]+"/', $img), "$path image has alt text");
    }
    // Internal links resolve (checked once per unique link below)
    preg_match_all('#href="(/[^"\#?]*)#', $html, $links);
    foreach ($links[1] as $l) {
        $GLOBALS['internal'][$l] = $path;
    }
}

echo "Internal links\n";
foreach (array_keys($GLOBALS['internal']) as $l) {
    if (str_starts_with($l, '/assets/') || $l === '/site.webmanifest') {
        continue;
    }
    [$c] = http($base . $l);
    check($c === 200, "link $l (from {$GLOBALS['internal'][$l]}) returns 200, got $c");
}

// ---- 2. Status codes, redirects, drafts ----
echo "Routing\n";
check(http("$base/does-not-exist")[0] === 404, '404 for unknown page');
check(str_contains(http("$base/does-not-exist")[2], 'noindex'), '404 page is noindex');
check(http("$base/About/")[0] === 301, 'uppercase + trailing slash redirects 301');
check(http("$base/blog/pergola-approval-dubai")[0] === 301, '/blog/* redirects to Knowledge Centre');
check(http("$base/glass-rooms-dubai")[0] === 404, 'draft service is not public');
check(http("$base/locations/pergola-ajman")[0] === 404, 'draft location is not public');
check(!str_contains($xml, 'glass-rooms-dubai') && !str_contains($xml, 'pergola-ajman'), 'drafts are not in sitemap');
// Competitor-gap additions (Dec 2026): Dubai community pages, deeper service pages.
[$c, , $hills] = http("$base/locations/pergola-dubai-hills-estate");
check($c === 200 && str_contains($hills, '"FAQPage"') && str_contains($hills, '/projects/jaydeep-villa-dubai-hills'), 'community page has FAQ schema and its real project');
check(str_contains($xml, '/locations/pergola-palm-jumeirah'), 'community pages are in the sitemap');
[, , $alu] = http("$base/pergolas/aluminium-pergola-dubai");
check(str_contains($alu, 'Is it right for you?') && str_contains($alu, 'Aluminium compared with timber and steel') && str_contains($alu, 'ISO 45001:2018'), 'service page shows fit box, extra sections and trust strip');
[, , $villa] = http("$base/pergolas/villa-garden-pergola-dubai");
$rel = explode('</section>', explode('You may also consider', $villa, 2)[1] ?? '')[0];
check($rel !== '' && !str_contains($rel, 'href="/pergolas/villa-garden-pergola-dubai"'), 'service page does not list itself as related');
[, , $homeHtml] = http("$base/");
check(str_contains($homeHtml, '/locations/pergola-arabian-ranches'), 'home links to Dubai community pages');
[$c, , $robots] = http("$base/robots.txt");
check($c === 200 && str_contains($robots, "Sitemap: $base/sitemap.xml") && str_contains($robots, 'Disallow: /admin/'), 'robots.txt is correct');
check(str_contains($robots, 'User-agent: OAI-SearchBot') && str_contains($robots, 'User-agent: GPTBot') && str_contains($robots, 'User-agent: ClaudeBot') && str_contains($robots, 'User-agent: Google-Extended'), 'robots.txt welcomes AI crawlers');
[$c, , $llms] = http("$base/llms.txt");
check($c === 200 && str_starts_with($llms, '# Dubai Pergola') && str_contains($llms, "$base/quote") && str_contains($llms, '/aluminium-pergola-dubai'), 'llms.txt lists the business and key pages');
$ink = (require "$root/app/config/public.php")['indexnow_key'];
[$c, , $kt] = http("$base/$ink.txt");
check($c === 200 && trim($kt) === $ink, 'IndexNow key file is served from public config');
$pub = require "$root/app/config/public.php";
[$c, $hh, $home] = http("$base/");
if ($pub['analytics']['ga4_id'] !== '') {
    check(str_contains($home, 'gtag/js?id=' . $pub['analytics']['ga4_id']), 'GA4 tag is on the page');
    check(str_contains($hh, '*.google-analytics.com'), 'CSP allows GA4 regional collection endpoints');
}
if ($pub['analytics']['bing_verification'] !== '') {
    check(str_contains($home, 'name="msvalidate.01" content="' . $pub['analytics']['bing_verification'] . '"'), 'Bing verification meta tag is on the page');
}
[$c, $h] = http("$base/");
check(str_contains($h, 'Content-Security-Policy'), 'CSP header sent');
check(str_contains($h, 'X-Content-Type-Options: nosniff'), 'nosniff header sent');
[$c, , $health] = http("$base/health");
check($c === 200 && (json_decode($health, true)['status'] ?? '') === 'ok', 'health endpoint ok');

// ---- 3. Enquiry form ----
echo "Enquiry form\n";
[, , $html] = http("$base/quote");
preg_match('/name="_csrf" value="([^"]+)"/', $html, $tok);
$form = ['_csrf' => $tok[1] ?? '', '_ts' => time() - 10, 'name' => 'Test Person', 'phone' => '+971 50 000 0000', 'email' => 'test@example.com',
    'location' => 'Dubai Hills', 'service' => 'Bioclimatic Louvered Pergolas', 'message' => 'Test enquiry', 'website' => ''];
[$c, $h] = http("$base/quote", ['_csrf' => 'bad'] + $form);
check($c === 302 || $c === 419, 'bad CSRF token rejected');
[$c, $h] = http("$base/quote", $form);
check($c === 303 && str_contains($h, 'Location: /thank-you'), 'valid enquiry redirects to thank-you');
[$c, , $j] = http("$base/quote", ['name' => ''] + $form, false, ['Accept: application/json']);
check($c === 422 && str_contains($j, 'name'), 'missing name returns validation error (JSON)');
[$c] = http("$base/quote", ['website' => 'http://spam'] + $form);
check($c === 303, 'honeypot submission silently accepted');
$db = new PDO("sqlite:$tmp/test.sqlite");
check((int) $db->query("SELECT COUNT(*) FROM leads WHERE name = 'Test Person'")->fetchColumn() === 1, 'exactly one lead stored (honeypot not stored)');

// ---- 4. Admin ----
echo "Admin\n";
[$c, $h] = http("$base/admin/leads");
check($c === 302 && str_contains($h, '/admin/login'), 'admin requires login');
[, , $html] = http("$base/admin/login");
preg_match('/name="_csrf" value="([^"]+)"/', $html, $tok);
[$c] = http("$base/admin/login", ['_csrf' => $tok[1], 'username' => 'admin', 'password' => 'wrong']);
check($c === 200, 'wrong password stays on login');
[$c, $h] = http("$base/admin/login", ['_csrf' => $tok[1], 'username' => 'admin', 'password' => 'test-password-123']);
check($c === 302, 'correct password logs in');
[$c, , $html] = http("$base/admin/leads");
check($c === 200 && str_contains($html, 'Test Person'), 'lead visible in admin');
[$c, $h, $csv] = http("$base/admin/leads.csv");
check($c === 200 && str_contains($csv, 'Test Person'), 'CSV export works');
[$c, , $html] = http("$base/admin/projects/new");
preg_match('/name="_csrf" value="([^"]+)"/', $html, $tok);
[$c, $h] = http("$base/admin/projects/new", ['_csrf' => $tok[1], 'title' => 'Test Pergola Project', 'slug' => '', 'location' => 'Dubai', 'year' => '2026', 'category' => 'Pergolas',
    'service_slug' => '', 'summary' => 'A test project summary used for checking.', 'body' => 'Body', 'images' => '', 'sort' => '9', 'published' => '1']);
check($c === 302, 'project created in admin');
check(http("$base/projects/test-pergola-project")[0] === 200, 'new project page is live');

// ---- Article seeding: posts added to content/posts.php after launch reach the database; admin deletions stick ----
echo "Article seeding\n";
[, , $html] = http("$base/pergolas/bioclimatic-pergola-dubai");
check(str_contains($html, 'href="/knowledge-centre/louvered-vs-fixed-pergola-dubai"'), 'service page links back to guides that link to it');
foreach (require "$root/app/content/posts.php" as $p) {
    check(http("$base/knowledge-centre/{$p['slug']}")[0] === 200, "seeded article live: {$p['slug']}");
}
$db = new PDO("sqlite:$tmp/test.sqlite");
$db->exec("DELETE FROM posts WHERE slug = 'pergola-vs-gazebo'");
check(http("$base/knowledge-centre/pergola-vs-gazebo")[0] === 404, 'article deleted in admin is not re-seeded');
$db->exec("DELETE FROM seeded_posts WHERE slug = 'pergola-vs-gazebo'");
check(http("$base/knowledge-centre/pergola-vs-gazebo")[0] === 200, 'article new to the database is seeded on next request');
$db = null;

$log = (string) @file_get_contents("$tmp/server.log");
check(!preg_match('/PHP (Warning|Fatal|Deprecated|Notice)/', $log), 'server log has no PHP warnings');

echo "\n$passes passed, $fails failed\n";
exit($fails ? 1 : 0);
