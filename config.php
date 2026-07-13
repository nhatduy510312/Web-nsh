<?php

// Không lưu thông tin xác thực trong source code. Cấu hình NSH_DB_HOST,
// NSH_DB_USER, NSH_DB_PASSWORD và NSH_DB_NAME trong môi trường máy chủ.
$dbHost = getenv('NSH_DB_HOST');
$dbUser = getenv('NSH_DB_USER');
$dbPass = getenv('NSH_DB_PASSWORD');
$dbName = getenv('NSH_DB_NAME');

// Các trang công khai hiện không cần DB, nên vẫn hoạt động khi chưa cấu hình DB.
if ($dbHost === false || $dbUser === false || $dbPass === false || $dbName === false) {
    $conn = null;
    return;
}

$conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);

if ($conn->connect_error) {
    error_log('Database connection failed.');
    http_response_code(500);
    exit('Lỗi hệ thống. Vui lòng thử lại sau.');
}

$conn->set_charset("utf8mb4");
