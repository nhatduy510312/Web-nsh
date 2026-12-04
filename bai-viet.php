<?php
/**
 * Trang hiển thị một bài viết.  Dùng: /bai-viet.php?slug=than-so-hoc-la-gi
 * (Có thể viết lại thành URL đẹp /bai-viet/than-so-hoc-la-gi bằng .htaccess — xem HUONG-DAN-SEO.md)
 */
require __DIR__ . '/inc/seo_layout.php';
$articles = require __DIR__ . '/helpers/articles.php';

$slug = $_GET['slug'] ?? '';

if (!is_string($slug) || !isset($articles[$slug])) {
    http_response_code(404);
    nsh_render_head([
        'title'       => 'Không tìm thấy bài viết — ' . NSH_SITE_NAME,
        'description' => 'Bài viết bạn tìm không tồn tại.',
        'canonical'   => NSH_BLOG_URL,
        'robots'      => 'noindex, follow',
    ]);
    echo '<h1>Không tìm thấy bài viết</h1>';
    echo '<p>Bài viết bạn tìm có thể đã được đổi đường dẫn. Mời bạn xem <a href="' . nsh_esc(NSH_BLOG_URL) . '">danh mục kiến thức</a> hoặc <a href="' . nsh_esc(NSH_TOOL_URL) . '">tra cứu ngay</a>.</p>';
    nsh_render_foot();
    exit;
}

$a   = $articles[$slug];
$url = nsh_article_url($slug);
$imagePath = isset($a['image']) ? '/img/' . rawurlencode($a['image']) : null;
$imageUrl = $imagePath ? NSH_BASE_URL . $imagePath : null;

/* ----- Xây các khối JSON-LD ----- */
$jsonld = [];

// Article
$jsonld[] = [
    '@context' => 'https://schema.org',
    '@type'    => 'BlogPosting',
    'headline' => $a['title'],
    'description' => $a['description'],
    'inLanguage'  => 'vi',
    'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $url],
    'author'    => ['@type' => 'Organization', 'name' => NSH_SITE_NAME, 'url' => NSH_BASE_URL],
    'publisher' => [
        '@type' => 'Organization', 'name' => NSH_SITE_NAME,
        'logo'  => ['@type' => 'ImageObject', 'url' => NSH_LOGO_URL],
    ],
];
if (!empty($a['published'])) $jsonld[0]['datePublished'] = $a['published'];
if (!empty($a['updated'])) $jsonld[0]['dateModified'] = $a['updated'];
if ($imageUrl) $jsonld[0]['image'] = [$imageUrl];

// Breadcrumb
$jsonld[] = [
    '@context' => 'https://schema.org',
    '@type'    => 'BreadcrumbList',
    'itemListElement' => [
        ['@type'=>'ListItem','position'=>1,'name'=>'Trang chủ','item'=>NSH_BASE_URL],
        ['@type'=>'ListItem','position'=>2,'name'=>'Kiến thức','item'=>NSH_BLOG_URL],
        ['@type'=>'ListItem','position'=>3,'name'=>$a['title'],'item'=>$url],
    ],
];

nsh_render_head([
    'title'       => $a['title'] . ' — ' . NSH_SITE_NAME,
    'description' => $a['description'],
    'canonical'   => $url,
    'type'        => 'article',
    'image'       => $imageUrl,
    'image_alt'   => $a['image_alt'] ?? null,
    'jsonld'      => $jsonld,
]);
?>

<nav class="nsh-crumbs" aria-label="Đường dẫn">
  <a href="/">Trang chủ</a><span aria-hidden="true">›</span>
  <a href="/kien-thuc.php">Kiến thức</a><span aria-hidden="true">›</span>
  <span>Bài viết</span>
</nav>

<article>
  <header class="nsh-article-header">
    <h1><?= nsh_esc($a['title']) ?></h1>
    <p class="nsh-meta"><a href="/gioi-thieu.php"><?= nsh_esc(NSH_SITE_NAME) ?></a><?php if (!empty($a['updated'])): ?>
      · Cập nhật <time datetime="<?= nsh_esc($a['updated']) ?>"><?= nsh_esc(date('d/m/Y', strtotime($a['updated']))) ?></time>
    <?php endif; ?></p>
  </header>
  <?php if ($imagePath): ?>
    <figure class="nsh-article-image">
      <img src="<?= nsh_esc($imagePath) ?>" alt="<?= nsh_esc($a['image_alt'] ?? '') ?>" width="1200" height="630" fetchpriority="high">
    </figure>
  <?php endif; ?>

  <div class="nsh-article-body">
    <?= $a['body'] ?>
  </div>

  <?php nsh_cta_block(); ?>

  <?php if (!empty($a['faq'])): ?>
  <section class="nsh-faq">
    <h2>Câu hỏi thường gặp</h2>
    <?php foreach ($a['faq'] as $f): ?>
      <details>
        <summary><?= nsh_esc($f['q']) ?></summary>
        <p><?= nsh_esc($f['a']) ?></p>
      </details>
    <?php endforeach; ?>
  </section>
  <?php endif; ?>

  <?php
    $related = array_filter($a['related'] ?? [], fn($s) => isset($articles[$s]) && $s !== $slug);
    if ($related):
  ?>
  <section class="nsh-related">
    <h2>Bài viết liên quan</h2>
    <div class="nsh-related-list">
      <?php foreach ($related as $rs): ?>
        <a href="<?= nsh_esc(nsh_article_url($rs)) ?>"><?= nsh_esc($articles[$rs]['title']) ?></a>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>
</article>

<?php nsh_render_foot();
