<?php
/* Hướng dẫn thực hành dựa trên các quy ước hiện hành của công cụ NSH. */
return [
    'cach-doc-ket-qua-than-so-hoc' => [
        'title' => 'Cách đọc kết quả thần số học cho người mới',
        'description' => 'Đọc báo cáo Nhân Số Học theo từng bước: phân biệt số chủ đạo, biểu đồ giao thoa, chỉ số theo tên và năm cá nhân qua ví dụ ngày sinh 09/01/1991.',
        'intro' => 'Đọc báo cáo từ số chủ đạo đến biểu đồ ngày sinh và năm cá nhân, với một ví dụ có thể tự kiểm tra.',
        'group' => 'thuc-hanh',
        'updated' => '2026-12-04',
        'image' => 'doc-ket-qua-nsh.jpg',
        'image_alt' => 'Ngày 09/01/1991 có tổng các chữ số là 30, rút gọn thành số chủ đạo 3.',
        'body' => <<<'HTML'
<p class="nsh-lead">Khi mở báo cáo Nhân Số Học lần đầu, hãy kiểm tra ngày sinh đã nhập, đọc số chủ đạo theo ngày dương, rồi chọn một phần để tìm hiểu sâu hơn. Biểu đồ ngày sinh cho thấy các chữ số xuất hiện ở đâu, còn năm cá nhân dùng để tham khảo một năm cụ thể.</p>

<h2>1. Đối chiếu ngày sinh và số chủ đạo</h2>
<p>Ví dụ với ngày dương lịch <strong>09/01/1991</strong>, tổng các chữ số là <strong>30</strong> và kết quả rút gọn là <strong>3</strong>. Nếu báo cáo hiện thêm ngày âm lịch hoặc ngày trên giấy tờ, hãy đọc nhãn của từng kết quả. Số tính từ biểu đồ giao thoa ở phần đường đời và công việc dùng một tập chữ số khác nên có thể khác số 3 trong ví dụ trên.</p>
<p>Để tự đối chiếu bằng tay, xem <a href="/bai-viet/cach-tinh-con-so-chu-dao">quy tắc rút gọn số chủ đạo của NSH</a>, bao gồm các trường hợp giữ số 10, 11, 22, 33 và 44.</p>

<h2>2. Đọc biểu đồ theo nguồn dữ liệu</h2>
<p>Biểu đồ từng ngày đếm các chữ số từ 1 đến 9 trong ngày đó. Biểu đồ giao thoa lấy số lần xuất hiện lớn nhất của mỗi chữ số giữa các ngày được dùng. Trong biểu đồ hoàn chỉnh, NSH bổ sung các chữ số quy đổi từ tên thường gọi. Khi ô trống xuất hiện ở biểu đồ giao thoa, nó cho biết chữ số đó chưa có trong các ngày đem so sánh.</p>
<p>Hãy <a href="/bai-viet/bieu-do-giao-thoa-am-duong">xem cách đọc biểu đồ giao thoa âm–dương</a> nếu bạn muốn biết vì sao một chữ số xuất hiện với số lần khác nhau giữa các biểu đồ.</p>

<h2>3. Xác định phần nào dùng họ tên, phần nào dùng năm</h2>
<div class="nsh-table-wrap">
<table>
  <thead><tr><th scope="col">Phần báo cáo</th><th scope="col">Dữ liệu được dùng</th></tr></thead>
  <tbody>
    <tr><th scope="row">Linh hồn và biểu đạt</th><td>Nguyên âm và phụ âm trong toàn bộ họ tên.</td></tr>
    <tr><th scope="row">Biểu đồ hoàn chỉnh</th><td>Biểu đồ giao thoa cùng tên thường gọi. Nếu bỏ trống ô tên gọi, hệ thống dùng từ cuối của họ tên.</td></tr>
    <tr><th scope="row">Năm cá nhân</th><td>Ngày và tháng sinh dương lịch cùng năm hiện tại, rút gọn về 1 đến 9.</td></tr>
  </tbody>
</table>
</div>
<p>Đổi biệt danh có thể làm thay đổi phần biểu đồ hoàn chỉnh. Phần linh hồn và biểu đạt vẫn lấy dữ liệu từ trường họ tên, nên hãy sửa đúng trường nếu bạn đang đối chiếu hai cách viết tên.</p>

<h2>4. Chọn một câu hỏi để suy ngẫm</h2>
<p>Ví dụ, nếu bạn đang đọc về cách thể hiện bản thân, hãy ghi lại một cuộc trò chuyện bạn thấy mình diễn đạt rõ và một cuộc trò chuyện bạn muốn làm khác đi. Dùng trải nghiệm cụ thể để xem cách diễn giải có ích với bạn đến đâu. Thần số học là một hệ diễn giải tham khảo, không phải bài kiểm tra tâm lý.</p>
HTML,
        'faq' => [
            ['q' => 'Có cần nhập ngày sinh trên giấy tờ?', 'a' => 'Bạn có thể để trống nếu ngày giấy tờ trùng với ngày dương. Nếu khác, ngày đó được hiển thị để đối chiếu và có thể tham gia biểu đồ giao thoa.'],
            ['q' => 'Ngày sinh dùng cho đỉnh cao có đổi năm cá nhân không?', 'a' => 'Tùy chọn đó chỉ đổi dữ liệu của phần đỉnh cao. Năm cá nhân vẫn dùng ngày và tháng sinh dương lịch.'],
        ],
        'related' => ['cach-tinh-con-so-chu-dao', 'bieu-do-giao-thoa-am-duong', 'cach-tinh-so-linh-hon-va-so-bieu-dat-theo-ten', 'cach-tinh-nam-ca-nhan'],
    ],

    'cach-tinh-so-linh-hon-va-so-bieu-dat-theo-ten' => [
        'title' => 'Cách tính số linh hồn và số biểu đạt theo họ tên',
        'description' => 'Tính số linh hồn và số biểu đạt theo cách NSH xử lý tên tiếng Việt. Có bảng quy đổi, quy ước chữ Y và ví dụ từng bước với tên Đỗ Mỹ Linh.',
        'intro' => 'Cách tách nguyên âm và phụ âm trong tên tiếng Việt, có bảng quy đổi và ví dụ từng bước.',
        'group' => 'thuc-hanh',
        'updated' => '2026-12-04',
        'image' => 'linh-hon-bieu-dat.jpg',
        'image_alt' => 'Ví dụ Đỗ Mỹ Linh cho số linh hồn 22 từ nguyên âm và số biểu đạt 6 từ phụ âm.',
        'body' => <<<'HTML'
<p class="nsh-lead">Nhân Số Học tính <strong>số linh hồn từ nguyên âm</strong> và <strong>số biểu đạt từ phụ âm</strong> trong toàn bộ họ tên. Website bỏ dấu tiếng Việt, đổi Đ thành D, rồi xếp Y vào nhóm nguyên âm. Nếu đối chiếu với công cụ khác, hãy kiểm tra cách công cụ đó định nghĩa từng chỉ số.</p>

<h2>Bảng chữ cái Pythagoras dùng tại NSH</h2>
<div class="nsh-table-wrap">
<table>
  <thead><tr><th scope="col">Giá trị</th><th scope="col">Chữ cái sau khi bỏ dấu</th><th scope="col">Giá trị</th><th scope="col">Chữ cái sau khi bỏ dấu</th></tr></thead>
  <tbody>
    <tr><th scope="row">1</th><td>A, J, S</td><th scope="row">6</th><td>F, O, X</td></tr>
    <tr><th scope="row">2</th><td>B, K, T</td><th scope="row">7</th><td>G, P, Y</td></tr>
    <tr><th scope="row">3</th><td>C, L, U</td><th scope="row">8</th><td>H, Q, Z</td></tr>
    <tr><th scope="row">4</th><td>D, M, V</td><th scope="row">9</th><td>I, R</td></tr>
    <tr><th scope="row">5</th><td>E, N, W</td><td></td><td></td></tr>
  </tbody>
</table>
</div>
<p>Khi đếm, bỏ khoảng trắng và ký hiệu không thuộc A–Z. NSH dùng A, E, I, O, U, Y làm nguyên âm. Các chữ cái còn lại được tính là phụ âm.</p>

<h2>Ví dụ tính với tên Đỗ Mỹ Linh</h2>
<ol>
  <li><strong>Chuẩn hóa.</strong> Đỗ Mỹ Linh trở thành DO MY LINH.</li>
  <li><strong>Tính số linh hồn.</strong> O = 6, Y = 7, I = 9. Tổng là 22 và NSH giữ số 22.</li>
  <li><strong>Tính số biểu đạt.</strong> D = 4, M = 4, L = 3, N = 5, H = 8. Tổng là 24, rút gọn thành 6.</li>
  <li><strong>Tính số hoàn chỉnh theo tên.</strong> Cộng hai kết quả đã rút gọn: 22 + 6 = 28, rồi 2 + 8 = 10. Website giữ số 10 trong nhóm chỉ số theo tên.</li>
</ol>
<p>Nếu một nhóm chữ không có ký tự phù hợp, công cụ không đưa ra chỉ số cho nhóm đó. Khi cộng tổng theo tên, kiểm tra cả quy tắc rút gọn và thứ tự các bước, vì cộng mọi chữ trước có thể cho kết quả khác.</p>

<h2>Họ tên và tên thường gọi có vai trò gì?</h2>
<p>Họ tên là đầu vào của hai phép tính trên. Ô <strong>Tên thường gọi</strong> bổ sung dữ liệu vào biểu đồ hoàn chỉnh. Ví dụ, nhập biệt danh ở ô đó có thể đổi số lần xuất hiện của chữ số trong biểu đồ nhưng vẫn cho số linh hồn 22 và số biểu đạt 6 khi họ tên là Đỗ Mỹ Linh.</p>
<p>Để hiểu cách đọc phần diễn giải, xem <a href="/bai-viet/so-linh-hon">số linh hồn</a>, <a href="/bai-viet/so-bieu-dat">số biểu đạt</a> và <a href="/bai-viet/cach-doc-ket-qua-than-so-hoc">cách đọc báo cáo NSH</a>.</p>
HTML,
        'faq' => [
            ['q' => 'Đổi dấu tiếng Việt có làm thay đổi chỉ số theo tên?', 'a' => 'Các biến thể dấu của cùng chữ cái được chuyển về cùng chữ gốc. Ví dụ Ô và Ơ đều về O. Nếu đổi chữ gốc hoặc thêm, bớt ký tự thì tổng có thể đổi.'],
            ['q' => 'Số biểu đạt ở mọi công cụ có tính như NSH?', 'a' => 'Các công cụ có thể dùng tên gọi và quy ước khác nhau. NSH dùng phụ âm cho chỉ số có nhãn Số biểu đạt trong báo cáo của mình.'],
        ],
        'related' => ['so-linh-hon', 'so-bieu-dat', 'cach-doc-ket-qua-than-so-hoc', 'cach-dat-ten-theo-bieu-do-ngay-sinh'],
    ],

    'cach-doc-ket-qua-do-hop-doi-than-so-hoc' => [
        'title' => 'Cách đọc kết quả tra độ hợp đôi theo thần số học',
        'description' => 'Tìm hiểu công cụ độ hợp đôi dùng ngày sinh nào, xử lý số 33 ra sao và cách dùng kết quả để đặt câu hỏi về giao tiếp và kỳ vọng.',
        'intro' => 'Hiểu cách hai ngày sinh được đối chiếu và dùng kết quả để bắt đầu một cuộc trò chuyện.',
        'group' => 'thuc-hanh',
        'updated' => '2026-12-04',
        'image' => 'doc-do-hop-doi.jpg',
        'image_alt' => 'Ví dụ cặp con số chủ đạo 3 và 33, với 33 được rút gọn thành 6 khi đối chiếu.',
        'body' => <<<'HTML'
<p class="nsh-lead">Công cụ độ hợp đôi của Nhân Số Học dùng <strong>ngày sinh dương lịch của hai người</strong> để tính số chủ đạo và đối chiếu cặp số. Tên có thể để trống. Nhãn và số sao mô tả cách website phân loại cặp số theo quy ước của công cụ.</p>

<h2>Cách website đối chiếu hai con số</h2>
<p>Trước hết, công cụ tính số chủ đạo cho mỗi ngày sinh. Sau đó, mỗi số được rút về một chữ số để đối chiếu. Vì vậy ô số chủ đạo có thể hiển thị 33, trong khi phép đối chiếu dùng 6. Một số báo cáo cũng đưa ra gợi ý riêng về điểm tương đồng hoặc điểm cần bàn thêm.</p>

<h2>Ví dụ với ngày 09/01/1991 và 16/01/1996</h2>
<ol>
  <li><strong>09/01/1991:</strong> tổng chữ số 30, rút gọn thành 3.</li>
  <li><strong>16/01/1996:</strong> tổng chữ số 33. Báo cáo hiện 33, còn phép đối chiếu dùng 3 + 3 = 6.</li>
  <li><strong>Cặp 3 và 6:</strong> công cụ hiện nhãn <strong>Bổ trợ cho nhau</strong>. Bạn có thể thử hai ngày sinh trên tại <a href="/hop.php">trang tra độ hợp đôi</a>.</li>
</ol>

<h2>Dùng kết quả để đặt câu hỏi cụ thể</h2>
<p>Nếu bạn thấy mô tả về khác biệt trong giao tiếp có phần phù hợp, thử hỏi nhau: “Khi đổi kế hoạch đột xuất, mình muốn báo trước cho nhau như thế nào?” Câu trả lời giúp hai người thống nhất được một việc cụ thể. Bạn cũng có thể ghi lại một ví dụ trong tuần rồi quay lại chủ đề này sau.</p>
<p>Mức sao do quy tắc trong công cụ gán cho cặp số. Các quyết định về mối quan hệ nên dựa vào những gì hai người thực sự trải nghiệm, bao gồm cách tôn trọng ranh giới, xử lý bất đồng và giữ cam kết.</p>

<h2>Khi hai kết quả khác nhau</h2>
<p>Kiểm tra ngày đã nhập là ngày dương lịch, đúng thứ tự ngày, tháng và năm. Nếu báo cáo cá nhân của bạn còn có số tính từ giao thoa, hãy đối chiếu riêng con số chủ đạo từ ngày dương với trang độ hợp. Tìm hiểu thêm trong <a href="/bai-viet/cach-tinh-con-so-chu-dao">hướng dẫn tự tính con số chủ đạo</a>.</p>
HTML,
        'faq' => [
            ['q' => 'Đổi thứ tự nhập hai người có đổi mức độ hợp?', 'a' => 'Nhãn mức độ hợp giữ nguyên khi đổi thứ tự. Phần hiển thị thông tin của từng người sẽ theo thứ tự bạn nhập.'],
            ['q' => 'Điền họ tên có đổi điểm độ hợp không?', 'a' => 'Điểm được tính dựa trên hai ngày sinh. Họ tên giúp nhận ra ai là ai trong báo cáo và ảnh chia sẻ.'],
        ],
        'related' => ['than-so-hoc-tinh-yeu', 'cach-tinh-con-so-chu-dao', 'cach-doc-ket-qua-than-so-hoc'],
    ],

    'cach-dat-ten-theo-bieu-do-ngay-sinh' => [
        'title' => 'Cách thử tên theo biểu đồ ngày sinh',
        'description' => 'Hướng dẫn dùng công cụ gợi ý đặt tên NSH để tìm các chữ số còn thiếu và so sánh hai tên gọi bằng ví dụ An, Bình.',
        'intro' => 'Thử tên gọi, xem từng chữ bổ sung số nào và so sánh hai phương án trước khi chọn.',
        'group' => 'thuc-hanh',
        'updated' => '2026-12-04',
        'image' => 'thu-ten-bieu-do.jpg',
        'image_alt' => 'Tên An bổ sung các số 1 và 5. Tên Bình bổ sung các số 2, 9, 5 và 8.',
        'body' => <<<'HTML'
<p class="nsh-lead">Để thử một tên theo biểu đồ ngày sinh, nhập ngày sinh dương lịch vào công cụ gợi ý đặt tên, xem các số còn thiếu, rồi gõ từng tên gọi dự định. Bạn sẽ thấy tên thêm chữ số nào vào biểu đồ giao thoa.</p>

<h2>Đọc biểu đồ trước khi thử tên</h2>
<p>NSH tự đổi ngày dương sang ngày âm rồi lấy tần suất lớn nhất của từng chữ số giữa hai ngày. Trong công cụ đặt tên, số 1 và 2 có mục tiêu tối thiểu hai lần, các số từ 3 đến 9 có mục tiêu tối thiểu một lần. Riêng số 3 có thêm ghi chú khi vượt hai lần. Các mốc này là quy ước của công cụ để bạn so sánh các phương án.</p>
<p>Ví dụ, nếu biểu đồ đã có một số 2, công cụ sẽ báo còn thiếu một số 2 so với mốc tối thiểu. Nếu số 5 đã xuất hiện một lần, tên có thêm số 5 sẽ tăng tần suất ở ô này mà không lấp thêm ô đang thiếu.</p>

<h2>Thử hai phương án An và Bình</h2>
<p>Giả sử biểu đồ đang cần thêm một số 2 và một số 5. Tên <strong>An</strong> được quy đổi thành A = 1, N = 5. Tên <strong>Bình</strong> được quy đổi thành B = 2, I = 9, N = 5, H = 8. Với dữ liệu giả định này, An thêm số 5, còn Bình thêm cả số 2 và số 5.</p>
<p>Hãy so hai phương án trên cùng một ngày sinh và để ý các ô được bổ sung. Trong báo cáo tra cứu cá nhân, tên thường gọi cũng là phần được ghép vào biểu đồ hoàn chỉnh. Phần chỉ số theo họ tên dùng toàn bộ họ tên, theo cách tính riêng.</p>

<h2>Chọn tên dễ dùng trong đời sống</h2>
<p>Sau khi thử biểu đồ, hãy đọc tên cùng họ, thử gọi thành tiếng và cân nhắc cách viết trên giấy tờ. Một tên có âm dễ nghe, cách viết rõ và ý nghĩa phù hợp với gia đình có thể là lựa chọn tốt dù biểu đồ vẫn còn ô trống.</p>
<p>Bạn có thể thử ngay tại <a href="/goi-y-ten.php">công cụ gợi ý đặt tên</a> hoặc xem <a href="/bai-viet/bieu-do-giao-thoa-am-duong">cách NSH lập biểu đồ giao thoa</a>.</p>
HTML,
        'faq' => [
            ['q' => 'Có phải nhập cả họ và tên ở ô thử tên?', 'a' => 'Để so sánh với biểu đồ hoàn chỉnh của báo cáo cá nhân, hãy nhập đúng tên thường gọi mà bạn định dùng.'],
            ['q' => 'Để trống một ô có nghĩa là tên không phù hợp?', 'a' => 'Ô trống chỉ cho biết chữ số tương ứng chưa xuất hiện theo quy ước của biểu đồ. Bạn vẫn có thể chọn tên dựa trên âm đọc, ý nghĩa và cách dùng trong gia đình.'],
        ],
        'related' => ['bieu-do-giao-thoa-am-duong', 'cach-tinh-so-linh-hon-va-so-bieu-dat-theo-ten', 'cach-doc-ket-qua-than-so-hoc'],
    ],
];
