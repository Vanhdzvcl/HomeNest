-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th8 14, 2026 lúc 09:41 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `homenest`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `carts`
--

CREATE TABLE `carts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cart_items`
--

CREATE TABLE `cart_items` (
  `id` int(11) NOT NULL,
  `cart_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `image`, `created_at`) VALUES
(1, 'Sofa', 'Sofa phòng khách hiện đại và sang trọng', 'category-sofa.jpg', '2026-08-13 08:00:09'),
(2, 'Bàn', 'Bàn ăn, bàn làm việc và bàn phòng khách', 'category-ban.jpg', '2026-08-13 08:00:09'),
(3, 'Ghế', 'Ghế ăn, ghế thư giãn và ghế làm việc', 'category-ghe.jpg', '2026-08-13 08:00:09'),
(4, 'Giường', 'Giường ngủ hiện đại dành cho gia đình', 'category-giuong.jpg', '2026-08-13 08:00:09'),
(5, 'Tủ', 'Tủ quần áo và tủ trang trí', 'category-tu.jpg', '2026-08-13 08:00:09'),
(6, 'Đèn', 'Đèn trang trí nội thất', 'category-den.jpg', '2026-08-13 08:00:09');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `message` text NOT NULL,
  `status` enum('new','read','replied') DEFAULT 'new',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` varchar(255) NOT NULL,
  `total_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `payment_method` varchar(20) NOT NULL DEFAULT 'cod',
  `status` enum('pending','confirmed','shipping','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `full_name`, `phone`, `address`, `total_amount`, `payment_method`, `status`, `created_at`) VALUES
(6, 2, 'Việt Anh Nguyễn', '0356244695', '26, ngõ 670 Nguyễn Khoái, Vĩnh Tuy, Hà Nội', 26900000.00, 'cod', 'pending', '2026-08-13 14:22:52'),
(7, 1, 'Nguyễn Việt Anh', '0356244695', '26, ngõ 670 Nguyễn Khoái, Vĩnh Tuy, Hà Nội', 3500000.00, 'cod', 'pending', '2026-08-13 15:20:48'),
(8, 1, 'Nguyễn Việt Anh', '0356244695', '26, ngõ 670 Nguyễn Khoái, Vĩnh Tuy, Hà Nội', 5900000.00, 'cod', 'pending', '2026-08-13 15:46:29'),
(9, 1, 'Nguyễn Việt Anh', '0356244695', '26, ngõ 670 Nguyễn Khoái, Vĩnh Tuy, Hà Nội', 5900000.00, 'cod', 'cancelled', '2026-08-13 15:47:08'),
(10, 1, 'Nguyễn Việt Anh', '0356244695', '26, ngõ 670 Nguyễn Khoái, Vĩnh Tuy, Hà Nội', 1500000.00, 'cod', 'cancelled', '2026-08-13 15:47:27'),
(11, 1, 'Nguyễn Việt Anh', '0356244695', '26, ngõ 670 Nguyễn Khoái, Vĩnh Tuy, Hà Nội', 2900000.00, 'cod', 'cancelled', '2026-08-13 15:49:50'),
(12, 1, 'Nguyễn Việt Anh', '0356244695', '26, ngõ 670 Nguyễn Khoái, Vĩnh Tuy, Hà Nội', 4200000.00, 'cod', 'cancelled', '2026-08-13 15:51:08'),
(13, 1, 'Nguyễn Việt Anh', '0356244695', '26, ngõ 670 Nguyễn Khoái, Vĩnh Tuy, Hà Nội', 3800000.00, 'cod', 'cancelled', '2026-08-13 15:53:08'),
(14, 1, 'Nguyễn Việt Anh', '0356244695', '26, ngõ 670 Nguyễn Khoái, Vĩnh Tuy, Hà Nội', 2900000.00, 'cod', 'cancelled', '2026-08-13 15:56:43'),
(15, 1, 'Nguyễn Việt Anh', '0356244695', '26, ngõ 670 Nguyễn Khoái, Vĩnh Tuy, Hà Nội', 1500000.00, 'cod', 'cancelled', '2026-08-13 15:57:37'),
(16, 1, 'Nguyễn Việt Anh', '0356244695', '26, ngõ 670 Nguyễn Khoái, Vĩnh Tuy, Hà Nội', 2900000.00, 'cod', 'cancelled', '2026-08-13 15:58:02'),
(17, 1, 'Nguyễn Việt Anh', '0356244695', '26, ngõ 670 Nguyễn Khoái, Vĩnh Tuy, Hà Nội', 9600000.00, 'cod', 'cancelled', '2026-08-13 15:58:47'),
(18, 1, 'Nguyễn Việt Anh', '0356244695', '26, ngõ 670 Nguyễn Khoái, Vĩnh Tuy, Hà Nội', 4200000.00, 'cod', 'cancelled', '2026-08-13 16:19:13'),
(19, 1, 'Nguyễn Việt Anh', '0356244695', '26, ngõ 670 Nguyễn Khoái, Vĩnh Tuy, Hà Nội', 2900000.00, 'cod', 'pending', '2026-08-14 05:51:14'),
(20, 1, 'Nguyễn Việt Anh', '0356244695', '26, ngõ 670 Nguyễn Khoái, Vĩnh Tuy, Hà Nội', 4200000.00, 'cod', 'pending', '2026-08-14 05:51:24'),
(21, 1, 'Nguyễn Việt Anh', '0356244695', '26, ngõ 670 Nguyễn Khoái, Vĩnh Tuy, Hà Nội', 96700000.00, 'cod', 'pending', '2026-08-14 06:20:16'),
(22, 1, 'Nguyễn Việt Anh', '0356244695', '26, ngõ 670 Nguyễn Khoái, Vĩnh Tuy, Hà Nội', 2900000.00, '', 'pending', '2026-08-14 06:27:07'),
(23, 1, 'Nguyễn Việt Anh', '0356244695', '26, ngõ 670 Nguyễn Khoái, Vĩnh Tuy, Hà Nội', 4200000.00, 'cod', 'pending', '2026-08-14 06:27:23'),
(24, 1, 'Nguyễn Việt Anh', '0356244695', '26, ngõ 670 Nguyễn Khoái, Vĩnh Tuy, Hà Nội', 5000.00, 'cod', 'cancelled', '2026-08-14 06:30:47'),
(25, 1, 'Nguyễn Việt Anh', '0356244695', '26, ngõ 670 Nguyễn Khoái, Vĩnh Tuy, Hà Nội', 5000.00, '', 'pending', '2026-08-14 06:32:51'),
(26, 1, 'Nguyễn Việt Anh', '0356244695', '26, ngõ 670 Nguyễn Khoái, Vĩnh Tuy, Hà Nội', 1500000.00, '', 'pending', '2026-08-14 06:36:32'),
(27, 1, 'Nguyễn Việt Anh', '0356244695', '26, ngõ 670 Nguyễn Khoái, Vĩnh Tuy, Hà Nội', 1500000.00, '', 'pending', '2026-08-14 06:39:26'),
(28, 1, 'Nguyễn Việt Anh', '0356244695', '26, ngõ 670 Nguyễn Khoái, Vĩnh Tuy, Hà Nội', 2900000.00, '', 'pending', '2026-08-14 06:41:51'),
(29, 1, 'Nguyễn Việt Anh', '0356244695', '26, ngõ 670 Nguyễn Khoái, Vĩnh Tuy, Hà Nội', 1500000.00, 'qr', 'pending', '2026-08-14 06:45:17');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(200) NOT NULL,
  `price` decimal(15,2) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `subtotal` decimal(15,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `price`, `quantity`, `subtotal`) VALUES
(1, 6, 14, 'Tủ trang trí Living T02', 4200000.00, 5, 21000000.00),
(2, 6, 13, 'Tủ quần áo Home T01', 5900000.00, 1, 5900000.00),
(3, 7, 5, 'Bàn làm việc Office B02', 3500000.00, 1, 3500000.00),
(4, 8, 13, '', 5900000.00, 1, 5900000.00),
(5, 9, 13, '', 5900000.00, 1, 5900000.00),
(6, 10, 15, '', 1500000.00, 1, 1500000.00),
(7, 11, 8, '', 2900000.00, 1, 2900000.00),
(8, 12, 14, '', 4200000.00, 1, 4200000.00),
(9, 13, 9, '', 3800000.00, 1, 3800000.00),
(10, 14, 8, '', 2900000.00, 1, 2900000.00),
(11, 15, 15, '', 1500000.00, 1, 1500000.00),
(12, 16, 8, '', 2900000.00, 1, 2900000.00),
(13, 17, 1, '', 9600000.00, 1, 9600000.00),
(14, 18, 14, '', 4200000.00, 1, 4200000.00),
(15, 19, 8, '', 2900000.00, 1, 2900000.00),
(16, 20, 14, '', 4200000.00, 1, 4200000.00),
(17, 21, 5, '', 3500000.00, 5, 17500000.00),
(18, 21, 7, '', 1200000.00, 8, 9600000.00),
(19, 21, 8, '', 2900000.00, 6, 17400000.00),
(20, 21, 12, '', 5900000.00, 6, 35400000.00),
(21, 21, 14, '', 4200000.00, 4, 16800000.00),
(22, 22, 8, '', 2900000.00, 1, 2900000.00),
(23, 23, 14, '', 4200000.00, 1, 4200000.00),
(24, 24, 16, '', 5000.00, 1, 5000.00),
(25, 25, 16, '', 5000.00, 1, 5000.00),
(26, 26, 15, '', 1500000.00, 1, 1500000.00),
(27, 27, 15, '', 1500000.00, 1, 1500000.00),
(28, 28, 8, '', 2900000.00, 1, 2900000.00),
(29, 29, 15, '', 1500000.00, 1, 1500000.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(15,2) NOT NULL DEFAULT 0.00,
  `sale_price` decimal(15,2) DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `material` varchar(100) DEFAULT NULL,
  `color` varchar(100) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `description`, `price`, `sale_price`, `quantity`, `image`, `material`, `color`, `status`, `created_at`) VALUES
(1, 1, 'Sofa Luxury S01', 'Sofa phòng khách cao cấp với thiết kế hiện đại, phù hợp với nhiều không gian gia đình.', 12000000.00, 9600000.00, 10, 'sofa-s01.jpg', 'Vải cao cấp', 'Xám', 'active', '2026-08-13 08:00:09'),
(2, 1, 'Sofa Modern S02', 'Sofa phong cách tối giản, thiết kế nhỏ gọn dành cho căn hộ hiện đại.', 9500000.00, 8500000.00, 8, 'sofa-s02.jpg', 'Nỉ cao cấp', 'Kem', 'active', '2026-08-13 08:00:09'),
(3, 1, 'Sofa Family S03', 'Sofa chữ L rộng rãi dành cho phòng khách gia đình.', 15000000.00, 13500000.00, 5, 'sofa-s03.jpg', 'Vải', 'Nâu', 'active', '2026-08-13 08:00:09'),
(4, 2, 'Bàn ăn Modern B01', 'Bàn ăn 6 người thiết kế hiện đại, chắc chắn và sang trọng.', 5000000.00, 4500000.00, 12, 'ban-b01.jpg', 'Gỗ sồi', 'Nâu', 'active', '2026-08-13 08:00:09'),
(5, 2, 'Bàn làm việc Office B02', 'Bàn làm việc đơn giản, phù hợp phòng ngủ hoặc phòng làm việc.', 3500000.00, NULL, 15, 'ban-b02.jpg', 'Gỗ MDF', 'Nâu sáng', 'active', '2026-08-13 08:00:09'),
(6, 2, 'Bàn trà Living B03', 'Bàn trà phòng khách thiết kế tối giản.', 2800000.00, 2500000.00, 10, 'ban-b03.jpg', 'Gỗ công nghiệp', 'Trắng', 'active', '2026-08-13 08:00:09'),
(7, 3, 'Ghế Dining G01', 'Ghế ăn phong cách Scandinavian.', 1400000.00, 1200000.00, 20, 'ghe-g01.jpg', 'Gỗ tự nhiên', 'Nâu', 'active', '2026-08-13 08:00:09'),
(8, 3, 'Ghế Relax G02', 'Ghế thư giãn dành cho phòng khách và phòng đọc sách.', 3200000.00, 2900000.00, 7, 'ghe-g02.jpg', 'Da PU', 'Đen', 'active', '2026-08-13 08:00:09'),
(9, 3, 'Ghế Office G03', 'Ghế làm việc công thái học dành cho văn phòng tại nhà.', 4200000.00, 3800000.00, 10, 'ghe-g03.jpg', 'Da PU', 'Đen', 'active', '2026-08-13 08:00:09'),
(10, 4, 'Giường Bedroom B01', 'Giường ngủ hiện đại dành cho phòng ngủ gia đình.', 7800000.00, NULL, 5, 'giuong-b01.jpg', 'Gỗ tự nhiên', 'Nâu', 'active', '2026-08-13 08:00:09'),
(11, 4, 'Giường Luxury B02', 'Giường ngủ cao cấp với thiết kế sang trọng.', 12000000.00, 10500000.00, 4, 'giuong-b02.jpg', 'Gỗ sồi', 'Nâu đậm', 'active', '2026-08-13 08:00:09'),
(12, 4, 'Giường Minimal B03', 'Giường ngủ phong cách tối giản dành cho căn hộ.', 6500000.00, 5900000.00, 8, 'giuong-b03.jpg', 'Gỗ MDF', 'Trắng', 'active', '2026-08-13 08:00:09'),
(13, 5, 'Tủ quần áo Home T01', 'Tủ quần áo 4 cánh với không gian lưu trữ rộng rãi.', 6500000.00, 5900000.00, 8, 'tu-t01.jpg', 'Gỗ MDF', 'Trắng', 'active', '2026-08-13 08:00:09'),
(14, 5, 'Tủ trang trí Living T02', 'Tủ trang trí phòng khách hiện đại.', 4800000.00, 4200000.00, 6, 'tu-t02.jpg', 'Gỗ công nghiệp', 'Nâu', 'active', '2026-08-13 08:00:09'),
(15, 6, 'Đèn trang trí Light L01', 'Đèn trang trí phòng khách phong cách hiện đại.', 1800000.00, 1500000.00, 15, 'den-l01.jpg', 'Kim loại', 'Đen', 'active', '2026-08-13 08:00:09'),
(16, 6, 'test', 'test', 5000.00, 5000.00, 0, 'tu-t01.jpg', NULL, NULL, 'active', '2026-08-14 06:29:41');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `role` enum('customer','admin') DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `phone`, `address`, `role`, `created_at`) VALUES
(1, 'Nguyễn Việt Anh', 'vietanhgl2005@gmail.com', '$2y$10$q3yde5NOdkC/dSBxeBAB6OqpsOHJtrSn6N4bXAxtqR1VVWrb.w9f2', '0356244695', '26, ngõ 670 Nguyễn Khoái, Vĩnh Tuy, Hà Nội', 'customer', '2026-08-13 12:39:17'),
(2, 'Việt Anh Nguyễn', 'vietanhgl20@gmail.com', '$2y$10$IUfjIyNW8lMCwdvsyjiDTu.y76tgTLhD8ldSPTDl8tKxHDDi1mf96', '0356244695', '', 'customer', '2026-08-13 12:41:28');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_carts_user` (`user_id`);

--
-- Chỉ mục cho bảng `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_cart_items_cart` (`cart_id`),
  ADD KEY `fk_cart_items_product` (`product_id`);

--
-- Chỉ mục cho bảng `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_orders_user` (`user_id`);

--
-- Chỉ mục cho bảng `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_order_items_order` (`order_id`),
  ADD KEY `fk_order_items_product` (`product_id`);

--
-- Chỉ mục cho bảng `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_products_category` (`category_id`);

--
-- Chỉ mục cho bảng `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_reviews_product` (`product_id`),
  ADD KEY `fk_reviews_user` (`user_id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `carts`
--
ALTER TABLE `carts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT cho bảng `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT cho bảng `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT cho bảng `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `fk_carts_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `fk_cart_items_cart` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_cart_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_order_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `fk_reviews_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_reviews_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
