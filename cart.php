<?php

session_start();

include "config/database.php";


// =====================================================
// KHỞI TẠO GIỎ HÀNG
// =====================================================

if (!isset($_SESSION['cart'])) {

    $_SESSION['cart'] = [];

}


// =====================================================
// THÊM SẢN PHẨM VÀO GIỎ
// =====================================================

if (
    isset($_POST['action']) &&
    $_POST['action'] === 'add'
) {

    $product_id = isset($_POST['product_id'])
        ? (int)$_POST['product_id']
        : 0;

    $quantity = isset($_POST['quantity'])
        ? (int)$_POST['quantity']
        : 1;


    // Kiểm tra ID sản phẩm

    if ($product_id <= 0) {

        header("Location: products.php");
        exit;

    }


    // Giới hạn số lượng

    if ($quantity < 1) {

        $quantity = 1;

    }

    if ($quantity > 99) {

        $quantity = 99;

    }


    // =================================================
    // KIỂM TRA SẢN PHẨM CÓ TỒN TẠI
    // =================================================

    $check_sql = "
        SELECT id
        FROM products
        WHERE id = ?
        LIMIT 1
    ";

    $check_stmt = $conn->prepare($check_sql);

    $check_stmt->bind_param(
        "i",
        $product_id
    );

    $check_stmt->execute();

    $check_result =
        $check_stmt->get_result();


    if ($check_result->num_rows !== 1) {

        $check_stmt->close();

        header("Location: products.php");
        exit;

    }

    $check_stmt->close();


    // =================================================
    // THÊM VÀO GIỎ
    // =================================================

    if (isset($_SESSION['cart'][$product_id])) {

        $_SESSION['cart'][$product_id]
            += $quantity;

    } else {

        $_SESSION['cart'][$product_id]
            = $quantity;

    }


    // Không vượt quá 99

    if (
        $_SESSION['cart'][$product_id] > 99
    ) {

        $_SESSION['cart'][$product_id] = 99;

    }


    // =================================================
    // CHUYỂN SANG GIỎ HÀNG
    // =================================================

    header("Location: cart.php");

    exit;

}


// =====================================================
// CẬP NHẬT SỐ LƯỢNG
// =====================================================

if (
    isset($_POST['action']) &&
    $_POST['action'] === 'update'
) {

    if (isset($_POST['quantity'])) {

        foreach ($_POST['quantity'] as $product_id => $quantity) {

            $product_id = (int)$product_id;

            $quantity = (int)$quantity;


            if ($quantity <= 0) {

                unset(
                    $_SESSION['cart'][$product_id]
                );

            } else {

                if ($quantity > 99) {
                    $quantity = 99;
                }

                $_SESSION['cart'][$product_id] = $quantity;

            }

        }

    }


    header("Location: cart.php");

    exit;

}


// =====================================================
// XÓA SẢN PHẨM
// =====================================================

if (
    isset($_GET['remove']) &&
    is_numeric($_GET['remove'])
) {

    $product_id = (int)$_GET['remove'];


    unset(
        $_SESSION['cart'][$product_id]
    );


    header("Location: cart.php");

    exit;

}


// =====================================================
// XÓA TOÀN BỘ GIỎ HÀNG
// =====================================================

if (
    isset($_GET['clear']) &&
    $_GET['clear'] === '1'
) {

    $_SESSION['cart'] = [];

    header("Location: cart.php");

    exit;

}


// =====================================================
// LẤY SẢN PHẨM TRONG GIỎ
// =====================================================

$cart_products = [];

$total = 0;


if (!empty($_SESSION['cart'])) {


    $ids = array_keys(
        $_SESSION['cart']
    );


    $ids = array_map(
        'intval',
        $ids
    );


    $id_list = implode(
        ',',
        $ids
    );


    $sql = "
        SELECT
            products.*,
            categories.name AS category_name
        FROM products

        LEFT JOIN categories
            ON products.category_id = categories.id

        WHERE products.id IN ($id_list)

        ORDER BY products.id DESC
    ";


    $result = $conn->query($sql);


    if ($result) {

        while ($product = $result->fetch_assoc()) {


            $product_id =
                (int)$product['id'];


            $quantity =
                (int)$_SESSION['cart'][$product_id];


            // Giá bán
            if (
                isset($product['sale_price']) &&
                $product['sale_price'] !== null &&
                $product['sale_price'] > 0
            ) {

                $price =
                    (float)$product['sale_price'];

            } else {

                $price =
                    (float)$product['price'];

            }


            $subtotal =
                $price * $quantity;


            $product['cart_quantity'] =
                $quantity;


            $product['cart_price'] =
                $price;


            $product['subtotal'] =
                $subtotal;


            $cart_products[] =
                $product;


            $total +=
                $subtotal;

        }

    }

}


// =====================================================
// SỐ LƯỢNG SẢN PHẨM
// =====================================================

$cart_count = 0;


foreach (
    $_SESSION['cart']
    as $quantity
) {

    $cart_count +=
        (int)$quantity;

}


include "includes/header.php";

?>


<!-- =====================================================
     GIỎ HÀNG
===================================================== -->

<section class="section cart-section">

    <div class="container">


        <div class="section-title">

            <h2>
                Giỏ hàng
            </h2>

            <p>
                Kiểm tra sản phẩm trước khi thanh toán
            </p>

        </div>



        <?php if (empty($cart_products)): ?>


            <!-- GIỎ HÀNG TRỐNG -->

            <div class="empty-cart">

                <div class="empty-cart-icon">
                    🛒
                </div>

                <h2>
                    Giỏ hàng đang trống
                </h2>

                <p>
                    Bạn chưa có sản phẩm nào trong giỏ hàng.
                </p>

                <a
                    href="products.php"
                    class="btn"
                >
                    Tiếp tục mua sắm
                </a>

            </div>


        <?php else: ?>


            <!-- =================================================
                 DANH SÁCH GIỎ HÀNG
            ================================================= -->

            <form
                action="cart.php"
                method="POST"
            >

                <input
                    type="hidden"
                    name="action"
                    value="update"
                >


                <div class="cart-layout">


                    <!-- DANH SÁCH -->

                    <div class="cart-items">


                        <?php foreach (
                            $cart_products
                            as $product
                        ): ?>


                            <div class="cart-item">


                                <!-- ẢNH -->

                                <div class="cart-item-image">

                                    <img
                                        src="assets/images/<?php echo htmlspecialchars($product['image']); ?>"
                                        alt="<?php echo htmlspecialchars($product['name']); ?>"
                                        onerror="this.src='assets/images/no-image.jpg';"
                                    >

                                </div>



                                <!-- THÔNG TIN -->

                                <div class="cart-item-info">


                                    <div class="cart-item-category">

                                        <?php

                                        echo htmlspecialchars(
                                            $product['category_name'] ?? 'Nội thất'
                                        );

                                        ?>

                                    </div>


                                    <h3>

                                        <a
                                            href="product-detail.php?id=<?php echo $product['id']; ?>"
                                        >

                                            <?php

                                            echo htmlspecialchars(
                                                $product['name']
                                            );

                                            ?>

                                        </a>

                                    </h3>


                                    <div class="cart-item-price">

                                        <?php

                                        echo number_format(
                                            $product['cart_price'],
                                            0,
                                            ',',
                                            '.'
                                        );

                                        ?>

                                        ₫

                                    </div>


                                </div>



                                <!-- SỐ LƯỢNG -->

                                <div class="cart-item-quantity">

                                    <label>
                                        Số lượng
                                    </label>

                                    <input
                                        type="number"
                                        name="quantity[<?php echo $product['id']; ?>]"
                                        value="<?php echo $product['cart_quantity']; ?>"
                                        min="1"
                                        max="99"
                                    >

                                </div>



                                <!-- THÀNH TIỀN -->

                                <div class="cart-item-subtotal">

                                    <?php

                                    echo number_format(
                                        $product['subtotal'],
                                        0,
                                        ',',
                                        '.'
                                    );

                                    ?>

                                    ₫

                                </div>



                                <!-- XÓA -->

                                <a
                                    href="cart.php?remove=<?php echo $product['id']; ?>"
                                    class="remove-cart"
                                    onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này khỏi giỏ hàng?');"
                                    title="Xóa sản phẩm"
                                >
                                    ×
                                </a>


                            </div>


                        <?php endforeach; ?>


                    </div>



                    <!-- =================================================
                         TỔNG GIỎ HÀNG
                    ================================================= -->

                    <div class="cart-summary">


                        <h3>
                            Tổng giỏ hàng
                        </h3>


                        <div class="summary-row">

                            <span>
                                Số lượng
                            </span>

                            <strong>
                                <?php echo $cart_count; ?>
                            </strong>

                        </div>


                        <div class="summary-row">

                            <span>
                                Tạm tính
                            </span>

                            <strong>

                                <?php

                                echo number_format(
                                    $total,
                                    0,
                                    ',',
                                    '.'
                                );

                                ?>

                                ₫

                            </strong>

                        </div>


                        <div class="summary-line">
                        </div>


                        <div class="summary-total">

                            <span>
                                Tổng cộng
                            </span>

                            <strong>

                                <?php

                                echo number_format(
                                    $total,
                                    0,
                                    ',',
                                    '.'
                                );

                                ?>

                                ₫

                            </strong>

                        </div>


                        <button
                            type="submit"
                            class="btn update-cart"
                        >

                            Cập nhật giỏ hàng

                        </button>


                        <a
                            href="checkout.php"
                            class="btn checkout-btn"
                        >

                            Tiến hành thanh toán

                        </a>


                        <a
                            href="products.php"
                            class="continue-shopping"
                        >

                            ← Tiếp tục mua sắm

                        </a>


                        <a
                            href="cart.php?clear=1"
                            class="clear-cart"
                            onclick="return confirm('Bạn có chắc muốn xóa toàn bộ giỏ hàng?');"
                        >

                            Xóa toàn bộ giỏ hàng

                        </a>


                    </div>


                </div>

            </form>


        <?php endif; ?>


    </div>

</section>



<?php

include "includes/footer.php";

?>