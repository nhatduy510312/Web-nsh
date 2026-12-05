<?php
/** Sitemap động, được public tại URL chuẩn /sitemap.xml. */
require __DIR__ . '/inc/seo_layout.php';
$articles = require __DIR__ . '/helpers/articles.php';

header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

function nsh_url($loc, $lastmod = null) {
    echo "  <url>\n";
    echo '    <loc>' . htmlspecialchars($loc, ENT_QUOTES, 'UTF-8') . "</loc>\n";
    if ($lastmod) echo '    <lastmod>' . $lastmod . "</lastmod>\n";
    echo "  </url>\n";
}

function nsh_file_lastmod($path) {
    $mtime = is_file($path) ? filemtime($path) : false;
    return $mtime ? date('Y-m-d', $mtime) : null;
}

function nsh_latest_date($dates) {
    $valid = array_values(array_filter($dates, function ($date) {
        return is_string($date) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date);
    }));
    if (!$valid) return null;
    rsort($valid, SORT_STRING);
    return $valid[0];
}

$articleDates = array_map(function ($article) {
    return $article['updated'] ?? null;
}, $articles);

$blogLastmod = nsh_latest_date(array_merge($articleDates, [
    nsh_file_lastmod(__DIR__ . '/kien-thuc.php'),
    nsh_file_lastmod(__DIR__ . '/helpers/articles.php'),
    nsh_file_lastmod(__DIR__ . '/helpers/seo_guides.php'),
    nsh_file_lastmod(__DIR__ . '/helpers/seo_2026.php'),
    nsh_file_lastmod(__DIR__ . '/helpers/seo_practical.php'),
]));

// Chỉ khai báo URL chính tắc. Trang chủ cũng chính là công cụ tra cứu.
nsh_url(NSH_BASE_URL . '/', nsh_file_lastmod(__DIR__ . '/index.php'));
nsh_url(NSH_BLOG_URL, $blogLastmod);
nsh_url(NSH_BASE_URL . '/goi-y-ten.php', nsh_file_lastmod(__DIR__ . '/goi-y-ten.php'));
nsh_url(NSH_BASE_URL . '/ke-hoach-ngan-han.php', nsh_file_lastmod(__DIR__ . '/ke-hoach-ngan-han.php'));
nsh_url(NSH_BASE_URL . '/hop.php', nsh_file_lastmod(__DIR__ . '/hop.php'));
nsh_url(NSH_BASE_URL . '/gioi-thieu.php', nsh_file_lastmod(__DIR__ . '/gioi-thieu.php'));
nsh_url(NSH_BASE_URL . '/chinh-sach-rieng-tu.php', nsh_file_lastmod(__DIR__ . '/chinh-sach-rieng-tu.php'));

foreach ($articles as $slug => $a) {
    nsh_url(nsh_article_url($slug), nsh_latest_date([$a['updated'] ?? null]));
}

echo '</urlset>';
