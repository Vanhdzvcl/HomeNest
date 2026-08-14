```php
<?php

session_start();

include "config/database.php";


// =====================================================
// KIỂM TRA ID
// =====================================================

$news_id = isset($_GET['id'])
    ? (int)$_GET['id']
    : 0;


if ($news_id <= 0) {

    header("Location: news.php");
    exit;

}


// =====================================================
// DỮ LIỆU TIN TỨC
// =====================================================

$news = [

    1 => [
        "title" => "5 xu hướng nội thất hiện đại nổi bật năm 2026",
        "date" => "10/08/2026",
        "image" => "news-1.jpg",
        "content" => "
            <p>
                Không gian sống ngày càng được chú trọng về cả tính thẩm mỹ
                và sự tiện nghi. Trong năm 2026, nhiều phong cách nội thất
                hiện đại tiếp tục trở thành xu hướng được yêu thích.
            </p>

            <h3>1. Phong cách tối giản</h3>

            <p>
                Nội thất tối giản tập trung vào những món đồ thực sự cần thiết,
                hạn chế chi tiết rườm rà và tạo cảm giác không gian rộng rãi.
            </p>

            <h3>2. Nội thất đa năng</h3>

            <p>
                Những sản phẩm có nhiều chức năng đang được nhiều gia đình
                lựa chọn, đặc biệt với những căn hộ có diện tích vừa và nhỏ.
            </p>

            <h3>3. Chất liệu gỗ tự nhiên</h3>

            <p>
                Gỗ tiếp tục là một trong những chất liệu được yêu thích
                nhờ vẻ đẹp tự nhiên, độ bền và khả năng kết hợp với nhiều
                phong cách thiết kế.
            </p>
            <h4>4. Đường cong mềm mại và hình khối hữu cơ</h4>

            <p>
            Sofa, bàn trà và tủ kệ loại bỏ góc nhọn.Thiết kế bo tròn tạo cảm giác an toàn, uyển chuyển.Không gian bớt cứng nhắc, tăng tính nghệ thuật tự nhiên.
            </p>
            <h5>5. Bảng màu Đất mẹ và sắc thái chữa lành</h5>
            <p>
            Ưa chuộng các tông màu ấm áp như nâu đất, be ấm, vàng bơ.Sắc xanh tự nhiên gồm xanh olive, xanh sage và xanh teal.Mang lại sự cân bằng tâm lý và kết nối sâu sắc với thiên nhiên.
            </p>
        "
    ],

    2 => [
        "title" => "Bí quyết lựa chọn sofa phù hợp với phòng khách",
        "date" => "07/08/2026",
        "image" => "news-2.jpg",
        "content" => "
            <p>
                Sofa là một trong những món đồ nội thất quan trọng nhất
                trong phòng khách.
            </p>

            <h3>Chọn kích thước phù hợp</h3>

            <p>
                Hãy đo diện tích phòng khách trước khi lựa chọn sofa để
                đảm bảo sản phẩm không chiếm quá nhiều không gian.
            </p>

            <h3>Chọn màu sắc</h3>

            <p>
                Những gam màu trung tính như trắng, be, xám hoặc nâu
                thường dễ kết hợp với các món đồ nội thất khác.
            </p>
        "
    ],

    3 => [
        "title" => "Cách bố trí nội thất giúp không gian rộng rãi hơn",
        "date" => "04/08/2026",
        "image" => "news-3.jpg",
        "content" => "
            <p>
                Cách bố trí nội thất có ảnh hưởng rất lớn đến cảm giác
                về diện tích của một căn phòng.
            </p>

            <h3>Hạn chế đồ nội thất không cần thiết</h3>

            <p>
                Chỉ nên lựa chọn những món đồ thực sự cần thiết để
                giữ không gian thông thoáng.
            </p>

            <h3>Tận dụng ánh sáng</h3>

            <p>
                Ánh sáng tự nhiên giúp căn phòng trở nên sáng sủa
                và có cảm giác rộng hơn.
            </p>
        "
    ],

    4 => [
        "title" => "Lựa chọn bàn ăn phù hợp cho gia đình",
        "date" => "01/08/2026",
        "image" => "news-4.jpg",
        "content" => "
            <p>
                Bàn ăn là nơi gia đình cùng nhau thưởng thức những
                bữa ăn và chia sẻ những câu chuyện hàng ngày.
            </p>

            <p>
                Khi lựa chọn bàn ăn, nên chú ý đến kích thước,
                chất liệu và số lượng thành viên trong gia đình.
            </p>
        "
    ],

    5 => [
        "title" => "Gợi ý phong cách nội thất tối giản cho căn hộ",
        "date" => "29/07/2026",
        "image" => "news-5.jpg",
        "content" => "
            <p>
                Phong cách tối giản phù hợp với những căn hộ hiện đại
                và những người yêu thích sự gọn gàng.
            </p>

            <p>
                Hãy ưu tiên những sản phẩm có thiết kế đơn giản,
                màu sắc hài hòa và nhiều công năng.
            </p>
        "
    ],

    6 => [
        "title" => "Cách bảo quản đồ nội thất bằng gỗ",
        "date" => "25/07/2026",
        "image" => "news-6.jpg",
        "content" => "
            <p>
                Đồ nội thất bằng gỗ cần được vệ sinh và bảo quản
                đúng cách để duy trì vẻ đẹp trong thời gian dài.
            </p>

            <p>
                Nên sử dụng khăn mềm để vệ sinh và hạn chế để sản phẩm
                tiếp xúc trực tiếp với nước trong thời gian dài.
            </p>
        "
    ]

];


// =====================================================
// KIỂM TRA BÀI VIẾT
// =====================================================

if (!isset($news[$news_id])) {

    header("Location: news.php");
    exit;

}


$article = $news[$news_id];


include "includes/header.php";

?>


<section class="section news-detail-section">

    <div class="container">


        <div class="news-detail-card">


            <div class="news-detail-date">

                📅
                <?php echo htmlspecialchars($article['date']); ?>

            </div>


            <h1>

                <?php
                echo htmlspecialchars(
                    $article['title']
                );
                ?>

            </h1>


            <div class="news-detail-image">

                <img
                    src="assets/images/<?php echo htmlspecialchars($article['image']); ?>"
                    alt="<?php echo htmlspecialchars($article['title']); ?>"
                    onerror="this.src='assets/images/no-image.jpg';"
                >

            </div>


            <div class="news-detail-content">

                <?php echo $article['content']; ?>

            </div>


            <div class="news-detail-back">

                <a
                    href="news.php"
                    class="btn"
                >
                    ← Quay lại tin tức
                </a>

            </div>


        </div>

    </div>

</section>


<?php

include "includes/footer.php";

?>
```
