<?php

const NSH_DATE_INPUT_MAX_LENGTH = 24;
const NSH_DATE_INPUT_PATTERN = '\s*(?:([0-9]{2})([0-9]{2})([0-9]{4})|([0-9]{1,2})[\/.\-]([0-9]{1,2})[\/.\-]([0-9]{4}))\s*';

/** Chuyển ngày nhập theo thứ tự ngày, tháng, năm sang dạng YYYY-MM-DD. */
function nsh_parse_date_input($value): ?string {
    if (!is_string($value) || strlen($value) > NSH_DATE_INPUT_MAX_LENGTH * 3
        || !preg_match('~\A' . NSH_DATE_INPUT_PATTERN . '\z~u', $value, $matches, PREG_UNMATCHED_AS_NULL)) {
        return null;
    }

    $day = (int)($matches[1] ?? $matches[4]);
    $month = (int)($matches[2] ?? $matches[5]);
    $year = (int)($matches[3] ?? $matches[6]);

    return checkdate($month, $day, $year) ? sprintf('%04d-%02d-%02d', $year, $month, $day) : null;
}
