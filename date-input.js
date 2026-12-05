(function () {
    'use strict';

    for (const input of document.querySelectorAll('[data-date-input]')) {
        const format = new RegExp('^(?:' + input.pattern + ')$', 'u');
        let composing = false;

        function validateDate() {
            const match = format.exec(input.value);
            if (!match) {
                input.setCustomValidity('');
                return null;
            }

            const day = match[1] ?? match[4];
            const month = match[2] ?? match[5];
            const year = match[3] ?? match[6];
            const y = Number(year);
            const m = Number(month);
            const d = Number(day);
            const leap = y % 4 === 0 && (y % 100 !== 0 || y % 400 === 0);
            const monthDays = [31, leap ? 29 : 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
            const invalid = y < 1 || m < 1 || m > 12 || d < 1 || d > monthDays[m - 1];

            input.setCustomValidity(invalid ? 'Ngày này không hợp lệ. Vui lòng kiểm tra lại ngày, tháng và năm.' : '');
            return invalid ? null : [day.padStart(2, '0'), month.padStart(2, '0'), year].join('/');
        }

        function formatAfterBlur() {
            // Chờ trình duyệt hoàn tất đổi tiêu điểm và bộ gõ xác nhận nội dung.
            setTimeout(() => {
                if (composing || document.activeElement === input) return;

                const date = validateDate();
                if (date && input.value !== date) input.value = date;
            }, 0);
        }

        input.addEventListener('compositionstart', () => { composing = true; });
        input.addEventListener('compositionend', () => {
            composing = false;
            validateDate();
            if (document.activeElement !== input) formatAfterBlur();
        });
        input.addEventListener('input', (event) => {
            if (!composing && !event.isComposing) validateDate();
        });
        input.addEventListener('change', validateDate);
        input.addEventListener('blur', formatAfterBlur);
        validateDate();
    }
})();
