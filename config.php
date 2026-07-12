<?php

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "nsh"
);

if($conn->connect_error){
    die("Lỗi kết nối database");
}

$conn->set_charset("utf8mb4");