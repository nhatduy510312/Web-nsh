(function () {
    'use strict';

    function dateParts(value) {
        const separated = value.match(/^(\d{1,2})[\/.\-](\d{1,2})[\/.\-](\d{4})$/);
        return separated || value.match(/^(\d{2})(\d{2})(\d{4})$/);
    }

    function updateDate(input, format) {
        const value = input.value.trim();
        const parts = dateParts(value);
        input.setCustomValidity('');
        if (!parts) return;

        const [, day, month, year] = parts;
        const y = Number(year);
        const m = Number(month);
        const d = Number(day);
        const leap = y % 4 === 0 && (y % 100 !== 0 || y % 400 === 0);
        const days = [31, leap ? 29 : 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];

        if (format || /^\d{8}$/.test(value) || /[.\-]/.test(value)) {
            input.value = [day.padStart(2, '0'), month.padStart(2, '0'), year].join('/');
        }
        if (y < 1 || m < 1 || m > 12 || d < 1 || d > days[m - 1]) {
            input.setCustomValidity('Ngày này không hợp lệ. Vui lòng kiểm tra lại ngày, tháng và năm.');
        }
    }

    for (const input of document.querySelectorAll('[data-date-input]')) {
        updateDate(input, true);
        input.addEventListener('input', () => updateDate(input, false));
        input.addEventListener('blur', () => updateDate(input, true));
        input.addEventListener('paste', (event) => {
            const value = event.clipboardData?.getData('text').trim();
            if (!value || !dateParts(value)) return;
            event.preventDefault();
            input.value = value;
            updateDate(input, true);
        });
    }
})();
