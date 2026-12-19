<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';

header('Content-Type: application/xml; charset=utf-8');
header('X-Robots-Tag: noindex');

$pdo   = db();
$posts = $pdo->query("
    SELECT slug, COALESCE(updated_at, created_at) AS lastmod
    FROM posts
    WHERE status = 'published'
    ORDER BY created_at DESC
")->fetchAll();

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

echo '  <url>' . "\n";
echo '    <loc>' . SITE_URL . '/</loc>' . "\n";
echo '    <lastmod>' . gmdate('Y-m-d') . '</lastmod>' . "\n";
echo '    <changefreq>daily</changefreq>' . "\n";
echo '    <priority>1.00</priority>' . "\n";
echo '  </url>' . "\n";

foreach ($posts as $post) {
    echo '  <url>' . "\n";
    echo '    <loc>' . SITE_URL . '/post/' . htmlspecialchars($post['slug']) . '</loc>' . "\n";
    echo '    <lastmod>' . substr($post['lastmod'] ?: gmdate('Y-m-d'), 0, 10) . '</lastmod>' . "\n";
    echo '    <changefreq>monthly</changefreq>' . "\n";
    echo '    <priority>0.80</priority>' . "\n";
    echo '  </url>' . "\n";
}

echo '</urlset>' . "\n";
