<?php

// =====================================================
// SESSION
// =====================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$is_logged_in = isset($_SESSION['user_id']);



// =====================================================
// ĐẾM SẢN PHẨM TRONG GIỎ HÀNG
// =====================================================

$cart_count = 0;

if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {

    foreach ($_SESSION['cart'] as $quantity) {

        $cart_count += (int)$quantity;

    }

}

?>
<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>HomeNest Furniture</title>

    <link
        rel="stylesheet"
        href="assets/css/style.css"
    >

</head>

<body>

<header class="header">

    <div class="container header-content">

        <!-- LOGO -->

        <a
            href="index.php"
            class="logo"
        >

            <span class="logo-main">
                HOMENEST
            </span>

            <span class="logo-sub">
                FURNITURE
            </span>

        </a>


        <!-- MENU -->

        <nav class="navigation">

            <a href="index.php">
                Trang chủ
            </a>

            <a href="products.php">
                Sản phẩm
            </a>
            <a href="about.php">
                Giới thiệu
            </a>

            <a href="news.php">
                Tin tức
            </a>

        </nav>


        <!-- CÁC NÚT BÊN PHẢI -->

        <div class="header-actions">

            <!-- Tìm kiếm -->

            <a
            href="products.php"
            class="header-search"
            title="Tìm kiếm"
        >
            🔍
        </a>


            <!-- Giỏ hàng -->

            <a href="cart.php" class="header-cart">

    <span class="cart-icon">🛒</span>

    <span class="cart-text">Giỏ hàng</span>

    <?php if ($cart_count > 0): ?>

        <span class="header-cart-count">
            <?php echo $cart_count; ?>
        </span>

    <?php endif; ?>

</a>


            <!-- Đăng nhập -->
<?php if ($is_logged_in): ?>

    <div class="user-menu">

        <a
    href="account.php"
    class="user-welcome"
>
    Xin chào,
    <strong>
        <?php
        echo htmlspecialchars(
            $_SESSION['user_name']
        );
        ?>
    </strong>
</a>

        <a
            href="logout.php"
            class="logout-link"
        >
            Đăng xuất
        </a>

    </div>

<?php else: ?>

    <a
        href="login.php"
        class="login-link"
    >
        Đăng nhập
    </a>

<?php endif; ?>
        </div>

    </div>

</header>


<main>