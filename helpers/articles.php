<?php
/**
 * Kho bài viết. Mỗi bài là một phần tử trong mảng, khóa = slug (đường dẫn).
 * Thêm bài mới = thêm một phần tử. bai-viet.php và sitemap.php tự đọc từ đây.
 *
 * Trường dữ liệu:
 *   title       : tiêu đề (dùng cho thẻ <title> + H1 + og:title)
 *   description : meta description (~150–160 ký tự, có chứa từ khóa chính)
 *   keyword     : từ khóa chính (ghi chú nội bộ)
 *   updated     : ngày cập nhật (YYYY-MM-DD) cho JSON-LD
 *   intro       : đoạn dẫn ngắn (hiển thị ở trang danh mục + làm lead)
 *   body        : nội dung HTML (h2/h3/p/ul...)
 *   faq         : mảng [['q'=>..., 'a'=>...], ...] -> sinh FAQPage schema + accordion
 *   related     : mảng slug bài liên quan
 */
$NSH_STATIC = [

/* ===================================================================== */
'than-so-hoc-la-gi' => [
  'title'       => 'Thần Số Học (Nhân Số Học) Là Gì? Hướng Dẫn Từ A–Z Cho Người Mới',
  'description' => 'Thần số học (Nhân số học) là gì, bắt nguồn từ đâu và dùng để làm gì? Giải thích dễ hiểu về các chỉ số quan trọng và cách bắt đầu khám phá bản thân.',
  'keyword'     => 'thần số học là gì',
  'updated'     => '2026-06-26',
  'intro'       => 'Thần số học là cách dùng các con số từ ngày sinh và họ tên để hiểu tính cách, tiềm năng và hướng đi của một người. Bài viết giải thích trọn vẹn cho người mới bắt đầu.',
  'body'        => <<<HTML
<p class="nsh-lead">Nói gọn lại: thần số học là cách dùng những con số rút ra từ ngày sinh và họ tên để soi chiếu tính cách, điểm mạnh, điểm yếu và con đường phát triển của một người. Nó không phải bói toán đoán định tương lai, mà giống một tấm bản đồ giúp bạn hiểu chính mình rõ hơn.</p>

<h2>Thần số học bắt nguồn từ đâu?</h2>
<p>Hệ thống phổ biến nhất hiện nay dựa trên tư tưởng của nhà toán học Hy Lạp cổ đại Pythagoras, người tin rằng mỗi con số mang một loại "rung động" và ý nghĩa riêng. Vì vậy nó thường được gọi là <strong>thần số học Pythagoras</strong>. Khi du nhập vào Việt Nam, nhiều người chọn cách gọi <strong>"Nhân số học"</strong> để nhấn mạnh rằng đây là công cụ tìm hiểu con người, mang tính tham khảo và phát triển bản thân, chứ không phải mê tín.</p>

<h2>Thần số học khác gì với cung hoàng đạo?</h2>
<p>Cung hoàng đạo dựa vào thời điểm sinh và vị trí các hành tinh. Thần số học thì chỉ cần hai dữ kiện đơn giản: <strong>ngày tháng năm sinh</strong> và <strong>họ tên</strong>. Từ đó, mỗi chỉ số được tính bằng phép cộng và rút gọn các con số. Cách tiếp cận này dễ kiểm chứng, dễ tự làm, và không đòi hỏi bạn phải tin vào điều gì siêu nhiên — bạn hoàn toàn có thể coi nó như một công cụ phản chiếu để suy ngẫm.</p>

<h2>Những chỉ số quan trọng nhất</h2>
<p>Một bản đồ thần số học đầy đủ gồm nhiều chỉ số, nhưng đây là những con số bạn nên biết trước:</p>
<ul>
  <li><strong>Con số chủ đạo (số đường đời):</strong> tính từ toàn bộ ngày sinh — phản ánh con đường và bài học lớn của cuộc đời. Đây là chỉ số quan trọng nhất.</li>
  <li><strong>Biểu đồ ngày sinh:</strong> sơ đồ 9 ô thể hiện những con số bạn có nhiều hay thiếu — cho thấy thiên hướng tự nhiên và những điểm cần bù đắp.</li>
  <li><strong>Số linh hồn và số biểu đạt:</strong> tính từ họ tên — một bên là mong muốn sâu thẳm bên trong, một bên là cách bạn thể hiện ra ngoài.</li>
  <li><strong>Năm cá nhân:</strong> chỉ số thay đổi theo từng năm, gợi ý chủ đề năng lượng của giai đoạn bạn đang sống.</li>
</ul>

<h2>Thần số học dùng để làm gì?</h2>
<p>Giá trị thật của thần số học không nằm ở việc "tiên đoán", mà ở chỗ giúp bạn:</p>
<ul>
  <li>Hiểu vì sao mình hay phản ứng theo một kiểu nhất định, từ đó bớt khắt khe với bản thân.</li>
  <li>Nhận ra điểm mạnh bẩm sinh để chọn nghề, chọn môi trường phù hợp hơn.</li>
  <li>Hiểu sự khác biệt giữa mình và người thân, đồng nghiệp để giao tiếp khéo hơn.</li>
  <li>Có một điểm tựa để suy ngẫm khi đứng trước những quyết định quan trọng.</li>
</ul>
<p>Hãy luôn nhớ một điều: con số chỉ là gợi ý tham khảo. Bạn vẫn là người quyết định cuộc đời mình.</p>

<h2>Bắt đầu thế nào?</h2>
<p>Cách nhanh nhất là để máy tính giúp bạn. Thay vì cộng tay từng con số và tra bảng ý nghĩa, bạn chỉ cần nhập họ tên và ngày sinh, công cụ sẽ tính toàn bộ chỉ số cùng phần luận giải chi tiết trong vài giây.</p>

<h2>Khám phá thêm các chỉ số</h2>
<ul>
  <li><a href="bai-viet.php?slug=so-linh-hon">Số linh hồn</a> — mong muốn sâu thẳm bên trong bạn</li>
  <li><a href="bai-viet.php?slug=so-bieu-dat">Số biểu đạt</a> — cách bạn thể hiện mình ra bên ngoài</li>
</ul>
HTML,
  'faq'         => [
    ['q'=>'Thần số học và nhân số học có khác nhau không?', 'a'=>'Về cơ bản là cùng một hệ thống dựa trên Pythagoras. "Nhân số học" là cách gọi được nhiều người Việt ưa dùng để nhấn mạnh tính ứng dụng vào việc hiểu con người, tránh hiểu lầm là mê tín.'],
    ['q'=>'Thần số học có chính xác không?', 'a'=>'Thần số học là công cụ tham khảo để khám phá bản thân, không phải khoa học dự đoán tương lai. Nhiều người thấy phần mô tả tính cách khá đúng, nhưng nên dùng nó như gợi ý để suy ngẫm thay vì chân lý tuyệt đối.'],
    ['q'=>'Tôi cần thông tin gì để tra cứu?', 'a'=>'Chỉ cần họ tên và ngày tháng năm sinh. Một số chỉ số dùng ngày sinh dương lịch, một số dùng tên — công cụ sẽ hướng dẫn bạn nhập đầy đủ.'],
  ],
  'related'     => ['cach-tinh-con-so-chu-dao', 'bieu-do-ngay-sinh-la-gi', 'than-so-hoc-tinh-yeu', 'nghe-nghiep-theo-than-so-hoc'],
],

/* ===================================================================== */
'cach-tinh-con-so-chu-dao' => [
  'title'       => 'Cách Tính Con Số Chủ Đạo (Số Đường Đời) Chuẩn Và Dễ Hiểu',
  'description' => 'Hướng dẫn cách tính con số chủ đạo theo đúng quy ước của công cụ: giữ số 10, 11, 22, 33, 44, kèm ví dụ và lỗi thường gặp.',
  'keyword'     => 'cách tính con số chủ đạo',
  'updated'     => '2026-07-26',
  'intro'       => 'Con số chủ đạo là chỉ số quan trọng nhất trong thần số học. Bài viết hướng dẫn cách tính chuẩn từ ngày sinh kèm ví dụ và những lưu ý hay bị nhầm.',
  'body'        => <<<HTML
<p class="nsh-lead">Con số chủ đạo — còn gọi là <strong>số đường đời</strong> (Life Path Number) — được tính từ ngày tháng năm sinh và là con số quan trọng nhất trong thần số học. Cách tính rất đơn giản, bạn hoàn toàn làm tay được.</p>

<h2>Công thức tính con số chủ đạo</h2>
<p>Nguyên tắc: cộng tất cả các chữ số trong <strong>ngày sinh dương lịch thực tế</strong>, sau đó rút gọn theo đúng quy ước của website. Công cụ giữ các kết quả từ <strong>2 đến 11</strong> và các trường hợp <strong>22, 33, 44</strong>; vì vậy số 10 không tiếp tục rút thành số 1.</p>
<div class="nsh-card">
  <p style="margin:0"><strong>Bước 1.</strong> Lấy ngày sinh dương lịch thực tế. Nếu ngày trên giấy tờ khác ngày sinh thực tế, hãy nhập riêng vào ô ngày giấy tờ của công cụ.</p>
  <p style="margin:.6em 0 0"><strong>Bước 2.</strong> Cộng từng chữ số riêng lẻ của ngày, tháng và năm.</p>
  <p style="margin:.6em 0 0"><strong>Bước 3.</strong> Nếu tổng chưa thuộc nhóm 2–11, 22, 33 hoặc 44, tiếp tục cộng các chữ số của tổng rồi kiểm tra lại.</p>
</div>

<h2>Ví dụ cụ thể</h2>
<p>Giả sử bạn sinh ngày <strong>15/07/1995</strong>:</p>
<ul>
  <li>Cộng tất cả: 1 + 5 + 0 + 7 + 1 + 9 + 9 + 5 = <strong>37</strong></li>
  <li>Rút gọn tiếp: 3 + 7 = <strong>10</strong></li>
</ul>
<p>Vậy con số chủ đạo theo quy ước của công cụ trên website là <strong>10</strong>. Không cộng tiếp 1 + 0 vì hệ thống giữ số 10 như một kết quả độc lập.</p>

<h2>Vì sao công cụ giữ số 10, 11, 22, 33 và 44?</h2>
<p>Website đang dùng dải con số chủ đạo từ <strong>2 đến 11</strong>, đồng thời giữ nguyên các tổng <strong>22, 33 và 44</strong>. Trong đó 11, 22, 33 và 44 thường được một số trường phái gọi là các con số bậc thầy; số 10 là một kết quả riêng trong quy ước 2–11 của website.</p>
<p>Các trường phái có thể dùng quy tắc khác: có nơi rút hoàn toàn về 1–9, có nơi giữ 11 và 22, có nơi giữ thêm 10, 33 hoặc 44. Vì vậy hai công cụ có thể cho kết quả khác nhau dù cùng bắt đầu từ một ngày sinh. Khi đọc nội dung trên website này, hãy dùng nhất quán quy tắc 2–11 cùng 22, 33 và 44.</p>

<h2>Những lỗi hay gặp khi tính tay</h2>
<ul>
  <li><strong>Nhập ngày âm vào công thức dành cho ngày dương.</strong> Công cụ trên website tính riêng biểu đồ dương, tự chuyển đổi biểu đồ âm rồi kết hợp chúng trong biểu đồ giao thoa.</li>
  <li><strong>Cộng cả cụm số.</strong> Phải cộng từng chữ số riêng lẻ (1+9+9+5), không cộng nguyên năm (1995).</li>
  <li><strong>Rút gọn số 10 thành 1.</strong> Theo quy ước của website, số 10 được giữ nguyên.</li>
  <li><strong>Rút gọn nhầm các số được giữ nguyên.</strong> Khi gặp 11, 22, 33 hoặc 44, công cụ dừng rút gọn.</li>
  <li><strong>Sai một chữ số ở năm sinh</strong> khiến cả kết quả lệch — nên kiểm tra kỹ.</li>
</ul>

<h2>Cách nhanh và chắc chắn nhất</h2>
<p>Để tránh mọi nhầm lẫn, bạn có thể để công cụ tính tự động. Nó cũng tính luôn cả những chỉ số khác như biểu đồ ngày sinh, số linh hồn, năm cá nhân — những thứ một con số chủ đạo đơn lẻ không thể nói hết.</p>
HTML,
  'faq'         => [
    ['q'=>'Con số chủ đạo và số đường đời có giống nhau không?', 'a'=>'Có, đây là hai tên gọi của cùng một chỉ số (Life Path Number), tính từ ngày tháng năm sinh.'],
    ['q'=>'Ngày 15/07/1995 có con số chủ đạo là 1 hay 10?', 'a'=>'Theo quy ước của công cụ trên website, tổng 37 được rút thành 10 và dừng lại, nên kết quả là số chủ đạo 10. Một số hệ thống rút tiếp 10 thành 1 nên có thể cho kết quả khác.'],
    ['q'=>'Tại sao hai trang web cho kết quả con số chủ đạo khác nhau?', 'a'=>'Vì các trường phái có quy ước rút gọn khác nhau. Website này giữ dải 2–11 cùng các trường hợp 22, 33 và 44; một số nơi lại rút hoàn toàn về 1–9.'],
    ['q'=>'Tôi nên dùng ngày sinh âm hay dương lịch?', 'a'=>'Hãy nhập ngày sinh dương thực tế. Công cụ sẽ tự chuyển sang ngày âm tương ứng, lập hai biểu đồ riêng và kết hợp chúng trong biểu đồ giao thoa âm–dương.'],
  ],
  'related'     => ['y-nghia-con-so-chu-dao', 'than-so-hoc-dung-ngay-sinh-am-hay-duong', 'y-nghia-ngay-sinh-trong-than-so-hoc', 'than-so-hoc-la-gi'],
],

/* ===================================================================== */
'y-nghia-con-so-chu-dao' => [
  'title'       => 'Ý Nghĩa Con Số Chủ Đạo 2–11, 22, 33 Và 44',
  'description' => 'Giải mã ý nghĩa con số chủ đạo từ 2 đến 11 cùng các trường hợp đặc biệt 22/4, 33/6 và 44/8: điểm mạnh, thử thách và định hướng phát triển.',
  'keyword'     => 'ý nghĩa con số chủ đạo',
  'updated'     => '2026-07-26',
  'intro'       => 'Mỗi con số chủ đạo mang một nhóm khuynh hướng riêng. Bảng tổng quan các số 2–11 và các trường hợp đặc biệt 22/4, 33/6, 44/8 theo đúng quy ước của công cụ.',
  'body'        => <<<HTML
<p class="nsh-lead">Sau khi đã biết con số chủ đạo của mình, đây là phần thú vị nhất: mỗi con số kể một câu chuyện riêng về tính cách và con đường của bạn. Dưới đây là bản tổng quan ngắn gọn cho từng con số.</p>

<h2>Ý nghĩa từng con số chủ đạo</h2>
<h3>Số 1 — Người tiên phong</h3>
<p>Độc lập, quyết đoán, giàu ý chí và thích dẫn đầu. Điểm mạnh là sáng tạo và tự tin; mặt cần lưu ý là dễ bướng và ngại nhờ vả người khác. Hợp với vai trò khởi xướng, lãnh đạo, tự kinh doanh.</p>
<h3>Số 2 — Người kết nối</h3>
<p>Nhạy cảm, hòa giải, giàu trực giác và biết lắng nghe. Mạnh ở khả năng dung hòa và hợp tác; cần giữ cho mình không quá phụ thuộc cảm xúc người khác. Hợp với công việc về con người, ngoại giao, chăm sóc.</p>
<h3>Số 3 — Người truyền cảm hứng</h3>
<p>Vui vẻ, sáng tạo, giao tiếp tốt và lạc quan. Mạnh về biểu đạt và nghệ thuật; cần tránh hời hợt, làm nhiều thứ dở dang. Hợp với sáng tạo nội dung, truyền thông, biểu diễn.</p>
<h3>Số 4 — Người xây dựng</h3>
<p>Kỷ luật, thực tế, đáng tin và kiên trì. Mạnh ở sự bền bỉ và tổ chức; cần tránh cứng nhắc, ngại thay đổi. Hợp với kỹ thuật, quản lý, tài chính, những việc đòi hỏi nền tảng vững.</p>
<h3>Số 5 — Người tự do</h3>
<p>Linh hoạt, ham khám phá, thích trải nghiệm và thay đổi. Mạnh về khả năng thích nghi; cần học sự kiên định để không bỏ cuộc giữa chừng. Hợp với công việc di chuyển nhiều, sáng tạo, ít gò bó.</p>
<h3>Số 6 — Người chăm sóc</h3>
<p>Trách nhiệm, ấm áp, yêu thương và coi trọng gia đình. Mạnh ở tình cảm và sự tận tâm; cần tránh ôm đồm và hy sinh quá mức. Hợp với giáo dục, y tế, tư vấn, quản lý nhân sự.</p>
<h3>Số 7 — Người tìm kiếm</h3>
<p>Nội tâm, sâu sắc, thích phân tích và tìm hiểu chân lý. Mạnh ở tư duy và trực giác; cần tránh xa cách, khép kín. Hợp với nghiên cứu, chuyên môn sâu, lĩnh vực tri thức.</p>
<h3>Số 8 — Người kiến tạo quyền lực</h3>
<p>Tham vọng, bản lĩnh, tư duy kinh doanh và khát khao thành tựu. Mạnh về quản trị và tài chính; cần cân bằng giữa công việc và đời sống tinh thần. Hợp với kinh doanh, quản lý, đầu tư.</p>
<h3>Số 9 — Người nhân ái</h3>
<p>Lý tưởng, vị tha, giàu lòng trắc ẩn và hướng tới cộng đồng. Mạnh ở tầm nhìn rộng và sự bao dung; cần học cách đặt ranh giới cho bản thân. Hợp với hoạt động xã hội, nghệ thuật, dẫn dắt.</p>

<h2>Các con số bậc thầy</h2>
<h3>Số 11 — Trực giác</h3>
<p>Mang năng lượng của số 2 nhưng mạnh hơn: trực giác nhạy bén, giàu cảm hứng tinh thần, có khả năng truyền cảm hứng cho người khác.</p>
<h3>Số 22 — Nhà kiến tạo lớn</h3>
<p>Mang năng lượng của số 4 ở cấp độ cao: khả năng biến những ý tưởng lớn thành hiện thực, tiềm năng tạo ra điều có quy mô.</p>
<h3>Số 33 — Người thầy</h3>
<p>Mang năng lượng của số 6 nâng cao: tình yêu thương vô điều kiện và sứ mệnh dẫn dắt, nâng đỡ người khác. Đây là con số rất hiếm.</p>
<h3>Số 44 — Nhà kiến tạo bền vững</h3>
<p>Mang nền tảng của số 8 ở cường độ cao: có tiềm năng tổ chức nguồn lực, xây hệ thống và biến tầm nhìn lớn thành giá trị thực tế lâu dài. Bài học quan trọng là dùng năng lực quản trị có đạo đức, biết hợp tác và không đánh đổi sức khỏe hay các mối quan hệ để chạy theo thành tựu.</p>

<div class="nsh-card">
  <p style="margin:0">Mỗi con số đều có hai mặt: phiên bản tích cực khi bạn sống đúng năng lượng, và phiên bản tiêu cực khi đi chệch hướng. Bản luận giải chi tiết cho riêng bạn sẽ chỉ rõ cả hai, cùng cách phát huy điểm mạnh.</p>
</div>

<h2>Đọc chi tiết từng con số chủ đạo</h2>
<p>Theo quy ước tính dùng trên trang này, con số chủ đạo chạy từ 2 đến 11 và giữ lại các trường hợp đặc biệt 22/4, 33/6, 44/8. Bấm vào con số của bạn để xem luận giải đầy đủ:</p>
<ul>
  <li><a href="bai-viet.php?slug=so-chu-dao-2">Số chủ đạo 2</a> — người kết nối, nhạy cảm</li>
  <li><a href="bai-viet.php?slug=so-chu-dao-3">Số chủ đạo 3</a> — tư duy bén nhạy</li>
  <li><a href="bai-viet.php?slug=so-chu-dao-4">Số chủ đạo 4</a> — óc thực tế, làm giỏi</li>
  <li><a href="bai-viet.php?slug=so-chu-dao-5">Số chủ đạo 5</a> — viên ngọc cần toả sáng</li>
  <li><a href="bai-viet.php?slug=so-chu-dao-6">Số chủ đạo 6</a> — khả năng sáng tạo mạnh</li>
  <li><a href="bai-viet.php?slug=so-chu-dao-7">Số chủ đạo 7</a> — tiền hung hậu kiết</li>
  <li><a href="bai-viet.php?slug=so-chu-dao-8">Số chủ đạo 8</a> — độc lập, tự chủ</li>
  <li><a href="bai-viet.php?slug=so-chu-dao-9">Số chủ đạo 9</a> — trách nhiệm, lý tưởng</li>
  <li><a href="bai-viet.php?slug=so-chu-dao-10">Số chủ đạo 10</a> — dễ thích nghi, dễ thay đổi</li>
  <li><a href="bai-viet.php?slug=so-chu-dao-11">Số chủ đạo 11</a> — vốn tâm linh đặc biệt</li>
  <li><a href="bai-viet.php?slug=so-chu-dao-22">Số chủ đạo 22/4</a> — nếu biết là Vua thì thành Vua</li>
  <li><a href="bai-viet.php?slug=so-chu-dao-33">Số chủ đạo 33/6</a> — bậc thầy của những bậc thầy, người chữa lành</li>
  <li><a href="bai-viet.php?slug=so-chu-dao-44">Số chủ đạo 44/8</a> — nhà kiến tạo, tạo giá trị bền vững</li>
</ul>
HTML,
  'faq'         => [
    ['q'=>'Con số chủ đạo nào tốt nhất?', 'a'=>'Không có con số nào "tốt" hay "xấu" hơn. Mỗi con số mang một tổ hợp điểm mạnh và thử thách riêng. Giá trị nằm ở việc bạn hiểu và phát huy đúng năng lượng của số mình.'],
    ['q'=>'Các số 11, 22, 33, 44 có đặc biệt hơn không?', 'a'=>'Theo quy ước của website, đây là các kết quả được giữ lại để đọc thêm sắc thái riêng. Chúng vẫn có năng lượng nền của số rút gọn tương ứng là 2, 4, 6 và 8; không có nghĩa người mang các số này tốt hơn người khác.'],
  ],
  'related'     => ['cach-tinh-con-so-chu-dao', 'nghe-nghiep-theo-than-so-hoc', 'than-so-hoc-tinh-yeu', 'than-so-hoc-la-gi'],
],

/* ===================================================================== */
'bieu-do-ngay-sinh-la-gi' => [
  'title'       => 'Biểu Đồ Ngày Sinh Là Gì? Cách Đọc Biểu Đồ Pythagoras',
  'description' => 'Biểu đồ ngày sinh là gì và đọc thế nào? Hiểu sơ đồ 9 ô, các mũi tên năng lượng, con số trội và con số thiếu trong thần số học Pythagoras.',
  'keyword'     => 'biểu đồ ngày sinh là gì',
  'updated'     => '2026-06-26',
  'intro'       => 'Biểu đồ ngày sinh là sơ đồ 9 ô thể hiện các con số bạn có nhiều hay thiếu. Bài viết giải thích cách đọc biểu đồ và ý nghĩa các mũi tên năng lượng.',
  'body'        => <<<HTML
<p class="nsh-lead">Nếu con số chủ đạo cho biết con đường lớn của bạn, thì <strong>biểu đồ ngày sinh</strong> giống như một bức chân dung chi tiết — cho thấy bạn mạnh ở đâu, thiếu hụt chỗ nào, ngay từ những con số trong ngày sinh.</p>

<h2>Biểu đồ ngày sinh là gì?</h2>
<p>Đó là một sơ đồ gồm 9 ô, đánh số từ 1 đến 9, sắp xếp theo dạng lưới ba hàng ba cột. Mỗi khi một con số xuất hiện trong ngày tháng năm sinh của bạn, nó được điền vào ô tương ứng. Một con số xuất hiện nhiều lần thì ô đó "đậm" hơn; con số không xuất hiện lần nào thì ô đó để trống.</p>
<p>Cách bố trí này không ngẫu nhiên: mỗi ô đại diện cho một khía cạnh của con người — từ thể chất, cảm xúc cho tới tư duy và tinh thần.</p>

<h2>Con số trội và con số thiếu</h2>
<p>Hai thông tin đáng chú ý nhất khi nhìn biểu đồ:</p>
<ul>
  <li><strong>Con số trội (xuất hiện nhiều lần):</strong> là thiên hướng tự nhiên rất mạnh của bạn. Tốt khi biết dùng đúng, nhưng nếu quá nhiều thì cần học cách điều tiết để không bị "dư năng lượng".</li>
  <li><strong>Con số thiếu (không xuất hiện):</strong> là khía cạnh bạn chưa phát triển sẵn, một bài học hoặc kỹ năng nên rèn luyện trong đời.</li>
</ul>

<h2>Các mũi tên năng lượng</h2>
<p>Khi ba ô trên cùng một hàng, một cột hoặc một đường chéo đều có số, chúng tạo thành một "mũi tên" — biểu thị một điểm mạnh rõ rệt. Ngược lại, khi cả ba ô đều trống, đó là một "mũi tên trống" — gợi ý một khía cạnh cần lưu tâm. Ví dụ, một đường thể hiện ý chí, một đường thể hiện sự nhạy cảm, một đường thể hiện trí tuệ thực tế.</p>

<h2>Tên gọi ảnh hưởng đến biểu đồ thế nào?</h2>
<p>Ngoài ngày sinh, các con số rút ra từ họ tên cũng có thể bổ sung vào biểu đồ, lấp đầy một số ô còn trống. Đây là lý do vì sao việc nhập đúng tên thường dùng lại quan trọng — nó cho bức tranh đầy đủ hơn về bạn.</p>

<h2>Đọc biểu đồ của bạn ngay</h2>
<p>Vẽ biểu đồ bằng tay khá mất công và dễ sót. Công cụ tra cứu sẽ dựng biểu đồ trực quan, tô đậm các con số trội, chỉ ra mũi tên năng lượng và giải thích ý nghĩa từng nhóm số cho riêng bạn.</p>

<h2>Tìm hiểu sâu hơn về biểu đồ</h2>
<ul>
  <li><a href="bai-viet.php?slug=mui-ten-bieu-do-ngay-sinh">Các mũi tên trong biểu đồ ngày sinh</a> — những điểm mạnh nổi bật</li>
  <li><a href="bai-viet.php?slug=mui-ten-trong-bieu-do-ngay-sinh">Mũi tên trống</a> — những khía cạnh nên rèn luyện</li>
  <li><a href="bai-viet.php?slug=dinh-cao-than-so-hoc">Đỉnh cao</a> — các chặng năng lượng lớn của cuộc đời</li>
</ul>
HTML,
  'faq'         => [
    ['q'=>'Biểu đồ ngày sinh khác con số chủ đạo thế nào?', 'a'=>'Con số chủ đạo là một con số tóm tắt con đường cuộc đời. Biểu đồ ngày sinh là bức tranh chi tiết hơn, cho thấy bạn có nhiều hay thiếu từng con số, từ đó lộ ra điểm mạnh và điểm cần rèn luyện.'],
    ['q'=>'Ô trống trong biểu đồ có phải điều xấu không?', 'a'=>'Không. Ô trống chỉ cho thấy một khía cạnh bạn chưa phát triển sẵn — một bài học để hoàn thiện, không phải khuyết điểm cố định.'],
  ],
  'related'     => ['bieu-do-giao-thoa-am-duong', 'than-so-hoc-la-gi', 'y-nghia-ngay-sinh-trong-than-so-hoc', 'y-nghia-con-so-chu-dao'],
],

/* ===================================================================== */
'cach-tinh-nam-ca-nhan' => [
  'title'       => 'Năm Cá Nhân Là Gì? Cách Tính Và Ý Nghĩa Chu Kỳ 9 Năm',
  'description' => 'Năm cá nhân là gì, cách tính từ ngày sinh và năm hiện tại, cùng ý nghĩa từng năm trong chu kỳ 9 năm để bạn lên kế hoạch sống thuận theo năng lượng.',
  'keyword'     => 'cách tính năm cá nhân',
  'updated'     => '2026-06-26',
  'intro'       => 'Năm cá nhân là chỉ số thay đổi mỗi năm, gợi ý chủ đề năng lượng của giai đoạn bạn đang sống. Hướng dẫn cách tính và ý nghĩa chu kỳ 9 năm.',
  'body'        => <<<HTML
<p class="nsh-lead">Khác với con số chủ đạo cố định cả đời, <strong>năm cá nhân</strong> thay đổi mỗi năm. Nó gợi ý "chủ đề" của giai đoạn bạn đang sống — như thời điểm nên khởi đầu, nên gieo trồng, hay nên thu hoạch và buông bỏ.</p>

<h2>Cách tính năm cá nhân</h2>
<p>Cách phổ biến: cộng <strong>ngày sinh + tháng sinh + năm dương lịch hiện tại</strong>, rồi rút gọn về một chữ số.</p>
<div class="nsh-card">
  <p style="margin:0">Ví dụ, người sinh ngày 14/03, tính cho năm 2026:</p>
  <p style="margin:.6em 0 0">1 + 4 (ngày) + 0 + 3 (tháng) + 2 + 0 + 2 + 6 (năm) = 18 → 1 + 8 = <strong>9</strong>.</p>
  <p style="margin:.6em 0 0">Vậy năm cá nhân là <strong>9</strong> — năm của sự hoàn tất và buông bỏ.</p>
</div>
<p>Lưu ý: năm cá nhân thường được tính theo năm dương lịch, nên nó sẽ chuyển sang con số mới vào đầu mỗi năm.</p>

<h2>Ý nghĩa chu kỳ 9 năm</h2>
<p>Năm cá nhân vận hành theo một vòng tròn 9 năm, mỗi năm một chủ đề:</p>
<ul>
  <li><strong>Năm 1 — Khởi đầu:</strong> bắt đầu cái mới, đặt nền móng, gieo hạt cho cả chu kỳ.</li>
  <li><strong>Năm 2 — Vun đắp:</strong> kiên nhẫn, hợp tác, nuôi dưỡng những gì vừa bắt đầu.</li>
  <li><strong>Năm 3 — Thể hiện:</strong> sáng tạo, giao tiếp, mở rộng quan hệ, niềm vui.</li>
  <li><strong>Năm 4 — Xây dựng:</strong> làm việc chăm chỉ, củng cố nền tảng vững chắc.</li>
  <li><strong>Năm 5 — Thay đổi:</strong> chuyển động, tự do, đón nhận cơ hội mới.</li>
  <li><strong>Năm 6 — Trách nhiệm:</strong> gia đình, tình cảm, chăm sóc và cam kết.</li>
  <li><strong>Năm 7 — Nội tâm:</strong> lắng lại, học hỏi, suy ngẫm và nhìn vào bên trong.</li>
  <li><strong>Năm 8 — Thu hoạch:</strong> thành tựu, tài chính, gặt hái kết quả của nỗ lực.</li>
  <li><strong>Năm 9 — Hoàn tất:</strong> tổng kết, buông bỏ những gì không còn phù hợp, dọn chỗ cho chu kỳ mới.</li>
</ul>

<h2>Dùng năm cá nhân thế nào cho hữu ích?</h2>
<p>Hiểu năm cá nhân giúp bạn "thuận dòng" thay vì gắng sức ngược chiều. Một năm số 1 hợp để bắt đầu dự án mới; một năm số 9 thì nên hoàn tất việc cũ, đừng vội khởi đầu lớn. Đây là cách tham khảo để lên kế hoạch, không phải lời tiên đoán cứng nhắc.</p>

<h2>Xem cả chu kỳ của bạn</h2>
<p>Công cụ tra cứu sẽ vẽ cho bạn cả đường biểu diễn 9 năm, đánh dấu năm hiện tại và luận giải chi tiết chủ đề năng lượng của riêng bạn trong năm nay.</p>

<h2>Ý nghĩa từng năm cá nhân</h2>
<p>Bấm vào con số năm cá nhân của bạn để đọc chi tiết chủ đề và gợi ý nên làm gì:</p>
<ul>
  <li><a href="bai-viet.php?slug=nam-ca-nhan-so-1">Năm cá nhân số 1</a> — khởi đầu</li>
  <li><a href="bai-viet.php?slug=nam-ca-nhan-so-2">Năm cá nhân số 2</a> — vun đắp</li>
  <li><a href="bai-viet.php?slug=nam-ca-nhan-so-3">Năm cá nhân số 3</a> — thể hiện</li>
  <li><a href="bai-viet.php?slug=nam-ca-nhan-so-4">Năm cá nhân số 4</a> — xây dựng</li>
  <li><a href="bai-viet.php?slug=nam-ca-nhan-so-5">Năm cá nhân số 5</a> — thay đổi</li>
  <li><a href="bai-viet.php?slug=nam-ca-nhan-so-6">Năm cá nhân số 6</a> — trách nhiệm</li>
  <li><a href="bai-viet.php?slug=nam-ca-nhan-so-7">Năm cá nhân số 7</a> — nội tâm</li>
  <li><a href="bai-viet.php?slug=nam-ca-nhan-so-8">Năm cá nhân số 8</a> — thu hoạch</li>
  <li><a href="bai-viet.php?slug=nam-ca-nhan-so-9">Năm cá nhân số 9</a> — hoàn tất</li>
</ul>
HTML,
  'faq'         => [
    ['q'=>'Năm cá nhân tính theo năm âm hay dương lịch?', 'a'=>'Thường tính theo năm dương lịch, nên năm cá nhân của bạn chuyển sang con số mới vào đầu năm dương lịch.'],
    ['q'=>'Năm cá nhân 9 có phải năm xấu không?', 'a'=>'Không. Năm 9 là năm hoàn tất và buông bỏ — thích hợp để khép lại những gì cũ và chuẩn bị cho khởi đầu mới, chứ không phải năm xui xẻo.'],
  ],
  'related'     => ['cach-tinh-con-so-chu-dao', 'than-so-hoc-la-gi', 'bieu-do-ngay-sinh-la-gi'],
],

];

/* ===================================================================== */
/* TỰ SINH: trang riêng cho từng Con Số Chủ Đạo, lấy nội dung từ          */
/* nsh_content.json qua Content.php (nội dung do chính bạn biên soạn).    */
/* ===================================================================== */
require_once __DIR__ . '/Content.php';

$NSH_NUMBER_PAGES = [];
$nshCscdNums = ['2','3','4','5','6','7','8','9','10','11','22','33','44'];

foreach ($nshCscdNums as $i => $n) {
    $c = function_exists('nshCscd') ? nshCscd($n) : null;
    if (!$c || empty($c['html'])) continue;

    $label = ($n === '22') ? '22/4' : (($n === '33') ? '33/6' : (($n === '44') ? '44/8' : $n));
    $slug  = 'so-chu-dao-' . $n;
    $authored = trim($c['title'] ?? '');

    // Bài liên quan: 2 bài nền tảng + số kế tiếp (vòng tròn)
    $next = $nshCscdNums[($i + 1) % count($nshCscdNums)];
    $related = ['y-nghia-con-so-chu-dao', 'cach-tinh-con-so-chu-dao', 'so-chu-dao-' . $next];

    $lead = 'Nếu con số chủ đạo của bạn là <strong>' . $label . '</strong>, đây là bức chân dung về tính cách, '
          . 'điểm mạnh, điểm cần lưu ý và định hướng phù hợp dành cho bạn.';

    $calc = '<p>Con số chủ đạo (số đường đời) được tính từ ngày tháng năm sinh dương lịch. '
          . 'Nếu bạn chưa biết cách, xem <a href="' . NSH_BASE_URL . '/bai-viet.php?slug=cach-tinh-con-so-chu-dao">'
          . 'hướng dẫn cách tính con số chủ đạo</a>. Phần luận giải dưới đây theo trường phái Nhân số học Pythagoras.</p>';

    $summaryCard = $authored !== ''
        ? '<div class="nsh-card"><p style="margin:0"><strong>Tóm tắt:</strong> '
          . htmlspecialchars($authored, ENT_QUOTES, 'UTF-8') . '</p></div>'
        : '';

    $closing = '<p>Con số chủ đạo chỉ là một mảnh trong bức tranh. Để hiểu trọn vẹn, hãy kết hợp với '
             . 'biểu đồ ngày sinh, số linh hồn, số biểu đạt và năm cá nhân — tất cả đều được công cụ tính sẵn cho bạn.</p>';

    $body = '<p class="nsh-lead">' . $lead . '</p>'
          . $calc
          . $summaryCard
          . '<h2>Đặc điểm của người số chủ đạo ' . $label . '</h2>'
          . $c['html']
          . $closing;

    $NSH_NUMBER_PAGES[$slug] = [
        'title'       => 'Số Chủ Đạo ' . $label . ': Ý Nghĩa, Tính Cách & Định Hướng',
        'description' => 'Giải mã số chủ đạo ' . $label . ' trong Nhân số học (Pythagoras): tính cách, điểm mạnh, '
                       . 'điểm yếu và định hướng nghề nghiệp, cuộc sống cho người mang con số ' . $label . '.',
        'keyword'     => 'số chủ đạo ' . $label,
        'updated'     => '2026-06-27',
        'intro'       => 'Tính cách, điểm mạnh, điểm cần lưu ý và định hướng cho người mang số chủ đạo ' . $label . '.',
        'body'        => $body,
        'faq'         => [
            ['q' => 'Số chủ đạo ' . $label . ' hợp với nghề nghiệp nào?',
             'a' => 'Định hướng nghề nghiệp phụ thuộc vào toàn bộ biểu đồ chứ không chỉ con số chủ đạo. Phần đặc điểm phía trên gợi ý môi trường và thế mạnh phù hợp; hãy tra cứu đầy đủ để có định hướng sát với bạn hơn.'],
            ['q' => 'Làm sao biết tôi có phải số chủ đạo ' . $label . ' không?',
             'a' => 'Bạn cộng tất cả các chữ số trong ngày sinh dương lịch rồi rút gọn. Cách nhanh nhất là dùng công cụ tra cứu miễn phí để tính chính xác và xem luôn các chỉ số khác.'],
        ],
        'related'     => $related,
    ];
}


/* ===================================================================== */
/* TỰ SINH (mở rộng): năm cá nhân, mũi tên, số linh hồn, số biểu đạt, đỉnh cao */
/* Nội dung lấy từ nsh_content.json — do chính bạn biên soạn.            */
/* ===================================================================== */
$NSH_MORE_PAGES = [];
$nshData = function_exists('nshContent') ? nshContent() : [];

/* --- Năm cá nhân 1–9 (mỗi số một trang) --- */
$pyOrder = ['1','2','3','4','5','6','7','8','9'];
$pyTag = ['1'=>'khởi đầu','2'=>'vun đắp','3'=>'thể hiện','4'=>'xây dựng','5'=>'thay đổi','6'=>'trách nhiệm','7'=>'nội tâm','8'=>'thu hoạch','9'=>'hoàn tất'];
foreach ($pyOrder as $idx => $n) {
    $py = $nshData['personal_year'][$n] ?? null;
    if (!$py || empty($py['html'])) continue;
    $next = $pyOrder[($idx + 1) % count($pyOrder)];
    $authored = trim($py['title'] ?? '');
    $summary = $authored !== '' ? '<div class="nsh-card"><p style="margin:0"><strong>Chủ đề:</strong> ' . htmlspecialchars($authored, ENT_QUOTES, 'UTF-8') . '</p></div>' : '';
    $body = '<p class="nsh-lead">Nếu năm nay là <strong>năm cá nhân số ' . $n . '</strong> của bạn, đây là chủ đề năng lượng và những gợi ý nên làm trong năm.</p>'
          . '<p>Năm cá nhân được tính từ ngày, tháng sinh cộng với năm dương lịch hiện tại. Xem <a href="' . NSH_BASE_URL . '/bai-viet.php?slug=cach-tinh-nam-ca-nhan">cách tính năm cá nhân</a> nếu bạn chưa rõ mình đang ở năm số mấy.</p>'
          . $summary
          . '<h2>Ý nghĩa năm cá nhân số ' . $n . '</h2>'
          . $py['html']
          . '<p>Năm cá nhân xoay vòng theo chu kỳ 9 năm. Hiểu năm mình đang sống giúp bạn thuận theo dòng chảy thay vì gắng sức ngược chiều.</p>';
    $NSH_MORE_PAGES['nam-ca-nhan-so-' . $n] = [
        'title'       => 'Năm Cá Nhân Số ' . $n . ': Ý Nghĩa & Nên Làm Gì',
        'description' => 'Năm cá nhân số ' . $n . ' trong thần số học mang năng lượng gì? Ý nghĩa, chủ đề và định hướng nên làm gì trong năm cá nhân ' . $n . '.',
        'keyword'     => 'năm cá nhân số ' . $n,
        'updated'     => '2026-06-27',
        'intro'       => 'Chủ đề (' . ($pyTag[$n] ?? '') . ') và gợi ý nên làm gì khi bạn ở năm cá nhân số ' . $n . '.',
        'body'        => $body,
        'faq'         => [
            ['q'=>'Năm cá nhân số ' . $n . ' nên làm gì?', 'a'=>'Phần nội dung phía trên mô tả chủ đề chính của năm. Hãy đối chiếu với hoàn cảnh của bạn để chọn việc phù hợp — đây là gợi ý tham khảo, không phải lời tiên đoán cứng nhắc.'],
            ['q'=>'Làm sao biết tôi đang ở năm cá nhân số mấy?', 'a'=>'Cộng ngày và tháng sinh với năm dương lịch hiện tại rồi rút gọn về một chữ số. Cách nhanh nhất là dùng công cụ tra cứu để xem chính xác.'],
        ],
        'related'     => ['cach-tinh-nam-ca-nhan', 'nam-ca-nhan-so-' . $next, 'than-so-hoc-la-gi'],
    ];
}

/* --- Số linh hồn (một trang tổng hợp) --- */
if (!empty($nshData['soul'])) {
    $sec = '';
    foreach (['1','2','3','4','5','6','7','8','9','10','11','22'] as $k) {
        $e = $nshData['soul'][$k] ?? null;
        if (!$e || empty($e['html'])) continue;
        $label = $k === '22' ? '22/4' : $k;
        $sec .= '<h2>Số linh hồn ' . $label . '</h2>' . $e['html'];
    }
    $NSH_MORE_PAGES['so-linh-hon'] = [
        'title'       => 'Số Linh Hồn Là Gì? Ý Nghĩa Các Số 1–11 Và 22/4',
        'description' => 'Số linh hồn là gì, cách tính và ý nghĩa các số linh hồn từ 1 đến 11 cùng trường hợp 22/4 — mong muốn sâu thẳm và động lực nội tâm.',
        'keyword'     => 'số linh hồn là gì',
        'updated'     => '2026-07-26',
        'intro'       => 'Ý nghĩa chỉ số linh hồn 1–11 và trường hợp 22/4 — mong muốn sâu thẳm bên trong bạn.',
        'body'        => '<p class="nsh-lead">Số linh hồn (tính từ các nguyên âm trong họ tên) hé lộ mong muốn sâu thẳm bên trong bạn — điều khiến bạn thực sự khao khát và hạnh phúc.</p>'
                       . '<p>Trong khi con số chủ đạo nói về con đường cuộc đời, số linh hồn nói về động lực nội tâm. Dưới đây là ý nghĩa của từng số linh hồn.</p>' . $sec,
        'faq'         => [
            ['q'=>'Số linh hồn tính thế nào?', 'a'=>'Số linh hồn được tính bằng cách cộng giá trị các nguyên âm trong họ tên rồi rút gọn. Công cụ tra cứu sẽ tính tự động cho bạn.'],
            ['q'=>'Số linh hồn khác con số chủ đạo ra sao?', 'a'=>'Con số chủ đạo (từ ngày sinh) nói về con đường cuộc đời; số linh hồn (từ nguyên âm trong tên) nói về mong muốn và động lực sâu bên trong.'],
            ['q'=>'Số linh hồn có thể là 22/4 không?', 'a'=>'Có. Công cụ giữ kết quả 22 để đọc sắc thái kiến tạo của 22/4, đồng thời vẫn xem số 4 là năng lượng nền về tính thực tế, kỷ luật và xây dựng.'],
        ],
        'related'     => ['so-bieu-dat', 'than-so-hoc-la-gi', 'y-nghia-con-so-chu-dao'],
    ];
}

/* --- Số biểu đạt (một trang tổng hợp) --- */
if (!empty($nshData['expression'])) {
    $sec = '';
    foreach (['1','2','3','4','5','6','7','8','9','10','11','22'] as $k) {
        $e = $nshData['expression'][$k] ?? null;
        if (!$e || empty($e['html'])) continue;
        $label = ($k === '22') ? '22/4' : $k;
        $sec .= '<h2>Số biểu đạt ' . $label . '</h2>' . $e['html'];
    }
    $NSH_MORE_PAGES['so-bieu-dat'] = [
        'title'       => 'Số Biểu Đạt Là Gì? Ý Nghĩa Chỉ Số Biểu Đạt',
        'description' => 'Số biểu đạt là gì, tính từ đâu và ý nghĩa từng con số biểu đạt — cách bạn thể hiện bản thân ra bên ngoài trong mắt người khác.',
        'keyword'     => 'số biểu đạt là gì',
        'updated'     => '2026-06-27',
        'intro'       => 'Ý nghĩa chỉ số biểu đạt — cách bạn thể hiện mình ra bên ngoài.',
        'body'        => '<p class="nsh-lead">Số biểu đạt (tính từ các phụ âm trong họ tên) cho thấy cách bạn thể hiện mình ra bên ngoài — phong cách hành xử và giao tiếp mà người khác nhìn thấy.</p>'
                       . '<p>Nếu số linh hồn là phần bên trong, thì số biểu đạt là phần bên ngoài. Dưới đây là ý nghĩa của từng số biểu đạt.</p>' . $sec,
        'faq'         => [
            ['q'=>'Số biểu đạt tính thế nào?', 'a'=>'Cộng giá trị các phụ âm trong họ tên rồi rút gọn. Công cụ tra cứu sẽ tính giúp bạn.'],
            ['q'=>'Số biểu đạt và số linh hồn khác nhau ra sao?', 'a'=>'Số linh hồn (nguyên âm) là mong muốn bên trong; số biểu đạt (phụ âm) là cách bạn bộc lộ ra bên ngoài.'],
        ],
        'related'     => ['so-linh-hon', 'than-so-hoc-la-gi', 'bieu-do-ngay-sinh-la-gi'],
    ];
}

/* --- Mũi tên (thứ tự hàng/cột/chéo) --- */
$arrowOrder = ['1-2-3','4-5-6','7-8-9','1-4-7','2-5-8','3-6-9','1-5-9','3-5-7'];

if (!empty($nshData['arrow_full'])) {
    $sec = '';
    foreach ($arrowOrder as $sig) {
        $e = $nshData['arrow_full'][$sig] ?? null;
        if (!$e || empty($e['html'])) continue;
        $t = trim($e['title'] ?? '');
        $sub = $t !== '' ? '<p style="margin:.2em 0 .7em;color:var(--gold-soft)"><strong>' . htmlspecialchars($t, ENT_QUOTES, 'UTF-8') . '</strong></p>' : '';
        $sec .= '<h2>Mũi tên ' . $sig . '</h2>' . $sub . $e['html'];
    }
    $NSH_MORE_PAGES['mui-ten-bieu-do-ngay-sinh'] = [
        'title'       => 'Các Mũi Tên Trong Biểu Đồ Ngày Sinh & Ý Nghĩa',
        'description' => 'Ý nghĩa các mũi tên trong biểu đồ ngày sinh (thần số học Pythagoras): mũi tên quyết tâm, ý chí, trí tuệ, tâm linh và các điểm mạnh chúng thể hiện.',
        'keyword'     => 'mũi tên trong biểu đồ ngày sinh',
        'updated'     => '2026-06-27',
        'intro'       => 'Ý nghĩa các mũi tên (điểm mạnh) trong biểu đồ ngày sinh.',
        'body'        => '<p class="nsh-lead">Trong biểu đồ ngày sinh, khi ba ô trên cùng một hàng, cột hoặc đường chéo đều có số, chúng tạo thành một mũi tên — biểu thị một điểm mạnh rõ rệt của bạn.</p>'
                       . '<p>Nếu chưa quen, hãy xem trước <a href="' . NSH_BASE_URL . '/bai-viet.php?slug=bieu-do-ngay-sinh-la-gi">biểu đồ ngày sinh là gì</a>. Dưới đây là ý nghĩa từng mũi tên.</p>' . $sec,
        'faq'         => [
            ['q'=>'Mũi tên trong biểu đồ ngày sinh là gì?', 'a'=>'Là ba ô liền nhau (hàng, cột hoặc đường chéo) đều có số trong biểu đồ ngày sinh, thể hiện một điểm mạnh nổi bật.'],
            ['q'=>'Không có mũi tên nào thì sao?', 'a'=>'Nhiều người không có mũi tên đầy đủ, điều đó hoàn toàn bình thường. Ngược lại còn có mũi tên trống, chỉ ra khía cạnh nên rèn luyện.'],
        ],
        'related'     => ['mui-ten-trong-bieu-do-ngay-sinh', 'bieu-do-ngay-sinh-la-gi', 'dinh-cao-than-so-hoc'],
    ];
}

if (!empty($nshData['arrow_empty'])) {
    $sec = '';
    foreach ($arrowOrder as $sig) {
        $e = $nshData['arrow_empty'][$sig] ?? null;
        if (!$e || empty($e['html'])) continue;
        $t = trim($e['title'] ?? '');
        $sub = $t !== '' ? '<p style="margin:.2em 0 .7em;color:var(--gold-soft)"><strong>' . htmlspecialchars($t, ENT_QUOTES, 'UTF-8') . '</strong></p>' : '';
        $sec .= '<h2>Mũi tên trống ' . $sig . '</h2>' . $sub . $e['html'];
    }
    $NSH_MORE_PAGES['mui-ten-trong-bieu-do-ngay-sinh'] = [
        'title'       => 'Mũi Tên Trống Trong Biểu Đồ Ngày Sinh: Ý Nghĩa & Bài Học',
        'description' => 'Ý nghĩa các mũi tên trống trong biểu đồ ngày sinh — những khía cạnh bạn nên rèn luyện và bài học ẩn sau mỗi mũi tên trống.',
        'keyword'     => 'mũi tên trống biểu đồ ngày sinh',
        'updated'     => '2026-06-27',
        'intro'       => 'Ý nghĩa các mũi tên trống — khía cạnh nên rèn luyện trong biểu đồ ngày sinh.',
        'body'        => '<p class="nsh-lead">Khi ba ô liền nhau trong biểu đồ ngày sinh đều trống, chúng tạo thành một mũi tên trống — gợi ý một khía cạnh bạn nên lưu tâm và rèn luyện trong đời.</p>'
                       . '<p>Mũi tên trống không phải điều xấu, mà là bài học để hoàn thiện. Dưới đây là ý nghĩa từng mũi tên trống.</p>' . $sec,
        'faq'         => [
            ['q'=>'Mũi tên trống có phải điều xấu không?', 'a'=>'Không. Mũi tên trống chỉ ra một khía cạnh chưa phát triển sẵn — một bài học để hoàn thiện, không phải khuyết điểm cố định.'],
        ],
        'related'     => ['mui-ten-bieu-do-ngay-sinh', 'bieu-do-ngay-sinh-la-gi', 'than-so-hoc-la-gi'],
    ];
}

/* --- Đỉnh cao (một trang tổng hợp) --- */
if (!empty($nshData['pinnacle'])) {
    $sec = '';
    foreach (['1','2','3','4','5','6','7','8','9','10','11'] as $k) {
        $e = $nshData['pinnacle'][$k] ?? null;
        if (!$e || empty($e['html'])) continue;
        $t = trim($e['title'] ?? '');
        $sub = $t !== '' ? '<p style="margin:.2em 0 .7em;color:var(--gold-soft)"><strong>' . htmlspecialchars($t, ENT_QUOTES, 'UTF-8') . '</strong></p>' : '';
        $sec .= '<h2>Đỉnh cao số ' . $k . '</h2>' . $sub . $e['html'];
    }
    $NSH_MORE_PAGES['dinh-cao-than-so-hoc'] = [
        'title'       => 'Đỉnh Cao Trong Thần Số Học: Ý Nghĩa Các Chặng Đỉnh Cao',
        'description' => 'Đỉnh cao trong thần số học là gì và ý nghĩa các số từ 1 đến 11 — chủ đề và bài học của mỗi giai đoạn lớn trong cuộc đời.',
        'keyword'     => 'đỉnh cao thần số học',
        'updated'     => '2026-07-26',
        'intro'       => 'Ý nghĩa các con số đỉnh cao từ 1 đến 11 — chủ đề từng giai đoạn lớn của cuộc đời.',
        'body'        => '<p class="nsh-lead">Đỉnh cao (pinnacle) là các chặng năng lượng lớn của cuộc đời — mỗi chặng mang một chủ đề và bài học riêng, ảnh hưởng tới những gì bạn trải qua trong giai đoạn đó.</p>'
                       . '<p>Đỉnh cao được tính từ ngày sinh và chia cuộc đời thành các giai đoạn. Dưới đây là ý nghĩa của từng con số đỉnh cao.</p>' . $sec,
        'faq'         => [
            ['q'=>'Đỉnh cao trong thần số học là gì?', 'a'=>'Là các giai đoạn năng lượng lớn của cuộc đời, mỗi giai đoạn mang một con số với chủ đề và bài học riêng, tính từ ngày tháng năm sinh.'],
            ['q'=>'Làm sao biết đỉnh cao của tôi?', 'a'=>'Công cụ tra cứu sẽ vẽ biểu đồ đỉnh cao theo ngày sinh và cho biết bạn đang ở chặng nào cùng phần luận giải.'],
            ['q'=>'Đỉnh cao có thể là 22 hoặc 33 không?', 'a'=>'Không. Theo công thức dùng trên website, kết quả 22 tiếp tục rút về 4 và 33 tiếp tục rút về 6. Các đỉnh cao được hiển thị trong dải từ 1 đến 11.'],
        ],
        'related'     => ['bieu-do-ngay-sinh-la-gi', 'than-so-hoc-la-gi', 'mui-ten-bieu-do-ngay-sinh'],
    ];
}

$NSH_GUIDE_PAGES = require __DIR__ . '/seo_guides.php';
$NSH_INTERSECTION_PAGES = require __DIR__ . '/seo_intersection_cluster.php';
$NSH_SEASONAL_PAGES = require __DIR__ . '/seo_2026.php';
$NSH_PRACTICAL_PAGES = require __DIR__ . '/seo_practical.php';
$articles = array_merge($NSH_STATIC, $NSH_NUMBER_PAGES, $NSH_MORE_PAGES, $NSH_GUIDE_PAGES, $NSH_INTERSECTION_PAGES, $NSH_SEASONAL_PAGES, $NSH_PRACTICAL_PAGES);

// Dẫn người đọc từ các bài nền tảng sang ví dụ thực hành tương ứng.
$practicalLinks = [
    'cach-tinh-con-so-chu-dao' => 'cach-doc-ket-qua-than-so-hoc',
    'so-linh-hon' => 'cach-tinh-so-linh-hon-va-so-bieu-dat-theo-ten',
    'so-bieu-dat' => 'cach-tinh-so-linh-hon-va-so-bieu-dat-theo-ten',
    'than-so-hoc-tinh-yeu' => 'cach-doc-ket-qua-do-hop-doi-than-so-hoc',
    'bieu-do-giao-thoa-am-duong' => 'cach-dat-ten-theo-bieu-do-ngay-sinh',
];
foreach ($practicalLinks as $source => $target) {
    if (isset($articles[$source])) $articles[$source]['related'][] = $target;
}
return $articles;
