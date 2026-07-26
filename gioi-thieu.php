<?php
require __DIR__ . '/inc/seo_layout.php';

$canonical = NSH_BASE_URL . '/gioi-thieu.php';
$jsonld = [[
    '@context' => 'https://schema.org',
    '@type' => 'AboutPage',
    '@id' => $canonical,
    'url' => $canonical,
    'name' => 'Giới thiệu và phương pháp — ' . NSH_SITE_NAME,
    'description' => 'Mục đích, phương pháp tính, nguyên tắc biên soạn và thông tin liên hệ của công cụ Nhân Số Học.',
    'inLanguage' => 'vi',
    'isPartOf' => ['@id' => NSH_BASE_URL . '/#website'],
]];

nsh_render_head([
    'title' => 'Giới thiệu & phương pháp — ' . NSH_SITE_NAME,
    'description' => 'Tìm hiểu mục đích, phương pháp tính, nguyên tắc biên soạn và người phụ trách nội dung của công cụ Nhân Số Học.',
    'canonical' => $canonical,
    'jsonld' => $jsonld,
]);
?>

<nav class="nsh-crumbs">
  <a href="<?= nsh_esc(NSH_BASE_URL) ?>">Trang chủ</a> ›
  <span>Giới thiệu &amp; phương pháp</span>
</nav>

<article>
  <h1>Giới thiệu &amp; phương pháp</h1>
  <p class="nsh-lead">Website được xây dựng để giúp người dùng tự khám phá các chỉ số nhân số học theo cách dễ hiểu, minh bạch phép tính và phù hợp với góc nhìn văn hóa Á Đông.</p>

  <h2>Công cụ này sử dụng phương pháp nào?</h2>
  <div class="nsh-card">
    <ul>
      <li><strong>Hệ Pythagoras:</strong> dùng ngày sinh và họ tên để tính con số chủ đạo, số linh hồn, số biểu đạt cùng các chỉ số liên quan.</li>
      <li><strong>Biểu đồ ngày sinh:</strong> sắp xếp các chữ số ngày sinh vào chín ô để quan sát số hiện diện, số thiếu và các trục.</li>
      <li><strong>Giao thoa âm–dương:</strong> lập riêng biểu đồ ngày dương và ngày âm tương ứng, sau đó kết hợp theo <a href="/bai-viet/bieu-do-giao-thoa-am-duong">phương pháp được công khai tại đây</a>.</li>
      <li><strong>Ngày trên giấy tờ:</strong> chỉ được dùng như một lớp tham khảo bổ sung khi khác ngày sinh thực tế.</li>
    </ul>
  </div>

  <h2>Nguyên tắc biên soạn</h2>
  <p>Nội dung ưu tiên giải thích cách tính trước khi diễn giải. Các bài viết phân biệt giữa dữ liệu đầu vào, kết quả phép tính và phần gợi ý ứng dụng. Khi công cụ hoặc phương pháp thay đổi, nội dung liên quan sẽ được rà soát và cập nhật ngày chỉnh sửa.</p>
  <p>Website không coi kết quả là lời tiên đoán chắc chắn, chẩn đoán tâm lý hay căn cứ duy nhất cho quyết định về sức khỏe, tài chính, pháp lý, nghề nghiệp và các mối quan hệ.</p>

  <h2>Liên hệ và góp ý</h2>
  <div class="nsh-card">
    <p><strong>Zalo:</strong> <a data-zalo-placement="about-page" href="https://zalo.me/0705926614" target="_blank" rel="noopener">0705 926 614</a></p>
    <p style="margin-bottom:0">Nếu phát hiện phép tính, nội dung hoặc đường dẫn chưa phù hợp, bạn có thể gửi thông tin qua Zalo để website kiểm tra và điều chỉnh.</p>
  </div>

  <h2>Giới hạn sử dụng</h2>
  <p>Kết quả mang tính tham khảo để tự suy ngẫm và đặt câu hỏi cho bản thân. Quyền quyết định luôn thuộc về bạn, dựa trên hoàn cảnh thực tế và tư vấn chuyên môn khi cần thiết.</p>
</article>

<?php nsh_render_foot(); ?>
