<?php
require_once __DIR__ . '/site.php';
/**
 * Layout dùng chung cho các trang nội dung SEO.
 *
 * Chỉnh 2 hằng số dưới đây cho khớp tên miền & đường dẫn công cụ tra cứu của bạn.
 */
if (!defined('NSH_BASE_URL'))  define('NSH_BASE_URL', 'https://nsh.ghecoffeedl.io.vn');
if (!defined('NSH_TOOL_URL'))  define('NSH_TOOL_URL', NSH_BASE_URL . '/');   // trang chủ cũng là công cụ tra cứu
if (!defined('NSH_BLOG_URL'))  define('NSH_BLOG_URL', NSH_BASE_URL . '/kien-thuc.php'); // trang danh mục bài viết
if (!defined('NSH_SITE_NAME')) define('NSH_SITE_NAME', 'Nhân Số Học');
if (!defined('NSH_LOGO_URL'))  define('NSH_LOGO_URL', NSH_BASE_URL . '/img/logo-nsh.png');
if (!defined('NSH_ZALO'))      define('NSH_ZALO', '0705 926 614');
if (!defined('NSH_YOUTUBE_URL')) define('NSH_YOUTUBE_URL', 'https://www.youtube.com/@mysharedalat');

function nsh_esc($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

/** URL chuẩn cho bài viết, tránh phân tán tín hiệu SEO giữa URL đẹp và URL query. */
function nsh_article_url($slug) {
    return NSH_BASE_URL . '/bai-viet/' . rawurlencode((string)$slug);
}

/**
 * In phần <head> + mở <body> + thanh điều hướng.
 * $m = mảng cấu hình: title, description, canonical, type ('article'|'website'),
 *      image, jsonld (mảng các khối JSON-LD đã build sẵn dưới dạng array PHP).
 * Tuỳ chọn wide, section, styles, scripts, robots và image_alt.
 */
function nsh_render_head(array $m) {
    $title       = $m['title']       ?? NSH_SITE_NAME;
    $description = $m['description']  ?? '';
    $canonical   = $m['canonical']   ?? NSH_BASE_URL;
    $type        = $m['type']        ?? 'website';
    $image       = $m['image']       ?? NSH_BASE_URL . '/img/nsh-cover.jpg';
    $jsonldBlocks= $m['jsonld']       ?? [];
    array_unshift($jsonldBlocks, [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'WebSite',
                '@id' => NSH_BASE_URL . '/#website',
                'name' => NSH_SITE_NAME,
                'url' => NSH_BASE_URL . '/',
                'inLanguage' => 'vi',
            ],
            [
                '@type' => 'Organization',
                '@id' => NSH_BASE_URL . '/#organization',
                'name' => NSH_SITE_NAME,
                'url' => NSH_BASE_URL . '/',
                'logo' => NSH_LOGO_URL,
                'contactPoint' => [
                    '@type' => 'ContactPoint',
                    'telephone' => '+84-705-926-614',
                    'contactType' => 'customer support',
                    'availableLanguage' => 'Vietnamese',
                ],
            ],
        ],
    ]);
    ?><!doctype html>
<html lang="vi">
<head>
<?php require_once __DIR__ . '/analytics.php'; nsh_analytics(); ?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title><?= nsh_esc($title) ?></title>
<meta name="description" content="<?= nsh_esc($description) ?>">
<link rel="canonical" href="<?= nsh_esc($canonical) ?>">
<meta name="robots" content="<?= nsh_esc($m['robots'] ?? 'index, follow, max-image-preview:large') ?>">

<!-- Open Graph / Facebook / Zalo -->
<meta property="og:type" content="<?= nsh_esc($type) ?>">
<meta property="og:site_name" content="<?= nsh_esc(NSH_SITE_NAME) ?>">
<meta property="og:title" content="<?= nsh_esc($title) ?>">
<meta property="og:description" content="<?= nsh_esc($description) ?>">
<meta property="og:url" content="<?= nsh_esc($canonical) ?>">
<meta property="og:image" content="<?= nsh_esc($image) ?>">
<?php if (!empty($m['image_alt'])): ?>
<meta property="og:image:alt" content="<?= nsh_esc($m['image_alt']) ?>">
<meta name="twitter:image:alt" content="<?= nsh_esc($m['image_alt']) ?>">
<?php endif; ?>
<meta property="og:locale" content="vi_VN">

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= nsh_esc($title) ?>">
<meta name="twitter:description" content="<?= nsh_esc($description) ?>">
<meta name="twitter:image" content="<?= nsh_esc($image) ?>">

<?php nsh_assets(); ?>
<?php foreach ($m['styles'] ?? [] as $style): ?>
<link rel="stylesheet" href="<?= nsh_asset_url($style) ?>">
<?php endforeach; ?>
<?php foreach ($m['scripts'] ?? [] as $script): ?>
<script src="<?= nsh_asset_url($script) ?>" defer></script>
<?php endforeach; ?>
<?php foreach ($jsonldBlocks as $block): ?>
<script type="application/ld+json"><?= json_encode($block, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
<?php endforeach; ?>

</head>
<body class="nsh-page<?= !empty($m['page']) ? ' ' . nsh_esc($m['page']) : '' ?>">
<?php nsh_render_nav($m['section'] ?? ''); ?>
<main id="noi-dung" tabindex="-1" class="nsh-main">
  <div class="<?= !empty($m['wide']) ? 'nsh-container' : 'nsh-wrap' ?>">
<?php }

/** Khối CTA dẫn về công cụ tra cứu — dùng lại nhiều nơi. */
function nsh_cta_block($title = 'Tự tra cứu bản đồ số học của bạn — miễn phí') {
    ?>
<div class="nsh-cta">
  <h3><?= nsh_esc($title) ?></h3>
  <p>Chỉ cần nhập họ tên và ngày sinh, hệ thống sẽ tính con số chủ đạo, biểu đồ ngày sinh, năm cá nhân và luận giải chi tiết cho riêng bạn.</p>
  <a class="nsh-cta-btn" href="/#tra-cuu">Bắt đầu tra cứu</a>
</div>
<?php }

function nsh_render_foot($showSupport = true, $placement = 'article-footer') { ?>
</div></main>
<?php if ($showSupport) {
    require_once __DIR__ . '/support.php';
    nsh_support_all();
} ?>
<?php nsh_site_footer($placement); ?>
</body>
</html>
<?php }
