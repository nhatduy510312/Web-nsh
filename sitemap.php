<?php
/** Sitemap động: /sitemap.php  (khai báo URL này trong Google Search Console & robots.txt) */
require __DIR__ . '/inc/seo_layout.php';
$articles = require __DIR__ . '/helpers/articles.php';

header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

function nsh_url($loc, $lastmod = null, $priority = '0.6', $freq = 'monthly') {
    echo "  <url>\n";
    echo '    <loc>' . htmlspecialchars($loc, ENT_QUOTES, 'UTF-8') . "</loc>\n";
    if ($lastmod) echo '    <lastmod>' . $lastmod . "</lastmod>\n";
    echo '    <changefreq>' . $freq . "</changefreq>\n";
    echo '    <priority>' . $priority . "</priority>\n";
    echo "  </url>\n";
}

nsh_url(NSH_BASE_URL,  date('Y-m-d'), '1.0', 'weekly');   // trang chủ / công cụ
nsh_url(NSH_TOOL_URL,  date('Y-m-d'), '0.9', 'weekly');
nsh_url(NSH_BLOG_URL,  date('Y-m-d'), '0.7', 'weekly');
nsh_url(NSH_BASE_URL . '/hop.php', date('Y-m-d'), '0.8', 'monthly');

foreach ($articles as $slug => $a) {
    nsh_url(NSH_BASE_URL . '/bai-viet.php?slug=' . $slug, $a['updated'] ?? date('Y-m-d'), '0.8', 'monthly');
}

echo '</urlset>';
