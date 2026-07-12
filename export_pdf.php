<?php
/*
|--------------------------------------------------------------------------
| export_pdf.php — Tạo PDF kết quả (có đánh số trang) bằng wkhtmltopdf
|--------------------------------------------------------------------------
| Nhận lại dữ liệu (POST) giống trang kết quả, render HTML rồi gọi
| wkhtmltopdf để tạo PDF và trả về cho người dùng tải xuống.
|
| YÊU CẦU: đã cài wkhtmltopdf trên máy chủ và chỉnh đúng đường dẫn $WKHTMLTOPDF
| bên dưới. Tải tại: https://wkhtmltopdf.org/downloads.html
*/

// ====== CHỈNH ĐƯỜNG DẪN wkhtmltopdf CHO ĐÚNG MÁY CHỦ CỦA BẠN ======
$WKHTMLTOPDF = 'C:\\Program Files\\wkhtmltopdf\\bin\\wkhtmltopdf.exe';
// (Linux thường là: '/usr/bin/wkhtmltopdf')
// ==================================================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Phương thức không hợp lệ.');
}

// 1) Render HTML của trang kết quả (calculate.php dùng $_POST sẵn có)
ob_start();
include __DIR__ . '/calculate.php';
$html = ob_get_clean();

// 2) Mở sẵn tất cả mục bấm-xổ để in đầy đủ nội dung
$html = str_replace('<details class=', '<details open class=', $html);

// 3) Ghi HTML ra file tạm
$tmpHtml = tempnam(sys_get_temp_dir(), 'nsh') . '.html';
$tmpPdf  = tempnam(sys_get_temp_dir(), 'nsh') . '.pdf';
file_put_contents($tmpHtml, $html);

// 4) Tên file theo họ tên
$name = preg_replace('/[^\p{L}\p{N}]+/u', '-', trim($_POST['full_name'] ?? 'KetQua'));
$name = trim($name, '-');
if ($name === '') $name = 'KetQua';

// 5) Gọi wkhtmltopdf
$cmd = escapeshellarg($WKHTMLTOPDF)
     . ' --print-media-type --enable-local-file-access --quiet'
     . ' --page-size A4'
     . ' --margin-top 12mm --margin-bottom 16mm --margin-left 10mm --margin-right 10mm'
     . ' --footer-center "Trang [page] / [topage]"'
     . ' --footer-font-name "Segoe UI" --footer-font-size 8 --footer-spacing 6 --footer-line'
     . ' ' . escapeshellarg($tmpHtml)
     . ' ' . escapeshellarg($tmpPdf);

$output = [];
$code = 0;
exec($cmd . ' 2>&1', $output, $code);

// 6) Kiểm tra & trả về
if (!file_exists($tmpPdf) || filesize($tmpPdf) < 600) {
    @unlink($tmpHtml);
    @unlink($tmpPdf);
    http_response_code(500);
    header('Content-Type: text/html; charset=utf-8');
    echo '<div style="font-family:sans-serif;max-width:640px;margin:40px auto;line-height:1.6">';
    echo '<h3>Không tạo được PDF</h3>';
    echo '<p>Hãy kiểm tra lại đường dẫn <code>wkhtmltopdf</code> trong file <code>export_pdf.php</code> '
       . '(biến <code>$WKHTMLTOPDF</code>), và chắc chắn máy chủ đã cài wkhtmltopdf.</p>';
    echo '<p>Đường dẫn đang dùng: <code>' . htmlspecialchars($WKHTMLTOPDF) . '</code></p>';
    if (!empty($output)) {
        echo '<p>Thông báo từ wkhtmltopdf:</p><pre style="white-space:pre-wrap;background:#f5f5f5;padding:12px;border-radius:8px">'
           . htmlspecialchars(implode("\n", $output)) . '</pre>';
    }
    echo '</div>';
    exit;
}

header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="NhanSoHoc-' . $name . '.pdf"');
header('Content-Length: ' . filesize($tmpPdf));
header('Cache-Control: private, max-age=0, must-revalidate');
readfile($tmpPdf);

@unlink($tmpHtml);
@unlink($tmpPdf);