<?php
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    header('Cache-Control: no-store, private');
}
/*
|--------------------------------------------------------------------------
| hop.php — Tra độ hợp đôi (Thần số học)
|--------------------------------------------------------------------------
| Nhập 2 người → tính con số chủ đạo mỗi người → chấm mức độ hài hòa năng
| lượng + luận giải tham khảo + chia sẻ ảnh cặp đôi.
| Chỉ cần Numerology.php + Content.php (không dùng database).
*/
require_once __DIR__ . '/helpers/Numerology.php';
require_once __DIR__ . '/helpers/Content.php';

if (!defined('NSH_SITE_DOMAIN')) define('NSH_SITE_DOMAIN', 'nsh.ghecoffeedl.io.vn');
if (!defined('NSH_SITE_HOME'))   define('NSH_SITE_HOME', 'https://' . NSH_SITE_DOMAIN);

function nshHopEsc($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function nshHopParseDmy($dmy){
    $p = explode('/', trim((string)$dmy));
    if (count($p) !== 3) return null;
    $d = str_pad($p[0], 2, '0', STR_PAD_LEFT);
    $m = str_pad($p[1], 2, '0', STR_PAD_LEFT);
    $y = $p[2];
    $ymd = "$y-$m-$d";
    $dt = DateTime::createFromFormat('Y-m-d', $ymd);
    return ($dt && $dt->format('Y-m-d') === $ymd) ? $ymd : null;
}

$NSH_TRAIT = [
    1 => 'quyết đoán, dẫn dắt', 2 => 'thấu cảm, hòa giải', 3 => 'vui vẻ, sáng tạo',
    4 => 'bền bỉ, thực tế',     5 => 'linh hoạt, tự do',   6 => 'ấm áp, trách nhiệm',
    7 => 'sâu sắc, trực giác',  8 => 'bản lĩnh, tham vọng', 9 => 'bao dung, lý tưởng',
];
$NSH_GROUP = [1=>'will',8=>'will', 2=>'bond',6=>'bond', 3=>'spark',5=>'spark', 4=>'root',7=>'root', 9=>'soul'];

function nshHarmony($a, $b){
    global $NSH_GROUP;
    $complement = [[1,2],[1,9],[2,8],[3,6],[4,8],[5,9],[6,9],[2,6],[3,5],[4,6],[7,9],[2,9],[3,9],[6,8]];
    $tension    = [[1,8],[4,5],[1,5],[7,8],[1,4],[5,6],[3,4],[3,7],[1,7],[5,7]];
    $has = function($list,$a,$b){ foreach($list as $p){ if(($p[0]==$a&&$p[1]==$b)||($p[0]==$b&&$p[1]==$a)) return true; } return false; };
    if ($a == $b)                 return 'twin';
    if ($has($tension,$a,$b))     return 'balance';
    if (($NSH_GROUP[$a] ?? '') === ($NSH_GROUP[$b] ?? '')) return 'harmony';
    if ($has($complement,$a,$b))  return 'complement';
    return 'cooperate';
}

$NSH_LEVEL = [
    'complement' => ['Bổ trợ cho nhau', 5, 'Năng lượng của hai bạn bù đắp cho nhau rất tốt — điểm mạnh của người này lấp vào khoảng trống của người kia. Đây là kiểu kết hợp dễ cùng nhau tiến xa.'],
    'twin'       => ['Đồng điệu', 4, 'Hai bạn cùng một con số chủ đạo nên rất dễ thấu hiểu và đồng cảm. Điểm cần lưu ý: cả hai dễ cùng mắc một điểm yếu giống nhau, nên hãy nhắc nhau cân bằng.'],
    'harmony'    => ['Hài hòa', 4, 'Hai bạn cùng một nhóm năng lượng nên dễ hòa hợp, chia sẻ cách nhìn cuộc sống tương đồng và ít va chạm về giá trị cốt lõi.'],
    'cooperate'  => ['Hợp tác tốt', 3, 'Hai bạn khác biệt nhưng hoàn toàn có thể dung hòa nếu biết lắng nghe và tôn trọng nhịp điệu của nhau. Khác biệt ấy có thể thành điểm thú vị.'],
    'balance'    => ['Cần dung hòa', 3, 'Hai bạn mang năng lượng khá khác chiều — có thể tạo sức hút thú vị, nhưng cần kiên nhẫn thấu hiểu để tránh hiểu lầm và va chạm.'],
];

function nshCaution($ga, $gb){
    if ($ga === 'will' && $gb === 'will') return 'Cả hai đều cá tính mạnh và thích chủ động — nhớ nhường nhau và tránh tranh phần dẫn dắt.';
    if (($ga==='root' && $gb==='spark') || ($ga==='spark' && $gb==='root')) return 'Một người thích ổn định, một người thích tự do thay đổi — cần thỏa hiệp về nhịp sống.';
    if (($ga==='root' && $gb==='will') || ($ga==='will' && $gb==='root')) return 'Một người thực tế từ tốn, một người quyết liệt nhanh — hãy thống nhất tốc độ trước khi quyết định lớn.';
    if ($ga === 'bond' && $gb === 'bond') return 'Cả hai đều giàu cảm xúc — đẹp, nhưng nhớ giữ ranh giới để không quá phụ thuộc tâm trạng của nhau.';
    return 'Hãy trao đổi thẳng thắn về kỳ vọng của mỗi người — đa số khúc mắc đến từ việc chưa nói ra, chứ không phải từ con số.';
}

/* ---- Xử lý POST ---- */
$submitted = false; $err = '';
$nameA = $nameB = ''; $dobA = $dobB = '';
$A = $B = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submitted = true;
    $nameA = trim($_POST['name_a'] ?? ''); $nameB = trim($_POST['name_b'] ?? '');
    $dobA  = trim($_POST['dob_a'] ?? '');  $dobB  = trim($_POST['dob_b'] ?? '');
    $ya = nshHopParseDmy($dobA); $yb = nshHopParseDmy($dobB);
    if (!$ya || !$yb) {
        $err = 'Vui lòng nhập ngày sinh của cả hai người theo định dạng dd/mm/yyyy.';
    } else {
        $A = ['name'=>$nameA !== '' ? $nameA : 'Người thứ nhất', 'life'=>lifePathNumber($ya), 'single'=>reduceToSingle(lifePathNumber($ya))];
        $B = ['name'=>$nameB !== '' ? $nameB : 'Người thứ hai',  'life'=>lifePathNumber($yb), 'single'=>reduceToSingle(lifePathNumber($yb))];
    }
}

$result = null;
if ($submitted && !$err) {
    $key = nshHarmony($A['single'], $B['single']);
    [$label, $score, $blurb] = $NSH_LEVEL[$key];
    $plus = 'Người ' . nshHopEsc($A['name']) . ' mang đến sự ' . ($NSH_TRAIT[$A['single']] ?? '') .
            '; người ' . nshHopEsc($B['name']) . ' mang đến sự ' . ($NSH_TRAIT[$B['single']] ?? '') .
            '. Khi đặt cạnh nhau, đó là những mảnh ghép bổ sung cho bức tranh chung.';
    $caution = nshCaution($NSH_GROUP[$A['single']] ?? '', $NSH_GROUP[$B['single']] ?? '');
    $result = compact('key','label','score','blurb','plus','caution');
}

$metaTitle = 'Tra Độ Hợp Đôi Theo Thần Số Học — Miễn Phí';
$metaDesc  = 'Nhập ngày sinh của hai người để xem con số chủ đạo và mức độ hài hòa năng lượng theo thần số học Pythagoras. Miễn phí, mang tính tham khảo.';
?><!doctype html>
<html lang="vi">
<head>
<?php require_once __DIR__ . '/inc/analytics.php'; nsh_analytics(); ?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= nshHopEsc($metaTitle) ?></title>
<meta name="description" content="<?= nshHopEsc($metaDesc) ?>">
<link rel="canonical" href="<?= nshHopEsc(NSH_SITE_HOME . '/hop.php') ?>">
<meta property="og:title" content="<?= nshHopEsc($metaTitle) ?>">
<meta property="og:description" content="<?= nshHopEsc($metaDesc) ?>">
<meta property="og:type" content="website">
<style>
:root{--ink:#221C46;--indigo:#43398A;--violet:#6D5DD3;--violet-soft:#EEEBFB;--gold:#B8954A;--line:#E7E4F3;--muted:#8B87A8}
*{box-sizing:border-box}
body{margin:0;min-height:100vh;font-family:'Be Vietnam Pro',system-ui,Segoe UI,sans-serif;color:var(--ink);
  background:radial-gradient(820px 480px at 82% -12%,#EEEBFB,#fff 60%) , #fff;line-height:1.7}
.wrap{max-width:680px;margin:0 auto;padding:28px 18px 60px}
.head{text-align:center;margin-bottom:26px}
.eyebrow{letter-spacing:3px;text-transform:uppercase;font-size:12px;font-weight:600;color:var(--gold);margin:0}
h1{font-family:'Playfair Display',serif;font-weight:700;font-size:clamp(26px,5vw,36px);margin:.25em 0 0;color:var(--ink)}
.sub{margin:10px 0 0;color:var(--muted);font-size:14.5px}
.rule{width:40px;height:2px;background:var(--gold);border-radius:2px;margin:16px auto 0}
.card{background:linear-gradient(160deg,#fff,#FAF8FE);border:1px solid var(--line);border-radius:20px;padding:24px;margin-top:18px;
  box-shadow:0 10px 30px rgba(67,57,138,.06)}
.two{display:grid;gap:16px;grid-template-columns:1fr}
@media(min-width:560px){.two{grid-template-columns:1fr 1fr}}
.pcol h3{font-family:'Playfair Display',serif;color:var(--indigo);font-size:18px;margin:0 0 10px}
label{display:block;font-weight:600;font-size:14px;margin:12px 0 6px}
.note{font-weight:400;color:var(--muted);font-size:12.5px}
input{width:100%;padding:12px 14px;border:1.5px solid var(--line);border-radius:12px;font-size:15px;color:var(--ink);font-family:inherit}
input::placeholder{color:#B6B3C9}
input:focus{outline:none;border-color:var(--violet);box-shadow:0 0 0 4px var(--violet-soft)}
.btn{display:block;width:100%;margin-top:22px;padding:15px;border:none;border-radius:14px;cursor:pointer;font-size:16px;font-weight:700;
  color:#fff;background:linear-gradient(135deg,#6D5DD3,#43398A);box-shadow:0 10px 26px rgba(109,93,211,.3)}
.btn:hover{filter:brightness(1.06)}
.err{background:#FCEEF1;border:1px solid #F3C9D5;color:#A33B57;border-radius:12px;padding:12px 14px;margin-top:16px;font-size:14px}
.res-people{display:grid;gap:16px;grid-template-columns:1fr 1fr;text-align:center}
.person{padding:8px 4px}
.person .nm{font-weight:600;font-size:15px;color:var(--ink);min-height:42px;display:flex;align-items:center;justify-content:center}
.medal{width:108px;height:108px;margin:6px auto 8px;border-radius:50%;display:flex;align-items:center;justify-content:center;
  border:3px solid var(--gold);background:linear-gradient(160deg,#fff,#F3EEFB);font-family:'Playfair Display',serif;
  font-weight:700;font-size:46px;color:var(--indigo)}
.person .cap{font-size:12.5px;color:var(--muted)}
.person a{color:var(--indigo);font-weight:600;text-decoration:none;font-size:13px}
.amp{display:flex;align-items:center;justify-content:center;font-size:26px;color:var(--gold)}
.level{text-align:center;margin-top:20px;padding-top:18px;border-top:1px solid var(--line)}
.level .lab{font-family:'Playfair Display',serif;font-size:24px;font-weight:700;color:var(--indigo)}
.dots{display:flex;gap:7px;justify-content:center;margin:10px 0 4px}
.dot{width:14px;height:14px;border-radius:50%;background:var(--line)}
.dot.on{background:linear-gradient(135deg,#E8CF94,#B8954A)}
.blurb{color:#4a4570;font-size:14.5px;margin:10px auto 0;max-width:520px}
.sect{margin-top:16px;padding:14px 16px;border-radius:14px;background:#fff;border:1px solid var(--line)}
.sect b{color:var(--indigo)} .sect p{margin:6px 0 0;font-size:14px;color:#4a4570}
.disc{font-size:12.5px;color:var(--muted);text-align:center;margin-top:16px;line-height:1.6}
.links{text-align:center;margin-top:22px;font-size:14px}
.links a{color:var(--indigo);font-weight:600;text-decoration:none}
/* share */
.sh{max-width:680px;margin:26px auto 0;text-align:center}
.sh-open{display:inline-flex;align-items:center;gap:9px;padding:13px 24px;border:none;border-radius:999px;cursor:pointer;font-size:15px;font-weight:700;color:#231a05;background:linear-gradient(135deg,#e8cf94,#d9b66a);box-shadow:0 10px 26px rgba(217,182,106,.34)}
.sh-ovl{position:fixed;inset:0;z-index:9000;background:rgba(10,7,24,.72);display:none;align-items:center;justify-content:center;padding:18px}
.sh-ovl.on{display:flex}
.sh-sheet{background:#fff;border-radius:22px;max-width:420px;width:100%;max-height:92vh;overflow:auto;padding:20px;text-align:center}
.sh-sheet h3{margin:2px 0 14px;font-family:'Playfair Display',serif;color:#43398A;font-size:20px}
.sh canvas{display:block;width:100%;height:auto;border-radius:14px;box-shadow:0 12px 30px rgba(67,57,138,.25);margin-bottom:16px}
.sh-act{display:grid;gap:10px}
.sh-row{display:flex;gap:10px}.sh-row>*{flex:1}
.sh-btn{display:inline-flex;align-items:center;justify-content:center;padding:12px 14px;border-radius:12px;cursor:pointer;font-size:14.5px;font-weight:700;border:1px solid var(--line);background:#F6F4FD;color:#43398A;text-decoration:none}
.sh-btn.primary{border:none;color:#fff;background:linear-gradient(135deg,#6D5DD3,#43398A)}
.sh-close{margin-top:10px;background:none;border:none;color:#8B87A8;cursor:pointer;font-size:13.5px;text-decoration:underline}
@media print{.sh,.btn{display:none}}
</style>
<?php require_once __DIR__ . '/inc/site.php'; nsh_assets(); ?>
<link rel="stylesheet" href="<?= nsh_asset_url('/assets/tool.css') ?>">
<script src="<?= nsh_asset_url('/date-input.js') ?>" defer></script>
</head>
<body class="nsh-tool-page">
<?php nsh_render_nav(); ?>
<main class="wrap nsh-main" id="noi-dung" tabindex="-1">
  <div class="head">
    <p class="eyebrow">Thần số học · Pythagoras</p>
    <h1>Tra độ hợp đôi</h1>
    <p class="sub">Nhập ngày sinh của hai người để xem mức độ hài hòa năng lượng giữa hai con số chủ đạo</p>
    <div class="rule"></div>
  </div>

  <form method="post" class="card" data-nsh-event="compatibility_started">
    <div class="two">
      <div class="pcol">
        <h3>Người thứ nhất</h3>
        <label for="name_a">Họ tên <span class="note">— không bắt buộc</span></label>
        <input id="name_a" type="text" name="name_a" value="<?= nshHopEsc($nameA) ?>" placeholder="Ví dụ: Lan" maxlength="100" enterkeyhint="next">
        <label for="dob_a">Ngày sinh (dương lịch)</label>
        <input id="dob_a" type="text" name="dob_a" value="<?= nshHopEsc($dobA) ?>" placeholder="dd/mm/yyyy" inputmode="numeric" data-date-input maxlength="10" enterkeyhint="next" pattern="\d{1,2}/\d{1,2}/\d{4}" title="Nhập ngày/tháng/năm sinh, ví dụ 9/1/1991 hoặc 09/01/1991" required>
      </div>
      <div class="pcol">
        <h3>Người thứ hai</h3>
        <label for="name_b">Họ tên <span class="note">— không bắt buộc</span></label>
        <input id="name_b" type="text" name="name_b" value="<?= nshHopEsc($nameB) ?>" placeholder="Ví dụ: Minh" maxlength="100" enterkeyhint="next">
        <label for="dob_b">Ngày sinh (dương lịch)</label>
        <input id="dob_b" type="text" name="dob_b" value="<?= nshHopEsc($dobB) ?>" placeholder="dd/mm/yyyy" inputmode="numeric" data-date-input maxlength="10" enterkeyhint="go" pattern="\d{1,2}/\d{1,2}/\d{4}" title="Nhập ngày/tháng/năm sinh, ví dụ 9/1/1991 hoặc 09/01/1991" required>
      </div>
    </div>
    <button class="btn" type="submit">Xem độ hợp</button>
  </form>

  <?php if ($submitted && $err): ?>
    <div class="err"><?= nshHopEsc($err) ?></div>
  <?php endif; ?>

  <?php if ($result):
    $ca = nshCscd($A['life']); $cb = nshCscd($B['life']);
  ?>
  <div class="card">
    <div class="res-people">
      <div class="person">
        <div class="nm"><?= nshHopEsc($A['name']) ?></div>
        <div class="medal"><?= nshHopEsc($A['life']) ?></div>
        <div class="cap">Con số chủ đạo</div>
        <a href="bai-viet.php?slug=so-chu-dao-<?= (int)$A['life'] ?>">Xem ý nghĩa →</a>
      </div>
      <div class="person">
        <div class="nm"><?= nshHopEsc($B['name']) ?></div>
        <div class="medal"><?= nshHopEsc($B['life']) ?></div>
        <div class="cap">Con số chủ đạo</div>
        <a href="bai-viet.php?slug=so-chu-dao-<?= (int)$B['life'] ?>">Xem ý nghĩa →</a>
      </div>
    </div>

    <div class="level">
      <div class="lab"><?= nshHopEsc($result['label']) ?></div>
      <div class="dots">
        <?php for($i=1;$i<=5;$i++): ?><span class="dot <?= $i<=$result['score']?'on':'' ?>"></span><?php endfor; ?>
      </div>
      <p class="blurb"><?= nshHopEsc($result['blurb']) ?></p>
    </div>

    <div class="sect"><b>Điểm cộng của hai bạn</b><p><?= $result['plus'] ?></p></div>
    <div class="sect"><b>Điều nên lưu ý</b><p><?= nshHopEsc($result['caution']) ?></p></div>

    <p class="disc">Độ hợp trong thần số học mang tính tham khảo để hai người hiểu nhau hơn, không phải lời khẳng định về một mối quan hệ. Yếu tố quyết định vẫn là sự thấu hiểu và vun đắp của chính hai bạn.</p>
  </div>

  <div class="sh">
    <button class="sh-open" type="button" onclick="nshHopShareOpen()">Chia sẻ kết quả</button>
  </div>

  <div class="sh-ovl" id="nshHopOvl" onclick="if(event.target===this)nshHopShareClose()">
    <div class="sh-sheet">
      <h3>Ảnh độ hợp của hai bạn</h3>
      <div class="sh"><canvas id="nshHopCanvas" width="1080" height="1350"></canvas></div>
      <div class="sh-act">
        <button class="sh-btn primary" type="button" onclick="nshHopShareNative()">Chia sẻ ngay</button>
        <div class="sh-row">
          <button class="sh-btn" type="button" onclick="nshHopShareDownload()">Tải ảnh</button>
          <button class="sh-btn" type="button" onclick="nshHopShareCaption(this)">Sao chép caption</button>
        </div>
      </div>
      <button class="sh-close" type="button" onclick="nshHopShareClose()">Đóng</button>
    </div>
  </div>

  <script>
  window.NSH_COUPLE = {
    a: <?= json_encode(['name'=>$A['name'],'num'=>(string)$A['life']], JSON_UNESCAPED_UNICODE) ?>,
    b: <?= json_encode(['name'=>$B['name'],'num'=>(string)$B['life']], JSON_UNESCAPED_UNICODE) ?>,
    level: <?= json_encode($result['label'], JSON_UNESCAPED_UNICODE) ?>,
    score: <?= (int)$result['score'] ?>,
    domain: <?= json_encode(NSH_SITE_DOMAIN) ?>,
    url: <?= json_encode(NSH_SITE_HOME) ?>
  };
  (function(){
    var S=window.NSH_COUPLE, drawn=false;
    var PF='"Playfair Display", Georgia, serif', BV='"Be Vietnam Pro", system-ui, sans-serif';
    function rr(ctx,x,y,w,h,r){ctx.beginPath();ctx.moveTo(x+r,y);ctx.arcTo(x+w,y,x+w,y+h,r);ctx.arcTo(x+w,y+h,x,y+h,r);ctx.arcTo(x,y+h,x,y,r);ctx.arcTo(x,y,x+w,y,r);ctx.closePath();}
    function fit(ctx,t,wt,fam,sp,mw){var px=sp;do{ctx.font=wt+' '+px+'px '+fam;px-=2;}while(ctx.measureText(t).width>mw&&px>16);return px+2;}
    function medal(ctx,cx,cy,r,num){
      ctx.beginPath();ctx.arc(cx,cy,r,0,Math.PI*2);
      var g=ctx.createLinearGradient(cx-r,cy-r,cx+r,cy+r);g.addColorStop(0,'rgba(124,92,255,.20)');g.addColorStop(1,'rgba(217,182,106,.12)');
      ctx.fillStyle=g;ctx.fill();ctx.lineWidth=4;ctx.strokeStyle='#d9b66a';ctx.stroke();
      ctx.fillStyle='#e8cf94';ctx.textAlign='center';ctx.textBaseline='middle';
      ctx.font='700 '+((num+'').length>1?78:96)+'px '+PF;ctx.fillText(num+'',cx,cy+4);ctx.textBaseline='alphabetic';
    }
    function draw(){
      var c=document.getElementById('nshHopCanvas');if(!c)return;var ctx=c.getContext('2d');var W=1080,H=1350,cx=W/2;
      var g=ctx.createLinearGradient(0,0,0,H);g.addColorStop(0,'#100b26');g.addColorStop(.55,'#1a1140');g.addColorStop(1,'#241a52');
      ctx.fillStyle=g;ctx.fillRect(0,0,W,H);
      var rg=ctx.createRadialGradient(W*.5,H*.34,40,W*.5,H*.34,720);rg.addColorStop(0,'rgba(124,92,255,.22)');rg.addColorStop(1,'rgba(124,92,255,0)');
      ctx.fillStyle=rg;ctx.fillRect(0,0,W,H);
      ctx.strokeStyle='rgba(217,182,106,.5)';ctx.lineWidth=2;rr(ctx,42,42,W-84,H-84,26);ctx.stroke();
      ctx.fillStyle='#d9b66a';ctx.textAlign='center';ctx.font='600 30px '+BV;ctx.fillText('N H Â N   S Ố   H Ọ C',cx,164);
      ctx.fillStyle='#f3efff';ctx.font='700 40px '+PF;ctx.fillText('Độ hợp đôi',cx,232);

      medal(ctx,cx-188,470,128,S.a.num);
      medal(ctx,cx+188,470,128,S.b.num);
      ctx.fillStyle='#d9b66a';ctx.font='700 60px '+PF;ctx.fillText('&',cx,492);

      ctx.fillStyle='#cfc8ee';var na=fit(ctx,S.a.name,'500',BV,34,360);ctx.font='500 '+na+'px '+BV;ctx.fillText(S.a.name,cx-188,648);
      var nb=fit(ctx,S.b.name,'500',BV,34,360);ctx.font='500 '+nb+'px '+BV;ctx.fillText(S.b.name,cx+188,648);

      ctx.fillStyle='#b9b2e0';ctx.font='500 30px '+BV;ctx.fillText('MỨC ĐỘ HÀI HÒA',cx,790);
      ctx.fillStyle='#e8cf94';var lv=fit(ctx,S.level,'700',PF,80,820);ctx.font='700 '+lv+'px '+PF;ctx.fillText(S.level,cx,884);
      // dots
      var n=5,dr=15,gap=42,tot=(n-1)*gap,sx=cx-tot/2;
      for(var i=0;i<n;i++){ctx.beginPath();ctx.arc(sx+i*gap,946,dr,0,Math.PI*2);ctx.fillStyle=i<S.score?'#e8cf94':'rgba(255,255,255,.18)';ctx.fill();}

      ctx.fillStyle='#cfc8ee';ctx.font='italic 500 30px '+PF;ctx.fillText('Hai con số gặp nhau kể một câu chuyện riêng',cx,1090);
      ctx.fillStyle='#d9b66a';ctx.font='700 40px '+BV;ctx.fillText(S.domain,cx,1218);
      ctx.fillStyle='#9c93c9';ctx.font='500 26px '+BV;ctx.fillText('Tra độ hợp của bạn miễn phí',cx,1262);
      drawn=true;
    }
    function cap(){return 'Độ hợp thần số học của bọn mình: '+S.level+'! Tra thử cặp của bạn tại '+S.url;}
    window.nshHopShareOpen=function(){
      if(window.nshTrack) window.nshTrack('share_card_opened',{report_type:'compatibility'});
      document.getElementById('nshHopOvl').classList.add('on');
      var go=function(){if(!drawn)draw();};
      if(document.fonts&&document.fonts.load){Promise.all([document.fonts.load('700 80px "Playfair Display"'),document.fonts.load('600 30px "Be Vietnam Pro"')]).then(function(){(document.fonts.ready||Promise.resolve()).then(go);}).catch(go);setTimeout(go,600);}else{go();}
    };
    window.nshHopShareClose=function(){document.getElementById('nshHopOvl').classList.remove('on');};
    window.nshHopShareDownload=function(){if(window.nshTrack)window.nshTrack('share_image_downloaded',{report_type:'compatibility'});if(!drawn)draw();var a=document.createElement('a');a.download='do-hop-than-so-hoc.png';a.href=document.getElementById('nshHopCanvas').toDataURL('image/png');a.click();};
    window.nshHopShareNative = function () {
      if (window.nshTrack) window.nshTrack('share_native_clicked', {report_type: 'compatibility'});
      if (!drawn) draw();
      document.getElementById('nshHopCanvas').toBlob(function (blob) {
        if (!blob) {
          window.nshHopShareDownload();
          return;
        }
        var file = new File([blob], 'do-hop-than-so-hoc.png', {type: 'image/png'});
        var payload = {files: [file], text: cap(), title: 'Độ hợp đôi'};
        if (navigator.share && navigator.canShare && navigator.canShare(payload)) {
          navigator.share(payload).catch(function () {});
        } else {
          window.nshHopShareDownload();
        }
      }, 'image/png', 0.95);
    };
    window.nshHopShareCaption=function(btn){if(window.nshTrack)window.nshTrack('share_caption_copied',{report_type:'compatibility'});var t=cap();var d=function(){if(btn){var o=btn.textContent;btn.textContent='Đã sao chép!';setTimeout(function(){btn.textContent=o;},1600);}};if(navigator.clipboard&&navigator.clipboard.writeText){navigator.clipboard.writeText(t).then(d).catch(d);}else{var ta=document.createElement('textarea');ta.value=t;document.body.appendChild(ta);ta.select();try{document.execCommand('copy');}catch(e){}document.body.removeChild(ta);d();}};
  })();
  </script>

  <?php require_once __DIR__ . '/inc/support.php'; nsh_support_all(); ?>
  <?php endif; ?>

  <div class="links">
    <a href="/bai-viet/cach-doc-ket-qua-do-hop-doi-than-so-hoc">Cách đọc kết quả độ hợp đôi</a>
  </div>
</main>
<?php if ($result): ?><script>if (window.nshTrack) window.nshTrack('compatibility_completed');</script><?php endif; ?>
<?php nsh_site_footer('tool-footer'); ?>
</body>
</html>
