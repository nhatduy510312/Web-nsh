<?php
header('Cache-Control: no-store, private');

include 'config.php';
include 'helpers/BirthChart.php';
include 'helpers/NameSuggest.php';
include 'helpers/Content.php';
include 'lunar.php';
require_once __DIR__ . '/inc/support.php';

/*
|--------------------------------------------------------------------------
| Hàm chuyển đổi định dạng ngày (giống calculate.php)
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

function formatDate($ymd){
    $parts = explode('-', $ymd);
    if(count($parts) !== 3) return $ymd;
    return $parts[2].'/'.$parts[1].'/'.$parts[0];
}

/*
|--------------------------------------------------------------------------
| Đọc dữ liệu POST
|--------------------------------------------------------------------------
*/

$solar_raw = $_POST['solar_birth'] ?? '';
$gender    = ($_POST['gender'] ?? 'female') === 'male' ? 'male' : 'female';
$gender_label = $gender === 'male' ? 'Nam' : 'Nữ';

$solar_birth = parseDateInput($solar_raw);

/*
|--------------------------------------------------------------------------
| Tính ngày âm lịch + biểu đồ giao thoa
|--------------------------------------------------------------------------
*/

$lunar_birth = $solar_birth ? convertSolarToLunar($solar_birth) : null;

$solar_counts = $solar_birth ? getBirthChartCounts($solar_birth) : null;
$lunar_counts = $lunar_birth ? getBirthChartCounts($lunar_birth['date']) : null;

$intersection_counts = ($solar_counts && $lunar_counts) ? getIntersectionCounts($solar_counts, $lunar_counts) : null;
$intersection_svg    = $intersection_counts ? renderChartFromCounts($intersection_counts, false, 'intersection-chart-svg') : null;

/*
|--------------------------------------------------------------------------
| Xác định số còn thiếu + gợi ý chữ cái
|--------------------------------------------------------------------------
*/

$missing_digits = $intersection_counts ? nshNameMissingDigits($intersection_counts, $gender) : [];
$digit3_status  = $intersection_counts ? nshNameDigit3Status($intersection_counts) : null;

$lunar_label = $lunar_birth
    ? sprintf('%02d/%02d/%04d', $lunar_birth['day'], $lunar_birth['month'], $lunar_birth['year']).($lunar_birth['is_leap_month'] ? ' (nhuận)' : '')
    : '';

/*
|--------------------------------------------------------------------------
| Biểu đồ xem trước (base + tên thử) — mỗi ô có id riêng để JS cập nhật
| trực tiếp khi người dùng gõ tên, không cần submit lại form.
|--------------------------------------------------------------------------
*/

function renderPreviewChartSvg($base_counts){
    $positions = [
        3 => ['col' => 0, 'row' => 0], 6 => ['col' => 1, 'row' => 0], 9 => ['col' => 2, 'row' => 0],
        2 => ['col' => 0, 'row' => 1], 5 => ['col' => 1, 'row' => 1], 8 => ['col' => 2, 'row' => 1],
        1 => ['col' => 0, 'row' => 2], 4 => ['col' => 1, 'row' => 2], 7 => ['col' => 2, 'row' => 2],
    ];
    $cell = 100;
    $size = $cell * 3;

    $svg = '<svg viewBox="0 0 '.$size.' '.$size.'" xmlns="http://www.w3.org/2000/svg" class="birth-chart-svg" id="preview-chart-svg">';

    for($row = 0; $row < 3; $row++){
        for($col = 0; $col < 3; $col++){
            $svg .= '<rect x="'.($col*$cell).'" y="'.($row*$cell).'" width="'.$cell.'" height="'.$cell.'" class="chart-cell" />';
        }
    }

    foreach($positions as $number => $pos){
        $cx = $pos['col'] * $cell + $cell / 2;
        $cy = $pos['row'] * $cell + $cell / 2;
        $base = $base_counts[$number] ?? 0;
        $len  = $base;
        $fs   = $len <= 1 ? 30 : ($len == 2 ? 24 : ($len <= 4 ? 18 : ($len <= 6 ? 14 : 11)));

        $svg .= '<text id="txt-'.$number.'" x="'.$cx.'" y="'.($cy + 8).'" text-anchor="middle" font-size="'.$fs.'">';
        $svg .= '<tspan id="base-part-'.$number.'" class="chart-number-active">'.($base > 0 ? str_repeat((string)$number, $base) : '').'</tspan>';
        $svg .= '<tspan id="name-part-'.$number.'" fill="#e53935" font-weight="700"></tspan>';
        $svg .= '</text>';
    }

    $svg .= '</svg>';
    return $svg;
}

$preview_svg = $intersection_counts ? renderPreviewChartSvg($intersection_counts) : null;

// Nội dung gợi ý "nhổ bớt" / "bổ sung" cho từng số 1-9 (dùng chung dữ liệu với calculate.php),
// nhúng sẵn ra JS để mục Cân bằng biểu đồ có thể cập nhật realtime kèm nội dung diễn giải.
$reduce_content = [];
$fill_content   = [];
for($n = 1; $n <= 9; $n++){
    $reduce_content[$n] = nshReduceExcess($n);
    $fill_content[$n]   = nshFillMissing($n);
}

?>
<!DOCTYPE html>
<html lang="vi">

<head>
<?php require_once __DIR__ . '/inc/analytics.php'; nsh_analytics(); ?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Kết quả gợi ý đặt tên | Nhân Số Học</title>
<meta name="robots" content="noindex, follow">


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
    padding:48px 18px;
}
.wrap{ max-width:640px; margin:0 auto; }
.card{
    background:var(--card);
    border:1px solid var(--line);
    border-radius:24px;
    padding:40px 38px;
    box-shadow:0 30px 60px -28px rgba(67,57,138,.35);
}
.head{ text-align:center; margin-bottom:8px; }
.eyebrow{
    text-transform:uppercase; letter-spacing:.3em; font-size:11px; font-weight:600;
    color:var(--gold); margin:0 0 10px;
}
h1{
    font-family:'Playfair Display',Georgia,serif; font-weight:600; font-size:32px;
    line-height:1.1; margin:0; color:var(--ink); text-align:center;
}
h3{ font-family:'Playfair Display',Georgia,serif; font-size:20px; margin:30px 0 14px; color:var(--ink); }
.note{ color:var(--muted); font-size:13.5px; }
.rule{ width:40px; height:2px; background:var(--gold); border-radius:2px; margin:16px auto 20px; }

.info-line{ text-align:center; font-size:14.5px; color:var(--muted); margin:6px 0 0; }

.chart-wrap{ display:flex; justify-content:center; margin:16px 0; }
.chart-wrap svg{ width:260px; height:260px; }

.missing-item{
    border:1px solid var(--line);
    border-radius:14px;
    padding:14px 18px;
    margin-bottom:10px;
    background:#FBFAFD;
}
.missing-item .digit-title{ font-weight:700; font-size:15px; color:var(--indigo); margin:0 0 6px; }
.missing-item .letters{ font-size:14px; color:var(--ink); }
.missing-item .letters b{ color:var(--violet); }

.cap-box{
    border:1px solid var(--line);
    border-radius:14px;
    padding:14px 18px;
    background:#FBFAFD;
    font-size:14px;
    line-height:1.6;
}

.btn-back{
    display:inline-flex; align-items:center; gap:8px; margin-top:26px;
    padding:12px 24px; border-radius:999px; border:1.5px solid var(--line);
    background:#fff; color:var(--indigo); font-weight:600; font-size:15px; text-decoration:none;
}
.center{ text-align:center; }

/* Biểu đồ 3x3 (dùng chung style với chart-cell trong hệ thống) */
.chart-cell{ fill:#fff; stroke:var(--line); stroke-width:1.5; }
.chart-number-active{ fill:var(--indigo); font-weight:700; font-family:'Be Vietnam Pro',sans-serif; }

.try-wrap{ max-width:320px; margin:14px auto 0; }
.try-input{
    width:100%; padding:12px 15px; border:1.5px solid var(--line); border-radius:12px;
    font-family:inherit; font-size:15px; color:var(--ink); background:#fff;
    transition:border-color .15s, box-shadow .15s;
}
.try-input::placeholder{ color:#B6B3C9; }
.try-input:focus{ outline:none; border-color:var(--violet); box-shadow:0 0 0 4px var(--violet-soft); }
.try-legend{ text-align:center; font-size:13px; margin-top:10px; }
.try-legend span{ display:inline-flex; align-items:center; gap:6px; margin:0 8px; }
.try-legend i{ width:10px; height:10px; border-radius:3px; display:inline-block; }

.interpret-item{
    border:1px solid var(--line);
    border-radius:14px;
    padding:2px 18px;
    margin-bottom:10px;
    background:#FBFAFD;
}
.interpret-item summary{
    cursor:pointer;
    font-weight:700;
    font-size:15px;
    color:var(--indigo);
    padding:14px 0;
    list-style:none;
}
.interpret-item summary::-webkit-details-marker{ display:none; }
.interpret-item summary::before{
    content:'';
    display:inline-block;
    width:8px; height:8px;
    border-right:2px solid var(--violet);
    border-bottom:2px solid var(--violet);
    transform:rotate(-45deg);
    margin-right:10px;
    transition:transform .15s;
}
.interpret-item[open] summary::before{ transform:rotate(45deg); }
.interpret-item.is-missing summary{ color:#B8954A; }
.interpret-item-body{ padding:0 0 16px 26px; font-size:14px; line-height:1.7; color:var(--ink); }
.interpret-item-body ul{ margin:0; padding-left:18px; }
.interpret-item-body li{ margin-bottom:6px; }
.interpret-item-body p{ margin:0 0 8px; }
</style>
<?php require_once __DIR__ . '/inc/site.php'; nsh_assets(); ?>
<link rel="stylesheet" href="<?= nsh_asset_url('/assets/tool.css') ?>">
</head>

<body class="nsh-tool-page">
<?php nsh_render_nav(); ?>
<main class="wrap nsh-main" id="noi-dung" tabindex="-1">
<div class="card">

    <div class="head">
        <p class="eyebrow">Thần số học · Pythagoras</p>
        <h1>Gợi ý đặt tên</h1>
        <div class="rule"></div>
    </div>

    <?php if(!$solar_birth): ?>

        <p class="center" style="color:#c0392b;">Ngày sinh dương lịch không hợp lệ. Vui lòng quay lại và nhập đúng định dạng dd/mm/yyyy.</p>
        <div class="center"><a class="btn-back" href="goi-y-ten.php">Quay lại</a></div>

    <?php else: ?>

    <p class="info-line">
        Ngày sinh dương lịch: <strong><?= htmlspecialchars(formatDate($solar_birth)) ?></strong>
        &nbsp;·&nbsp; Ngày sinh âm lịch: <strong><?= htmlspecialchars($lunar_label) ?></strong>
        &nbsp;·&nbsp; Giới tính: <strong><?= $gender_label ?></strong>
    </p>

    <h3>Biểu đồ giao thoa</h3>
    <p class="note center">Kết hợp từ ngày sinh dương lịch và âm lịch — lấy số lần xuất hiện lớn nhất mỗi ô.</p>
    <div class="chart-wrap"><?= $intersection_svg ?></div>

    <h3>Con số cần bổ sung khi đặt tên</h3>
    <?php if($missing_digits): ?>
        <p class="note" style="margin-bottom:14px;">Chuẩn tham chiếu: số 1 và số 2 đều cần đủ 2 lần · số 3 cần 1-2 lần · số 4-9 mỗi số cần đủ 1 lần.</p>
        <?php foreach($missing_digits as $digit => $need): ?>
            <?php $L = nshDigitLetterSuggestions($digit); ?>
            <div class="missing-item">
                <p class="digit-title">Số <?= $digit ?> — còn thiếu <?= $need ?> lần</p>
                <p class="letters">
                    Chữ cái gợi ý: <b><?= implode(', ', $L['base']) ?></b>
                    <?php if($L['accented']): ?>
                        &nbsp;·&nbsp; biến thể có dấu: <b><?= implode(', ', $L['accented']) ?></b>
                    <?php endif; ?>
                </p>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="note">Biểu đồ giao thoa đã đủ các số cần thiết (1, 2, 3, 4-9) — không cần bổ sung thêm qua tên gọi.</p>
    <?php endif; ?>

    <?php if($digit3_status && $digit3_status['over']): ?>
    <h3>Về số 3 <span class="note">(tối đa 2 lần)</span></h3>
    <div class="cap-box">
        Hiện đã có <strong><?= $digit3_status['have'] ?></strong> số 3 trong biểu đồ, vượt quá giới hạn tối đa <?= $digit3_status['cap'] ?> lần.
        Không nên thêm chữ cái mang giá trị số 3 (<?= implode(', ', nshDigitLetterSuggestions(3)['base']) ?>, <?= implode(', ', nshDigitLetterSuggestions(3)['accented']) ?>) vào tên nữa.
    </div>
    <?php endif; ?>

    <?php if($preview_svg): ?>

    <h3>Thử đặt tên gọi</h3>
    <p class="note center">Gõ thử tên gọi bạn đang cân nhắc — biểu đồ bên dưới sẽ tự cập nhật ngay, số từ tên hiện màu đỏ.</p>
    <div class="try-wrap">
        <input type="text" id="try-name-input" class="try-input" aria-label="Tên muốn thử" placeholder="vd: Gia Hân" autocomplete="off">
    </div>
    <div class="chart-wrap"><?= $preview_svg ?></div>
    <div class="try-legend">
        <span><i style="background:var(--indigo)"></i>Từ ngày sinh</span>
        <span><i style="background:#e53935"></i>Từ tên gọi thử</span>
    </div>

    <h3>Cân bằng biểu đồ dự kiến <span class="note">(giao thoa + tên gọi thử)</span></h3>
    <p class="note center" id="balance-empty-note" style="display:none;">Biểu đồ đã cân bằng — không có số nào bị dư hoặc thiếu.</p>
    <p class="note" id="balance-excess-note" style="margin:8px 2px 4px;"></p>
    <div id="balance-excess-list"></div>
    <p class="note" id="balance-missing-note" style="margin:14px 2px 4px;"></p>
    <div id="balance-missing-list"></div>
    <?php endif; ?>

    <?php endif; ?>

    <div class="center">
        <a class="btn-back" href="goi-y-ten.php">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></svg>
            Tra cứu ngày sinh khác
        </a>
    </div>

</div>

<?php if($solar_birth): ?>
<p class="nsh-tool-guide"><a href="/bai-viet/cach-dat-ten-theo-bieu-do-ngay-sinh">Cách thử tên theo biểu đồ ngày sinh</a></p>
<?php nsh_support_all(); ?>
<?php endif; ?>

</main>

<?php if($preview_svg): ?>
<script>
(function(){
    var BASE_COUNTS = <?= json_encode($intersection_counts) ?>;
    var REDUCE_CONTENT = <?= json_encode($reduce_content, JSON_UNESCAPED_UNICODE) ?>;
    var FILL_CONTENT = <?= json_encode($fill_content, JSON_UNESCAPED_UNICODE) ?>;

    // Bảng bỏ dấu tiếng Việt -> chữ cái cơ bản (khớp với nshAsciiUpper trong BirthChart.php)
    var VN_MAP = {
        'à':'A','À':'A','á':'A','Á':'A','ả':'A','Ả':'A','ã':'A','Ã':'A','ạ':'A','Ạ':'A',
        'ă':'A','Ă':'A','ằ':'A','Ằ':'A','ắ':'A','Ắ':'A','ẳ':'A','Ẳ':'A','ẵ':'A','Ẵ':'A','ặ':'A','Ặ':'A',
        'â':'A','Â':'A','ầ':'A','Ầ':'A','ấ':'A','Ấ':'A','ẩ':'A','Ẩ':'A','ẫ':'A','Ẫ':'A','ậ':'A','Ậ':'A',
        'è':'E','È':'E','é':'E','É':'E','ẻ':'E','Ẻ':'E','ẽ':'E','Ẽ':'E','ẹ':'E','Ẹ':'E',
        'ê':'E','Ê':'E','ề':'E','Ề':'E','ế':'E','Ế':'E','ể':'E','Ể':'E','ễ':'E','Ễ':'E','ệ':'E','Ệ':'E',
        'ì':'I','Ì':'I','í':'I','Í':'I','ỉ':'I','Ỉ':'I','ĩ':'I','Ĩ':'I','ị':'I','Ị':'I',
        'ò':'O','Ò':'O','ó':'O','Ó':'O','ỏ':'O','Ỏ':'O','õ':'O','Õ':'O','ọ':'O','Ọ':'O',
        'ô':'O','Ô':'O','ồ':'O','Ồ':'O','ố':'O','Ố':'O','ổ':'O','Ổ':'O','ỗ':'O','Ỗ':'O','ộ':'O','Ộ':'O',
        'ơ':'O','Ơ':'O','ờ':'O','Ờ':'O','ớ':'O','Ớ':'O','ở':'O','Ở':'O','ỡ':'O','Ỡ':'O','ợ':'O','Ợ':'O',
        'ù':'U','Ù':'U','ú':'U','Ú':'U','ủ':'U','Ủ':'U','ũ':'U','Ũ':'U','ụ':'U','Ụ':'U',
        'ư':'U','Ư':'U','ừ':'U','Ừ':'U','ứ':'U','Ứ':'U','ử':'U','Ử':'U','ữ':'U','Ữ':'U','ự':'U','Ự':'U',
        'ỳ':'Y','Ỳ':'Y','ý':'Y','Ý':'Y','ỷ':'Y','Ỷ':'Y','ỹ':'Y','Ỹ':'Y','ỵ':'Y','Ỵ':'Y',
        'đ':'D','Đ':'D'
    };

    function asciiUpper(str){
        var out = '';
        for(var i = 0; i < str.length; i++){
            var ch = str[i];
            out += VN_MAP[ch] || ch;
        }
        return out.toUpperCase();
    }

    // Quy đổi chữ cái -> số: A=1..I=9, J=1..R=9, S=1..Z=8 (khớp getNameCounts trong BirthChart.php)
    function letterDigit(ch){
        var code = ch.charCodeAt(0);
        if(code < 65 || code > 90) return null;
        return ((code - 65) % 9) + 1;
    }

    function nameCounts(name){
        var counts = {1:0,2:0,3:0,4:0,5:0,6:0,7:0,8:0,9:0};
        var s = asciiUpper(name);
        for(var i = 0; i < s.length; i++){
            var d = letterDigit(s[i]);
            if(d) counts[d]++;
        }
        return counts;
    }

    function fontSizeFor(len){
        if(len <= 1) return 30;
        if(len === 2) return 24;
        if(len <= 4) return 18;
        if(len <= 6) return 14;
        return 11;
    }

    // Mức đủ: số 1, 2 cần 2 lần; số 3-9 cần 1 lần.
    // Nếu chưa đạt, lưu cả con số và số lần còn thiếu.
    function renderBalance(total){
        var excess = [];
        var missing = [];
        for(var n = 1; n <= 9; n++){
            var c = total[n] || 0;
            var target = (n === 1 || n === 2) ? 2 : 1;
            if(c < target){
                missing.push({digit:n, need:target - c});
            }else if(c > target){
                excess.push(n);
            }
        }

        var excessNote = document.getElementById('balance-excess-note');
        var excessList = document.getElementById('balance-excess-list');
        var missingNote = document.getElementById('balance-missing-note');
        var missingList = document.getElementById('balance-missing-list');
        var emptyNote = document.getElementById('balance-empty-note');
        if(!excessNote || !excessList || !missingNote || !missingList || !emptyNote) return;

        if(excess.length){
            excessNote.textContent = 'Số bị dư (vượt mức đủ: số 1, 2 là 2 lần; số 3-9 là 1 lần) — nên hạn chế thêm vào tên:';
            excessList.innerHTML = excess.map(function(n){
                var content = REDUCE_CONTENT[n];
                var body = (content && content.html) ? content.html : '<p>Chưa có nội dung gợi ý cho số này.</p>';
                return '<details class="interpret-item"><summary>Số ' + n + ' bị dư — nên nhổ bớt</summary><div class="interpret-item-body">' + body + '</div></details>';
            }).join('');
        }else{
            excessNote.textContent = '';
            excessList.innerHTML = '';
        }

        if(missing.length){
            missingNote.textContent = 'Số chưa đủ (số 1, 2 cần 2 lần; số 3-9 cần 1 lần) — nên bổ sung:';
            missingList.innerHTML = missing.map(function(item){
                var n = item.digit;
                var content = FILL_CONTENT[n];
                var body = (content && content.html) ? content.html : '<p>Chưa có nội dung gợi ý cho số này.</p>';
                return '<details class="interpret-item is-missing"><summary>Số ' + n + ' còn thiếu ' + item.need + ' lần — nên bổ sung</summary><div class="interpret-item-body">' + body + '</div></details>';
            }).join('');
        }else{
            missingNote.textContent = '';
            missingList.innerHTML = '';
        }

        emptyNote.style.display = (!excess.length && !missing.length) ? '' : 'none';
    }

    function updatePreview(name){
        var nc = nameCounts(name);
        var total = {};
        for(var n = 1; n <= 9; n++){
            var base  = BASE_COUNTS[n] || 0;
            var added = nc[n] || 0;
            total[n]  = base + added;

            var basePart = document.getElementById('base-part-' + n);
            var namePart = document.getElementById('name-part-' + n);
            var textEl   = document.getElementById('txt-' + n);
            if(basePart && namePart && textEl){
                basePart.textContent = base  > 0 ? String(n).repeat(base)  : '';
                namePart.textContent = added > 0 ? String(n).repeat(added) : '';
                textEl.setAttribute('font-size', fontSizeFor(base + added));
            }
        }
        renderBalance(total);
    }

    var input = document.getElementById('try-name-input');
    if(input){
        input.addEventListener('input', function(e){ updatePreview(e.target.value); });
    }

    // Hiển thị cân bằng biểu đồ ngay khi tải trang (chưa gõ tên = chỉ tính theo ngày sinh)
    updatePreview(input ? input.value : '');
})();
</script>
<?php endif; ?>

<?php if($solar_birth): ?><script>if (window.nshTrack) window.nshTrack('name_suggestion_completed');</script><?php endif; ?>
<?php nsh_site_footer('tool-footer'); ?>
</body>
</html>
