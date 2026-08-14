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
// LẤY DANH MỤC ĐƯỢC CHỌN
// =====================================================

$category_id = isset($_GET['category'])
    ? (int)$_GET['category']
    : 0;


// =====================================================
// LẤY SẢN PHẨM
// =====================================================

if ($category_id > 0) {

    $sql_products = "
        SELECT
            products.*,
            categories.name AS category_name
        FROM products
        LEFT JOIN categories
            ON products.category_id = categories.id
        WHERE products.category_id = $category_id
        ORDER BY products.id DESC
    ";

} else {

    $sql_products = "
        SELECT
            products.*,
            categories.name AS category_name
        FROM products
        LEFT JOIN categories
            ON products.category_id = categories.id
        ORDER BY products.id DESC
    ";

}


$products = $conn->query($sql_products);

?>



<!-- =====================================================
     TRANG SẢN PHẨM
===================================================== -->

<section class="section">

    <div class="container">


        <!-- TIÊU ĐỀ -->

        <div class="section-title">

            <h2>
                Sản phẩm
            </h2>

            <p>
                Khám phá các sản phẩm nội thất của HomeNest
            </p>

        </div>



        <!-- =================================================
             DANH MỤC
        ================================================= -->

        <div class="category-grid">


            <!-- TẤT CẢ -->

            <a
                href="products.php"
                class="category-card"
            >

                <div class="category-icon">
                    🏠
                </div>

                <h3>
                    Tất cả
                </h3>

                <p>
                    Tất cả sản phẩm
                </p>

            </a>



            <?php if ($categories && $categories->num_rows > 0): ?>


                <?php while ($category = $categories->fetch_assoc()): ?>


                    <?php

                    $icons = [
                        1 => "🛋️",
                        2 => "🪑",
                        3 => "💺",
                        4 => "🛏️",
                        5 => "🗄️",
                        6 => "💡"
                    ];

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


            <?php endif; ?>


        </div>



        <br>
        <br>



        <!-- =================================================
             DANH SÁCH SẢN PHẨM
        ================================================= -->

        <div class="product-grid">


            <?php if ($products && $products->num_rows > 0): ?>


                <?php while ($product = $products->fetch_assoc()): ?>


                    <div class="product-card">


                        <!-- ẢNH -->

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



                        <!-- THÔNG TIN -->

                        <div class="product-info">


                            <div class="product-category">

                                <?php

                                echo htmlspecialchars(
                                    $product['category_name']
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
                    Không tìm thấy sản phẩm.
                </p>


            <?php endif; ?>


        </div>

    </div>

</section>



<?php

// Footer
include "includes/footer.php";

?>