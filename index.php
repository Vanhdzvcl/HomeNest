<?php

// Kết nối database
include "config/database.php";

// Header
include "includes/header.php";


// =====================================================
// LẤY DANH MỤC
// =====================================================

$sql_categories = "
    SELECT *
    FROM categories
    ORDER BY id ASC
";

$categories = $conn->query($sql_categories);


// =====================================================
// LẤY SẢN PHẨM NỔI BẬT
// =====================================================

$sql_products = "
    SELECT
        products.*,
        categories.name AS category_name
    FROM products
    LEFT JOIN categories
        ON products.category_id = categories.id
    ORDER BY products.id DESC
    LIMIT 8
";

$products = $conn->query($sql_products);

?>



<!-- =====================================================
     HERO
===================================================== -->

<section class="hero">

    <div class="container hero-content">

        <div class="hero-small-title">
            HOMENEST FURNITURE
        </div>

        <h1>
            Nội thất đẹp
            <br>
            cho mọi gia đình
        </h1>

        <p>
            Khám phá bộ sưu tập nội thất hiện đại,
            sang trọng và phù hợp với mọi không gian sống.
        </p>

        <a
            href="products.php"
            class="btn"
        >
            Khám phá sản phẩm
        </a>

    </div>

</section>



<!-- =====================================================
     DANH MỤC SẢN PHẨM
===================================================== -->

<section class="section">

    <div class="container">

        <div class="section-title">

            <h2>
                Danh mục sản phẩm
            </h2>

            <p>
                Khám phá các sản phẩm nội thất dành cho ngôi nhà của bạn
            </p>

        </div>


        <div class="category-grid">


            <?php if ($categories && $categories->num_rows > 0): ?>


                <?php while ($category = $categories->fetch_assoc()): ?>


                    <?php

                    // Icon cho từng danh mục
                    $icons = [
                        1 => "🛋️",
                        2 => "🪑",
                        3 => "💺",
                        4 => "🛏️",
                        5 => "🗄️",
                        6 => "💡"
                    ];


                    // Nếu ID không có trong danh sách
                    // thì sử dụng icon mặc định

                    $icon = $icons[$category['id']] ?? "🏠";

                    ?>


                    <a
                        href="products.php?category=<?php echo $category['id']; ?>"
                        class="category-card"
                    >

                        <div class="category-icon">

                            <?php echo $icon; ?>

                        </div>


                        <h3>

                            <?php

                            echo htmlspecialchars(
                                $category['name']
                            );

                            ?>

                        </h3>


                        <p>

                            <?php

                            echo htmlspecialchars(
                                $category['description']
                            );

                            ?>

                        </p>

                    </a>


                <?php endwhile; ?>


            <?php else: ?>


                <p>
                    Chưa có danh mục sản phẩm.
                </p>


            <?php endif; ?>


        </div>

    </div>

</section>



<!-- =====================================================
     SẢN PHẨM NỔI BẬT
===================================================== -->

<section class="section">

    <div class="container">


        <div class="section-title">

            <h2>
                Sản phẩm nổi bật
            </h2>

            <p>
                Những sản phẩm nội thất được yêu thích
            </p>

        </div>



        <div class="product-grid">


            <?php if ($products && $products->num_rows > 0): ?>


                <?php while ($product = $products->fetch_assoc()): ?>


                    <div class="product-card">


                        <!-- ẢNH SẢN PHẨM -->

                        <a
                            href="product-detail.php?id=<?php echo $product['id']; ?>"
                        >

                            <img
                                class="product-image"
                                src="assets/images/<?php echo htmlspecialchars($product['image']); ?>"
                                alt="<?php echo htmlspecialchars($product['name']); ?>"
                                onerror="this.src='assets/images/no-image.jpg';"
                            >

                        </a>



                        <!-- THÔNG TIN SẢN PHẨM -->

                        <div class="product-info">


                            <!-- DANH MỤC -->

                            <div class="product-category">

                                <?php

                                echo htmlspecialchars(
                                    $product['category_name']
                                );

                                ?>

                            </div>



                            <!-- TÊN SẢN PHẨM -->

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



                            <!-- GIÁ -->

                            <div class="product-price">


                                <?php if (!empty($product['sale_price'])): ?>


                                    <span class="old-price">

                                        <?php

                                        echo number_format(
                                            $product['price'],
                                            0,
                                            ',',
                                            '.'
                                        );

                                        ?>

                                        ₫

                                    </span>


                                    <?php

                                    echo number_format(
                                        $product['sale_price'],
                                        0,
                                        ',',
                                        '.'
                                    );

                                    ?>

                                    ₫


                                <?php else: ?>


                                    <?php

                                    echo number_format(
                                        $product['price'],
                                        0,
                                        ',',
                                        '.'
                                    );

                                    ?>

                                    ₫


                                <?php endif; ?>


                            </div>


                        </div>


                    </div>


                <?php endwhile; ?>


            <?php else: ?>


                <p>
                    Chưa có sản phẩm.
                </p>


            <?php endif; ?>


        </div>



        <!-- XEM TẤT CẢ -->

        <div
            style="
                text-align: center;
                margin-top: 40px;
            "
        >

            <a
                href="products.php"
                class="btn"
            >
                Xem tất cả sản phẩm
            </a>

        </div>


    </div>

</section>



<?php

// Footer
include "includes/footer.php";

?>