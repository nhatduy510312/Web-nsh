<?php
/**
 * Trang hiển thị một bài viết.  Dùng: /bai-viet.php?slug=than-so-hoc-la-gi
 * (Có thể viết lại thành URL đẹp /bai-viet/than-so-hoc-la-gi bằng .htaccess — xem HUONG-DAN-SEO.md)
 */
require __DIR__ . '/inc/seo_layout.php';
$articles = require __DIR__ . '/helpers/articles.php';

$slug = isset($_GET['slug']) ? preg_replace('/[^a-z0-9\-]/', '', $_GET['slug']) : '';

if ($slug === '' || !isset($articles[$slug])) {
    http_response_code(404);
    nsh_render_head([
        'title'       => 'Không tìm thấy bài viết — ' . NSH_SITE_NAME,
        'description' => 'Bài viết bạn tìm không tồn tại.',
        'canonical'   => NSH_BLOG_URL,
    ]);
    echo '<h1>Không tìm thấy bài viết</h1>';
    echo '<p>Bài viết bạn tìm có thể đã được đổi đường dẫn. Mời bạn xem <a href="' . nsh_esc(NSH_BLOG_URL) . '">danh mục kiến thức</a> hoặc <a href="' . nsh_esc(NSH_TOOL_URL) . '">tra cứu ngay</a>.</p>';
    nsh_render_foot();
    exit;
}

$a   = $articles[$slug];
$url = NSH_BASE_URL . '/bai-viet.php?slug=' . $slug;

/* ----- Xây các khối JSON-LD ----- */
$jsonld = [];

// Article
$jsonld[] = [
    '@context' => 'https://schema.org',
    '@type'    => 'Article',
    'headline' => $a['title'],
    'description' => $a['description'],
    'inLanguage'  => 'vi',
    'datePublished' => ($a['updated'] ?? date('Y-m-d')) . 'T08:00:00+07:00',
    'dateModified'  => ($a['updated'] ?? date('Y-m-d')) . 'T08:00:00+07:00',
    'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $url],
    'author'    => ['@type' => 'Organization', 'name' => NSH_SITE_NAME, 'url' => NSH_BASE_URL],
    'publisher' => [
        '@type' => 'Organization', 'name' => NSH_SITE_NAME,
        'logo'  => ['@type' => 'ImageObject', 'url' => NSH_LOGO_URL],
    ],
];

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

// FAQPage
if (!empty($a['faq'])) {
    $faqItems = [];
    foreach ($a['faq'] as $f) {
        $faqItems[] = [
            '@type' => 'Question',
            'name'  => $f['q'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
        ];
    }
    $jsonld[] = ['@context'=>'https://schema.org','@type'=>'FAQPage','mainEntity'=>$faqItems];
}

nsh_render_head([
    'title'       => $a['title'] . ' — ' . NSH_SITE_NAME,
    'description' => $a['description'],
    'canonical'   => $url,
    'type'        => 'article',
    'jsonld'      => $jsonld,
]);
?>

<nav class="nsh-crumbs">
  <a href="<?= nsh_esc(NSH_BASE_URL) ?>">Trang chủ</a> ›
  <a href="<?= nsh_esc(NSH_BLOG_URL) ?>">Kiến thức</a> ›
  <span><?= nsh_esc($a['title']) ?></span>
</nav>

<article>
  <h1><?= nsh_esc($a['title']) ?></h1>
  <div class="nsh-meta">Cập nhật: <?= nsh_esc(date('d/m/Y', strtotime($a['updated'] ?? 'now'))) ?> · <?= nsh_esc(NSH_SITE_NAME) ?></div>

  <?= $a['body'] ?>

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
        <a href="<?= nsh_esc(NSH_BASE_URL . '/bai-viet.php?slug=' . $rs) ?>"><?= nsh_esc($articles[$rs]['title']) ?></a>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>
</article>

<?php nsh_render_foot();
