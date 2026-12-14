<?php
declare(strict_types=1);

final class DB
{
    private static ?PDO $pdo = null;

    public static function pdo(): PDO
    {
        if (self::$pdo) {
            return self::$pdo;
        }
        $c = config('db');
        if (($c['driver'] ?? 'sqlite') === 'mysql') {
            $dsn = "mysql:host={$c['host']};dbname={$c['name']};charset={$c['charset']}";
            self::$pdo = new PDO($dsn, $c['user'], $c['pass']);
        } else {
            $path = $c['sqlite'];
            if (!is_dir(dirname($path))) {
                mkdir(dirname($path), 0750, true);
            }
            self::$pdo = new PDO('sqlite:' . $path);
            self::$pdo->exec('PRAGMA journal_mode = WAL; PRAGMA foreign_keys = ON;');
        }
        self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        self::$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        self::migrate();
        return self::$pdo;
    }

    public static function all(string $sql, array $p = []): array
    {
        $st = self::pdo()->prepare($sql);
        $st->execute($p);
        return $st->fetchAll();
    }

    public static function one(string $sql, array $p = []): ?array
    {
        $st = self::pdo()->prepare($sql);
        $st->execute($p);
        $r = $st->fetch();
        return $r === false ? null : $r;
    }

    public static function run(string $sql, array $p = []): int
    {
        $st = self::pdo()->prepare($sql);
        $st->execute($p);
        return $st->rowCount();
    }

    public static function insert(string $table, array $data): int
    {
        $cols = array_keys($data);
        $sql = "INSERT INTO $table (" . implode(',', $cols) . ') VALUES (' . implode(',', array_fill(0, count($cols), '?')) . ')';
        self::run($sql, array_values($data));
        return (int) self::pdo()->lastInsertId();
    }

    public static function update(string $table, int $id, array $data): void
    {
        $set = implode(',', array_map(fn($c) => "$c = ?", array_keys($data)));
        self::run("UPDATE $table SET $set WHERE id = ?", [...array_values($data), $id]);
    }

    private static function migrate(): void
    {
        $pdo = self::$pdo;
        $mysql = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql';
        $pk = $mysql ? 'INT AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
        $text = $mysql ? 'MEDIUMTEXT' : 'TEXT';
        $str = $mysql ? 'VARCHAR(255)' : 'TEXT';

        $pdo->exec("CREATE TABLE IF NOT EXISTS projects (
            id $pk, slug $str UNIQUE NOT NULL, title $str NOT NULL, location $str DEFAULT '', year $str DEFAULT '',
            category $str DEFAULT '', service_slug $str DEFAULT '', summary $text, body $text,
            images $text, featured INTEGER DEFAULT 0, sort INTEGER DEFAULT 0, published INTEGER DEFAULT 1,
            created_at $str, updated_at $str)");
        $pdo->exec("CREATE TABLE IF NOT EXISTS posts (
            id $pk, slug $str UNIQUE NOT NULL, title $str NOT NULL, excerpt $text, body $text, category $str DEFAULT '',
            image $str DEFAULT '', meta_title $str DEFAULT '', meta_description $str DEFAULT '',
            published INTEGER DEFAULT 1, published_at $str, updated_at $str)");
        $pdo->exec("CREATE TABLE IF NOT EXISTS leads (
            id $pk, type $str, name $str, phone $str, email $str, location $str, service $str, message $text,
            source_page $str, utm $text, ip_hash $str, status $str DEFAULT 'new', created_at $str)");
        $pdo->exec("CREATE TABLE IF NOT EXISTS rate_limits (k $str PRIMARY KEY, hits INTEGER, window_start INTEGER)");
        $pdo->exec("CREATE TABLE IF NOT EXISTS media (id $pk, key_name $str UNIQUE, alt $str, created_at $str)");

        // First run: seed projects and posts from content files.
        if ((int) $pdo->query('SELECT COUNT(*) FROM projects')->fetchColumn() === 0) {
            $now = date('c');
            foreach (require APP_DIR . '/content/projects.php' as $i => $p) {
                $p['images'] = json_encode($p['images']);
                self::insert('projects', $p + ['sort' => $i, 'created_at' => $now, 'updated_at' => $now]);
            }
        }
        // Articles: every slug in content/posts.php is seeded once, so articles added to the
        // file after launch reach the live database. A seeded slug is never re-added, so an
        // article deleted in admin stays deleted.
        $pdo->exec("CREATE TABLE IF NOT EXISTS seeded_posts (slug $str PRIMARY KEY, seeded_at $str)");
        $seeded = array_flip(array_column(self::all('SELECT slug FROM seeded_posts'), 'slug'));
        foreach (require APP_DIR . '/content/posts.php' as $p) {
            if (isset($seeded[$p['slug']])) {
                continue;
            }
            if (!self::one('SELECT id FROM posts WHERE slug = ?', [$p['slug']])) {
                self::insert('posts', $p + ['updated_at' => $p['published_at']]);
            }
            self::insert('seeded_posts', ['slug' => $p['slug'], 'seeded_at' => date('c')]);
        }
    }
}
