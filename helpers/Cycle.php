<?php
/*
|--------------------------------------------------------------------------
| Biểu đồ chu kỳ 9 năm cá nhân (đường sóng thăng trầm)
|--------------------------------------------------------------------------
| Vẽ đường cong mượt qua 9 mốc năm cá nhân, làm nổi bật năm hiện tại.
*/

function renderPersonalYearChartSvg($current){

    // Mức năng lượng tương đối của từng năm (0 = trầm, 1 = thăng) — mô phỏng "con sóng"
    $heights = [1 => 0.86, 2 => 0.70, 3 => 0.50, 4 => 0.30, 5 => 0.46, 6 => 0.58, 7 => 0.16, 8 => 0.56, 9 => 0.97];

    $W = 720; $H = 320;
    $padL = 56; $padR = 30; $padT = 34; $padB = 56;
    $plotW = $W - $padL - $padR;
    $plotH = $H - $padT - $padB;

    $xOf = function($i) use ($padL, $plotW){ return $padL + ($i - 1) / 8 * $plotW; };
    $yOf = function($h) use ($padT, $plotH){ return $padT + (1 - $h) * $plotH; };

    $pts = [];
    for($i = 1; $i <= 9; $i++){
        $pts[] = [$xOf($i), $yOf($heights[$i])];
    }

    // Đường cong mượt qua các điểm (Catmull-Rom -> Bézier)
    $path = 'M ' . round($pts[0][0], 1) . ' ' . round($pts[0][1], 1);
    $n = count($pts);
    for($i = 0; $i < $n - 1; $i++){
        $p0 = $pts[$i == 0 ? 0 : $i - 1];
        $p1 = $pts[$i];
        $p2 = $pts[$i + 1];
        $p3 = $pts[$i + 2 < $n ? $i + 2 : $n - 1];
        $c1x = $p1[0] + ($p2[0] - $p0[0]) / 6;
        $c1y = $p1[1] + ($p2[1] - $p0[1]) / 6;
        $c2x = $p2[0] - ($p3[0] - $p1[0]) / 6;
        $c2y = $p2[1] - ($p3[1] - $p1[1]) / 6;
        $path .= ' C ' . round($c1x, 1) . ' ' . round($c1y, 1) . ', '
                       . round($c2x, 1) . ' ' . round($c2y, 1) . ', '
                       . round($p2[0], 1) . ' ' . round($p2[1], 1);
    }

    $svg  = '<svg viewBox="0 0 '.$W.' '.$H.'" xmlns="http://www.w3.org/2000/svg" font-family="\'Segoe UI\',Arial,sans-serif" class="cycle-chart-svg">';

    // Trục
    $axisY = $padT + $plotH;
    $svg .= '<line x1="'.$padL.'" y1="'.$padT.'" x2="'.$padL.'" y2="'.$axisY.'" stroke="#ccc" stroke-width="1"/>';
    $svg .= '<line x1="'.$padL.'" y1="'.$axisY.'" x2="'.($W - $padR).'" y2="'.$axisY.'" stroke="#ccc" stroke-width="1"/>';

    // Nhãn trục
    $svg .= '<text x="14" y="'.($padT + $plotH / 2).'" font-size="11" fill="#999" transform="rotate(-90 14 '.($padT + $plotH / 2).')" text-anchor="middle">Mức độ thăng trầm</text>';
    $svg .= '<text x="'.($W - $padR).'" y="'.($H - 16).'" font-size="11" fill="#999" text-anchor="end">Năm cá nhân →</text>';

    // Đường cong
    $svg .= '<path d="'.$path.'" fill="none" stroke="#5c6bc0" stroke-width="3" stroke-linecap="round"/>';

    // Điểm + nhãn từng năm
    for($i = 1; $i <= 9; $i++){
        $px = $pts[$i - 1][0];
        $py = $pts[$i - 1][1];
        $isCur = ((int)$current === $i);

        if($isCur){
            $svg .= '<circle cx="'.round($px,1).'" cy="'.round($py,1).'" r="9" fill="#e53935" stroke="#fff" stroke-width="2"/>';
            $svg .= '<text x="'.round($px,1).'" y="'.round($py - 16,1).'" text-anchor="middle" font-size="13" font-weight="700" fill="#e53935">Năm '.$i.'</text>';
        }else{
            $svg .= '<circle cx="'.round($px,1).'" cy="'.round($py,1).'" r="5" fill="#5c6bc0"/>';
            $svg .= '<text x="'.round($px,1).'" y="'.round($py - 12,1).'" text-anchor="middle" font-size="11" fill="#777">Năm '.$i.'</text>';
        }
        // số thứ tự dưới trục
        $svg .= '<text x="'.round($px,1).'" y="'.($axisY + 18).'" text-anchor="middle" font-size="11" fill="#999">'.$i.'</text>';

        // vùng bắt hover/chạm (trong suốt) để hiện thông tin năm
        $svg .= '<circle cx="'.round($px,1).'" cy="'.round($py,1).'" r="22" fill="transparent" pointer-events="all" class="py-point" data-year="'.$i.'" style="cursor:pointer"/>';
    }

    $svg .= '</svg>';
    return $svg;
}