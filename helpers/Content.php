<?php
/*
|--------------------------------------------------------------------------
| Nội dung diễn giải nhân số học
|--------------------------------------------------------------------------
| Dữ liệu được sinh tự động từ tài liệu Notion và lưu ở nsh_content.json.
| File này nạp dữ liệu và cung cấp các hàm truy xuất dùng chung cho cả
| trang tài liệu (tailieu.php) lẫn trang kết quả (calculate.php).
*/

function nshContent(){
    static $data = null;
    if($data === null){
        $json = @file_get_contents(__DIR__ . '/nsh_content.json');
        $data = $json ? json_decode($json, true) : [];
        if(!is_array($data)) $data = [];
    }
    return $data;
}

/* Diễn giải số chủ đạo. Trả về ['title'=>, 'html'=>] hoặc null. */
function nshCscd($num){
    $d = nshContent();
    return $d['cscd'][(string)$num] ?? null;
}

/* Diễn giải mũi tên đầy đủ theo chữ ký "a-b-c". */
function nshArrowFull($sig){
    $d = nshContent();
    return $d['arrow_full'][$sig] ?? null;
}

/* Diễn giải mũi tên trống theo chữ ký "a-b-c". */
function nshArrowEmpty($sig){
    $d = nshContent();
    return $d['arrow_empty'][$sig] ?? null;
}

/* Diễn giải đỉnh cao theo số. */
function nshPinnacle($num){
    $d = nshContent();
    return $d['pinnacle'][(string)$num] ?? null;
}

/* Toàn bộ 14 mục lớn cho trang tài liệu. */
function nshSections(){
    $d = nshContent();
    return $d['sections'] ?? [];
}

/*
 Ý nghĩa một bộ số trong biểu đồ (vd số 1 xuất hiện 3 lần -> "BA SỐ 111").
 Nếu không có đúng số lần, lùi về số lần lớn nhất ≤ $count đang có.
 Trả về ['title'=>, 'html'=>] hoặc null.
*/
function nshBdns($digit, $count){
    $d = nshContent();
    $entries = $d['bdns'][(string)$digit] ?? null;
    if(!$entries) return null;

    if(isset($entries[(string)$count])) return $entries[(string)$count];

    // Lùi về số lần gần nhất nhỏ hơn (vd 5 lần -> dùng mục 4 lần nếu có)
    $best = null; $bestC = 0;
    foreach($entries as $c => $info){
        $c = (int)$c;
        if($c <= $count && $c > $bestC){ $bestC = $c; $best = $info; }
    }
    return $best;
}

/* Ý nghĩa con số ngày sinh (CSNS). */
function nshCsns($num){
    $d = nshContent();
    return $d['csns'][(string)$num] ?? null;
}

/* Ý nghĩa con số linh hồn (cộng nguyên âm). */
function nshSoul($num){
    $d = nshContent();
    return $d['soul'][(string)$num] ?? null;
}

/* Ý nghĩa con số biểu đạt (cộng phụ âm). */
function nshExpression($num){
    $d = nshContent();
    return $d['expression'][(string)$num] ?? null;
}

/* Hoạt động "nhổ bớt" khi một con số bị dư trong biểu đồ. */
function nshReduceExcess($digit){
    $d = nshContent();
    return $d['balance_reduce'][(string)$digit] ?? null;
}

/* Hoạt động "điền số ảo" khi một con số còn thiếu trong biểu đồ. */
function nshFillMissing($digit){
    $d = nshContent();
    return $d['balance_fill'][(string)$digit] ?? null;
}

/* Ý nghĩa con số năm cá nhân (1-9). */
function nshPersonalYear($num){
    $d = nshContent();
    return $d['personal_year'][(string)$num] ?? null;
}