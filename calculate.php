<?php
header('Cache-Control: no-store, private');

include 'config.php';
include 'helpers/Numerology.php';
include 'helpers/BirthChart.php';
include 'helpers/Pinnacle.php';
include 'helpers/Cycle.php';
include 'helpers/Content.php';
include 'lunar.php';

/*
|--------------------------------------------------------------------------
| Hàm chuyển dd/mm/yyyy → Y-m-d (để xử lý nội bộ)
|--------------------------------------------------------------------------
*/

function parseDateInput($dmy){
    $parts = explode('/', trim($dmy));
    if(count($parts) !== 3) return null;
    $d = str_pad($parts[0], 2, '0', STR_PAD_LEFT);
    $m = str_pad($parts[1], 2, '0', STR_PAD_LEFT);
    $y = $parts[2];
    $ymd = $y.'-'.$m.'-'.$d;
    $dt = DateTime::createFromFormat('Y-m-d', $ymd);
    if(!$dt || $dt->format('Y-m-d') !== $ymd) return null;
    return $ymd;
}

/*
|--------------------------------------------------------------------------
| Hàm chuyển Y-m-d → dd/mm/yyyy (để hiển thị)
|--------------------------------------------------------------------------
*/

function formatDate($ymd){
    $parts = explode('-', $ymd);
    if(count($parts) !== 3) return $ymd;
    return $parts[2].'/'.$parts[1].'/'.$parts[0];
}

/*
|--------------------------------------------------------------------------
| Đọc và xử lý dữ liệu POST
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Phương thức không hợp lệ.');
}

// Chỉ nhận chuỗi ở các trường đơn và chặn dữ liệu quá lớn trước khi xử lý.
$limits = ['full_name' => 200, 'nickname' => 100, 'solar_birth' => 20, 'document_birth' => 20, 'pinnacle_date' => 20];
foreach ($limits as $field => $limit) {
    $value = $_POST[$field] ?? '';
    if (!is_string($value) || strlen($value) > $limit) {
        http_response_code(422);
        exit('Dữ liệu gửi lên không hợp lệ.');
    }
    $_POST[$field] = $value;
}

$full_name    = trim($_POST['full_name']);
$nickname     = trim($_POST['nickname']);
$solar_raw    = $_POST['solar_birth'];
$document_raw = trim($_POST['document_birth']);

$solar_birth    = parseDateInput($solar_raw);
$document_birth = $document_raw !== '' ? parseDateInput($document_raw) : null;

// Ngày giấy tờ để trống → dùng ngày dương
$document_birth_same_as_solar = $document_birth === null || $document_birth === $solar_birth;
if($document_birth_same_as_solar){
    $document_birth = $solar_birth;
}

/*
|--------------------------------------------------------------------------
| Tính số chủ đạo
|--------------------------------------------------------------------------
*/

$life_solar = $solar_birth ? lifePathNumber($solar_birth) : null;

$lunar_birth = $solar_birth ? convertSolarToLunar($solar_birth) : null;
$life_lunar  = $lunar_birth ? lifePathNumber($lunar_birth['date']) : null;

$life_document = lifePathNumber($document_birth);

/*
|--------------------------------------------------------------------------
| Biểu đồ ngày sinh — chỉ dùng chữ số ngày/tháng/năm, không dùng số chủ đạo
|--------------------------------------------------------------------------
*/

// Biểu đồ ngày dương (không vẽ mũi tên)
$solar_counts = $solar_birth ? getBirthChartCounts($solar_birth) : null;
$solar_svg    = $solar_counts ? renderBirthChartSvg($solar_counts) : null;

// Biểu đồ ngày âm
$lunar_counts = $lunar_birth ? getBirthChartCounts($lunar_birth['date']) : null;
$lunar_svg    = $lunar_counts ? renderBirthChartSvg($lunar_counts) : null;

// Biểu đồ ngày giấy tờ (chỉ hiện khi khác ngày dương)
$doc_counts = !$document_birth_same_as_solar ? getBirthChartCounts($document_birth) : null;
$doc_svg    = $doc_counts ? renderBirthChartSvg($doc_counts) : null;

// Biểu đồ giao thoa — lấy số lớn nhất từ các ngày sinh
$intersection_counts = ($solar_counts && $lunar_counts) ? getIntersectionCounts($solar_counts, $lunar_counts, $doc_counts) : null;
$intersection_svg    = $intersection_counts ? renderIntersectionChartSvg($solar_counts, $lunar_counts, $doc_counts) : null;

// Số chủ đạo cho công việc & đường đời = cộng toàn bộ chữ số trong biểu đồ giao thoa
$work_life_number = $intersection_counts ? reduceNumber(sumChartDigits($intersection_counts)) : null;

// Biểu đồ ngày sinh hoàn chỉnh = biểu đồ giao thoa + chữ cái trong tên quy đổi sang số
// Ưu tiên TÊN THƯỜNG GỌI nếu có, nếu không dùng tên gọi (chữ cuối của họ tên)
$chart_name      = $nickname !== '' ? $nickname : nshGivenName($full_name);
$name_counts     = getNameCounts($chart_name);
$complete_counts = null;
if($intersection_counts){
    $complete_counts = [];
    for($n = 1; $n <= 9; $n++){
        $complete_counts[$n] = $intersection_counts[$n] + $name_counts[$n];
    }
}
$complete_svg    = $complete_counts ? renderCompleteChartSvg($intersection_counts, $name_counts, true) : null;
$complete_arrows = $complete_counts ? analyzeBirthChartLines($complete_counts) : null;

// Dữ liệu ý nghĩa từng bộ số trong biểu đồ hoàn chỉnh (cho popup khi bấm vào ô)
$bdns_popup = [];
if($complete_counts){
    foreach($complete_counts as $n => $cnt){
        if($cnt <= 0) continue;
        $info = nshBdns($n, $cnt);
        $bdns_popup[$n.'-'.$cnt] = [
            'heading' => $info['title'] ?? ('Số '.$n.' xuất hiện '.$cnt.' lần'),
            'html'    => $info ? $info['html'] : '<p>Chưa có nội dung diễn giải cho bộ số này.</p>',
        ];
    }
}

// Con số ngày sinh (CSNS) — theo NGÀY TRONG THÁNG, tính cho cả 3 ngày sinh, gộp theo số
$csns_groups = [];
$addCsns = function($dateStr, $label) use (&$csns_groups){
    if(!$dateStr) return;
    $p = explode('-', $dateStr);
    if(count($p) < 3) return;
    $num = reduceNameNumber((int)$p[2]);
    $k = (string)$num;
    if(!isset($csns_groups[$k])) $csns_groups[$k] = ['num' => $num, 'labels' => []];
    $csns_groups[$k]['labels'][] = $label;
};
$addCsns($solar_birth, 'dương lịch');
if($lunar_birth) $addCsns($lunar_birth['date'], 'âm lịch');
if(!$document_birth_same_as_solar) $addCsns($document_birth, 'giấy tờ');

// Sức mạnh của cái tên — theo HỌ TÊN (nguyên âm / phụ âm)
$name_sums   = nshNameSums($full_name);
$soul_number = $name_sums['vowel']     > 0 ? reduceNameNumber($name_sums['vowel'])     : null;
$expr_number = $name_sums['consonant'] > 0 ? reduceNameNumber($name_sums['consonant']) : null;
$complete_name_number = ($soul_number !== null || $expr_number !== null)
    ? reduceNameNumber(($soul_number ?? 0) + ($expr_number ?? 0))
    : null;

// Cân bằng biểu đồ hoàn chỉnh:
// - Số 1 và 2 cần đủ 2 lần.
// - Số 3-9 cần đủ 1 lần.
// Số bị dư khi vượt mục tiêu tối thiểu; số chưa đủ lưu kèm số lần cần bổ sung.
$balance_excess  = [];   // [digit => số lần]
$balance_missing = [];   // [digit => số lần cần bổ sung]
if($complete_counts){
    for($n = 1; $n <= 9; $n++){
        $c = $complete_counts[$n];
        $target = ($n === 1 || $n === 2) ? 2 : 1;
        if($c < $target)       $balance_missing[$n] = $target - $c;
        elseif($c > $target)   $balance_excess[$n] = $c;
    }
}

// Con số năm cá nhân = năm thế giới (rút gọn) + ngày sinh (rút gọn) + tháng sinh (rút gọn) → 1-9
// Tính cho năm hiện tại, dùng ngày/tháng của ngày sinh dương lịch.
$personal_year_number = null;
$personal_year_world  = (int)date('Y');
if($solar_birth){
    $sp = explode('-', $solar_birth);
    $day   = (int)$sp[2];
    $month = (int)$sp[1];
    $personal_year_number = reduceToSingle(
        reduceToSingle($personal_year_world) + reduceToSingle($day) + reduceToSingle($month)
    );
}

/*
|--------------------------------------------------------------------------
| Biểu đồ đỉnh cao cuộc đời
|--------------------------------------------------------------------------
*/

$pinnacle_choice = $_POST['pinnacle_date'] ?? 'solar';

// Xác định ngày và số chủ đạo dùng để tính đỉnh cao
if($pinnacle_choice === 'lunar' && $lunar_birth){
    $pinnacle_date       = $lunar_birth['date'];
    $pinnacle_life       = $life_lunar;
    $pinnacle_date_label = sprintf('%02d/%02d/%04d', $lunar_birth['day'], $lunar_birth['month'], $lunar_birth['year'])
                          .($lunar_birth['is_leap_month'] ? ' (nhuận)' : '');
}elseif($pinnacle_choice === 'document'){
    $pinnacle_date       = $document_birth;
    $pinnacle_life       = $life_document;
    $pinnacle_date_label = formatDate($document_birth);
}else{
    $pinnacle_date       = $solar_birth;
    $pinnacle_life       = $life_solar;
    $pinnacle_date_label = $solar_birth ? formatDate($solar_birth) : '';
}

$pinnacle_data = ($pinnacle_date && $pinnacle_life)
    ? calculatePinnacles($pinnacle_date, $pinnacle_life)
    : null;

$pinnacle_svg = $pinnacle_data ? renderPinnacleChartSvg($pinnacle_data) : null;

?>

<!DOCTYPE html>
<html lang="vi">
<head>
<?php require_once __DIR__ . '/inc/analytics.php'; nsh_analytics(); ?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" href="img/favicon.svg" type="image/svg+xml">
<title>Kết quả</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;1,500&display=swap" rel="stylesheet">

<style>
:root{
    --ink:#221C46;
    --indigo:#43398A;
    --violet:#6D5DD3;
    --violet-soft:#EEEBFB;
    --gold:#B8954A;
    --gold-soft:#F4EEDD;
    --rose:#D9486B;
    --line:#E7E4F3;
    --muted:#8B87A8;
    --card:#FFFFFF;
}

*{ box-sizing:border-box; }

body{
    margin:0;
    font-family:'Be Vietnam Pro',system-ui,Segoe UI,sans-serif;
    color:var(--ink);
    line-height:1.65;
    background:
        radial-gradient(1100px 600px at 90% -5%, #ECEAFB 0%, rgba(236,234,251,0) 55%),
        radial-gradient(900px 520px at -10% 8%, #F3ECDC 0%, rgba(243,236,220,0) 50%),
        linear-gradient(180deg,#F6F5FC 0%,#FBFAFD 100%);
    padding:42px 18px 60px;
}

.report{
    max-width:780px;
    margin:0 auto;
}

/* ---------- Header / huy hiệu số ---------- */
.report-head{
    background:var(--card);
    border:1px solid var(--line);
    border-radius:24px;
    padding:38px 30px 30px;
    text-align:center;
    box-shadow:0 30px 60px -30px rgba(67,57,138,.32);
}
.report-head .eyebrow{
    text-transform:uppercase; letter-spacing:.3em; font-size:11px; font-weight:600;
    color:var(--gold); margin:0 0 8px;
}
.report-name{
    font-family:'Playfair Display',Georgia,serif; font-weight:600; font-size:34px;
    margin:0; color:var(--ink); line-height:1.15;
}

.medallions{
    display:flex; flex-wrap:wrap; gap:16px; justify-content:center; margin:26px 0 4px;
}
.medallion{
    width:108px; padding:16px 8px 12px; border-radius:18px;
    background:#fff; border:1px solid var(--line);
    display:flex; flex-direction:column; align-items:center; gap:4px;
}
.medallion-num{
    font-family:'Playfair Display',Georgia,serif; font-size:40px; font-weight:600;
    line-height:1; color:var(--indigo);
}
.medallion-cap{
    text-transform:uppercase; letter-spacing:.12em; font-size:10.5px; font-weight:600; color:var(--muted);
}
.medallion.is-primary{
    background:linear-gradient(160deg,#6F5ED6 0%,#43398A 100%);
    border:none; box-shadow:0 14px 26px -12px rgba(67,57,138,.6);
    position:relative;
}
.medallion.is-primary::after{
    content:""; position:absolute; inset:5px; border-radius:14px; border:1px solid rgba(214,184,110,.55); pointer-events:none;
}
.medallion.is-primary .medallion-num{ color:#fff; }
.medallion.is-primary .medallion-cap{ color:#E3D9F7; }

.dates{
    margin-top:22px; padding-top:18px; border-top:1px solid var(--line);
    font-size:13.5px; color:var(--muted); text-align:center;
}
.dates span{ display:inline-block; margin:3px 12px; }
.dates b{ color:var(--ink); font-weight:600; }

/* ---------- Tiêu đề mục ---------- */
h2{ display:none; }
h3{
    text-align:center; font-family:'Playfair Display',Georgia,serif; font-weight:600;
    font-size:24px; color:var(--ink); margin:46px 0 6px;
}
h3 .note{ font-family:'Be Vietnam Pro',sans-serif; }
h3::after{
    content:""; display:block; width:34px; height:2px; background:var(--gold);
    border-radius:2px; margin:12px auto 22px;
}
h4{
    text-align:center; font-weight:600; font-size:15px; color:var(--indigo);
    margin:26px 0 14px;
}

hr{ display:none; }

.note{ color:var(--muted); font-size:13px; font-weight:400; }

/* ---------- Biểu đồ ---------- */
.charts-row{ display:flex; flex-wrap:wrap; gap:20px; justify-content:center; margin:8px 0 4px; }
.chart-block{
    text-align:center; background:var(--card); border:1px solid var(--line);
    border-radius:18px; padding:18px 18px 14px; box-shadow:0 18px 40px -32px rgba(67,57,138,.4);
}
.chart-block h4{ margin:0 0 10px; font-size:14px; color:var(--ink); }

.birth-chart-svg{ width:200px; height:200px; display:block; }
.intersection-chart-svg{ width:248px; height:248px; }
.complete-chart-svg{ width:248px; height:248px; }

.chart-cell{ fill:#FCFBFE; stroke:var(--line); stroke-width:1; }
.chart-number-active{ fill:var(--ink); font-weight:700; }

.intersection-legend{ text-align:center; margin-top:10px; font-size:12.5px; color:var(--muted); line-height:1.5; }

.pinnacle-chart-svg{ width:100%; max-width:580px; display:block; margin:6px auto 0; }
.cycle-chart-svg{ width:100%; max-width:720px; display:block; margin:6px auto 0; }

.py-chart-wrap{ position:relative; max-width:720px; margin:0 auto; }
.py-point{ transition:fill .12s; }
.py-tip{
    position:absolute; z-index:60; width:300px; max-width:88vw; max-height:260px; overflow:auto;
    background:#fff; border:1px solid var(--line); border-radius:14px; padding:14px 16px;
    box-shadow:0 26px 54px -18px rgba(34,28,70,.5);
    opacity:0; visibility:hidden; transform:translateY(6px);
    transition:opacity .14s, transform .14s; pointer-events:none;
    font-size:13.5px; line-height:1.65; color:#3D3960;
}
.py-tip.show{ opacity:1; visibility:visible; transform:none; pointer-events:auto; }
.py-tip-title{
    font-family:'Playfair Display',Georgia,serif; font-weight:600; color:var(--ink);
    font-size:15px; line-height:1.3; margin-bottom:7px;
}
.py-tip-body p{ margin:6px 0; }
.py-tip-body ul{ padding-left:18px; margin:6px 0; }
.py-tip-body li{ margin:4px 0; }
.py-tip-body strong{ color:var(--ink); }

/* ---------- Khối diễn giải (accordion) ---------- */
details.interpret-item{
    background:var(--card); border:1px solid var(--line); border-radius:14px;
    margin:10px 0; overflow:hidden; transition:box-shadow .15s, border-color .15s;
}
details.interpret-item[open]{ box-shadow:0 16px 34px -26px rgba(67,57,138,.5); border-color:#D9D3EE; }
details.interpret-item > summary{
    cursor:pointer; padding:15px 18px 15px 42px; position:relative; font-weight:600; font-size:14.5px;
    color:var(--ink); list-style:none;
}
details.interpret-item > summary::-webkit-details-marker{ display:none; }
details.interpret-item > summary::before{
    content:""; position:absolute; left:19px; top:20px; width:8px; height:8px;
    border-right:2px solid var(--violet); border-bottom:2px solid var(--violet);
    transform:rotate(-45deg); transition:transform .18s;
}
details.interpret-item[open] > summary::before{ transform:rotate(45deg); }
details.interpret-item > summary .note{ color:var(--muted); }

.interpret-item .interpret-item-body{ padding:4px 20px 18px; line-height:1.7; color:#3D3960; }
.interpret-item .interpret-item-body ul{ padding-left:20px; margin:8px 0; }
.interpret-item .interpret-item-body li{ margin:5px 0; }
.interpret-item .interpret-item-body strong{ color:var(--ink); }

/* ---------- Ô chủ đạo công việc (dạng medallion bấm được) ---------- */
details.interpret-item.wl-tile{ border:none; background:transparent; box-shadow:none; overflow:visible; margin:20px 0 6px; }
details.interpret-item.wl-tile > summary{ list-style:none; cursor:pointer; padding:0; display:flex; flex-direction:column; align-items:center; gap:9px; }
details.interpret-item.wl-tile > summary::-webkit-details-marker{ display:none; }
details.interpret-item.wl-tile > summary::before{ display:none; }
.wl-tile .medallion{ width:128px; padding:18px 10px 14px; transition:transform .15s, box-shadow .15s; }
.wl-tile .medallion .medallion-num{ font-size:44px; }
.wl-tile .medallion .medallion-cap{ text-align:center; line-height:1.35; }
.wl-tile .medallion.is-primary{ background:linear-gradient(160deg,#CB4A41 0%,#8E211B 100%); box-shadow:0 14px 26px -12px rgba(142,33,27,.55); }
.wl-tile .medallion.is-primary .medallion-cap{ color:#F6DEDB; }
.wl-tile > summary:hover .medallion{ transform:translateY(-2px); box-shadow:0 20px 32px -14px rgba(142,33,27,.6); }
.wl-tile-hint{ font-size:11.5px; letter-spacing:.06em; color:var(--muted); }
.wl-tile[open] .wl-tile-hint{ opacity:.55; }
.wl-tile .interpret-item-body{ padding:16px 6px 4px; max-width:560px; margin:0 auto; text-align:left; }

.interpret-title{ font-weight:600; color:var(--indigo); margin:0 0 8px; }

.arrow-empty > summary{ color:var(--rose); }
.arrow-empty > summary::before{ border-color:var(--rose); }

/* ---------- Popup ---------- */
.nsh-cell{ transition:fill .12s; }
.nsh-cell:hover{ fill:rgba(109,93,211,.08); }

#nsh-popup-overlay{
    display:none; position:fixed; inset:0; z-index:1000; padding:20px;
    background:rgba(34,28,70,.5); backdrop-filter:blur(3px);
}
#nsh-popup-overlay.open{ display:flex; align-items:center; justify-content:center; }
#nsh-popup{
    background:#fff; border-radius:18px; max-width:560px; width:100%; max-height:82vh; overflow:auto;
    box-shadow:0 40px 80px -20px rgba(34,28,70,.55); animation:pop .18s ease;
}
@keyframes pop{ from{ opacity:0; transform:translateY(8px) scale(.98); } to{ opacity:1; transform:none; } }
#nsh-popup-head{
    display:flex; align-items:flex-start; justify-content:space-between; gap:12px;
    padding:18px 22px; border-bottom:1px solid var(--line); position:sticky; top:0; background:#fff;
}
#nsh-popup-title{ font-family:'Playfair Display',serif; font-weight:600; color:var(--ink); font-size:18px; margin:0; }
#nsh-popup-close{
    border:none; background:var(--violet-soft); color:var(--indigo); border-radius:9px;
    width:32px; height:32px; cursor:pointer; font-size:18px; line-height:1; flex:none; transition:background .12s;
}
#nsh-popup-close:hover{ background:#E0DAF8; }
#nsh-popup-body{ padding:16px 22px 22px; line-height:1.7; color:#3D3960; }
#nsh-popup-body ul{ padding-left:20px; }
#nsh-popup-body li{ margin:5px 0; }
#nsh-popup-body strong{ color:var(--ink); }

/* ---------- Liên hệ ---------- */
.contact-footer{
    text-align:center; margin:46px auto 0; max-width:560px; padding:22px 24px;
    background:linear-gradient(160deg,#fff,#FAF8FE);
    border:1px solid var(--line); border-radius:18px; font-size:15px; color:var(--ink);
}
.contact-footer a{ color:var(--indigo); text-decoration:none; font-weight:700; }
.contact-footer a:hover{ text-decoration:underline; }

/* ---------- Nút xuất PDF ---------- */
.btn-export{
    position:fixed; top:18px; right:18px; z-index:200;
    display:inline-flex; align-items:center; gap:8px;
    padding:11px 18px; border:none; border-radius:12px; cursor:pointer;
    font-family:inherit; font-weight:600; font-size:14px; color:#fff;
    background:linear-gradient(135deg,#7A69E0,#4A3F8C);
    box-shadow:0 12px 24px -8px rgba(74,63,140,.6); transition:transform .15s, box-shadow .15s, opacity .15s;
}
.btn-export:hover{ transform:translateY(-1px); box-shadow:0 16px 28px -8px rgba(74,63,140,.7); }
.btn-export:disabled{ opacity:.6; cursor:default; transform:none; }
.btn-export svg{ width:16px; height:16px; }
@media (max-width:560px){ .btn-export{ top:12px; right:12px; padding:9px 13px; font-size:13px; } }

/* ---------- Bản in / Xuất PDF ---------- */
/* wkhtmltopdf dùng WebKit cũ: KHÔNG hỗ trợ var(), flexbox hiện đại, gradient.
   Nên trong @media print ghi đè bằng màu literal + bố cục inline-block. */
@media print{
    @page{ margin: 12mm; }

    html, body{ background:#fff !important; }
    body{ padding:0 !important; }
    .report{ max-width:none !important; margin:0 !important; }

    *{ -webkit-print-color-adjust:exact !important; print-color-adjust:exact !important; }

    /* Ẩn phần tử tương tác */
    .btn-export, #py-tip, #nsh-popup-overlay, .py-hint, #pdf-form{ display:none !important; }

    /* Header */
    .report-head{ background:#fff !important; border:1px solid #E7E4F3 !important; box-shadow:none !important; }
    .report-head .eyebrow{ color:#B8954A !important; }
    .report-name{ color:#221C46 !important; }

    /* Huy hiệu số: bỏ flex -> inline-block, căn giữa */
    .medallions{ display:block !important; text-align:center !important; }
    .medallion{
        display:inline-block !important; vertical-align:top; width:108px;
        background:#fff !important; border:1px solid #E7E4F3 !important; margin:0 7px;
    }
    .medallion-num{ color:#43398A !important; }
    .medallion-cap{ color:#8B87A8 !important; }
    .medallion.is-primary{ background:#4A3F8C !important; border:1px solid #4A3F8C !important; }
    .medallion.is-primary .medallion-num{ color:#fff !important; }
    .medallion.is-primary .medallion-cap{ color:#E3D9F7 !important; }
    .medallion.is-primary::after{ border-color:#D6B86E !important; }

    .dates{ color:#8B87A8 !important; }
    .dates b{ color:#221C46 !important; }

    /* Tiêu đề mục */
    h3{ color:#221C46 !important; }
    h3::after{ background:#B8954A !important; }
    h4{ color:#43398A !important; }

    /* Biểu đồ: bỏ flex -> inline-block, căn giữa; ô kẻ dùng màu literal */
    .charts-row{ display:block !important; text-align:center !important; }
    .chart-block{
        display:inline-block !important; vertical-align:top; margin:8px 10px;
        background:#fff !important; border:1px solid #E7E4F3 !important; box-shadow:none !important;
    }
    .chart-block h4{ color:#221C46 !important; }
    .chart-cell{ fill:#ffffff !important; stroke:#B9B4D4 !important; stroke-width:1 !important; }
    .chart-number-active{ fill:#221C46 !important; }
    .intersection-legend{ color:#8B87A8 !important; }

    /* Biểu đồ chu kỳ & đỉnh cao dùng width:100% -> WebKit cũ của wkhtmltopdf
       có thể tính chiều cao = 0 (mất biểu đồ). Đặt kích thước cố định đúng tỉ lệ viewBox. */
    .cycle-chart-svg{ width:680px !important; height:302px !important; max-width:none !important; }
    .pinnacle-chart-svg{ width:480px !important; height:372px !important; max-width:none !important; }
    .py-chart-wrap{ max-width:none !important; text-align:center; }

    /* Mục diễn giải */
    details.interpret-item{ border:1px solid #ddd !important; box-shadow:none !important; }
    details.interpret-item > summary{ color:#221C46 !important; }
    details.interpret-item > summary::before{ border-right-color:#6D5DD3 !important; border-bottom-color:#6D5DD3 !important; }
    .interpret-item .interpret-item-body{ color:#3D3960 !important; }
    .interpret-title{ color:#43398A !important; }
    .arrow-empty > summary{ color:#D9486B !important; }

    /* Liên hệ */
    .contact-footer{ background:#fff !important; border:1px solid #E7E4F3 !important; color:#221C46 !important; }
    .contact-footer a{ color:#43398A !important; }

    /* Ngắt trang: không cắt ngang thẻ/biểu đồ; mục diễn giải dài cho chia trang tự nhiên */
    .report-head, .charts-row, .chart-block,
    .py-chart-wrap, .cycle-chart-svg, .pinnacle-chart-svg, .contact-footer{
        break-inside:avoid; page-break-inside:avoid;
    }
    h3, h4{ break-after:avoid; page-break-after:avoid; }
    details.interpret-item[open] > summary{ break-after:avoid; page-break-after:avoid; }
}

@media (max-width:560px){
    .report-head{ padding:30px 20px 24px; }
    .report-name{ font-size:28px; }
    .medallion{ width:96px; }
    .medallion-num{ font-size:34px; }
    h3{ font-size:21px; }
}

</style>

</head>
<body>

<button type="button" id="btn-export" class="btn-export" title="Xuất toàn bộ kết quả ra PDF">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
    Xuất PDF
</button>

<!-- Form ẩn gửi lại dữ liệu để tạo PDF phía server (có đánh số trang) -->
<form id="pdf-form" action="export_pdf.php" method="post" target="_blank" style="display:none">
    <input type="hidden" name="full_name"      value="<?= htmlspecialchars($full_name) ?>">
    <input type="hidden" name="nickname"       value="<?= htmlspecialchars($nickname) ?>">
    <input type="hidden" name="solar_birth"    value="<?= htmlspecialchars($_POST['solar_birth'] ?? '') ?>">
    <input type="hidden" name="document_birth" value="<?= htmlspecialchars($_POST['document_birth'] ?? '') ?>">
    <input type="hidden" name="pinnacle_date"  value="<?= htmlspecialchars($_POST['pinnacle_date'] ?? 'solar') ?>">
</form>

<div class="report">

<div class="report-head">
    <p class="eyebrow">Bản đồ thần số</p>
    <h1 class="report-name"><?= htmlspecialchars($full_name) ?></h1>

    <div class="medallions">
        <div class="medallion is-primary">
            <span class="medallion-num"><?= $life_solar ?? '–' ?></span>
            <span class="medallion-cap">Chủ đạo · dương</span>
        </div>
        <div class="medallion">
            <span class="medallion-num"><?= $life_lunar ?? '–' ?></span>
            <span class="medallion-cap">Chủ đạo · âm</span>
        </div>
        <?php if(!$document_birth_same_as_solar): ?>
        <div class="medallion">
            <span class="medallion-num"><?= $life_document ?? '–' ?></span>
            <span class="medallion-cap">Chủ đạo · giấy tờ</span>
        </div>
        <?php endif; ?>
    </div>

    <div class="dates">
        <span><b>Dương lịch:</b> <?= $solar_birth ? formatDate($solar_birth) : 'Không hợp lệ' ?></span>
        <span><b>Âm lịch:</b> <?php if($lunar_birth): ?><?= sprintf('%02d/%02d/%04d', $lunar_birth['day'], $lunar_birth['month'], $lunar_birth['year']) ?><?= $lunar_birth['is_leap_month'] ? ' (nhuận)' : '' ?><?php else: ?>—<?php endif; ?></span>
        <span><b>Giấy tờ:</b> <?= formatDate($document_birth) ?><?php if($document_birth_same_as_solar): ?> <span class="note">(trùng dương)</span><?php endif; ?></span>
    </div>
</div>

<?php
    // Gom số chủ đạo của các ngày sinh, gộp theo số (tránh lặp diễn giải trùng)
    $lp_groups = [];   // số => ['num'=>, 'labels'=>[]]
    $addLp = function($num, $label) use (&$lp_groups){
        if($num === null) return;
        $k = (string)$num;
        if(!isset($lp_groups[$k])) $lp_groups[$k] = ['num' => $num, 'labels' => []];
        $lp_groups[$k]['labels'][] = $label;
    };
    $addLp($life_solar, 'dương lịch');
    $addLp($life_lunar, 'âm lịch');
    if(!$document_birth_same_as_solar) $addLp($life_document, 'giấy tờ');
?>
<?php if($lp_groups): ?>
<h3>Diễn giải số chủ đạo</h3>
<?php foreach($lp_groups as $g): ?>
<?php $cscd = nshCscd($g['num']); ?>
<details class="interpret-item">
    <summary>Số chủ đạo <?= $g['num'] ?> <span class="note">(<?= implode(', ', $g['labels']) ?>)</span></summary>
    <div class="interpret-item-body">
        <?php if($cscd): ?>
            <p class="interpret-title" style="font-size:14px;"><?= htmlspecialchars($cscd['title']) ?></p>
            <?= $cscd['html'] ?>
        <?php else: ?>
            <p class="note">Chưa có nội dung diễn giải cho số chủ đạo này.</p>
        <?php endif; ?>
    </div>
</details>
<?php endforeach; ?>
<?php endif; ?>

<hr>

<h3>Biểu đồ ngày sinh</h3>

<div class="charts-row">

<?php if($solar_svg): ?>
<div class="chart-block">
    <h4>Ngày dương (<?= formatDate($solar_birth) ?>)</h4>
    <?= $solar_svg ?>
</div>
<?php endif; ?>

<?php if($lunar_svg): ?>
<div class="chart-block">
    <h4>Ngày âm (<?= sprintf('%02d/%02d/%04d', $lunar_birth['day'], $lunar_birth['month'], $lunar_birth['year']) ?><?= $lunar_birth['is_leap_month'] ? ' nhuận' : '' ?>)</h4>
    <?= $lunar_svg ?>
</div>
<?php endif; ?>

<?php if($doc_svg): ?>
<div class="chart-block">
    <h4>Ngày giấy tờ (<?= formatDate($document_birth) ?>)</h4>
    <?= $doc_svg ?>
</div>
<?php endif; ?>

</div>

<?php if($intersection_svg): ?>

<hr>

<h3>Biểu đồ giao thoa &amp; biểu đồ hoàn chỉnh</h3>
<p class="note" style="text-align:center;margin:-4px 0 18px">
    <a href="/bai-viet/bieu-do-giao-thoa-am-duong">Biểu đồ giao thoa âm–dương là gì? Xem cách tính và hướng dẫn đọc chi tiết →</a>
</p>

<div class="charts-row">
<div class="chart-block">
    <h4>Biểu đồ giao thoa</h4>
    <?= $intersection_svg ?>
    <div class="intersection-legend">
        Số lượng lớn nhất từ các ngày sinh
        <?php if($doc_counts): ?> (dương · âm · giấy tờ)<?php else: ?> (dương · âm)<?php endif; ?>
    </div>
</div>

<?php if($complete_svg): ?>
<div class="chart-block">
    <h4>Biểu đồ ngày sinh hoàn chỉnh</h4>
    <?= $complete_svg ?>
    <div class="intersection-legend">
        Biểu đồ giao thoa + chữ cái trong
        <?= $nickname !== '' ? 'tên thường gọi' : 'tên gọi' ?><?php if($chart_name !== ''): ?> (<?= htmlspecialchars($chart_name) ?>)<?php endif; ?>
        <br><span style="color:#e53935;">Số màu đỏ</span> là từ tên · bấm vào ô số để xem ý nghĩa
    </div>
</div>
<?php endif; ?>
</div>

<?php $wl = $work_life_number ? nshCscd($work_life_number) : null; ?>
<?php if($work_life_number): ?>
<details class="interpret-item wl-tile">
    <summary>
        <span class="medallion is-primary">
            <span class="medallion-num"><?= $work_life_number ?></span>
            <span class="medallion-cap">Chủ đạo · công việc</span>
        </span>
        <span class="wl-tile-hint">Bấm để xem ý nghĩa</span>
    </summary>
    <div class="interpret-item-body">
        <p class="note" style="margin:0 0 8px;">Tính bằng cách cộng toàn bộ chữ số trong biểu đồ giao thoa.</p>
        <?php if($wl): ?>
            <p class="interpret-title" style="font-size:14px;"><?= htmlspecialchars($wl['title']) ?></p>
            <?= $wl['html'] ?>
        <?php else: ?>
            <p class="note">Chưa có nội dung diễn giải cho số chủ đạo này.</p>
        <?php endif; ?>
    </div>
</details>
<?php endif; ?>

<?php
    // Diễn giải mũi tên — phân tích từ BIỂU ĐỒ NGÀY SINH HOÀN CHỈNH
    $arrows_full_list = [];
    $arrows_empty_list = [];
    if($complete_arrows){
        foreach($complete_arrows['full'] as $ln){
            $sig = implode('-', $ln['numbers']);
            if($info = nshArrowFull($sig)) $arrows_full_list[] = $info;
        }
        foreach($complete_arrows['empty'] as $ln){
            $sig = implode('-', $ln['numbers']);
            if($info = nshArrowEmpty($sig)) $arrows_empty_list[] = $info;
        }
    }
?>
<?php if($arrows_full_list || $arrows_empty_list): ?>
<h4 style="text-align:center;margin-top:24px;">Diễn giải mũi tên <span class="note">(theo biểu đồ hoàn chỉnh)</span></h4>

<?php foreach($arrows_full_list as $a): ?>
<details class="interpret-item">
    <summary><?= htmlspecialchars($a['title']) ?></summary>
    <div class="interpret-item-body"><?= $a['html'] ?></div>
</details>
<?php endforeach; ?>

<?php foreach($arrows_empty_list as $a): ?>
<details class="interpret-item arrow-empty">
    <summary><?= htmlspecialchars($a['title']) ?></summary>
    <div class="interpret-item-body"><?= $a['html'] ?></div>
</details>
<?php endforeach; ?>
<?php endif; ?>

<?php /* Cân bằng biểu đồ: số dư (nhổ bớt) và số chưa đủ (bổ sung) */ ?>
<?php if($balance_excess || $balance_missing): ?>
<h4 style="text-align:center;margin-top:24px;">Cân bằng biểu đồ <span class="note">(theo biểu đồ hoàn chỉnh)</span></h4>

<?php if($balance_excess): ?>
<p class="note" style="margin:8px 2px 4px;">Số bị <strong>dư</strong> (vượt mức đủ: số 1, 2 là 2 lần; số 3-9 là 1 lần) — gợi ý hoạt động để cân bằng lại:</p>
<?php foreach($balance_excess as $digit => $cnt): ?>
<?php $g = nshReduceExcess($digit); ?>
<details class="interpret-item">
    <summary>Số <?= $digit ?> bị dư — nên nhổ bớt</summary>
    <div class="interpret-item-body"><?php if($g): ?><?= $g['html'] ?><?php else: ?><p class="note">Chưa có hướng dẫn.</p><?php endif; ?></div>
</details>
<?php endforeach; ?>
<?php endif; ?>

<?php if($balance_missing): ?>
<p class="note" style="margin:14px 2px 4px;">Số <strong>chưa đủ</strong> (số 1, 2 cần 2 lần; số 3-9 cần 1 lần) — gợi ý hoạt động để bổ sung:</p>
<?php foreach($balance_missing as $digit => $need): ?>
<?php $g = nshFillMissing($digit); ?>
<details class="interpret-item">
    <summary>Số <?= $digit ?> còn thiếu <?= $need ?> lần — nên bổ sung</summary>
    <div class="interpret-item-body"><?php if($g): ?><?= $g['html'] ?><?php else: ?><p class="note">Chưa có hướng dẫn.</p><?php endif; ?></div>
</details>
<?php endforeach; ?>
<?php endif; ?>
<?php endif; ?>

<?php endif; ?>

<hr>

<?php /* Con số ngày sinh */ ?>
<?php if($csns_groups): ?>
<h3>Con số ngày sinh</h3>
<?php foreach($csns_groups as $g): ?>
<?php $csns = nshCsns($g['num']); ?>
<details class="interpret-item">
    <summary>Con số ngày sinh: <?= $g['num'] ?> <span class="note">(<?= implode(', ', $g['labels']) ?>)</span></summary>
    <div class="interpret-item-body">
        <?php if($csns): ?><?= $csns['html'] ?><?php else: ?><p class="note">Chưa có nội dung diễn giải.</p><?php endif; ?>
    </div>
</details>
<?php endforeach; ?>
<?php endif; ?>

<?php /* Sức mạnh của cái tên: nguyên âm (linh hồn) + phụ âm (biểu đạt) */ ?>
<?php if($soul_number !== null || $expr_number !== null): ?>
<h3>Sức mạnh của cái tên <span class="note">(theo họ tên: <?= htmlspecialchars($full_name) ?>)</span></h3>

<?php $soul = $soul_number ? nshSoul($soul_number) : null; ?>
<?php if($soul_number): ?>
<details class="interpret-item">
    <summary>Con số linh hồn (nguyên âm): <?= $soul_number ?></summary>
    <div class="interpret-item-body">
        <p class="note" style="margin:0 0 8px;">Cộng giá trị các nguyên âm (A, E, I, O, U, Y) trong họ tên.</p>
        <?php if($soul): ?>
            <p class="interpret-title" style="font-size:14px;"><?= htmlspecialchars($soul['title']) ?></p>
            <?= $soul['html'] ?>
        <?php else: ?><p class="note">Chưa có nội dung diễn giải.</p><?php endif; ?>
    </div>
</details>
<?php endif; ?>

<?php $expr = $expr_number ? nshExpression($expr_number) : null; ?>
<?php if($expr_number): ?>
<details class="interpret-item">
    <summary>Con số biểu đạt (phụ âm): <?= $expr_number ?></summary>
    <div class="interpret-item-body">
        <p class="note" style="margin:0 0 8px;">Cộng giá trị các phụ âm trong họ tên.</p>
        <?php if($expr): ?>
            <p class="interpret-title" style="font-size:14px;"><?= htmlspecialchars($expr['title']) ?></p>
            <?= $expr['html'] ?>
        <?php else: ?><p class="note">Chưa có nội dung diễn giải.</p><?php endif; ?>
    </div>
</details>
<?php endif; ?>

<?php if($complete_name_number !== null): ?>
<p class="note" style="margin:10px 2px;">
    Con số tên hoàn chỉnh (linh hồn + biểu đạt):
    <strong style="color:#1a237e;"><?= $complete_name_number ?></strong>.
    Ý nghĩa của con số này tuỳ thuộc trục trong biểu đồ.
</p>
<?php endif; ?>
<?php endif; ?>

<?php /* Con số năm cá nhân + biểu đồ chu kỳ 9 năm */ ?>
<?php if($personal_year_number !== null): ?>
<hr>

<h3>Con số năm cá nhân</h3>
<p style="text-align:center;" class="note">
    Năm <?= $personal_year_world ?> · Năm thế giới (<?= reduceToSingle($personal_year_world) ?>) + Ngày sinh + Tháng sinh
    → năm cá nhân: <strong style="color:#e53935;font-size:15px;"><?= $personal_year_number ?></strong>
</p>

<div class="py-chart-wrap">
    <?= renderPersonalYearChartSvg($personal_year_number) ?>
    <div class="py-tip" id="py-tip">
        <div class="py-tip-title" id="py-tip-title"></div>
        <div class="py-tip-body" id="py-tip-body"></div>
    </div>
</div>
<p class="note py-hint" style="text-align:center;margin-top:2px;">Trỏ chuột (hoặc chạm) vào từng năm trên biểu đồ để xem ý nghĩa.</p>

<?php $py = nshPersonalYear($personal_year_number); ?>
<details class="interpret-item">
    <summary>Năm cá nhân số <?= $personal_year_number ?></summary>
    <div class="interpret-item-body">
        <?php if($py): ?>
            <p class="interpret-title" style="font-size:14px;"><?= htmlspecialchars($py['title']) ?></p>
            <?= $py['html'] ?>
        <?php else: ?><p class="note">Chưa có nội dung diễn giải.</p><?php endif; ?>
    </div>
</details>
<?php endif; ?>

<?php if($pinnacle_svg): ?>

<hr>

<h3>Biểu đồ đỉnh cao cuộc đời</h3>

<p style="text-align:center" class="note">
    Dựa trên ngày sinh: <strong><?= htmlspecialchars($pinnacle_date_label) ?></strong>
    &nbsp;·&nbsp; Số chủ đạo: <strong><?= $pinnacle_life ?></strong>
</p>

<div style="overflow-x:auto;">
    <?= $pinnacle_svg ?>
</div>

<?php
    $pinnacle_has_meaning = false;
    foreach($pinnacle_data['pinnacles'] as $pnum){ if(nshPinnacle($pnum)){ $pinnacle_has_meaning = true; break; } }
?>
<?php if($pinnacle_has_meaning): ?>
<h4 style="text-align:center;margin-top:20px;">Diễn giải các đỉnh cao</h4>
<?php foreach($pinnacle_data['pinnacles'] as $i => $pnum): ?>
<?php $pm = nshPinnacle($pnum); if(!$pm) continue; ?>
<details class="interpret-item">
    <summary>Đỉnh cao <?= $i + 1 ?> — số <?= $pnum ?> — <?= $pinnacle_data['ages'][$i] ?> tuổi (năm <?= $pinnacle_data['birth_year'] + $pinnacle_data['ages'][$i] ?>)</summary>
    <div class="interpret-item-body">
        <p class="interpret-title" style="font-size:14px;"><?= htmlspecialchars($pm['title']) ?></p>
        <?= $pm['html'] ?>
    </div>
</details>
<?php endforeach; ?>
<?php endif; ?>

<?php endif; ?>

<?php require_once __DIR__ . '/inc/share.php'; nsh_share_widget(['name'=>$full_name,'cscd'=>$life_solar,'soul'=>$soul_number,'expr'=>$expr_number,'dob'=>($solar_birth ? formatDate($solar_birth) : '')]); ?>
<div style="text-align:center;margin-top:14px">
  <a href="index.php" style="display:inline-flex;align-items:center;gap:8px;padding:12px 24px;border-radius:999px;border:1.5px solid var(--line);background:#fff;color:var(--indigo);font-weight:600;font-size:15px;text-decoration:none">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></svg>
    Tra cứu người khác
  </a>
</div>
<?php require_once __DIR__ . '/inc/support.php'; nsh_support_all(); ?>

</div>

<!-- Popup ý nghĩa bộ số trong biểu đồ hoàn chỉnh -->
<div id="nsh-popup-overlay">
    <div id="nsh-popup" role="dialog" aria-modal="true">
        <div id="nsh-popup-head">
            <p id="nsh-popup-title"></p>
            <button id="nsh-popup-close" type="button" aria-label="Đóng">&times;</button>
        </div>
        <div id="nsh-popup-body"></div>
    </div>
</div>

<script>
(function(){
    var DATA = <?= json_encode($bdns_popup, JSON_UNESCAPED_UNICODE) ?>;
    var overlay = document.getElementById('nsh-popup-overlay');
    var titleEl = document.getElementById('nsh-popup-title');
    var bodyEl  = document.getElementById('nsh-popup-body');

    function openPopup(digit, count){
        var item = DATA[digit + '-' + count];
        if(!item) return;
        titleEl.textContent = item.heading;
        bodyEl.innerHTML = item.html;
        overlay.classList.add('open');
    }
    function closePopup(){ overlay.classList.remove('open'); }

    document.querySelectorAll('.complete-chart-svg .nsh-cell').forEach(function(cell){
        cell.addEventListener('click', function(){
            openPopup(this.getAttribute('data-digit'), this.getAttribute('data-count'));
        });
    });

    document.getElementById('nsh-popup-close').addEventListener('click', closePopup);
    overlay.addEventListener('click', function(e){ if(e.target === overlay) closePopup(); });
    document.addEventListener('keydown', function(e){ if(e.key === 'Escape') closePopup(); });
})();
</script>

<script>
(function(){
    var DATA = <?php
        $py_all = [];
        for($i = 1; $i <= 9; $i++){
            $info = nshPersonalYear($i);
            $py_all[$i] = [
                'title' => $info['title'] ?? ('Năm cá nhân số '.$i),
                'html'  => $info['html']  ?? '',
            ];
        }
        echo json_encode($py_all, JSON_UNESCAPED_UNICODE);
    ?>;
    var wrap = document.querySelector('.py-chart-wrap');
    if(!wrap) return;
    var tip    = document.getElementById('py-tip');
    var tTitle = document.getElementById('py-tip-title');
    var tBody  = document.getElementById('py-tip-body');
    var hideTimer;

    function place(point){
        var wr = wrap.getBoundingClientRect();
        var r  = point.getBoundingClientRect();
        var cx = r.left + r.width / 2 - wr.left;
        var cy = r.top  + r.height / 2 - wr.top;
        var tw = tip.offsetWidth, th = tip.offsetHeight;
        var left = Math.max(4, Math.min(cx - tw / 2, wrap.clientWidth - tw - 4));
        var top  = cy - th - 16;
        if(top < 2) top = cy + 20;
        tip.style.left = left + 'px';
        tip.style.top  = top + 'px';
    }
    function show(year, point){
        clearTimeout(hideTimer);
        var d = DATA[year]; if(!d) return;
        tTitle.textContent = 'Năm ' + year + ' — ' + d.title.replace(/^NĂM THỨ\s+\S+\s*-\s*/i, '');
        tBody.innerHTML = d.html;
        tip.classList.add('show');
        place(point);
    }
    function hideNow(){ tip.classList.remove('show'); }
    function scheduleHide(){ hideTimer = setTimeout(hideNow, 180); }

    wrap.querySelectorAll('.py-point').forEach(function(pt){
        var y = pt.getAttribute('data-year');
        pt.addEventListener('mouseenter', function(){ show(y, pt); });
        pt.addEventListener('mouseleave', scheduleHide);
        pt.addEventListener('click', function(e){ e.stopPropagation(); show(y, pt); });
    });
    tip.addEventListener('mouseenter', function(){ clearTimeout(hideTimer); });
    tip.addEventListener('mouseleave', hideNow);
    document.addEventListener('click', function(e){
        if(!tip.contains(e.target) && !e.target.closest('.py-point')) hideNow();
    });
})();
</script>

<!-- Xuất PDF: gửi dữ liệu sang server (wkhtmltopdf) để tải PDF có đánh số trang -->
<script>
(function(){
    var btn  = document.getElementById('btn-export');
    var form = document.getElementById('pdf-form');
    if(btn && form){
        btn.addEventListener('click', function(){
            if (window.nshTrack) window.nshTrack('pdf_export_clicked', {report_type: 'numerology'});
            form.submit();
        });
    }

    // Dự phòng: nếu người dùng tự bấm Ctrl/Cmd + P thì mở hết mục rồi in
    var reopened = [];
    function expandAll(){
        reopened = [];
        document.querySelectorAll('details').forEach(function(d){
            if(!d.open){ d.open = true; reopened.push(d); }
        });
    }
    function restore(){
        reopened.forEach(function(d){ d.open = false; });
        reopened = [];
    }
    window.addEventListener('beforeprint', expandAll);
    window.addEventListener('afterprint', restore);
})();
</script>

<script>if (window.nshTrack) window.nshTrack('calculation_completed', {report_type: 'numerology'});</script>
</body>
</html>
