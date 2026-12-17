<?php
declare(strict_types=1);

final class Content
{
    /** Drafts are visible only in development or to a logged-in admin (for preview), never in nav or sitemap. */
    public static function showDrafts(): bool
    {
        return config('env') !== 'production' || (session_status() === PHP_SESSION_ACTIVE && !empty($_SESSION['admin']));
    }

    private static function allServices(): array
    {
        static $all;
        if ($all === null) {
            $extras = require APP_DIR . '/content/service-extras.php';
            $all = array_map(function ($s) use ($extras) {
                $s['path'] ??= '/pergolas/' . $s['slug'];
                $s['draft'] = !empty($s['draft']);
                $x = $extras[$s['slug']] ?? [];
                $s['sections'] = array_merge($s['sections'] ?? [], $x['sections'] ?? []);
                $s['faqs'] = array_merge($s['faqs'] ?? [], $x['faqs'] ?? []);
                $s['best_for'] = $x['best_for'] ?? [];
                $s['not_for'] = $x['not_for'] ?? [];
                $s['related'] = array_values(array_filter($s['related'] ?? [], fn($r) => $r !== $s['slug']));
                return $s;
            }, require APP_DIR . '/content/services.php');
        }
        return $all;
    }

    /** Published services (optionally one group). */
    public static function services(?string $group = null): array
    {
        return array_values(array_filter(self::allServices(),
            fn($s) => !$s['draft'] && (!$group || $s['group'] === $group)));
    }

    public static function service(string $slug): ?array
    {
        foreach (self::allServices() as $s) {
            if ($s['slug'] === $slug && (!$s['draft'] || self::showDrafts())) {
                return $s;
            }
        }
        return null;
    }

    public static function serviceByPath(string $path): ?array
    {
        foreach (self::allServices() as $s) {
            if ($s['path'] === $path && (!$s['draft'] || self::showDrafts())) {
                return $s;
            }
        }
        return null;
    }

    /** Path for a service slug, or null when unknown / draft. */
    public static function servicePath(string $slug): ?string
    {
        $s = self::service($slug);
        return $s && !$s['draft'] ? $s['path'] : null;
    }

    private static function allLocations(): array
    {
        static $all;
        if ($all === null) {
            $all = array_map(function ($l) {
                $l['path'] = '/locations/' . $l['slug'];
                $l['draft'] = !empty($l['draft']);
                $l['kind'] ??= 'emirate';
                $l['faqs'] ??= [];
                $l['projects'] ??= [];
                return $l;
            }, require APP_DIR . '/content/locations.php');
        }
        return $all;
    }

    /** Published location pages; $kind is 'emirate' or 'community' (Dubai communities), null for all. */
    public static function locations(?string $kind = null): array
    {
        return array_values(array_filter(self::allLocations(), fn($l) => !$l['draft'] && (!$kind || $l['kind'] === $kind)));
    }

    public static function locationByPath(string $path): ?array
    {
        foreach (self::allLocations() as $l) {
            if ($l['path'] === $path && (!$l['draft'] || self::showDrafts())) {
                return $l;
            }
        }
        return null;
    }

    public static function groups(): array
    {
        return [
            'systems' => ['Pergola systems', 'Roof types engineered in aluminium'],
            'applications' => ['Pergolas by space', 'Designed for where you live and work'],
            'services' => ['Design, installation & care', 'From first sketch to years of use'],
            'outdoor' => ['Outdoor shading', 'Shade around the pergola'],
        ];
    }

    private static function hydrateProject(array $p): array
    {
        $p['images'] = json_decode((string) $p['images'], true) ?: [];
        return $p;
    }

    public static function projects(?string $category = null, bool $featuredOnly = false): array
    {
        $sql = 'SELECT * FROM projects WHERE published = 1';
        $args = [];
        if ($category) {
            $sql .= ' AND category = ?';
            $args[] = $category;
        }
        if ($featuredOnly) {
            $sql .= ' AND featured = 1';
        }
        return array_map([self::class, 'hydrateProject'], DB::all($sql . ' ORDER BY sort, id', $args));
    }

    public static function project(string $slug): ?array
    {
        $p = DB::one('SELECT * FROM projects WHERE slug = ? AND published = 1', [$slug]);
        return $p ? self::hydrateProject($p) : null;
    }

    public static function projectsBySlugs(array $slugs): array
    {
        return array_values(array_filter(array_map([self::class, 'project'], $slugs)));
    }

    public static function projectCategories(): array
    {
        return array_column(DB::all('SELECT DISTINCT category FROM projects WHERE published = 1 ORDER BY category'), 'category');
    }

    public static function posts(int $limit = 100): array
    {
        return DB::all('SELECT * FROM posts WHERE published = 1 AND published_at <= ? ORDER BY published_at DESC, id DESC LIMIT ' . (int) $limit, [date('Y-m-d H:i:s')]);
    }

    /** Published articles whose body links to $path, newest first: used to link guides back from service pages. */
    public static function postsLinkingTo(string $path, int $limit = 3): array
    {
        $out = [];
        foreach (self::posts() as $p) {
            if (str_contains((string) $p['body'], '](' . $path . ')')) {
                $out[] = $p;
                if (count($out) >= $limit) {
                    break;
                }
            }
        }
        return $out;
    }

    public static function post(string $slug): ?array
    {
        return DB::one('SELECT * FROM posts WHERE slug = ? AND published = 1', [$slug]);
    }
}
