<?php
require __DIR__ . '/inc/seo_layout.php';
require __DIR__ . '/inc/forms.php';
require __DIR__ . '/helpers/ShortPlan.php';

$submitted = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
$errors = [];
$values = [];
$plan = null;

if ($submitted) {
    header('Cache-Control: private, no-store');

    foreach (['full_name', 'nickname', 'solar_birth', 'document_birth', 'months'] as $field) {
        $input = $_POST[$field] ?? '';
        $values[$field] = is_string($input) ? trim($input) : '';
    }

    $today = new DateTimeImmutable('today', new DateTimeZone('Asia/Ho_Chi_Minh'));
    $birth = nsh_plan_parse_date($values['solar_birth'], $today);
    $documentBirth = nsh_plan_parse_date($values['document_birth'], $today);

    if (!preg_match('/\p{L}/u', $values['full_name'])
        || !preg_match('/^.{1,100}$/uD', $values['full_name'])) {
        $errors[] = 'Nhập họ và tên trong tối đa 100 ký tự.';
    }
    if (!preg_match('/^.{0,100}$/uD', $values['nickname'])) {
        $errors[] = 'Tên thường gọi chỉ được dài tối đa 100 ký tự.';
    }
    if (!$birth) {
        $errors[] = 'Nhập ngày sinh dương lịch hợp lệ, theo dạng ngày/tháng/năm và không sau hôm nay.';
    }
    if ($values['document_birth'] !== '' && !$documentBirth) {
        $errors[] = 'Kiểm tra ngày sinh trên giấy tờ hoặc để trống trường này.';
    }
    if (!in_array($values['months'], ['1', '3'], true)) {
        $errors[] = 'Chọn khoảng thời gian 1 tháng hoặc 3 tháng.';
    }

    if ($errors) {
        http_response_code(422);
    } else {
        $plan = nsh_build_short_plan(
            $birth, $documentBirth, $values['full_name'], $values['nickname'], (int)$values['months'], $today
        );
    }
}

nsh_render_head([
    'title' => 'Kế hoạch ngắn hạn theo thần số học | Nhân Số Học',
    'description' => 'Xem bảng ưu tiên và việc nên làm trong 1 hoặc 3 tháng tới, dựa trên tháng cá nhân và biểu đồ ngày sinh của NSH.',
    'canonical' => NSH_BASE_URL . '/ke-hoach-ngan-han.php',
    'page' => 'nsh-plan-page',
    'wide' => $plan !== null,
    'robots' => $submitted ? 'noindex, follow' : 'index, follow, max-image-preview:large',
    'styles' => ['/assets/home.css', '/assets/short-plan.css'],
    'scripts' => ['/date-input.js'],
]);
?>

<?php if ($plan): ?>
<section class="nsh-plan-result" aria-labelledby="plan-title">
  <header class="nsh-plan-header">
    <h1 id="plan-title">Kế hoạch <?= nsh_esc($values['months']) ?> tháng tới</h1>
    <p><?= nsh_esc($values['full_name']) ?> · <?= nsh_esc($plan['start']->format('d/m/Y')) ?> – <?= nsh_esc($plan['end']->format('d/m/Y')) ?></p>
    <p class="nsh-plan-meta">Số chủ đạo <?= $plan['life_path'] ?> · Năm cá nhân <?= $plan['periods'][0]['year_number'] ?></p>
  </header>

  <table class="nsh-plan-table" role="table" aria-label="Ưu tiên và việc nên làm theo từng giai đoạn">
    <thead role="rowgroup">
      <tr role="row"><th scope="col" role="columnheader">Thời gian</th><th scope="col" role="columnheader">Ưu tiên</th><th scope="col" role="columnheader">Việc nên làm</th></tr>
    </thead>
    <tbody role="rowgroup">
      <?php foreach ($plan['periods'] as $period): ?>
      <tr role="row">
        <th scope="row" role="rowheader">
          <time datetime="<?= $period['from']->format('Y-m-d') ?>"><?= $period['from']->format($period['from'] == $period['to'] ? 'd/m/Y' : 'd/m') ?></time>
          <?php if ($period['from'] != $period['to']): ?>
          – <time datetime="<?= $period['to']->format('Y-m-d') ?>"><?= $period['to']->format('d/m/Y') ?></time>
          <?php endif; ?>
          <small class="nsh-plan-meta">Tháng cá nhân <?= $period['month_number'] ?></small>
        </th>
        <td class="nsh-plan-priority" role="cell">
          <span class="nsh-plan-cell-label" aria-hidden="true">Ưu tiên</span>
          <?= nsh_esc($period['priority']) ?>
        </td>
        <td role="cell">
          <span class="nsh-plan-cell-label" aria-hidden="true">Việc nên làm</span>
          <?= nsh_esc($period['action']) ?>
          <span class="nsh-plan-practice"><?= nsh_esc($period['practice']) ?></span>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <details class="nsh-plan-method">
    <summary>NSH chọn các ưu tiên như thế nào?</summary>
    <p>NSH dùng ngày sinh dương lịch để tính năm cá nhân. Tháng cá nhân bằng năm cá nhân cộng với số thứ tự tháng dương lịch, rồi rút gọn về 1–9. Mỗi hàng ứng với phần của tháng nằm trong khoảng bạn chọn. Khi sang tháng 1, NSH tính lại năm cá nhân.</p>
    <p>Chủ đề ưu tiên theo tháng cá nhân. Cách thực hiện được chọn từ biểu đồ giao thoa âm–dương, ngày giấy tờ nếu có, và tên thường gọi. Nếu để trống tên thường gọi, NSH lấy từ cuối của họ tên. Bạn có thể dùng các gợi ý này để suy ngẫm và chọn việc phù hợp với mình.</p>
  </details>
  <a class="nsh-outline-button" href="#doi-ke-hoach">Đổi thời gian hoặc thông tin</a>
</section>
<?php else: ?>
<header class="nsh-plan-header">
  <h1>Kế hoạch ngắn hạn</h1>
  <p class="nsh-lead">Xem mình nên ưu tiên điều gì trong 1 hoặc 3 tháng tới, cùng các việc cụ thể để bắt đầu.</p>
</header>
<?php endif; ?>

<section id="doi-ke-hoach" class="nsh-calculator-card nsh-plan-recalculate" aria-label="Thông tin lập kế hoạch">
  <?php if ($plan): ?><h2>Đổi thời gian hoặc thông tin</h2><?php endif; ?>
  <?php if ($errors): ?>
    <div class="nsh-plan-error" role="alert">
      <strong>Kiểm tra lại thông tin</strong>
      <ul>
        <?php foreach ($errors as $error): ?><li><?= nsh_esc($error) ?></li><?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>
  <?php nsh_render_short_plan_form($values); ?>
</section>

<?php nsh_render_foot(false, 'tool-footer'); ?>
