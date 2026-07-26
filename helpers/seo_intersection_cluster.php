<?php
/**
 * Cụm nội dung vệ tinh cho trang trụ cột biểu đồ giao thoa âm–dương.
 * Mỗi bài giải quyết một nhu cầu tìm kiếm riêng và liên kết về công cụ.
 */
return [

'bieu-do-giao-thoa-vi-du-cach-tinh' => [
  'title'       => 'Ví Dụ Cách Tính Biểu Đồ Giao Thoa Âm–Dương Từng Bước',
  'description' => 'Xem ví dụ thực tế cách đổi ngày dương sang ngày âm, đếm chữ số và kết hợp từng ô để tạo biểu đồ giao thoa âm–dương.',
  'keyword'     => 'ví dụ cách tính biểu đồ giao thoa âm dương',
  'updated'     => '2026-07-26',
  'intro'       => 'Một ví dụ có đầy đủ ngày dương, ngày âm, bảng đếm chữ số và kết quả giao thoa để bạn tự kiểm tra cách tính.',
  'body'        => <<<'HTML'
<p class="nsh-lead">Cách dễ nhất để hiểu <strong>biểu đồ giao thoa âm–dương</strong> là đi qua một ví dụ cụ thể. Bài này sử dụng ngày dương <strong>09/01/1991</strong>, chuyển đổi theo múi giờ Việt Nam (UTC+7), rồi so sánh từng ô với ngày âm tương ứng.</p>

<div class="nsh-card">
  <p><strong>Dữ liệu minh họa</strong></p>
  <ul style="margin-bottom:0">
    <li>Ngày dương lịch: 09/01/1991</li>
    <li>Ngày âm lịch tương ứng: 24/11/1990</li>
    <li>Không sử dụng ngày trên giấy tờ khác ngày sinh trong ví dụ này</li>
  </ul>
</div>

<h2>Bước 1: Đếm chữ số của ngày dương</h2>
<p>Viết liền các chữ số của ngày 09/01/1991 và bỏ số 0. Ta còn các số 9, 1, 1, 9, 9, 1. Vì vậy:</p>
<ul>
  <li>Số 1 xuất hiện 3 lần → ô số 1 có <strong>111</strong>.</li>
  <li>Số 9 xuất hiện 3 lần → ô số 9 có <strong>999</strong>.</li>
  <li>Các số 2, 3, 4, 5, 6, 7 và 8 chưa xuất hiện.</li>
</ul>
<p>Đây là biểu đồ của lớp ngày dương. Nó cần được giữ riêng để bạn biết chính xác mỗi con số đến từ đâu.</p>

<h2>Bước 2: Đếm chữ số của ngày âm</h2>
<p>Ngày âm tương ứng là 24/11/1990. Sau khi bỏ số 0, dãy số còn lại gồm 2, 4, 1, 1, 1, 9, 9. Kết quả:</p>
<ul>
  <li>Số 1 xuất hiện 3 lần.</li>
  <li>Số 2 xuất hiện 1 lần.</li>
  <li>Số 4 xuất hiện 1 lần.</li>
  <li>Số 9 xuất hiện 2 lần.</li>
  <li>Các số 3, 5, 6, 7 và 8 chưa xuất hiện.</li>
</ul>

<h2>Bước 3: Lấy số lượng lớn nhất tại từng ô</h2>
<p>Phương pháp của website không cộng dồn hai biểu đồ. Thay vào đó, tại mỗi ô từ 1 đến 9, hệ thống giữ <strong>số lần xuất hiện lớn hơn</strong> giữa ngày dương và ngày âm.</p>
<div class="nsh-card">
  <ul style="margin-bottom:0">
    <li>Ô 1: ngày dương có 3, ngày âm có 3 → giao thoa giữ 3.</li>
    <li>Ô 2: ngày dương có 0, ngày âm có 1 → giao thoa giữ 1.</li>
    <li>Ô 4: ngày dương có 0, ngày âm có 1 → giao thoa giữ 1.</li>
    <li>Ô 9: ngày dương có 3, ngày âm có 2 → giao thoa giữ 3.</li>
    <li>Các ô 3, 5, 6, 7 và 8 đều bằng 0 → tiếp tục để trống.</li>
  </ul>
</div>
<p>Kết quả cuối cùng của ví dụ là <strong>111, 2, 4 và 999</strong>. Cách trình bày này giúp nhìn thấy phần trùng nhau, phần được ngày âm bổ sung và những ô vẫn còn thiếu.</p>

<h2>Vì sao không cộng tất cả chữ số lại?</h2>
<p>Nếu cộng dồn, một con số xuất hiện trong cả hai cách ghi cùng một thời điểm sinh có thể bị nhân đôi quá mức. Quy tắc lấy giá trị lớn nhất nhằm giữ dấu ấn nổi bật nhất tại từng ô mà không coi ngày âm và ngày dương là hai ngày sinh độc lập.</p>

<h2>Nếu ngày giấy tờ khác ngày sinh thì sao?</h2>
<p>Ngày giấy tờ có thể được lập thành biểu đồ thứ ba. Hệ thống tiếp tục so sánh từng ô và giữ giá trị lớn nhất giữa ba biểu đồ. Tuy nhiên, cần ghi nhớ nguồn gốc: ngày sinh thực tế là dữ liệu gốc; ngày giấy tờ chỉ là lớp tham khảo về danh tính hành chính và cách bạn hiện diện trong đời sống xã hội.</p>

<h2>Từ phép tính đến phần diễn giải</h2>
<p>Sau khi có bảng đếm, hãy đọc theo thứ tự: số hiện diện, số lặp, số thiếu, các mũi tên hình thành rồi mới tổng hợp thành gợi ý. Không nên chỉ nhìn một ô và kết luận toàn bộ tính cách. Bạn có thể đọc phần nền tảng tại bài <a href="/bai-viet/bieu-do-giao-thoa-am-duong">biểu đồ giao thoa âm–dương là gì</a>.</p>
HTML,
  'faq' => [
    ['q'=>'Ngày 09/01/1991 đổi sang ngày âm nào?', 'a'=>'Theo phép chuyển đổi của công cụ ở múi giờ Việt Nam UTC+7, ngày 09/01/1991 tương ứng ngày âm 24/11/1990.'],
    ['q'=>'Biểu đồ giao thoa có cộng dồn ngày âm và ngày dương không?', 'a'=>'Không. Tại mỗi ô, công cụ giữ số lần xuất hiện lớn nhất giữa các biểu đồ thành phần để tránh nhân đôi cùng một dấu ấn.'],
    ['q'=>'Có thể tự tính biểu đồ giao thoa không?', 'a'=>'Có. Bạn cần chuyển đổi đúng ngày âm, đếm chữ số 1–9 của từng ngày rồi lấy giá trị lớn nhất tại từng ô. Công cụ giúp tự động hóa các bước này.'],
  ],
  'related' => ['bieu-do-giao-thoa-am-duong', 'bieu-do-giao-thoa-y-nghia-so-thieu', 'bieu-do-giao-thoa-y-nghia-so-lap', 'than-so-hoc-dung-ngay-sinh-am-hay-duong'],
],

'bieu-do-giao-thoa-y-nghia-so-thieu' => [
  'title'       => 'Số Thiếu Trong Biểu Đồ Giao Thoa: Cách Hiểu Và Bổ Sung',
  'description' => 'Ý nghĩa số thiếu từ 1 đến 9 trong biểu đồ giao thoa âm–dương và cách biến khoảng trống thành kỹ năng có thể rèn luyện.',
  'keyword'     => 'số thiếu trong biểu đồ giao thoa',
  'updated'     => '2026-07-26',
  'intro'       => 'Cách đọc các ô còn trống sau khi giao thoa ngày âm và ngày dương, không gắn nhãn hay xem đó là khuyết điểm cố định.',
  'body'        => <<<'HTML'
<p class="nsh-lead"><strong>Số thiếu trong biểu đồ giao thoa</strong> là con số không xuất hiện ở ngày dương, ngày âm và cả ngày giấy tờ nếu có sử dụng. Khoảng trống này nên được hiểu như một năng lực không tự bộc lộ sẵn, chứ không phải một “điểm xấu” quyết định cuộc đời.</p>

<h2>Phân biệt số thiếu và điểm yếu</h2>
<p>Một người thiếu số 4 vẫn có thể rất kỷ luật nhờ giáo dục, nghề nghiệp và thói quen. Một người có số 4 cũng không mặc nhiên luôn ngăn nắp. Biểu đồ mô tả một khuynh hướng để quan sát; hành vi thực tế còn phụ thuộc môi trường sống, trải nghiệm và lựa chọn cá nhân.</p>

<h2>Gợi ý đọc từng số thiếu</h2>
<div class="nsh-card">
  <ul style="margin-bottom:0">
    <li><strong>Thiếu 1:</strong> luyện thể hiện nhu cầu, quan điểm, ranh giới và dấu ấn cá nhân rõ ràng.</li>
    <li><strong>Thiếu 2:</strong> rèn sự tinh tế, lắng nghe trực giác và thực hành lòng trắc ẩn có ranh giới.</li>
    <li><strong>Thiếu 3:</strong> kết nối suy nghĩ, cảm nhận và hành động; luyện diễn đạt ý tưởng thành lời hoặc sản phẩm cụ thể.</li>
    <li><strong>Thiếu 4:</strong> xây trật tự, thói quen, lịch trình và quy trình làm việc có kỷ luật.</li>
    <li><strong>Thiếu 5:</strong> tập diễn đạt cảm xúc và tình yêu thương rõ ràng, thay vì chờ người khác tự hiểu.</li>
    <li><strong>Thiếu 6:</strong> nuôi dưỡng óc sáng tạo bằng viết, vẽ, âm nhạc hoặc giải quyết vấn đề; không để lo âu ngăn mình thử nghiệm.</li>
    <li><strong>Thiếu 7:</strong> chủ động học từ trải nghiệm, quan sát thực tế và kiểm chứng điều mình tin.</li>
    <li><strong>Thiếu 8:</strong> luyện tính độc lập, khả năng tự quyết và chuyển suy nghĩ thành hành động đúng lúc.</li>
    <li><strong>Thiếu 9:</strong> xây hoài bão, lý tưởng sống và tinh thần chịu trách nhiệm với mục tiêu đã chọn.</li>
  </ul>
</div>

<h2>Nên ưu tiên số thiếu nào trước?</h2>
<p>Không cần cố “bổ sung” tất cả cùng lúc. Hãy chọn một khoảng trống đang liên quan trực tiếp đến vấn đề thực tế. Nếu thường trễ hạn, có thể bắt đầu với thói quen của số 4. Nếu khó nói ra nhu cầu, hãy tập kỹ năng gắn với số 1. Mục tiêu cần cụ thể và có thể quan sát.</p>

<h2>Cách bổ sung bằng hành vi</h2>
<ol>
  <li><strong>Nhận diện tình huống:</strong> ghi lại lúc khoảng trống thể hiện rõ nhất.</li>
  <li><strong>Chọn một hành vi nhỏ:</strong> ví dụ lập ba việc quan trọng mỗi sáng thay vì cố thay đổi toàn bộ nếp sống.</li>
  <li><strong>Thực hiện liên tục:</strong> theo dõi trong vài tuần để phân biệt cảm hứng nhất thời với kỹ năng mới.</li>
  <li><strong>Đánh giá bằng kết quả:</strong> xem hành vi có giúp công việc và mối quan hệ tốt hơn không.</li>
</ol>

<h2>Tên gọi có làm hết số thiếu không?</h2>
<p>Trong công cụ, các chữ cái của tên được quy đổi thành số và có thể tạo biểu đồ hoàn chỉnh. Đây là một lớp tham khảo về cách năng lượng tên gọi bổ sung cho biểu đồ nền. Tuy nhiên, việc “có thêm số” trong tên không thay thế cho quá trình rèn luyện và không bảo đảm một đặc điểm sẽ tự xuất hiện.</p>

<h2>Khi nhiều số cùng thiếu</h2>
<p>Hãy kiểm tra xem ba ô trống có tạo thành một <a href="/bai-viet/mui-ten-trong-bieu-do-ngay-sinh">mũi tên trống</a> hay không. Mũi tên giúp đọc mối liên hệ giữa nhiều con số thay vì tách từng ô. Sau đó đối chiếu với số lặp và những năng lực đang có để tìm cách bù trừ thực tế.</p>
HTML,
  'faq' => [
    ['q'=>'Số thiếu trong biểu đồ giao thoa có xấu không?', 'a'=>'Không. Nó gợi ý một năng lực có thể không bộc lộ tự nhiên và cần được rèn luyện có ý thức, không phải khuyết điểm cố định.'],
    ['q'=>'Làm sao bổ sung số thiếu?', 'a'=>'Ưu tiên hành vi thực tế gắn với con số đó, thực hiện đều đặn và đánh giá bằng thay đổi trong đời sống thay vì chỉ dựa vào tên gọi.'],
    ['q'=>'Thiếu nhiều số có đáng lo không?', 'a'=>'Không. Nhiều biểu đồ có nhiều ô trống. Hãy đọc thêm các mũi tên, số lặp, hoàn cảnh sống và lựa chọn cá nhân để có góc nhìn cân bằng.'],
  ],
  'related' => ['bieu-do-giao-thoa-am-duong', 'bieu-do-giao-thoa-y-nghia-so-lap', 'mui-ten-trong-bieu-do-ngay-sinh', 'bieu-do-ngay-sinh-la-gi'],
],

'bieu-do-giao-thoa-y-nghia-so-lap' => [
  'title'       => 'Số Lặp Trong Biểu Đồ Giao Thoa: Đọc Thế Mạnh Đúng Cách',
  'description' => 'Cách đọc một số xuất hiện nhiều lần trong biểu đồ giao thoa âm–dương, phân biệt thế mạnh, xu hướng dùng quá mức và cách cân bằng.',
  'keyword'     => 'số lặp trong biểu đồ giao thoa',
  'updated'     => '2026-07-26',
  'intro'       => 'Số xuất hiện hai, ba hoặc nhiều lần không đơn giản là “càng nhiều càng tốt”; bài viết giúp bạn đọc cả mặt mạnh và nhu cầu cân bằng.',
  'body'        => <<<'HTML'
<p class="nsh-lead"><strong>Số lặp trong biểu đồ giao thoa</strong> là một con số xuất hiện từ hai lần trở lên sau khi hệ thống so sánh các biểu đồ thành phần. Nó thường cho thấy một chủ đề dễ được nhận biết hoặc sử dụng, nhưng số lượng nhiều không đồng nghĩa lúc nào cũng tốt hơn.</p>

<h2>Một lần, hai lần và nhiều lần khác nhau thế nào?</h2>
<ul>
  <li><strong>Một lần:</strong> phẩm chất có mặt nhưng thường cần môi trường phù hợp để thể hiện ổn định.</li>
  <li><strong>Hai lần:</strong> chủ đề dễ nhận thấy hơn và có thể trở thành một nguồn lực quen thuộc.</li>
  <li><strong>Ba lần trở lên:</strong> năng lượng nổi bật, đồng thời cần quan sát khả năng dùng quá mức hoặc thiếu cân bằng với các ô khác.</li>
</ul>
<p>Đây là nguyên tắc đọc định hướng, không phải thang điểm. Cần xem con số nằm trong mũi tên nào, đi cùng số nào và biểu hiện thực tế ra sao.</p>

<h2>Gợi ý quan sát từng số lặp</h2>
<div class="nsh-card">
  <ul style="margin-bottom:0">
    <li><strong>Số 1 lặp:</strong> cái tôi và dấu ấn cá nhân rõ; cần cân bằng giữa khẳng định bản thân và lắng nghe.</li>
    <li><strong>Số 2 lặp:</strong> nhạy cảm, trực giác và lòng trắc ẩn nổi bật; cần xây ranh giới để tránh quá tải cảm xúc.</li>
    <li><strong>Số 3 lặp:</strong> khả năng kết nối tư duy, cảm nhận và biểu đạt rõ; cần chuyển điều hiểu được thành kết quả cụ thể.</li>
    <li><strong>Số 4 lặp:</strong> trật tự, kỷ luật và năng lực tổ chức mạnh; cần tránh cứng nhắc khi hoàn cảnh thay đổi.</li>
    <li><strong>Số 5 lặp:</strong> nhu cầu diễn đạt và trao gửi tình yêu thương rõ; cần nói trực tiếp nhưng không để cảm xúc lấn át việc lắng nghe.</li>
    <li><strong>Số 6 lặp:</strong> óc sáng tạo nổi bật; cần có kênh sáng tạo lành mạnh và chú ý dấu hiệu căng thẳng, lo âu.</li>
    <li><strong>Số 7 lặp:</strong> thiên hướng học qua trải nghiệm và nghiên cứu thực tế; cần biến bài học thành hành động thay vì chỉ suy ngẫm.</li>
    <li><strong>Số 8 lặp:</strong> tính độc lập, năng động và phản ứng nhanh; cần tránh vội vàng hoặc tự tách mình khỏi sự hỗ trợ.</li>
    <li><strong>Số 9 lặp:</strong> hoài bão, lý tưởng và trách nhiệm nổi bật; cần chia mục tiêu lớn thành việc có thể hoàn tất.</li>
  </ul>
</div>

<h2>Vì sao phải biết số đến từ ngày nào?</h2>
<p>Biểu đồ giao thoa cho kết quả tổng hợp, nhưng hai biểu đồ thành phần vẫn cần được giữ để giải thích. Một số chỉ có trong ngày âm có thể được đọc như phẩm chất kín đáo hoặc gắn với đời sống nội tâm theo phương pháp của website. Một số nổi bật ở ngày dương thường dễ quan sát hơn trong hành trình bên ngoài. Đây là góc nhìn diễn giải, không phải quy luật khoa học tuyệt đối.</p>

<h2>Đọc số lặp cùng số thiếu</h2>
<p>Một biểu đồ có thể rất mạnh ở một vài ô và trống ở nhiều ô khác. Khi đó, câu hỏi hữu ích không phải “số nào tốt hơn”, mà là: bạn đang dựa quá nhiều vào thế mạnh quen thuộc nào, và kỹ năng nào cần được phát triển để cân bằng?</p>
<p>Ví dụ, nhiều số 1 nhưng thiếu số 2 có thể gợi ý việc luyện lắng nghe trước khi khẳng định quan điểm. Nhiều số 4 nhưng thiếu số 5 có thể nhắc bạn không chỉ sắp xếp mọi việc bằng kỷ luật, mà còn cần diễn đạt cảm xúc và tình yêu thương rõ ràng.</p>

<h2>Ba bước kiểm chứng trong đời sống</h2>
<ol>
  <li>Chọn con số lặp nhiều nhất và viết ra ba tình huống bạn thấy nó biểu hiện.</li>
  <li>Hỏi một người hiểu bạn để có góc nhìn bên ngoài.</li>
  <li>Giữ điểm mạnh nhưng thử một hành vi cân bằng trong 14 ngày.</li>
</ol>
<p>Nếu mô tả không phù hợp trải nghiệm của bạn, đừng cố ép bản thân vào kết quả. Hãy xem lại dữ liệu ngày sinh, cách chuyển đổi và đọc toàn bộ biểu đồ tại <a href="/bai-viet/bieu-do-giao-thoa-am-duong">hướng dẫn biểu đồ giao thoa</a>.</p>
HTML,
  'faq' => [
    ['q'=>'Số xuất hiện càng nhiều có càng tốt không?', 'a'=>'Không. Số lặp thường là chủ đề nổi bật, nhưng dùng quá mức có thể tạo mất cân bằng. Cần đọc cùng các số khác và hành vi thực tế.'],
    ['q'=>'Ba số giống nhau trong biểu đồ có ý nghĩa gì?', 'a'=>'Nó cho thấy chủ đề của con số đó khá nổi bật. Ý nghĩa cụ thể còn phụ thuộc vị trí trong các mũi tên, những số thiếu và cách bạn thể hiện trong đời sống.'],
    ['q'=>'Nên đọc số lặp ở ngày âm hay ngày dương?', 'a'=>'Nên đọc riêng cả hai trước, sau đó dùng biểu đồ giao thoa để tổng hợp. Việc biết nguồn gốc con số giúp phần diễn giải có bối cảnh hơn.'],
  ],
  'related' => ['bieu-do-giao-thoa-am-duong', 'bieu-do-giao-thoa-y-nghia-so-thieu', 'bieu-do-giao-thoa-vi-du-cach-tinh', 'mui-ten-bieu-do-ngay-sinh'],
],

'bieu-do-giao-thoa-ung-dung-cong-viec-tinh-cam' => [
  'title'       => 'Ứng Dụng Biểu Đồ Giao Thoa Vào Công Việc Và Tình Cảm',
  'description' => 'Cách biến kết quả biểu đồ giao thoa âm–dương thành câu hỏi và hành động thực tế trong công việc, tình cảm và phát triển bản thân.',
  'keyword'     => 'ứng dụng biểu đồ giao thoa',
  'updated'     => '2026-07-26',
  'intro'       => 'Một quy trình thực tế để dùng biểu đồ giao thoa như công cụ tự quan sát, không biến kết quả thành nhãn dán hay lời tiên đoán.',
  'body'        => <<<'HTML'
<p class="nsh-lead">Giá trị của <strong>biểu đồ giao thoa</strong> không nằm ở việc gọi tên thật nhiều đặc điểm, mà ở khả năng giúp bạn đặt câu hỏi tốt hơn. Mỗi số hiện diện, số lặp hay số thiếu chỉ hữu ích khi được chuyển thành điều có thể quan sát và thử nghiệm trong đời sống.</p>

<h2>Quy trình 4 bước để ứng dụng</h2>
<ol>
  <li><strong>Chọn một chủ đề:</strong> chỉ tập trung vào công việc, giao tiếp hoặc một mối quan hệ ở mỗi lần đọc.</li>
  <li><strong>Tìm một nguồn lực:</strong> chọn số lặp hoặc mũi tên đang hỗ trợ bạn.</li>
  <li><strong>Tìm một khoảng cần rèn:</strong> chọn một số thiếu liên quan trực tiếp đến vấn đề.</li>
  <li><strong>Đặt hành động nhỏ:</strong> thử trong 7–14 ngày rồi đánh giá bằng kết quả thực tế.</li>
</ol>

<h2>Ứng dụng trong công việc</h2>
<p>Thay vì hỏi “Tôi hợp nghề gì?”, hãy dùng biểu đồ để trả lời ba câu hỏi cụ thể hơn:</p>
<ul>
  <li>Tôi thường giải quyết công việc bằng cách nào?</li>
  <li>Môi trường nào giúp thế mạnh của tôi phát huy?</li>
  <li>Kỹ năng nào đang làm tôi chậm lại và có thể rèn được?</li>
</ul>
<div class="nsh-card">
  <p><strong>Ví dụ ứng dụng:</strong> Nếu biểu đồ nổi bật nhóm 1–4–7, bạn có thể quan sát khả năng hành động và tổ chức thực tế. Nếu đồng thời thiếu số 2, mục tiêu phát triển không nhất thiết là đổi nghề, mà có thể là luyện lắng nghe, phối hợp và phản hồi trong nhóm.</p>
</div>
<p>Đối chiếu kết quả với năng lực chuyên môn, kinh nghiệm, điều kiện tài chính và nhu cầu thị trường. Thần số học không nên là tiêu chí duy nhất để chọn ngành hoặc nghỉ việc.</p>

<h2>Ứng dụng trong tình cảm</h2>
<p>Biểu đồ cá nhân giúp bạn quan sát cách mình bộc lộ nhu cầu; công cụ độ hợp giúp hai người có thêm điểm bắt đầu để trò chuyện. Không nên dùng con số để kết luận ai “không hợp” hoặc đổ lỗi cho một đặc điểm cố định.</p>
<ul>
  <li>Số 1 nổi bật: thực hành nói nhu cầu rõ mà không áp đặt.</li>
  <li>Số 2 nổi bật: giữ sự thấu cảm nhưng xây ranh giới cảm xúc.</li>
  <li>Số 4 nổi bật: tạo cảm giác ổn định nhưng dành chỗ cho thay đổi.</li>
  <li>Số 5 thiếu: chủ động gọi tên cảm xúc và tạo thời gian kết nối.</li>
  <li>Số 6 nổi bật: duy trì một kênh sáng tạo lành mạnh và nhận diện sớm khi căng thẳng, lo âu tăng lên.</li>
</ul>

<h2>Ứng dụng vào phát triển bản thân</h2>
<p>Hãy chọn một hành vi có thể đo được. “Trở nên cân bằng hơn” quá rộng; “mỗi tuần có một buổi không dùng điện thoại để nhìn lại cảm xúc” cụ thể hơn. “Kỷ luật hơn” khó đánh giá; “hoàn thành ba việc quan trọng trước 11 giờ trong năm ngày” dễ theo dõi hơn.</p>

<h2>Những cách dùng nên tránh</h2>
<ul>
  <li>Dùng kết quả để gắn nhãn bản thân hoặc người khác.</li>
  <li>Coi số thiếu là khiếm khuyết không thể thay đổi.</li>
  <li>Đưa ra quyết định tài chính, sức khỏe, pháp lý hoặc chấm dứt quan hệ chỉ dựa trên biểu đồ.</li>
  <li>Đọc từng con số riêng lẻ mà bỏ qua bối cảnh, trải nghiệm và hành vi thực tế.</li>
</ul>

<h2>Mẫu kế hoạch 14 ngày</h2>
<div class="nsh-card">
  <p><strong>Ngày 1:</strong> chọn một số lặp làm nguồn lực và một số thiếu làm kỹ năng cần rèn.</p>
  <p><strong>Ngày 2–13:</strong> thực hiện một hành vi nhỏ mỗi ngày, ghi lại điều xảy ra.</p>
  <p style="margin-bottom:0"><strong>Ngày 14:</strong> đánh giá điều gì có ích, điều gì không phù hợp và quyết định có tiếp tục hay điều chỉnh.</p>
</div>
<p>Nếu chưa biết bắt đầu từ đâu, hãy tra cứu lại và đọc theo thứ tự trong bài <a href="/bai-viet/bieu-do-giao-thoa-am-duong">hướng dẫn biểu đồ giao thoa âm–dương</a>.</p>
HTML,
  'faq' => [
    ['q'=>'Có thể dùng biểu đồ giao thoa để chọn nghề không?', 'a'=>'Có thể dùng để tham khảo cách làm việc và kỹ năng cần rèn, nhưng phải đối chiếu với năng lực, kinh nghiệm, điều kiện tài chính và nhu cầu thị trường.'],
    ['q'=>'Biểu đồ giao thoa có quyết định hai người hợp nhau không?', 'a'=>'Không. Nó chỉ gợi ý chủ đề giao tiếp và khác biệt để hai người trao đổi; chất lượng mối quan hệ phụ thuộc vào hành vi và sự vun đắp thực tế.'],
    ['q'=>'Nên ứng dụng bao nhiêu con số cùng lúc?', 'a'=>'Nên bắt đầu với một thế mạnh và một kỹ năng cần rèn, đặt hành động nhỏ trong 7–14 ngày rồi mới mở rộng.'],
  ],
  'related' => ['bieu-do-giao-thoa-am-duong', 'bieu-do-giao-thoa-y-nghia-so-thieu', 'nghe-nghiep-theo-than-so-hoc', 'than-so-hoc-tinh-yeu'],
],

];
