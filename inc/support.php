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
if (!defined('NSH_ZALO_LABEL'))   define('NSH_ZALO_LABEL', '0705 926 614');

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
@media(min-width:620px){.nsh-mz-grid{grid-template-columns:1.25fr .75fr}}
.nsh-mz-card{background:var(--card,#fff);border:1px solid var(--line,#e4dbd2);border-radius:16px;
  padding:22px;color:var(--ink,#271e2b);box-shadow:var(--shadow,none)}
.nsh-mz-consult{position:relative;border-color:var(--line,#e4dbd2)}
.nsh-mz-badge{display:inline-flex;margin:0 0 10px;padding:5px 10px;border-radius:999px;background:#eaf3ff;
  color:#005bdc;font-size:11px;font-weight:800;letter-spacing:.08em}
.nsh-mz-card h3{margin:0 0 8px;font-size:18px;color:var(--indigo,#49334b);font-weight:700;font-family:'Playfair Display',serif}
.nsh-mz-card p{margin:0 0 12px;font-size:14.5px;line-height:1.7;color:var(--ink-soft,#524955)}
.nsh-mz-card ul{margin:0 0 14px;padding-left:18px;font-size:14px;color:var(--ink-soft,#524955)}
.nsh-mz-card li{margin:5px 0}
.nsh-mz-btn{display:flex;align-items:center;justify-content:center;width:100%;padding:13px 20px;border-radius:999px;
  font-weight:800;font-size:15px;text-decoration:none;color:#fff;background:linear-gradient(135deg,#0878ff,#005bdc);
  box-shadow:0 8px 20px rgba(0,104,255,.24);transition:transform .18s,box-shadow .18s}
.nsh-mz-btn:hover{filter:brightness(1.08);color:#fff}
.nsh-mz-btn:focus-visible,.nsh-zalo-float:focus-visible{outline:3px solid #7fb3ff;outline-offset:3px}
.nsh-mz-btn:hover{transform:translateY(-1px);box-shadow:0 12px 24px rgba(0,104,255,.3)}
.nsh-mz-price{font-size:13.5px;color:var(--indigo,#49334b);font-weight:600;margin:0 0 12px}
.nsh-mz-trust{display:block;margin:10px 0 0;text-align:center;color:#6b6690;font-size:12.5px;line-height:1.5}
.nsh-mz-proof{display:flex;flex-wrap:wrap;justify-content:center;gap:6px 12px;margin:13px 0 0;
  padding-top:12px;border-top:1px solid #e7e4f3;color:#625d80;font-size:12px;line-height:1.5}
.nsh-mz-proof span::before{content:"✓";margin-right:5px;color:#39775a;font-weight:800}
.nsh-mz-proof a{color:#43398a;font-weight:600;text-underline-offset:2px}
.nsh-mz-qr{display:flex;flex-direction:column;gap:12px;align-items:center;text-align:center}
.nsh-mz-qr img{width:180px;height:180px;border-radius:14px;border:1px solid #E7E4F3;background:#fff;object-fit:contain;padding:6px}
.nsh-mz-ph{width:180px;height:180px;border-radius:14px;border:1px dashed #C9C3E6;
  display:flex;align-items:center;justify-content:center;text-align:center;font-size:12px;color:#9590bb;padding:10px}
.nsh-mz-note{font-size:13px;color:#6b6690;line-height:1.6}
.nsh-zalo-float{position:fixed;z-index:850;right:20px;bottom:20px;display:flex;align-items:center;gap:11px;
  min-height:48px;max-width:285px;padding:8px 13px;border-radius:12px;color:#fff!important;text-decoration:none!important;
  background:#105dcc;box-shadow:0 6px 20px rgba(0,73,174,.25);
  font-family:'Be Vietnam Pro',system-ui,Segoe UI,sans-serif;transition:transform .18s,box-shadow .18s}
.nsh-zalo-float:hover{transform:translateY(-2px);box-shadow:0 16px 38px rgba(0,73,174,.42)}
.nsh-zalo-float svg{flex:0 0 auto}
.nsh-zalo-float span{display:flex;flex-direction:column;line-height:1.25}
.nsh-zalo-float strong{color:#fff;font-size:14px;font-weight:800}
.nsh-zalo-float small{margin-top:3px;color:rgba(255,255,255,.88);font-size:11.5px}
body.popup-open .nsh-zalo-float{display:none}
@media(max-width:1600px){
  .nsh-zalo-float{min-width:48px;padding:7px;border-radius:50%;justify-content:center}
  .nsh-zalo-float span{display:none}
}
@media(max-width:600px){
  .nsh-zalo-float{right:12px;bottom:max(12px,env(safe-area-inset-bottom))}
}
@media(prefers-reduced-motion:reduce){.nsh-mz-btn,.nsh-zalo-float{transition:none}}
@media print{.nsh-mz,.nsh-zalo-float{display:none}}
</style>
<?php
}

/* Thẻ tư vấn 1-1 */
function nsh_consult_box(){
    ?>
<div class="nsh-mz-card nsh-mz-consult">
  <span class="nsh-mz-badge">TƯ VẤN MIỄN PHÍ</span>
  <h3>Bạn còn điều chưa rõ trong kết quả?</h3>
  <p>Gửi ảnh kết quả qua Zalo để được xem cùng và giải đáp theo trường hợp của riêng bạn:</p>
  <ul>
    <li>Làm rõ biểu đồ và những chỉ số nổi bật</li>
    <li>Gợi ý cách ứng dụng vào công việc, tình cảm</li>
    <li>Trao đổi trực tiếp về câu hỏi bạn đang quan tâm</li>
  </ul>
  <p class="nsh-mz-price"><?= nsh_mz_esc(NSH_CONSULT_PRICE) ?></p>
  <a class="nsh-mz-btn" data-zalo-placement="support-card" href="<?= nsh_mz_esc(NSH_ZALO_LINK) ?>" target="_blank" rel="noopener">Nhắn Zalo — tư vấn miễn phí</a>
  <small class="nsh-mz-trust">Bạn chỉ cần gửi ảnh chụp kết quả và câu hỏi muốn được giải đáp.</small>
  <div class="nsh-mz-proof">
    <span>Zalo: <?= nsh_mz_esc(NSH_ZALO_LABEL) ?></span>
    <span>Không yêu cầu thanh toán</span>
    <a href="/gioi-thieu.php">Phương pháp</a>
    <a href="/chinh-sach-rieng-tu.php">Quyền riêng tư</a>
  </div>
</div>
<?php
}

/* Nút Zalo nổi — luôn dễ thấy nhưng không che popup quảng bá trên trang chủ. */
function nsh_zalo_float(){
    static $done = false; if ($done) return; $done = true;
    nsh_support_css();
    ?>
<a class="nsh-zalo-float" data-zalo-placement="floating"
   href="<?= nsh_mz_esc(NSH_ZALO_LINK) ?>" target="_blank" rel="noopener"
   aria-label="Nhắn Zalo để được tư vấn miễn phí">
  <svg width="28" height="28" viewBox="0 0 24 24" fill="none" aria-hidden="true">
    <path d="M12 3C6.9 3 3 6.45 3 10.75c0 2.45 1.28 4.63 3.28 6.05L5.6 20.5l3.75-1.75c.85.22 1.74.34 2.65.34 5.1 0 9-3.45 9-8.34S17.1 3 12 3Z" fill="white" fill-opacity=".2" stroke="white" stroke-width="1.6" stroke-linejoin="round"/>
    <path d="M8 10.8h8M8 13.8h5" stroke="white" stroke-width="1.7" stroke-linecap="round"/>
  </svg>
  <span>
    <strong>Hỏi miễn phí trên Zalo</strong>
    <small>Gửi ảnh kết quả để được giải đáp</small>
  </span>
</a>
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
    nsh_zalo_float();
}
