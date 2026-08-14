<?php

session_start();

include "config/database.php";


// =====================================================
// KIỂM TRA ĐĂNG NHẬP
// =====================================================

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit;

}


$user_id = (int)$_SESSION['user_id'];


// =====================================================
// LẤY ID ĐƠN HÀNG
// =====================================================

$order_id = isset($_GET['id'])
    ? (int)$_GET['id']
    : 0;


if ($order_id <= 0) {

    header("Location: account.php");
    exit;

}


// =====================================================
// KIỂM TRA ĐƠN HÀNG THUỘC VỀ USER
// =====================================================

$sql = "
    SELECT
        id,
        user_id,
        status
    FROM orders
    WHERE id = ?
    AND user_id = ?
    LIMIT 1
";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "ii",
    $order_id,
    $user_id
);

$stmt->execute();

$result = $stmt->get_result();


if ($result->num_rows !== 1) {

    $stmt->close();

    header("Location: account.php");
    exit;

}


$order = $result->fetch_assoc();

$stmt->close();


// =====================================================
// CHỈ CHO PHÉP HỦY ĐƠN "PENDING"
// =====================================================

if ($order['status'] !== 'pending') {

    header(
        "Location: account.php?cancel_error=1"
    );

    exit;

}


// =====================================================
// CẬP NHẬT TRẠNG THÁI
// =====================================================

$update_sql = "
    UPDATE orders
    SET status = 'cancelled'
    WHERE id = ?
    AND user_id = ?
    AND status = 'pending'
";

$update_stmt = $conn->prepare($update_sql);

$update_stmt->bind_param(
    "ii",
    $order_id,
    $user_id
);


if ($update_stmt->execute()) {

    $update_stmt->close();

    header(
        "Location: account.php?cancelled=1"
    );

    exit;

}


$update_stmt->close();

header(
    "Location: account.php?cancel_error=1"
);

exit;

?>