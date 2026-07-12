<?php
/*
|--------------------------------------------------------------------------
| Biểu đồ ngày sinh (Pythagoras Birth Chart)
|--------------------------------------------------------------------------
| Lưới 3x3 cố định vị trí:
|
|   3   6   9
|   2   5   8
|   1   4   7
|
| Số 0 không được tính. Mỗi số xuất hiện bao nhiêu lần trong ngày sinh
| (dương lịch, định dạng Y-m-d) thì điền vào ô tương ứng bấy nhiêu lần.
*/

function getBirthChartCounts($date){
    $digits = preg_replace('/[^0-9]/', '', $date);

    $counts = array_fill(1, 9, 0);

    foreach(str_split($digits) as $digit){
        $digit = (int)$digit;

        if($digit >= 1 && $digit <= 9){
            $counts[$digit]++;
        }
    }

    return $counts;
}

function getBirthChartPositions(){
    return [
        3 => ['col' => 0, 'row' => 0],
        6 => ['col' => 1, 'row' => 0],
        9 => ['col' => 2, 'row' => 0],
        2 => ['col' => 0, 'row' => 1],
        5 => ['col' => 1, 'row' => 1],
        8 => ['col' => 2, 'row' => 1],
        1 => ['col' => 0, 'row' => 2],
        4 => ['col' => 1, 'row' => 2],
        7 => ['col' => 2, 'row' => 2],
    ];
}

/*
|--------------------------------------------------------------------------
| 8 "mũi tên" (3 hàng ngang, 3 hàng dọc, 2 đường chéo) trong biểu đồ
|--------------------------------------------------------------------------
*/

function getBirthChartLines(){
    return [
        ['numbers' => [1, 2, 3], 'name' => 'Mũi tên Kế hoạch',         'meaning' => 'Khả năng tổ chức, sắp xếp công việc theo trình tự.'],
        ['numbers' => [4, 5, 6], 'name' => 'Mũi tên Ý chí',            'meaning' => 'Nghị lực, sự kiên định khi theo đuổi mục tiêu.'],
        ['numbers' => [7, 8, 9], 'name' => 'Mũi tên Hoạt động',        'meaning' => 'Năng lực hành động, khả năng bắt tay vào việc thực tế.'],
        ['numbers' => [1, 4, 7], 'name' => 'Mũi tên Thực tế',          'meaning' => 'Tính thực tế, sự vững vàng trong đời sống vật chất.'],
        ['numbers' => [2, 5, 8], 'name' => 'Mũi tên Cân bằng cảm xúc', 'meaning' => 'Khả năng làm chủ và điều tiết cảm xúc.'],
        ['numbers' => [3, 6, 9], 'name' => 'Mũi tên Trí tuệ',          'meaning' => 'Tư duy logic, khả năng suy luận, ghi nhớ.'],
        ['numbers' => [1, 5, 9], 'name' => 'Mũi tên Quyết tâm',        'meaning' => 'Ý chí kiên định, sự quyết đoán trước thử thách.'],
        ['numbers' => [3, 5, 7], 'name' => 'Mũi tên Nhạy bén tâm linh','meaning' => 'Trực giác nhạy bén, sự tinh tế trong cảm nhận.'],
    ];
}

function getBirthChartNumberMeaning($number){
    $meanings = [
        1 => 'Thể chất, cái tôi và dấu ấn cá nhân.',
        2 => 'Sự nhạy cảm, trực giác và lòng trắc ẩn.',
        3 => 'Kết nối thể chất - tinh thần - trí tuệ; khả năng biểu đạt.',
        4 => 'Trật tự, kỷ luật và khả năng tổ chức.',
        5 => 'Trung tâm của biểu đồ; sự diễn đạt và tình yêu thương.',
        6 => 'Óc sáng tạo, nhưng cũng dễ căng thẳng, lo âu.',
        7 => 'Tinh thần học hỏi, trải nghiệm và nghiên cứu thực tế.',
        8 => 'Sự độc lập, năng động và nhạy bén trong hành động.',
        9 => 'Hoài bão, lý tưởng sống và tinh thần trách nhiệm.',
    ];

    return $meanings[$number] ?? '';
}

/*
|--------------------------------------------------------------------------
| Tìm các mũi tên đã hoàn chỉnh (đủ cả 3 số) và mũi tên trống (thiếu cả 3 số)
|--------------------------------------------------------------------------
*/

function analyzeBirthChartLines($counts){
    $full = [];
    $empty = [];

    foreach(getBirthChartLines() as $line){
        $presentCount = 0;

        foreach($line['numbers'] as $number){
            if($counts[$number] > 0){
                $presentCount++;
            }
        }

        if($presentCount === 3){
            $full[] = $line;
        }elseif($presentCount === 0){
            $empty[] = $line;
        }
    }

    return ['full' => $full, 'empty' => $empty];
}

/*
|--------------------------------------------------------------------------
| Hàm tính label và font size cho 1 ô biểu đồ
|--------------------------------------------------------------------------
*/

function chartCellLabel($number, $count){
    return ['label' => str_repeat((string)$number, $count), 'len' => $count];
}

function chartFontSize($len, $small = false){
    if($small){
        return $len <= 1 ? 22 : ($len === 2 ? 17 : 13);
    }
    return $len <= 1 ? 30 : ($len === 2 ? 24 : 18);
}

/*
|--------------------------------------------------------------------------
| Vẽ biểu đồ ngày sinh dạng SVG
|--------------------------------------------------------------------------
*/

function renderChartFromCounts($counts, $showArrows = false, $extraClass = ''){
    $positions = getBirthChartPositions();

    $cell = 100;
    $size = $cell * 3;

    $cls = trim('birth-chart-svg ' . $extraClass);
    $svg = '<svg viewBox="0 0 '.$size.' '.$size.'" xmlns="http://www.w3.org/2000/svg" class="'.$cls.'">';

    for($row = 0; $row < 3; $row++){
        for($col = 0; $col < 3; $col++){
            $x = $col * $cell;
            $y = $row * $cell;
            $svg .= '<rect x="'.$x.'" y="'.$y.'" width="'.$cell.'" height="'.$cell.'" class="chart-cell" />';
        }
    }

    // Vẽ mũi tên (chỉ khi được yêu cầu)
    if($showArrows){
        $analysis = analyzeBirthChartLines($counts);
        $colors = ['#e74c3c', '#2980b9', '#27ae60', '#f39c12', '#8e44ad', '#16a085', '#d35400', '#7f8c8d'];
        $colorIndex = 0;

        foreach($analysis['full'] as $line){
            $color = $colors[$colorIndex % count($colors)];
            $colorIndex++;

            $points = [];
            foreach($line['numbers'] as $number){
                $pos = $positions[$number];
                $points[] = ($pos['col'] * $cell + $cell / 2).','.($pos['row'] * $cell + $cell / 2);
            }
            $svg .= '<polyline points="'.implode(' ', $points).'" fill="none" stroke="'.$color.'" stroke-width="4" stroke-linecap="round" opacity="0.55" />';
        }
    }

    foreach($positions as $number => $pos){
        $cx = $pos['col'] * $cell + $cell / 2;
        $cy = $pos['row'] * $cell + $cell / 2;
        $count = $counts[$number];

        if($count === 0){
            // Ô trống — không hiện gì
        }else{
            $info = chartCellLabel($number, $count);
            $fontSize = chartFontSize($info['len']);
            $svg .= '<text x="'.$cx.'" y="'.($cy + 8).'" text-anchor="middle" font-size="'.$fontSize.'" class="chart-number-active">'.htmlspecialchars($info['label']).'</text>';
        }
    }

    $svg .= '</svg>';

    return $svg;
}

// Biểu đồ ngày sinh. Mặc định KHÔNG vẽ mũi tên.
function renderBirthChartSvg($counts, $showArrows = false){
    return renderChartFromCounts($counts, $showArrows);
}

/*
|--------------------------------------------------------------------------
| Vẽ biểu đồ giao thoa
|
| Lấy số lượng chữ số LỚN NHẤT trong mỗi ô từ các ngày sinh.
| Ô nào không có số trong bất kỳ ngày sinh nào → không hiển thị.
| $doc_counts truyền vào khi ngày giấy tờ khác ngày dương.
|--------------------------------------------------------------------------
*/

function getIntersectionCounts($solar_counts, $lunar_counts, $doc_counts = null){
    $max_counts = [];
    for($n = 1; $n <= 9; $n++){
        $m = max($solar_counts[$n], $lunar_counts[$n]);
        if($doc_counts !== null){
            $m = max($m, $doc_counts[$n]);
        }
        $max_counts[$n] = $m;
    }
    return $max_counts;
}

function renderIntersectionChartSvg($solar_counts, $lunar_counts, $doc_counts = null){
    $counts = getIntersectionCounts($solar_counts, $lunar_counts, $doc_counts);
    return renderChartFromCounts($counts, false, 'intersection-chart-svg');
}

/*
|--------------------------------------------------------------------------
| Quy đổi chữ cái trong tên thành số (Pythagoras: A=1..I=9, J=1..R=9, S=1..Z=8)
| Có xử lý bỏ dấu tiếng Việt và đ → d trước khi quy đổi.
|--------------------------------------------------------------------------
*/

function nshAsciiUpper($str){
    $map = [
        'à'=>'A','À'=>'A','á'=>'A','Á'=>'A','ả'=>'A','Ả'=>'A','ã'=>'A','Ã'=>'A','ạ'=>'A','Ạ'=>'A',
        'ă'=>'A','Ă'=>'A','ằ'=>'A','Ằ'=>'A','ắ'=>'A','Ắ'=>'A','ẳ'=>'A','Ẳ'=>'A','ẵ'=>'A','Ẵ'=>'A','ặ'=>'A','Ặ'=>'A',
        'â'=>'A','Â'=>'A','ầ'=>'A','Ầ'=>'A','ấ'=>'A','Ấ'=>'A','ẩ'=>'A','Ẩ'=>'A','ẫ'=>'A','Ẫ'=>'A','ậ'=>'A','Ậ'=>'A',
        'è'=>'E','È'=>'E','é'=>'E','É'=>'E','ẻ'=>'E','Ẻ'=>'E','ẽ'=>'E','Ẽ'=>'E','ẹ'=>'E','Ẹ'=>'E',
        'ê'=>'E','Ê'=>'E','ề'=>'E','Ề'=>'E','ế'=>'E','Ế'=>'E','ể'=>'E','Ể'=>'E','ễ'=>'E','Ễ'=>'E','ệ'=>'E','Ệ'=>'E',
        'ì'=>'I','Ì'=>'I','í'=>'I','Í'=>'I','ỉ'=>'I','Ỉ'=>'I','ĩ'=>'I','Ĩ'=>'I','ị'=>'I','Ị'=>'I',
        'ò'=>'O','Ò'=>'O','ó'=>'O','Ó'=>'O','ỏ'=>'O','Ỏ'=>'O','õ'=>'O','Õ'=>'O','ọ'=>'O','Ọ'=>'O',
        'ô'=>'O','Ô'=>'O','ồ'=>'O','Ồ'=>'O','ố'=>'O','Ố'=>'O','ổ'=>'O','Ổ'=>'O','ỗ'=>'O','Ỗ'=>'O','ộ'=>'O','Ộ'=>'O',
        'ơ'=>'O','Ơ'=>'O','ờ'=>'O','Ờ'=>'O','ớ'=>'O','Ớ'=>'O','ở'=>'O','Ở'=>'O','ỡ'=>'O','Ỡ'=>'O','ợ'=>'O','Ợ'=>'O',
        'ù'=>'U','Ù'=>'U','ú'=>'U','Ú'=>'U','ủ'=>'U','Ủ'=>'U','ũ'=>'U','Ũ'=>'U','ụ'=>'U','Ụ'=>'U',
        'ư'=>'U','Ư'=>'U','ừ'=>'U','Ừ'=>'U','ứ'=>'U','Ứ'=>'U','ử'=>'U','Ử'=>'U','ữ'=>'U','Ữ'=>'U','ự'=>'U','Ự'=>'U',
        'ỳ'=>'Y','Ỳ'=>'Y','ý'=>'Y','Ý'=>'Y','ỷ'=>'Y','Ỷ'=>'Y','ỹ'=>'Y','Ỹ'=>'Y','ỵ'=>'Y','Ỵ'=>'Y',
        'đ'=>'D','Đ'=>'D',
    ];
    $str = strtr($str, $map);   // bỏ dấu tiếng Việt -> chữ cái cơ bản (hoa)
    return strtoupper($str);    // strtoupper chỉ tác động ký tự ASCII a-z
}

// Lấy "tên gọi" = chữ cuối cùng trong họ tên (vd: "Ngô Kiều My" -> "My").
function nshGivenName($fullName){
    $parts = preg_split('/\s+/', trim((string)$fullName));
    $parts = array_values(array_filter($parts, function($p){ return $p !== ''; }));
    return $parts ? end($parts) : '';
}

function getNameCounts($name){
    $counts = array_fill(1, 9, 0);
    $s = nshAsciiUpper((string)$name);
    foreach(str_split($s) as $ch){
        if($ch >= 'A' && $ch <= 'Z'){
            $val = ((ord($ch) - 65) % 9) + 1;   // A->1 ... I->9, J->1 ...
            $counts[$val]++;
        }
    }
    return $counts;
}

// Tổng giá trị nguyên âm và phụ âm trong tên (nguyên âm: A,E,I,O,U,Y).
// Trả về ['vowel'=>, 'consonant'=>, 'total'=>].
function nshNameSums($name){
    $vowels = ['A','E','I','O','U','Y'];
    $v = 0; $c = 0;
    $s = nshAsciiUpper((string)$name);
    foreach(str_split($s) as $ch){
        if($ch >= 'A' && $ch <= 'Z'){
            $val = ((ord($ch) - 65) % 9) + 1;
            if(in_array($ch, $vowels)) $v += $val; else $c += $val;
        }
    }
    return ['vowel' => $v, 'consonant' => $c, 'total' => $v + $c];
}

// Tổng tất cả chữ số trong biểu đồ = Σ (giá trị ô × số lần xuất hiện)
function sumChartDigits($counts){
    $sum = 0;
    for($n = 1; $n <= 9; $n++){
        $sum += $n * $counts[$n];
    }
    return $sum;
}

/*
|--------------------------------------------------------------------------
| Biểu đồ ngày sinh hoàn chỉnh = biểu đồ giao thoa + chữ cái trong tên
| - Số từ biểu đồ giao thoa: màu thường. Số từ tên: màu ĐỎ.
| - Mỗi ô có lớp phủ bấm được (data-digit, data-count) để hiện popup ý nghĩa.
|--------------------------------------------------------------------------
*/

function renderCompleteChartSvg($base_counts, $name_counts, $showArrows = true){
    $positions = getBirthChartPositions();

    $total = [];
    for($n = 1; $n <= 9; $n++){
        $total[$n] = $base_counts[$n] + $name_counts[$n];
    }

    $cell = 100;
    $size = $cell * 3;

    $svg = '<svg viewBox="0 0 '.$size.' '.$size.'" xmlns="http://www.w3.org/2000/svg" class="birth-chart-svg complete-chart-svg">';

    for($row = 0; $row < 3; $row++){
        for($col = 0; $col < 3; $col++){
            $svg .= '<rect x="'.($col*$cell).'" y="'.($row*$cell).'" width="'.$cell.'" height="'.$cell.'" class="chart-cell" />';
        }
    }

    if($showArrows){
        $analysis = analyzeBirthChartLines($total);
        $colors = ['#e74c3c', '#2980b9', '#27ae60', '#f39c12', '#8e44ad', '#16a085', '#d35400', '#7f8c8d'];
        $ci = 0;
        foreach($analysis['full'] as $line){
            $color = $colors[$ci % count($colors)]; $ci++;
            $points = [];
            foreach($line['numbers'] as $number){
                $pos = $positions[$number];
                $points[] = ($pos['col']*$cell + $cell/2).','.($pos['row']*$cell + $cell/2);
            }
            $svg .= '<polyline points="'.implode(' ', $points).'" fill="none" stroke="'.$color.'" stroke-width="4" stroke-linecap="round" opacity="0.45" />';
        }
    }

    foreach($positions as $number => $pos){
        $cx = $pos['col'] * $cell + $cell / 2;
        $cy = $pos['row'] * $cell + $cell / 2;
        $b   = $base_counts[$number];
        $nm  = $name_counts[$number];
        $tot = $b + $nm;
        if($tot === 0) continue;

        $len = $tot;
        $fontSize = $len <= 1 ? 30 : ($len == 2 ? 24 : ($len <= 4 ? 18 : ($len <= 6 ? 14 : 11)));

        $txt  = '<text x="'.$cx.'" y="'.($cy + 8).'" text-anchor="middle" font-size="'.$fontSize.'">';
        if($b > 0){
            $txt .= '<tspan class="chart-number-active">'.str_repeat((string)$number, $b).'</tspan>';
        }
        if($nm > 0){
            $txt .= '<tspan fill="#e53935" font-weight="700">'.str_repeat((string)$number, $nm).'</tspan>';
        }
        $txt .= '</text>';
        $svg .= $txt;

        // Lớp phủ bấm được để hiện popup ý nghĩa
        $x = $pos['col'] * $cell;
        $y = $pos['row'] * $cell;
        $svg .= '<rect x="'.$x.'" y="'.$y.'" width="'.$cell.'" height="'.$cell.'" fill="transparent" pointer-events="all" class="nsh-cell" data-digit="'.$number.'" data-count="'.$tot.'" style="cursor:pointer" />';
    }

    $svg .= '</svg>';
    return $svg;
}