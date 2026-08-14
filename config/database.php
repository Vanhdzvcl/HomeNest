<?php

$host = "127.0.0.1";
$username = "root";
$password = "";
$database = "homenest";

/*
 * Nếu MySQL của bạn đang chạy port 3306:
 * $port = 3306;
 *
 * Nếu bạn đã đổi MySQL sang port 3307:
 * $port = 3307;
 */

$port = 3306;

$conn = new mysqli(
    $host,
    $username,
    $password,
    $database,
    $port
);

if ($conn->connect_error) {
    die("Kết nối Database thất bại: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

?>