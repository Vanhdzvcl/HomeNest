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
// USER HIỆN TẠI
// =====================================================

$user_id = (int) $_SESSION['user_id'];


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
// CẬP NHẬT THÔNG TIN
// =====================================================

$error = "";

$success = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {


    $full_name =
        trim($_POST['full_name'] ?? "");

    $phone =
        trim($_POST['phone'] ?? "");

    $address =
        trim($_POST['address'] ?? "");


    // -------------------------------------------------
    // KIỂM TRA
    // -------------------------------------------------

    if ($full_name === "") {

        $error =
            "Vui lòng nhập họ và tên.";

    }

    elseif ($phone !== "" &&
           !preg_match('/^[0-9]{9,11}$/', $phone)) {

        $error =
            "Số điện thoại không hợp lệ.";

    }

    else {


        // -------------------------------------------------
        // UPDATE USER
        // -------------------------------------------------

        $update_sql = "
            UPDATE users
            SET
                full_name = ?,
                phone = ?,
                address = ?
            WHERE id = ?
        ";


        $update_stmt =
            $conn->prepare(
                $update_sql
            );


        $update_stmt->bind_param(
            "sssi",
            $full_name,
            $phone,
            $address,
            $user_id
        );


        if ($update_stmt->execute()) {


            // -------------------------------------------------
            // CẬP NHẬT SESSION
            // -------------------------------------------------

            $_SESSION['user_name'] =
                $full_name;

            $_SESSION['user_phone'] =
                $phone;

            $_SESSION['user_address'] =
                $address;


            $success =
                "Cập nhật thông tin thành công.";


            // Lấy lại dữ liệu
            $user['full_name'] =
                $full_name;

            $user['phone'] =
                $phone;

            $user['address'] =
                $address;


        } else {

            $error =
                "Không thể cập nhật thông tin.";

        }


        $update_stmt->close();

    }

}


$stmt->close();


include "includes/header.php";

?>


<section class="section auth-section">

    <div class="container">


        <div class="auth-box">


            <div class="auth-title">

                <span>
                    HOMENEST
                </span>

                <h1>
                    Tài khoản của tôi
                </h1>

                <p>
                    Quản lý thông tin cá nhân của bạn.
                </p>

            </div>


            <?php if ($success !== ""): ?>

                <div class="auth-success">

                    <?php
                    echo htmlspecialchars(
                        $success
                    );
                    ?>

                </div>

            <?php endif; ?>


            <?php if ($error !== ""): ?>

                <div class="auth-error">

                    <?php
                    echo htmlspecialchars(
                        $error
                    );
                    ?>

                </div>

            <?php endif; ?>


            <form
                action="profile.php"
                method="POST"
                class="auth-form"
            >


                <!-- HỌ TÊN -->

                <div class="form-group">

                    <label>
                        Họ và tên
                    </label>

                    <input
                        type="text"
                        name="full_name"
                        value="<?php
                            echo htmlspecialchars(
                                $user['full_name']
                            );
                        ?>"
                        required
                    >

                </div>


                <!-- EMAIL -->

                <div class="form-group">

                    <label>
                        Email
                    </label>

                    <input
                        type="email"
                        value="<?php
                            echo htmlspecialchars(
                                $user['email']
                            );
                        ?>"
                        disabled
                    >

                    <small>
                        Email không thể thay đổi.
                    </small>

                </div>


                <!-- SỐ ĐIỆN THOẠI -->

                <div class="form-group">

                    <label>
                        Số điện thoại
                    </label>

                    <input
                        type="text"
                        name="phone"
                        value="<?php
                            echo htmlspecialchars(
                                $user['phone'] ?? ""
                            );
                        ?>"
                        placeholder="Nhập số điện thoại"
                    >

                </div>


                <!-- ĐỊA CHỈ -->

                <div class="form-group">

                    <label>
                        Địa chỉ
                    </label>

                    <textarea
                        name="address"
                        rows="4"
                        placeholder="Nhập địa chỉ nhận hàng"
                    ><?php
                        echo htmlspecialchars(
                            $user['address'] ?? ""
                        );
                    ?></textarea>

                </div>


                <!-- BUTTON -->

                <button
                    type="submit"
                    class="btn auth-btn"
                >

                    LƯU THÔNG TIN

                </button>


            </form>


            <div class="auth-footer">

                <a href="index.php">
                    ← Về trang chủ
                </a>

            </div>


        </div>

    </div>

</section>


<?php

include "includes/footer.php";

?>