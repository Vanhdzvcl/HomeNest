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
// KHỞI TẠO
// =====================================================

$error = "";

$email = "";


// =====================================================
// XỬ LÝ ĐĂNG NHẬP
// =====================================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {


    // -------------------------------------------------
    // LẤY DỮ LIỆU FORM
    // -------------------------------------------------

    $email = trim(
        $_POST['email'] ?? ""
    );

    $password =
        $_POST['password'] ?? "";


    // -------------------------------------------------
    // KIỂM TRA DỮ LIỆU
    // -------------------------------------------------

    if ($email === "") {

        $error =
            "Vui lòng nhập email.";

    }

    elseif (!filter_var(
        $email,
        FILTER_VALIDATE_EMAIL
    )) {

        $error =
            "Email không hợp lệ.";

    }

    elseif ($password === "") {

        $error =
            "Vui lòng nhập mật khẩu.";

    }

    else {


        // -------------------------------------------------
        // TÌM TÀI KHOẢN
        // -------------------------------------------------

        $sql = "
            SELECT
                id,
                full_name,
                email,
                password,
                phone,
                address,
                role
            FROM users
            WHERE email = ?
            LIMIT 1
        ";


        $stmt = $conn->prepare($sql);


        if (!$stmt) {

            $error =
                "Không thể thực hiện đăng nhập.";

        }

        else {


            $stmt->bind_param(
                "s",
                $email
            );


            $stmt->execute();


            $result =
                $stmt->get_result();


            // -------------------------------------------------
            // KIỂM TRA TÀI KHOẢN
            // -------------------------------------------------

            if ($result->num_rows === 1) {


                $user =
                    $result->fetch_assoc();


                // -------------------------------------------------
                // KIỂM TRA MẬT KHẨU
                // -------------------------------------------------

                if (
                    password_verify(
                        $password,
                        $user['password']
                    )
                ) {


                    // -------------------------------------------------
                    // TẠO SESSION
                    // -------------------------------------------------

                    $_SESSION['user_id'] =
                        (int)$user['id'];


                    $_SESSION['user_name'] =
                        $user['full_name'];


                    $_SESSION['user_email'] =
                        $user['email'];


                    $_SESSION['user_phone'] =
                        $user['phone'];


                    $_SESSION['user_address'] =
                        $user['address'];


                    $_SESSION['user_role'] =
                        $user['role'];


                    // -------------------------------------------------
                    // ĐĂNG NHẬP THÀNH CÔNG
                    // -------------------------------------------------

                    header(
                        "Location: index.php"
                    );

                    exit;


                }

                else {

                    $error =
                        "Email hoặc mật khẩu không đúng.";

                }


            }

            else {

                $error =
                    "Email hoặc mật khẩu không đúng.";

            }


            $stmt->close();

        }

    }

}


include "includes/header.php";

?>


<!-- =====================================================
     ĐĂNG NHẬP
===================================================== -->

<section class="section auth-section">

    <div class="container">


        <div class="auth-box">


            <!-- =================================================
                 TIÊU ĐỀ
            ================================================= -->

            <div class="auth-title">

                <span>
                    HOMENEST
                </span>

                <h1>
                    Đăng nhập
                </h1>

                <p>
                    Đăng nhập để tiếp tục mua sắm.
                </p>

            </div>



            <!-- =================================================
                 ĐĂNG KÝ THÀNH CÔNG
            ================================================= -->

            <?php if (
                isset($_GET['registered'])
            ): ?>

                <div class="auth-success">

                    Đăng ký tài khoản thành công.
                    Vui lòng đăng nhập.

                </div>

            <?php endif; ?>



            <!-- =================================================
                 THÔNG BÁO LỖI
            ================================================= -->

            <?php if (
                $error !== ""
            ): ?>

                <div class="auth-error">

                    <?php

                    echo htmlspecialchars(
                        $error
                    );

                    ?>

                </div>

            <?php endif; ?>



            <!-- =================================================
                 FORM ĐĂNG NHẬP
            ================================================= -->

            <form
                action="login.php"
                method="POST"
                class="auth-form"
            >


                <!-- EMAIL -->

                <div class="form-group">

                    <label>
                        Email *
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="<?php
                            echo htmlspecialchars(
                                $email
                            );
                        ?>"
                        placeholder="example@gmail.com"
                        maxlength="150"
                        required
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
                        placeholder="Nhập mật khẩu"
                        required
                    >

                </div>



                <!-- ĐĂNG NHẬP -->

                <button
                    type="submit"
                    class="btn auth-btn"
                >

                    ĐĂNG NHẬP

                </button>


            </form>



            <!-- =================================================
                 ĐĂNG KÝ
            ================================================= -->

            <div class="auth-footer">

                Chưa có tài khoản?

                <a href="register.php">

                    Đăng ký ngay

                </a>

            </div>


        </div>


    </div>

</section>



<?php

include "includes/footer.php";

?>