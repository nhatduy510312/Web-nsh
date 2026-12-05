<?php

require_once __DIR__ . '/Numerology.php';
require_once __DIR__ . '/BirthChart.php';
require_once dirname(__DIR__) . '/lunar.php';

function nsh_plan_parse_date(string $value, DateTimeImmutable $today): ?DateTimeImmutable {
    if (!preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/D', $value, $parts)) return null;
    [, $day, $month, $year] = $parts;
    if (!checkdate((int)$month, (int)$day, (int)$year)) return null;

    $date = $today->setDate((int)$year, (int)$month, (int)$day);
    return $date <= $today ? $date : null;
}

function nsh_build_short_plan(
    DateTimeImmutable $birth,
    ?DateTimeImmutable $documentBirth,
    string $fullName,
    string $nickname,
    int $months,
    DateTimeImmutable $start
): array {
    $solarDate = $birth->format('Y-m-d');
    $solar = getBirthChartCounts($solarDate);
    $lunarDate = convertSolarToLunar($solarDate);
    $lunar = $lunarDate ? getBirthChartCounts($lunarDate['date']) : $solar;
    $document = $documentBirth ? getBirthChartCounts($documentBirth->format('Y-m-d')) : null;
    $intersection = getIntersectionCounts($solar, $lunar, $document);
    $nameCounts = getNameCounts($nickname !== '' ? $nickname : nshGivenName($fullName));

    // Giữ ngày trong tháng khi có thể. Với tháng ngắn, dùng ngày cuối tháng.
    $endMonth = $start->modify('first day of this month')->modify("+$months months");
    $end = $endMonth->setDate((int)$endMonth->format('Y'), (int)$endMonth->format('n'),
        min((int)$start->format('j'), (int)$endMonth->format('t')));

    $themes = [
        1 => ['Bắt đầu một việc', 'Chọn một việc đã muốn làm và hoàn tất bước đầu trong tuần này.',
              'Ghi rõ bước đầu và ngày làm.', 'Dùng kết quả bước đầu để chọn bước tiếp theo.'],
        2 => ['Phối hợp rõ ràng', 'Trao đổi với người liên quan để thống nhất một việc và ai sẽ phụ trách.',
              'Viết trước một câu hỏi bạn cần làm rõ.', 'Gửi lại một dòng chốt để cả hai dễ theo dõi.'],
        3 => ['Diễn đạt một ý tưởng', 'Hoàn thành một bản nháp hoặc chia sẻ một ý tưởng cần góp ý.',
              'Bắt đầu bằng ba ý chính.', 'Chọn một góp ý có thể áp dụng ngay.'],
        4 => ['Sắp xếp lại nhịp làm việc', 'Chia việc quan trọng thành ba bước và đặt lịch cho bước đầu.',
              'Dành 15 phút dọn những việc đang vướng.', 'Đặt một mốc ngắn để xem tiến độ.'],
        5 => ['Thử một cách làm mới', 'Thử một thay đổi nhỏ trong một tuần và ghi lại điều khác biệt.',
              'Giữ nguyên phần còn lại để dễ so sánh.', 'Chọn trước một dấu hiệu để biết cách mới có ích.'],
        6 => ['Chăm sóc việc đang phụ trách', 'Chọn một việc nhà, việc nhóm hoặc cam kết cá nhân cần được quan tâm.',
              'Chốt phần mình có thể đảm nhận trong tuần.', 'Hỏi người liên quan xem phần nào cần hỗ trợ trước.'],
        7 => ['Dành thời gian nhìn lại', 'Xem lại một việc đang vướng và tìm thêm thông tin trước bước tiếp theo.',
              'Đặt riêng 20 phút để đọc và ghi chép.', 'Ghi một điều đã rõ và một câu hỏi còn lại.'],
        8 => ['Theo dõi kết quả', 'Chọn một kết quả cụ thể, ghi tiến độ hiện tại và đặt mốc kiểm tra.',
              'Dùng một cách đo đơn giản, chẳng hạn số việc đã hoàn tất.', 'Giữ lại một việc tạo ra tiến triển rõ nhất.'],
        9 => ['Hoàn tất việc còn dang dở', 'Chọn một việc có thể kết thúc và xác định thế nào là xong.',
              'Tách việc này thành một bước chốt trong tuần.', 'Ghi lại điều cần giữ cho lần sau.'],
    ];

    $periods = [];
    for ($from = $start; $from <= $end; $from = $next) {
        $next = $from->modify('first day of next month');
        $year = nsh_personal_year((int)$birth->format('j'), (int)$birth->format('n'), (int)$from->format('Y'));
        $month = reduceToSingle($year + (int)$from->format('n'));
        [$priority, $action, $starter, $followUp] = $themes[$month];

        $count = $intersection[$month] + $nameCounts[$month];
        $target = $month <= 2 ? 2 : 1;
        $periods[] = [
            'from' => $from,
            'to' => min($end, $next->modify('-1 day')),
            'year_number' => $year,
            'month_number' => $month,
            'priority' => $priority,
            'action' => $action,
            'practice' => $count < $target ? $starter : $followUp,
        ];
    }

    return [
        'start' => $start,
        'end' => $end,
        'life_path' => lifePathNumber($solarDate),
        'periods' => $periods,
    ];
}
