<?php
require __DIR__ . '/inc/seo_layout.php';
require __DIR__ . '/inc/forms.php';

nsh_render_head([
    'title' => 'Gợi ý đặt tên theo ngày sinh | Nhân Số Học',
    'description' => 'Nhập ngày sinh dương lịch, xem các con số còn thiếu trong biểu đồ giao thoa và thử tên để đối chiếu từng chữ cái.',
    'canonical' => NSH_BASE_URL . '/goi-y-ten.php',
    'styles' => ['/assets/home.css'],
    'scripts' => ['/date-input.js'],
]);
?>
<nav class="nsh-crumbs" aria-label="Đường dẫn"><a href="/">Trang chủ</a><span aria-hidden="true">›</span><span>Gợi ý đặt tên</span></nav>
<h1>Gợi ý đặt tên</h1>
<p class="nsh-lead">Xem những số còn thiếu trong biểu đồ ngày sinh rồi thử tên gọi để đối chiếu.</p>

<div class="nsh-calculator-card">
  <?php nsh_render_name_form(); ?>
</div>

<p class="nsh-tool-guide"><a href="/bai-viet/cach-dat-ten-theo-bieu-do-ngay-sinh">Cách thử tên theo biểu đồ ngày sinh</a></p>
<?php require_once __DIR__ . '/inc/support.php'; nsh_zalo_float(); ?>
<?php nsh_render_foot(false, 'tool-footer'); ?>
