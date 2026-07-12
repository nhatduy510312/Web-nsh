<?php
/*
|--------------------------------------------------------------------------
| Gợi ý đặt tên từ ngày sinh
|--------------------------------------------------------------------------
| Dựa trên biểu đồ giao thoa (ngày sinh dương lịch + âm lịch), xác định
| các con số còn thiếu để tên gọi bổ sung vào, theo tiêu chuẩn:
|
|   Số 1: cần đủ 2 lần
|   Số 2: Nữ cần đủ 1 lần, Nam cần đủ 2 lần
|   Số 3: cần 1 hoặc 2 lần (tối thiểu 1, tối đa 2)
|   Số 4-9: mỗi số cần đủ 1 lần
|
| Chữ cái gợi ý quy đổi theo đúng bảng Pythagoras đang dùng trong
| getNameCounts() (helpers/BirthChart.php): A=1..I=9, J=1..R=9, S=1..Z=8.
| Chỉ liệt kê các chữ cái tiếng Việt thường dùng trong tên (không gồm
| F, J, W, Z vì hiếm dùng trong tên người Việt).
|--------------------------------------------------------------------------
*/

// Giới hạn trên (cap) cho số 3
define('NSH_NAME_DIGIT3_CAP', 2);
define('NSH_NAME_DIGIT3_MIN', 1);

// Số lần tối thiểu cần có ở mỗi con số (số 3 tối thiểu 1, xử lý cap riêng bên dưới)
function nshNameTargetCounts($gender){
    return [
        1 => 2,
        2 => ($gender === 'male') ? 2 : 1,
        3 => NSH_NAME_DIGIT3_MIN,
        4 => 1,
        5 => 1,
        6 => 1,
        7 => 1,
        8 => 1,
        9 => 1,
    ];
}

// Các số còn thiếu so với mục tiêu tối thiểu — trả về [digit => số lần còn thiếu]
function nshNameMissingDigits($intersection_counts, $gender){
    $target  = nshNameTargetCounts($gender);
    $missing = [];
    foreach($target as $n => $need){
        $have  = $intersection_counts[$n] ?? 0;
        $short = $need - $have;
        if($short > 0){
            $missing[$n] = $short;
        }
    }
    return $missing;
}

// Trạng thái riêng của số 3 (tối thiểu 1, tối đa 2 — báo khi VƯỢT giới hạn trên)
function nshNameDigit3Status($intersection_counts){
    $have = $intersection_counts[3] ?? 0;
    return [
        'have' => $have,
        'min'  => NSH_NAME_DIGIT3_MIN,
        'cap'  => NSH_NAME_DIGIT3_CAP,
        'over' => $have > NSH_NAME_DIGIT3_CAP,
        'room' => max(0, NSH_NAME_DIGIT3_CAP - $have),
    ];
}

// Bảng chữ cái tiếng Việt (không dấu + biến thể có dấu) ứng với từng con số
// Bảng đầy đủ theo chuẩn Pythagoras: A=1..I=9, J=1..R=9, S=1..Z=8
function nshDigitLetterSuggestions($digit){
    $table = [
        1 => ['base' => ['A', 'J', 'S'],      'accented' => ['Ă', 'Â']],
        2 => ['base' => ['B', 'K', 'T'],      'accented' => []],
        3 => ['base' => ['C', 'L', 'U'],      'accented' => ['Ư']],
        4 => ['base' => ['D', 'M', 'V'],      'accented' => ['Đ']],
        5 => ['base' => ['E', 'N', 'W'],      'accented' => ['Ê']],
        6 => ['base' => ['F', 'O', 'X'],      'accented' => ['Ô', 'Ơ']],
        7 => ['base' => ['G', 'P', 'Y'],      'accented' => []],
        8 => ['base' => ['H', 'Q', 'Z'],      'accented' => []],
        9 => ['base' => ['I', 'R'],           'accented' => []],
    ];
    return $table[$digit] ?? ['base' => [], 'accented' => []];
}