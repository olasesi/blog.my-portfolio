<?php
/**
 * Config loader.
 * - Uses config.local.php when present (local dev, gitignored).
 * - Falls back to config.php (production / cPanel, gitignored).
 */
$local = __DIR__ . '/config.local.php';
$prod  = __DIR__ . '/config.php';

if (is_file($local)) {
    require $local;
} elseif (is_file($prod)) {
    require $prod;
}

// ---- Environment detection ----
$__host    = strtolower((string)($_SERVER['HTTP_HOST'] ?? ($_SERVER['SERVER_NAME'] ?? 'localhost')));
$__isLocal = $__host === ''
    || strpos($__host, 'localhost') !== false
    || strpos($__host, '127.0.0.1') !== false
    || strpos($__host, '.local') !== false;

// ---- Database defaults ----
if (!defined('DB_HOST'))    define('DB_HOST', '127.0.0.1');
if (!defined('DB_NAME'))    define('DB_NAME', $__isLocal ? 'ahmed_blog' : 'efgvferg_ahmed_olusesi');
if (!defined('DB_USER'))    define('DB_USER', $__isLocal ? 'root' : 'efgvferg_ahmed_olusesi_db');
if (!defined('DB_PASS'))    define('DB_PASS', $__isLocal ? '' : '');
if (!defined('DB_CHARSET')) define('DB_CHARSET', 'utf8mb4');

// ---- Site URLs ----
if (!defined('SITE_URL')) {
    if ($__isLocal) {
        $__scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $__port   = (string)($_SERVER['SERVER_PORT'] ?? '');
        $__hostPart = ($__host !== '' ? $_SERVER['HTTP_HOST'] : 'localhost');
        // If HTTP_HOST already includes port, use it as-is.
        define('SITE_URL', $__scheme . '://' . $__hostPart);
    } else {
        define('SITE_URL', 'https://blog.ahmed-olusesi.com');
    }
}
if (!defined('MAIN_SITE_URL')) {
    define('MAIN_SITE_URL', $__isLocal ? 'http://localhost:8000' : 'https://ahmed-olusesi.com');
}

if (!defined('ADMIN_URL'))  define('ADMIN_URL', rtrim(SITE_URL, '/') . '/admin');
if (!defined('UPLOAD_URL')) define('UPLOAD_URL', rtrim(SITE_URL, '/') . '/uploads');

// ---- File Uploads ----
if (!defined('UPLOAD_DIR'))    define('UPLOAD_DIR', __DIR__ . '/uploads/');
if (!defined('MAX_FILE_SIZE')) define('MAX_FILE_SIZE', 5 * 1024 * 1024);
if (!defined('ALLOWED_TYPES')) define('ALLOWED_TYPES', ['image/jpeg', 'image/png', 'image/webp', 'image/gif']);

// ---- Site Meta ----
if (!defined('SITE_NAME'))      define('SITE_NAME', 'Ahmed Olusesi - Blog');
if (!defined('SITE_DESC'))      define('SITE_DESC', 'Engineering and software development insights by Ahmed Olusesi.');
if (!defined('POSTS_PER_PAGE')) define('POSTS_PER_PAGE', 9);

// ---- Session ----
if (!defined('SESSION_NAME')) define('SESSION_NAME', 'ahmed_blog_session');

// ---- TinyMCE / SMTP / Cron (safe defaults; real values come from config.php on prod) ----
if (!defined('TINYMCE_API_KEY')) define('TINYMCE_API_KEY', '');
if (!defined('SMTP_HOST'))       define('SMTP_HOST', 'localhost');
if (!defined('SMTP_PORT'))       define('SMTP_PORT', 587);
if (!defined('SMTP_USERNAME'))   define('SMTP_USERNAME', '');
if (!defined('SMTP_PASSWORD'))   define('SMTP_PASSWORD', '');
if (!defined('SMTP_FROM'))       define('SMTP_FROM', 'noreply@localhost');
if (!defined('SMTP_FROM_NAME'))  define('SMTP_FROM_NAME', SITE_NAME);
if (!defined('SMTP_ENCRYPTION')) define('SMTP_ENCRYPTION', 'tls');
if (!defined('CRON_SECRET'))     define('CRON_SECRET', 'change-me');
