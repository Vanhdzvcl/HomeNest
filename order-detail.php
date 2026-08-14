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


$user_id = (int) $_SESSION['user_id'];


// =====================================================
// LẤY ID ĐƠN HÀNG
// =====================================================

$order_id = isset($_GET['id'])
    ? (int) $_GET['id']
    : 0;


if ($order_id <= 0) {

    header("Location: account.php");
    exit;

}


// =====================================================
// LẤY THÔNG TIN ĐƠN HÀNG
// =====================================================

$sql = "
    SELECT
        id,
        user_id,
        total_amount,
        status,
        full_name,
        phone,
        address,
        created_at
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
// LẤY CHI TIẾT SẢN PHẨM
// =====================================================

$item_sql = "
    SELECT
        order_items.id,
        order_items.product_id,
        order_items.quantity,
        order_items.price,
        order_items.subtotal,
        products.name,
        products.image
    FROM order_items

    LEFT JOIN products
        ON order_items.product_id = products.id

    WHERE order_items.order_id = ?

    ORDER BY order_items.id ASC
";


$item_stmt = $conn->prepare($item_sql);

$item_stmt->bind_param(
    "i",
    $order_id
);

$item_stmt->execute();

$item_result = $item_stmt->get_result();


// =====================================================
// HÀM TRẠNG THÁI
// =====================================================

function getOrderStatusText($status)
{

    switch ($status) {

        case "pending":
            return "Chờ xử lý";

        case "processing":
            return "Đang xử lý";

        case "shipping":
            return "Đang giao hàng";

        case "completed":
            return "Đã giao hàng";

        case "cancelled":
            return "Đã hủy";

        default:
            return $status;

    }

}


// =====================================================
// CLASS TRẠNG THÁI
// =====================================================

function getOrderStatusClassDetail($status)
{

    switch ($status) {

        case "pending":
            return "status-pending";

        case "processing":
            return "status-processing";

        case "shipping":
            return "status-shipping";

        case "completed":
            return "status-completed";

        case "cancelled":
            return "status-cancelled";

        default:
            return "";

    }

}


// =====================================================
// HEADER
// =====================================================

include "includes/header.php";

?>


<section class="section order-detail-section">

    <div class="container">


        <!-- =================================================
             TIÊU ĐỀ
        ================================================= -->

        <div class="section-title">

            <h2>
                Chi tiết đơn hàng
            </h2>

            <p>

                Đơn hàng #

                <?php
                echo $order_id;
                ?>

            </p>

        </div>


        <!-- =================================================
             HEADER ĐƠN HÀNG
        ================================================= -->

        <div class="order-detail-card">


            <div class="order-detail-header">


                <div>

                    <span>
                        Mã đơn hàng
                    </span>

                    <strong>
                        #<?php echo $order_id; ?>
                    </strong>

                </div>


                <div>

                    <span>
                        Ngày đặt
                    </span>

                    <strong>

                        <?php

                        echo date(
                            "d/m/Y H:i",
                            strtotime(
                                $order['created_at']
                            )
                        );

                        ?>

                    </strong>

                </div>


                <div>

                    <span>
                        Trạng thái
                    </span>

                    <strong>

                        <span
                            class="order-status <?php
                                echo getOrderStatusClassDetail(
                                    $order['status']
                                );
                            ?>"
                        >

                            <?php

                            echo htmlspecialchars(
                                getOrderStatusText(
                                    $order['status']
                                )
                            );

                            ?>

                        </span>

                    </strong>

                </div>


            </div>


            <!-- =================================================
                 THÔNG TIN NHẬN HÀNG
            ================================================= -->

            <div class="order-shipping">


                <h3>
                    Thông tin nhận hàng
                </h3>


                <div class="shipping-grid">


                    <div>

                        <span>
                            Họ và tên
                        </span>

                        <strong>

                            <?php

                            echo htmlspecialchars(
                                $order['full_name']
                            );

                            ?>

                        </strong>

                    </div>


                    <div>

                        <span>
                            Số điện thoại
                        </span>

                        <strong>

                            <?php

                            echo htmlspecialchars(
                                $order['phone']
                            );

                            ?>

                        </strong>

                    </div>


                    <div class="shipping-address">

                        <span>
                            Địa chỉ nhận hàng
                        </span>

                        <strong>

                            <?php

                            echo nl2br(
                                htmlspecialchars(
                                    $order['address']
                                )
                            );

                            ?>

                        </strong>

                    </div>


                </div>


            </div>


            <!-- =================================================
                 SẢN PHẨM
            ================================================= -->

            <div class="order-products">


                <h3>
                    Sản phẩm đã đặt
                </h3>


                <div class="order-product-list">


                    <?php while (
                        $item = $item_result->fetch_assoc()
                    ): ?>


                        <div class="order-product-item">


                            <!-- ẢNH -->

                            <div class="order-product-image">

                                <img
                                    src="assets/images/<?php
                                        echo htmlspecialchars(
                                            $item['image'] ?? ''
                                        );
                                    ?>"
                                    alt="<?php
                                        echo htmlspecialchars(
                                            $item['name'] ?? 'Sản phẩm'
                                        );
                                    ?>"
                                    onerror="this.src='assets/images/no-image.jpg';"
                                >

                            </div>


                            <!-- THÔNG TIN -->

                            <div class="order-product-info">


                                <h4>

                                    <?php

                                    echo htmlspecialchars(
                                        $item['name']
                                        ?? 'Sản phẩm đã xóa'
                                    );

                                    ?>

                                </h4>


                                <p>

                                    Số lượng:

                                    <strong>

                                        <?php
                                        echo (int)$item['quantity'];
                                        ?>

                                    </strong>

                                </p>


                                <span>

                                    Đơn giá:

                                    <?php

                                    echo number_format(
                                        $item['price'],
                                        0,
                                        ',',
                                        '.'
                                    );

                                    ?>

                                    ₫

                                </span>


                            </div>


                            <!-- THÀNH TIỀN -->

                            <div class="order-product-subtotal">

                                <span>
                                    Thành tiền
                                </span>

                                <strong>

                                    <?php

                                    echo number_format(
                                        $item['subtotal'],
                                        0,
                                        ',',
                                        '.'
                                    );

                                    ?>

                                    ₫

                                </strong>

                            </div>


                        </div>


                    <?php endwhile; ?>


                </div>


            </div>


            <!-- =================================================
                 TỔNG TIỀN
            ================================================= -->

            <div class="order-detail-total">

                <span>
                    Tổng cộng
                </span>

                <strong>

                    <?php

                    echo number_format(
                        $order['total_amount'],
                        0,
                        ',',
                        '.'
                    );

                    ?>

                    ₫

                </strong>

            </div>


            <!-- =================================================
                 BUTTON
            ================================================= -->

            <div class="order-detail-actions">


                <a
                    href="account.php"
                    class="btn"
                >

                    ← Quay lại

                </a>


                <?php if ($order['status'] === 'pending'): ?>

                    <button
                        type="button"
                        class="order-cancel-link"
                        onclick="openCancelModal(<?php echo $order['id']; ?>)"
                    >
                        Hủy đơn hàng
                    </button>

                <?php endif; ?>


                <a
                    href="products.php"
                    class="order-continue"
                >

                    Tiếp tục mua sắm

                </a>


            </div>


        </div>


    </div>

</section>


<!-- =====================================================
     POPUP XÁC NHẬN HỦY ĐƠN
===================================================== -->

<div
    id="cancelModal"
    class="cancel-modal"
>

    <!-- LỚP NỀN -->

    <div
        class="cancel-modal-overlay"
        onclick="closeCancelModal()"
    ></div>


    <!-- HỘP POPUP -->

    <div class="cancel-modal-box">


        <!-- NÚT ĐÓNG -->

        <button
            type="button"
            class="cancel-modal-close"
            onclick="closeCancelModal()"
        >
            ×
        </button>


        <!-- ICON -->

        <div class="cancel-modal-icon">
            !
        </div>


        <!-- TIÊU ĐỀ -->

        <h3>
            Hủy đơn hàng?
        </h3>


        <!-- NỘI DUNG -->

        <p>
            Bạn có chắc chắn muốn hủy đơn hàng này không?
        </p>


        <!-- BUTTON -->

        <div class="cancel-modal-actions">


            <button
                type="button"
                class="cancel-modal-back"
                onclick="closeCancelModal()"
            >
                Quay lại
            </button>


            <a
                id="confirmCancelButton"
                href="#"
                class="cancel-modal-confirm"
            >
                Hủy đơn hàng
            </a>


        </div>


    </div>

</div>


<!-- =====================================================
     JAVASCRIPT POPUP
===================================================== -->

<script>

function openCancelModal(orderId)
{

    const modal =
        document.getElementById("cancelModal");


    const confirmButton =
        document.getElementById(
            "confirmCancelButton"
        );


    confirmButton.href =
        "cancel-order.php?id=" + orderId;


    modal.classList.add("active");


    document.body.classList.add(
        "modal-open"
    );

}


function closeCancelModal()
{

    const modal =
        document.getElementById("cancelModal");


    modal.classList.remove("active");


    document.body.classList.remove(
        "modal-open"
    );

}


// =====================================================
// NHẤN ESC ĐỂ ĐÓNG
// =====================================================

document.addEventListener(
    "keydown",
    function(event)
    {

        if (event.key === "Escape") {

            closeCancelModal();

        }

    }
);

</script>
<!-- =====================================================
     POPUP XÁC NHẬN HỦY ĐƠN HÀNG
===================================================== -->

<div id="cancelModal" class="cancel-modal">

    <div class="cancel-modal-overlay"
         onclick="closeCancelModal()">
    </div>

    <div class="cancel-modal-box">

        <button
            type="button"
            class="cancel-modal-close"
            onclick="closeCancelModal()"
        >
            ×
        </button>

        <div class="cancel-modal-icon">
            !
        </div>

        <h3>
            Hủy đơn hàng?
        </h3>

        <p>
            Bạn có chắc muốn hủy đơn hàng này không?
        </p>

        <div class="cancel-modal-actions">

            <button
                type="button"
                class="cancel-modal-back"
                onclick="closeCancelModal()"
            >
                Không, giữ lại
            </button>

            <a
                id="confirmCancelButton"
                href="#"
                class="cancel-modal-confirm"
            >
                Có, hủy đơn hàng
            </a>

        </div>

    </div>

</div>


<script>

function openCancelModal(orderId)
{
    const modal =
        document.getElementById("cancelModal");

    const confirmButton =
        document.getElementById("confirmCancelButton");


    confirmButton.href =
        "cancel-order.php?id=" + orderId;


    modal.classList.add("show");

    document.body.classList.add("modal-open");
}


function closeCancelModal()
{
    const modal =
        document.getElementById("cancelModal");

    modal.classList.remove("show");

    document.body.classList.remove("modal-open");
}


// Nhấn ESC để đóng

document.addEventListener(
    "keydown",
    function(event)
    {

        if (event.key === "Escape") {

            closeCancelModal();

        }

    }
);

</script>


<?php

$item_stmt->close();

include "includes/footer.php";

?>

<?php

$item_stmt->close();

include "includes/footer.php";

?>