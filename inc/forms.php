<?php
function nsh_date_field($id, $name, $label, $required = true, $autocomplete = 'off', $hint = '') { ?>
  <div class="nsh-field">
    <label for="<?= nsh_esc($id) ?>"><?= nsh_esc($label) ?><?php if (!$required): ?> <small>Không bắt buộc</small><?php endif; ?></label>
    <input type="text" id="<?= nsh_esc($id) ?>" name="<?= nsh_esc($name) ?>"
           placeholder="dd/mm/yyyy" inputmode="numeric" autocomplete="<?= nsh_esc($autocomplete) ?>"
           maxlength="10" data-date-input pattern="\d{1,2}/\d{1,2}/\d{4}"
           title="Nhập ngày/tháng/năm, ví dụ 09/01/1991"<?= $required ? ' required' : '' ?><?= $hint !== '' ? ' aria-describedby="' . nsh_esc($hint) . '"' : '' ?>>
  </div>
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
