<?php
/**
 * Layout dùng chung cho các trang nội dung SEO.
 *
 * Chỉnh 2 hằng số dưới đây cho khớp tên miền & đường dẫn công cụ tra cứu của bạn.
 */
if (!defined('NSH_BASE_URL'))  define('NSH_BASE_URL', 'https://nsh.ghecoffeedl.io.vn');
if (!defined('NSH_TOOL_URL'))  define('NSH_TOOL_URL', NSH_BASE_URL . '/index.php');   // trang công cụ tra cứu
if (!defined('NSH_BLOG_URL'))  define('NSH_BLOG_URL', NSH_BASE_URL . '/kien-thuc.php'); // trang danh mục bài viết
if (!defined('NSH_SITE_NAME')) define('NSH_SITE_NAME', 'Nhân Số Học');
if (!defined('NSH_LOGO_URL'))  define('NSH_LOGO_URL', NSH_BASE_URL . '/img/bang-chu-cai-than-so-hoc.jpeg');
if (!defined('NSH_ZALO'))      define('NSH_ZALO', '0705 926 614');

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
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Be+Vietnam+Pro:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<?php foreach ($jsonldBlocks as $block): ?>
<script type="application/ld+json"><?= json_encode($block, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
<?php endforeach; ?>

<style>
:root{
  --bg:#0f0a24; --bg-2:#160f33; --card:#1c1442; --card-2:#241a52;
  --ink:#ece8ff; --ink-soft:#b9b2e0; --muted:#8b83b8;
  --gold:#d9b66a; --gold-soft:#e8cf94; --violet:#7c5cff; --violet-2:#a78bfa;
  --line:rgba(217,182,106,.18); --radius:18px;
}
*{box-sizing:border-box}
html{scroll-behavior:smooth}
body{
  margin:0; background:
    radial-gradient(1200px 600px at 75% -10%, rgba(124,92,255,.18), transparent 60%),
    radial-gradient(900px 500px at 10% 5%, rgba(217,182,106,.08), transparent 55%),
    var(--bg);
  color:var(--ink); font-family:"Be Vietnam Pro",system-ui,sans-serif;
  line-height:1.75; font-weight:400; -webkit-font-smoothing:antialiased;
}
a{color:var(--gold-soft); text-decoration:none}
a:hover{color:#fff}
.nsh-wrap{max-width:760px; margin:0 auto; padding:0 20px}
.nsh-nav{
  position:sticky; top:0; z-index:20; backdrop-filter:blur(10px);
  background:rgba(15,10,36,.72); border-bottom:1px solid var(--line);
}
.nsh-nav .nsh-wrap{display:flex; align-items:center; justify-content:space-between; height:62px}
.nsh-brand{font-family:"Playfair Display",serif; font-size:21px; font-weight:700; color:var(--ink);
  letter-spacing:.3px; display:flex; align-items:center; gap:10px}
.nsh-brand .dot{width:10px;height:10px;border-radius:50%;
  background:radial-gradient(circle at 30% 30%, var(--gold-soft), var(--gold) 60%, #9c7e3e);
  box-shadow:0 0 14px rgba(217,182,106,.6)}
.nsh-nav-links{display:flex; gap:22px; font-size:15px; font-weight:500}
.nsh-nav-links a{color:var(--ink-soft)}
.nsh-cta-btn{
  display:inline-block; padding:10px 18px; border-radius:999px; font-weight:600;
  color:#1a1130; background:linear-gradient(135deg,var(--gold-soft),var(--gold));
  box-shadow:0 6px 20px rgba(217,182,106,.28)
}
.nsh-cta-btn:hover{color:#1a1130; filter:brightness(1.06)}
main{padding:34px 0 70px}
.nsh-crumbs{font-size:13.5px; color:var(--muted); margin-bottom:18px}
.nsh-crumbs a{color:var(--ink-soft)}
h1{font-family:"Playfair Display",serif; font-weight:700; font-size:clamp(28px,5vw,40px);
  line-height:1.2; margin:.2em 0 .35em; color:#fff; letter-spacing:.2px}
h2{font-family:"Playfair Display",serif; font-weight:600; font-size:clamp(22px,3.6vw,28px);
  margin:1.8em 0 .5em; color:var(--gold-soft)}
h3{font-size:19px; font-weight:600; margin:1.4em 0 .4em; color:var(--ink)}
p{margin:0 0 1.05em; color:var(--ink-soft)}
strong{color:var(--ink); font-weight:600}
.nsh-lead{font-size:18px; color:var(--ink); border-left:3px solid var(--gold);
  padding-left:16px; margin:0 0 1.6em}
.nsh-meta{font-size:13px; color:var(--muted); margin-bottom:26px}
ul,ol{color:var(--ink-soft); padding-left:1.25em; margin:0 0 1.2em}
li{margin:.3em 0}
.nsh-card{background:linear-gradient(180deg,var(--card),var(--bg-2));
  border:1px solid var(--line); border-radius:var(--radius); padding:22px 24px; margin:1.4em 0}
.nsh-cta{
  margin:2.4em 0; padding:28px; border-radius:22px; text-align:center;
  background:linear-gradient(135deg,rgba(124,92,255,.22),rgba(167,139,250,.10));
  border:1px solid rgba(167,139,250,.3)
}
.nsh-cta h3{font-family:"Playfair Display",serif; color:#fff; font-size:22px; margin:.1em 0 .5em}
.nsh-cta p{color:var(--ink-soft); margin-bottom:18px}
.nsh-faq{margin-top:2em}
.nsh-faq details{border-bottom:1px solid var(--line); padding:14px 0}
.nsh-faq summary{cursor:pointer; font-weight:600; color:var(--ink); list-style:none; font-size:17px}
.nsh-faq summary::-webkit-details-marker{display:none}
.nsh-faq summary::before{content:"＋"; color:var(--gold); margin-right:10px; font-weight:700}
.nsh-faq details[open] summary::before{content:"－"}
.nsh-faq details p{margin:.7em 0 .2em}
.nsh-related{margin-top:2.6em; border-top:1px solid var(--line); padding-top:24px}
.nsh-related h2{margin-top:0}
.nsh-related-list{display:grid; gap:12px}
.nsh-related-list a{display:block; padding:14px 18px; border-radius:14px;
  background:var(--card); border:1px solid var(--line); color:var(--ink); font-weight:500}
.nsh-related-list a:hover{border-color:var(--gold); color:#fff}
.nsh-foot{border-top:1px solid var(--line); padding:30px 0 50px; color:var(--muted); font-size:14px}
.nsh-foot a{color:var(--ink-soft)}
.nsh-grid{display:grid; gap:16px; grid-template-columns:1fr}
@media(min-width:640px){.nsh-grid{grid-template-columns:1fr 1fr}}
.nsh-art-card{background:linear-gradient(180deg,var(--card),var(--bg-2));
  border:1px solid var(--line); border-radius:var(--radius); padding:22px; transition:.2s}
.nsh-art-card:hover{border-color:var(--gold); transform:translateY(-2px)}
.nsh-art-card h2{font-size:20px; margin:.1em 0 .4em; color:var(--ink)}
.nsh-art-card p{font-size:14.5px; margin-bottom:0}
.nsh-art-card a{color:inherit}
@media(max-width:520px){.nsh-nav-links{display:none}}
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
  <p style="margin:0">Liên hệ tư vấn — Zalo: <?= nsh_esc(NSH_ZALO) ?> &nbsp;·&nbsp; <a href="<?= nsh_esc(NSH_BLOG_URL) ?>">Kiến thức</a> &nbsp;·&nbsp; <a href="<?= nsh_esc(NSH_TOOL_URL) ?>">Tra cứu</a></p>
</div></footer>
</body>
</html>
<?php }
