<?php

session_start();

include "config/database.php";


// =====================================================
// NẾU ĐÃ ĐĂNG NHẬP
// =====================================================

if (isset($_SESSION['user_id'])) {

    header("Location: index.php");
    exit;

}


// =====================================================
// XỬ LÝ ĐĂNG KÝ
// =====================================================

$error = "";

$full_name = "";
$email = "";
$phone = "";
$address = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST['full_name'] ?? "");
    $email = trim($_POST['email'] ?? "");
    $phone = trim($_POST['phone'] ?? "");
    $address = trim($_POST['address'] ?? "");
    $password = $_POST['password'] ?? "";
    $confirm_password = $_POST['confirm_password'] ?? "";


    // -------------------------------------------------
    // KIỂM TRA DỮ LIỆU
    // -------------------------------------------------

    if ($full_name === "") {

        $error = "Vui lòng nhập họ và tên.";

    } elseif ($email === "") {

        $error = "Vui lòng nhập email.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Email không hợp lệ.";

    } elseif ($password === "") {

        $error = "Vui lòng nhập mật khẩu.";

    } elseif (strlen($password) < 6) {

        $error = "Mật khẩu phải có ít nhất 6 ký tự.";

    } elseif ($password !== $confirm_password) {

        $error = "Mật khẩu xác nhận không khớp.";

    } else {


        // -------------------------------------------------
        // KIỂM TRA EMAIL ĐÃ TỒN TẠI
        // -------------------------------------------------

        $check_sql = "
            SELECT id
            FROM users
            WHERE email = ?
            LIMIT 1
        ";

        $check_stmt = $conn->prepare($check_sql);

        $check_stmt->bind_param(
            "s",
            $email
        );

        $check_stmt->execute();

        $check_result = $check_stmt->get_result();


        if ($check_result->num_rows > 0) {

            $error = "Email này đã được sử dụng.";

        } else {


            // -------------------------------------------------
            // MÃ HÓA MẬT KHẨU
            // -------------------------------------------------

            $hashed_password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );


            // -------------------------------------------------
            // THÊM USER
            // -------------------------------------------------

            $sql = "
                INSERT INTO users
                (
                    full_name,
                    email,
                    password,
                    phone,
                    address,
                    role
                )
                VALUES
                (?, ?, ?, ?, ?, 'customer')
            ";


            $stmt = $conn->prepare($sql);

            $stmt->bind_param(
                "sssss",
                $full_name,
                $email,
                $hashed_password,
                $phone,
                $address
            );


            if ($stmt->execute()) {

                // Đăng ký thành công
                header(
                    "Location: login.php?registered=1"
                );

                exit;

            } else {

                $error =
                    "Đăng ký thất bại: " .
                    $stmt->error;

            }

        }

    }

}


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
                    Tạo tài khoản
                </h1>

                <p>
                    Đăng ký tài khoản để tiếp tục mua sắm.
                </p>

            </div>


            <?php if ($error !== ""): ?>

                <div class="auth-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>

            <?php endif; ?>


            <form
                action="register.php"
                method="POST"
                class="auth-form"
            >


                <!-- HỌ TÊN -->

                <div class="form-group">

                    <label>
                        Họ và tên *
                    </label>

                    <input
                        type="text"
                        name="full_name"
                        value="<?php echo htmlspecialchars($full_name); ?>"
                        placeholder="Nhập họ và tên"
                        maxlength="100"
                        required
                    >

                </div>


                <!-- EMAIL -->

                <div class="form-group">

                    <label>
                        Email *
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="<?php echo htmlspecialchars($email); ?>"
                        placeholder="example@gmail.com"
                        maxlength="150"
                        required
                    >

                </div>


                <!-- SỐ ĐIỆN THOẠI -->

                <div class="form-group">

                    <label>
                        Số điện thoại
                    </label>

                    <input
                        type="text"
                        name="phone"
                        value="<?php echo htmlspecialchars($phone); ?>"
                        placeholder="09xxxxxxxx"
                        maxlength="20"
                    >

                </div>


                <!-- ĐỊA CHỈ -->

                <div class="form-group">

                    <label>
                        Địa chỉ
                    </label>

                    <input
                        type="text"
                        name="address"
                        value="<?php echo htmlspecialchars($address); ?>"
                        placeholder="Số nhà, đường, phường/xã..."
                        maxlength="255"
                    >

                </div>


                <!-- MẬT KHẨU -->

                <div class="form-group">

                    <label>
                        Mật khẩu *
                    </label>

                    <input
                        type="password"
                        name="password"
                        placeholder="Ít nhất 6 ký tự"
                        required
                    >

                </div>


                <!-- NHẬP LẠI MẬT KHẨU -->

                <div class="form-group">

                    <label>
                        Nhập lại mật khẩu *
                    </label>

                    <input
                        type="password"
                        name="confirm_password"
                        placeholder="Nhập lại mật khẩu"
                        required
                    >

                </div>


                <!-- BUTTON -->

                <button
                    type="submit"
                    class="btn auth-btn"
                >
                    ĐĂNG KÝ
                </button>


            </form>


            <div class="auth-footer">

                Đã có tài khoản?

                <a href="login.php">
                    Đăng nhập
                </a>

            </div>


        </div>

    </div>

</section>


<?php

include "includes/footer.php";

?>