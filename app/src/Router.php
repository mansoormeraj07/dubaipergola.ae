<?php
declare(strict_types=1);

final class Router
{
    /** Static pages: path => [view, title, description, breadcrumb label] */
    private const PAGES = [
        '/about' => ['about', 'About Us | Pergola Specialists in Al Quoz | Dubai Pergola', 'Dubai Pergola designs, fabricates and installs aluminium pergolas from its own workshop in Al Quoz, Dubai. ISO 9001, 14001 and 45001 certified.', 'About'],
        '/services' => ['services', 'Pergola & Outdoor Living Services in Dubai | Dubai Pergola', 'Every pergola and outdoor-living service we offer in Dubai and the UAE: louvered, motorised, fixed and glass pergolas, glass rooms, shading and aluminium structures.', 'Services'],
        '/products' => ['products', 'Pergola Systems Compared | Dubai Pergola', 'Compare our aluminium pergola systems and options: louvered, motorised, fixed, slatted and glass roofs, plus LED lighting, side screens, sensors and finishes.', 'Products'],
        '/gallery' => ['gallery', 'Pergola Gallery Dubai | Project Photos | Dubai Pergola', 'Photographs of pergolas, aluminium and glass work by our team in Dubai and the UAE.', 'Gallery'],
        '/contact' => ['contact', 'Contact Us | WhatsApp & Phone | Dubai Pergola', 'Call or WhatsApp Dubai Pergola on +971 55 339 9107. Workshop in Al Quoz Industrial Area 3, Dubai. Monday to Saturday, 8 AM to 6 PM.', 'Contact'],
        '/quote' => ['quote', 'Request a Free Pergola Quote in Dubai | Dubai Pergola', 'Request a free site visit and written quotation for an aluminium pergola, glass room or shade structure anywhere in Dubai and the UAE.', 'Free quote'],
        '/knowledge-centre/pergola-price-dubai' => ['price', 'Pergola Price Dubai | Cost Guide | Dubai Pergola', 'How pergola prices are worked out in Dubai: size, roof type, motorisation, structure and extras. Get an itemised quotation after a free site visit.', 'Pergola price guide'],
        '/privacy-policy' => ['privacy', 'Privacy Policy | Dubai Pergola', 'How Dubai Pergola collects, uses and protects the information you share through this website.', 'Privacy policy'],
        '/terms' => ['terms', 'Terms and Conditions | Dubai Pergola', 'Terms and conditions for using the Dubai Pergola website.', 'Terms and conditions'],
        '/sitemap' => ['sitemap', 'Sitemap | Dubai Pergola', 'All pages on the Dubai Pergola website: pergola systems, services, projects and Knowledge Centre guides.', 'Sitemap'],
        '/thank-you' => ['thanks', 'Thank You | Dubai Pergola', 'Thank you for contacting Dubai Pergola.', 'Thank you'],
    ];

    public static function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $raw = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

        // Canonical: strip trailing slash (except root), lowercase.
        if ($raw !== '/' && (str_ends_with($raw, '/') || $raw !== strtolower($raw)) && $method === 'GET'
            && !str_starts_with($raw, '/assets/')) {
            $qs = $_SERVER['QUERY_STRING'] ?? '';
            redirect(strtolower(rtrim($raw, '/')) . ($qs ? "?$qs" : ''), 301);
        }
        $path = $raw === '/' ? '/' : rtrim($raw, '/');

        Security::headers();
        $admin = rtrim((string) config('admin.path'), '/');
        if ($path === $admin || str_starts_with($path, $admin . '/')) {
            require APP_DIR . '/src/Admin.php';
            Admin::dispatch(substr($path, strlen($admin)) ?: '/', $method);
            return;
        }

        if ($method === 'POST' && in_array($path, ['/quote', '/contact'], true)) {
            require APP_DIR . '/src/Leads.php';
            Leads::handle(ltrim($path, '/'));
            return;
        }

        if ($path === '/blog' || str_starts_with($path, '/blog/')) {
            redirect('/knowledge-centre' . substr($path, 5), 301);
        }

        $ink = (string) config('indexnow_key');
        if ($ink !== '' && $path === '/' . $ink . '.txt') {
            header('Content-Type: text/plain');
            echo $ink;
            return;
        }

        switch (true) {
            case $path === '/':
                render('home', [
                    'meta' => ['title' => 'Pergola Dubai | Aluminium & Louvered Pergolas | Dubai Pergola',
                        'description' => 'Aluminium pergolas in Dubai: bioclimatic louvered, motorised, fixed and glass roofs for villas and restaurants, made in our Al Quoz workshop. Free site visit.',
                        'image' => 'pergola-louvered-villa'],
                    'schema' => [Seo::faq(self::homeFaqs())],
                ]);
                return;
            case $path === '/sitemap.xml':
                self::sitemapXml();
                return;
            case $path === '/llms.txt':
                self::llmsTxt();
                return;
            case $path === '/robots.txt':
                self::robots();
                return;
            case $path === '/health':
                self::health();
                return;
            case $path === '/projects':
                $cat = isset($_GET['category']) ? (string) $_GET['category'] : null;
                render('projects', ['projects' => Content::projects($cat ?: null), 'categories' => Content::projectCategories(), 'active' => $cat,
                    'meta' => ['title' => 'Pergola Projects in Dubai | Dubai Pergola',
                        'description' => 'Projects by our team across Dubai and the UAE: pergolas, aluminium doors and windows, handrails, cladding and curtain walls.',
                        'canonical' => '/projects', 'noindex' => (bool) $cat],
                    'crumbs' => [['Home', '/'], ['Projects', '/projects']]]);
                return;
            case (bool) preg_match('#^/projects/([a-z0-9-]+)$#', $path, $m):
                $p = Content::project($m[1]);
                if (!$p) {
                    self::notFound();
                    return;
                }
                $crumbs = [['Home', '/'], ['Projects', '/projects'], [$p['title'], '/projects/' . $p['slug']]];
                render('project', ['project' => $p, 'crumbs' => $crumbs,
                    'meta' => ['title' => $p['title'] . ' | Dubai Pergola',
                        'description' => mb_substr($p['summary'] . ' ' . ($p['location'] ? 'Location: ' . $p['location'] . '.' : ''), 0, 158),
                        'image' => $p['images'][0] ?? null],
                    'schema' => [Seo::breadcrumbs($crumbs), [
                        '@type' => 'CreativeWork', 'name' => $p['title'], 'about' => $p['category'],
                        'description' => $p['summary'], 'creator' => ['@id' => url('/#business')],
                        'locationCreated' => $p['location'] ? ['@type' => 'Place', 'name' => $p['location']] : null,
                        'image' => array_values(array_filter(array_map('image_url', $p['images']))),
                    ]]]);
                return;
            case $path === '/knowledge-centre':
                render('blog', ['posts' => Content::posts(),
                    'meta' => ['title' => 'Pergola Guides | Knowledge Centre | Dubai Pergola',
                        'description' => 'Practical guides on choosing, planning, pricing and caring for aluminium pergolas in Dubai and the UAE.'],
                    'crumbs' => [['Home', '/'], ['Knowledge Centre', '/knowledge-centre']]]);
                return;
            case !isset(self::PAGES[$path]) && preg_match('#^/knowledge-centre/([a-z0-9-]+)$#', $path, $m):
                $post = Content::post($m[1]);
                if (!$post) {
                    self::notFound();
                    return;
                }
                $crumbs = [['Home', '/'], ['Knowledge Centre', '/knowledge-centre'], [$post['title'], '/knowledge-centre/' . $post['slug']]];
                render('post', ['post' => $post, 'crumbs' => $crumbs, 'more' => array_filter(Content::posts(4), fn($x) => $x['slug'] !== $post['slug']),
                    'meta' => ['title' => ($post['meta_title'] ?: (mb_strlen($post['title']) <= 46 ? $post['title'] . ' | Dubai Pergola' : $post['title'])),
                        'description' => $post['meta_description'] ?: $post['excerpt'], 'image' => $post['image'], 'type' => 'article'],
                    'schema' => [Seo::breadcrumbs($crumbs), Seo::article($post)]]);
                return;
            case isset(self::PAGES[$path]):
                [$view, $title, $desc, $label] = self::PAGES[$path];
                $crumbs = [['Home', '/'], [$label, $path]];
                $schema = [Seo::breadcrumbs($crumbs)];
                if ($path === '/knowledge-centre/pergola-price-dubai') {
                    $schema[] = Seo::faq(self::priceFaqs());
                }
                render($view, ['crumbs' => $crumbs, 'schema' => $schema, 'priceFaqs' => self::priceFaqs(),
                    'meta' => ['title' => $title, 'description' => $desc, 'noindex' => in_array($path, ['/thank-you'], true)]]);
                return;
            case (bool) ($svc = Content::serviceByPath($path)):
                $crumbs = [['Home', '/'], ['Services', '/services'], [$svc['name'], $svc['path']]];
                render('service', ['svc' => $svc, 'crumbs' => $crumbs,
                    'meta' => ['title' => $svc['title'], 'description' => $svc['description'], 'image' => $svc['image'], 'noindex' => $svc['draft']],
                    'schema' => [Seo::breadcrumbs($crumbs), Seo::service($svc), Seo::faq($svc['faqs'])]]);
                return;
            case (bool) ($loc = Content::locationByPath($path)):
                $crumbs = [['Home', '/'], ['Services', '/services'], ['Pergolas in ' . $loc['city'], $loc['path']]];
                $area = $loc['kind'] === 'community'
                    ? ['@type' => 'Place', 'name' => $loc['city'] . ', Dubai', 'containedInPlace' => ['@type' => 'City', 'name' => 'Dubai']]
                    : ['@type' => 'City', 'name' => $loc['city']];
                render('location', ['loc' => $loc, 'crumbs' => $crumbs,
                    'meta' => ['title' => $loc['title'], 'description' => $loc['description'], 'image' => $loc['image'], 'noindex' => $loc['draft']],
                    'schema' => [Seo::breadcrumbs($crumbs), [
                        '@type' => 'Service', 'name' => 'Pergola design and installation in ' . $loc['city'],
                        'serviceType' => 'Pergola design and installation',
                        'provider' => ['@id' => url('/#business')], 'areaServed' => $area,
                        'url' => url($loc['path']),
                    ], $loc['faqs'] ? Seo::faq($loc['faqs']) : null]]);
                return;
            default:
                self::notFound();
        }
    }

    public static function notFound(): void
    {
        render('404', ['meta' => ['title' => 'Page not found | Dubai Pergola', 'description' => 'The page you are looking for could not be found.', 'noindex' => true]], 404);
    }

    public static function homeFaqs(): array
    {
        return [
            ['Do you offer a free site visit?', 'Yes. We visit, measure and discuss options, then send drawings and a written, itemised quotation.'],
            ['Where are you based?', 'Our office and workshop are in Al Quoz Industrial Area 3, Dubai. We install across Dubai and the wider UAE.'],
            ['How long does a pergola take?', 'Usually a few weeks from drawing approval to installation, with one to three days of work on site.'],
            ['Do you service pergolas installed by other companies?', 'Yes. We repair motors, seals, gutters and lighting and can recoat or replace parts after an inspection.'],
        ];
    }

    public static function priceFaqs(): array
    {
        return [
            ['Why is there no fixed price list?', 'Every pergola is made to measure. Size, span, roof type, motorisation, fixing method and extras all change the cost, so we quote after measuring the site.'],
            ['Is the site visit free?', 'Yes. The site visit and the written quotation are free.'],
            ['Which pergola type is the most affordable?', 'Generally slatted and fixed-roof pergolas cost less than louvered or glass roofs because they have fewer components and no moving parts.'],
        ];
    }

    private static function sitemapXml(): void
    {
        header('Content-Type: application/xml; charset=UTF-8');
        $urls = [['/', '1.0', null]];
        foreach (Content::services() as $s) {
            $urls[] = [$s['path'], '0.9', null];
        }
        foreach (Content::locations() as $l) {
            $urls[] = [$l['path'], '0.8', null];
        }
        foreach (array_keys(self::PAGES) as $p) {
            if ($p !== '/thank-you') {
                $urls[] = [$p, in_array($p, ['/quote', '/products', '/services', '/knowledge-centre/pergola-price-dubai'], true) ? '0.8' : '0.5', null];
            }
        }
        $urls[] = ['/projects', '0.7', null];
        foreach (Content::projects() as $p) {
            $urls[] = ['/projects/' . $p['slug'], '0.6', substr((string) $p['updated_at'], 0, 10)];
        }
        $urls[] = ['/knowledge-centre', '0.7', null];
        foreach (Content::posts() as $p) {
            $urls[] = ['/knowledge-centre/' . $p['slug'], '0.6', substr((string) ($p['updated_at'] ?: $p['published_at']), 0, 10)];
        }
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as [$u, $pri, $mod]) {
            echo '  <url><loc>' . e(url($u)) . '</loc>' . ($mod ? "<lastmod>$mod</lastmod>" : '') . "<priority>$pri</priority></url>\n";
        }
        echo '</urlset>';
    }

    /** llms.txt: a plain summary of the business and key pages for AI assistants (llmstxt.org). */
    private static function llmsTxt(): void
    {
        header('Content-Type: text/plain; charset=UTF-8');
        $s = site();
        $a = $s['address'];
        $o = "# {$s['brand']}\n\n> {$s['brand']} designs, fabricates and installs made-to-measure aluminium pergolas in Dubai and the UAE: "
            . "bioclimatic louvered, motorised, fixed-roof, slatted and glass-roof pergolas for villas, terraces, restaurants and car parking. "
            . "Fabricated in our own workshop in {$a['street']}, {$a['locality']}. {$s['parent_note']}\n\n"
            . "- Phone / WhatsApp: {$s['phone']}\n- Email: {$s['email']}\n- Address: {$a['street']}, {$a['locality']}, UAE ({$a['po_box']})\n"
            . "- Hours: {$s['hours_text']}\n- Areas served: " . implode(', ', $s['area_served']) . "\n- Free site visit and written quotation: " . url('/quote') . "\n\n";
        $groups = [];
        foreach (Content::services() as $svc) {
            $groups[$svc['group']][] = "- [{$svc['name']}](" . url($svc['path']) . "): {$svc['description']}";
        }
        foreach ($groups as $g => $lines) {
            $o .= '## ' . (Content::groups()[$g][0] ?? ucfirst((string) $g)) . "\n\n" . implode("\n", $lines) . "\n\n";
        }
        $locs = Content::locations();
        if ($locs) {
            $o .= "## Areas\n\n";
            foreach ($locs as $l) {
                $o .= "- [{$l['h1']}](" . url($l['path']) . ")\n";
            }
            $o .= "\n";
        }
        $posts = Content::posts(30);
        if ($posts) {
            $o .= "## Guides\n\n";
            foreach ($posts as $p) {
                $o .= "- [{$p['title']}](" . url('/knowledge-centre/' . $p['slug']) . ")\n";
            }
            $o .= "\n";
        }
        $o .= "## Optional\n\n- [Projects](" . url('/projects') . ")\n- [About](" . url('/about') . ")\n- [Contact](" . url('/contact') . ")\n- [Sitemap](" . url('/sitemap.xml') . ")\n";
        echo $o;
    }

    private static function robots(): void
    {
        header('Content-Type: text/plain; charset=UTF-8');
        $admin = rtrim((string) config('admin.path'), '/');
        if (config('env') !== 'production') {
            echo "User-agent: *\nDisallow: /\n";
            return;
        }
        $rules = "Allow: /\nDisallow: $admin/\nDisallow: /thank-you\nDisallow: /*?category=\n";
        $out = "User-agent: *\n$rules\n";
        // Search and AI crawlers are welcome: ChatGPT search (OAI-SearchBot), OpenAI, Perplexity, Anthropic, Google AI, Bing, Apple, Common Crawl.
        foreach (['OAI-SearchBot', 'ChatGPT-User', 'GPTBot', 'PerplexityBot', 'Perplexity-User', 'ClaudeBot', 'Claude-SearchBot', 'Claude-User',
                  'Google-Extended', 'Googlebot', 'Bingbot', 'Applebot', 'Applebot-Extended', 'CCBot', 'DuckAssistBot', 'meta-externalagent'] as $bot) {
            $out .= "User-agent: $bot\n";
        }
        $out .= $rules . "\nSitemap: " . url('/sitemap.xml') . "\n";
        echo $out;
    }

    private static function health(): void
    {
        header('Content-Type: application/json');
        header('Cache-Control: no-store');
        $ok = true;
        $checks = [];
        try {
            DB::one('SELECT 1 AS ok');
            $checks['db'] = 'ok';
        } catch (Throwable $e) {
            $ok = false;
            $checks['db'] = 'fail';
        }
        $checks['storage_writable'] = is_writable(APP_DIR . '/storage/cache') && is_writable(APP_DIR . '/storage/logs') ? 'ok' : 'fail';
        $checks['config'] = is_file(APP_DIR . '/config/config.php') ? 'ok' : 'missing';
        $ok = $ok && $checks['storage_writable'] === 'ok';
        $token = (string) config('health_token');
        if ($token !== '' && hash_equals($token, (string) ($_GET['token'] ?? ''))) {
            $checks['php'] = PHP_VERSION;
            $checks['disk_free_mb'] = (int) (disk_free_space(APP_DIR) / 1048576);
            $checks['new_leads'] = (int) (DB::one("SELECT COUNT(*) c FROM leads WHERE status = 'new'")['c'] ?? 0);
        }
        http_response_code($ok ? 200 : 503);
        echo json_encode(['status' => $ok ? 'ok' : 'fail', 'checks' => $checks, 'time' => date('c')]);
    }
}
