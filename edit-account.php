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
// USER ID
// =====================================================

$user_id = (int)$_SESSION['user_id'];


// =====================================================
// BIẾN
// =====================================================

$error = "";
$success = "";


// =====================================================
// LẤY THÔNG TIN HIỆN TẠI
// =====================================================

$sql = "
    SELECT
        id,
        full_name,
        email,
        phone,
        address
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
// GIÁ TRỊ BAN ĐẦU
// =====================================================

$full_name = $user['full_name'];
$email = $user['email'];
$phone = $user['phone'];
$address = $user['address'];


// =====================================================
// XỬ LÝ CẬP NHẬT
// =====================================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim(
        $_POST['full_name'] ?? ""
    );

    $phone = trim(
        $_POST['phone'] ?? ""
    );

    $address = trim(
        $_POST['address'] ?? ""
    );


    // =================================================
    // KIỂM TRA
    // =================================================

    if ($full_name === "") {

        $error =
            "Vui lòng nhập họ và tên.";

    } elseif (strlen($full_name) < 2) {

        $error =
            "Họ và tên phải có ít nhất 2 ký tự.";

    } elseif ($phone === "") {

        $error =
            "Vui lòng nhập số điện thoại.";

    } elseif (!preg_match(
        '/^[0-9]{9,11}$/',
        $phone
    )) {

        $error =
            "Số điện thoại không hợp lệ.";

    } elseif ($address === "") {

        $error =
            "Vui lòng nhập địa chỉ.";

    } else {


        // =================================================
        // CẬP NHẬT DATABASE
        // =================================================

        $update_sql = "
            UPDATE users
            SET
                full_name = ?,
                phone = ?,
                address = ?
            WHERE id = ?
        ";

        $update_stmt =
            $conn->prepare($update_sql);

        $update_stmt->bind_param(
            "sssi",
            $full_name,
            $phone,
            $address,
            $user_id
        );


        if ($update_stmt->execute()) {


            // =================================================
            // CẬP NHẬT SESSION
            // =================================================

            $_SESSION['user_name'] =
                $full_name;

            $_SESSION['user_phone'] =
                $phone;

            $_SESSION['user_address'] =
                $address;


            $success =
                "Cập nhật thông tin thành công.";

        } else {

            $error =
                "Không thể cập nhật thông tin. Vui lòng thử lại.";

        }


        $update_stmt->close();

    }

}


// =====================================================
// HEADER
// =====================================================

include "includes/header.php";

?>


<section class="section account-edit-section">

    <div class="container">


        <!-- =================================================
             TIÊU ĐỀ
        ================================================= -->

        <div class="section-title">

            <h2>
                Chỉnh sửa thông tin
            </h2>

            <p>
                Cập nhật thông tin cá nhân của bạn.
            </p>

        </div>


        <!-- =================================================
             FORM
        ================================================= -->

        <div class="account-edit-box">


            <?php if ($success !== ""): ?>

                <div class="account-success">

                    <?php

                    echo htmlspecialchars(
                        $success
                    );

                    ?>

                </div>

            <?php endif; ?>


            <?php if ($error !== ""): ?>

                <div class="account-error">

                    <?php

                    echo htmlspecialchars(
                        $error
                    );

                    ?>

                </div>

            <?php endif; ?>


            <form
                action="edit-account.php"
                method="POST"
                class="account-edit-form"
            >


                <!-- =================================================
                     HỌ TÊN
                ================================================= -->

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
                        maxlength="100"
                        required
                    >

                </div>


                <!-- =================================================
                     EMAIL
                ================================================= -->

                <div class="form-group">

                    <label>
                        Email
                    </label>

                    <input
                        type="email"
                        value="<?php
                            echo htmlspecialchars(
                                $email
                            );
                        ?>"
                        disabled
                    >

                    <small>
                        Email không thể thay đổi.
                    </small>

                </div>


                <!-- =================================================
                     SỐ ĐIỆN THOẠI
                ================================================= -->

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
                        maxlength="11"
                        placeholder="Nhập số điện thoại"
                        required
                    >

                </div>


                <!-- =================================================
                     ĐỊA CHỈ
                ================================================= -->

                <div class="form-group">

                    <label>
                        Địa chỉ *
                    </label>

                    <textarea
                        name="address"
                        rows="4"
                        maxlength="255"
                        placeholder="Nhập địa chỉ nhận hàng"
                        required
                    ><?php

                    echo htmlspecialchars(
                        $address
                    );

                    ?></textarea>

                </div>


                <!-- =================================================
                     BUTTON
                ================================================= -->

                <div class="account-edit-actions">

                    <a
                        href="account.php"
                        class="account-cancel"
                    >
                        Hủy
                    </a>

                    <button
                        type="submit"
                        class="btn account-save"
                    >
                        Lưu thay đổi
                    </button>

                </div>


            </form>


        </div>


    </div>

</section>


<?php

include "includes/footer.php";

?>