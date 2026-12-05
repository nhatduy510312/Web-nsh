<?php
function nsh_date_field($id, $name, $label, $required = true, $autocomplete = 'off', $hint = '', $value = '') { ?>
  <div class="nsh-field">
    <label for="<?= nsh_esc($id) ?>"><?= nsh_esc($label) ?><?php if (!$required): ?> <small>Không bắt buộc</small><?php endif; ?></label>
    <input type="text" id="<?= nsh_esc($id) ?>" name="<?= nsh_esc($name) ?>"
           value="<?= nsh_esc($value) ?>" placeholder="dd/mm/yyyy" inputmode="numeric" autocomplete="<?= nsh_esc($autocomplete) ?>"
           maxlength="10" data-date-input pattern="\d{1,2}/\d{1,2}/\d{4}"
           title="Nhập ngày/tháng/năm, ví dụ 09/01/1991"<?= $required ? ' required' : '' ?><?= $hint !== '' ? ' aria-describedby="' . nsh_esc($hint) . '"' : '' ?>>
  </div>
<?php }

function nsh_personal_fields(string $prefix = '', array $values = []) {
    $hint = $prefix . 'solar-date-hint';
    ?>
  <div class="nsh-field">
    <label for="<?= nsh_esc($prefix . 'full-name') ?>">Họ và tên</label>
    <input id="<?= nsh_esc($prefix . 'full-name') ?>" type="text" name="full_name" value="<?= nsh_esc($values['full_name'] ?? '') ?>"
           placeholder="Ví dụ Nguyễn Văn An" autocomplete="name" maxlength="100" enterkeyhint="next" required>
  </div>
  <?php nsh_date_field($prefix . 'solar-birth', 'solar_birth', 'Ngày sinh dương lịch', true, 'bday', $hint, $values['solar_birth'] ?? ''); ?>
  <p class="nsh-form-hint nsh-field-wide" id="<?= nsh_esc($hint) ?>">Nhập ngày, tháng, năm theo thứ tự. Ví dụ 09/01/1991.</p>
  <div class="nsh-field">
    <label for="<?= nsh_esc($prefix . 'nickname') ?>">Tên thường gọi <small>Không bắt buộc</small></label>
    <input id="<?= nsh_esc($prefix . 'nickname') ?>" type="text" name="nickname" value="<?= nsh_esc($values['nickname'] ?? '') ?>"
           placeholder="Ví dụ tên ở nhà" autocomplete="nickname" maxlength="100">
  </div>
  <?php nsh_date_field($prefix . 'document-birth', 'document_birth', 'Ngày sinh trên giấy tờ', false, 'off', '', $values['document_birth'] ?? ''); ?>
<?php }

function nsh_render_short_plan_form(array $values = []) { ?>
  <form action="/ke-hoach-ngan-han.php" method="post" data-nsh-event="short_plan_started">
    <div class="nsh-form-grid">
      <?php nsh_personal_fields('plan-', $values); ?>
      <div class="nsh-field nsh-field-wide">
        <label for="plan-months">Khoảng thời gian</label>
        <select id="plan-months" name="months">
          <option value="1">1 tháng tới</option>
          <option value="3"<?= ($values['months'] ?? '') === '3' ? ' selected' : '' ?>>3 tháng tới</option>
        </select>
      </div>
    </div>
    <button class="nsh-button nsh-form-submit" type="submit">Xem kế hoạch</button>
  </form>
<?php }

function nsh_render_name_form() { ?>
  <form action="/goi-y-ten-calculate.php" method="post" data-nsh-event="name_suggestion_started">
    <div class="nsh-form-grid">
      <?php nsh_date_field('naming-birth', 'solar_birth', 'Ngày sinh dương lịch', true, 'bday'); ?>
      <div class="nsh-field">
        <label for="gender">Giới tính</label>
        <select id="gender" name="gender">
          <option value="female">Nữ</option>
          <option value="male">Nam</option>
        </select>
      </div>
    </div>
    <button class="nsh-button nsh-form-submit" type="submit">Xem gợi ý</button>
  </form>
<?php }
