<?php
require_once __DIR__ . '/config.load.php';
require_once __DIR__ . '/includes/db.php';

header('Content-Type: application/xml; charset=utf-8');
header('X-Robots-Tag: noindex');

$pdo   = db_safe();
$posts = [];
if ($pdo) {
    try {
        $posts = $pdo->query("
            SELECT slug, COALESCE(updated_at, created_at) AS lastmod
            FROM posts
            WHERE status = 'published'
            ORDER BY created_at DESC
        ")->fetchAll();
    } catch (Throwable $e) {
        error_log('[blog] sitemap query failed: ' . $e->getMessage());
        $posts = [];
    }
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

echo '  <url>' . "\n";
echo '    <loc>' . htmlspecialchars(SITE_URL, ENT_XML1 | ENT_COMPAT, 'UTF-8') . '/</loc>' . "\n";
echo '    <lastmod>' . gmdate('Y-m-d') . '</lastmod>' . "\n";
echo '    <changefreq>daily</changefreq>' . "\n";
echo '    <priority>1.00</priority>' . "\n";
echo '  </url>' . "\n";

foreach ($posts as $post) {
    $loc = SITE_URL . '/post/' . rawurlencode($post['slug']);
    echo '  <url>' . "\n";
    echo '    <loc>' . htmlspecialchars($loc, ENT_XML1 | ENT_COMPAT, 'UTF-8') . '</loc>' . "\n";
    echo '    <lastmod>' . htmlspecialchars(substr((string)($post['lastmod'] ?: gmdate('Y-m-d')), 0, 10), ENT_XML1 | ENT_COMPAT, 'UTF-8') . '</lastmod>' . "\n";
    echo '    <changefreq>monthly</changefreq>' . "\n";
    echo '    <priority>0.80</priority>' . "\n";
    echo '  </url>' . "\n";
}

echo '</urlset>' . "\n";

