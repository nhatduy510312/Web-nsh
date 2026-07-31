<?php
/**
 * Layout dùng chung cho các trang nội dung SEO.
 *
 * Chỉnh 2 hằng số dưới đây cho khớp tên miền & đường dẫn công cụ tra cứu của bạn.
 */
if (!defined('NSH_BASE_URL'))  define('NSH_BASE_URL', 'https://nsh.ghecoffeedl.io.vn');
if (!defined('NSH_TOOL_URL'))  define('NSH_TOOL_URL', NSH_BASE_URL . '/');   // trang chủ cũng là công cụ tra cứu
if (!defined('NSH_BLOG_URL'))  define('NSH_BLOG_URL', NSH_BASE_URL . '/kien-thuc.php'); // trang danh mục bài viết
if (!defined('NSH_SITE_NAME')) define('NSH_SITE_NAME', 'Nhân Số Học');
if (!defined('NSH_LOGO_URL'))  define('NSH_LOGO_URL', NSH_BASE_URL . '/img/bang-chu-cai-than-so-hoc.jpeg');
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
 */
function nsh_render_head(array $m) {
    $title       = $m['title']       ?? NSH_SITE_NAME;
    $description = $m['description']  ?? '';
    $canonical   = $m['canonical']   ?? NSH_BASE_URL;
    $type        = $m['type']        ?? 'website';
    $image       = $m['image']       ?? NSH_LOGO_URL;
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
<link rel="icon" href="<?= nsh_esc(NSH_BASE_URL . '/img/favicon.svg') ?>" type="image/svg+xml">
<title><?= nsh_esc($title) ?></title>
<meta name="description" content="<?= nsh_esc($description) ?>">
<link rel="canonical" href="<?= nsh_esc($canonical) ?>">
<meta name="robots" content="index, follow, max-image-preview:large">

<!-- Open Graph / Facebook / Zalo -->
<meta property="og:type" content="<?= nsh_esc($type) ?>">
<meta property="og:site_name" content="<?= nsh_esc(NSH_SITE_NAME) ?>">
<meta property="og:title" content="<?= nsh_esc($title) ?>">
<meta property="og:description" content="<?= nsh_esc($description) ?>">
<meta property="og:url" content="<?= nsh_esc($canonical) ?>">
<meta property="og:image" content="<?= nsh_esc($image) ?>">
<meta property="og:locale" content="vi_VN">

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= nsh_esc($title) ?>">
<meta name="twitter:description" content="<?= nsh_esc($description) ?>">
<meta name="twitter:image" content="<?= nsh_esc($image) ?>">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Be+Vietnam+Pro:wght@400;500;600&display=swap" rel="stylesheet">

<?php foreach ($jsonldBlocks as $block): ?>
<script type="application/ld+json"><?= json_encode($block, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
<?php endforeach; ?>

<style>
:root{
  color-scheme:light;
  --bg:#f6f5fc; --bg-2:#fbfafd; --card:#fff; --card-2:#faf9fe;
  --ink:#221c46; --ink-soft:#5f5a78; --muted:#8b87a8;
  --indigo:#43398a; --violet:#6d5dd3; --violet-2:#7a69e0;
  --gold:#b8954a; --gold-soft:#8b6b2f;
  --line:#e7e4f3; --radius:18px;
  --shadow:0 18px 42px -30px rgba(67,57,138,.38);
}
*{box-sizing:border-box}
html{scroll-behavior:smooth}
body{
  margin:0; background:
    radial-gradient(1100px 600px at 85% -10%, #eceafb 0%, rgba(236,234,251,0) 55%),
    radial-gradient(900px 500px at -10% 110%, #f3ecdc 0%, rgba(243,236,220,0) 50%),
    linear-gradient(180deg,var(--bg) 0%,var(--bg-2) 100%);
  color:var(--ink); font-family:"Be Vietnam Pro",system-ui,sans-serif;
  line-height:1.72; font-weight:400; -webkit-font-smoothing:antialiased;
}
a{color:var(--indigo); text-decoration:none}
a:hover{color:var(--violet)}
.nsh-wrap{max-width:760px; margin:0 auto; padding:0 20px}
.nsh-nav{
  position:sticky; top:0; z-index:20; backdrop-filter:blur(10px);
  background:rgba(250,249,254,.88); border-bottom:1px solid rgba(231,228,243,.9);
  box-shadow:0 8px 28px -28px rgba(67,57,138,.65);
}
.nsh-nav .nsh-wrap{display:flex; align-items:center; justify-content:space-between; height:62px}
.nsh-brand{font-family:"Playfair Display",serif; font-size:21px; font-weight:600; color:var(--ink);
  letter-spacing:.3px; display:flex; align-items:center; gap:10px}
.nsh-brand .dot{width:10px;height:10px;border-radius:50%;
  background:radial-gradient(circle at 30% 30%, #e2c98f, var(--gold) 60%, #92742f);
  box-shadow:0 0 0 4px rgba(184,149,74,.11)}
.nsh-nav-links{display:flex; gap:22px; font-size:15px; font-weight:500}
.nsh-nav-links a{color:var(--ink-soft)}
.nsh-nav-links .nsh-cta-btn{color:#fff}
.nsh-cta-btn{
  display:inline-block; padding:10px 18px; border-radius:999px; font-weight:600;
  color:#fff; background:linear-gradient(135deg,var(--violet-2),var(--indigo));
  box-shadow:0 10px 22px -12px rgba(67,57,138,.58)
}
.nsh-nav-links .nsh-cta-btn:hover,.nsh-cta-btn:hover{color:#fff; filter:brightness(1.05)}
main{padding:34px 0 70px}
.nsh-crumbs{font-size:13.5px; color:var(--muted); margin-bottom:18px}
.nsh-crumbs a{color:var(--indigo)}
h1{font-family:"Playfair Display",serif; font-weight:600; font-size:clamp(28px,5vw,40px);
  line-height:1.2; margin:.2em 0 .35em; color:var(--ink); letter-spacing:.1px}
h2{font-family:"Playfair Display",serif; font-weight:600; font-size:clamp(22px,3.6vw,28px);
  margin:1.8em 0 .5em; color:var(--indigo)}
h3{font-size:19px; font-weight:600; margin:1.4em 0 .4em; color:var(--indigo)}
p{margin:0 0 1.05em; color:var(--ink-soft)}
strong{color:var(--ink); font-weight:600}
.nsh-lead{font-size:17px; color:#4f496d; border-left:3px solid var(--gold);
  padding:12px 0 12px 16px; margin:0 0 1.6em; background:linear-gradient(90deg,rgba(184,149,74,.08),transparent 72%)}
.nsh-meta{font-size:13px; color:var(--muted); margin-bottom:26px}
ul,ol{color:var(--ink-soft); padding-left:1.25em; margin:0 0 1.2em}
li{margin:.3em 0}
.nsh-card{background:var(--card);
  border:1px solid var(--line); border-radius:var(--radius); padding:22px 24px; margin:1.4em 0;
  box-shadow:var(--shadow)}
.nsh-creator-card{
  margin:1.8em 0 2.2em; padding:24px; border:1px solid #ded8f5; border-radius:22px;
  background:linear-gradient(135deg,#f0edfc 0%,#fff 62%,#fbf5e9 100%);
  box-shadow:var(--shadow)
}
.nsh-creator-copy h2{margin:0 0 .35em; font-size:25px}
.nsh-creator-copy p{margin-bottom:.85em}
.nsh-creator-kicker{
  display:block; margin-bottom:5px; color:var(--gold-soft); font-size:12px;
  font-weight:600; letter-spacing:.12em; text-transform:uppercase
}
.nsh-youtube-link{
  display:inline-flex; align-items:center; gap:9px; margin-top:2px; padding:10px 16px;
  border-radius:999px; color:#fff; font-size:14px; font-weight:600;
  background:linear-gradient(135deg,var(--violet-2),var(--indigo));
  box-shadow:0 10px 22px -14px rgba(67,57,138,.7)
}
.nsh-youtube-link:hover{color:#fff; filter:brightness(1.05)}
.nsh-youtube-link svg{width:18px; height:18px; flex:0 0 auto}
.nsh-cta{
  margin:2.4em 0; padding:28px; border-radius:22px; text-align:center;
  background:linear-gradient(135deg,#f0edfc,#faf8ff 70%);
  border:1px solid #ded8f5; box-shadow:var(--shadow)
}
.nsh-cta h3{font-family:"Playfair Display",serif; color:var(--indigo); font-size:22px; margin:.1em 0 .5em}
.nsh-cta p{color:var(--ink-soft); margin-bottom:18px}
.nsh-faq{margin-top:2em}
.nsh-faq details{border-bottom:1px solid var(--line); padding:14px 0}
.nsh-faq summary{cursor:pointer; font-weight:500; color:var(--ink); list-style:none; font-size:16px}
.nsh-faq summary::-webkit-details-marker{display:none}
.nsh-faq summary::before{content:"＋"; color:var(--gold); margin-right:10px; font-weight:700}
.nsh-faq details[open] summary::before{content:"－"}
.nsh-faq details p{margin:.7em 0 .2em}
.nsh-related{margin-top:2.6em; border-top:1px solid var(--line); padding-top:24px}
.nsh-faq,.nsh-related{content-visibility:auto; contain-intrinsic-size:auto 500px}
.nsh-related h2{margin-top:0}
.nsh-related-list{display:grid; gap:12px}
.nsh-related-list a{display:block; padding:14px 18px; border-radius:14px;
  background:var(--card); border:1px solid var(--line); color:var(--ink); font-weight:500;
  box-shadow:0 8px 24px -24px rgba(67,57,138,.6)}
.nsh-related-list a:hover{border-color:#c9c1ec; color:var(--indigo)}
.nsh-foot{border-top:1px solid var(--line); padding:30px 0 50px; color:var(--muted); font-size:14px}
.nsh-foot a{color:var(--indigo)}
.nsh-grid{display:grid; gap:16px; grid-template-columns:1fr}
@media(min-width:640px){.nsh-grid{grid-template-columns:1fr 1fr}}
.nsh-art-card{background:var(--card);
  border:1px solid var(--line); border-radius:var(--radius); padding:22px; transition:.2s;
  box-shadow:var(--shadow)}
.nsh-art-card:hover{border-color:#c9c1ec; transform:translateY(-2px); box-shadow:0 22px 46px -30px rgba(67,57,138,.48)}
.nsh-art-card h2{font-family:"Be Vietnam Pro",system-ui,sans-serif; font-size:18px; font-weight:600;
  line-height:1.45; margin:.1em 0 .45em; color:var(--indigo)}
.nsh-art-card p{font-size:14.5px; margin-bottom:0}
.nsh-art-card a{color:inherit}
@media(max-width:520px){
  .nsh-nav-links{display:flex;gap:0}
  .nsh-nav-links>a:not(.nsh-cta-btn){display:none}
  .nsh-cta-btn{padding:9px 13px;font-size:13px}
  .nsh-creator-card{padding:22px}
}
@media(prefers-reduced-motion:reduce){
  html{scroll-behavior:auto}
  .nsh-art-card{transition:none}
}
</style>
</head>
<body>
<nav class="nsh-nav">
  <div class="nsh-wrap">
    <a class="nsh-brand" href="<?= nsh_esc(NSH_BASE_URL) ?>"><span class="dot"></span><?= nsh_esc(NSH_SITE_NAME) ?></a>
    <div class="nsh-nav-links">
      <a href="<?= nsh_esc(NSH_BASE_URL . '/hop.php') ?>">Độ hợp</a>
      <a href="<?= nsh_esc(NSH_BLOG_URL) ?>">Kiến thức</a>
      <a class="nsh-cta-btn" href="<?= nsh_esc(NSH_TOOL_URL) ?>">Tra cứu miễn phí</a>
    </div>
  </div>
</nav>
<main><div class="nsh-wrap">
<?php }

/** Khối CTA dẫn về công cụ tra cứu — dùng lại nhiều nơi. */
function nsh_cta_block($title = 'Tự tra cứu bản đồ số học của bạn — miễn phí') {
    ?>
<div class="nsh-cta">
  <h3><?= nsh_esc($title) ?></h3>
  <p>Chỉ cần nhập họ tên và ngày sinh, hệ thống sẽ tính con số chủ đạo, biểu đồ ngày sinh, năm cá nhân và luận giải chi tiết cho riêng bạn.</p>
  <a class="nsh-cta-btn" href="<?= nsh_esc(NSH_TOOL_URL) ?>">Bắt đầu tra cứu →</a>
</div>
<?php }

function nsh_render_foot() { ?>
</div></main>
<?php require_once __DIR__ . '/support.php'; nsh_support_all(); ?>
<footer class="nsh-foot"><div class="nsh-wrap">
  <p style="margin:0 0 8px">© <?= date('Y') ?> <?= nsh_esc(NSH_SITE_NAME) ?> — Công cụ tra cứu Nhân Số Học miễn phí, giúp bạn hiểu rõ bản thân và định hướng cuộc đời.</p>
  <p style="margin:0 0 8px">Liên hệ tư vấn — <a data-zalo-placement="article-footer" href="<?= nsh_esc(NSH_ZALO_LINK) ?>" target="_blank" rel="noopener">Zalo: <?= nsh_esc(NSH_ZALO) ?></a> &nbsp;·&nbsp; <a href="<?= nsh_esc(NSH_BLOG_URL) ?>">Kiến thức</a> &nbsp;·&nbsp; <a href="<?= nsh_esc(NSH_TOOL_URL) ?>">Tra cứu</a></p>
  <p style="margin:0"><a href="<?= nsh_esc(NSH_BASE_URL . '/gioi-thieu.php') ?>">Giới thiệu &amp; phương pháp</a> &nbsp;·&nbsp; <a href="<?= nsh_esc(NSH_BASE_URL . '/chinh-sach-rieng-tu.php') ?>">Chính sách riêng tư</a></p>
</div></footer>
</body>
</html>
<?php }
