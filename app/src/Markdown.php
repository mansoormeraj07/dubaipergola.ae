<?php
declare(strict_types=1);

/** Tiny, safe Markdown subset renderer for articles: ## / ### headings, paragraphs, - lists, **bold**, *em*, [text](url). */
final class Markdown
{
    public static function render(string $md): string
    {
        $html = '';
        $list = false;
        $para = [];
        $flush = function () use (&$para, &$html) {
            if ($para) {
                $html .= '<p>' . self::inline(implode(' ', $para)) . "</p>\n";
                $para = [];
            }
        };
        foreach (preg_split('/\R/', $md) as $line) {
            $t = trim($line);
            if (preg_match('/^(-|\*)\s+(.*)$/', $t, $m)) {
                $flush();
                if (!$list) {
                    $html .= "<ul>\n";
                    $list = true;
                }
                $html .= '<li>' . self::inline($m[2]) . "</li>\n";
                continue;
            }
            if ($list) {
                $html .= "</ul>\n";
                $list = false;
            }
            if ($t === '') {
                $flush();
            } elseif (preg_match('/^(#{2,3})\s+(.*)$/', $t, $m)) {
                $flush();
                $lvl = strlen($m[1]);
                $id = slugify($m[2]);
                $html .= "<h$lvl id=\"$id\">" . self::inline($m[2]) . "</h$lvl>\n";
            } else {
                $para[] = $t;
            }
        }
        $flush();
        if ($list) {
            $html .= "</ul>\n";
        }
        return $html;
    }

    /** Headings for a table of contents. */
    public static function toc(string $md): array
    {
        preg_match_all('/^##\s+(.*)$/m', $md, $m);
        return array_map(fn($h) => ['id' => slugify($h), 'text' => $h], $m[1]);
    }

    private static function inline(string $s): string
    {
        $s = e($s);
        $s = preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $s);
        $s = preg_replace('/(?<!\*)\*(?!\*)(.+?)\*/', '<em>$1</em>', $s);
        return preg_replace_callback('/\[([^\]]+)\]\(([^)\s]+)\)/', function ($m) {
            $href = html_entity_decode($m[2]);
            if (!preg_match('#^(/|https?://|mailto:|tel:)#', $href)) {
                return $m[1];
            }
            $ext = preg_match('#^https?://#', $href) && !str_starts_with($href, (string) config('base_url'));
            return '<a href="' . e($href) . '"' . ($ext ? ' rel="noopener" target="_blank"' : '') . '>' . $m[1] . '</a>';
        }, $s);
    }
}
