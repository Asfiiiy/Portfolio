<?php
/**
 * Admin authentication and CSRF protection.
 */

declare(strict_types=1);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

/**
 * Start a secure session only if one is not already active.
 */
function startSession()
{
    ensureSession();
}

/**
 * Site root URL (parent of /admin), without trailing slash.
 */
function siteRootUrl(): string
{
    if (defined('SITE_URL') && SITE_URL !== '') {
        return rtrim(SITE_URL, '/');
    }

    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443);
    $scheme = $https ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $script = $_SERVER['SCRIPT_NAME'] ?? '';
    $dir = str_replace('\\', '/', dirname($script));

    $adminIncludesSuffix = '/admin/includes';
    $adminSuffix = '/admin';
    if (strlen($dir) >= strlen($adminIncludesSuffix)
        && substr($dir, -strlen($adminIncludesSuffix)) === $adminIncludesSuffix) {
        $dir = dirname(dirname($dir));
    } elseif (strlen($dir) >= strlen($adminSuffix)
        && substr($dir, -strlen($adminSuffix)) === $adminSuffix) {
        $dir = dirname($dir);
    }

    $dir = $dir === '/' ? '' : rtrim($dir, '/');

    return $scheme . '://' . $host . $dir;
}

/**
 * Build an absolute URL to an admin page.
 */
function adminUrl(string $page = ''): string
{
    return siteRootUrl() . '/admin/' . ltrim($page, '/');
}

/**
 * Attempt to log in with username and password.
 */
function login(string $username, string $password): bool
{
    startSession();

    $username = trim($username);
    if ($username === '' || $password === '') {
        return false;
    }

    $admin = dbFetchOne(
        'SELECT id, username, password_hash FROM admins WHERE username = :username LIMIT 1',
        ['username' => $username]
    );

    if ($admin === null || !password_verify($password, $admin['password_hash'])) {
        return false;
    }

    session_regenerate_id(true);

    $_SESSION['admin_id'] = (int) $admin['id'];
    $_SESSION['admin_username'] = (string) $admin['username'];

    return true;
}

/**
 * Log out and destroy the session.
 */
function logout()
{
    startSession();

    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            (bool) $params['secure'],
            (bool) $params['httponly']
        );
    }

    session_destroy();
}

/**
 * Whether an admin is logged in.
 */
function isLoggedIn(): bool
{
    startSession();

    return isset($_SESSION['admin_id']) && (int) $_SESSION['admin_id'] > 0;
}

/**
 * Require login or redirect to the admin login page.
 */
function requireLogin()
{
    if (!isLoggedIn()) {
        redirect(adminUrl('login.php'));
    }
}

/**
 * Logged-in admin id, or null.
 */
function adminId()
{
    startSession();

    return isset($_SESSION['admin_id']) ? (int) $_SESSION['admin_id'] : null;
}

/**
 * Logged-in admin username, or null.
 */
function adminUsername()
{
    startSession();

    return isset($_SESSION['admin_username']) ? (string) $_SESSION['admin_username'] : null;
}

/**
 * Generate or return the CSRF token for the current session.
 */
function csrfToken(): string
{
    startSession();

    if (empty($_SESSION['_csrf_token']) || !is_string($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_csrf_token'];
}

/**
 * Validate a CSRF token from POST (or an explicit value).
 */
function csrfCheck($token = null)
{
    startSession();

    if ($token === null) {
        $token = $_POST['_csrf'] ?? $_POST['csrf_token'] ?? '';
    }

    if (!is_string($token) || $token === '') {
        return false;
    }

    if (empty($_SESSION['_csrf_token']) || !is_string($_SESSION['_csrf_token'])) {
        return false;
    }

    return hash_equals($_SESSION['_csrf_token'], $token);
}

/**
 * Output a hidden CSRF input field for forms.
 */
function csrfField(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrfToken()) . '">';
}
