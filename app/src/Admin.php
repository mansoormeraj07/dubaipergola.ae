<?php
declare(strict_types=1);

/**
 * Small admin CMS: enquiries (leads), projects, Knowledge Centre articles and image uploads.
 * Services and locations are edited in app/content/*.php and deployed through GitHub.
 */
final class Admin
{
    private static string $base;

    public static function dispatch(string $path, string $method): void
    {
        self::$base = rtrim((string) config('admin.path'), '/');
        header('X-Robots-Tag: noindex, nofollow');
        header('Cache-Control: no-store');
        Security::startSession();

        if ($path === '/login') {
            self::login($method);
            return;
        }
        if (!Security::isAdmin()) {
            redirect(self::$base . '/login');
        }
        if ($method === 'POST' && !Security::checkCsrf()) {
            http_response_code(419);
            exit('Session expired. Go back and try again.');
        }

        match (true) {
            $path === '/' => self::dashboard(),
            $path === '/logout' => self::logout(),
            $path === '/leads' => self::leads($method),
            $path === '/leads.csv' => self::leadsCsv(),
            $path === '/projects' => self::projects(),
            (bool) preg_match('#^/projects/(new|\d+)$#', $path, $m) => self::projectEdit($m[1], $method),
            $path === '/posts' => self::posts(),
            (bool) preg_match('#^/posts/(new|\d+)$#', $path, $m) => self::postEdit($m[1], $method),
            $path === '/media' => self::media($method),
            default => self::page('Not found', '<p>Page not found.</p>'),
        };
    }

    private static function login(string $method): void
    {
        $error = '';
        if ($method === 'POST') {
            if (!Security::checkCsrf()) {
                $error = 'Session expired, try again.';
            } elseif (!Security::rateLimit('admin-login', 8, 900)) {
                $error = 'Too many attempts. Try again in 15 minutes.';
            } elseif (Security::login((string) ($_POST['username'] ?? ''), (string) ($_POST['password'] ?? ''))) {
                log_line('admin.log', 'Login OK');
                redirect(self::$base . '/');
            } else {
                log_line('admin.log', 'Login failed');
                $error = config('admin.password_hash') ? 'Wrong username or password.' : 'Admin password is not set. Run scripts/make-password.php and add the hash to app/config/config.php.';
            }
        }
        $html = '<form method="post" class="a-card a-login">' . Security::csrfField()
            . ($error ? '<p class="a-err">' . e($error) . '</p>' : '')
            . '<label>Username<input name="username" autocomplete="username" required></label>'
            . '<label>Password<input name="password" type="password" autocomplete="current-password" required></label>'
            . '<button class="a-btn">Sign in</button></form>';
        self::page('Sign in', $html, false);
    }

    private static function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        redirect(self::$base . '/login');
    }

    private static function dashboard(): void
    {
        $new = (int) DB::one("SELECT COUNT(*) c FROM leads WHERE status = 'new'")['c'];
        $total = (int) DB::one('SELECT COUNT(*) c FROM leads')['c'];
        $week = (int) DB::one('SELECT COUNT(*) c FROM leads WHERE created_at >= ?', [date('Y-m-d', strtotime('-7 days'))])['c'];
        $projects = (int) DB::one('SELECT COUNT(*) c FROM projects')['c'];
        $posts = (int) DB::one('SELECT COUNT(*) c FROM posts')['c'];
        $html = '<div class="a-stats">'
            . self::stat('New enquiries', $new, '/leads') . self::stat('Last 7 days', $week, '/leads') . self::stat('All enquiries', $total, '/leads')
            . self::stat('Projects', $projects, '/projects') . self::stat('Articles', $posts, '/posts') . '</div>'
            . '<div class="a-card"><h2>Recent enquiries</h2>' . self::leadTable(DB::all('SELECT * FROM leads ORDER BY id DESC LIMIT 8'), false) . '</div>';
        self::page('Dashboard', $html);
    }

    private static function stat(string $label, int $n, string $href): string
    {
        return '<a class="a-stat" href="' . e(self::$base . $href) . '"><strong>' . $n . '</strong><span>' . e($label) . '</span></a>';
    }

    private static function leads(string $method): void
    {
        if ($method === 'POST') {
            $id = (int) ($_POST['id'] ?? 0);
            $status = (string) ($_POST['status'] ?? '');
            if (isset($_POST['delete'])) {
                DB::run('DELETE FROM leads WHERE id = ?', [$id]);
            } elseif (in_array($status, ['new', 'contacted', 'quoted', 'won', 'lost', 'spam'], true)) {
                DB::run('UPDATE leads SET status = ? WHERE id = ?', [$status, $id]);
            }
            redirect(self::$base . '/leads');
        }
        $filter = (string) ($_GET['status'] ?? '');
        $rows = $filter ? DB::all('SELECT * FROM leads WHERE status = ? ORDER BY id DESC', [$filter]) : DB::all('SELECT * FROM leads ORDER BY id DESC LIMIT 500');
        $tabs = '<p class="a-tabs"><a href="?">All</a>';
        foreach (['new', 'contacted', 'quoted', 'won', 'lost', 'spam'] as $s) {
            $tabs .= ' <a href="?status=' . $s . '"' . ($filter === $s ? ' class="on"' : '') . '>' . ucfirst($s) . '</a>';
        }
        $tabs .= ' · <a href="' . e(self::$base) . '/leads.csv">Export CSV</a></p>';
        self::page('Enquiries', $tabs . '<div class="a-card">' . self::leadTable($rows, true) . '</div>');
    }

    private static function leadTable(array $rows, bool $actions): string
    {
        if (!$rows) {
            return '<p>No enquiries yet.</p>';
        }
        $h = '<table class="a-table"><thead><tr><th>#</th><th>Date</th><th>Name</th><th>Contact</th><th>Area / service</th><th>Message</th><th>Status</th></tr></thead><tbody>';
        foreach ($rows as $r) {
            $wa = preg_replace('/\D/', '', (string) $r['phone']);
            $contact = ($r['phone'] ? '<a href="tel:' . e($r['phone']) . '">' . e($r['phone']) . '</a>' . ($wa ? ' · <a href="https://wa.me/' . e($wa) . '" target="_blank" rel="noopener">WA</a>' : '') . '<br>' : '')
                . ($r['email'] ? '<a href="mailto:' . e($r['email']) . '">' . e($r['email']) . '</a>' : '');
            $status = e($r['status']);
            if ($actions) {
                $status = '<form method="post">' . Security::csrfField() . '<input type="hidden" name="id" value="' . (int) $r['id'] . '"><select name="status" onchange="this.form.submit()">';
                foreach (['new', 'contacted', 'quoted', 'won', 'lost', 'spam'] as $s) {
                    $status .= '<option' . ($r['status'] === $s ? ' selected' : '') . '>' . $s . '</option>';
                }
                $status .= '</select> <button name="delete" value="1" class="a-link" onclick="return confirm(\'Delete this enquiry?\')">Delete</button></form>';
            }
            $h .= '<tr><td>' . (int) $r['id'] . '</td><td>' . e(substr((string) $r['created_at'], 0, 16)) . '<br><small>' . e($r['type']) . '</small></td><td>' . e($r['name'])
                . '</td><td>' . $contact . '</td><td>' . e($r['location']) . '<br><small>' . e($r['service']) . '</small></td><td class="a-msg">' . nl2br(e((string) $r['message']))
                . ($r['source_page'] ? '<br><small>From ' . e($r['source_page']) . ($r['utm'] ? ' · ' . e($r['utm']) : '') . '</small>' : '') . '</td><td>' . $status . '</td></tr>';
        }
        return $h . '</tbody></table>';
    }

    private static function leadsCsv(): void
    {
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="enquiries-' . date('Y-m-d') . '.csv"');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, ['id', 'date', 'type', 'name', 'phone', 'email', 'location', 'service', 'message', 'source_page', 'utm', 'status']);
        foreach (DB::all('SELECT * FROM leads ORDER BY id DESC') as $r) {
            // Prefix cells that spreadsheet apps could treat as formulas.
            $row = array_map(fn($v) => preg_match('/^[=+\-@]/', (string) $v) ? "'" . $v : $v,
                [$r['id'], $r['created_at'], $r['type'], $r['name'], $r['phone'], $r['email'], $r['location'], $r['service'], $r['message'], $r['source_page'], $r['utm'], $r['status']]);
            fputcsv($out, $row);
        }
        fclose($out);
    }

    private static function projects(): void
    {
        $rows = DB::all('SELECT * FROM projects ORDER BY sort, id');
        $h = '<p><a class="a-btn" href="' . e(self::$base) . '/projects/new">Add project</a></p><div class="a-card"><table class="a-table"><thead><tr><th>Title</th><th>Category</th><th>Location</th><th>Status</th><th></th></tr></thead><tbody>';
        foreach ($rows as $r) {
            $h .= '<tr><td>' . e($r['title']) . '</td><td>' . e($r['category']) . '</td><td>' . e($r['location']) . '</td><td>' . ($r['published'] ? 'Published' : 'Hidden') . ($r['featured'] ? ' · Featured' : '')
                . '</td><td><a href="' . e(self::$base) . '/projects/' . (int) $r['id'] . '">Edit</a> · <a href="/projects/' . e($r['slug']) . '" target="_blank">View</a></td></tr>';
        }
        self::page('Projects', $h . '</tbody></table></div>');
    }

    private static function projectEdit(string $id, string $method): void
    {
        $row = $id === 'new' ? ['title' => '', 'slug' => '', 'location' => '', 'year' => '', 'category' => 'Pergolas', 'service_slug' => '', 'summary' => '', 'body' => '', 'images' => '[]', 'featured' => 0, 'sort' => 0, 'published' => 1]
            : DB::one('SELECT * FROM projects WHERE id = ?', [(int) $id]);
        if (!$row) {
            self::page('Not found', '<p>Project not found.</p>');
            return;
        }
        $err = '';
        if ($method === 'POST') {
            if (isset($_POST['delete']) && $id !== 'new') {
                DB::run('DELETE FROM projects WHERE id = ?', [(int) $id]);
                redirect(self::$base . '/projects');
            }
            $images = array_values(array_filter(array_map('trim', explode("\n", (string) ($_POST['images'] ?? '')))));
            foreach (self::handleUploads('upload', (string) ($_POST['title'] ?? 'project')) as $k) {
                $images[] = $k;
            }
            $data = [
                'title' => trim((string) $_POST['title']), 'slug' => slugify((string) ($_POST['slug'] ?: $_POST['title'])),
                'location' => trim((string) $_POST['location']), 'year' => trim((string) $_POST['year']), 'category' => trim((string) $_POST['category']),
                'service_slug' => trim((string) $_POST['service_slug']), 'summary' => trim((string) $_POST['summary']), 'body' => trim((string) $_POST['body']),
                'images' => json_encode($images), 'featured' => isset($_POST['featured']) ? 1 : 0, 'sort' => (int) $_POST['sort'],
                'published' => isset($_POST['published']) ? 1 : 0, 'updated_at' => date('c'),
            ];
            if ($data['title'] === '') {
                $err = 'Title is required.';
            } else {
                try {
                    if ($id === 'new') {
                        $id = (string) DB::insert('projects', $data + ['created_at' => date('c')]);
                    } else {
                        DB::update('projects', (int) $id, $data);
                    }
                    flash('Saved.');
                    redirect(self::$base . '/projects/' . $id);
                } catch (PDOException $e) {
                    $err = 'Could not save. Is the slug already used?';
                }
            }
            $row = $data;
        }
        $svcOptions = '<option value="">None</option>';
        foreach (Content::services() as $s) {
            $svcOptions .= '<option value="' . e($s['slug']) . '"' . ($row['service_slug'] === $s['slug'] ? ' selected' : '') . '>' . e($s['name']) . '</option>';
        }
        $imgs = json_decode((string) $row['images'], true) ?: [];
        $thumbs = '';
        foreach ($imgs as $k) {
            $thumbs .= '<figure>' . picture($k, 'a-thumb', '120px') . '<figcaption>' . e($k) . '</figcaption></figure>';
        }
        $h = ($err ? '<p class="a-err">' . e($err) . '</p>' : '') . '<form method="post" enctype="multipart/form-data" class="a-card a-form">' . Security::csrfField()
            . self::input('title', 'Title', $row['title'], true) . self::input('slug', 'URL slug (leave empty to generate)', $row['slug'])
            . '<div class="a-row">' . self::input('location', 'Location (community / city)', $row['location']) . self::input('year', 'Year', $row['year']) . self::input('category', 'Category', $row['category']) . '</div>'
            . '<label>Related service<select name="service_slug">' . $svcOptions . '</select></label>'
            . self::textarea('summary', 'Summary (one sentence, used on cards and meta description)', (string) $row['summary'], 2)
            . self::textarea('body', 'Description (only facts you can stand behind; blank line = new paragraph)', (string) $row['body'], 8)
            . '<div class="a-thumbs">' . $thumbs . '</div>'
            . self::textarea('images', 'Image keys, one per line (first is the cover)', implode("\n", $imgs), 4)
            . '<label>Upload photos (JPG, PNG or WebP; converted to WebP automatically)<input type="file" name="upload[]" accept="image/jpeg,image/png,image/webp" multiple></label>'
            . '<div class="a-row">' . self::input('sort', 'Sort order', (string) $row['sort'])
            . '<label class="a-check"><input type="checkbox" name="featured"' . ($row['featured'] ? ' checked' : '') . '> Featured on home page</label>'
            . '<label class="a-check"><input type="checkbox" name="published"' . ($row['published'] ? ' checked' : '') . '> Published</label></div>'
            . '<p><button class="a-btn">Save project</button>' . ($id !== 'new' ? ' <button class="a-link" name="delete" value="1" onclick="return confirm(\'Delete this project?\')">Delete</button>' : '') . '</p></form>';
        self::page($id === 'new' ? 'New project' : 'Edit project', $h);
    }

    private static function posts(): void
    {
        $rows = DB::all('SELECT * FROM posts ORDER BY published_at DESC');
        $h = '<p><a class="a-btn" href="' . e(self::$base) . '/posts/new">Write article</a></p><div class="a-card"><table class="a-table"><thead><tr><th>Title</th><th>Category</th><th>Date</th><th>Status</th><th></th></tr></thead><tbody>';
        foreach ($rows as $r) {
            $h .= '<tr><td>' . e($r['title']) . '</td><td>' . e($r['category']) . '</td><td>' . e(substr((string) $r['published_at'], 0, 10)) . '</td><td>' . ($r['published'] ? 'Published' : 'Draft')
                . '</td><td><a href="' . e(self::$base) . '/posts/' . (int) $r['id'] . '">Edit</a> · <a href="/knowledge-centre/' . e($r['slug']) . '" target="_blank">View</a></td></tr>';
        }
        self::page('Knowledge Centre', $h . '</tbody></table></div>');
    }

    private static function postEdit(string $id, string $method): void
    {
        $row = $id === 'new' ? ['title' => '', 'slug' => '', 'excerpt' => '', 'body' => '', 'category' => 'Buying guides', 'image' => '', 'meta_title' => '', 'meta_description' => '', 'published' => 0, 'published_at' => date('Y-m-d')]
            : DB::one('SELECT * FROM posts WHERE id = ?', [(int) $id]);
        if (!$row) {
            self::page('Not found', '<p>Article not found.</p>');
            return;
        }
        $err = '';
        if ($method === 'POST') {
            if (isset($_POST['delete']) && $id !== 'new') {
                DB::run('DELETE FROM posts WHERE id = ?', [(int) $id]);
                redirect(self::$base . '/posts');
            }
            $image = trim((string) $_POST['image']);
            $up = self::handleUploads('upload', (string) ($_POST['title'] ?? 'article'));
            if ($up) {
                $image = $up[0];
            }
            $data = [
                'title' => trim((string) $_POST['title']), 'slug' => slugify((string) ($_POST['slug'] ?: $_POST['title'])),
                'excerpt' => trim((string) $_POST['excerpt']), 'body' => (string) $_POST['body'], 'category' => trim((string) $_POST['category']),
                'image' => $image, 'meta_title' => trim((string) $_POST['meta_title']), 'meta_description' => trim((string) $_POST['meta_description']),
                'published' => isset($_POST['published']) ? 1 : 0, 'published_at' => (string) ($_POST['published_at'] ?: date('Y-m-d')), 'updated_at' => date('Y-m-d'),
            ];
            if ($data['title'] === '') {
                $err = 'Title is required.';
            } else {
                try {
                    if ($id === 'new') {
                        $id = (string) DB::insert('posts', $data);
                    } else {
                        DB::update('posts', (int) $id, $data);
                    }
                    flash('Saved.');
                    redirect(self::$base . '/posts/' . $id);
                } catch (PDOException $e) {
                    $err = 'Could not save. Is the slug already used?';
                }
            }
            $row = $data;
        }
        $h = ($err ? '<p class="a-err">' . e($err) . '</p>' : '') . '<form method="post" enctype="multipart/form-data" class="a-card a-form">' . Security::csrfField()
            . self::input('title', 'Title', $row['title'], true) . self::input('slug', 'URL slug', $row['slug'])
            . '<div class="a-row">' . self::input('category', 'Category', $row['category']) . self::input('published_at', 'Publish date (YYYY-MM-DD)', (string) $row['published_at']) . '</div>'
            . self::textarea('excerpt', 'Excerpt (shown on cards; also the meta description if none is set)', (string) $row['excerpt'], 2)
            . self::textarea('body', 'Article (Markdown: ## Heading, - list, **bold**, [link](/url))', (string) $row['body'], 20)
            . '<div class="a-row">' . self::input('image', 'Cover image key', $row['image']) . '<label>Or upload a cover<input type="file" name="upload[]" accept="image/jpeg,image/png,image/webp"></label></div>'
            . '<div class="a-row">' . self::input('meta_title', 'SEO title (optional, ≤ 60 chars)', $row['meta_title']) . self::input('meta_description', 'SEO description (optional, ≤ 155 chars)', $row['meta_description']) . '</div>'
            . '<label class="a-check"><input type="checkbox" name="published"' . ($row['published'] ? ' checked' : '') . '> Published</label>'
            . '<p><button class="a-btn">Save article</button>' . ($id !== 'new' ? ' <button class="a-link" name="delete" value="1" onclick="return confirm(\'Delete this article?\')">Delete</button>' : '') . '</p></form>';
        self::page($id === 'new' ? 'New article' : 'Edit article', $h);
    }

    private static function media(string $method): void
    {
        $msg = '';
        if ($method === 'POST') {
            $keys = self::handleUploads('upload', (string) ($_POST['name'] ?? 'image'), (string) ($_POST['alt'] ?? ''));
            $msg = $keys ? 'Uploaded: ' . implode(', ', $keys) : 'No valid image uploaded.';
        }
        $items = '';
        foreach (DB::all('SELECT * FROM media ORDER BY id DESC LIMIT 200') as $m) {
            $items .= '<figure>' . picture($m['key_name'], 'a-thumb', '120px') . '<figcaption><code>' . e($m['key_name']) . '</code><br>' . e($m['alt']) . '</figcaption></figure>';
        }
        $h = ($msg ? '<p class="a-ok">' . e($msg) . '</p>' : '')
            . '<form method="post" enctype="multipart/form-data" class="a-card a-form">' . Security::csrfField()
            . '<div class="a-row">' . self::input('name', 'Descriptive file name, e.g. louvered pergola dubai hills villa', '') . self::input('alt', 'Alt text (describe what the photo shows)', '') . '</div>'
            . '<label>Photos<input type="file" name="upload[]" accept="image/jpeg,image/png,image/webp" multiple required></label><p><button class="a-btn">Upload</button></p></form>'
            . '<div class="a-card"><h2>Uploaded images</h2><p class="a-help">Use the key (e.g. <code>louvered-pergola-dubai-hills-1</code>) in a project or article.</p><div class="a-thumbs">' . $items . '</div></div>';
        self::page('Media', $h);
    }

    /** Validate, resize and convert uploads to WebP (1600 + 800 px). Returns the new image keys. */
    private static function handleUploads(string $field, string $name, string $alt = ''): array
    {
        if (empty($_FILES[$field]['tmp_name']) || !function_exists('imagewebp')) {
            return [];
        }
        $keys = [];
        foreach ((array) $_FILES[$field]['tmp_name'] as $i => $tmp) {
            if (!$tmp || !is_uploaded_file($tmp) || $_FILES[$field]['size'][$i] > 20 * 1048576) {
                continue;
            }
            $info = @getimagesize($tmp);
            $src = match ($info['mime'] ?? '') {
                'image/jpeg' => @imagecreatefromjpeg($tmp),
                'image/png' => @imagecreatefrompng($tmp),
                'image/webp' => @imagecreatefromwebp($tmp),
                default => false,
            };
            if (!$src) {
                continue;
            }
            if (($info['mime'] ?? '') === 'image/jpeg' && function_exists('exif_read_data')) {
                $o = (int) (@exif_read_data($tmp)['Orientation'] ?? 1);
                $src = match ($o) { 3 => imagerotate($src, 180, 0), 6 => imagerotate($src, -90, 0), 8 => imagerotate($src, 90, 0), default => $src };
            }
            $base = slugify($name);
            $key = $base;
            $n = 1;
            while (is_file(PUBLIC_DIR . "/assets/img/uploads/$key-800.webp") || DB::one('SELECT id FROM media WHERE key_name = ?', [$key])) {
                $key = $base . '-' . (++$n);
            }
            foreach ([1600, 800] as $w) {
                $sw = imagesx($src);
                $sh = imagesy($src);
                $tw = min($w, $sw);
                $th = (int) round($sh * $tw / $sw);
                $dst = imagecreatetruecolor($tw, $th);
                imagecopyresampled($dst, $src, 0, 0, 0, 0, $tw, $th, $sw, $sh);
                imagewebp($dst, PUBLIC_DIR . "/assets/img/uploads/$key-$w.webp", 80);
                imagedestroy($dst);
            }
            imagedestroy($src);
            DB::insert('media', ['key_name' => $key, 'alt' => $alt ?: ucfirst(str_replace('-', ' ', $base)), 'created_at' => date('c')]);
            $keys[] = $key;
        }
        return $keys;
    }

    private static function input(string $name, string $label, ?string $value, bool $required = false): string
    {
        return '<label>' . e($label) . '<input name="' . e($name) . '" value="' . e((string) $value) . '"' . ($required ? ' required' : '') . '></label>';
    }

    private static function textarea(string $name, string $label, string $value, int $rows): string
    {
        return '<label>' . e($label) . '<textarea name="' . e($name) . '" rows="' . $rows . '">' . e($value) . '</textarea></label>';
    }

    private static function page(string $title, string $body, bool $nav = true): void
    {
        $b = e(self::$base);
        $flash = flash();
        echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>' . e($title) . ' · Admin · Dubai Pergola</title>'
            . '<link rel="stylesheet" href="' . asset('css/admin.css') . '"></head><body>'
            . ($nav ? '<header class="a-head"><strong>Dubai Pergola · Admin</strong><nav><a href="' . $b . '/">Dashboard</a><a href="' . $b . '/leads">Enquiries</a><a href="' . $b . '/projects">Projects</a><a href="' . $b . '/posts">Articles</a><a href="' . $b . '/media">Media</a><a href="/" target="_blank">View site</a><a href="' . $b . '/logout">Sign out</a></nav></header>' : '')
            . '<main class="a-main"><h1>' . e($title) . '</h1>' . ($flash ? '<p class="a-ok">' . e($flash) . '</p>' : '') . $body . '</main></body></html>';
    }
}
