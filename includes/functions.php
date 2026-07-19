<?php
/**
 * Shared helper functions for the public site and admin panel.
 */

declare(strict_types=1);

/** Max upload size for images (3 MB). */
define('UPLOAD_MAX_BYTES', 3 * 1024 * 1024);

/** Allowed image MIME types => file extension */
const UPLOAD_IMAGE_MIMES = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
    'image/gif'  => 'gif',
];

/**
 * Escape output for safe use inside HTML.
 */
function e($value = null): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Build a URL-friendly slug from a string.
 */
function slugify(string $text): string
{
    $text = trim($text);
    if ($text === '') {
        return '';
    }

    if (function_exists('transliterator_transliterate')) {
        $text = transliterator_transliterate('Any-Latin; Latin-ASCII; Lower()', $text);
    } else {
        $text = strtolower($text);
    }

    $text = preg_replace('/[^a-z0-9]+/i', '-', $text) ?? '';
    $text = trim($text, '-');

    return strtolower($text);
}

/**
 * Redirect to a path or absolute URL and stop execution.
 */
function redirect(string $url, $statusCode = 302)
{
    if (!preg_match('#^https?://#i', $url)) {
        $base = rtrim(SITE_URL !== '' ? SITE_URL : detectBaseUrl(), '/');
        $url = $base . '/' . ltrim($url, '/');
    }

    header('Location: ' . $url, true, $statusCode);
    exit;
}

/**
 * Detect site base URL from the current request (fallback when SITE_URL is empty).
 */
function detectBaseUrl(): string
{
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443);

    $scheme = $https ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $script = $_SERVER['SCRIPT_NAME'] ?? '';
    $dir = str_replace('\\', '/', dirname($script));
    $dir = $dir === '/' ? '' : rtrim($dir, '/');

    return $scheme . '://' . $host . $dir;
}

// ─── Session flash messages ───────────────────────────────────────────────────

function ensureSession()
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    if (session_status() !== PHP_SESSION_NONE) {
        return;
    }

    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443);

    session_set_cookie_params(0, '/', '', $secure, true);
    session_start();
}

/**
 * Store a one-time flash message (success|error).
 */
function setFlash(string $message, $type = 'success')
{
    ensureSession();
    $_SESSION['_flash'] = [
        'message' => $message,
        'type'    => in_array($type, ['success', 'error'], true) ? $type : 'success',
    ];
}

/**
 * Retrieve and clear the flash message, or null if none.
 *
 * @return array{message: string, type: string}|null
 */
function getFlash()
{
    ensureSession();

    if (empty($_SESSION['_flash']) || !is_array($_SESSION['_flash'])) {
        return null;
    }

    $flash = $_SESSION['_flash'];
    unset($_SESSION['_flash']);

    return [
        'message' => (string) ($flash['message'] ?? ''),
        'type'    => (string) ($flash['type'] ?? 'success'),
    ];
}

// ─── Public CSRF (contact form — no admin login required) ─────────────────────

function publicCsrfToken()
{
    ensureSession();

    if (empty($_SESSION['_public_csrf']) || !is_string($_SESSION['_public_csrf'])) {
        $_SESSION['_public_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_public_csrf'];
}

function publicCsrfCheck($token = null)
{
    ensureSession();

    if ($token === null) {
        $token = isset($_POST['_public_csrf']) ? (string) $_POST['_public_csrf'] : '';
    }

    if (!is_string($token) || $token === '') {
        return false;
    }

    if (empty($_SESSION['_public_csrf']) || !is_string($_SESSION['_public_csrf'])) {
        return false;
    }

    return hash_equals($_SESSION['_public_csrf'], $token);
}

function publicCsrfField()
{
    return '<input type="hidden" name="_public_csrf" value="' . e(publicCsrfToken()) . '">';
}

/**
 * Process contact form POST (redirects and exits on submit).
 *
 * @param string $returnPath Path to redirect back to, e.g. contact.php or index.php#contact
 */
function handleContactFormSubmission($returnPath = 'contact.php')
{
    if (!isset($_SERVER['REQUEST_METHOD']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
        return;
    }

    if (!isset($_POST['contact_form']) || $_POST['contact_form'] !== '1') {
        return;
    }

    if (isset($_POST['contact_return']) && trim((string) $_POST['contact_return']) !== '') {
        $returnPath = trim((string) $_POST['contact_return']);
    }

    ensureSession();

    if (!publicCsrfCheck()) {
        setFlash('Your session expired. Please try again.', 'error');
        redirect($returnPath);
    }

    $honeypot = isset($_POST['website']) ? trim((string) $_POST['website']) : '';
    if ($honeypot !== '') {
        redirect($returnPath);
    }

    $name = isset($_POST['name']) ? trim((string) $_POST['name']) : '';
    $email = isset($_POST['email']) ? trim((string) $_POST['email']) : '';
    $body = isset($_POST['message']) ? trim((string) $_POST['message']) : '';

    if ($name === '') {
        setFlash('Please enter your name.', 'error');
        redirect($returnPath);
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        setFlash('Please enter a valid email address.', 'error');
        redirect($returnPath);
    }

    if ($body === '') {
        setFlash('Please enter your message.', 'error');
        redirect($returnPath);
    }

    if (function_exists('mb_substr')) {
        $name = mb_substr($name, 0, 128);
        $email = mb_substr($email, 0, 255);
        $body = mb_substr($body, 0, 10000);
    } else {
        $name = substr($name, 0, 128);
        $email = substr($email, 0, 255);
        $body = substr($body, 0, 10000);
    }

    dbExecute(
        'INSERT INTO messages (name, email, body, is_read, created_at) VALUES (:name, :email, :body, 0, NOW())',
        [
            'name'  => $name,
            'email' => $email,
            'body'  => $body,
        ]
    );

    setFlash('Thank you! Your message has been sent successfully.', 'success');
    redirect($returnPath);
}

/**
 * Build blog listing URL with optional category and page.
 */
function blogPageUrl($page = 1, $category = '')
{
    $params = [];
    $category = trim((string) $category);
    if ($category !== '') {
        $params['category'] = $category;
    }
    if ((int) $page > 1) {
        $params['page'] = (int) $page;
    }

    if ($params === []) {
        return 'blog.php';
    }

    return 'blog.php?' . http_build_query($params);
}

// ─── Image uploads ────────────────────────────────────────────────────────────

/**
 * Absolute path to the uploads directory.
 */
function uploadsDir(): string
{
    return dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads';
}

/**
 * Relative path stored in the database for an uploaded file.
 */
function uploadsRelativePath(string $filename): string
{
    return 'uploads/' . basename($filename);
}

/**
 * Public URL path from the site root for a stored image path.
 */
function publicAssetPath(string $storedPath): string
{
    $storedPath = ltrim(str_replace('\\', '/', $storedPath), '/');
    return $storedPath === '' ? '' : $storedPath;
}

/**
 * Admin-relative URL for previewing a project/image path.
 */
function adminAssetUrl(string $storedPath): string
{
    $path = publicAssetPath($storedPath);
    return $path === '' ? '' : '../' . $path;
}

/**
 * Detect MIME type of an image on disk (works without the fileinfo extension).
 *
 * @return string|null MIME type if recognized as an allowed image, else null.
 */
function detectUploadedImageMime(string $path)
{
    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo !== false) {
            $mime = finfo_file($finfo, $path);
            finfo_close($finfo);
            if (is_string($mime) && isset(UPLOAD_IMAGE_MIMES[$mime])) {
                return $mime;
            }
        }
    }

    if (function_exists('mime_content_type')) {
        $mime = mime_content_type($path);
        if (is_string($mime) && isset(UPLOAD_IMAGE_MIMES[$mime])) {
            return $mime;
        }
    }

    $info = @getimagesize($path);
    if ($info === false) {
        return null;
    }

    if (!empty($info['mime']) && is_string($info['mime']) && isset(UPLOAD_IMAGE_MIMES[$info['mime']])) {
        return $info['mime'];
    }

    $typeMap = [
        IMAGETYPE_JPEG => 'image/jpeg',
        IMAGETYPE_PNG  => 'image/png',
        IMAGETYPE_GIF  => 'image/gif',
    ];
    if (defined('IMAGETYPE_WEBP')) {
        $typeMap[IMAGETYPE_WEBP] = 'image/webp';
    }

    $imageType = $info[2] ?? null;
    if (is_int($imageType) && isset($typeMap[$imageType])) {
        return $typeMap[$imageType];
    }

    return null;
}

/**
 * Handle a single image upload from $_FILES.
 *
 * @return string|null Saved filename only (e.g. 1712345678_a1b2c3d4.jpg), or null if no file sent.
 * @throws RuntimeException On validation or move failure.
 */
/**
 * Process one element from $_FILES (single upload).
 *
 * @param array<string, mixed> $file
 * @return string|null Saved filename only, or null if no file sent.
 * @throws RuntimeException
 */
function uploadImageFromFileArray(array $file)
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ((int) $file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException(uploadErrorMessage((int) $file['error']));
    }

    if (!is_uploaded_file($file['tmp_name'] ?? '')) {
        throw new RuntimeException('Invalid upload.');
    }

    if (($file['size'] ?? 0) > UPLOAD_MAX_BYTES) {
        throw new RuntimeException('Image must be 3 MB or smaller.');
    }

    $mime = detectUploadedImageMime($file['tmp_name']);
    if ($mime === null) {
        throw new RuntimeException('Only JPG, PNG, WebP, and GIF images are allowed.');
    }

    $extension = UPLOAD_IMAGE_MIMES[$mime];
    $filename = time() . '_' . bin2hex(random_bytes(8)) . '.' . $extension;
    $destination = uploadsDir() . DIRECTORY_SEPARATOR . $filename;

    if (!is_dir(uploadsDir()) && !mkdir(uploadsDir(), 0755, true) && !is_dir(uploadsDir())) {
        throw new RuntimeException('Uploads directory could not be created.');
    }

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new RuntimeException('Failed to save uploaded image.');
    }

    return $filename;
}

function uploadImage(string $fileInputName)
{
    if (!isset($_FILES[$fileInputName]) || !is_array($_FILES[$fileInputName])) {
        return null;
    }

    return uploadImageFromFileArray($_FILES[$fileInputName]);
}

/**
 * Upload multiple images from a file input (name="gallery[]").
 *
 * @return string[] Relative paths (uploads/...) for each saved file.
 * @throws RuntimeException
 */
function uploadMultipleImages(string $fileInputName)
{
    $saved = [];

    if (!isset($_FILES[$fileInputName]) || !is_array($_FILES[$fileInputName]['name'])) {
        return $saved;
    }

    $names = $_FILES[$fileInputName]['name'];
    if (!is_array($names)) {
        $file = $_FILES[$fileInputName];
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $filename = uploadImageFromFileArray($file);
            if ($filename !== null) {
                $saved[] = uploadsRelativePath($filename);
            }
        }
        return $saved;
    }

    $count = count($names);
    for ($i = 0; $i < $count; $i++) {
        if (trim((string) $names[$i]) === '') {
            continue;
        }

        if ((int) ($_FILES[$fileInputName]['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            continue;
        }

        $file = [
            'name'     => $_FILES[$fileInputName]['name'][$i],
            'type'     => $_FILES[$fileInputName]['type'][$i],
            'tmp_name' => $_FILES[$fileInputName]['tmp_name'][$i],
            'error'    => $_FILES[$fileInputName]['error'][$i],
            'size'     => $_FILES[$fileInputName]['size'][$i],
        ];

        $filename = uploadImageFromFileArray($file);
        if ($filename !== null) {
            $saved[] = uploadsRelativePath($filename);
        }
    }

    return $saved;
}

/**
 * Delete an uploaded image by filename or relative path (uploads/... only).
 */
function deleteUploadedImage($filename = null)
{
    if ($filename === null || $filename === '') {
        return false;
    }

    $basename = basename(str_replace('\\', '/', $filename));
    if ($basename === '' || $basename === '.' || $basename === '..') {
        return false;
    }

    // Only remove files we manage under /uploads/
    $path = uploadsDir() . DIRECTORY_SEPARATOR . $basename;

    if (!is_file($path)) {
        return false;
    }

    $realUploads = realpath(uploadsDir());
    $realFile = realpath($path);

    if ($realUploads === false || $realFile === false || strpos($realFile, $realUploads) !== 0) {
        return false;
    }

    return unlink($realFile);
}

/**
 * Remove a stored project image if it lives in /uploads/.
 */
function deleteProjectImageFile($storedPath = null)
{
    if ($storedPath === null || $storedPath === '') {
        return false;
    }

    $normalized = str_replace('\\', '/', $storedPath);

    if (strpos($normalized, 'uploads/') !== 0) {
        return false;
    }

    return deleteUploadedImage(basename($normalized));
}

/**
 * @return array<string, string> slug => label
 */
function projectCategoryOptions(): array
{
    return [
        'ai'                 => 'AI',
        'automation'         => 'Automation',
        'machine-learning'   => 'Machine Learning',
        'web-development'    => 'Web Development',
        'ai-automation'      => 'AI Automation',
        'calligraphy'        => 'Calligraphy',
    ];
}

/**
 * Main portfolio category slugs and their public page URLs.
 *
 * @return array<string, string> slug => filename
 */
function portfolioCategoryPages(): array
{
    return [
        'ai-automation'    => 'ai-automation.php',
        'calligraphy'      => 'calligraphy.php',
        'web-development'  => 'web-development.php',
        'machine-learning' => 'machine-learning.php',
    ];
}

/**
 * Public URL for a project category page.
 */
function portfolioCategoryPageUrl(string $categorySlug): string
{
    $pages = portfolioCategoryPages();
    if (isset($pages[$categorySlug])) {
        return $pages[$categorySlug];
    }

    return 'portfolio.php?category=' . rawurlencode($categorySlug);
}

/**
 * Resolve a category slug from a slug or display label.
 */
function resolveProjectCategoryKey($value): string
{
    $value = trim((string) $value);
    if ($value === '') {
        return '';
    }

    $options = projectCategoryOptions();
    if (isset($options[$value])) {
        return $value;
    }

    foreach ($options as $slug => $label) {
        if (strcasecmp($label, $value) === 0) {
            return $slug;
        }
    }

    $slug = slugify($value);
    if ($slug !== '' && isset($options[$slug])) {
        return $slug;
    }

    return $value;
}

/**
 * Contact URL for a for-sale project (prefills message on homepage form).
 */
function portfolioContactBuyUrl(string $projectTitle): string
{
    $interest = 'Interested in: ' . $projectTitle;

    return 'contact.php?interest=' . rawurlencode($interest);
}

/**
 * Whether a project row is marked for sale.
 */
function projectIsForSale(array $project): bool
{
    return isset($project['is_for_sale']) && (int) $project['is_for_sale'] === 1;
}

function projectCategoryLabel(string $slug): string
{
    $options = projectCategoryOptions();
    return $options[$slug] ?? ucwords(str_replace('-', ' ', $slug));
}

/**
 * @return array<string, string> stored value => label
 */
function postCategoryOptions(): array
{
    return [
        'AI'                  => 'AI',
        'Automation'          => 'Automation',
        'Machine Learning'    => 'Machine Learning',
        'Web Development'     => 'Web Development',
    ];
}

function postCategoryLabel(string $category): string
{
    $options = postCategoryOptions();
    return $options[$category] ?? $category;
}

/**
 * Generate a unique slug for a blog post from its title.
 */
function uniquePostSlug(string $title, $excludePostId = null)
{
    $base = slugify($title);
    if ($base === '') {
        $base = 'post';
    }

    $slug = $base;
    $suffix = 2;

    while (postSlugExists($slug, $excludePostId)) {
        $slug = $base . '-' . $suffix;
        $suffix++;
    }

    return $slug;
}

function postSlugExists(string $slug, $excludePostId = null)
{
    if ($excludePostId !== null && $excludePostId > 0) {
        $row = dbFetchOne(
            'SELECT id FROM posts WHERE slug = :slug AND id != :id LIMIT 1',
            ['slug' => $slug, 'id' => $excludePostId]
        );
    } else {
        $row = dbFetchOne(
            'SELECT id FROM posts WHERE slug = :slug LIMIT 1',
            ['slug' => $slug]
        );
    }

    return $row !== null;
}

/**
 * Generate a unique slug for a project from its title.
 */
function uniqueProjectSlug(string $title, $excludeProjectId = null)
{
    $base = slugify($title);
    if ($base === '') {
        $base = 'project';
    }

    $slug = $base;
    $suffix = 2;

    while (projectSlugExists($slug, $excludeProjectId)) {
        $slug = $base . '-' . $suffix;
        $suffix++;
    }

    return $slug;
}

function projectSlugExists(string $slug, $excludeProjectId = null)
{
    if ($excludeProjectId !== null && (int) $excludeProjectId > 0) {
        $row = dbFetchOne(
            'SELECT id FROM projects WHERE slug = :slug AND id != :id LIMIT 1',
            ['slug' => $slug, 'id' => (int) $excludeProjectId]
        );
    } else {
        $row = dbFetchOne(
            'SELECT id FROM projects WHERE slug = :slug LIMIT 1',
            ['slug' => $slug]
        );
    }

    return $row !== null;
}

/**
 * Resolve slug on save: custom slug or auto from title; returns [slug, error].
 *
 * @return array{0: string|null, 1: string|null}
 */
function resolveProjectSlugForSave(string $title, $slugInput, $excludeProjectId = null)
{
    $slugInput = trim((string) $slugInput);

    if ($slugInput !== '') {
        $slug = slugify($slugInput);
        if ($slug === '') {
            return [null, 'Slug is invalid. Use letters, numbers, and hyphens only.'];
        }
    } else {
        $slug = uniqueProjectSlug($title, $excludeProjectId);
    }

    if (projectSlugExists($slug, $excludeProjectId)) {
        return [null, 'That slug is already used by another project.'];
    }

    return [$slug, null];
}

/**
 * Parse comma-separated gallery paths from the database.
 *
 * @return string[]
 */
function parseProjectGallery($stored)
{
    if ($stored === null || trim((string) $stored) === '') {
        return [];
    }

    $parts = explode(',', (string) $stored);
    $paths = [];
    foreach ($parts as $part) {
        $part = trim($part);
        if ($part !== '' && !in_array($part, $paths, true)) {
            $paths[] = $part;
        }
    }

    return $paths;
}

/**
 * Parse project features (one per line; commas/bullets also supported).
 *
 * @return string[]
 */
function parseProjectFeaturesList($stored)
{
    if ($stored === null || trim((string) $stored) === '') {
        return [];
    }

    $text = str_replace(["\r\n", "\r"], "\n", (string) $stored);
    $lines = explode("\n", $text);
    $items = [];

    foreach ($lines as $line) {
        $line = trim($line);
        $line = preg_replace('/^[\-\*\x{2022}\x{2023}]+\s*/u', '', $line);
        if ($line !== '') {
            $items[] = $line;
        }
    }

    if (count($items) === 1 && strpos($items[0], ',') !== false) {
        $split = array_map('trim', explode(',', $items[0]));
        $split = array_filter($split, function ($part) {
            return $part !== '';
        });
        if (count($split) > 1) {
            $items = array_values($split);
        }
    }

    return $items;
}

/**
 * Parse comma-separated tech stack labels.
 *
 * @return string[]
 */
function parseProjectTechStackList($stored)
{
    if ($stored === null || trim((string) $stored) === '') {
        return [];
    }

    $tags = [];
    foreach (explode(',', (string) $stored) as $part) {
        $part = trim($part);
        if ($part !== '' && !in_array($part, $tags, true)) {
            $tags[] = $part;
        }
    }

    return $tags;
}

/**
 * Store gallery paths as comma-separated text (or null if empty).
 *
 * @param string[] $paths
 * @return string|null
 */
function serializeProjectGallery(array $paths)
{
    $clean = [];
    foreach ($paths as $path) {
        $path = trim((string) $path);
        if ($path !== '' && !in_array($path, $clean, true)) {
            $clean[] = $path;
        }
    }

    if ($clean === []) {
        return null;
    }

    return implode(',', $clean);
}

/**
 * Delete all gallery image files for a project row.
 */
function deleteProjectGalleryFiles($storedGallery = null)
{
    foreach (parseProjectGallery($storedGallery) as $path) {
        deleteProjectImageFile($path);
    }
}

/**
 * Format a datetime for admin lists.
 */
/**
 * Get a setting value from a loaded settings array.
 *
 * @param array<string, string> $settings
 */
function setting(array $settings, string $key, string $default = ''): string
{
    return $settings[$key] ?? $default;
}

/**
 * Decode a JSON settings field into an array of items.
 *
 * @return array<int, array<string, mixed>>
 */
function decodeJsonSetting($json = null)
{
    if ($json === null || trim($json) === '') {
        return [];
    }

    $data = json_decode($json, true);

    return is_array($data) ? $data : [];
}

/**
 * Output a stored image path as-is (uploads/ or images/).
 */
function assetUrl(string $path): string
{
    return e(ltrim(str_replace('\\', '/', $path), '/'));
}

/**
 * Isotope/CSS filter class from a project category slug.
 */
function portfolioFilterClass(string $category): string
{
    $class = strtolower($category);
    $class = preg_replace('/[^a-z0-9]+/', '', $class) ?? '';

    return $class !== '' ? $class : 'general';
}

/**
 * Human-readable portfolio filter label.
 */
function portfolioFilterLabel(string $category): string
{
    return projectCategoryLabel($category);
}

/**
 * Stat label with line breaks (settings may use \n).
 */
function statLabelHtml(string $label): string
{
    $parts = preg_split('/\r\n|\r|\n/', $label) ?: [];

    if (count($parts) <= 1) {
        return e(trim($label));
    }

    $html = [];
    foreach ($parts as $part) {
        $part = trim($part);
        if ($part !== '') {
            $html[] = e($part);
        }
    }

    return implode('<br>', $html);
}

/**
 * Format date for blog cards (e.g. Sept 12, 2022).
 */
function formatPostCardDate($datetime = null)
{
    if ($datetime === null || $datetime === '') {
        return '';
    }

    $ts = strtotime($datetime);

    return $ts !== false ? date('M j, Y', $ts) : '';
}

/**
 * Escape and preserve line breaks for public text.
 */
function nl2br_e($text = null)
{
    return nl2br(e((string) $text), false);
}

function formatAdminDate($datetime = null)
{
    if ($datetime === null || $datetime === '') {
        return '—';
    }

    $ts = strtotime($datetime);
    if ($ts === false) {
        return $datetime;
    }

    return date('M j, Y', $ts);
}

/**
 * Format a datetime with time for admin inbox.
 */
function formatAdminDateTime($datetime = null)
{
    if ($datetime === null || $datetime === '') {
        return '—';
    }

    $ts = strtotime($datetime);
    if ($ts === false) {
        return $datetime;
    }

    return date('M j, Y g:i A', $ts);
}

/**
 * Truncate text for admin table previews.
 */
function textPreview(string $text, int $maxLength = 100): string
{
    $text = trim(preg_replace('/\s+/', ' ', $text) ?? '');
    if ($text === '') {
        return '—';
    }

    if (mb_strlen($text) <= $maxLength) {
        return $text;
    }

    return mb_substr($text, 0, $maxLength) . '…';
}

/**
 * Count unread contact messages.
 */
function getUnreadMessageCount(): int
{
    $row = dbFetchOne('SELECT COUNT(*) AS cnt FROM messages WHERE is_read = 0');
    return $row ? (int) $row['cnt'] : 0;
}

/**
 * @return array<string, string> icon id => label
 */
function serviceIconOptions(): array
{
    return [
        'monitor' => 'Monitor',
        'notes'   => 'Notes',
        'laptop'  => 'Laptop',
    ];
}

function serviceIconLabel(string $icon): string
{
    $options = serviceIconOptions();
    return $options[$icon] ?? ucfirst($icon);
}

/**
 * @param int $code PHP upload error code
 */
function uploadErrorMessage($code)
{
    switch ($code) {
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            return 'Uploaded file exceeds the size limit.';
        case UPLOAD_ERR_PARTIAL:
            return 'Upload was interrupted. Please try again.';
        case UPLOAD_ERR_NO_TMP_DIR:
            return 'Server upload folder is missing.';
        case UPLOAD_ERR_CANT_WRITE:
            return 'Server could not write the file.';
        case UPLOAD_ERR_EXTENSION:
            return 'Upload blocked by server configuration.';
        default:
            return 'Upload failed. Please try again.';
    }
}

// Public flash/CSRF need a session before any HTML partials (e.g. site-svg-icons.php).
if (PHP_SAPI !== 'cli') {
    ensureSession();
}
