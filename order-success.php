<?php

session_start();


// Kiểm tra mã đơn hàng
$order_id = isset($_GET['id'])
    ? (int)$_GET['id']
    : 0;

?>

<!DOCTYPE html>

<html lang="vi">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Đặt hàng thành công - HomeNest</title>

    <link
        rel="stylesheet"
        href="assets/css/style.css"
    >

</head>


<body>


<div
    style="
        min-height:100vh;
        display:flex;
        align-items:center;
        justify-content:center;
        background:#f7f5f2;
        padding:30px;
        box-sizing:border-box;
    "
>


    <div
        style="
            width:100%;
            max-width:600px;
            background:#ffffff;
            border-radius:16px;
            padding:50px 30px;
            text-align:center;
            box-shadow:0 10px 35px rgba(0,0,0,0.08);
        "
    >


        <div
            style="
                width:70px;
                height:70px;
                margin:0 auto 25px;
                border-radius:50%;
                background:#eaf6ed;
                color:#4c8a57;
                display:flex;
                align-items:center;
                justify-content:center;
                font-size:38px;
                font-weight:bold;
            "
        >
            ✓
        </div>


        <h1
            style="
                margin:0 0 15px;
                font-size:30px;
                color:#292621;
            "
        >
            Bạn đã đặt hàng thành công!!
        </h1>


        <p
            style="
                color:#777;
                font-size:16px;
                margin-bottom:25px;
            "
        >
            Cảm ơn bạn đã mua sắm tại HomeNest.
        </p>


        <?php if ($order_id > 0): ?>

            <div
                style="
                    background:#f7f5f2;
                    border-radius:8px;
                    padding:15px;
                    margin-bottom:30px;
                    color:#555;
                "
            >

                Mã đơn hàng:

                <strong
                    style="color:#8b6f47;"
                >
                    #<?php echo $order_id; ?>
                </strong>

            </div>

        <?php endif; ?>


        <a
            href="products.php"
            style="
                display:inline-block;
                padding:13px 25px;
                background:#292621;
                color:#ffffff;
                text-decoration:none;
                border-radius:8px;
                font-weight:600;
                margin:5px;
            "
        >
            Tiếp tục mua sắm
        </a>


        <a
            href="index.php"
            style="
                display:inline-block;
                padding:13px 25px;
                color:#555;
                text-decoration:none;
                margin:5px;
            "
        >
            Về trang chủ
        </a>


    </div>


</div>


</body>

</html>