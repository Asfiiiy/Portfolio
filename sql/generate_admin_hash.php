<?php
/**
 * ONE-TIME UTILITY — run on your server after PHP is available, then DELETE this file.
 *
 * Usage (browser):
 *   https://yoursite.com/sql/generate_admin_hash.php?password=YourNewPassword
 *
 * Usage (CLI on server):
 *   php sql/generate_admin_hash.php YourNewPassword
 *
 * Copy the hash into phpMyAdmin:
 *   UPDATE admins SET password_hash = 'PASTE_HASH_HERE' WHERE username = 'admin';
 */

declare(strict_types=1);

header('Content-Type: text/plain; charset=utf-8');

$password = $argv[1] ?? ($_GET['password'] ?? $_GET['p'] ?? '');

if ($password === '') {
    echo "Usage: ?password=YourNewPassword\n";
    echo "Or CLI: php generate_admin_hash.php YourNewPassword\n";
    exit(1);
}

echo password_hash($password, PASSWORD_DEFAULT) . "\n";
