<?php
session_start();
// Kết nối database
include "config/database.php";

// Header
include "includes/header.php";


// =====================================================
// KIỂM TRA ID SẢN PHẨM
// =====================================================

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {

    echo '
        <section class="section">
            <div class="container">
                <h2>Không tìm thấy sản phẩm</h2>
                <p>ID sản phẩm không hợp lệ.</p>

                <a href="products.php" class="btn">
                    Quay lại sản phẩm
                </a>
            </div>
        </section>
    ';

    include "includes/footer.php";

    exit;
}


// Lấy ID
$product_id = (int)$_GET['id'];


// =====================================================
// LẤY THÔNG TIN SẢN PHẨM
// =====================================================

$sql = "
    SELECT
        products.*,
        categories.name AS category_name
    FROM products
    LEFT JOIN categories
        ON products.category_id = categories.id
    WHERE products.id = $product_id
    LIMIT 1
";

$result = $conn->query($sql);


// =====================================================
// KIỂM TRA SẢN PHẨM
// =====================================================

if (!$result || $result->num_rows == 0) {

    echo '
        <section class="section">
            <div class="container">

                <h2>Sản phẩm không tồn tại</h2>

                <p>
                    Sản phẩm bạn đang tìm kiếm không tồn tại
                    hoặc đã bị xóa.
                </p>

                <a
                    href="products.php"
                    class="btn"
                >
                    Xem tất cả sản phẩm
                </a>

            </div>
        </section>
    ';

    include "includes/footer.php";

    exit;
}


// Lấy dữ liệu
$product = $result->fetch_assoc();


// =====================================================
// XỬ LÝ GIÁ
// =====================================================

$price = (float)$product['price'];

$sale_price = null;

if (
    isset($product['sale_price']) &&
    $product['sale_price'] !== null &&
    $product['sale_price'] > 0
) {

    $sale_price = (float)$product['sale_price'];

}


// Giá hiển thị
$display_price = $sale_price ?? $price;


// =====================================================
// TÍNH PHẦN TRĂM GIẢM GIÁ
// =====================================================

$discount = 0;

if ($sale_price !== null && $price > 0) {

    $discount = round(
        (($price - $sale_price) / $price) * 100
    );

}


// =====================================================
// ẢNH SẢN PHẨM
// =====================================================

$image = !empty($product['image'])
    ? $product['image']
    : 'no-image.jpg';

?>



<!-- =====================================================
     CHI TIẾT SẢN PHẨM
===================================================== -->

<section class="section product-detail-section">

    <div class="container">


        <!-- ĐƯỜNG DẪN -->

        <div class="breadcrumb">

            <a href="index.php">
                Trang chủ
            </a>

            <span> / </span>

            <a href="products.php">
                Sản phẩm
            </a>

            <span> / </span>

            <span>
                <?php echo htmlspecialchars($product['name']); ?>
            </span>

        </div>



        <!-- =================================================
             PRODUCT DETAIL
        ================================================= -->

        <div class="product-detail">


            <!-- ==============================
                 ẢNH
            =============================== -->

            <div class="product-detail-image">

                <img
                    src="assets/images/<?php echo htmlspecialchars($image); ?>"
                    alt="<?php echo htmlspecialchars($product['name']); ?>"
                    onerror="this.src='assets/images/no-image.jpg';"
                >

            </div>



            <!-- ==============================
                 THÔNG TIN
            =============================== -->

            <div class="product-detail-info">


                <!-- DANH MỤC -->

                <div class="detail-category">

                    <?php

                    echo htmlspecialchars(
                        $product['category_name'] ?? 'Nội thất'
                    );

                    ?>

                </div>



                <!-- TÊN -->

                <h1>

                    <?php

                    echo htmlspecialchars(
                        $product['name']
                    );

                    ?>

                </h1>



                <!-- GIÁ -->

                <div class="detail-price">


                    <?php if ($sale_price !== null): ?>

                        <span class="detail-sale-price">

                            <?php

                            echo number_format(
                                $sale_price,
                                0,
                                ',',
                                '.'
                            );

                            ?>

                            ₫

                        </span>


                        <span class="detail-old-price">

                            <?php

                            echo number_format(
                                $price,
                                0,
                                ',',
                                '.'
                            );

                            ?>

                            ₫

                        </span>


                        <?php if ($discount > 0): ?>

                            <span class="discount">

                                -<?php echo $discount; ?>%

                            </span>

                        <?php endif; ?>


                    <?php else: ?>


                        <span class="detail-sale-price">

                            <?php

                            echo number_format(
                                $price,
                                0,
                                ',',
                                '.'
                            );

                            ?>

                            ₫

                        </span>


                    <?php endif; ?>


                </div>



                <!-- MÔ TẢ -->

                <div class="detail-description">

                    <h3>
                        Mô tả sản phẩm
                    </h3>

                    <p>

                        <?php

                        if (
                            isset($product['description']) &&
                            !empty($product['description'])
                        ) {

                            echo nl2br(
                                htmlspecialchars(
                                    $product['description']
                                )
                            );

                        } else {

                            echo 'Sản phẩm nội thất chất lượng cao của HomeNest Furniture.';

                        }

                        ?>

                    </p>

                </div>



               <!-- =================================================
     SỐ LƯỢNG
================================================= -->

<div class="quantity-box">

    <label for="quantity">
        Số lượng:
    </label>

    <div class="quantity-control">

        <button
            type="button"
            onclick="decreaseQuantity()"
        >
            −
        </button>

        <input
            type="number"
            id="quantity"
            value="1"
            min="1"
            max="99"
        >

        <button
            type="button"
            onclick="increaseQuantity()"
        >
            +
        </button>

    </div>

</div>

<!-- =================================================
     NÚT
================================================= -->

<div class="detail-buttons">

    <form
        action="cart.php"
        method="POST"
        class="add-cart-form"
    >

        <input
            type="hidden"
            name="action"
            value="add"
        >

        <input
            type="hidden"
            name="product_id"
            value="<?php echo (int)$product['id']; ?>"
        >

        <!-- QUAN TRỌNG -->
        <input
            type="hidden"
            name="quantity"
            id="cart-quantity"
            value="1"
        >

        <button
            type="submit"
            class="btn btn-cart"
        >
            🛒 Thêm vào giỏ hàng
        </button>

    </form>
</div>


                   <form
    action="cart.php"
    method="POST"
    class="buy-now-form"
>

    <input
        type="hidden"
        name="action"
        value="add"
    >

    <input
        type="hidden"
        name="product_id"
        value="<?php echo $product['id']; ?>"
    >

    <input
        type="hidden"
        name="quantity"
        id="buy-now-quantity"
        value="1"
    >

    <input
        type="hidden"
        name="buy_now"
        value="1"
    >

    <button
        type="submit"
        class="btn btn-buy"
        onclick="syncQuantity()"
    >
        Mua ngay
    </button>

</form>


                </div>



                <!-- THÔNG TIN BỔ SUNG -->

                <div class="product-benefits">


                    <div class="benefit">

                        <span class="benefit-icon">
                            🚚
                        </span>

                        <div>

                            <strong>
                                Giao hàng tận nơi
                            </strong>

                            <p>
                                Giao hàng toàn quốc
                            </p>

                        </div>

                    </div>



                    <div class="benefit">

                        <span class="benefit-icon">
                            🛡️
                        </span>

                        <div>

                            <strong>
                                Sản phẩm chất lượng
                            </strong>

                            <p>
                                Cam kết sản phẩm chính hãng
                            </p>

                        </div>

                    </div>



                    <div class="benefit">

                        <span class="benefit-icon">
                            🔄
                        </span>

                        <div>

                            <strong>
                                Hỗ trợ đổi trả
                            </strong>

                            <p>
                                Hỗ trợ khách hàng tận tình
                            </p>

                        </div>

                    </div>


                </div>


            </div>

        </div>

    </div>

</section>
<script>

function getQuantityInput() {

    return document.getElementById("quantity");

}


function getCartQuantityInput() {

    return document.getElementById("cart-quantity");

}


// =====================================================
// ĐỒNG BỘ SỐ LƯỢNG
// =====================================================

function syncQuantity() {

    const quantityInput = getQuantityInput();
    const cartQuantityInput = getCartQuantityInput();

    if (!quantityInput || !cartQuantityInput) {
        return;
    }

    let quantity = parseInt(quantityInput.value);

    if (isNaN(quantity)) {
        quantity = 1;
    }

    if (quantity < 1) {
        quantity = 1;
    }

    if (quantity > 99) {
        quantity = 99;
    }

    quantityInput.value = quantity;

    cartQuantityInput.value = quantity;
}


// =====================================================
// TĂNG SỐ LƯỢNG
// =====================================================

function increaseQuantity() {

    const quantityInput = getQuantityInput();

    if (!quantityInput) {
        return;
    }

    let quantity = parseInt(quantityInput.value);

    if (isNaN(quantity)) {
        quantity = 1;
    }

    if (quantity < 99) {

        quantity++;

    }

    quantityInput.value = quantity;

    syncQuantity();
}


// =====================================================
// GIẢM SỐ LƯỢNG
// =====================================================

function decreaseQuantity() {

    const quantityInput = getQuantityInput();

    if (!quantityInput) {
        return;
    }

    let quantity = parseInt(quantityInput.value);

    if (isNaN(quantity)) {
        quantity = 1;
    }

    if (quantity > 1) {

        quantity--;

    }

    quantityInput.value = quantity;

    syncQuantity();
}


// =====================================================
// KHI NHẬP TRỰC TIẾP
// =====================================================

document.addEventListener("DOMContentLoaded", function () {

    const quantityInput =
        document.getElementById("quantity");

    if (quantityInput) {

        quantityInput.addEventListener(
            "input",
            function () {

                syncQuantity();

            }
        );

        quantityInput.addEventListener(
            "change",
            function () {

                syncQuantity();

            }
        );

    }

    // Đồng bộ ngay khi trang tải
    syncQuantity();

});


// =====================================================
// MUA NGAY
// =====================================================

function buyNow() {

    syncQuantity();

    const quantity =
        document.getElementById("quantity").value;

    const productId =
        <?php echo (int)$product['id']; ?>;

    window.location.href =
        "buy-now.php?product_id="
        + productId
        + "&quantity="
        + quantity;

}

</script>

<?php

// Footer
include "includes/footer.php";

?>