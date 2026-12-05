<?php

function reduceNumber($number){

    while(true){

        if(in_array($number,[11,22,33,44])){
            return $number;
        }

        if($number >= 2 && $number <= 11){
            return $number;
        }

        $sum = 0;

        foreach(str_split((string)$number) as $digit){
            $sum += (int)$digit;
        }

        $number = $sum;
    }
}

function lifePathNumber($date){

    $digits = preg_replace('/[^0-9]/','',$date);

    $sum = array_sum(str_split($digits));

    return reduceNumber($sum);
}

// Rút gọn cho con số ngày sinh / linh hồn / biểu đạt: giữ 1–11 và master 22.
function reduceNameNumber($n){
    while(true){
        if($n == 11 || $n == 22){
            return $n;
        }
        if($n >= 1 && $n <= 11){
            return $n;
        }
        $s = 0;
        foreach(str_split((string)$n) as $d){
            $s += (int)$d;
        }
        $n = $s;
    }
}

// Rút gọn hẳn về 1 chữ số 1–9 (dùng cho năm cá nhân).
function reduceToSingle($n){
    $n = abs((int)$n);
    while($n > 9){
        $s = 0;
        foreach(str_split((string)$n) as $d){
            $s += (int)$d;
        }
        $n = $s;
    }
    return $n;
}

function nsh_personal_year(int $birthDay, int $birthMonth, int $year): int {
    return reduceToSingle(reduceToSingle($year) + reduceToSingle($birthDay) + reduceToSingle($birthMonth));
}
