<?php
// Usage: php scripts/make-password.php 'a-long-unique-password'
// Paste the printed hash into app/config/config.php → admin.password_hash
if ($argc < 2 || strlen($argv[1]) < 12) {
    fwrite(STDERR, "Usage: php scripts/make-password.php 'password-of-at-least-12-characters'\n");
    exit(1);
}
echo password_hash($argv[1], PASSWORD_DEFAULT), PHP_EOL;
