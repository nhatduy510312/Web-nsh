<?php

function jdFromDate($day, $month, $year){
    $a = intdiv(14 - $month, 12);
    $y = $year + 4800 - $a;
    $m = $month + 12 * $a - 3;

    $jd = $day + intdiv(153 * $m + 2, 5) + 365 * $y + intdiv($y, 4) - intdiv($y, 100) + intdiv($y, 400) - 32045;

    if($jd < 2299161){
        $jd = $day + intdiv(153 * $m + 2, 5) + 365 * $y + intdiv($y, 4) - 32083;
    }

    return $jd;
}

function jdToDate($jd){
    if($jd > 2299160){
        $a = $jd + 32044;
        $b = intdiv(4 * $a + 3, 146097);
        $c = $a - intdiv(146097 * $b, 4);
    }else{
        $b = 0;
        $c = $jd + 32082;
    }

    $d = intdiv(4 * $c + 3, 1461);
    $e = $c - intdiv(1461 * $d, 4);
    $m = intdiv(5 * $e + 2, 153);
    $day = $e - intdiv(153 * $m + 2, 5) + 1;
    $month = $m + 3 - 12 * intdiv($m, 10);
    $year = 100 * $b + $d - 4800 + intdiv($m, 10);

    return [$day, $month, $year];
}

function newMoon($k){
    $time = $k / 1236.85;
    $time2 = $time * $time;
    $time3 = $time2 * $time;
    $dr = M_PI / 180;

    $jd1 = 2415020.75933 + 29.53058868 * $k + 0.0001178 * $time2 - 0.000000155 * $time3;
    $jd1 += 0.00033 * sin((166.56 + 132.87 * $time - 0.009173 * $time2) * $dr);

    $m = 359.2242 + 29.10535608 * $k - 0.0000333 * $time2 - 0.00000347 * $time3;
    $mpr = 306.0253 + 385.81691806 * $k + 0.0107306 * $time2 + 0.00001236 * $time3;
    $f = 21.2964 + 390.67050646 * $k - 0.0016528 * $time2 - 0.00000239 * $time3;

    $correction = (0.1734 - 0.000393 * $time) * sin($m * $dr) + 0.0021 * sin(2 * $dr * $m);
    $correction -= 0.4068 * sin($mpr * $dr) + 0.0161 * sin(2 * $dr * $mpr);
    $correction -= 0.0004 * sin(3 * $dr * $mpr);
    $correction += 0.0104 * sin(2 * $dr * $f) - 0.0051 * sin(($m + $mpr) * $dr);
    $correction -= 0.0074 * sin(($m - $mpr) * $dr) + 0.0004 * sin((2 * $f + $m) * $dr);
    $correction -= 0.0004 * sin((2 * $f - $m) * $dr) - 0.0006 * sin((2 * $f + $mpr) * $dr);
    $correction += 0.0010 * sin((2 * $f - $mpr) * $dr) + 0.0005 * sin((2 * $mpr + $m) * $dr);

    if($time < -11){
        $deltaT = 0.001 + 0.000839 * $time + 0.0002261 * $time2 - 0.00000845 * $time3 - 0.000000081 * $time * $time3;
    }else{
        $deltaT = -0.000278 + 0.000265 * $time + 0.000262 * $time2;
    }

    return $jd1 + $correction - $deltaT;
}

function getNewMoonDay($k, $timeZone = 7){
    return (int)floor(newMoon($k) + 0.5 + $timeZone / 24);
}

function sunLongitude($jdn){
    $time = ($jdn - 2451545.0) / 36525;
    $time2 = $time * $time;
    $dr = M_PI / 180;

    $m = 357.52910 + 35999.05030 * $time - 0.0001559 * $time2 - 0.00000048 * $time * $time2;
    $l0 = 280.46645 + 36000.76983 * $time + 0.0003032 * $time2;
    $dl = (1.914600 - 0.004817 * $time - 0.000014 * $time2) * sin($dr * $m);
    $dl += (0.019993 - 0.000101 * $time) * sin(2 * $dr * $m) + 0.000290 * sin(3 * $dr * $m);

    $longitude = ($l0 + $dl) * $dr;
    $longitude -= M_PI * 2 * floor($longitude / (M_PI * 2));

    return $longitude;
}

function getSunLongitude($dayNumber, $timeZone = 7){
    return (int)floor(sunLongitude($dayNumber - 0.5 - $timeZone / 24) / M_PI * 6);
}

function getLunarMonth11($year, $timeZone = 7){
    $off = jdFromDate(31, 12, $year) - 2415021;
    $k = (int)floor($off / 29.530588853);
    $newMoon = getNewMoonDay($k, $timeZone);

    if(getSunLongitude($newMoon, $timeZone) >= 9){
        $newMoon = getNewMoonDay($k - 1, $timeZone);
    }

    return $newMoon;
}

function getLeapMonthOffset($month11, $timeZone = 7){
    $k = (int)floor(($month11 - 2415021.076998695) / 29.530588853 + 0.5);
    $last = 0;
    $i = 1;
    $arc = getSunLongitude(getNewMoonDay($k + $i, $timeZone), $timeZone);

    do{
        $last = $arc;
        $i++;
        $arc = getSunLongitude(getNewMoonDay($k + $i, $timeZone), $timeZone);
    }while($arc != $last && $i < 14);

    return $i - 1;
}

function convertSolarToLunar($date, $timeZone = 7){
    $solarDate = DateTime::createFromFormat('Y-m-d', $date);

    if(!$solarDate || $solarDate->format('Y-m-d') !== $date){
        return null;
    }

    $day = (int)$solarDate->format('d');
    $month = (int)$solarDate->format('m');
    $year = (int)$solarDate->format('Y');
    $dayNumber = jdFromDate($day, $month, $year);
    $k = (int)floor(($dayNumber - 2415021.076998695) / 29.530588853);
    $monthStart = getNewMoonDay($k + 1, $timeZone);

    if($monthStart > $dayNumber){
        $monthStart = getNewMoonDay($k, $timeZone);
    }

    $month11 = getLunarMonth11($year, $timeZone);
    $nextMonth11 = $month11;

    if($month11 >= $monthStart){
        $lunarYear = $year;
        $month11 = getLunarMonth11($year - 1, $timeZone);
    }else{
        $lunarYear = $year + 1;
        $nextMonth11 = getLunarMonth11($year + 1, $timeZone);
    }

    $lunarDay = $dayNumber - $monthStart + 1;
    $diff = (int)floor(($monthStart - $month11) / 29);
    $lunarLeap = 0;
    $lunarMonth = $diff + 11;

    if($nextMonth11 - $month11 > 365){
        $leapMonthDiff = getLeapMonthOffset($month11, $timeZone);

        if($diff >= $leapMonthDiff){
            $lunarMonth = $diff + 10;

            if($diff == $leapMonthDiff){
                $lunarLeap = 1;
            }
        }
    }

    if($lunarMonth > 12){
        $lunarMonth -= 12;
    }

    if($lunarMonth >= 11 && $diff < 4){
        $lunarYear -= 1;
    }

    return [
        'day' => $lunarDay,
        'month' => $lunarMonth,
        'year' => $lunarYear,
        'is_leap_month' => $lunarLeap === 1,
        'date' => sprintf('%04d-%02d-%02d', $lunarYear, $lunarMonth, $lunarDay),
    ];
}
