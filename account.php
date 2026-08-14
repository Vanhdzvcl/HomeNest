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
// LẤY USER ID
// =====================================================

$user_id = (int)$_SESSION['user_id'];


// =====================================================
// LẤY THÔNG TIN USER
// =====================================================

$sql = "
    SELECT
        id,
        full_name,
        email,
        phone,
        address,
        role,
        created_at
    FROM users
    WHERE id = ?
    LIMIT 1
";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "i",
    $user_id
);

$stmt->execute();

$result = $stmt->get_result();


// =====================================================
// KIỂM TRA USER
// =====================================================

if ($result->num_rows !== 1) {

    session_destroy();

    header("Location: login.php");

    exit;

}


$user = $result->fetch_assoc();


// =====================================================
// LẤY ĐƠN HÀNG CỦA USER
// =====================================================

$order_sql = "
    SELECT
        id,
        total_amount,
        status,
        created_at
    FROM orders
    WHERE user_id = ?
    AND status != 'cancelled'
    ORDER BY id DESC
";
$order_stmt = $conn->prepare($order_sql);

$order_stmt->bind_param(
    "i",
    $user_id
);

$order_stmt->execute();

$order_result = $order_stmt->get_result();


// =====================================================
// ĐẾM ĐƠN HÀNG
// =====================================================

$order_count = $order_result->num_rows;


// =====================================================
// HEADER
// =====================================================

include "includes/header.php";

?>


<section class="section account-section">

    <div class="container">


        <!-- =================================================
             TIÊU ĐỀ
        ================================================= -->

        <div class="section-title">

            <h2>
                Tài khoản của tôi
            </h2>

            <p>
                Quản lý thông tin và theo dõi đơn hàng của bạn.
            </p>

        </div>
<?php if (isset($_GET['cancelled'])): ?>

    <div class="account-success-message">
        ✓ Bạn đã hủy đơn hàng thành công!
    </div>

<?php endif; ?>


<?php if (isset($_GET['cancel_error'])): ?>

    <div class="account-error-message">
        Không thể hủy đơn hàng này.
    </div>

<?php endif; ?>


        <!-- =================================================
             THÔNG TIN TÀI KHOẢN
        ================================================= -->

        <div class="account-layout">


            <div class="account-info">


                <div class="account-card-title">

                    <h3>
                        Thông tin cá nhân
                    </h3>

                </div>


                <div class="account-info-row">

                    <span>
                        Họ và tên
                    </span>

                    <strong>
                        <?php

                        echo htmlspecialchars(
                            $user['full_name']
                        );

                        ?>
                    </strong>

                </div>


                <div class="account-info-row">

                    <span>
                        Email
                    </span>

                    <strong>
                        <?php

                        echo htmlspecialchars(
                            $user['email']
                        );

                        ?>
                    </strong>

                </div>


                <div class="account-info-row">

                    <span>
                        Số điện thoại
                    </span>

                    <strong>

                        <?php

                        echo !empty($user['phone'])
                            ? htmlspecialchars($user['phone'])
                            : "Chưa cập nhật";

                        ?>

                    </strong>

                </div>


                <div class="account-info-row">

                    <span>
                        Địa chỉ
                    </span>

                    <strong>

                        <?php

                        echo !empty($user['address'])
                            ? htmlspecialchars($user['address'])
                            : "Chưa cập nhật";

                        ?>

                    </strong>

                </div>


                <div class="account-info-row">

                    <span>
                        Loại tài khoản
                    </span>

                    <strong>

                        <?php

                        echo htmlspecialchars(
                            $user['role']
                        );

                        ?>

                    </strong>

                </div>


                <div class="account-actions">

    <a
        href="edit-account.php"
        class="btn account-edit"
    >
        Chỉnh sửa thông tin
    </a>

    <a
        href="logout.php"
        class="btn account-logout"
    >
        Đăng xuất
    </a>

</div>


            </div>



            <!-- =================================================
                 TÓM TẮT
            ================================================= -->

            <div class="account-summary">


                <div class="account-summary-item">

                    <span class="account-summary-icon">
                        👤
                    </span>

                    <div>

                        <strong>
                            Tài khoản
                        </strong>

                        <p>
                            Đang hoạt động
                        </p>

                    </div>

                </div>


                <div class="account-summary-item">

                    <span class="account-summary-icon">
                        📦
                    </span>

                    <div>

                        <strong>
                            Đơn hàng
                        </strong>

                        <p>
                            <?php echo $order_count; ?> đơn hàng
                        </p>

                    </div>

                </div>


                <a
                    href="products.php"
                    class="btn account-shopping"
                >
                    Tiếp tục mua sắm
                </a>


            </div>


        </div>



        <!-- =================================================
             ĐƠN HÀNG
        ================================================= -->

        <div class="account-orders">


            <div class="account-orders-header">

                <div>

                    <h3>
                        Đơn hàng của tôi
                    </h3>

                    <p>
                        Danh sách các đơn hàng bạn đã đặt.
                    </p>

                </div>

            </div>


            <?php if ($order_count === 0): ?>


                <!-- CHƯA CÓ ĐƠN -->

                <div class="empty-orders">

                    <div class="empty-orders-icon">
                        📦
                    </div>

                    <h3>
                        Bạn chưa có đơn hàng nào
                    </h3>

                    <p>
                        Hãy khám phá các sản phẩm nội thất của HomeNest.
                    </p>

                    <a
                        href="products.php"
                        class="btn"
                    >
                        Mua sắm ngay
                    </a>

                </div>


            <?php else: ?>


                <!-- DANH SÁCH ĐƠN -->
                 

                <div class="orders-table">


                    <div class="orders-table-header">

                        <span>
                            Mã đơn
                        </span>

                        <span>
                            Ngày đặt
                        </span>

                        <span>
                            Tổng tiền
                        </span>

                        <span>
                            Trạng thái
                        </span>

                        <span>
                            Chi tiết
                        </span>

                    </div>


                    <?php while ($order = $order_result->fetch_assoc()): ?>


                        <div class="orders-table-row">


                            <span>

                                #<?php

                                echo str_pad(
                                    $order['id'],
                                    5,
                                    "0",
                                    STR_PAD_LEFT
                                );

                                ?>

                            </span>


                            <span>

                                <?php

                                echo date(
                                    "d/m/Y",
                                    strtotime(
                                        $order['created_at']
                                    )
                                );

                                ?>

                            </span>


                            <span>

                                <?php

                                echo number_format(
                                    $order['total_amount'],
                                    0,
                                    ',',
                                    '.'
                                );

                                ?>

                                ₫

                            </span>


                            <span>

                                <?php

                                $status = $order['status'];


                                switch ($status) {

                                    case 'pending':
                                        $status_text =
                                            "Chờ xác nhận";
                                        break;

                                    case 'confirmed':
                                        $status_text =
                                            "Đã xác nhận";
                                        break;

                                    case 'shipping':
                                        $status_text =
                                            "Đang giao";
                                        break;

                                    case 'completed':
                                        $status_text =
                                            "Đã giao";
                                        break;

                                    case 'cancelled':
                                        $status_text =
                                            "Đã hủy";
                                        break;

                                    default:
                                        $status_text =
                                            $status;
                                        break;

                                }

                                ?>

                                <span
                                    class="order-status status-<?php echo htmlspecialchars($status); ?>"
                                >

                                    <?php

                                    echo htmlspecialchars(
                                        $status_text
                                    );

                                    ?>

                                </span>

                            </span>


                            <span>

                               <div class="order-actions">

                        <a
                            href="order-detail.php?id=<?php echo $order['id']; ?>"
                            class="order-detail-link"
                        >
                            Xem
                        </a>

                    </div>

                            </span>


                        </div>


                    <?php endwhile; ?>


                </div>


            <?php endif; ?>


        </div>


    </div>

</section>
</script>
<?php

include "includes/footer.php";

?>