<?php
/** Trang danh mục bài viết: /kien-thuc.php */
require __DIR__ . '/inc/seo_layout.php';
$articles = require __DIR__ . '/helpers/articles.php';

$jsonld = [[
    '@context' => 'https://schema.org',
    '@type'    => 'CollectionPage',
    'name'     => 'Kiến thức Nhân Số Học',
    'inLanguage' => 'vi',
    'url'      => NSH_BLOG_URL,
]];

nsh_render_head([
    'title'       => 'Kiến Thức Thần Số Học — Hướng Dẫn Tra Cứu & Giải Mã | ' . NSH_SITE_NAME,
    'description' => 'Tổng hợp bài viết hướng dẫn thần số học: cách tính con số chủ đạo, ý nghĩa các con số, biểu đồ ngày sinh, năm cá nhân — dễ hiểu cho người mới.',
    'canonical'   => NSH_BLOG_URL,
    'jsonld'      => $jsonld,
]);
?>
<nav class="nsh-crumbs"><a href="<?= nsh_esc(NSH_BASE_URL) ?>">Trang chủ</a> › <span>Kiến thức</span></nav>

<h1>Kiến thức Nhân Số Học</h1>
<p class="nsh-lead">Những bài viết dễ hiểu giúp bạn tự khám phá bản thân qua các con số. Bắt đầu từ đâu cũng được — mỗi bài đều dẫn bạn về công cụ tra cứu miễn phí.</p>

<?php nsh_cta_block('Chưa biết bắt đầu từ đâu? Hãy tra cứu thử ngay'); ?>

<?php
// Phân nhóm bài theo slug để danh mục gọn gàng
function nsh_group_of($slug) {
    if ($slug === 'bieu-do-giao-thoa-am-duong' || strpos($slug, 'bieu-do-giao-thoa-') === 0) return 'Phương pháp giao thoa âm–dương';
    if ($slug === 'nam-ca-nhan-nam-2026') return 'Năm cá nhân 2026';
    if (strpos($slug, 'nam-ca-nhan-') === 0 && strpos($slug, '-nam-2026') !== false) return 'Năm cá nhân 2026';
    if (strpos($slug, 'so-chu-dao-') === 0)     return 'Con số chủ đạo';
    if (strpos($slug, 'nam-ca-nhan-so-') === 0) return 'Năm cá nhân';
    if (in_array($slug, ['bieu-do-ngay-sinh-la-gi','mui-ten-bieu-do-ngay-sinh','mui-ten-trong-bieu-do-ngay-sinh','dinh-cao-than-so-hoc'])) return 'Biểu đồ ngày sinh';
    if (in_array($slug, ['so-linh-hon','so-bieu-dat'])) return 'Tên & các chỉ số khác';
    if (in_array($slug, ['than-so-hoc-tinh-yeu','nghe-nghiep-theo-than-so-hoc','y-nghia-ngay-sinh-trong-than-so-hoc','than-so-hoc-dung-ngay-sinh-am-hay-duong'])) return 'Ứng dụng & giải đáp';
    return 'Tổng quan & hướng dẫn';
}
$nshGroupsOrder = ['Phương pháp giao thoa âm–dương', 'Tổng quan & hướng dẫn', 'Ứng dụng & giải đáp', 'Con số chủ đạo', 'Biểu đồ ngày sinh', 'Năm cá nhân 2026', 'Năm cá nhân', 'Tên & các chỉ số khác'];
$nshByGroup = [];
foreach ($articles as $slug => $a) { $nshByGroup[nsh_group_of($slug)][$slug] = $a; }
?>

<?php foreach ($nshGroupsOrder as $g): ?>
  <?php if (empty($nshByGroup[$g])) continue; ?>
  <h2 style="margin-top:1.8em"><?= nsh_esc($g) ?></h2>
  <div class="nsh-grid">
    <?php foreach ($nshByGroup[$g] as $slug => $a): ?>
      <a class="nsh-art-card" href="<?= nsh_esc(nsh_article_url($slug)) ?>">
        <h2><?= nsh_esc($a['title']) ?></h2>
        <p><?= nsh_esc($a['intro']) ?></p>
      </a>
    <?php endforeach; ?>
  </div>
<?php endforeach; ?>

<?php nsh_render_foot();
