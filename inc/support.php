<?php
/*
|--------------------------------------------------------------------------
| inc/support.php — Module hỗ trợ: Ủng hộ (cà phê) + Tư vấn 1-1
|--------------------------------------------------------------------------
| Tự tạo CSS riêng (không phụ thuộc theme), dùng được trên cả trang kết quả
| (nền sáng) lẫn trang bài viết SEO (nền tối).
|
| >>> CHỈNH THÔNG TIN CỦA BẠN Ở KHỐI HẰNG SỐ BÊN DƯỚI <<<
*/

if (!defined('NSH_ZALO_LINK'))    define('NSH_ZALO_LINK', 'https://zalo.me/0705926614');
if (!defined('NSH_ZALO_LABEL'))   define('NSH_ZALO_LABEL', '0705 926 614 (My)');

/* --- ỦNG HỘ ---
   NSH_SUPPORT_QR : đường dẫn ảnh QR chuyển khoản (VietQR/MoMo). Để '' nếu chưa có.
   NSH_SUPPORT_NOTE: dòng thông tin tài khoản hiển thị cạnh QR.
   Cách tạo QR miễn phí: vào app ngân hàng/MoMo lấy ảnh "QR nhận tiền", hoặc dùng
   VietQR — đặt NSH_SUPPORT_QR = 'https://img.vietqr.io/image/<BIN>-<SoTaiKhoan>-compact2.png?accountName=<TEN>'
*/
if (!defined('NSH_SUPPORT_QR'))   define('NSH_SUPPORT_QR', '/img/qr-ung-ho.png');            // ví dụ: '/img/qr-ung-ho.png'
if (!defined('NSH_SUPPORT_NOTE')) define('NSH_SUPPORT_NOTE', 'Ngân hàng Vietcombank · STK 0071001242290 · NGO KIEU MY'); // ← SỬA THÀNH THÔNG TIN THẬT

/* --- TƯ VẤN ---
   NSH_CONSULT_PRICE: dòng hiển thị giá/đặt lịch (để giá cụ thể hoặc lời mời nhắn tin). */
if (!defined('NSH_CONSULT_PRICE')) define('NSH_CONSULT_PRICE', 'Nhắn Zalo để được tư vấn (miễn phí).');

if (!function_exists('nsh_mz_esc')) {
    function nsh_mz_esc($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
}

/* In CSS một lần cho mỗi trang */
function nsh_support_css(){
    static $done = false; if ($done) return; $done = true;
    ?>
<style>
.nsh-mz{max-width:680px;margin:44px auto 0;font-family:'Be Vietnam Pro',system-ui,Segoe UI,sans-serif}
.nsh-mz *{box-sizing:border-box}
.nsh-mz-grid{display:grid;gap:16px;grid-template-columns:1fr}
@media(min-width:620px){.nsh-mz-grid{grid-template-columns:1fr 1fr}}
.nsh-mz-card{background:linear-gradient(160deg,#ffffff,#FAF8FE);border:1px solid #E7E4F3;border-radius:18px;
  padding:22px;color:#221C46;box-shadow:0 8px 28px rgba(67,57,138,.07)}
.nsh-mz-card h3{margin:0 0 8px;font-size:18px;color:#43398A;font-weight:700;font-family:'Playfair Display',serif}
.nsh-mz-card p{margin:0 0 12px;font-size:14.5px;line-height:1.7;color:#4a4570}
.nsh-mz-card ul{margin:0 0 14px;padding-left:18px;font-size:14px;color:#4a4570}
.nsh-mz-card li{margin:5px 0}
.nsh-mz-btn{display:inline-block;padding:11px 20px;border-radius:999px;font-weight:700;font-size:14.5px;
  text-decoration:none;color:#fff;background:linear-gradient(135deg,#6D5DD3,#43398A)}
.nsh-mz-btn:hover{filter:brightness(1.08);color:#fff}
.nsh-mz-price{font-size:13.5px;color:#43398A;font-weight:600;margin:0 0 12px}
.nsh-mz-qr{display:flex;flex-direction:column;gap:12px;align-items:center;text-align:center}
.nsh-mz-qr img{width:180px;height:180px;border-radius:14px;border:1px solid #E7E4F3;background:#fff;object-fit:contain;padding:6px}
.nsh-mz-ph{width:180px;height:180px;border-radius:14px;border:1px dashed #C9C3E6;
  display:flex;align-items:center;justify-content:center;text-align:center;font-size:12px;color:#9590bb;padding:10px}
.nsh-mz-note{font-size:13px;color:#6b6690;line-height:1.6}
@media print{.nsh-mz{display:none}}
</style>
<?php
}

/* Thẻ tư vấn 1-1 */
function nsh_consult_box(){
    ?>
<div class="nsh-mz-card">
  <h3>Tư vấn 1-1 chuyên sâu</h3>
  <p>Muốn hiểu sâu hơn những con số của mình? Đặt một buổi tư vấn cá nhân:</p>
  <ul>
    <li>Phân tích toàn diện biểu đồ &amp; các chỉ số của bạn</li>
    <li>Định hướng cá nhân hoá cho công việc và các mối quan hệ</li>
    <li>Bản luận giải chuyên sâu (PDF) biên soạn riêng cho bạn</li>
    <li>Hỏi đáp trực tiếp với người tư vấn</li>
  </ul>
  <p class="nsh-mz-price"><?= nsh_mz_esc(NSH_CONSULT_PRICE) ?></p>
  <a class="nsh-mz-btn" href="<?= nsh_mz_esc(NSH_ZALO_LINK) ?>" target="_blank" rel="noopener">Nhắn Zalo tư vấn miễn phí</a>
</div>
<?php
}

/* Thẻ ủng hộ (cà phê) */
function nsh_support_box(){
    ?>
<div class="nsh-mz-card">
  <h3>Ủng hộ duy trì website</h3>
  <p>Công cụ này hoàn toàn miễn phí. Nếu thấy hữu ích, bạn có thể mời mình một ly cà phê để góp phần trả phí máy chủ — hoàn toàn tuỳ tâm.</p>
  <div class="nsh-mz-qr">
    <?php if (NSH_SUPPORT_QR !== ''): ?>
      <img src="<?= nsh_mz_esc(NSH_SUPPORT_QR) ?>" alt="Mã QR ủng hộ" loading="lazy">
    <?php else: ?>
      <div class="nsh-mz-ph">Đặt ảnh QR tại đây<br>(/img/qr-ung-ho.png)</div>
    <?php endif; ?>
    <div class="nsh-mz-note"><?= nsh_mz_esc(NSH_SUPPORT_NOTE) ?><br>Cảm ơn bạn đã đồng hành.</div>
  </div>
</div>
<?php
}

/* Cụm đầy đủ: tư vấn + ủng hộ (đặt ở trang kết quả & cuối bài viết) */
function nsh_support_all(){
    nsh_support_css();
    echo '<div class="nsh-mz"><div class="nsh-mz-grid">';
    nsh_consult_box();
    nsh_support_box();
    echo '</div></div>';
}
