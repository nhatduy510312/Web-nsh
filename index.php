<!DOCTYPE html>
<html lang="vi">

<head>
<?php require_once __DIR__ . '/inc/analytics.php'; nsh_analytics(); ?>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script src="/date-input.js" defer></script>
<link rel="icon" href="img/favicon.svg" type="image/svg+xml">
<title>Nhân Số Học: Tra Cứu Con Số Chủ Đạo Miễn Phí</title>
<meta name="description" content="Tra cứu Nhân Số Học miễn phí theo ngày sinh và họ tên: con số chủ đạo, biểu đồ ngày sinh, năm cá nhân, độ hợp đôi và gợi ý đặt tên.">
<link rel="canonical" href="https://nsh.ghecoffeedl.io.vn/">
<script type="application/ld+json">
{"@context":"https://schema.org","@graph":[
  {"@type":"WebSite","@id":"https://nsh.ghecoffeedl.io.vn/#website","name":"Nhân Số Học","url":"https://nsh.ghecoffeedl.io.vn/","inLanguage":"vi"},
  {"@type":"Organization","@id":"https://nsh.ghecoffeedl.io.vn/#organization","name":"Nhân Số Học","url":"https://nsh.ghecoffeedl.io.vn/","contactPoint":{"@type":"ContactPoint","telephone":"+84-705-926-614","contactType":"customer support","availableLanguage":"Vietnamese"}}
]}
</script>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Playfair+Display:wght@600&display=swap" rel="stylesheet">

<style>
:root{
    --ink:#221C46;
    --indigo:#43398A;
    --violet:#6D5DD3;
    --violet-soft:#EEEBFB;
    --gold:#B8954A;
    --line:#E7E4F3;
    --muted:#8B87A8;
    --card:#FFFFFF;
}

*{ box-sizing:border-box; }

body{
    margin:0;
    min-height:100vh;
    font-family:'Be Vietnam Pro',system-ui,Segoe UI,sans-serif;
    color:var(--ink);
    background:
        radial-gradient(1100px 600px at 85% -10%, #ECEAFB 0%, rgba(236,234,251,0) 55%),
        radial-gradient(900px 500px at -10% 110%, #F3ECDC 0%, rgba(243,236,220,0) 50%),
        linear-gradient(180deg,#F6F5FC 0%,#FBFAFD 100%);
    display:flex;
    flex-wrap:wrap;
    align-items:center;
    justify-content:center;
    padding:48px 18px;
}

/* Vòng tròn quỹ đạo trang trí (chữ ký thị giác) */
.orbit{ position:fixed; border-radius:50%; border:1px solid var(--line); pointer-events:none; }
.orbit.a{ width:520px; height:520px; top:-180px; right:-160px; opacity:.7; }
.orbit.b{ width:340px; height:340px; top:-90px; right:-70px; border-color:#E6DCC2; opacity:.7; }
.orbit.c{ width:460px; height:460px; bottom:-200px; left:-170px; opacity:.6; }

.card{
    position:relative;
    width:100%;
    max-width:640px;
    background:var(--card);
    border:1px solid var(--line);
    border-radius:24px;
    padding:44px 42px 40px;
    box-shadow:0 30px 60px -28px rgba(67,57,138,.35);
}

.head{ text-align:center; margin-bottom:24px; }
.eyebrow{
    text-transform:uppercase;
    letter-spacing:.3em;
    font-size:11px;
    font-weight:600;
    color:var(--gold);
    margin:0 0 10px;
}
h1{
    font-family:'Playfair Display',Georgia,serif;
    font-weight:600;
    font-size:40px;
    line-height:1.1;
    margin:0;
    color:var(--ink);
}
.head .sub{ margin:12px 0 0; color:var(--muted); font-size:14.5px; }
.head .rule{ width:40px; height:2px; background:var(--gold); border-radius:2px; margin:18px auto 0; }

/* Tabs */
.tabs{
    display:flex;
    gap:8px;
    justify-content:center;
    flex-wrap:wrap;
    margin-top:26px;
}
.tab-btn{
    padding:10px 20px;
    border-radius:999px;
    border:1.5px solid var(--line);
    background:#fff;
    color:var(--indigo);
    font-weight:600;
    font-size:13.5px;
    cursor:pointer;
    font-family:inherit;
    transition:background .15s, color .15s, box-shadow .15s, border-color .15s;
}
.tab-btn.active{
    background:linear-gradient(135deg,#7A69E0 0%,#4A3F8C 100%);
    color:#fff;
    border-color:transparent;
    box-shadow:0 10px 22px -10px rgba(74,63,140,.55);
}
.tab-panel{ display:none; margin-top:8px; }
.tab-panel.active{ display:block; }
.trust-strip{display:flex;flex-wrap:wrap;justify-content:center;gap:7px 14px;margin:16px 0 2px;
    padding:10px 12px;border:1px solid #e5e1f2;border-radius:13px;background:#faf9fe;
    color:#625d80;font-size:11.5px;line-height:1.45}
.trust-strip span::before{content:"✓";margin-right:5px;color:#39775a;font-weight:800}
.trust-strip a{color:var(--indigo);font-weight:600;text-decoration:underline;text-underline-offset:2px}

.field{ margin-top:20px; }
.field > label{
    display:block;
    font-weight:600;
    font-size:14px;
    margin-bottom:7px;
    color:var(--ink);
}
.label-note{ font-weight:400; color:var(--muted); font-size:12.5px; }

.field input,
.field select{
    width:100%;
    padding:13px 15px;
    border:1.5px solid var(--line);
    border-radius:13px;
    font-family:inherit;
    font-size:15px;
    color:var(--ink);
    background:#fff;
    transition:border-color .15s, box-shadow .15s;
}
.field input::placeholder{ color:#B6B3C9; }
.field input:focus,
.field select:focus{
    outline:none;
    border-color:var(--violet);
    box-shadow:0 0 0 4px var(--violet-soft);
}

.field select{
    appearance:none;
    -webkit-appearance:none;
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%236D5DD3' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
    background-repeat:no-repeat;
    background-position:right 15px center;
    padding-right:42px;
    cursor:pointer;
}

.divider{
    margin-top:28px;
    padding-top:8px;
    border-top:1px solid var(--line);
}

.two-col{
    display:grid;
    gap:0 20px;
    grid-template-columns:1fr;
    margin-top:6px;
}
@media (min-width:520px){
    .two-col{ grid-template-columns:1fr 1fr; }
}
.pcol h3{
    font-family:'Playfair Display',Georgia,serif;
    color:var(--indigo);
    font-size:17px;
    margin:18px 0 0;
}

.btn{
    width:100%;
    margin-top:30px;
    padding:15px;
    border:none;
    border-radius:13px;
    cursor:pointer;
    font-family:inherit;
    font-weight:600;
    font-size:16px;
    color:#fff;
    letter-spacing:.01em;
    background:linear-gradient(135deg,#7A69E0 0%,#4A3F8C 100%);
    box-shadow:0 12px 24px -8px rgba(74,63,140,.55);
    transition:transform .15s, box-shadow .15s;
}
.btn:hover{ transform:translateY(-2px); box-shadow:0 18px 30px -10px rgba(74,63,140,.6); }
.btn:active{ transform:translateY(0); }

.my-share-invite{
    position:relative;
    width:100%;
    max-width:640px;
    margin:26px auto 0;
    padding:28px 30px;
    overflow:hidden;
    border:1px solid #DED8F5;
    border-radius:22px;
    background:linear-gradient(135deg,#FFFFFF 0%,#F2EFFD 68%,#F8F0E1 100%);
    box-shadow:0 24px 48px -34px rgba(67,57,138,.55);
}
.my-share-invite::after{
    content:"";
    position:absolute;
    right:-44px;
    bottom:-58px;
    width:150px;
    height:150px;
    border:1px solid rgba(184,149,74,.28);
    border-radius:50%;
    box-shadow:0 0 0 26px rgba(184,149,74,.06);
    pointer-events:none;
}
.my-share-invite__kicker{
    margin:0 0 7px;
    color:var(--gold);
    font-size:11px;
    font-weight:700;
    letter-spacing:.16em;
    text-transform:uppercase;
}
.my-share-invite h2{
    position:relative;
    margin:0 0 9px;
    color:var(--ink);
    font-family:'Playfair Display',Georgia,serif;
    font-size:25px;
    line-height:1.25;
}
.my-share-invite__text{
    position:relative;
    max-width:520px;
    margin:0 0 18px;
    color:#625D80;
    font-size:14.5px;
    line-height:1.7;
}
.my-share-invite__link{
    position:relative;
    display:inline-flex;
    align-items:center;
    gap:9px;
    padding:11px 17px;
    border-radius:999px;
    color:#fff;
    background:linear-gradient(135deg,#7A69E0 0%,#4A3F8C 100%);
    box-shadow:0 10px 22px -12px rgba(74,63,140,.65);
    font-size:14px;
    font-weight:600;
    text-decoration:none;
}
.my-share-invite__link:hover{ filter:brightness(1.05); }
.my-share-invite__link svg{ width:18px; height:18px; flex:0 0 auto; }

/* Popup giới thiệu Ghé cafe */
.cafe-popup{
    position:fixed;
    z-index:1000;
    inset:0;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:20px;
    background:rgba(20,29,16,.68);
    backdrop-filter:blur(4px);
}
.cafe-popup[hidden]{ display:none; }
body.popup-open{ overflow:hidden; }
.cafe-popup__dialog{
    position:relative;
    width:min(420px,100%);
    max-height:calc(100vh - 40px);
    overflow:auto;
    border-radius:20px;
    background:#fffdf8;
    box-shadow:0 24px 70px rgba(0,0,0,.4);
    animation:cafe-popup-in .28s ease-out;
}
.cafe-popup__close{
    position:absolute;
    z-index:1;
    top:12px;
    right:12px;
    width:38px;
    height:38px;
    padding:0;
    border:0;
    border-radius:50%;
    color:#fff;
    background:rgba(28,37,20,.82);
    cursor:pointer;
    font-size:25px;
    line-height:1;
    touch-action:manipulation;
}
.cafe-popup__image{ display:block; width:100%; height:auto; }
.cafe-popup__action{
    position:absolute;
    right:16px;
    bottom:16px;
    z-index:1;
    padding:10px 18px;
    border-radius:999px;
    color:#fff;
    background:#53622d;
    text-decoration:none;
    font-weight:600;
    box-shadow:0 5px 16px rgba(0,0,0,.3);
    touch-action:manipulation;
}
.cafe-popup__close:focus-visible,
.cafe-popup__action:focus-visible{ outline:3px solid #fff; outline-offset:3px; }
@keyframes cafe-popup-in{ from{ opacity:0; transform:translateY(12px) scale(.97); } to{ opacity:1; transform:none; } }
@media (prefers-reduced-motion:reduce){
    html{ scroll-behavior:auto; }
    .cafe-popup__dialog{ animation:none; }
    .btn{ transition:none; }
}

@media (max-width:540px){
    .card{ padding:34px 24px 30px; border-radius:20px; }
    h1{ font-size:33px; }
    .my-share-invite{ padding:24px; }
    .my-share-invite h2{ font-size:23px; }
}
</style>
</head>

<body>

<div class="cafe-popup" id="cafe-popup" role="dialog" aria-modal="true" aria-label="Quảng cáo Ghé cafe hương nội Đà Lạt" hidden>
    <div class="cafe-popup__dialog">
        <button class="cafe-popup__close" type="button" aria-label="Đóng popup" data-close-popup>&times;</button>
        <img class="cafe-popup__image"
             src="img/ghe-cafe-popup-840.webp"
             srcset="img/ghe-cafe-popup-420.webp 420w, img/ghe-cafe-popup-840.webp 840w"
             sizes="(max-width:460px) calc(100vw - 40px), 420px"
             width="840" height="1260" decoding="async" fetchpriority="low"
             alt="Ghé cafe hương nội Đà Lạt">
        <a class="cafe-popup__action" href="https://maps.app.goo.gl/c7n5D3a8AnuxaC2G7" target="_blank" rel="noopener">Xem chỉ đường</a>
    </div>
</div>

<div class="orbit a"></div>
<div class="orbit b"></div>
<div class="orbit c"></div>

<div class="card">

    <div class="head">
        <p class="eyebrow">Thần số học · Pythagoras</p>
        <h1>Nhân Số Học</h1>
        <p class="sub">Khám phá những con số ẩn trong ngày sinh và tên của bạn</p>
        <div class="rule"></div>
        <p style="margin:14px 0 0;text-align:center;font-size:14.5px"><a href="kien-thuc.php" style="color:var(--violet);font-weight:600;text-decoration:none">Kiến thức</a></p>
    </div>

    <div class="tabs">
        <button type="button" class="tab-btn active" data-tab="panel-calc">Tra cứu ngày sinh</button>
        <button type="button" class="tab-btn" data-tab="panel-hop">Tra độ hợp đôi</button>
        <button type="button" class="tab-btn" data-tab="panel-ten">Gợi ý đặt tên</button>
    </div>
    <div class="trust-strip" aria-label="Thông tin tin cậy">
        <span>Không cần tạo tài khoản</span>
        <span>Không ghi dữ liệu tra cứu vào CSDL</span>
        <a href="/chinh-sach-rieng-tu.php">Xem chính sách riêng tư</a>
    </div>

    <!-- Tab 1: Tra cứu thần số học đầy đủ -->
    <div class="tab-panel active" id="panel-calc">
        <form action="calculate.php" method="post" data-nsh-event="calculation_started">

            <div class="field">
                <label>Họ tên</label>
                <input type="text" name="full_name" placeholder="vd: Nguyễn Văn A" autocomplete="name" maxlength="100" enterkeyhint="next" required>
            </div>

            <div class="field">
                <label>Tên thường gọi
                    <span class="label-note">— để trống nếu dùng tên trong họ tên</span>
                </label>
                <input type="text" name="nickname" placeholder="vd: tên ở nhà, biệt danh hay dùng" maxlength="100" enterkeyhint="next">
            </div>

            <div class="field">
                <label>Ngày sinh dương lịch</label>
                <input type="text" name="solar_birth" placeholder="dd/mm/yyyy" inputmode="numeric" data-date-input autocomplete="bday" maxlength="10" enterkeyhint="next"
                    pattern="\d{1,2}/\d{1,2}/\d{4}" title="Nhập ngày/tháng/năm sinh, ví dụ 9/1/1991 hoặc 09/01/1991" required>
            </div>

            <div class="field">
                <label>Ngày sinh trên giấy tờ
                    <span class="label-note">— để trống nếu trùng ngày dương lịch</span>
                </label>
                <input type="text" name="document_birth" placeholder="dd/mm/yyyy" inputmode="numeric" data-date-input maxlength="10" enterkeyhint="next"
                    pattern="\d{1,2}/\d{1,2}/\d{4}" title="Nhập ngày/tháng/năm sinh, ví dụ 9/1/1991 hoặc 09/01/1991">
            </div>

            <div class="divider field">
                <label>Ngày sinh để vẽ biểu đồ đỉnh cao
                    <span class="label-note">— chọn ngày muốn phân tích</span>
                </label>
                <select name="pinnacle_date">
                    <option value="solar">Ngày sinh dương lịch</option>
                    <option value="lunar">Ngày sinh âm lịch</option>
                    <option value="document">Ngày sinh trên giấy tờ</option>
                </select>
            </div>

            <button class="btn" type="submit">Xem kết quả</button>

        </form>
    </div>

    <!-- Tab 2: Tra độ hợp đôi -->
    <div class="tab-panel" id="panel-hop">
        <p class="label-note" style="text-align:center;margin:0 0 4px;">Nhập ngày sinh của hai người để xem mức độ hài hòa năng lượng giữa hai con số chủ đạo</p>

        <form action="hop.php" method="post" data-nsh-event="compatibility_started">
            <div class="two-col">
                <div class="pcol">
                    <h3>Người thứ nhất</h3>
                    <div class="field">
                        <label>Họ tên <span class="label-note">— không bắt buộc</span></label>
                        <input type="text" name="name_a" placeholder="Ví dụ: Lan" maxlength="100" enterkeyhint="next">
                    </div>
                    <div class="field">
                        <label>Ngày sinh (dương lịch)</label>
                        <input type="text" name="dob_a" placeholder="dd/mm/yyyy" inputmode="numeric" data-date-input maxlength="10" enterkeyhint="next" pattern="\d{1,2}/\d{1,2}/\d{4}" title="Nhập ngày/tháng/năm sinh, ví dụ 9/1/1991 hoặc 09/01/1991" required>
                    </div>
                </div>
                <div class="pcol">
                    <h3>Người thứ hai</h3>
                    <div class="field">
                        <label>Họ tên <span class="label-note">— không bắt buộc</span></label>
                        <input type="text" name="name_b" placeholder="Ví dụ: Minh" maxlength="100" enterkeyhint="next">
                    </div>
                    <div class="field">
                        <label>Ngày sinh (dương lịch)</label>
                        <input type="text" name="dob_b" placeholder="dd/mm/yyyy" inputmode="numeric" data-date-input maxlength="10" enterkeyhint="go" pattern="\d{1,2}/\d{1,2}/\d{4}" title="Nhập ngày/tháng/năm sinh, ví dụ 9/1/1991 hoặc 09/01/1991" required>
                    </div>
                </div>
            </div>

            <button class="btn" type="submit">Xem độ hợp</button>
        </form>
    </div>

    <!-- Tab 3: Gợi ý đặt tên -->
    <div class="tab-panel" id="panel-ten">
        <p class="label-note" style="text-align:center;margin:0 0 4px;">Tìm những con số còn thiếu trong biểu đồ ngày sinh, và chữ cái nên có trong tên để bổ sung</p>

        <form action="goi-y-ten-calculate.php" method="post" data-nsh-event="name_suggestion_started">

            <div class="field">
                <label>Ngày sinh dương lịch</label>
                <input type="text" name="solar_birth" placeholder="dd/mm/yyyy" inputmode="numeric" data-date-input autocomplete="bday" maxlength="10" enterkeyhint="go"
                    pattern="\d{1,2}/\d{1,2}/\d{4}" title="Nhập ngày/tháng/năm sinh, ví dụ 9/1/1991 hoặc 09/01/1991" required>
            </div>

            <div class="field">
                <label>Giới tính</label>
                <select name="gender">
                    <option value="female">Nữ</option>
                    <option value="male">Nam</option>
                </select>
            </div>

            <button class="btn" type="submit">Xem gợi ý</button>

        </form>
    </div>

</div>

<section class="my-share-invite" aria-labelledby="my-share-title">
  <p class="my-share-invite__kicker">Góc chia sẻ của My</p>
  <h2 id="my-share-title">Không chỉ là những con số</h2>
  <p class="my-share-invite__text">Nếu bạn quan tâm đến hành trình hiểu mình, trải nghiệm sống và những góc nhìn thực tế, hãy ghé thăm My Share — kênh chia sẻ tri thức và trải nghiệm cá nhân của My, người xây dựng website này.</p>
  <a class="my-share-invite__link" data-youtube-placement="home-invite" href="https://www.youtube.com/@mysharedalat" target="_blank" rel="noopener">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31 31 0 0 0 0 12a31 31 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31 31 0 0 0 24 12a31 31 0 0 0-.5-5.8ZM9.6 15.6V8.4L15.8 12l-6.2 3.6Z"/></svg>
    Ghé thăm My Share
  </a>
</section>

<footer style="max-width:640px;margin:30px auto 50px;padding:0 24px;text-align:center;color:var(--muted);font-family:'Be Vietnam Pro',system-ui,sans-serif;font-size:14px;line-height:1.7">
  <div style="height:1px;background:var(--line);margin-bottom:18px"></div>
  <p style="margin:0 0 10px">Tìm hiểu thêm về Nhân Số Học:</p>
  <p style="margin:0 0 14px">
    <a href="kien-thuc.php" style="color:var(--violet);text-decoration:none;font-weight:600">Kiến thức</a> &middot;
    <a href="bai-viet.php?slug=cach-tinh-con-so-chu-dao" style="color:var(--violet);text-decoration:none">Cách tính con số chủ đạo</a> &middot;
    <a href="bai-viet.php?slug=y-nghia-con-so-chu-dao" style="color:var(--violet);text-decoration:none">Ý nghĩa các con số</a> &middot;
    <a href="bai-viet.php?slug=bieu-do-ngay-sinh-la-gi" style="color:var(--violet);text-decoration:none">Biểu đồ ngày sinh</a> &middot;
    <a href="/bai-viet/bieu-do-giao-thoa-am-duong" style="color:var(--violet);text-decoration:none">Biểu đồ giao thoa âm–dương</a> &middot;
    <a href="bai-viet.php?slug=cach-tinh-nam-ca-nhan" style="color:var(--violet);text-decoration:none">Năm cá nhân</a>
  </p>
  <p style="margin:0 0 8px">Liên hệ tư vấn &mdash; Zalo: <a data-zalo-placement="home-footer" href="https://zalo.me/0705926614" style="color:var(--gold);text-decoration:none">0705 926 614</a></p>
  <p style="margin:0"><a href="/gioi-thieu.php" style="color:var(--violet);text-decoration:none">Giới thiệu &amp; phương pháp</a> &middot; <a href="/chinh-sach-rieng-tu.php" style="color:var(--violet);text-decoration:none">Chính sách riêng tư</a></p>
</footer>

<?php require_once __DIR__ . '/inc/support.php'; nsh_zalo_float(); ?>

<script>
const cafePopup = document.getElementById('cafe-popup');
const cafePopupClose = cafePopup.querySelector('[data-close-popup]');
const cafePopupAction = cafePopup.querySelector('.cafe-popup__action');
let cafePopupPreviousFocus = null;
let showCafePopup = true;

try {
    showCafePopup = sessionStorage.getItem('gheCafePopupSeen') !== '1';
    if (showCafePopup) sessionStorage.setItem('gheCafePopupSeen', '1');
} catch (error) {
    // Nếu trình duyệt chặn sessionStorage, popup vẫn hiển thị bình thường.
}

function closeCafePopup(){
    if (cafePopup.hidden) return;
    cafePopup.hidden = true;
    document.body.classList.remove('popup-open');
    if (cafePopupPreviousFocus && typeof cafePopupPreviousFocus.focus === 'function') {
        cafePopupPreviousFocus.focus({preventScroll:true});
    }
}

cafePopupClose.addEventListener('click', closeCafePopup);
cafePopup.addEventListener('click', function(event){
    if (event.target === cafePopup) closeCafePopup();
});
document.addEventListener('keydown', function(event){
    if (cafePopup.hidden) return;
    if (event.key === 'Escape') {
        closeCafePopup();
    } else if (event.key === 'Tab') {
        if (event.shiftKey && document.activeElement === cafePopupClose) {
            event.preventDefault();
            cafePopupAction.focus();
        } else if (!event.shiftKey && document.activeElement === cafePopupAction) {
            event.preventDefault();
            cafePopupClose.focus();
        }
    }
});

if (showCafePopup) {
    cafePopupPreviousFocus = document.activeElement;
    cafePopup.hidden = false;
    document.body.classList.add('popup-open');
    cafePopupClose.focus({preventScroll:true});
}

document.querySelectorAll('.tab-btn').forEach(function(btn){
    btn.addEventListener('click', function(){
        document.querySelectorAll('.tab-btn').forEach(function(b){ b.classList.remove('active'); });
        document.querySelectorAll('.tab-panel').forEach(function(p){ p.classList.remove('active'); });
        btn.classList.add('active');
        var panel = document.getElementById(btn.getAttribute('data-tab'));
        if(panel) panel.classList.add('active');
    });
});
</script>

</body>
</html>
