<?php
require __DIR__ . '/inc/seo_layout.php';
$articles = require __DIR__ . '/helpers/articles.php';

$groups = [
    'thuc-hanh' => 'Hướng dẫn thực hành',
    'giao-thoa' => 'Giao thoa âm–dương',
    'bat-dau' => 'Kiến thức cơ bản',
    'chu-dao' => 'Con số chủ đạo',
    'bieu-do' => 'Biểu đồ ngày sinh',
    'nam-ca-nhan' => 'Năm cá nhân',
    'ho-ten' => 'Các chỉ số theo tên',
    'giai-dap' => 'Ứng dụng và giải đáp',
    'nam-2026' => 'Năm cá nhân 2026',
];

function nsh_article_group($slug, $article) {
    if (($article['group'] ?? '') === 'thuc-hanh') return 'thuc-hanh';
    if ($slug === 'bieu-do-giao-thoa-am-duong' || strpos($slug, 'bieu-do-giao-thoa-') === 0) return 'giao-thoa';
    if (strpos($slug, 'nam-ca-nhan-') === 0 && substr($slug, -5) === '-2026') return 'nam-2026';
    if (strpos($slug, 'so-chu-dao-') === 0 || $slug === 'y-nghia-con-so-chu-dao') return 'chu-dao';
    if (strpos($slug, 'nam-ca-nhan-so-') === 0 || $slug === 'cach-tinh-nam-ca-nhan') return 'nam-ca-nhan';
    if (in_array($slug, ['bieu-do-ngay-sinh-la-gi', 'mui-ten-bieu-do-ngay-sinh', 'mui-ten-trong-bieu-do-ngay-sinh', 'dinh-cao-than-so-hoc'], true)) return 'bieu-do';
    if (in_array($slug, ['so-linh-hon', 'so-bieu-dat'], true)) return 'ho-ten';
    if (in_array($slug, ['than-so-hoc-tinh-yeu', 'nghe-nghiep-theo-than-so-hoc', 'y-nghia-ngay-sinh-trong-than-so-hoc', 'than-so-hoc-dung-ngay-sinh-am-hay-duong'], true)) return 'giai-dap';
    return 'bat-dau';
}

$byGroup = [];
foreach ($articles as $slug => $article) {
    $byGroup[nsh_article_group($slug, $article)][$slug] = $article;
}
$groups = array_intersect_key($groups, $byGroup);

nsh_render_head([
    'title'       => 'Kiến thức thần số học và hướng dẫn tra cứu | ' . NSH_SITE_NAME,
    'description' => 'Tìm hướng dẫn đọc kết quả, tự tính con số chủ đạo, đọc biểu đồ giao thoa âm–dương, thử tên và xem năm cá nhân theo Nhân Số Học.',
    'canonical'   => NSH_BLOG_URL,
    'section'     => 'knowledge',
    'wide'        => true,
    'jsonld'      => [[
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => 'Kiến thức Nhân Số Học',
        'inLanguage' => 'vi',
        'url' => NSH_BLOG_URL,
    ]],
]);
?>
<nav class="nsh-crumbs" aria-label="Đường dẫn"><a href="/">Trang chủ</a><span aria-hidden="true">›</span><span>Kiến thức</span></nav>

<header class="nsh-library-intro">
  <h1>Kiến thức Nhân Số Học</h1>
  <p>Tìm cách tính và đọc các chỉ số trong báo cáo của bạn, từ con số chủ đạo đến biểu đồ giao thoa âm–dương và các chỉ số theo tên.</p>
</header>

<nav class="nsh-library-topics" aria-label="Chủ đề bài viết">
  <?php foreach ($groups as $id => $label): ?>
    <a href="#<?= nsh_esc($id) ?>"><?= nsh_esc($label) ?></a>
  <?php endforeach; ?>
</nav>

<?php foreach ($groups as $id => $label): ?>
  <section id="<?= nsh_esc($id) ?>" aria-labelledby="topic-<?= nsh_esc($id) ?>">
    <h2 id="topic-<?= nsh_esc($id) ?>"><?= nsh_esc($label) ?></h2>
    <div class="nsh-grid<?= $id === 'thuc-hanh' ? ' nsh-grid-practical' : '' ?>">
    <?php foreach ($byGroup[$id] as $slug => $article): ?>
      <a class="nsh-art-card" href="<?= nsh_esc(nsh_article_url($slug)) ?>">
        <h3><?= nsh_esc($article['title']) ?></h3>
        <p><?= nsh_esc($article['intro']) ?></p>
      </a>
    <?php endforeach; ?>
    </div>
  </section>
<?php endforeach; ?>

<?php nsh_cta_block('Tra cứu để đọc cùng báo cáo của bạn'); ?>
<?php nsh_render_foot(); ?>
