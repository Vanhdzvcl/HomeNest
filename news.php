```php
<?php

session_start();

include "config/database.php";
include "includes/header.php";


// =====================================================
// DANH SÁCH TIN TỨC
// =====================================================

$news = [

    [
        "id" => 1,
        "title" => "5 xu hướng nội thất hiện đại nổi bật năm 2026",
        "date" => "10/08/2026",
        "image" => "news-1.jpg",
        "description" =>
            "Khám phá những xu hướng nội thất hiện đại đang được nhiều gia đình lựa chọn trong năm 2026."
    ],

    [
        "id" => 2,
        "title" => "Bí quyết lựa chọn sofa phù hợp với phòng khách",
        "date" => "07/08/2026",
        "image" => "news-2.jpg",
        "description" =>
            "Một bộ sofa phù hợp sẽ giúp phòng khách trở nên đẹp mắt, tiện nghi và hài hòa hơn."
    ],

    [
        "id" => 3,
        "title" => "Cách bố trí nội thất giúp không gian rộng rãi hơn",
        "date" => "04/08/2026",
        "image" => "news-3.jpg",
        "description" =>
            "Một vài thay đổi nhỏ trong cách bố trí nội thất có thể giúp căn phòng trở nên thoáng và rộng hơn."
    ],

    [
        "id" => 4,
        "title" => "Lựa chọn bàn ăn phù hợp cho gia đình",
        "date" => "01/08/2026",
        "image" => "news-4.jpg",
        "description" =>
            "Những lưu ý quan trọng khi lựa chọn kích thước, kiểu dáng và chất liệu bàn ăn."
    ],

    [
        "id" => 5,
        "title" => "Gợi ý phong cách nội thất tối giản cho căn hộ",
        "date" => "29/07/2026",
        "image" => "news-5.jpg",
        "description" =>
            "Phong cách tối giản giúp căn hộ trở nên tinh tế, hiện đại và dễ dàng sử dụng."
    ],

    [
        "id" => 6,
        "title" => "Cách bảo quản đồ nội thất bằng gỗ",
        "date" => "25/07/2026",
        "image" => "news-6.jpg",
        "description" =>
            "Hướng dẫn một số cách đơn giản để giữ đồ nội thất bằng gỗ luôn bền đẹp."
    ]

];

?>

<section class="section news-section">

    <div class="container">

        <div class="section-title">

            <h2>
                Tin tức
            </h2>

            <p>
                Cập nhật những thông tin mới nhất về nội thất và HomeNest.
            </p>

        </div>


        <div class="news-grid">

            <?php foreach ($news as $item): ?>

                <article class="news-card">


                    <div class="news-image">

                        <img
                            src="assets/images/<?php echo htmlspecialchars($item['image']); ?>"
                            alt="<?php echo htmlspecialchars($item['title']); ?>"
                            onerror="this.src='assets/images/no-image.jpg';"
                        >

                    </div>


                    <div class="news-content">

                        <div class="news-date">

                            📅
                            <?php echo htmlspecialchars($item['date']); ?>

                        </div>


                        <h3>

                            <?php
                            echo htmlspecialchars(
                                $item['title']
                            );
                            ?>

                        </h3>


                        <p>

                            <?php
                            echo htmlspecialchars(
                                $item['description']
                            );
                            ?>

                        </p>


                        <a
                            href="news-detail.php?id=<?php echo $item['id']; ?>"
                            class="news-read-more"
                        >
                            Đọc thêm →
                        </a>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    </div>

</section>


<?php

include "includes/footer.php";

?>
```
