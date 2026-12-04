<?php
function nsh_asset_url($path) {
    $updated = filemtime(dirname(__DIR__) . $path);
    return htmlspecialchars($path . '?v=' . $updated, ENT_QUOTES, 'UTF-8');
}

function nsh_assets() { ?>
<link rel="icon" href="/img/favicon.svg" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,600;1,600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= nsh_asset_url('/assets/site.css') ?>">
<?php }

function nsh_render_nav($section = '') { ?>
<a class="nsh-skip" href="#noi-dung">Đến nội dung chính</a>
<header class="nsh-nav">
  <div class="nsh-container nsh-nav-inner">
    <a class="nsh-brand" href="/"<?= $section === 'home' ? ' aria-current="page"' : '' ?>>
      <span class="nsh-mark" aria-hidden="true">✦</span>
      <span>Nhân Số Học</span>
    </a>
    <nav class="nsh-nav-links" aria-label="Điều hướng chính">
      <a href="/#tra-cuu">Công cụ</a>
      <a href="/kien-thuc.php"<?= $section === 'knowledge' ? ' aria-current="page"' : '' ?>>Kiến thức</a>
      <a class="nsh-nav-about" href="/gioi-thieu.php"<?= $section === 'about' ? ' aria-current="page"' : '' ?>>Phương pháp</a>
    </nav>
    <a class="nsh-button nsh-nav-cta" href="/#tra-cuu">Tra cứu miễn phí</a>
  </div>
</header>
<?php }

function nsh_site_footer($placement = 'article-footer') {
    require_once __DIR__ . '/support.php'; ?>
<footer class="nsh-foot">
  <div class="nsh-container">
    <div class="nsh-foot-main">
      <div>
        <a class="nsh-brand" href="/"><span class="nsh-mark" aria-hidden="true">✦</span> Nhân Số Học</a>
        <p>Công cụ tra cứu và thư viện hướng dẫn thần số học.</p>
      </div>
      <nav aria-label="Liên kết cuối trang">
        <a href="/#tra-cuu">Tra cứu</a>
        <a href="/kien-thuc.php">Kiến thức</a>
        <a href="/gioi-thieu.php">Giới thiệu và phương pháp</a>
        <a href="/chinh-sach-rieng-tu.php">Chính sách riêng tư</a>
        <a data-zalo-placement="<?= htmlspecialchars($placement, ENT_QUOTES, 'UTF-8') ?>" href="<?= NSH_ZALO_LINK ?>" target="_blank" rel="noopener">Zalo <?= NSH_ZALO_LABEL ?></a>
      </nav>
    </div>
    <div class="nsh-foot-end">© <?= date('Y') ?> Nhân Số Học</div>
  </div>
</footer>
<?php }
