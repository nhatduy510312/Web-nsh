<?php
/*
|--------------------------------------------------------------------------
| inc/share.php — Tạo & chia sẻ ẢNH KẾT QUẢ (thẻ thần số học)
|--------------------------------------------------------------------------
| Vẽ một tấm thẻ đẹp (canvas) gồm tên + con số chủ đạo + linh hồn/biểu đạt +
| địa chỉ web, cho phép người dùng CHIA SẺ (Web Share API, ra thẳng Zalo/FB
| trên điện thoại), TẢI ẢNH, hoặc SAO CHÉP caption. Toàn bộ chạy ở trình duyệt.
|
| Dùng: nsh_share_widget(['name'=>..., 'cscd'=>..., 'soul'=>..., 'expr'=>...,
|                          'dob'=>'dd/mm/yyyy']);
*/

if (!defined('NSH_SITE_DOMAIN')) define('NSH_SITE_DOMAIN', 'nsh.ghecoffeedl.io.vn');
if (!defined('NSH_SITE_HOME'))   define('NSH_SITE_HOME', 'https://' . NSH_SITE_DOMAIN);

function nsh_share_widget(array $d){
    $payload = json_encode([
        'name' => (string)($d['name'] ?? ''),
        'cscd' => isset($d['cscd']) && $d['cscd'] !== null ? (string)$d['cscd'] : '—',
        'soul' => isset($d['soul']) && $d['soul'] !== null ? (string)$d['soul'] : '',
        'expr' => isset($d['expr']) && $d['expr'] !== null ? (string)$d['expr'] : '',
        'dob'  => (string)($d['dob'] ?? ''),
        'domain' => NSH_SITE_DOMAIN,
        'url'  => NSH_SITE_HOME,
    // Payload nằm trong thẻ <script>; mã hoá ký tự HTML để chặn script breakout.
    ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);

    echo '<script>window.NSH_SHARE = ' . $payload . ';</script>';

    echo <<<'HTML'
<style>
.nsh-sh{max-width:680px;margin:40px auto 0;text-align:center;font-family:'Be Vietnam Pro',system-ui,sans-serif}
.nsh-sh-open{display:inline-flex;align-items:center;gap:9px;padding:14px 26px;border:none;border-radius:999px;cursor:pointer;
  font-size:16px;font-weight:700;color:#231a05;background:linear-gradient(135deg,#e8cf94,#d9b66a);
  box-shadow:0 10px 28px rgba(217,182,106,.35)}
.nsh-sh-open:hover{filter:brightness(1.05)}
.nsh-sh-open svg{width:20px;height:20px}
.nsh-sh-ovl{position:fixed;inset:0;z-index:9000;background:rgba(10,7,24,.72);backdrop-filter:blur(4px);
  display:none;align-items:center;justify-content:center;padding:18px}
.nsh-sh-ovl.on{display:flex}
.nsh-sh-sheet{background:#fff;border-radius:22px;max-width:420px;width:100%;max-height:92vh;overflow:auto;
  padding:20px;text-align:center;box-shadow:0 30px 80px rgba(0,0,0,.5)}
.nsh-sh-sheet h3{margin:2px 0 14px;font-family:'Playfair Display',serif;color:#43398A;font-size:20px}
.nsh-sh-canvas-wrap{border-radius:16px;overflow:hidden;box-shadow:0 12px 30px rgba(67,57,138,.25);margin:0 auto 16px}
.nsh-sh canvas{display:block;width:100%;height:auto}
.nsh-sh-actions{display:grid;gap:10px}
.nsh-sh-row{display:flex;gap:10px}
.nsh-sh-row>*{flex:1}
.nsh-sh-btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;padding:12px 14px;border-radius:12px;
  cursor:pointer;font-size:14.5px;font-weight:700;border:1px solid #E7E4F3;background:#F6F4FD;color:#43398A;text-decoration:none}
.nsh-sh-btn:hover{background:#EEEBFB}
.nsh-sh-btn.primary{border:none;color:#fff;background:linear-gradient(135deg,#6D5DD3,#43398A)}
.nsh-sh-btn.fb{background:#1877F2;border:none;color:#fff}
.nsh-sh-btn.zalo{background:#0068FF;border:none;color:#fff}
.nsh-sh-hint{font-size:12.5px;color:#8B87A8;margin:12px 2px 2px;line-height:1.6}
.nsh-sh-close{margin-top:10px;background:none;border:none;color:#8B87A8;cursor:pointer;font-size:13.5px;text-decoration:underline}
@media print{.nsh-sh{display:none}}
</style>

<div class="nsh-sh">
  <button class="nsh-sh-open" type="button" onclick="nshShareOpen()">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.6" y1="13.5" x2="15.4" y2="17.5"/><line x1="15.4" y1="6.5" x2="8.6" y2="10.5"/></svg>
    Chia sẻ kết quả của bạn
  </button>
</div>

<div class="nsh-sh-ovl" id="nshShOvl" onclick="if(event.target===this)nshShareClose()">
  <div class="nsh-sh-sheet">
    <h3>Ảnh kết quả của bạn</h3>
    <div class="nsh-sh-canvas-wrap nsh-sh"><canvas id="nshShCanvas" width="1080" height="1350"></canvas></div>
    <div class="nsh-sh-actions">
      <button class="nsh-sh-btn primary" type="button" onclick="nshShareNative()">Chia sẻ ngay</button>
      <div class="nsh-sh-row">
        <button class="nsh-sh-btn" type="button" onclick="nshShareDownload()">Tải ảnh</button>
        <button class="nsh-sh-btn" type="button" onclick="nshShareCaption(this)">Sao chép caption</button>
      </div>
      <div class="nsh-sh-row">
        <a class="nsh-sh-btn fb" id="nshShFb" target="_blank" rel="noopener">Mở Facebook</a>
        <a class="nsh-sh-btn zalo" id="nshShZalo" target="_blank" rel="noopener">Mở Zalo</a>
      </div>
    </div>
    <p class="nsh-sh-hint">Mẹo: trên điện thoại bấm "Chia sẻ ngay" để gửi thẳng ảnh sang Zalo/Facebook. Trên máy tính, hãy "Tải ảnh" rồi đăng kèm caption đã sao chép.</p>
    <button class="nsh-sh-close" type="button" onclick="nshShareClose()">Đóng</button>
  </div>
</div>

<script>
(function(){
  var S = window.NSH_SHARE || {};
  var drawn = false;

  function fitFont(ctx, text, weight, family, startPx, maxW){
    var px = startPx;
    do { ctx.font = weight + ' ' + px + 'px ' + family; px -= 2; }
    while (ctx.measureText(text).width > maxW && px > 18);
    return px + 2;
  }
  function center(ctx, text, x, y){ ctx.textAlign='center'; ctx.fillText(text, x, y); }

  function draw(){
    var c = document.getElementById('nshShCanvas'); if(!c) return;
    var ctx = c.getContext('2d'); var W=1080, H=1350, cx=W/2;
    var PF='"Playfair Display", Georgia, serif';
    var BV='"Be Vietnam Pro", system-ui, sans-serif';

    // nền gradient
    var g = ctx.createLinearGradient(0,0,0,H);
    g.addColorStop(0,'#100b26'); g.addColorStop(.55,'#1a1140'); g.addColorStop(1,'#241a52');
    ctx.fillStyle=g; ctx.fillRect(0,0,W,H);

    // vầng sáng nhẹ
    var rg = ctx.createRadialGradient(W*0.78,H*0.12,40, W*0.78,H*0.12,700);
    rg.addColorStop(0,'rgba(124,92,255,.28)'); rg.addColorStop(1,'rgba(124,92,255,0)');
    ctx.fillStyle=rg; ctx.fillRect(0,0,W,H);

    // viền vàng
    ctx.strokeStyle='rgba(217,182,106,.55)'; ctx.lineWidth=2;
    roundRect(ctx,42,42,W-84,H-84,26); ctx.stroke();

    // eyebrow
    ctx.fillStyle='#d9b66a';
    ctx.font='600 30px '+BV; ctx.textAlign='center';
    ctx.save(); ctx.translate(0,0);
    drawSpaced(ctx,'NHÂN SỐ HỌC', cx, 168, 8);
    ctx.restore();
    // divider
    ctx.strokeStyle='rgba(217,182,106,.4)'; ctx.lineWidth=2;
    ctx.beginPath(); ctx.moveTo(cx-70,196); ctx.lineTo(cx+70,196); ctx.stroke();

    // tên
    var name = (S.name||'Bạn').trim() || 'Bạn';
    var npx = fitFont(ctx, name, '700', PF, 70, W-200);
    ctx.fillStyle='#f3efff'; ctx.font='700 '+npx+'px '+PF;
    center(ctx, name, cx, 300);

    // label
    ctx.fillStyle='#b9b2e0'; ctx.font='500 30px '+BV;
    drawSpaced(ctx,'CON SỐ CHỦ ĐẠO', cx, 392, 5);

    // medallion
    var my=620, r=158;
    ctx.beginPath(); ctx.arc(cx,my,r,0,Math.PI*2);
    var mg=ctx.createLinearGradient(cx-r,my-r,cx+r,my+r);
    mg.addColorStop(0,'rgba(124,92,255,.20)'); mg.addColorStop(1,'rgba(217,182,106,.10)');
    ctx.fillStyle=mg; ctx.fill();
    ctx.lineWidth=4; ctx.strokeStyle='#d9b66a'; ctx.stroke();
    ctx.beginPath(); ctx.arc(cx,my,r-16,0,Math.PI*2);
    ctx.lineWidth=1.5; ctx.strokeStyle='rgba(232,207,148,.5)'; ctx.stroke();

    var num = (S.cscd||'—')+'';
    ctx.fillStyle='#e8cf94'; ctx.textBaseline='middle';
    ctx.font='700 '+(num.length>1?150:185)+'px '+PF;
    center(ctx, num, cx, my+6);
    ctx.textBaseline='alphabetic';

    // sub stats
    var sy=908;
    var items=[];
    if(S.soul) items.push(['Linh hồn', S.soul]);
    if(S.expr) items.push(['Biểu đạt', S.expr]);
    if(items.length){
      var gap=44, boxW=260, totalW=items.length*boxW + (items.length-1)*gap;
      var startX=cx-totalW/2;
      for(var i=0;i<items.length;i++){
        var bx=startX+i*(boxW+gap);
        roundRect(ctx,bx,sy,boxW,96,18);
        ctx.fillStyle='rgba(255,255,255,.05)'; ctx.fill();
        ctx.strokeStyle='rgba(217,182,106,.3)'; ctx.lineWidth=1.5; ctx.stroke();
        ctx.fillStyle='#b9b2e0'; ctx.font='500 26px '+BV; ctx.textAlign='center';
        ctx.fillText(items[i][0], bx+boxW/2, sy+38);
        ctx.fillStyle='#f3efff'; ctx.font='700 40px '+PF;
        ctx.fillText(items[i][1]+'', bx+boxW/2, sy+82);
      }
    }

    // dob
    if(S.dob){ ctx.fillStyle='#8b83b8'; ctx.font='400 27px '+BV; center(ctx,'Ngày sinh: '+S.dob, cx, 1070); }

    // tagline
    ctx.fillStyle='#cfc8ee'; ctx.font='italic 500 30px '+PF;
    center(ctx,'Khám phá những con số ẩn trong bạn', cx, 1140);

    // footer url
    ctx.fillStyle='#d9b66a'; ctx.font='700 40px '+BV;
    center(ctx, S.domain||'', cx, 1232);
    ctx.fillStyle='#9c93c9'; ctx.font='500 26px '+BV;
    center(ctx,'Tra cứu miễn phí ngay hôm nay', cx, 1272);

    drawn=true;
  }

  function drawSpaced(ctx, text, cx, y, spacing){
    var widths=[], total=0;
    for(var i=0;i<text.length;i++){ var w=ctx.measureText(text[i]).width; widths.push(w); total+=w+spacing; }
    total-=spacing;
    var x=cx-total/2; ctx.textAlign='left';
    for(var j=0;j<text.length;j++){ ctx.fillText(text[j], x, y); x+=widths[j]+spacing; }
    ctx.textAlign='center';
  }
  function roundRect(ctx,x,y,w,h,r){
    ctx.beginPath();
    ctx.moveTo(x+r,y); ctx.arcTo(x+w,y,x+w,y+h,r); ctx.arcTo(x+w,y+h,x,y+h,r);
    ctx.arcTo(x,y+h,x,y,r); ctx.arcTo(x,y,x+w,y,r); ctx.closePath();
  }

  function caption(){
    var n = S.cscd && S.cscd!=='—' ? ('Con số chủ đạo của mình là '+S.cscd+'. ') : '';
    return n+'Bạn thử tra Nhân Số Học miễn phí xem sao: '+(S.url||'');
  }

  window.nshShareOpen = function(){
    if(window.nshTrack) window.nshTrack('share_card_opened', {report_type:'numerology'});
    document.getElementById('nshShOvl').classList.add('on');
    var fb=document.getElementById('nshShFb'), za=document.getElementById('nshShZalo');
    if(fb) fb.href='https://www.facebook.com/sharer/sharer.php?u='+encodeURIComponent(S.url||'');
    if(za) za.href='https://zalo.me/';
    var go=function(){ if(!drawn) draw(); };
    if(document.fonts && document.fonts.load){
      Promise.all([
        document.fonts.load('700 80px "Playfair Display"'),
        document.fonts.load('600 30px "Be Vietnam Pro"')
      ]).then(function(){ (document.fonts.ready||Promise.resolve()).then(go); }).catch(go);
      setTimeout(go, 600); // dự phòng nếu font tải lâu
    } else { go(); }
  };
  window.nshShareClose = function(){ document.getElementById('nshShOvl').classList.remove('on'); };

  function getBlob(cb){ document.getElementById('nshShCanvas').toBlob(cb,'image/png',0.95); }

  window.nshShareDownload = function(){
    if(window.nshTrack) window.nshTrack('share_image_downloaded', {report_type:'numerology'});
    if(!drawn) draw();
    var a=document.createElement('a');
    a.download='nhan-so-hoc-'+((S.name||'ket-qua').replace(/\s+/g,'-'))+'.png';
    a.href=document.getElementById('nshShCanvas').toDataURL('image/png');
    a.click();
  };

  window.nshShareNative = function(){
    if(window.nshTrack) window.nshTrack('share_native_clicked', {report_type:'numerology'});
    if(!drawn) draw();
    getBlob(function(blob){
      if(!blob){ window.nshShareDownload(); return; }
      var file=new File([blob],'nhan-so-hoc.png',{type:'image/png'});
      if(navigator.canShare && navigator.canShare({files:[file]})){
        navigator.share({files:[file], text:caption(), title:'Nhân Số Học'}).catch(function(){});
      } else {
        window.nshShareDownload();
        alert('Ảnh đã được tải về máy. Bạn hãy đăng lên Facebook/Zalo kèm caption nhé!');
      }
    });
  };

  window.nshShareCaption = function(btn){
    if(window.nshTrack) window.nshTrack('share_caption_copied', {report_type:'numerology'});
    var t=caption();
    var done=function(){ if(btn){ var o=btn.textContent; btn.textContent='Đã sao chép!'; setTimeout(function(){btn.textContent=o;},1600);} };
    if(navigator.clipboard && navigator.clipboard.writeText){ navigator.clipboard.writeText(t).then(done).catch(done); }
    else { var ta=document.createElement('textarea'); ta.value=t; document.body.appendChild(ta); ta.select(); try{document.execCommand('copy');}catch(e){} document.body.removeChild(ta); done(); }
  };
})();
</script>
HTML;
}
