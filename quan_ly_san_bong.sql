-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1:3306
-- Thời gian đã tạo: Th12 19, 2025 lúc 05:27 PM
-- Phiên bản máy phục vụ: 9.1.0
-- Phiên bản PHP: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `quan_ly_san_bong`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `bank_information`
--

DROP TABLE IF EXISTS `bank_information`;
CREATE TABLE IF NOT EXISTS `bank_information` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `bank_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `note` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `isShow` tinyint DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `bank_information`
--

INSERT INTO `bank_information` (`id`, `name`, `bank_number`, `note`, `image`, `isShow`, `created_at`, `updated_at`) VALUES
(1, 'Vietcombank', '123456789', NULL, 'https://techcombank.com/content/dam/techcombank/public-site/articles/blog/gui-ma-qr-ngan-hang-thumbnail-165c1139c7.jpeg', NULL, '2025-10-31 01:39:17', '2025-12-19 16:45:54');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `discounts`
--

DROP TABLE IF EXISTS `discounts`;
CREATE TABLE IF NOT EXISTS `discounts` (
  `code` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `amount` decimal(2,0) NOT NULL,
  `usage_limit` int NOT NULL,
  `create_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `discounts`
--

INSERT INTO `discounts` (`code`, `amount`, `usage_limit`, `create_at`, `update_at`) VALUES
('abc', 99, 1000, '2025-10-31 15:18:05', '2025-12-19 16:45:54'),
('code', 99, 100, '2025-10-31 06:32:38', '2025-12-19 16:45:54'),
('NhomPhp', 15, 100000, '2025-10-30 17:48:52', '2025-12-19 17:01:18');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `football_pitches`
--

DROP TABLE IF EXISTS `football_pitches`;
CREATE TABLE IF NOT EXISTS `football_pitches` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `time_start` time NOT NULL,
  `time_end` time NOT NULL,
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `price_per_hour` int NOT NULL,
  `price_per_peak_hour` int NOT NULL,
  `is_maintenance` tinyint(1) NOT NULL DEFAULT '0',
  `pitch_type_id` bigint NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `pitch_type_id` (`pitch_type_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `football_pitches`
--

INSERT INTO `football_pitches` (`id`, `name`, `time_start`, `time_end`, `description`, `price_per_hour`, `price_per_peak_hour`, `is_maintenance`, `pitch_type_id`, `created_at`, `updated_at`) VALUES
(1, 'Sân bóng Lai Xá', '06:00:00', '23:59:59', 'Sân đông to đạt tiêu chuẩn, vui tấp nập đủ mọi tiện nghi cho một trận đấu lý thú! Nằm ở 12/3b Hoàng Phan Thái Bình Chánh, Tp.HCM Số điện thoại sân: 0913811987', 500000, 1000000, 0, 3, '2025-11-01 04:26:28', '2025-12-19 17:13:57'),
(2, 'Sân bóng Thành Đô', '07:00:00', '22:30:00', 'Sân đông to đạt tiêu chuẩn, vui tấp nập đủ mọi tiện nghi cho một trận đấu lý thú! Nằm ở 32/4 đường số 3 khu công Nghiệp Hưng Long Số điện thoại sân: 0913811325', 500000, 700000, 0, 2, '2025-10-31 23:45:44', '2025-12-19 17:22:56'),
(3, 'Sân Bóng Minh Khai', '06:00:00', '22:00:00', 'Sân bóng tiêu chuẩn, phù hợp tổ chức các giải giao hữu. Nằm ở 15a đường Trịnh Như Khuê, Bình Chánh tpHCM. Số điện thoại sân: 0913811797', 400000, 700000, 0, 3, '2025-11-01 16:29:19', '2025-12-19 17:23:10'),
(4, 'Sân bóng Nguyên Xá', '07:00:00', '20:00:00', 'Sân đông to đạt tiêu chuẩn, vui tấp nập đủ mọi tiện nghi cho một trận đấu lý thú! Nằm tại đường số 1A khu dân cư Cammelia. Số điện thoại sân: 0913811666', 300000, 600000, 2, 3, '2025-10-30 18:09:21', '2025-12-19 17:24:59'),
(5, 'Sân bóng Mai Dịch', '07:00:00', '20:00:00', 'Sân đông to đạt tiêu chuẩn, vui tấp nập đủ mọi tiện nghi cho một trận đấu lý thú! Nằm tại 67/3 Đinh Đức Thiện, Bình Chánh Tp.HCM Số điện thoại sân: 0913811987', 500000, 800000, 2, 4, '2025-10-31 00:18:49', '2025-12-19 17:22:04'),
(6, 'Sân bóng THPT Tân Túc', '01:10:00', '23:10:00', 'Sân to, không gian rộng rãi. Nằm trong khuôn viên THPT Tân Túc. Số điện thoại sân: 0913811888', 100000, 200000, 0, 2, '2025-11-01 02:06:02', '2025-12-19 17:25:50'),
(7, 'Sân bóng Hoa Doanh', '04:58:00', '17:58:00', 'Sân bóng to, mới. Nằm kế bên Cung thiếu nhi huyện Bình Chánh. Số điện thoại sân: 0913811456', 200000, 300000, 0, 1, '2025-11-02 16:33:44', '2025-12-19 17:26:49');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `football_pitch_details`
--

DROP TABLE IF EXISTS `football_pitch_details`;
CREATE TABLE IF NOT EXISTS `football_pitch_details` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `football_pitch_id` bigint NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `football_pitch_id` (`football_pitch_id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `football_pitch_details`
--

INSERT INTO `football_pitch_details` (`id`, `image`, `football_pitch_id`, `created_at`, `updated_at`) VALUES
(1, 'https://lh5.googleusercontent.com/p/AF1QipMglJoaQ6K2f8O6wQtI2_2WR5jTkB7ebtG-BUdt=s644-k-no', 1, '2025-11-01 11:30:36', '2025-12-19 16:45:54'),
(2, 'https://lh5.googleusercontent.com/p/AF1QipOMAoghgMkSnPXHtuFmqvJT1y4mBwZQLtMBlGjq=s563-k-no', 1, '2025-11-02 14:51:46', '2025-12-19 16:45:54'),
(3, 'https://lh5.googleusercontent.com/p/AF1QipMR1SJyHoFv4Nb5-Drz-S6HI6QtHuoy9sV1zN32=s563-k-no', 1, '2025-10-30 22:47:04', '2025-12-19 16:45:54'),
(4, 'https://lh5.googleusercontent.com/p/AF1QipNnVBIoYVDMo7e_CwJeKM8gtcVkw7YCEUlmP_tf=s846-k-no', 1, '2025-11-01 04:20:01', '2025-12-19 16:45:54'),
(5, 'https://lh5.googleusercontent.com/p/AF1QipMNkQIJV2Plps_uVHiN8prUypPYEcahVEfPH3eD=s483-k-no', 2, '2025-10-31 08:18:54', '2025-12-19 16:45:54'),
(6, 'https://lh5.googleusercontent.com/p/AF1QipMN9w4UZqtVUtPWioyHGnW8dk71WfEdjZxHpKrE=w375-h281-p-k-no', 2, '2025-11-01 11:34:27', '2025-12-19 16:45:54'),
(7, 'https://lh5.googleusercontent.com/p/AF1QipNHn8-iYXDpJTFUKgNVqJ_v2kEtnOlGfo5OJUnN=w529-h298-k-no', 2, '2025-10-31 15:55:35', '2025-12-19 16:45:54'),
(8, 'https://lh5.googleusercontent.com/p/AF1QipOTsm3OaOSLM08ZMiJQbGOcTw4l3KMrTMaqdQ3m=s483-k-no', 2, '2025-11-02 03:54:34', '2025-12-19 16:45:54'),
(9, 'https://lh5.googleusercontent.com/p/AF1QipP0521G3NGNPqqwR260LK8_RyeyfgHK6BCrBtYw=w375-h281-p-k-no', 2, '2025-10-31 02:46:05', '2025-12-19 16:45:54'),
(10, 'https://lh5.googleusercontent.com/p/AF1QipPLeMjOybX7B2ParzKIhDmWDm0aSZeD8SDzHQCa=s644-k-no', 3, '2025-10-31 09:06:42', '2025-12-19 16:45:54'),
(11, 'https://lh5.googleusercontent.com/p/AF1QipPc4nIOnhVb5YmPyoBg_O5ShWVSdctg1YuBzVc=s563-k-no', 3, '2025-11-01 20:15:15', '2025-12-19 16:45:54'),
(12, 'https://lh5.googleusercontent.com/p/AF1QipMglJoaQ6K2f8O6wQtI2_2WR5jTkB7ebtG-BUdt=s644-k-no', 6, '2025-11-02 08:56:12', '2025-12-19 16:45:54'),
(13, 'https://tse1.mm.bing.net/th/id/OIP.oYfR6Ega-iLZnWmGKqJX4AHaE7?rs=1&pid=ImgDetMain&o=7&rm=3', 7, '2025-10-31 14:55:14', '2025-12-19 16:45:54');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `phone` varchar(12) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `deposit` double UNSIGNED NOT NULL,
  `code` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `start_at` datetime NOT NULL,
  `end_at` datetime NOT NULL,
  `total` double UNSIGNED NOT NULL,
  `status` tinyint UNSIGNED NOT NULL DEFAULT '1',
  `note` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `football_pitch_id` bigint DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `football_pitch_id` (`football_pitch_id`),
  KEY `user_id` (`user_id`),
  KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `orders`
--

INSERT INTO `orders` (`id`, `name`, `phone`, `email`, `deposit`, `code`, `start_at`, `end_at`, `total`, `status`, `note`, `user_id`, `football_pitch_id`, `created_at`, `updated_at`) VALUES
(1, 'Hà Xuân Phúc\r\n', '0965423986', 'haxuanphuc56@gmail.com', 300000, 'NhomPhp', '2024-06-19 08:00:00', '2024-06-19 11:00:00', 500000, 1, 'Đặt thêm thùng nước ngọt\r\n', 2, 2, '2025-11-02 06:47:37', '2025-12-19 16:45:54'),
(4, 'Demotk', '0964203955', 'demoweb@gmail.com', 160000, 'NhomPhp', '2025-09-09 07:00:00', '2025-09-09 08:00:00', 500000, 2, 'Tien coc 2112025-09-09 07:00:00', 11, 2, '2025-10-31 20:12:20', '2025-12-19 16:45:54'),
(8, 'Demokhach Demokhach', '0964203955', 'demokhach@gmail.com', 199960, 'code', '2025-09-09 20:00:00', '2025-09-09 21:00:00', 499900, 1, 'Tien coc 2122025-09-09 20:00:00', 12, 2, '2025-10-31 15:38:53', '2025-12-19 16:45:54'),
(10, 'Demokhach Demokhach', '0964203955', 'demokhach@gmail.com', 479960, 'code', '2025-09-10 07:00:00', '2025-09-10 10:00:00', 1200000, 3, 'Tien coc 3122025-09-10 07:00:00', 12, 3, '2025-11-01 00:37:24', '2025-12-19 16:45:54'),
(11, 'H H', '9037500117', 'demoweb1@gmail.com', 319600, 'abc', '2025-12-20 07:00:00', '2025-12-20 09:00:00', 800000, 0, 'Tien coc 3142025-12-20 07:00:00', 14, 3, '2025-10-31 11:10:22', '2025-12-19 16:45:54');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `peak_hours`
--

DROP TABLE IF EXISTS `peak_hours`;
CREATE TABLE IF NOT EXISTS `peak_hours` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `start_at` time NOT NULL,
  `end_at` time NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `peak_hours`
--

INSERT INTO `peak_hours` (`id`, `start_at`, `end_at`, `created_at`, `updated_at`) VALUES
(1, '17:00:00', '20:00:00', '2025-11-02 12:59:40', '2025-12-19 16:45:54');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `pitch_types`
--

DROP TABLE IF EXISTS `pitch_types`;
CREATE TABLE IF NOT EXISTS `pitch_types` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `quantity` tinyint NOT NULL,
  `description` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `pitch_types`
--

INSERT INTO `pitch_types` (`id`, `quantity`, `description`, `created_at`, `updated_at`) VALUES
(1, 11, 'Sân 11\r\nKích thước sân: Chiều dài từ 100-110 mét, chiều rộng từ 64-75 mét.\r\nSố lượng người chơi: 11 người mỗi đội.\r\nMục đích sử dụng: Dành cho các trận đấu chính thức và các giải đấu lớn.', '2025-11-02 14:27:15', '2025-12-19 16:45:54'),
(2, 7, 'Sân 7\r\nKích thước sân: Chiều dài từ 50-70m, chiều rộng từ 30-50m.\r\nSố lượng người chơi: 7 người mỗi đội.\r\nMục đích sử dụng: Thường được sử dụng cho các giải trẻ, các trận đấu không chuyên hoặc giải đấu nhỏ.', '2025-11-02 16:17:12', '2025-12-19 16:45:54'),
(3, 5, 'Sân 5\r\nKích thước sân: Chiều dài từ 25-42m, chiều rộng từ 16-25m.\r\nSố lượng người chơi: 5 người mỗi đội.\r\nMục đích sử dụng: Chủ yếu được sử dụng cho futsal, một biến thể của bóng đá chơi trong nhà hoặc trên sân nhỏ.', '2025-10-30 21:04:19', '2025-12-19 16:45:54'),
(4, 9, 'Kích thước sân: Chiều dài từ 70-80m, chiều rộng từ 45-55m.\r\nSố lượng người chơi: 9 người mỗi đội.\r\nMục đích sử dụng: Phù hợp với các giải đấu trẻ hoặc không chính thức.', '2025-10-31 15:29:58', '2025-12-19 16:45:54'),
(5, 8, 'Kích thước sân: Chiều dài từ 50-70m, chiều rộng từ 30-50m.\r\nSố lượng người chơi: 8 người mỗi đội.\r\nMục đích sử dụng: Thường dành cho các giải đấu không chính thức, tập luyện', '2025-10-31 21:16:56', '2025-12-19 16:45:54');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(264) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `type` bigint NOT NULL DEFAULT '2',
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `provider_id` (`type`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `name`, `phone`, `email`, `password`, `address`, `type`, `remember_token`, `created_at`, `updated_at`) VALUES
(2, 'Hà Xuân Phúc', '0964203698', 'sinhvien2k3@gmail.com', '8ddcff3a80f4189ca1c9d4d902c3c909', 'Bình Chánh', 2, NULL, '2025-10-30 18:54:44', '2025-12-19 16:51:00'),
(3, 'Nguyễn Trường Duy', '0965469875', 'tduy@gmail.com', '8ddcff3a80f4189ca1c9d4d902c3c909', 'Tân Túc', 2, NULL, '2025-11-02 13:42:52', '2025-12-19 17:05:24'),
(5, 'Trần Đình Sơn', '0986523687', 'sonding@gmail.com', '8ddcff3a80f4189ca1c9d4d902c3c909', 'Tân Túc', 2, NULL, '2025-11-01 18:50:10', '2025-12-19 17:05:35'),
(6, 'Phan Mạnh Linh', '0896523678', 'thocon@gmail.com', '8ddcff3a80f4189ca1c9d4d902c3c909', 'Tân Quý Tây', 2, NULL, '2025-11-01 12:02:14', '2025-12-19 17:07:22'),
(9, 'Hanaa', '0965236978', 'hanaa@gmail.com', NULL, 'Bình Chánh', 1, NULL, '2025-11-02 10:40:41', '2025-12-19 17:06:22'),
(11, 'Nguyễn Quang Quốc Việt', '0964203955', 'user@gmail.com', '1bbd886460827015e5d605ed44252251', 'Hưng Long', 2, NULL, '2025-10-31 00:21:35', '2025-12-19 17:07:42'),
(12, 'Mạch An', '0964203955', 'demokhach@gmail.com', '1bbd886460827015e5d605ed44252251', 'Hưng Long', 1, NULL, '2025-10-31 07:57:44', '2025-12-19 17:08:37'),
(14, 'BeauPo', '9037500117', 'demoweb1@gmail.com', '1bbd886460827015e5d605ed44252251', 'Tân Nhật', 1, NULL, '2025-10-30 19:46:36', '2025-12-19 17:09:51');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `user_types`
--

DROP TABLE IF EXISTS `user_types`;
CREATE TABLE IF NOT EXISTS `user_types` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `user_types`
--

INSERT INTO `user_types` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Admin', '2025-11-02 16:41:05', '2025-12-19 16:45:54'),
(2, 'Customer', '2025-11-02 07:05:41', '2025-12-19 16:45:54');

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `football_pitches`
--
ALTER TABLE `football_pitches`
  ADD CONSTRAINT `football_pitches_ibfk_2` FOREIGN KEY (`pitch_type_id`) REFERENCES `pitch_types` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `football_pitch_details`
--
ALTER TABLE `football_pitch_details`
  ADD CONSTRAINT `football_pitch_details_ibfk_1` FOREIGN KEY (`football_pitch_id`) REFERENCES `football_pitches` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`football_pitch_id`) REFERENCES `football_pitches` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_ibfk_3` FOREIGN KEY (`code`) REFERENCES `discounts` (`code`);

--
-- Các ràng buộc cho bảng `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`type`) REFERENCES `user_types` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
