<?php
declare(strict_types=1);

final class Seo
{
    /** Organization / LocalBusiness node, referenced by @id from every page. */
    public static function business(): array
    {
        $s = site();
        $h = $s['hours_schema'];
        return [
            '@type' => ['HomeAndConstructionBusiness', 'LocalBusiness'],
            '@id' => url('/#business'),
            'name' => $s['brand'],
            'legalName' => $s['legal_name'],
            'url' => url('/'),
            'logo' => url('/assets/img/site/logo-mark.png'),
            'image' => image_url('pergola-louvered-villa') ?? url('/assets/img/site/og-default.png'),
            'description' => 'Design, fabrication and installation of aluminium pergolas, louvered and motorised roofs, glass rooms and outdoor shading in Dubai and across the UAE.',
            'telephone' => $s['phone'],
            'email' => $s['email'],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $s['address']['street'] . ', ' . $s['address']['po_box'],
                'addressLocality' => $s['address']['locality'],
                'addressRegion' => $s['address']['region'],
                'addressCountry' => $s['address']['country'],
            ],
            'geo' => ['@type' => 'GeoCoordinates', 'latitude' => $s['geo']['lat'], 'longitude' => $s['geo']['lng']],
            'openingHoursSpecification' => [[
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => $h['days'], 'opens' => $h['opens'], 'closes' => $h['closes'],
            ]],
            'areaServed' => array_map(fn($c) => ['@type' => 'City', 'name' => $c], $s['area_served']),
            'hasCredential' => array_map(fn($c) => [
                '@type' => 'EducationalOccupationalCredential',
                'credentialCategory' => 'certification',
                'name' => $c['code'] . ' ' . $c['name'],
                'recognizedBy' => ['@type' => 'Organization', 'name' => $s['certifier']],
            ], $s['certifications']),
            'contactPoint' => [[
                '@type' => 'ContactPoint', 'contactType' => 'sales', 'telephone' => $s['whatsapp'],
                'areaServed' => 'AE', 'availableLanguage' => ['English'],
            ]],
            'parentOrganization' => ['@type' => 'Organization', 'name' => $s['legal_name'], 'url' => 'https://ecopergola.ae/'],
            'brand' => ['@type' => 'Brand', 'name' => $s['brand']],
            'sameAs' => array_values($s['social']),
            'priceRange' => 'Quotation after site visit',
        ];
    }

    public static function website(): array
    {
        return [
            '@type' => 'WebSite', '@id' => url('/#website'), 'url' => url('/'),
            'name' => site('brand'), 'publisher' => ['@id' => url('/#business')], 'inLanguage' => 'en-AE',
        ];
    }

    public static function breadcrumbs(array $crumbs): array
    {
        $items = [];
        foreach (array_values($crumbs) as $i => [$name, $path]) {
            $items[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $name, 'item' => url($path)];
        }
        return ['@type' => 'BreadcrumbList', 'itemListElement' => $items];
    }

    public static function faq(array $faqs): ?array
    {
        if (!$faqs) {
            return null;
        }
        return ['@type' => 'FAQPage', 'mainEntity' => array_map(fn($f) => [
            '@type' => 'Question', 'name' => $f[0],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]],
        ], $faqs)];
    }

    public static function service(array $svc, string $area = 'Dubai'): array
    {
        return [
            '@type' => 'Service',
            '@id' => url($svc['path'] . '#service'),
            'name' => $svc['name'],
            'serviceType' => $svc['name'],
            'description' => $svc['description'],
            'provider' => ['@id' => url('/#business')],
            'areaServed' => ['@type' => 'City', 'name' => $area],
            'url' => url($svc['path']),
        ];
    }

    public static function article(array $post): array
    {
        return [
            '@type' => 'Article',
            'headline' => $post['title'],
            'description' => $post['excerpt'],
            'datePublished' => $post['published_at'],
            'dateModified' => $post['updated_at'] ?: $post['published_at'],
            'author' => ['@id' => url('/#business')],
            'publisher' => ['@id' => url('/#business')],
            'mainEntityOfPage' => url('/knowledge-centre/' . $post['slug']),
            'image' => image_url($post['image'] ?: 'pergola-louvered-villa'),
        ];
    }

    /** JSON-LD script tag for a list of graph nodes (nulls removed). */
    public static function jsonld(array $nodes): string
    {
        $graph = array_values(array_filter(array_merge([self::business(), self::website()], $nodes)));
        $json = json_encode(['@context' => 'https://schema.org', '@graph' => $graph],
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
        return '<script type="application/ld+json">' . $json . '</script>';
    }
}
