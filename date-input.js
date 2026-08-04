(function () {
    'use strict';

    function formatDigits(value) {
        var digits = String(value || '').replace(/\D/g, '').slice(0, 8);

        if (digits.length <= 2) return digits;
        if (digits.length <= 4) return digits.slice(0, 2) + '/' + digits.slice(2);

        return digits.slice(0, 2) + '/' + digits.slice(2, 4) + '/' + digits.slice(4);
    }

    function normalizeDate(value) {
        var match = String(value || '').trim().match(/^(\d{1,2})[/.\-](\d{1,2})[/.\-](\d{4})$/);

        if (match) {
            return match[1].padStart(2, '0') + '/' + match[2].padStart(2, '0') + '/' + match[3];
        }

        return formatDigits(value);
    }

    function moveCaretToEnd(input) {
        if (typeof input.setSelectionRange !== 'function') return;
        var end = input.value.length;
        input.setSelectionRange(end, end);
    }

    function initializeDateInput(input) {
        input.value = normalizeDate(input.value);

        input.addEventListener('input', function () {
            input.value = formatDigits(input.value);
            moveCaretToEnd(input);
        });

        input.addEventListener('paste', function (event) {
            var clipboard = event.clipboardData;
            if (!clipboard) return;

            event.preventDefault();
            input.value = normalizeDate(clipboard.getData('text'));
            moveCaretToEnd(input);
        });
    }

    document.querySelectorAll('[data-date-input]').forEach(initializeDateInput);
})();
