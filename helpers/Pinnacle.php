<?php
/*
|--------------------------------------------------------------------------
| Biểu đồ đỉnh cao cuộc đời (Pinnacle Chart)
|--------------------------------------------------------------------------
| 4 đỉnh cao, mỗi đỉnh ứng với một giai đoạn trong cuộc đời.
|
| Cách tính:
|   Đỉnh 1 = Tháng + Ngày  (rút gọn, riêng 10/11 rút gọn tiếp về 1 chữ số)
|   Đỉnh 2 = Ngày   + Năm  (rút gọn, riêng 10/11 rút gọn tiếp về 1 chữ số)
|   Đỉnh 3 = Đỉnh 1 + Đỉnh 2 (rút gọn, GIỮ NGUYÊN 10, 11, 22, 33)
|   Đỉnh 4 = Tháng  + Năm  (rút gọn, GIỮ NGUYÊN 10, 11, 22, 33)
|
| Tuổi chuyển giao (hiển thị trên pyramid):
|   Mốc 1 = 36 − số chủ đạo (đơn)
|   Mốc 2 = Mốc 1 + 9
|   Mốc 3 = Mốc 2 + 9
|   Mốc 4 = Mốc 3 + 9
*/

function reducePinnacle($n){
    while(true){
        if(in_array($n, [11, 22, 33])){
            return $n;
        }
        if($n >= 1 && $n <= 9){
            return $n;
        }
        $s = 0;
        foreach(str_split((string)$n) as $d){
            $s += (int)$d;
        }
        $n = $s;
    }
}

// Rút gọn dành riêng cho Đỉnh 3, Đỉnh 4: giữ nguyên 10, 11, 22, 33 (không rút gọn tiếp)
function reducePinnacleTopTier($n){
    while(true){
        if(in_array($n, [10, 11, 22, 33])){
            return $n;
        }
        if($n >= 1 && $n <= 9){
            return $n;
        }
        $s = 0;
        foreach(str_split((string)$n) as $d){
            $s += (int)$d;
        }
        $n = $s;
    }
}

function calculatePinnacles($date, $life_path){
    $parts = explode('-', $date);
    $year  = (int)$parts[0];
    $month = (int)$parts[1];
    $day   = (int)$parts[2];

    $rm = reducePinnacle($month);
    $rd = reducePinnacle($day);

    $year_sum = 0;
    foreach(str_split((string)$year) as $d){
        $year_sum += (int)$d;
    }
    $ry = reducePinnacle($year_sum);

    $p1 = reducePinnacle($rm + $rd);
    $p2 = reducePinnacle($rd + $ry);

    // Tầng 2: nếu Đỉnh 1 / Đỉnh 2 ra 10 hoặc 11 thì rút gọn tiếp về 1 chữ số
    $reduceTier2 = function($n){
        if($n === 10 || $n === 11){
            $s = 0;
            foreach(str_split((string)$n) as $d){ $s += (int)$d; }
            return $s;   // 10 -> 1, 11 -> 2
        }
        return $n;
    };
    $p1 = $reduceTier2($p1);
    $p2 = $reduceTier2($p2);

    // Tầng 3, 4: giữ nguyên 10 và 11 (không rút gọn tiếp), chỉ rút gọn các số > 22... về đúng dạng chuẩn
    $p3 = reducePinnacleTopTier($p1 + $p2);
    $p4 = reducePinnacleTopTier($rm + $ry);

    // Rút số chủ đạo về chữ số đơn để tính tuổi
    $lp = $life_path;
    if(in_array($lp, [11, 22, 33, 44])){
        $s = 0;
        foreach(str_split((string)$lp) as $d){
            $s += (int)$d;
        }
        $lp = $s;
    }

    $age1 = 36 - $lp;
    $age2 = $age1 + 9;
    $age3 = $age2 + 9;
    $age4 = $age3 + 9;

    $periods = [
        ['from' => 0,        'to' => $age1, 'label' => '0 – '.$age1.' tuổi'],
        ['from' => $age1+1,  'to' => $age2, 'label' => ($age1+1).' – '.$age2.' tuổi'],
        ['from' => $age2+1,  'to' => $age3, 'label' => ($age2+1).' – '.$age3.' tuổi'],
        ['from' => $age3+1,  'to' => null,  'label' => ($age3+1).' tuổi trở đi'],
    ];

    return [
        'pinnacles'  => [$p1, $p2, $p3, $p4],
        'periods'    => $periods,
        'birth_year' => $year,
        'month_raw'  => $month,
        'day_raw'    => $day,
        'month_r'    => $rm,
        'day_r'      => $rd,
        'year_r'     => $ry,
        'ages'       => [$age1, $age2, $age3, $age4],
    ];
}

/*
|--------------------------------------------------------------------------
| Ý nghĩa từng số đỉnh cao
|--------------------------------------------------------------------------
*/

function getPinnacleMeaning($number){
    $meanings = [
        1  => 'Giai đoạn tự lập và xây dựng bản sắc cá nhân. Đây là thời điểm bạn học cách đứng vững trên đôi chân mình, đưa ra quyết định độc lập và mở đầu những hành trình mới.',
        2  => 'Giai đoạn hợp tác, lắng nghe và xây dựng các mối quan hệ. Bạn học cách kiên nhẫn, ngoại giao và hỗ trợ người khác; sự thành công đến từ cộng tác chứ không phải cạnh tranh.',
        3  => 'Giai đoạn sáng tạo và biểu đạt bản thân. Các tài năng nghệ thuật, khả năng giao tiếp và sự vui tươi được phát huy. Đây là thời kỳ tươi sáng và nhiều cảm hứng.',
        4  => 'Giai đoạn xây dựng nền tảng vững chắc. Bạn làm việc chăm chỉ, có kỷ luật và đặt những viên gạch đầu tiên cho tương lai. Sự ổn định và bền vững là ưu tiên hàng đầu.',
        5  => 'Giai đoạn thay đổi và tự do. Cuộc sống mang đến nhiều biến động, cơ hội khám phá và trải nghiệm mới. Hãy thích nghi linh hoạt thay vì kháng cự sự thay đổi.',
        6  => 'Giai đoạn của gia đình, trách nhiệm và tình yêu thương. Bạn được kêu gọi cống hiến, chăm sóc và tạo dựng sự hài hòa trong các mối quan hệ gần gũi.',
        7  => 'Giai đoạn chiêm nghiệm, học hỏi và phát triển nội tâm. Bạn tìm kiếm sự thật, đào sâu chuyên môn và phát triển trí tuệ hoặc tâm linh.',
        8  => 'Giai đoạn thành công vật chất và quyền lực. Năng lực lãnh đạo và tài năng kinh doanh được thể hiện rõ. Đây là giai đoạn thu hoạch xứng đáng với những nỗ lực đã bỏ ra.',
        9  => 'Giai đoạn hoàn thành và cống hiến cho cộng đồng. Bạn học cách buông bỏ, vươn đến tầm nhìn rộng lớn hơn và phục vụ lợi ích chung.',
        10 => 'Giai đoạn khởi đầu mới mang dấu ấn của sự trọn vẹn từ chu kỳ trước. Mang năng lượng của số 1 (tự lập, tiên phong) nhưng được nâng đỡ bởi nền tảng đã tích lũy, tạo điều kiện cho những bước tiến vững chắc và độc lập hơn.',
        11 => 'Giai đoạn giác ngộ và truyền cảm hứng. Trực giác cực kỳ nhạy bén; bạn có sứ mệnh truyền ánh sáng và tư tưởng cao cả đến xã hội. Đây là đỉnh cao đòi hỏi sự trưởng thành tinh thần lớn.',
        22 => 'Giai đoạn xây dựng những công trình vĩ đại, để lại dấu ấn bền vững cho nhiều thế hệ. Tiềm năng phi thường cần được hiện thực hóa bằng kỷ luật và tầm nhìn chiến lược.',
        33 => 'Giai đoạn phục vụ cao cả và yêu thương vô điều kiện. Bạn được kêu gọi chữa lành, giảng dạy và nâng đỡ người khác ở tầng mức sâu sắc nhất.',
    ];
    return $meanings[$number] ?? '';
}

/*
|--------------------------------------------------------------------------
| Vẽ biểu đồ đỉnh cao dạng kim tự tháp SVG
|
| Cấu trúc:
|   Tầng 4 (đỉnh): Đỉnh 4
|   Tầng 3:        Đỉnh 3
|   Tầng 2:        Đỉnh 1 (trái)   Đỉnh 2 (phải)
|   Tầng 1 (đáy):  Tháng   Ngày   Năm
|--------------------------------------------------------------------------
*/

function renderPinnacleChartSvg($data){
    $pinnacles  = $data['pinnacles'];
    $birth_year = $data['birth_year'];
    $month_raw  = $data['month_raw'];
    $day_raw    = $data['day_raw'];
    $rm         = $data['month_r'];
    $rd         = $data['day_r'];
    $ry         = $data['year_r'];
    $ages       = $data['ages'];

    // Tọa độ tâm (cx, cy) và bán kính từng node
    // Khoảng cách dọc được nới rộng để nhãn tuổi/năm (2 dòng) nằm gọn dưới mỗi vòng tròn
    $nodes = [
        'month' => [95,  380, 27],
        'day'   => [290, 380, 27],
        'year'  => [485, 380, 27],
        'p1'    => [192, 285, 31],
        'p2'    => [388, 285, 31],
        'p3'    => [290, 178, 33],
        'p4'    => [290, 70,  35],
    ];

    // Màu sắc
    $lc = '#3949ab';   // màu đường nối
    $bf = '#e8eaf6';   $bs = '#3949ab';   $bt = '#1a237e';  // đáy
    $pf = '#f3e5f5';   $ps = '#7b1fa2';   $pt = '#4a148c';  // đỉnh cao

    // Font size trong circle tùy số chữ số và bán kính
    $circleFs = function($num, $r){
        return strlen((string)$num) <= 1 ? (int)($r * 0.70) : (int)($r * 0.50);
    };

    $svg  = '<svg viewBox="0 0 580 450" xmlns="http://www.w3.org/2000/svg"';
    $svg .= ' font-family="\'Segoe UI\',Arial,sans-serif" class="pinnacle-chart-svg">';

    // Nhãn tầng bên trái
    $tang = [
        ['Tầng 4', $nodes['p4'][1]],
        ['Tầng 3', $nodes['p3'][1]],
        ['Tầng 2', $nodes['p1'][1]],
        ['Tầng 1', $nodes['month'][1]],
    ];
    foreach($tang as $t){
        $svg .= '<text x="14" y="'.($t[1]+5).'" font-size="11" fill="#bbb">'.$t[0].'</text>';
    }

    // Đường nối (vẽ trước circles)
    // Đỉnh 4 = Tháng + Năm → nối thẳng từ node Tháng và Năm ở tầng 1
    $lines = [
        ['month','p1'], ['day','p1'], ['day','p2'], ['year','p2'],
        ['p1','p3'],    ['p2','p3'],
        ['month','p4'], ['year','p4'],
    ];
    foreach($lines as $l){
        $a = $nodes[$l[0]]; $b = $nodes[$l[1]];
        $svg .= '<line x1="'.$a[0].'" y1="'.$a[1].'" x2="'.$b[0].'" y2="'.$b[1].'"';
        $svg .= ' stroke="'.$lc.'" stroke-width="2"/>';
    }

    // Nodes đáy (Tháng / Ngày / Năm)
    $base = [
        ['month', $rm, sprintf('Tháng %02d', $month_raw)],
        ['day',   $rd, sprintf('Ngày %02d',  $day_raw)],
        ['year',  $ry, (string)$birth_year],
    ];
    foreach($base as $b){
        $n   = $nodes[$b[0]];
        $num = $b[1];
        $lbl = $b[2];
        $fs  = $circleFs($num, $n[2]);
        $svg .= '<circle cx="'.$n[0].'" cy="'.$n[1].'" r="'.$n[2].'"';
        $svg .= ' fill="'.$bf.'" stroke="'.$bs.'" stroke-width="2"/>';
        $svg .= '<text x="'.$n[0].'" y="'.($n[1] + (int)($fs*0.38)).'" text-anchor="middle"';
        $svg .= ' font-size="'.$fs.'" font-weight="700" fill="'.$bt.'">'.$num.'</text>';
        $svg .= '<text x="'.$n[0].'" y="'.($n[1]+$n[2]+15).'" text-anchor="middle"';
        $svg .= ' font-size="11" fill="#666">'.$lbl.'</text>';
    }

    // Nodes đỉnh cao (P1-P4) — nhãn tuổi/năm nằm DƯỚI vòng tròn, căn giữa (giống tầng 1)
    $pnodes = [
        ['p1', $pinnacles[0], $ages[0]],
        ['p2', $pinnacles[1], $ages[1]],
        ['p3', $pinnacles[2], $ages[2]],
        ['p4', $pinnacles[3], $ages[3]],
    ];
    foreach($pnodes as $pn){
        $n    = $nodes[$pn[0]];
        $num  = $pn[1];
        $age  = $pn[2];
        $fs   = $circleFs($num, $n[2]);
        $yr   = $birth_year + $age;

        $svg .= '<circle cx="'.$n[0].'" cy="'.$n[1].'" r="'.$n[2].'"';
        $svg .= ' fill="'.$pf.'" stroke="'.$ps.'" stroke-width="2"/>';
        $svg .= '<text x="'.$n[0].'" y="'.($n[1] + (int)($fs*0.38)).'" text-anchor="middle"';
        $svg .= ' font-size="'.$fs.'" font-weight="700" fill="'.$pt.'">'.$num.'</text>';

        // Nền trắng phía sau nhãn để che đường nối đi qua → chữ luôn rõ ràng
        $ly = $n[1] + $n[2] + 4;
        $svg .= '<rect x="'.($n[0] - 26).'" y="'.$ly.'" width="52" height="30" fill="#fff"/>';

        // Nhãn 2 dòng: "X tuổi" rồi "(năm)" — căn giữa, nằm dưới vòng tròn
        $svg .= '<text x="'.$n[0].'" y="'.($n[1] + $n[2] + 15).'" text-anchor="middle"';
        $svg .= ' font-size="11" fill="#555">'.$age.' tuổi</text>';
        $svg .= '<text x="'.$n[0].'" y="'.($n[1] + $n[2] + 29).'" text-anchor="middle"';
        $svg .= ' font-size="11" fill="#999">('.$yr.')</text>';
    }

    $svg .= '</svg>';
    return $svg;
}