<?php
/* Cụm nội dung theo mùa. Sang năm, tạo seo_2027.php thay vì sửa kho bài viết lõi. */
$year = 2026;
$updated = '2026-07-15';
$guides = [
  1 => ['khởi đầu và tự chủ', 'Chọn một hướng ưu tiên, mở dự án mới và tự chịu trách nhiệm với lựa chọn của mình.', 'Bắt đầu dự án đã trì hoãn; đặt mốc 90 ngày; ưu tiên một mục tiêu lớn.', 'Nôn nóng hoặc tự làm mọi việc đến kiệt sức.', 'Chủ động đề xuất ý tưởng và xây nền cho hướng đi dài hạn.', 'Nói rõ nhu cầu độc lập, đồng thời lắng nghe người kia.'],
  2 => ['hợp tác và kiên nhẫn', 'Tiến triển đều đặn nhờ sự tinh tế, lắng nghe và những quan hệ đáng tin cậy.', 'Vun đắp một vài quan hệ quan trọng; nói rõ kỳ vọng; chia mục tiêu thành bước nhỏ.', 'Im lặng chịu đựng hoặc phụ thuộc vào sự công nhận.', 'Phối hợp, hoàn thiện quy trình và làm cầu nối giữa các thành viên.', 'Xây an toàn bằng đối thoại dịu dàng và ranh giới lành mạnh.'],
  3 => ['biểu đạt và sáng tạo', 'Biến ý tưởng thành sản phẩm cụ thể và kết nối với những người truyền cảm hứng.', 'Duy trì một kênh biểu đạt; hoàn thành một sản phẩm nhỏ; giữ lịch làm việc rõ ràng.', 'Phân tán, hứa quá nhiều hoặc né việc quan trọng.', 'Tốt cho truyền thông, nội dung, bán hàng và thuyết trình.', 'Trò chuyện cởi mở giúp tình cảm ấm lên; đừng né vấn đề nghiêm túc.'],
  4 => ['xây nền tảng và kỷ luật', 'Sắp xếp lại tài chính, sức khỏe và quy trình để cuộc sống bền vững hơn.', 'Lập ngân sách; chuẩn hóa một quy trình; giữ lịch sinh hoạt ổn định.', 'Kiểm soát mọi chi tiết, làm việc quá sức hoặc sợ tiến độ chậm.', 'Hoàn thiện chuyên môn, hệ thống hóa công việc và tạo nền móng dài hạn.', 'Quan tâm bằng việc làm thiết thực, nhưng vẫn cần linh hoạt và vui vẻ.'],
  5 => ['thay đổi và trải nghiệm', 'Học điều mới, thử cách làm khác và mở rộng trải nghiệm trong giới hạn rõ ràng.', 'Dành thời gian học mới; thử bằng dự án nhỏ; kiểm tra hướng đi mỗi tuần.', 'Quyết định bốc đồng hoặc bỏ dở giữa chừng.', 'Mở rộng mạng lưới, thử vai trò mới và quản trị rủi ro.', 'Tôn trọng không gian riêng, tạo trải nghiệm chung và minh bạch.'],
  6 => ['trách nhiệm và gắn kết', 'Tạo môi trường sống hài hòa, làm rõ cam kết và chăm sóc những điều quan trọng.', 'Chia sẻ trách nhiệm; chăm chút nhà cửa hoặc quan hệ; chăm sóc bản thân đều đặn.', 'Ôm hết việc hoặc cố sửa chữa mọi người xung quanh.', 'Phù hợp với dịch vụ, chăm sóc khách hàng và cố vấn.', 'Làm rõ cam kết, cùng giải quyết việc chung và xây tin cậy.'],
  7 => ['chiêm nghiệm và đào sâu', 'Chậm lại để học sâu, đánh giá hướng đi và bồi dưỡng đời sống nội tâm.', 'Học một chủ đề quan trọng; ghi chép bài học; bảo vệ thời gian yên tĩnh.', 'Tự cô lập, suy nghĩ quá mức hoặc đòi kết quả tức thì.', 'Tốt cho nghiên cứu, nâng chuyên môn và rà soát chiến lược.', 'Nói rõ nhu cầu có không gian riêng để tránh hiểu lầm.'],
  8 => ['thành tựu và quản trị nguồn lực', 'Phát triển năng lực lãnh đạo, mục tiêu tài chính và trách nhiệm với quyền hạn.', 'Đàm phán dựa trên số liệu; theo dõi dòng tiền; rèn kỹ năng giao việc.', 'Đánh đổi sức khỏe hay quan hệ vì thành tích.', 'Thuận lợi cho quản lý, kinh doanh và mục tiêu tài chính có kỷ luật.', 'Đi cùng thành công bên ngoài bằng sự hiện diện và tôn trọng.'],
  9 => ['hoàn tất và buông bỏ', 'Khép lại việc đã đến hạn, tổng kết bài học và dọn chỗ cho chu kỳ mới.', 'Hoàn thành việc kéo dài; dọn lịch và cam kết; chia sẻ kinh nghiệm.', 'Bám vào điều đã hết giá trị hoặc khởi động quá nhiều cam kết lớn.', 'Tổng kết, bàn giao, làm mới định hướng và hoàn thiện việc dang dở.', 'Thành thật về điều cần chữa lành hoặc khép lại, đi cùng ranh giới.'],
];
$pages = [];
$links = '';
foreach ($guides as $n => $g) {
  $slug = 'nam-ca-nhan-' . $n . '-nam-' . $year;
  $links .= '<li><a href="/bai-viet/' . $slug . '">Năm cá nhân số ' . $n . ' năm ' . $year . '</a></li>';
  $pages[$slug] = [
    'title' => 'Năm Cá Nhân Số ' . $n . ' Năm ' . $year . ': Nên Làm Gì?',
    'description' => 'Năm cá nhân số ' . $n . ' năm ' . $year . ' có ý nghĩa gì? Gợi ý trọng tâm công việc, tình cảm và điều cần lưu ý để bạn chủ động hơn.',
    'keyword' => 'năm cá nhân số ' . $n . ' năm ' . $year,
    'updated' => $updated,
    'intro' => 'Ý nghĩa năm cá nhân số ' . $n . ' trong năm ' . $year . ': ' . $g[0] . '.',
    'body' => '<p class="nsh-lead">Nếu bạn đang ở <strong>năm cá nhân số ' . $n . ' trong năm ' . $year . '</strong>, chủ đề nổi bật là <strong>' . $g[0] . '</strong>. ' . $g[1] . ' Đây là góc nhìn tham khảo để lập kế hoạch, không phải dự đoán chắc chắn.</p><h2>Nên tập trung vào đâu?</h2><ul><li>' . str_replace('; ', '</li><li>', $g[2]) . '</li></ul><h2>Công việc và tài chính</h2><p>' . $g[4] . ' Hãy ưu tiên quyết định phù hợp với hoàn cảnh và dữ liệu thực tế.</p><h2>Tình cảm và các mối quan hệ</h2><p>' . $g[5] . '</p><h2>Điều cần lưu ý</h2><p>' . $g[3] . '</p><h2>Làm sao biết bạn có đúng năm cá nhân này?</h2><p>Năm cá nhân được tính từ ngày, tháng sinh và năm dương lịch hiện tại. Bạn có thể tra cứu để xem thêm biểu đồ ngày sinh và các chỉ số liên quan.</p>',
    'faq' => [
      ['q' => 'Năm cá nhân số ' . $n . ' năm ' . $year . ' có áp dụng cho tất cả mọi người không?', 'a' => 'Không. Mỗi người có năm cá nhân khác nhau theo ngày và tháng sinh. Bạn nên tính từ ngày sinh của mình trước khi đọc luận giải.'],
      ['q' => 'Có nên dựa hoàn toàn vào năm cá nhân để ra quyết định không?', 'a' => 'Không. Đây là gợi ý để tự nhìn lại. Các quyết định về sức khỏe, tài chính, pháp lý và nghề nghiệp cần dựa trên thông tin chuyên môn và hoàn cảnh thực tế.'],
    ],
    'related' => ['nam-ca-nhan-nam-2026', 'cach-tinh-nam-ca-nhan', 'nam-ca-nhan-so-' . $n],
  ];
}
$pages['nam-ca-nhan-nam-2026'] = [
  'title' => 'Năm Cá Nhân 2026: Cách Tính Và Ý Nghĩa Từng Con Số',
  'description' => 'Cách tính năm cá nhân 2026 từ ngày sinh và ý nghĩa năm cá nhân số 1 đến 9. Xem chủ đề nên tập trung trong năm 2026.',
  'keyword' => 'năm cá nhân 2026', 'updated' => $updated,
  'intro' => 'Hướng dẫn tính năm cá nhân 2026 và chọn bài luận giải phù hợp với con số của bạn.',
  'body' => '<p class="nsh-lead">Năm cá nhân giúp bạn nhìn năm 2026 theo một chủ đề phát triển: khởi đầu, hợp tác, sáng tạo, xây nền, thay đổi, trách nhiệm, đào sâu, thành tựu hoặc hoàn tất. Hãy dùng nó như một khung tham khảo để đặt mục tiêu.</p><h2>Cách tính năm cá nhân 2026</h2><p>Cộng ngày sinh, tháng sinh và các chữ số của năm 2026 (2 + 0 + 2 + 6 = 10), rồi rút gọn theo hệ thống bạn đang dùng. Công cụ tra cứu sẽ tính tự động và hiển thị các chỉ số liên quan.</p><h2>Ý nghĩa theo từng số</h2><ul>' . $links . '</ul><h2>Dùng kết quả thế nào cho hữu ích?</h2><p>Chọn một đến ba mục tiêu phù hợp chủ đề của năm, kiểm tra lại mỗi tháng và điều chỉnh theo tình hình thực tế. Kết quả không thay thế tư vấn chuyên môn hay quyết định cá nhân của bạn.</p>',
  'faq' => [
    ['q' => 'Năm cá nhân 2026 tính theo ngày sinh âm hay dương?', 'a' => 'Theo cách tính Pythagoras trên website, bạn dùng ngày sinh dương lịch.'],
    ['q' => 'Khi nào năm cá nhân 2026 kết thúc?', 'a' => 'Nhiều cách diễn giải tính theo năm dương lịch; một số trường phái quy về chu kỳ từ sinh nhật đến sinh nhật. Điều quan trọng là chọn một quy ước và dùng nhất quán.'],
  ],
  'related' => ['cach-tinh-nam-ca-nhan', 'than-so-hoc-la-gi', 'y-nghia-con-so-chu-dao'],
];
return $pages;