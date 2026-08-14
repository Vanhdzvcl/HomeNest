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


// =====================================================
// KIỂM TRA GIỎ HÀNG
// =====================================================

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}


// =====================================================
// USER
// =====================================================

$user_id = (int) $_SESSION['user_id'];

$full_name = $_SESSION['user_name'] ?? "";
$phone     = $_SESSION['user_phone'] ?? "";
$address   = $_SESSION['user_address'] ?? "";

$error = "";


// =====================================================
// LẤY SẢN PHẨM TRONG GIỎ
// =====================================================

$cart_products = [];
$total = 0;

$ids = array_keys($_SESSION['cart']);

$ids = array_map('intval', $ids);

$id_list = implode(',', $ids);


$sql = "
    SELECT
        id,
        name,
        price,
        sale_price,
        image
    FROM products
    WHERE id IN ($id_list)
";

$result = $conn->query($sql);


if (!$result) {

    die(
        "Lỗi lấy sản phẩm: " .
        $conn->error
    );

}


while ($product = $result->fetch_assoc()) {

    $product_id = (int) $product['id'];

    $quantity = (int) ($_SESSION['cart'][$product_id] ?? 0);

    if ($quantity <= 0) {
        continue;
    }


    // =================================================
    // GIÁ
    // =================================================

    if (
        isset($product['sale_price']) &&
        $product['sale_price'] !== null &&
        (float)$product['sale_price'] > 0
    ) {

        $price = (float) $product['sale_price'];

    } else {

        $price = (float) $product['price'];

    }


    $subtotal = $price * $quantity;


    $product['quantity'] = $quantity;
    $product['cart_price'] = $price;
    $product['subtotal'] = $subtotal;


    $cart_products[] = $product;

    $total += $subtotal;

}


// =====================================================
// KHÔNG CÓ SẢN PHẨM
// =====================================================

if (empty($cart_products)) {

    $_SESSION['cart'] = [];

    header("Location: cart.php");

    exit;
}


// =====================================================
// XỬ LÝ ĐẶT HÀNG
// =====================================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {


    $full_name =
        trim($_POST['full_name'] ?? "");

    $phone =
        trim($_POST['phone'] ?? "");

    $address =
        trim($_POST['address'] ?? "");

    $payment_method =
        $_POST['payment_method'] ?? "cod";


    // =================================================
    // KIỂM TRA DỮ LIỆU
    // =================================================

    if ($full_name === "") {

        $error = "Vui lòng nhập họ và tên.";

    }

    elseif ($phone === "") {

        $error = "Vui lòng nhập số điện thoại.";

    }

    elseif (!preg_match('/^[0-9]{9,11}$/', $phone)) {

        $error = "Số điện thoại không hợp lệ.";

    }

    elseif ($address === "") {

        $error = "Vui lòng nhập địa chỉ nhận hàng.";

    }

    else {


        // =================================================
        // TRANSACTION
        // =================================================

        $conn->begin_transaction();


        try {


            // =================================================
            // TẠO ĐƠN HÀNG
            // =================================================

            $sql_order = "
    INSERT INTO orders
    (
        user_id,
        full_name,
        phone,
        address,
        total_amount,
        payment_method,
        status
    )
    VALUES
    (
        ?,
        ?,
        ?,
        ?,
        ?,
        ?,
        ?
    )
";


            $status = "pending";


            $stmt_order =
                $conn->prepare($sql_order);


            if (!$stmt_order) {

                throw new Exception(
                    "Lỗi chuẩn bị đơn hàng: " .
                    $conn->error
                );

            }


           $stmt_order->bind_param(
    "isssdss",
    $user_id,
    $full_name,
    $phone,
    $address,
    $total,
    $payment_method,
    $status
);


            if (!$stmt_order->execute()) {

                throw new Exception(
                    "Lỗi tạo đơn hàng: " .
                    $stmt_order->error
                );

            }


            // =================================================
            // ID ĐƠN HÀNG
            // =================================================

            $order_id =
                $conn->insert_id;


            $stmt_order->close();


            if ($order_id <= 0) {

                throw new Exception(
                    "Không lấy được mã đơn hàng."
                );

            }


            // =================================================
            // THÊM ORDER ITEMS
            // =================================================

            $sql_item = "
                INSERT INTO order_items
                (
                    order_id,
                    product_id,
                    quantity,
                    price,
                    subtotal
                )
                VALUES
                (
                    ?,
                    ?,
                    ?,
                    ?,
                    ?
                )
            ";


            $stmt_item =
                $conn->prepare($sql_item);


            if (!$stmt_item) {

                throw new Exception(
                    "Lỗi chuẩn bị chi tiết đơn hàng: " .
                    $conn->error
                );

            }


            foreach (
                $cart_products
                as $product
            ) {

                $product_id =
                    (int) $product['id'];

                $quantity =
                    (int) $product['quantity'];

                $price =
                    (float) $product['cart_price'];

                $subtotal =
                    (float) $product['subtotal'];


                $stmt_item->bind_param(
                    "iiidd",
                    $order_id,
                    $product_id,
                    $quantity,
                    $price,
                    $subtotal
                );


                if (!$stmt_item->execute()) {

                    throw new Exception(
                        "Lỗi lưu sản phẩm trong đơn hàng: " .
                        $stmt_item->error
                    );

                }

            }


            $stmt_item->close();


            // =================================================
            // HOÀN TẤT DATABASE
            // =================================================

            $conn->commit();


            // =================================================
            // XÓA GIỎ HÀNG
            // =================================================

            $_SESSION['cart'] = [];


            // =================================================
            // LƯU ORDER ID
            // =================================================

            $_SESSION['last_order_id'] =
                $order_id;


            // =================================================
            // CHUYỂN TRANG
            // =================================================

            header("Location: /HomeNest/order-success.php?id=" . $order_id);
            exit;


        } catch (Exception $e) {


            // =================================================
            // HỦY TRANSACTION
            // =================================================

            $conn->rollback();


            $error =
                $e->getMessage();

        }

    }

}


// =====================================================
// HEADER
// =====================================================

include "includes/header.php";

?>


<section class="section checkout-section">

    <div class="container">


        <div class="section-title">

            <h2>
                Thanh toán
            </h2>

            <p>
                Kiểm tra thông tin trước khi đặt hàng.
            </p>

        </div>


        <?php if ($error !== ""): ?>

            <div class="checkout-error">

                <?php
                echo htmlspecialchars($error);
                ?>

            </div>

        <?php endif; ?>


        <form
            action="checkout.php"
            method="POST"
            class="checkout-form"
        >

            <div class="checkout-layout">


                <!-- =================================================
                     THÔNG TIN NHẬN HÀNG
                ================================================= -->

                <div class="checkout-info">

                    <h3>
                        Thông tin nhận hàng
                    </h3>


                    <div class="form-group">

                        <label>
                            Họ và tên *
                        </label>

                        <input
                            type="text"
                            name="full_name"
                            value="<?php
                                echo htmlspecialchars(
                                    $full_name
                                );
                            ?>"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label>
                            Số điện thoại *
                        </label>

                        <input
                            type="text"
                            name="phone"
                            value="<?php
                                echo htmlspecialchars(
                                    $phone
                                );
                            ?>"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label>
                            Địa chỉ nhận hàng *
                        </label>

                        <textarea
                            name="address"
                            rows="4"
                            required
                        ><?php
                            echo htmlspecialchars(
                                $address
                            );
                        ?></textarea>

                    </div>


                    <h3 class="payment-title">
                        Phương thức thanh toán
                    </h3>


                    <div class="payment-methods">

    <!-- COD -->

    <label class="payment-option">

        <input
            type="radio"
            name="payment_method"
            value="cod"
            checked
            onchange="toggleQRPayment()"
        >

        <span>

            <strong>
                💵 Thanh toán khi nhận hàng
            </strong>

            <small>
                Bạn thanh toán khi nhận được sản phẩm.
            </small>

        </span>

    </label>


    <!-- QR -->

    <label class="payment-option">

    <input
        type="radio"
        name="payment_method"
        value="qr"
        onchange="toggleQRPayment()"
    >

    <span>
        <strong>📱 Thanh toán qua QR</strong>

        <small>
            Quét mã QR để chuyển khoản.
        </small>
    </span>

</label>


    <!-- QR PAYMENT -->

    <div
        id="qr-payment-box"
        class="qr-payment-box"
        style="display: none;"
    >

        <div class="qr-title">

            <strong>
                📱 Quét mã QR để thanh toán
            </strong>

            <p>
                Sử dụng ứng dụng ngân hàng để quét mã QR bên dưới.
            </p>

        </div>


        <div class="qr-image">

            <img
                src="https://img.vietqr.io/image/MB-0356244695-compact2.png?amount=<?php echo (int)$total; ?>&addInfo=HOMENEST%20THANHTOAN&accountName=NGUYEN%20VIET%20ANH"
                alt="Mã QR thanh toán MB Bank"
            >

        </div>


        <div class="qr-info">

            <div class="qr-info-row">

                <span>
                    Ngân hàng
                </span>

                <strong>
                    MB Bank
                </strong>

            </div>


            <div class="qr-info-row">

                <span>
                    Số tài khoản
                </span>

                <strong>
                    0356244695
                </strong>

            </div>


            <div class="qr-info-row">

                <span>
                    Chủ tài khoản
                </span>

                <strong>
                    NGUYEN VIET ANH
                </strong>

            </div>


            <div class="qr-info-row">

                <span>
                    Số tiền
                </span>

                <strong class="qr-price">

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


            <div class="qr-info-row">

                <span>
                    Nội dung
                </span>

                <strong>
                    HOMENEST THANHTOAN
                </strong>

            </div>

        </div>


        <div class="qr-note">

            ⚠️ Vui lòng kiểm tra đúng số tiền và thông tin
            người nhận trước khi chuyển khoản.

        </div>

    </div>

</div>


                </div>


                <!-- =================================================
                     ĐƠN HÀNG
                ================================================= -->

                <div class="checkout-summary">

                    <h3>
                        Đơn hàng của bạn
                    </h3>


                    <?php foreach (
                        $cart_products
                        as $product
                    ): ?>

                        <div class="checkout-product">


                            <div class="checkout-product-image">

                                <img
                                    src="assets/images/<?php
                                        echo htmlspecialchars(
                                            $product['image']
                                        );
                                    ?>"
                                    alt="<?php
                                        echo htmlspecialchars(
                                            $product['name']
                                        );
                                    ?>"
                                    onerror="this.src='assets/images/no-image.jpg';"
                                >

                            </div>


                            <div class="checkout-product-info">

                                <h4>

                                    <?php
                                    echo htmlspecialchars(
                                        $product['name']
                                    );
                                    ?>

                                </h4>

                                <span>

                                    <?php
                                    echo $product['quantity'];
                                    ?>

                                    ×

                                    <?php
                                    echo number_format(
                                        $product['cart_price'],
                                        0,
                                        ',',
                                        '.'
                                    );
                                    ?>

                                    ₫

                                </span>

                            </div>


                            <strong>

                                <?php
                                echo number_format(
                                    $product['subtotal'],
                                    0,
                                    ',',
                                    '.'
                                );
                                ?>

                                ₫

                            </strong>


                        </div>

                    <?php endforeach; ?>


                    <div class="checkout-line"></div>


                    <div class="checkout-total">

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
                        class="btn checkout-submit"
                    >
                        ĐẶT HÀNG
                    </button>


                    <a
                        href="cart.php"
                        class="checkout-back"
                    >
                        ← Quay lại giỏ hàng
                    </a>


                </div>

            </div>

        </form>

    </div>

</section>

<script>

function toggleQRPayment() {

    const qrBox = document.getElementById('qr-payment-box');

    const qrRadio = document.querySelector(
        'input[name="payment_method"][value="qr"]'
    );


    if (qrRadio.checked) {

        qrBox.style.display = 'block';

    } else {

        qrBox.style.display = 'none';

    }

}

</script>
<?php

include "includes/footer.php";

?>