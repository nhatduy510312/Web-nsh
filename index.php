<?php
require __DIR__ . '/inc/seo_layout.php';
require __DIR__ . '/inc/forms.php';
$articles = require __DIR__ . '/helpers/articles.php';
$reading = [
    'cach-tinh-con-so-chu-dao' => ['Bắt đầu với thần số học', '✦'],
    'cach-doc-ket-qua-than-so-hoc' => ['Hướng dẫn tra cứu', '▦'],
    'bieu-do-giao-thoa-am-duong' => ['Phương pháp', '◐'],
];

nsh_render_head([
    'title'       => 'Nhân Số Học: Tra Cứu Con Số Chủ Đạo Miễn Phí',
    'description' => 'Tra cứu thần số học miễn phí theo ngày sinh và họ tên. Xem con số chủ đạo, biểu đồ giao thoa âm–dương, năm cá nhân, độ hợp đôi và gợi ý đặt tên.',
    'canonical'   => NSH_TOOL_URL,
    'section'     => 'home',
    'page'        => 'nsh-home',
    'wide'        => true,
    'styles'      => ['/assets/home.css'],
    'scripts'     => ['/date-input.js', '/assets/home.js'],
]);

?>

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

<section class="nsh-hero" aria-labelledby="nsh-home-title">
  <div class="nsh-hero-copy">
    <p class="nsh-kicker">Thần số học Pythagoras</p>
    <h1 id="nsh-home-title">Hiểu mình qua <em>những con số</em></h1>
    <p class="nsh-hero-description">Xem con số chủ đạo, biểu đồ ngày sinh và năm cá nhân từ họ tên và ngày sinh.</p>
    <div class="nsh-hero-actions">
      <a class="nsh-button" href="#tra-cuu">Bắt đầu tra cứu</a>
      <a class="nsh-outline-button" href="/kien-thuc.php">Đọc kiến thức</a>
    </div>
  </div>
  <div class="nsh-hero-art" aria-hidden="true">
    <div class="nsh-orbits"></div>
    <div class="nsh-hero-numbers">
      <span>3</span><span>6</span><span>9</span>
      <span>2</span><span>5</span><span>8</span>
      <span>1</span><span>4</span><span>7</span>
    </div>
    <span class="nsh-art-star">✧</span>
    <span class="nsh-art-caption">Biểu đồ Pythagoras</span>
  </div>
</section>

<section class="nsh-calculator" id="tra-cuu" aria-labelledby="nsh-calculator-title">
  <div class="nsh-calculator-intro">
    <h2 id="nsh-calculator-title">Công cụ tra cứu</h2>
    <p>Chọn tra cứu cá nhân, xem độ hợp theo ngày sinh hoặc thử một tên gọi.</p>
    <div class="nsh-privacy-note">
      <p>Miễn phí · Không cần tài khoản</p>
      <a href="/chinh-sach-rieng-tu.php">Chính sách riêng tư</a>
    </div>
  </div>
  <div class="nsh-calculator-card">
    <div class="nsh-tabs" role="tablist" aria-label="Chọn công cụ" hidden>
      <button type="button" role="tab" id="tab-calc" aria-controls="panel-calc" aria-selected="true">Cá nhân</button>
      <button type="button" role="tab" id="tab-hop" aria-controls="panel-hop" aria-selected="false" tabindex="-1">Độ hợp đôi</button>
      <button type="button" role="tab" id="tab-ten" aria-controls="panel-ten" aria-selected="false" tabindex="-1">Gợi ý đặt tên</button>
    </div>

    <section class="nsh-tab-panel" id="panel-calc" aria-labelledby="heading-calc">
      <h3 id="heading-calc">Tra cứu theo tên và ngày sinh</h3>
      <form action="/calculate.php" method="post" data-nsh-event="calculation_started">
        <div class="nsh-form-grid">
          <div class="nsh-field">
            <label for="full-name">Họ và tên</label>
            <input id="full-name" type="text" name="full_name" placeholder="Ví dụ Nguyễn Văn An" autocomplete="name" maxlength="100" enterkeyhint="next" required>
          </div>
          <?php nsh_date_field('solar-birth', 'solar_birth', 'Ngày sinh dương lịch', true, 'bday', 'solar-date-hint'); ?>
          <p class="nsh-form-hint nsh-field-wide" id="solar-date-hint">Nhập ngày, tháng, năm theo thứ tự. Ví dụ 09/01/1991.</p>
          <div class="nsh-field">
            <label for="nickname">Tên thường gọi <small>Không bắt buộc</small></label>
            <input id="nickname" type="text" name="nickname" placeholder="Ví dụ tên ở nhà" autocomplete="nickname" maxlength="100">
          </div>
          <?php nsh_date_field('document-birth', 'document_birth', 'Ngày sinh trên giấy tờ', false); ?>
          <div class="nsh-field nsh-field-wide">
            <label for="pinnacle-date">Ngày dùng để vẽ biểu đồ đỉnh cao</label>
            <select id="pinnacle-date" name="pinnacle_date">
              <option value="solar">Ngày sinh dương lịch</option>
              <option value="lunar">Ngày sinh âm lịch</option>
              <option value="document">Ngày sinh trên giấy tờ</option>
            </select>
          </div>
        </div>
        <button class="nsh-button nsh-form-submit" type="submit">Xem kết quả</button>
      </form>
    </section>

    <section class="nsh-tab-panel" id="panel-hop" aria-labelledby="heading-hop">
      <h3 id="heading-hop">Tra độ hợp đôi</h3>
      <p class="nsh-panel-description">Nhập ngày sinh dương lịch của hai người để đối chiếu con số chủ đạo.</p>
      <form action="/hop.php" method="post" data-nsh-event="compatibility_started">
        <div class="nsh-form-grid">
          <?php foreach (['a' => 'Người thứ nhất', 'b' => 'Người thứ hai'] as $key => $person): ?>
          <fieldset class="nsh-person">
            <legend><?= nsh_esc($person) ?></legend>
            <div class="nsh-field">
              <label for="name-<?= $key ?>">Họ tên <small>Không bắt buộc</small></label>
              <input id="name-<?= $key ?>" name="name_<?= $key ?>" type="text" maxlength="100" placeholder="Ví dụ <?= $key === 'a' ? 'Lan' : 'Minh' ?>">
            </div>
            <?php nsh_date_field('dob-' . $key, 'dob_' . $key, 'Ngày sinh dương lịch'); ?>
          </fieldset>
          <?php endforeach; ?>
        </div>
        <button class="nsh-button nsh-form-submit" type="submit">Xem độ hợp</button>
      </form>
    </section>

    <section class="nsh-tab-panel" id="panel-ten" aria-labelledby="heading-ten">
      <h3 id="heading-ten">Gợi ý đặt tên</h3>
      <p class="nsh-panel-description">Xem những số còn trống trong biểu đồ ngày sinh rồi thử tên gọi để đối chiếu.</p>
      <?php nsh_render_name_form(); ?>
    </section>
  </div>
</section>

<section class="nsh-home-reading" aria-labelledby="nsh-home-reading-title">
  <div class="nsh-section-head">
    <h2 id="nsh-home-reading-title">Đọc thêm về thần số học</h2>
    <a class="nsh-outline-button" href="/kien-thuc.php">Xem thư viện</a>
  </div>
  <div class="nsh-grid">
    <?php foreach ($reading as $slug => [$topic, $symbol]): ?>
      <?php if (!isset($articles[$slug])) continue; ?>
      <a class="nsh-art-card nsh-reading-card" href="<?= nsh_esc(nsh_article_url($slug)) ?>">
        <span class="nsh-reading-symbol" aria-hidden="true"><?= nsh_esc($symbol) ?></span>
        <span class="nsh-reading-topic"><?= nsh_esc($topic) ?></span>
        <h3><?= nsh_esc($articles[$slug]['title']) ?></h3>
        <p><?= nsh_esc($articles[$slug]['intro']) ?></p>
      </a>
    <?php endforeach; ?>
  </div>
</section>

<section class="nsh-home-creator" aria-labelledby="my-share-title">
  <div>
    <h2 id="my-share-title">Góc chia sẻ của My</h2>
    <p>My Share là kênh của My, người xây dựng Nhân Số Học, chia sẻ trải nghiệm sống và những góc nhìn về hành trình hiểu mình.</p>
  </div>
  <a class="nsh-outline-button" data-youtube-placement="home-invite" href="<?= nsh_esc(NSH_YOUTUBE_URL) ?>" target="_blank" rel="noopener">Xem kênh My Share</a>
</section>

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
</script>

<?php nsh_render_foot(false, 'home-footer'); ?>
