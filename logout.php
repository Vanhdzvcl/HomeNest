<?php

session_start();


// Xóa toàn bộ session đăng nhập
unset($_SESSION['user_id']);
unset($_SESSION['user_name']);
unset($_SESSION['user_email']);
unset($_SESSION['user_phone']);
unset($_SESSION['user_address']);
unset($_SESSION['user_role']);


// Quay về trang chủ
header("Location: index.php");

exit;

?>