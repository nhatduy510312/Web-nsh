<?php
require __DIR__ . '/inc/seo_layout.php';

$canonical = NSH_BASE_URL . '/chinh-sach-rieng-tu.php';
$jsonld = [[
    '@context' => 'https://schema.org',
    '@type' => 'WebPage',
    '@id' => $canonical,
    'url' => $canonical,
    'name' => 'Chính sách riêng tư — ' . NSH_SITE_NAME,
    'description' => 'Thông tin minh bạch về dữ liệu tra cứu, Google Analytics, xuất PDF và liên kết Zalo trên website.',
    'inLanguage' => 'vi',
    'dateModified' => '2026-07-26',
    'isPartOf' => ['@id' => NSH_BASE_URL . '/#website'],
]];

nsh_render_head([
    'title' => 'Chính sách riêng tư — ' . NSH_SITE_NAME,
    'description' => 'Cách website xử lý dữ liệu tra cứu, dữ liệu phân tích, file PDF tạm và liên kết ngoài như Zalo.',
    'canonical' => $canonical,
    'jsonld' => $jsonld,
]);
?>

<nav class="nsh-crumbs">
  <a href="<?= nsh_esc(NSH_BASE_URL) ?>">Trang chủ</a> ›
  <span>Chính sách riêng tư</span>
</nav>

<article>
  <h1>Chính sách riêng tư</h1>
  <div class="nsh-meta">Cập nhật: 26/07/2026</div>
  <p class="nsh-lead">Website chỉ yêu cầu những thông tin cần thiết để thực hiện phép tính. Ứng dụng không chủ động ghi họ tên hoặc ngày sinh bạn nhập vào cơ sở dữ liệu.</p>

  <h2>Dữ liệu bạn nhập vào công cụ</h2>
  <p>Họ tên, tên thường gọi và ngày sinh được gửi đến máy chủ để tạo kết quả ngay trong yêu cầu hiện tại. Website không yêu cầu tạo tài khoản và mã nguồn hiện tại không có chức năng lưu các dữ liệu tra cứu này vào cơ sở dữ liệu.</p>

  <h2>Khi xuất kết quả PDF</h2>
  <p>Hệ thống có thể tạo tệp HTML và PDF tạm thời trên máy chủ. Các tệp tạm được xóa sau khi PDF được gửi về trình duyệt hoặc khi việc tạo PDF thất bại.</p>

  <h2>Dữ liệu đo lường</h2>
  <p>Website sử dụng Google Analytics 4 để đo các hành vi như bắt đầu tra cứu, hoàn tất công cụ và bấm nút Zalo. Mã theo dõi của website không chủ động gửi họ tên, ngày sinh hoặc nội dung kết quả vào những sự kiện này.</p>
  <p>Nhà cung cấp hạ tầng và dịch vụ phân tích vẫn có thể xử lý dữ liệu kỹ thuật thông thường như địa chỉ IP, loại thiết bị, trình duyệt và thời điểm truy cập theo chính sách riêng của họ.</p>

  <h2>Liên kết Zalo và website bên ngoài</h2>
  <p>Khi bạn bấm liên kết Zalo, bạn rời website và việc trao đổi tiếp theo chịu sự điều chỉnh của Zalo. Chỉ gửi những thông tin bạn thấy cần thiết; bạn có thể che họ tên hoặc ngày sinh trên ảnh trước khi gửi.</p>

  <h2>Lựa chọn của bạn</h2>
  <ul>
    <li>Bạn có thể sử dụng nội dung kiến thức mà không nhập dữ liệu cá nhân.</li>
    <li>Bạn có thể chặn cookie hoặc công cụ đo lường trong cài đặt trình duyệt.</li>
    <li>Bạn có thể không dùng chức năng xuất PDF hoặc không gửi kết quả qua Zalo.</li>
  </ul>

  <h2>Liên hệ</h2>
  <p>Nếu có câu hỏi về chính sách này, vui lòng liên hệ <a data-zalo-placement="privacy-page" href="https://zalo.me/0705926614" target="_blank" rel="noopener">Zalo 0705 926 614</a>.</p>
</article>

<?php nsh_render_foot(); ?>
