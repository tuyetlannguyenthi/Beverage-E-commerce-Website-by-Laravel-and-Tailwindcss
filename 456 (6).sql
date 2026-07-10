-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Máy chủ: localhost:3306
-- Thời gian đã tạo: Th7 08, 2026 lúc 01:57 AM
-- Phiên bản máy phục vụ: 8.4.3
-- Phiên bản PHP: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `456`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `banner`
--

CREATE TABLE `banner` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `link` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `position` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'slideshow',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int UNSIGNED NOT NULL,
  `created_by` int UNSIGNED NOT NULL,
  `updated_by` int UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` int UNSIGNED NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `banner`
--

INSERT INTO `banner` (`id`, `name`, `link`, `image`, `position`, `description`, `sort_order`, `created_by`, `updated_by`, `created_at`, `updated_at`, `status`, `deleted_at`) VALUES
(1, 'Slider show update 2', NULL, '20260606044230.jpg', 'slideshow', 'aaaa', 1, 1, 1, '2024-12-29 02:47:43', '2026-06-05 21:42:30', 1, NULL),
(2, 'Slider show', NULL, '20260606043831.jpg', 'slideshow', 'Mo ta', 1, 1, 1, '2024-12-29 02:47:43', '2026-06-05 21:38:31', 1, NULL),
(3, 'Slider show', NULL, '20260606043843.jpg', 'slideshow', 'Mo ta', 1, 1, 1, '2024-12-29 02:47:43', '2026-06-05 21:38:43', 1, NULL),
(14, 'Handmade', NULL, '20260422174401.webp', 'home-main', 'asd', 0, 1, 1, '2026-04-22 10:44:01', '2026-04-22 10:46:30', 1, '2026-04-22 10:46:30'),
(15, 'nước ép táo đỏ nguyên chất1', NULL, '20260422174533.jpg', 'home-main', 'asd', 0, 1, NULL, '2026-04-22 10:45:33', '2026-04-22 10:46:22', 1, '2026-04-22 10:46:22'),
(16, 'Handmade', NULL, '20260423014134.jpg', 'home-main', 'ád1', 0, 1, 1, '2026-04-22 18:41:34', '2026-04-22 18:41:59', 2, '2026-04-22 18:41:59');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `brands`
--

CREATE TABLE `brands` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `banner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Shop banner image',
  `rating` decimal(3,2) NOT NULL DEFAULT '0.00' COMMENT 'Average rating',
  `response_rate` decimal(5,2) NOT NULL DEFAULT '100.00' COMMENT 'Chat response rate percentage',
  `total_reviews` int NOT NULL DEFAULT '0' COMMENT 'Total number of reviews',
  `total_products` int NOT NULL DEFAULT '0' COMMENT 'Total products in shop',
  `total_followers` int NOT NULL DEFAULT '0' COMMENT 'Total followers',
  `joined_date` timestamp NULL DEFAULT NULL COMMENT 'Date shop joined platform',
  `is_verified` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Is shop verified',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `sort_order` int UNSIGNED NOT NULL DEFAULT '0',
  `created_by` int UNSIGNED NOT NULL DEFAULT '1',
  `updated_by` int UNSIGNED DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` int UNSIGNED NOT NULL DEFAULT '1',
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `brands`
--

INSERT INTO `brands` (`id`, `name`, `slug`, `image`, `banner`, `rating`, `response_rate`, `total_reviews`, `total_products`, `total_followers`, `joined_date`, `is_verified`, `description`, `sort_order`, `created_by`, `updated_by`, `created_at`, `updated_at`, `status`, `deleted_at`) VALUES
(1, 'Coca-Cola Official', 'coca-cola-official', '1777022150_69eb34c63e6d5.png', 'coca-cola-banner.png', 4.80, 98.00, 0, 15, 5250, '2024-04-16 19:29:25', 1, 'Cửa hàng chính thức của Coca-Cola - Thương hiệu nước uống hàng đầu thế giới', 1, 1, 1, '2026-04-16 19:29:25', '2026-04-24 02:15:50', 1, NULL),
(2, 'Red Bull Vietnam', 'red-bull-vietnam', '1777022184_69eb34e8ebc10.jpg', 'redbull-banner.png', 4.70, 96.00, 0, 12, 3820, '2024-10-16 19:29:25', 1, 'Red Bull Việt Nam - Năng lượng cho bạn', 1, 1, 1, '2026-04-16 19:29:25', '2026-04-24 02:16:24', 1, NULL),
(3, 'Vfresh Store', 'vfresh-store', '1777022210_69eb35024b5c4.png', 'vfresh-banner.png', 4.60, 95.00, 0, 18, 2150, '2025-07-16 19:29:25', 1, 'Vfresh - Nước trái cây tươi mát và dinh dưỡng', 1, 1, 1, '2026-04-16 19:29:25', '2026-04-24 02:16:50', 1, NULL),
(4, 'Vĩnh Hảo', 'vinh-hao', 'vinhhao.webp', 'vinhhao-banner.png', 4.60, 95.00, 0, 18, 2150, '2025-07-16 19:29:25', 1, 'Nước khoáng thiên nhiên Vĩnh Hảo Việt Nam, giàu khoáng chất, tốt cho tiêu hóa, xương, da và cân bằng điện giải.', 1, 1, NULL, '2026-04-16 19:29:25', '2026-04-19 00:06:18', 1, NULL),
(5, 'Handmade', 'handmade', '1776581904_69e47d1010601.jpg', 'banner_1776581856_69e47ce05bd39.jpg', 0.00, 100.00, 0, 0, 0, '2026-04-18 23:57:36', 0, 'asd', 4, 1, NULL, '2026-04-18 23:57:36', '2026-04-19 00:06:18', 1, NULL),
(7, 'hana1', 'hana1', '1776583661_69e483eda8961.jpg', NULL, 0.00, 100.00, 0, 0, 0, '2026-04-19 00:27:41', 0, 'dgf', 6, 1, 1, '2026-04-19 00:27:41', '2026-04-22 12:35:02', 0, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `parent_id` int UNSIGNED NOT NULL,
  `sort_order` int UNSIGNED NOT NULL,
  `image` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` int UNSIGNED NOT NULL,
  `updated_by` int UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` int UNSIGNED NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `parent_id`, `sort_order`, `image`, `description`, `created_by`, `updated_by`, `created_at`, `updated_at`, `status`, `deleted_at`) VALUES
(1, 'Nước có ga', 'nuoc-co-ga', 0, 1, '20250814200347.jpg', 'Description for Category 1', 1, 1, '2024-12-29 02:47:43', '2025-08-14 13:03:47', 1, NULL),
(2, 'Nước trái cây', 'nuoc-trai-cay', 0, 1, '20250814200431.jpg', 'Description for Category 2', 1, 1, '2024-12-29 02:47:43', '2025-08-14 13:04:31', 1, NULL),
(3, 'Nước khoáng có ga', 'nuoc-khoang-co-ga', 1, 1, '20250814200513.jpg', 'Description for Category 3', 1, 1, '2024-12-29 02:47:43', '2025-08-14 13:05:13', 1, NULL),
(4, 'Nước tăng lực có ga', 'nuoc-tang-luc-co-ga', 1, 1, '20250814200529.jpg', 'Description for Category 4', 1, 1, '2024-12-29 02:47:43', '2025-08-14 13:05:29', 1, NULL),
(5, 'Nước ép tươi', 'nuoc-ep-tuoi', 2, 1, '20250814200634.jpg', 'Description for Category 5', 1, 1, '2024-12-29 02:47:43', '2025-08-14 13:06:34', 1, NULL),
(6, 'Nước trái cây đóng chai/hộp', 'nuoc-trai-cay-dong-chai-hoac-hop', 2, 1, '20250814200653.jpg', 'Description for Category 6', 1, 1, '2024-12-29 02:47:43', '2025-08-14 13:06:53', 1, NULL),
(12, 'Coca Cola Stevia xanh mint', 'coca-cola-stevia-xanh-mint', 0, 0, 'default.png', '', 1, NULL, '2025-09-05 03:59:16', '2025-09-05 03:59:27', 2, '2025-09-05 03:59:27'),
(13, 'Vĩnh Hảo a1', 'vnh-hoaa', 0, 0, 'default.png', '', 1, 1, '2025-09-05 05:38:52', '2025-09-05 05:39:05', 2, '2025-09-05 05:39:05'),
(14, 'Vĩnh Hảo A', 'vnh-hoaa', 0, 0, 'default.png', '', 1, 1, '2025-09-05 05:47:58', '2025-09-05 05:48:11', 2, '2025-09-05 05:48:11'),
(15, 'Vĩnh Hảo AAA', 'vnh-hoaaaa', 0, 0, 'default.png', '', 1, 1, '2025-09-05 05:58:47', '2025-09-05 05:58:59', 2, '2025-09-05 05:58:59'),
(18, 'Handmade', 'handmade', 0, 0, '20260423013836.jpg', 'asd', 1, 1, '2026-04-22 18:38:37', '2026-04-22 18:39:20', 1, '2026-04-22 18:39:20');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chat_histories`
--

CREATE TABLE `chat_histories` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `session_id` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `bot_response` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `intent` varchar(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `chat_histories`
--

INSERT INTO `chat_histories` (`id`, `user_id`, `session_id`, `user_message`, `bot_response`, `intent`, `created_at`, `updated_at`) VALUES
(1, NULL, 'sess_1782233165640_cpskuc4', 'sprite', 'Chào bạn, LanShop có sản phẩm [Sprite Lemonade 330ml](http://localhost:8000/chi-tiet-san-pham/sprite-lemonade-330ml) với các lựa chọn sau:\n\n*   **Lon 330ml:**\n    *   Giá ₫900 (còn 41 sản phẩm)\n    *   Giá ₫3.927 (còn 39 sản phẩm)\n*   **Hộp chai 500ml:**\n    *   Giá ₫1.725 (còn 64 sản phẩm)\n    *   Giá ₫3.782 (còn 75 sản phẩm)\n*   **Hộp carton 1L:**\n    *   Giá ₫1.229 (còn 90 sản phẩm)\n    *   Giá ₫3.542 (còn 144 sản phẩm)\n\nBạn muốn tham khảo loại nào ạ?', 'product', '2026-06-23 09:47:18', '2026-06-23 09:47:18'),
(2, NULL, NULL, 'Chính sách đổi trả như thế nào?', 'Dạ, LanShop có chính sách đổi trả rất linh hoạt để bạn yên tâm mua sắm nè:\n\n*   **Thời gian đổi trả:** Bạn được đổi trả miễn phí trong vòng **30 ngày** kể từ ngày nhận hàng. LanShop hoàn tiền **100%** giá trị sản phẩm nếu lỗi do nhà sản xuất hoặc shop giao sai.\n*   **Điều kiện đổi trả:** Sản phẩm cần còn nguyên seal, chưa mở nắp hoặc bị hư hỏng do vận chuyển. Đối với đồ uống đóng chai/lon, sản phẩm không được móp méo, rò rỉ. Bạn nhớ giữ hóa đơn hoặc mã đơn hàng hợp lệ nha.', 'policy', '2026-06-23 09:47:29', '2026-06-23 09:47:29'),
(3, NULL, 'sess_1782233165640_cpskuc4', 'có loại khác không t vừa chạy bộ', 'Dạ, hiện tại em chưa có thông tin chính xác về phần này, bạn vui lòng để lại số điện thoại hoặc liên hệ hotline 1900 1234 để nhân viên hỗ trợ mình liền nhé!', 'product', '2026-06-23 09:48:24', '2026-06-23 09:48:24'),
(4, 20, 'sess_1782233165640_cpskuc4', 't vừa cahyj bộ khát quá', 'Dạ, hiện tại em chưa có thông tin chính xác về phần này, bạn vui lòng để lại số điện thoại hoặc liên hệ hotline 1900 1234 để nhân viên hỗ trợ mình liền nhé!', 'policy', '2026-06-23 10:25:39', '2026-06-23 10:25:39'),
(5, 20, 'sess_1782233165640_cpskuc4', 't vừa chạy bộ khát quá', 'Dạ, hiện tại em chưa có thông tin chính xác về phần này, bạn vui lòng để lại số điện thoại hoặc liên hệ hotline 1900 1234 để nhân viên hỗ trợ mình liền nhé!', 'policy', '2026-06-23 10:25:58', '2026-06-23 10:25:58'),
(6, 20, 'sess_1782233165640_cpskuc4', 'vận động mạnh', 'Dạ, hiện tại em chưa có thông tin chính xác về phần này, bạn vui lòng để lại số điện thoại hoặc liên hệ hotline 1900 1234 để nhân viên hỗ trợ mình liền nhé!', 'policy', '2026-06-23 10:26:13', '2026-06-23 10:26:13'),
(7, 20, 'sess_1782233165640_cpskuc4', 'sprite', 'Dạ, thông tin **Sprite Lemonade 330ml** bên em như sau:\n\n• **Hộp carton 1L**: ₫4.428 → **₫3.542** (Còn 144 sp)\n• **Hộp chai 500ml**: ₫4.728 → **₫3.782** (Còn 75 sp)\n• **Lon 330ml**: ₫4.909 → **₫3.927** (Còn 39 sp)\n• **Lon 330ml**: ₫1.092 → **₫900** (Còn 41 sp)\n• **Hộp carton 1L**: ₫1.536 → **₫1.229** (Còn 90 sp)\n• **Hộp chai 500ml**: ₫2.156 → **₫1.725** (Còn 64 sp)\n\nXem chi tiết: [Sprite Lemonade 330ml](http://localhost:8000/chi-tiet-san-pham/sprite-lemonade-330ml)', 'product', '2026-06-23 10:26:29', '2026-06-23 10:26:29');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `contact`
--

CREATE TABLE `contact` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `reply_id` int UNSIGNED NOT NULL DEFAULT '0',
  `user_id` int UNSIGNED NOT NULL DEFAULT '0',
  `created_by` int UNSIGNED NOT NULL,
  `updated_by` int UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `status` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `contact`
--

INSERT INTO `contact` (`id`, `name`, `email`, `phone`, `title`, `content`, `reply_id`, `user_id`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`, `status`) VALUES
(1, 'Sara-san1', 'sara.work@gmail.com', '123456789', 'Đề nghị cung cấp thông tin sản phẩm', 'Bạn có thể cung cấp thêm thông tin chi tiết về sản phẩm X không?', 0, 1, 1, 1, '2024-12-29 02:47:43', '2026-04-20 19:25:31', NULL, 1),
(2, 'hana', 'hana@gmail.com', '12345678', 'cung cấp thông tin', 'hoàn trả', 0, 0, 1, 1, '2026-04-22 12:07:37', '2026-04-22 12:12:10', NULL, 1),
(3, 'lily', 'lily@gmail.com', '234579654', 'điều khoản', 'hoàn trả', 0, 0, 1, 1, '2026-04-22 12:13:10', '2026-04-22 12:13:31', NULL, 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `menu`
--

CREATE TABLE `menu` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `link` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `position` enum('mainmenu','footermenu') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'mainmenu',
  `table_id` int UNSIGNED DEFAULT NULL,
  `sort_order` int UNSIGNED NOT NULL DEFAULT '0',
  `parent_id` int UNSIGNED NOT NULL DEFAULT '0',
  `created_by` int UNSIGNED NOT NULL,
  `updated_by` int UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `status` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `menu`
--

INSERT INTO `menu` (`id`, `name`, `link`, `type`, `position`, `table_id`, `sort_order`, `parent_id`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`, `status`) VALUES
(1, 'Trang chủ', '/', 'internal', 'mainmenu', NULL, 1, 0, 1, 1, '2024-12-29 02:47:43', '2024-12-31 03:54:02', NULL, 1),
(2, 'Giới thiệu', '/gioi-thieu', 'internal', 'mainmenu', NULL, 1, 0, 1, NULL, '2024-12-29 02:47:43', NULL, NULL, 1),
(3, 'Tất cả sản phẩm', '/tat-ca-san-pham', 'internal', 'mainmenu', NULL, 1, 0, 1, NULL, '2024-12-29 02:47:43', NULL, NULL, 1),
(4, 'Nước có ga', '/danh-muc/nuoc-co-ga', 'internal', 'mainmenu', NULL, 1, 0, 1, 1, '2024-12-29 02:47:43', '2026-06-04 03:14:07', NULL, 1),
(5, 'Nước khoáng có ga', '/danh-muc/nuoc-khoang-co-ga', 'internal', 'mainmenu', NULL, 1, 4, 1, NULL, '2024-12-29 02:47:43', NULL, NULL, 1),
(11, 'Nước tăng lực có ga', '/danh-muc/nuoc-tang-luc-co-ga', 'internal', 'mainmenu', NULL, 1, 4, 1, NULL, '2024-12-29 02:47:43', NULL, NULL, 1),
(12, 'Nước trái cây', '/danh-muc/nuoc-trai-cay', 'internal', 'mainmenu', NULL, 1, 0, 1, 1, '2024-12-29 02:47:43', '2026-06-04 03:15:37', NULL, 1),
(13, 'Thương Hiệu', '/thuong-hieu', 'internal', 'mainmenu', NULL, 1, 0, 1, 1, '2024-12-29 02:47:43', '2026-04-24 01:37:41', NULL, 1),
(14, 'Liên hệ', '/lien-he', 'internal', 'footermenu', NULL, 1, 0, 1, NULL, '2024-12-29 02:47:43', NULL, NULL, 1),
(15, 'Giới thiệu\r\n', '/gioi-thieu', 'internal', 'footermenu', NULL, 1, 0, 1, NULL, '2024-12-29 02:47:43', NULL, NULL, 1),
(16, 'Nước ép tươi', '/danh-muc/nuoc-ep-tuoi', 'internal', 'mainmenu', NULL, 1, 12, 1, NULL, '2024-12-29 02:47:43', NULL, NULL, 1),
(17, 'Nước trái cây đóng chai/hộp', '/danh-muc/nuoc-trai-cay-dong-chai-hoac-hop', '', 'mainmenu', NULL, 1, 12, 1, NULL, '2024-12-29 02:47:43', NULL, NULL, 1),
(18, 'Bài Viết', '/tat-ca-bai-viet', 'internal', 'mainmenu', NULL, 1, 0, 1, 1, '2024-12-29 02:47:43', '2026-04-24 01:32:16', NULL, 1),
(19, 'Tất cả bài viết\r\n', '/tat-ca-bai-viet', 'internal', 'mainmenu', NULL, 1, 18, 1, NULL, '2024-12-29 02:47:43', NULL, NULL, 1),
(20, 'Bài viết Mới\r\n', '/bai-viet-moi', 'internal', 'mainmenu', NULL, 1, 18, 1, NULL, '2024-12-29 02:47:43', NULL, NULL, 1),
(21, 'Bài viết theo chủ đề\r\n', '/chuyen-muc/tin-tuc', 'internal', 'mainmenu', NULL, 1, 18, 1, NULL, '2024-12-29 02:47:43', NULL, NULL, 1),
(22, 'Coca-cola', '/thuong-hieu/coca-cola', 'internal', 'mainmenu', NULL, 1, 13, 1, NULL, '2024-12-29 02:47:43', NULL, NULL, 1),
(23, 'Red Bull', '/thuong-hieu/red-bull', 'internal', 'mainmenu', NULL, 1, 13, 1, NULL, '2024-12-29 02:47:43', NULL, NULL, 1),
(24, 'Vfresh', '/thuong-hieu/vfresh', 'internal', 'mainmenu', NULL, 1, 13, 1, NULL, '2024-12-29 02:47:43', NULL, NULL, 1),
(25, 'Vĩnh Hảo', '/thuong-hieu/vinh-hao', 'internal', 'mainmenu', NULL, 1, 13, 1, NULL, '2024-12-29 02:47:43', NULL, NULL, 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_100000_create_password_resets_table', 1),
(2, '2019_08_19_000000_create_failed_jobs_table', 1),
(3, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(4, '2024_12_10_103751_create_contact_table', 1),
(5, '2024_12_10_103801_create_menu_table', 1),
(6, '2024_12_10_103819_create_order_table', 1),
(7, '2024_12_10_103835_create_orderdetail_table', 1),
(8, '2024_12_10_103845_create_post_table', 1),
(9, '2024_12_10_103903_create_topic_table', 1),
(10, '2024_12_17_111630_create_banner_table', 1),
(11, '2024_12_29_081626_create_users_table', 1),
(12, '2024_12_29_090518_create_products_table', 1),
(13, '2024_12_29_093832_create_categories_table', 1),
(14, '2024_12_29_094018_create_brands_table', 1),
(16, '2025_09_05_141920_add_payment_column_to_order_table', 1),
(17, '2025_08_21_000001_add_payment_columns_to_order_tables', 2),
(18, '2026_04_16_000001_create_vouchers_table', 3),
(19, '2026_04_16_000002_create_voucher_user_table', 3),
(20, '2026_04_16_000003_create_voucher_redemptions_table', 3),
(21, '2026_04_16_000004_add_voucher_fields_to_order_table', 3),
(22, '2025_04_17_000001_add_shop_profile_fields_to_brands_table', 4),
(23, '2026_04_16_000005_alter_orderdetail_add_gift_fields', 5),
(24, '2026_04_16_000006_add_membership_level_to_users_table', 5),
(25, '2026_04_17_000001_redesign_product_structure', 5),
(26, '2026_04_17_054032_make_price_sale_nullable_in_products_table', 5),
(27, '2026_04_19_000001_make_brand_image_nullable', 6),
(28, '2026_04_19_000002_fix_brands_table_schema', 7),
(29, '2026_04_22_163100_add_shop_id_to_products_table', 8),
(30, '2026_04_22_172525_add_note_to_order_table', 9),
(31, '2026_04_22_173307_add_shipping_fee_to_order_table', 10),
(32, '2026_04_22_174244_change_position_type_in_banner_table', 11),
(33, '2026_04_22_174921_modify_users_table_fullname_length', 12),
(34, '2026_04_22_190625_make_contact_fields_nullable_table', 13),
(35, '2026_04_22_192002_modify_post_table_nullable_fields', 14),
(36, '2026_04_22_192454_make_products_thumbnail_nullable', 15),
(37, '2026_04_22_193042_add_sort_order_to_post_table', 16),
(38, '2026_04_24_085626_create_stock_movements_table', 17),
(39, '2026_04_24_090627_make_created_by_nullable_in_stock_movements', 18),
(40, '2026_04_28_020838_add_qty_defective_to_products_table', 19),
(41, '2026_04_28_020930_add_cancel_reason_to_order_table', 19),
(42, '2026_04_28_075944_add_return_fields_to_order_table', 20),
(43, '2026_04_28_081106_create_order_histories_table', 21),
(44, '2026_06_03_000001_fix_order_histories_add_old_new_status', 22),
(45, '2026_06_03_000002_fix_stock_movements_add_order_id', 23),
(46, '2026_06_04_162552_add_location_fields_to_shops_table', 24),
(47, '2026_06_06_000001_add_feature_columns_to_products_table', 25),
(48, '2026_06_23_000001_add_variant_thumbnail_and_orderdetail_variant_id', 26),
(49, '2026_06_23_100000_create_chat_histories_table', 27);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `order`
--

CREATE TABLE `order` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `name` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `note` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_by` int UNSIGNED NOT NULL,
  `updated_by` int UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `status` int UNSIGNED NOT NULL,
  `cancel_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `return_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `return_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cod',
  `shipping_fee` decimal(12,2) NOT NULL DEFAULT '0.00',
  `voucher_id` bigint UNSIGNED DEFAULT NULL,
  `voucher_code` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `discount_total` decimal(12,2) NOT NULL DEFAULT '0.00',
  `shipping_discount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `free_shipping` tinyint(1) NOT NULL DEFAULT '0',
  `gift_product_id` bigint UNSIGNED DEFAULT NULL,
  `voucher_note` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `order`
--

INSERT INTO `order` (`id`, `user_id`, `name`, `email`, `phone`, `address`, `note`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`, `status`, `cancel_reason`, `return_reason`, `return_type`, `payment`, `shipping_fee`, `voucher_id`, `voucher_code`, `discount_total`, `shipping_discount`, `free_shipping`, `gift_product_id`, `voucher_note`) VALUES
(1, 1, 'Customer 1', 'customer1@example.com', '123456781', 'Address 1', NULL, 1, 1, '2024-12-29 02:47:43', '2025-09-04 08:13:36', NULL, 3, NULL, NULL, NULL, 'cod', 0.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(2, 5, 'Customer 2', 'customer2@example.com', '123456782', 'Address 2', NULL, 1, NULL, '2024-12-29 02:47:43', '2026-06-02 19:43:13', NULL, 0, NULL, NULL, NULL, 'cod', 0.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(3, 3, 'Customer 3', 'customer3@example.com', '123456783', 'Address 3', NULL, 1, NULL, '2024-12-29 02:47:43', '2026-06-02 19:43:13', NULL, 0, NULL, NULL, NULL, 'cod', 0.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(4, 5, 'Customer 4', 'customer4@example.com', '123456784', 'Address 4', NULL, 1, NULL, '2024-12-29 02:47:43', '2026-06-02 19:43:13', NULL, 0, NULL, NULL, NULL, 'cod', 0.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(5, 4, 'Customer 5', 'customer5@example.com', '123456785', 'Address 5', NULL, 1, NULL, '2024-12-29 02:47:43', '2026-06-02 19:43:13', NULL, 0, NULL, NULL, NULL, 'cod', 0.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(6, 3, 'Customer 6', 'customer6@example.com', '123456786', 'Address 6', NULL, 1, NULL, '2024-12-29 02:47:43', '2026-06-02 19:43:13', NULL, 0, NULL, NULL, NULL, 'cod', 0.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(7, 1, 'Customer 7', 'customer7@example.com', '123456787', 'Address 7', NULL, 1, NULL, '2024-12-29 02:47:43', '2026-06-02 19:43:13', NULL, 0, NULL, NULL, NULL, 'cod', 0.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(8, 4, 'Customer 8', 'customer8@example.com', '123456788', 'Address 8', NULL, 1, NULL, '2024-12-29 02:47:43', '2026-06-02 19:43:13', NULL, 0, NULL, NULL, NULL, 'cod', 0.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(9, 5, 'Customer 9', 'customer9@example.com', '123456789', 'Address 9', NULL, 1, NULL, '2024-12-29 02:47:43', '2026-06-02 19:43:13', NULL, 0, NULL, NULL, NULL, 'cod', 0.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(10, 2, 'Customer 10', 'customer10@example.com', '1234567810', 'Address 10', NULL, 1, NULL, '2024-12-29 02:47:43', '2026-06-02 19:43:13', NULL, 0, NULL, NULL, NULL, 'cod', 0.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(11, 14, 'dienloi1', 'hodienloiupdate@gmail.com', '0987654321', 'hhh', NULL, 14, NULL, '2025-01-13 01:37:24', '2026-06-02 19:43:13', NULL, 0, NULL, NULL, NULL, 'cod', 0.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(12, 14, 'dienloi2', 'hodienloiupdate@gmail.com', '0987654321', 'hhh', NULL, 14, NULL, '2025-01-13 01:39:51', '2026-06-02 19:43:13', NULL, 0, NULL, NULL, NULL, 'cod', 0.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(13, 14, 'dienloi3', 'hodienloiupdate@gmail.com', '0987654321', 'hhh', NULL, 14, NULL, '2025-01-13 01:41:14', '2026-06-02 19:43:13', NULL, 0, NULL, NULL, NULL, 'cod', 0.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(14, 14, 'dienloi4', 'hodienloiupdate@gmail.com', '0987654321', 'hhh', NULL, 14, NULL, '2025-01-13 01:41:55', '2026-06-02 19:43:13', NULL, 0, NULL, NULL, NULL, 'cod', 0.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(16, 14, 'dienloi6', 'hodienloiupdate@gmail.com', '0987654321', 'hhh', NULL, 14, NULL, '2025-01-13 02:12:33', '2026-06-02 19:43:13', NULL, 0, NULL, NULL, NULL, 'cod', 0.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(17, 14, 'Hồ DIên Lợiupdate27656', 'hodienloiupdate@gmail.com', '0987654321', '33', NULL, 14, NULL, '2025-01-13 02:21:15', '2026-06-02 19:43:13', NULL, 0, NULL, NULL, NULL, 'cod', 0.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(19, 14, 'SPGIOHANGso1', 'sp1@gmail.com', '090999772', 'hhh', NULL, 14, 1, '2025-01-13 02:32:57', '2025-09-05 03:58:25', NULL, 2, NULL, NULL, NULL, 'cod', 0.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(20, 15, 'lan13', 'lan@gmail.com', '01010101', 'phường 6', NULL, 15, 1, '2025-08-14 12:42:49', '2025-09-05 05:59:35', NULL, 2, NULL, NULL, NULL, 'cod', 0.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(21, 15, '', 'tuyet@gmail.com', '', '', NULL, 15, NULL, '2025-09-05 07:21:13', '2025-09-05 07:21:14', NULL, 1, NULL, NULL, NULL, 'vnpay', 0.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(22, 15, 'lan1', 'tuyet@gmail.com', '01010101', 'phường 6', NULL, 15, 1, '2025-09-05 07:23:59', '2026-04-20 19:08:15', NULL, 2, NULL, NULL, NULL, 'vnpay', 0.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(23, 18, 'lan', 'as@gmail.com', '123456789', '12 phường', NULL, 18, NULL, '2026-04-21 20:50:51', '2026-06-02 19:43:13', NULL, 0, NULL, NULL, NULL, 'cod', 0.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(24, 18, 'lan', 'as@gmail.com', '12345678', '12 phường', NULL, 18, NULL, '2026-04-22 09:24:21', '2026-04-22 09:24:21', NULL, 1, NULL, NULL, NULL, 'vnpay', 0.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(25, 1, 'Handmade', 'as@gmail.com', '123456789', 'phường 12', 'dễ vỡ', 1, 1, '2026-04-22 10:28:03', '2026-06-05 08:59:54', NULL, 2, NULL, NULL, NULL, 'cod', 0.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(26, 1, 'Handmade', 'as@gmail.com', '1234567890', 'phường 12', 'dễ vỡ', 1, 1, '2026-04-22 10:29:03', '2026-04-23 00:06:38', NULL, 3, NULL, NULL, NULL, 'cod', 0.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(27, 1, 'Handmade', 'as@gmail.com', '12345678', 'phường 12', 'dễ vỡ', 1, 1, '2026-04-22 10:31:19', '2026-04-24 01:49:11', NULL, 1, NULL, NULL, NULL, 'vnpay', 20000.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(28, 1, 'Handmade12', 'as@gmail.com', '123456789', '12', 'da', 1, 1, '2026-04-22 18:40:22', '2026-04-22 18:41:01', '2026-04-22 18:41:01', 1, NULL, NULL, NULL, 'cod', 0.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(29, 1, 'Handmade123', 'as123@gmail.com', '12345678', 'phường 12', 'đễ vỡ', 1, 1, '2026-04-24 02:11:40', '2026-05-14 20:24:30', NULL, 2, NULL, NULL, NULL, 'cod', 12000.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(30, 20, 'lan1', 'tuyetlannguyenthi.work@gmail.com', '0388722197', 'phường 6', NULL, 20, NULL, '2026-06-02 18:53:57', '2026-06-02 20:05:16', NULL, 1, NULL, NULL, NULL, 'vnpay', 0.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(31, 20, 'plan', 'tuyetlannguyenthi.work@gmail.com', '0388722197', 'phường 6', NULL, 20, 1, '2026-06-02 19:09:09', '2026-06-05 08:38:57', NULL, 1, NULL, NULL, NULL, 'cod', 0.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(32, 20, 'plan', 'tuyetlannguyenthi.work@gmail.com', '0388722197', 'phường 6', NULL, 20, 20, '2026-06-02 19:42:10', '2026-06-03 02:56:54', NULL, 0, NULL, NULL, NULL, 'cod', 0.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(33, 20, 'plana', 'tuyetlannguyenthi.work@gmail.com', '0388722197', 'phường 6', NULL, 20, NULL, '2026-06-04 02:21:40', '2026-06-04 02:21:40', NULL, 0, NULL, NULL, NULL, 'cod', 0.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(34, 2, 'Nguyễn Văn A', 'test_buyer@gmail.com', '0912345678', '123 Đường ABC, Hà Nội', NULL, 2, NULL, '2026-06-05 20:55:32', '2026-06-05 20:55:32', NULL, 0, NULL, NULL, NULL, 'cod', 0.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(35, 2, 'Nguyễn Văn A', 'test_buyer@gmail.com', '0912345678', '123 Đường ABC, Hà Nội', NULL, 2, NULL, '2026-06-05 21:02:49', '2026-06-05 21:02:49', NULL, 0, NULL, NULL, NULL, 'cod', 0.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(36, 2, 'Nguyễn Văn A', 'test_buyer@gmail.com', '0912345678', '123 Đường ABC, Hà Nội', NULL, 2, NULL, '2026-06-05 21:16:14', '2026-06-05 21:16:14', NULL, 0, NULL, NULL, NULL, 'cod', 0.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(37, 20, 'lan', 'tuyetlannguyenthi.work@gmail.com', '0388722197', 'phường 6', NULL, 20, NULL, '2026-06-05 23:10:55', '2026-06-05 23:10:55', NULL, 1, NULL, NULL, NULL, 'vnpay', 0.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(38, 20, 'lan', 'tuyetlannguyenthi.work@gmail.com', '0388722197', 'phường 6', NULL, 20, NULL, '2026-06-05 23:15:44', '2026-06-05 23:15:44', NULL, 1, NULL, NULL, NULL, 'vnpay', 0.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(39, 2, 'Nguyễn Văn A', 'test_buyer@gmail.com', '0912345678', '123 Đường ABC, Hà Nội', NULL, 2, NULL, '2026-06-22 04:09:31', '2026-06-22 04:09:31', NULL, 0, NULL, NULL, NULL, 'cod', 0.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(40, 20, 'lan', 'tuyetlannguyenthi.work@gmail.com', '0388722197', 'phường 6', NULL, 20, NULL, '2026-06-22 04:27:34', '2026-06-22 04:27:34', NULL, 1, NULL, NULL, NULL, 'vnpay', 0.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(41, 20, 'lanNGUYEN', 'tuyetlannguyenthi.work@gmail.com', '0388722197', 'phường 6', NULL, 20, 20, '2026-06-22 04:33:38', '2026-06-22 04:34:02', NULL, 1, NULL, NULL, NULL, 'vnpay', 0.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(42, 2, 'Nguyễn Văn A', 'test_buyer@gmail.com', '0912345678', '123 Đường ABC, Hà Nội', NULL, 2, NULL, '2026-06-22 04:54:20', '2026-06-22 04:54:20', NULL, 0, NULL, NULL, NULL, 'cod', 0.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(43, 2, 'Nguyễn Văn A', 'test_buyer@gmail.com', '0912345678', '123 Đường ABC, Hà Nội', NULL, 2, NULL, '2026-06-22 20:07:07', '2026-06-22 20:07:07', NULL, 0, NULL, NULL, NULL, 'cod', 0.00, NULL, NULL, 0.00, 0.00, 0, NULL, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `orderdetail`
--

CREATE TABLE `orderdetail` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` int UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED DEFAULT NULL,
  `variant_id` int UNSIGNED DEFAULT NULL,
  `qty` int UNSIGNED NOT NULL,
  `price` double NOT NULL,
  `discount` double NOT NULL,
  `amount` double NOT NULL,
  `payment` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cod',
  `is_gift` tinyint(1) NOT NULL DEFAULT '0',
  `meta` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `orderdetail`
--

INSERT INTO `orderdetail` (`id`, `order_id`, `product_id`, `variant_id`, `qty`, `price`, `discount`, `amount`, `payment`, `is_gift`, `meta`, `deleted_at`) VALUES
(1, 7, 1, NULL, 1, 20000, 73, 191, 'cod', 0, NULL, NULL),
(2, 4, 2, NULL, 5, 15000, 59, 110, 'cod', 0, NULL, NULL),
(3, 5, 9, NULL, 3, 14000, 76, 568, 'cod', 0, NULL, NULL),
(4, 5, 9, NULL, 4, 16000, 3, 774, 'cod', 0, NULL, NULL),
(5, 6, 10, NULL, 5, 15000, 77, 443, 'cod', 0, NULL, NULL),
(6, 9, 3, NULL, 3, 13000, 77, 516, 'cod', 0, NULL, NULL),
(7, 3, 4, NULL, 1, 17000, 59, 765, 'cod', 0, NULL, NULL),
(8, 2, 8, NULL, 4, 12000, 17, 806, 'cod', 0, NULL, NULL),
(9, 3, 9, NULL, 3, 14000, 43, 244, 'cod', 0, NULL, NULL),
(10, 2, 2, NULL, 3, 28400, 99, 202, 'cod', 0, NULL, NULL),
(11, 11, 11, NULL, 2, 1, 0, 2, 'cod', 0, NULL, NULL),
(12, 11, 3, NULL, 1, 17500, 0, 7775, 'cod', 0, NULL, NULL),
(13, 15, 2, NULL, 1, 17500, 0, 3099, 'cod', 0, NULL, NULL),
(14, 15, 1, NULL, 4, 18500, 0, 18964, 'cod', 0, NULL, NULL),
(15, 16, 1, NULL, 1, 17000, 0, 4741, 'cod', 0, NULL, NULL),
(16, 17, 1, NULL, 1, 13500, 0, 4741, 'cod', 0, NULL, NULL),
(17, 19, 2, NULL, 1, 13099, 0, 3099, 'cod', 0, NULL, NULL),
(18, 19, 3, NULL, 1, 17775, 0, 7775, 'cod', 0, NULL, NULL),
(19, 20, 1, NULL, 2, 4741, 0, 9482, 'cod', 0, NULL, NULL),
(20, 21, 1, NULL, 1, 2000, 0, 2000, 'vnpay', 0, NULL, NULL),
(21, 22, 1, NULL, 1, 2000, 0, 2000, 'vnpay', 0, NULL, NULL),
(22, 23, 7, NULL, 3, 994, 0, 2982, 'cod', 0, NULL, NULL),
(23, 24, 9, NULL, 1, 1062, 0, 1062, 'vnpay', 0, NULL, NULL),
(24, 26, 3, NULL, 1, 3478, 0, 3478, 'cod', 0, 'Hộp carton 1L', '2026-04-22 18:56:18'),
(25, 27, 1, NULL, 1, 2997, 0, 2997, 'cod', 0, 'Lon 330ml', '2026-04-22 10:34:42'),
(26, 27, 1, NULL, 1, 2997, 0, 2997, 'cod', 0, 'Lon 330ml', '2026-04-24 01:49:11'),
(27, 28, 1, NULL, 2, 2997, 0, 5994, 'cod', 0, 'Lon 330ml', '2026-04-22 18:40:53'),
(28, 28, 1, NULL, 2, 2997, 0, 5994, 'cod', 0, 'Lon 330ml', NULL),
(29, 26, 3, NULL, 1, 3478, 0, 3478, 'cod', 0, 'Hộp carton 1L', NULL),
(30, 27, 1, NULL, 1, 2997, 0, 2997, 'cod', 0, 'Lon 330ml', NULL),
(31, 29, 1, NULL, 4, 940, 0, 3760, 'cod', 0, 'Hộp carton 1L', '2026-05-14 20:24:30'),
(32, 29, 1, NULL, 4, 940, 0, 3760, 'cod', 0, 'Hộp carton 1L', NULL),
(33, 30, 4, NULL, 1, 1082, 0, 1082, 'vnpay', 0, NULL, NULL),
(34, 31, 53, NULL, 1, 2631, 0, 2631, 'cod', 0, NULL, NULL),
(35, 32, 3, NULL, 5, 2064, 0, 10320, 'cod', 0, NULL, NULL),
(36, 32, 15, NULL, 1, 1249, 0, 1249, 'cod', 0, 'Hộp chai 500ml', NULL),
(37, 33, 4, NULL, 2, 1082, 0, 2164, 'cod', 0, NULL, NULL),
(38, 34, 1, NULL, 2, 25000, 0, 50000, 'cod', 0, NULL, NULL),
(39, 35, 1, NULL, 2, 25000, 0, 50000, 'cod', 0, NULL, NULL),
(40, 36, 1, NULL, 2, 25000, 0, 50000, 'cod', 0, NULL, NULL),
(41, 37, 48, NULL, 1, 900, 0, 900, 'vnpay', 0, NULL, NULL),
(42, 38, 49, NULL, 1, 2919, 0, 2919, 'vnpay', 0, NULL, NULL),
(43, 39, 1, NULL, 2, 25000, 0, 50000, 'cod', 0, NULL, NULL),
(44, 40, 53, NULL, 1, 2631, 0, 2631, 'vnpay', 0, NULL, NULL),
(45, 41, 57, NULL, 1, 1044, 0, 1044, 'vnpay', 0, NULL, NULL),
(46, 42, 1, NULL, 2, 25000, 0, 50000, 'cod', 0, NULL, NULL),
(47, 43, 1, NULL, 2, 25000, 0, 50000, 'cod', 0, NULL, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `order_histories`
--

CREATE TABLE `order_histories` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL,
  `old_status` int DEFAULT NULL COMMENT 'Trạng thái cũ trước khi thay đổi',
  `new_status` int DEFAULT NULL COMMENT 'Trạng thái mới sau khi thay đổi',
  `status` int NOT NULL,
  `note` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `actor` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Người thao tác: customer hoặc admin',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `order_histories`
--

INSERT INTO `order_histories` (`id`, `order_id`, `old_status`, `new_status`, `status`, `note`, `created_by`, `actor`, `created_at`, `updated_at`) VALUES
(1, 30, 1, 1, 1, 'Khách hàng đã cập nhật thông tin giao hàng và sản phẩm', 20, 'customer', '2026-06-02 19:04:29', '2026-06-02 19:04:29'),
(2, 30, 1, 1, 1, 'Khách hàng đã cập nhật thông tin giao hàng và sản phẩm', 20, 'customer', '2026-06-02 19:44:58', '2026-06-02 19:44:58'),
(3, 30, 1, 1, 1, 'Khách hàng đã cập nhật thông tin giao hàng và sản phẩm', 20, 'customer', '2026-06-02 20:05:16', '2026-06-02 20:05:16'),
(4, 32, 0, 0, 0, 'Khách hàng chỉnh sửa thông tin giao hàng và sản phẩm', 20, 'customer', '2026-06-03 02:56:17', '2026-06-03 02:56:17'),
(5, 32, 0, 0, 0, 'Khách hàng chỉnh sửa thông tin giao hàng và sản phẩm', 20, 'customer', '2026-06-03 02:56:54', '2026-06-03 02:56:54'),
(6, 31, NULL, NULL, 1, 'Admin cập nhật trạng thái', 1, NULL, '2026-06-05 08:38:57', '2026-06-05 08:38:57'),
(7, 25, NULL, NULL, 1, 'Admin cập nhật trạng thái', 1, NULL, '2026-06-05 08:59:20', '2026-06-05 08:59:20'),
(8, 25, NULL, NULL, 2, 'Admin cập nhật trạng thái', 1, NULL, '2026-06-05 08:59:54', '2026-06-05 08:59:54'),
(9, 41, 1, 1, 1, 'Khách hàng chỉnh sửa thông tin giao hàng và sản phẩm', 20, 'customer', '2026-06-22 04:34:02', '2026-06-22 04:34:02');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `post`
--

CREATE TABLE `post` (
  `id` bigint UNSIGNED NOT NULL,
  `topic_id` int UNSIGNED DEFAULT NULL,
  `title` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `thumbnail` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` enum('post','page') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'post',
  `sort_order` int UNSIGNED NOT NULL DEFAULT '0',
  `created_by` int UNSIGNED NOT NULL,
  `updated_by` int UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `status` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `post`
--

INSERT INTO `post` (`id`, `topic_id`, `title`, `slug`, `content`, `description`, `thumbnail`, `type`, `sort_order`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`, `status`) VALUES
(1, 1, 'Nước ép táo Vfresh – Tươi ngon, giàu dinh dưỡng', 'nuoc-ep-tao-vfresh', 'Nước ép táo Vfresh là lựa chọn hoàn hảo cho những ai muốn tận hưởng vị ngọt dịu và mùi thơm thanh mát của táo tươi mà vẫn đảm bảo sức khỏe. Được sản xuất từ nguồn nguyên liệu chọn lọc, không chứa chất bảo quản và màu nhân tạo, Vfresh cam kết mang đến ly nước ép nguyên chất, an toàn và bổ dưỡng.\r\n\r\nVới hàm lượng vitamin C, chất chống oxy hóa và khoáng chất dồi dào, nước ép táo Vfresh giúp:\r\n\r\nTăng cường sức đề kháng, bảo vệ cơ thể trước các tác nhân gây bệnh.\r\n\r\nThanh lọc cơ thể, hỗ trợ hệ tiêu hóa hoạt động hiệu quả.\r\n\r\nBổ sung năng lượng tức thì, giúp tinh thần sảng khoái.\r\n\r\nSản phẩm được đóng chai tiện lợi, dễ bảo quản và mang theo. Chỉ cần lắc đều, mở nắp và thưởng thức, bạn đã có ngay một trải nghiệm tươi mới và tràn đầy năng lượng.\r\n\r\nHãy để nước ép táo Vfresh trở thành người bạn đồng hành trong hành trình chăm sóc sức khỏe mỗi ngày của bạn!', 'Nước ép táo Vfresh mang đến hương vị thơm ngon tự nhiên từ những trái táo tươi mọng nước, giàu vitamin C, giúp thanh lọc cơ thể, bổ sung năng lượng và hỗ trợ tiêu hóa. Sản phẩm thích hợp cho mọi lứa tuổi, đặc biệt là những ai yêu thích lối sống lành1', '20250814195813.jpg', 'post', 0, 1, 1, '2024-12-29 02:47:43', '2026-04-20 19:26:03', NULL, 1),
(2, 1, 'Lợi ích của nước ép rau xanh với sức khỏe', 'loi-ich-cua-nuoc-ep-rau-xanh-voi-suc-khoe', 'Rau xanh và nước ép là nguồn cung cấp tuyệt vời cho một số loại vitamin, khoáng chất và các hợp chất thực vật có lợi. Ví dụ, cải cầu vồng và cải xoăn có chứa vitamin A và K, trong khi cỏ lúa mì cung cấp nhiều vitamin C và sắt.\r\n\r\nNghiên cứu cho thấy rằng ăn rau xanh hàng ngày có thể giúp giảm viêm, giảm nguy cơ mắc bệnh tim và giảm nguy cơ mắc các bệnh liên quan đến tâm thần do tuổi tác.\r\n\r\nCũng có bằng chứng cho rằng các hợp chất nhất định trong nước trái cây tươi có thể hoạt động như prebiotic, đóng vai trò là thức ăn và hỗ trợ trong sự phát triển của các loại vi khuẩn có lợi sống trong đường tiêu hóa của bạn.\r\n\r\nUống prebiotic thường xuyên có liên quan đến nhiều lợi ích, bao gồm giảm táo bón, duy trì cân nặng và cải thiện chức năng miễn dịch.\r\n\r\nHơn nữa, nhiều người thấy rằng uống rau và trái cây là một cách dễ dàng và hiệu quả để tăng lượng chất dinh dưỡng quý giá của họ.\r\n\r\nCuối cùng, một số người, chẳng hạn như những người phải phẫu thuật dạ dày hoặc ruột, có thể được hưởng lợi từ nước ép rau xanh vì nó dễ tiêu hóa hơn.', 'Các loại nước ép rau củ quả không thể thay thế cho chế độ ăn uống cân bằng và lành mạnh, nhưng nó có thể mang lại nhiều lợi ích đi khi bạn ăn nhiều trái cây và rau quả.', '20250814195856.jpg', 'post', 0, 1, 1, '2024-12-29 02:47:43', '2025-08-14 12:58:56', NULL, 1),
(3, 2, 'Nước ép trái cây đóng hộp và nước ép trái cây tươi nên chọn loại nào?', 'nuoc-ep-trai-cay-đong-hop-va-nuoc-ep-trai-cay-tuoi-nen-chon-loai-nao', '1.Nước trái cây đóng hộp\r\n\r\nƯu điểm: \r\n\r\nDễ dàng mua và bảo quản. Có thể mua từ hầu hết các cửa hàng tạp hóa, siêu thị và sử dụng ngay lập tức mà không cần chuẩn bị.\r\nThời gian bảo quản được khá lâu, nhất là được bảo quản lạnh.\r\nHương vị, mẫu mã đa dạng và giá thành phải chăng.\r\nle-fruit-all-juice-1l-260ml-5542\r\n\r\nNước ép trái cây đóng hộp, chai.\r\n\r\nNhược điểm:\r\n\r\nÍt dinh dưỡng hơn nước trái cây tươi do trong quá trình sản xuất chế biến nhiệt có thể phá hủy một số vitamin và khoáng chất tự nhiên.\r\nCó sử dụng chất bảo quản, các chất hóa học tạo màu, tạo mùi,…để kéo dài thời gian sử dụng và cải thiện vị\r\nHương vị kém tự nhiên hơn nước trái cây tươi.\r\nCó nhiều hàng giả, nhái tràn lan, khó phân biệt và kiểm định chất lượng\r\n \r\n\r\n2. Nước ép trái cây tươi\r\n\r\nƯu điểm:\r\n\r\nĐược làm từ trái cây tươi nguyên chất 100%, hương vị tươi ngon, không chất bảo quản\r\nNước ép tươi chứa nhiều vitamin, khoáng chất và enzym sống mà không bị phá hủy bởi nhiệt.\r\nCó thể thay đổi lượng đường theo khẩu vị\r\nfront-view-immunity-boosting-foods-with-citrus-ginger\r\n\r\nNước trái cây tươi\r\n\r\nNhược điểm: \r\n\r\nKhông chứa chất bảo quản, nước ép tươi cần được uống ngay sau khi chế biến hoặc bảo quản trong tủ lạnh và sử dụng trong một ngày hoặc hai.\r\nBất tiện trong quá trình chuẩn bị và chế biến.\r\nCó thể tốn kém hơn nếu bạn mua trái cây tươi, đặc biệt là những loại không phải mùa.\r\n \r\n\r\nNước ép trái cây mang lại cho chúng ta nhiều dinh dưỡng có lợi cho sức khỏe. Vì vậy việc lựa chọn nước trái cây đóng hộp hay nước trái cây tươi là rất quan trọng. Hãy lựa chọn những sản phẩm chất lượng cao và có nguồn gốc để đảm bảo sức khỏe cho gia đình và người thân.', 'Nước trái cây đóng hộp và nước ép trái cây tươi đều là những lựa chọn phổ biến cho những ai tìm kiếm thức uống lành mạnh và ngon miệng. Cả nước trái cây đóng hộp lẫn nước ép trái cây tươi đều có những ưu điểm và nhược điểm riêng, phù hợp với nhu cầu và hoàn cảnh sử dụng khác nhau. Dưới đây là một so sánh chi tiết về nước trái cây đóng hộp và nước ép trái cây tươi để bạn có thể lựa chọn loại nước trái cây phù hợp nhất với lối sống và sở thích của mình.', '20250814195953.jpg', 'post', 0, 1, 1, '2024-12-29 02:47:43', '2025-08-14 12:59:53', NULL, 1),
(4, 2, 'Nghiện nước tăng lực ảnh hưởng sức khỏe như thế nào?', 'nghien-nuoc-tang-luc-anh-huong-suc-khoe-nhu-the-nao', 'Nguyên nhân gây nghiện uống nước tăng lực\r\nMột trong những nguyên nhân chính là do thành phần chứa caffeine. Caffeine là một chất kích thích hệ thần kinh trung ương, giúp tăng cường sự tỉnh táo, giảm cảm giác mệt mỏi. Khi sử dụng nước tăng lực, lượng caffeine vào cơ thể khiến người dùng cảm thấy phấn khích, tỉnh táo hơn.\r\n\r\nTuy nhiên, khi tác dụng của caffeine giảm đi, người dùng sẽ cảm thấy mệt mỏi, uể oải hơn trước khi sử dụng. Điều này tạo ra một chuỗi vòng lặp, khiến người dùng cần tiếp tục sử dụng nước tăng lực để duy trì trạng thái tỉnh táo.\r\n\r\nThành phần thứ hai gây nghiện là đường trong các loại nước tăng lực. Hầu hết các loại nước tăng lực đều chứa lượng đường cao. Đường không chỉ giúp cải thiện vị của nước uống mà còn tạo ra cảm giác dễ chịu, thoải mái khi tiêu thụ. Tuy nhiên, đường cũng gây ra hiện tượng tương tự như caffeine, khiến người dùng cảm thấy mệt mỏi sau khi tác dụng của đường giảm đi.\r\n\r\nCuối cùng, việc tiêu thụ nước tăng lực cũng có thể trở thành một thói quen. Việc uống nước tăng lực có thể được liên kết với những hoạt động nhất định như học bài, làm việc hay tập thể dục. Khi thói quen này hình thành, việc cố gắng ngừng sử dụng nước tăng lực có thể gây ra cảm giác khó chịu.\r\n\r\nNghiện nước tăng lực ảnh hưởng sức khỏe như thế nào? 2\r\nNước tăng lực chứa nhiều caffeine gây nghiện\r\nHệ lụy sức khỏe có thể xảy ra do nghiện nước tăng lực\r\nMột trong những hệ lụy phổ biến nhất là rối loạn giấc ngủ. Nước tăng lực chứa lượng lớn caffeine, có thể gây ra mất ngủ hoặc giảm chất lượng giấc ngủ. Điều này không chỉ ảnh hưởng đến tình trạng sức khỏe tổng thể, mà còn có thể gây ra các vấn đề về tâm lý như căng thẳng, lo lắng và trầm cảm.\r\n\r\nNgoài ra, nước tăng lực cũng có thể gây ra các vấn đề về tim mạch. Caffeine và các chất kích thích khác có thể làm tăng nhịp tim và tăng huyết áp, đặc biệt nếu được tiêu thụ trong lượng lớn. Điều này có thể dẫn đến các vấn đề sức khỏe nghiêm trọng như đau tim, đột quỵ và thậm chí tử vong.\r\n\r\nNước tăng lực cũng là một trong các tác nhân gây ra các vấn đề tiêu hóa. Caffeine có thể kích thích sản xuất axit dạ dày, dẫn đến chứng ợ hơi, đau dạ dày và loét dạ dày. Ngoài ra, nước tăng lực thường chứa lượng đường cao, có thể gây ra tăng cân và tiểu đường.\r\n\r\nCuối cùng, việc sử dụng nước tăng lực có thể dẫn đến nghiện caffeine. Caffeine là một chất kích thích mạnh, và việc sử dụng thường xuyên có thể dẫn đến sự phụ thuộc. Khi cố gắng cai nước tăng lực, người dùng có thể trải qua các triệu chứng rút caffeine như đau đầu, mệt mỏi, khó chịu và khó tập trung.\r\n\r\nTóm lại, mặc dù nước tăng lực có thể cung cấp năng lượng tạm thời, nhưng việc sử dụng quá mức có thể gây ra nhiều hệ lụy sức khỏe. Do đó, việc tiêu thụ một cách có chừng mực và ý thức được sự cân nhắc giữa lợi ích và rủi ro là rất quan trọng.', 'Nghiện nước tăng lực là một vấn đề sức khỏe đáng quan tâm đang ngày càng trở nên phổ biến trong xã hội hiện đại. Nước tăng lực, vốn được coi là một “vị cứu tinh” giúp chúng ta vượt qua những giờ làm việc căng thẳng, lại đang dần trở thành “kẻ thù” tiềm ẩn của sức khỏe. Hãy cùng Nhà thuốc Long Châu tìm hiểu về vấn đề này trong bài viết sau đây.', '20250814200040.jpg', 'post', 0, 1, 1, '2024-12-29 02:47:43', '2025-08-14 13:00:40', NULL, 1),
(11, 2, 'nước ép nhà làm', 'nuoc-ep-nha-lam', '<p>body language</p>', 'body language', '20250905085641.jpg', 'post', 0, 1, NULL, '2025-09-05 01:56:41', '2025-09-05 01:56:55', '2025-09-05 01:56:55', 1),
(12, 2, 'nước', 'nuoc-ep', '<p><img alt=\"\" src=\"http://127.0.0.1:8000/images/ckeditor/12.jpg\" style=\"height:564px; width:564px\" /></p>\r\n\r\n<p>body language</p>', 'body', '20250905104153.jpg', 'post', 0, 1, 1, '2025-09-05 03:41:53', '2025-09-05 03:46:03', '2025-09-05 03:46:03', 1),
(13, 2, 'áds', 'vin', '<p><img alt=\"\" src=\"http://127.0.0.1:8000/images/ckeditor/12.jpg\" style=\"height:564px; width:564px\" />body</p>', 'body', '20250905133300.jpg', 'post', 0, 1, 1, '2025-09-05 06:33:00', '2025-09-05 06:33:20', '2025-09-05 06:33:20', 2),
(14, 2, 'asda', 'vinn', '<p><img alt=\"\" src=\"http://127.0.0.1:8000/images/ckeditor/12.jpg\" style=\"height:564px; width:564px\" />body</p>', 'body', '20250905133409.jpg', 'post', 0, 1, 1, '2025-09-05 06:34:09', '2025-09-05 06:34:27', '2025-09-05 06:34:27', 1),
(15, 1, 'ad1', 'ad1', '<p>&aacute;d</p>', 'ad', NULL, 'post', 0, 1, 1, '2026-04-22 12:32:19', '2026-04-22 12:33:13', '2026-04-22 12:33:13', 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `products`
--

CREATE TABLE `products` (
  `id` bigint UNSIGNED NOT NULL,
  `category_id` int UNSIGNED NOT NULL,
  `brand_id` int UNSIGNED NOT NULL,
  `shop_id` bigint UNSIGNED DEFAULT NULL,
  `name` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `price_buy` double NOT NULL,
  `price_sale` double DEFAULT NULL,
  `qty` int UNSIGNED NOT NULL,
  `qty_defective` int NOT NULL DEFAULT '0',
  `thumbnail` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` int UNSIGNED NOT NULL,
  `updated_by` int UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `status` int UNSIGNED NOT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `is_premium` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `products`
--

INSERT INTO `products` (`id`, `category_id`, `brand_id`, `shop_id`, `name`, `slug`, `content`, `description`, `price_buy`, `price_sale`, `qty`, `qty_defective`, `thumbnail`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`, `status`, `is_featured`, `is_premium`) VALUES
(1, 3, 4, 1, 'Nước khoáng có ga Vĩnh Hảo Classic', 'nuoc-khoang-co-ga-vinh-hao-classic', 'Vĩnh Hảo Classic mang đến hương vị thuần khiết của nguồn nước khoáng thiên nhiên kết hợp cùng ga sủi mát lạnh, giúp bạn giải tỏa cơn khát tức thì. Sản phẩm giàu khoáng chất thiết yếu như canxi, magie, kali, hỗ trợ duy trì sức khỏe và cân bằng điện giải.\r\n\r\nHướng dẫn sử dụng:\r\n\r\nNgon hơn khi uống lạnh\r\n\r\nBảo quản nơi khô ráo, tránh ánh nắng trực tiếp\r\n\r\nDung tích: 500ml / 1.5L\r\nThương hiệu: Vĩnh Hảo (Việt Nam)', 'Nước khoáng có ga Vĩnh Hảo Classic với hương vị khoáng tinh khiết, ga sảng khoái, giúp giải khát nhanh và bổ sung khoáng chất cho cơ thể.', 14000, 2000, 66, 0, 'nuoc-khoang-co-ga-vinh-hao.jpg', 1, NULL, '2024-12-29 02:47:43', '2026-06-22 20:07:07', NULL, 1, 0, 0),
(2, 4, 2, 2, 'Nước tăng lực Redbull vị truyền thống', 'nuoc-tang-luc-co-ga-red-bull-vi-truyen-thong', 'Red Bull Original là phiên bản kinh điển của thương hiệu Red Bull, được yêu thích trên toàn thế giới nhờ hương vị đặc trưng và hiệu quả tăng lực vượt trội. Sản phẩm chứa caffeine, taurine và vitamin nhóm B, giúp:\r\n\r\nTăng cường sự tỉnh táo và khả năng tập trung\r\n\r\nBổ sung năng lượng nhanh chóng cho cơ thể\r\n\r\nHỗ trợ hiệu suất làm việc và thể thao\r\n\r\nVới ga nhẹ, vị ngọt thanh xen lẫn chút chua nhẹ, Red Bull Original không chỉ đánh thức tinh thần mà còn mang lại cảm giác sảng khoái tức thì. Thích hợp sử dụng khi cần tập trung học tập, làm việc hoặc trong các hoạt động thể thao.\r\n\r\nHướng dẫn sử dụng:\r\n\r\nUống trực tiếp, ngon hơn khi ướp lạnh\r\n\r\nKhông dùng cho trẻ em, phụ nữ mang thai hoặc người mẫn cảm với caffeine\r\n\r\nQuy cách: Lon 250ml / 330ml\r\nXuất xứ: Áo / Thái Lan (tùy thị trường phân phối)', 'Red Bull nguyên bản – hương vị kinh điển, tinh chất năng lượng với caffeine, taurine và vitamin nhóm B, giúp tỉnh táo và tràn đầy sức sống mỗi ngày.', 13099, 2500, 24, 0, 'nuoc-tang-luc-redbull.jpg', 1, NULL, '2024-12-29 02:47:43', NULL, NULL, 1, 0, 0),
(3, 5, 4, 1, 'Nước Ép Tươi Ổi Hồng Handmade', 'nuoc-ep-tuoi-oi-hong-handmade', 'Nước Ép Tươi Ổi Hồng Handmade – Ngọt Thanh, Tươi Mát Từ Thiên Nhiên\r\nTận hưởng hương vị ổi hồng chín mọng, ép tươi ngay sau khi thu hoạch, giữ nguyên dưỡng chất và vị ngọt tự nhiên. Mỗi ly là sự hòa quyện của vitamin C dồi dào, chất xơ và khoáng chất tốt cho sức khỏe, giúp thanh lọc cơ thể, đẹp da và tăng đề kháng. Không chất bảo quản, không pha loãng – chỉ nguyên chất và tươi mới.', 'Nước ép ổi hồng handmade được ép từ 100% ổi hồng tươi, chọn lọc kỹ càng, đảm bảo vị ngọt thanh và màu hồng đặc trưng. Giàu vitamin C, chất chống oxy hóa và chất xơ, giúp tăng cường hệ miễn dịch, hỗ trợ tiêu hóa và làm đẹp da. Sản phẩm hoàn toàn không đường tinh luyện, không chất bảo quản, mang đến trải nghiệm uống an toàn và bổ dưỡng.', 17500, 1500, 54, 0, 'cong-thuc-nuoc-ep-oi-hong-1.jpg', 1, NULL, '2024-12-29 02:47:43', '2026-06-03 02:56:17', NULL, 1, 0, 0),
(4, 5, 4, 2, 'Nước ép cà rốt', 'nuoc-ep-tuoi-ca-rot-handmade', 'Cà rốt có chứa nhiều loại vitamin như A, K1, B6 và Kali. Vitamin A có công dụng trong việc cải thiện thị lực và quan trọng trong việc củng cố chức năng của hệ miễn dịch. Vitamin K1 giúp hỗ trợ tốt cho sự phát triển của xương. Trong cà rốt rất giàu nhiều hợp chất tốt, đặc biệt là carotenoids - hợp chất này có thể giúp ngăn ngừa một số loại ung thư như: ung thư tuyến tiền liệt, dạ dày, ruột kết, phổi. Ngoài ra, còn giảm lượng cholesterol có hại trong cơ thể.', 'Nước ép cà rốt handmade được chế biến hoàn toàn thủ công từ những củ cà rốt tươi ngon, không chất bảo quản, không đường tinh luyện. Mỗi ly là sự kết hợp hoàn hảo giữa vị ngọt dịu tự nhiên và giá trị dinh dưỡng cao, phù hợp cho mọi lứa tuổi, đặc biệt tốt cho mắt và làn da.', 15000, 500, 35, 0, 'nuoc-ep-ca-rot.png', 1, 1, '2024-12-29 02:47:43', '2026-06-05 07:48:59', NULL, 1, 0, 0),
(5, 3, 4, 1, 'Vĩnh Hảo Có Ga vị Chanh Muối', 'nuoc-khoang-co-ga-chanh-muoi-vinh-hao', 'Kết hợp giữa vị chanh muối truyền thống và nguồn nước khoáng giàu khoáng chất, Vĩnh Hảo Chanh Muối có ga mang lại hương vị mặn ngọt hài hòa, giải khát nhanh chóng và bù khoáng hiệu quả. Thích hợp uống khi vận động, làm việc ngoài trời hoặc những ngày nắng nóng.\r\n\r\nHướng dẫn sử dụng:\r\n\r\nNgon hơn khi uống lạnh\r\n\r\nLắc nhẹ trước khi mở nắp\r\n\r\nBảo quản nơi khô ráo, tránh ánh nắng trực tiếp\r\n\r\nDung tích: 500ml / 1.5L\r\nThương hiệu: Vĩnh Hảo (Việt Nam)', 'Nước khoáng có ga Vĩnh Hảo vị chanh muối đậm đà, mát lạnh, giúp giải nhiệt tức thì và bổ sung khoáng chất cho cơ thể.\r\n', 1600, 1200, 64, 0, 'nuoc-chanh-muoi.jpg', 1, 1, '2024-12-29 02:47:43', '2026-06-22 01:59:29', NULL, 1, 0, 0),
(6, 4, 2, 2, 'Red Bull Zero – Không đường', 'nuoc-tang-luc-co-ga-red-bull-khong-duong', 'Red Bull Zero là phiên bản đặc biệt dành cho những ai muốn tận hưởng hương vị Red Bull nguyên bản nhưng không chứa đường. Sản phẩm sử dụng chất làm ngọt tự nhiên từ monk fruit kết hợp với công thức giàu caffeine, taurine và vitamin nhóm B, giúp:\r\n\r\nBổ sung năng lượng tức thì\r\n\r\nDuy trì sự tỉnh táo và tập trung\r\n\r\nGiảm lượng calo hấp thụ, phù hợp cho người ăn kiêng hoặc tập luyện thể thao\r\n\r\nVới ga nhẹ, vị ngọt thanh dịu, Red Bull Zero mang đến trải nghiệm uống mượt mà và dễ chịu hơn so với bản gốc, nhưng vẫn giữ trọn hiệu quả tăng lực quen thuộc.\r\n\r\nHướng dẫn sử dụng:\r\n\r\nUống trực tiếp, ngon hơn khi ướp lạnh\r\n\r\nKhông dùng cho trẻ em, phụ nữ mang thai hoặc người nhạy cảm với caffeine\r\n\r\nQuy cách: Lon 250ml / 330ml\r\nXuất xứ: Áo / Thái Lan (tùy thị trường phân phối)', 'Red Bull Zero – Không đường, hương vị gần giống bản gốc, nhẹ nhàng dễ uống, mang lại năng lượng nhanh chóng mà không lo thêm calo.\r\n', 15500, 1800, 88, 0, 'redbul-zero.jpg', 1, 1, '2024-12-29 02:47:43', '2025-09-05 05:33:27', NULL, 1, 0, 0),
(7, 6, 3, 1, 'Nước nho ép Vfresh', 'nuoc-trai-cay-nho-ep-vfresh', 'Nho Ép Vfresh 1L là sự lựa chọn hoàn hảo cho những ai yêu thích hương vị thơm ngon và bổ dưỡng từ những trái nho tươi mọng nước. Được sản xuất từ nguồn nguyên liệu chọn lọc kỹ lưỡng, Nho Ép Vfresh giữ trọn vẹn vị ngọt thanh tự nhiên, giàu vitamin C và các chất chống oxy hóa, giúp tăng cường sức đề kháng, làm đẹp da và bảo vệ sức khỏe tim mạch.\r\n\r\nSản phẩm không chứa chất bảo quản, màu nhân tạo hay hương liệu tổng hợp, mang đến trải nghiệm uống lành mạnh, an toàn cho mọi thành viên trong gia đình. Nho Ép Vfresh có hương vị tươi mới, thích hợp để uống trực tiếp khi lạnh hoặc kết hợp trong các món cocktail, sinh tố và món tráng miệng.\r\n\r\n Công dụng nổi bật:\r\n\r\nCung cấp vitamin và khoáng chất thiết yếu\r\n\r\nGiàu chất chống oxy hóa, hỗ trợ chống lão hóa\r\n\r\nGiúp tăng cường hệ miễn dịch\r\n\r\nTốt cho sức khỏe tim mạch\r\n\r\nThể tích: Chai 1L\r\nThương hiệu: Vfresh (Vinamilk)\r\nXuất xứ: Việt Nam', 'Vinamilk tạo ra dòng sản phẩm nước trái cây Vfresh 100% cao cấp giúp người dùng cung cấp đủ chất xơ và các vitamin cho cơ thể một cách dễ dàng. Nước nho ép Vfresh với vị chua thanh từ chính quả nho mang đến cho bạn vị ngon đậm đà, thanh dịu, kích thích vị giác, và giữ làn da đẹp khi bổ sung hàm lượng vitamin cần thiết cho cơ thể.', 14000, 1000, 64, 0, 'nuoc-ep-nho-100-vfresh.jpg', 1, NULL, '2024-12-29 02:47:43', NULL, NULL, 1, 0, 0),
(8, 4, 2, 2, 'Red Bull Sugarfree – Không đường', 'nuoc-tang-luc-co-ga-red-bull-sugarfree-khong-duong', '\r\nRed Bull Sugarfree mang đến hương vị Red Bull quen thuộc nhưng hoàn toàn không chứa đường. Công thức vẫn giữ nguyên caffeine, taurine và vitamin nhóm B, giúp:\r\n\r\nTăng sự tỉnh táo và tập trung\r\n\r\nBổ sung năng lượng nhanh chóng\r\n\r\nGiảm lượng calo, thích hợp cho người ăn kiêng\r\n\r\nHương vị của Sugarfree thanh hơn bản gốc, ít ngọt, phù hợp cho người không thích đồ uống quá ngọt nhưng vẫn muốn nhận đầy đủ lợi ích tăng lực.\r\n\r\nHướng dẫn sử dụng: Uống trực tiếp, ngon hơn khi ướp lạnh. Không dùng cho trẻ em, phụ nữ mang thai hoặc người nhạy cảm với caffeine.\r\nQuy cách: Lon 250ml / 330ml\r\nXuất xứ: Áo / Thái Lan', 'Red Bull Sugarfree – Không đường, vẫn giữ nguyên hiệu quả tăng lực, phù hợp cho người muốn hạn chế calo.\r\n', 15800, 1500, 78, 0, 'sugarfree.jpg\r\n', 1, NULL, '2024-12-29 02:47:43', '2026-04-23 00:37:16', '2026-04-23 00:37:16', 1, 0, 0),
(9, 5, 4, 1, 'Nước ép táo', 'nuoc-ep-tuoi-tao-handmade', 'CNước ép táo là loại nước ép trái cây rất tốt cho sức khỏe do giàu kali, một chất điện giải đóng vai trò quan trọng đối với sức khỏe hệ thần kinh và tim mạch. Hơn nữa, loại nước ép này còn chứa rất nhiều hợp chất chống oxy hóa như flavonoid và axit chlorogenic, giúp trung hòa các gốc tự do có hại cho tế bào. Cụ thể, 1 cốc nước ép táo khoảng 240ml có thể cung cấp:\r\n114 calo\r\n28g carbs\r\n1g protein\r\n5g chất xơ\r\nVitamin C: 3% lượng khuyến nghị mỗi ngày.\r\nKali: 5% lượng khuyến nghị mỗi ngày', 'Nước ép táo handmade được chế biến thủ công từ 100% táo tươi, giữ nguyên dưỡng chất và hương vị nguyên bản. Không đường, không phụ gia – chỉ có vị ngọt thanh và mùi thơm đặc trưng của táo chín mọng. Thích hợp uống giải khát hàng ngày, bổ sung vitamin và giúp cơ thể khỏe mạnh.', 18000, 2000, 48, 0, 'cong-thuc-lam-nuoc-ep-tao-1.jpg\r\n', 1, 1, '2024-12-29 02:47:43', '2026-06-05 07:49:40', NULL, 1, 0, 0),
(10, 3, 4, 2, 'Vĩnh Hảo có ga - chanh', 'nuoc-khoang-co-ga-chanh-vinh-hao', '\r\nVĩnh Hảo Chanh có ga kết hợp hương vị chanh tự nhiên thanh mát cùng nước khoáng tinh khiết giàu khoáng chất, tạo nên thức uống giải khát hoàn hảo. Sản phẩm giúp hỗ trợ tiêu hóa, bổ sung khoáng và mang lại cảm giác tỉnh táo, sảng khoái tức thì.\r\n\r\nHướng dẫn sử dụng:\r\n\r\nNgon hơn khi uống lạnh\r\n\r\nLắc nhẹ trước khi mở nắp\r\n\r\nBảo quản nơi khô ráo, tránh ánh nắng trực tiếp\r\n\r\nDung tích: 500ml / 1.5L\r\nThương hiệu: Vĩnh Hảo (Việt Nam)', 'Nước khoáng có ga Vĩnh Hảo vị chanh tươi mát, giàu khoáng chất, mang lại cảm giác sảng khoái và hỗ trợ bổ sung năng lượng cho cơ thể.', 13500, 1000, 89, 0, 'chanh.jpg\r\n', 1, NULL, '2024-12-29 02:47:43', NULL, NULL, 1, 0, 0),
(12, 3, 4, 1, 'Vĩnh Hảo có ga 1l', 'nuoc-khoang-co-ga-1l-vinh-hao', '\r\nVĩnh Hảo có ga là nước khoáng giàu khoáng chất, tạo nên trải nghiệm giải khát độc đáo. Sản phẩm không chỉ giúp bù nước, bù khoáng mà còn mang đến cảm giác sảng khoái, phù hợp cho mọi lứa tuổi.\r\n\r\nHướng dẫn sử dụng:\r\n\r\nNgon hơn khi uống lạnh\r\n\r\nBảo quản nơi khô ráo, tránh ánh nắng trực tiếp\r\n\r\nDung tích: 1L\r\nThương hiệu: Vĩnh Hảo (Việt Nam)', 'Nước khoáng có ga Vĩnh Hảo khoáng chất thiên nhiên, mang đến hương vị tươi mới và sảng khoái.\r\n', 16800, 1200, 64, 0, 'nuoc-khoang-co-ga-vinh-hao-500ml-thung-24.webp', 1, NULL, '2024-12-29 02:47:43', NULL, NULL, 1, 0, 0),
(13, 5, 4, 2, 'Nước ép thơm', 'nuoc-ep-tuoi-thom-handmade', 'Nước ép thơm có tác dụng gì? Thơm là loại trái cây nhiệt đới có nguồn gốc Nam Mỹ. Vitamin C và mangan trong nó rất giàu có. Vitamin C hỗ trợ cơ thể hấp thụ sắt tốt hơn, đồng thời còn giúp tăng cường hệ miễn dịch nữa. Manga sẽ giúp duy trì trao đổi chất mạnh mẽ và cùng khả năng chống oxy hóa từ chúng. Đặc biệt nhiều chất chống oxy hóa trong thơm như axit phenolic và flavonoid không bị gò bó bởi thành phần nào, vì vậy chúng có thể tồn tại được điều kiện cơ thể khác nhau từ đó tác động hiệu quả đến cơ thể. Thơm có chứa chất enzyme tiêu hóa là bromelain có chức năng như một cơ quan phá vỡ các khối protein cứng đầu, từ đó giúp hấp thụ tốt hơn trong hệ ruột non chúng ta. Thơm cũng được cho là một công cụ để sử dụng làm mềm thịt hơn\r\nNguyên liệu: 100% dứa tươi chín vàng, tuyển chọn kỹ.\r\n\r\nHương vị: Ngọt thanh, chua nhẹ, tươi mát.\r\n\r\nLợi ích: Giàu vitamin C, hỗ trợ tiêu hóa, tăng đề kháng.\r\n\r\nĐặc biệt: Ép thủ công, không đường tinh luyện, không chất bảo quản.\r\n\r\nPhù hợp: Giải khát ngày nóng, detox cơ thể, bổ sung năng lượng tự nhiên.', 'Nước Ép Tươi Dứa Handmade – Vị Ngọt Thanh Mát Từ Thiên Nhiên\r\nTận hưởng vị ngọt dịu, chút chua nhẹ và hương thơm đặc trưng của dứa tươi nguyên chất. Ép thủ công ngay khi gọi để giữ trọn dưỡng chất và hương vị.', 17400, 200, 48, 0, 'nuoc-ep-dua.webp', 1, 1, '2024-12-29 02:47:43', '2026-06-05 07:49:24', NULL, 1, 0, 0),
(14, 6, 3, 1, 'Nước Cam ép Vfresh', 'nuoc-cam-ep-vfresh', 'Thành phần chính: Nước cam ép nguyên chất, đường mía, vitamin C bổ sung.\r\n\r\nHương vị: Ngọt thanh, chua nhẹ, thơm đặc trưng của cam tươi.\r\n\r\nCông dụng:\r\n\r\nGiải khát tức thì.\r\n\r\nCung cấp vitamin C tăng sức đề kháng.\r\n\r\nGiúp cơ thể tỉnh táo, tràn đầy năng lượng.\r\n\r\nBao bì: Đóng hộp giấy hoặc chai PET tiện lợi, dễ mang theo.\r\n\r\nĐối tượng sử dụng: Thích hợp cho mọi lứa tuổi, đặc biệt là người muốn bổ sung vitamin C tự nhiên.\r\n\r\n', 'Được làm từ những quả cam chín mọng chọn lọc, Cam Ép Vfresh giữ trọn hương vị thơm ngon tự nhiên cùng nguồn vitamin C dồi dào, giúp bạn giải khát và tiếp thêm năng lượng mỗi ngày. Sản phẩm không chứa chất bảo quản, thích hợp cho mọi thành viên trong gia đình.', 14900, 390, 38, 0, 'nuoc-ep-cam.jpg', 1, NULL, '2024-12-29 02:47:43', NULL, NULL, 1, 0, 0),
(15, 4, 1, 2, 'Nước ngọt Coca Cola nguyên bản (giảm đường) chai 1.5 lít', 'coca-cola-vi-nguyen-ban', 'Coca-Cola vị nguyên bản – Hương vị kinh điển, gắn liền với triệu khoảnh khắc\r\n\r\nCoca-Cola vị nguyên bản là loại nước giải khát có gas nổi tiếng toàn cầu, mang hương vị ngọt dịu, mát lạnh đặc trưng. Với công thức bí truyền hơn 130 năm, Coca-Cola không chỉ giúp giải khát tức thì mà còn đem lại cảm giác sảng khoái, khơi nguồn hứng khởi trong mọi cuộc gặp gỡ.\r\n\r\nSản phẩm phù hợp trong mọi dịp: tiệc tùng, ăn uống cùng gia đình, hay đơn giản là những giây phút thư giãn cá nhân. Hương vị cân bằng giữa vị ngọt và gas nhẹ giúp Coca-Cola trở thành lựa chọn yêu thích của hàng triệu người trên thế giới.\r\n\r\nThương hiệu: Coca Cola (Mỹ)\r\n\r\nSản xuất tại: Việt Nam\r\n\r\nLoại nước: Nước ngọt\r\n\r\nThành phần: Nước bão hòa CO₂, đường HFCS, đường mía, màu tự nhiên (caramen nhóm IV), chất điều chỉnh độ acid (338), hương cola tự nhiên, caffeine, chất tạo ngọt tổng hợp (sucralose).\r\n\r\nLượng ga: Có ga\r\n\r\nLượng đường: Ít đường\r\n\r\nThể tích: 1.5 lít\r\n\r\nSử dụng: Ngon hơn khi uống lạnh\r\n\r\nBảo quản: Để nơi thoáng mát', 'Coca-Cola vị nguyên bản – nước giải khát có gas huyền thoại với hương vị ngọt dịu, mát lạnh. Thương hiệu Coca Cola (Mỹ), sản xuất tại Việt Nam, chứa ít đường, có ga, thể tích 1.5 lít, ngon hơn khi uống lạnh. Thành phần gồm nước bão hòa CO₂, đường HFCS, đường mía, caramen nhóm IV, chất điều chỉnh độ acid (338), hương cola tự nhiên, caffeine, sucralose.', 16900, 300, 37, 0, 'câc.jpg', 1, NULL, '2024-12-29 02:47:43', '2026-06-03 02:56:54', NULL, 1, 0, 0),
(16, 4, 1, 1, 'Coca-Cola Zero Sugar', 'coca-cola-zero-sugar', 'Coca-Cola Zero Sugar mang đến trải nghiệm hương vị đậm đà gần như Coca-Cola nguyên bản nhưng không chứa đường, phù hợp cho những ai yêu thích nước ngọt có gas mà vẫn muốn kiểm soát lượng calo. Với công thức đặc biệt, sản phẩm giữ trọn vị thơm ngon, sảng khoái, thích hợp trong mọi dịp.\r\n\r\nThương hiệu: Coca Cola (Mỹ)\r\n\r\nSản xuất tại: Việt Nam\r\n\r\nLoại nước: Nước ngọt không đường\r\n\r\nThành phần: Nước bão hòa CO₂, màu tự nhiên (caramen nhóm IV), chất điều chỉnh độ acid (338), hương cola tự nhiên, caffeine, chất tạo ngọt tổng hợp (aspartame, acesulfame K).\r\n\r\nLượng ga: Có ga\r\n\r\nLượng đường: Không đường\r\n\r\nThể tích: 1.5 lít / 390ml / 320ml (tuỳ sản phẩm)\r\n\r\nSử dụng: Ngon hơn khi uống lạnh\r\n\r\nBảo quản: Để nơi thoáng mát', 'Coca-Cola Zero Sugar – nước giải khát có gas, giữ trọn vị ngon của Coca-Cola nguyên bản nhưng không đường, phù hợp cho người ăn kiêng hoặc kiểm soát calo.', 17800, 290, 38, 0, '6-lon-nuoc-ngot-coca.jpg', 1, 1, '2024-12-29 02:47:43', '2025-09-05 05:09:16', NULL, 1, 0, 0),
(17, 4, 1, 2, 'Coca-Cola cà phê', 'coca-cola-cafe', 'Coca-Cola Zero Sugar mang đến trải nghiệm hương vị đậm đà gần như Coca-Cola nguyên bản nhưng không chứa đường, phù hợp cho những ai yêu thích nước ngọt có gas mà vẫn muốn kiểm soát lượng calo. Với công thức đặc biệt, sản phẩm giữ trọn vị thơm ngon, sảng khoái, thích hợp trong mọi dịp.\r\n\r\nThương hiệu: Coca Cola (Mỹ)\r\n\r\nSản xuất tại: Việt Nam\r\n\r\nLoại nước: Nước ngọt không đường\r\n\r\nThành phần: Nước bão hòa CO₂, màu tự nhiên (caramen nhóm IV), chất điều chỉnh độ acid (338), hương cola tự nhiên, caffeine, chất tạo ngọt tổng hợp (aspartame, acesulfame K).\r\n\r\nLượng ga: Có ga\r\n\r\nLượng đường: Không đường\r\n\r\nThể tích: 1.5 lít / 390ml / 320ml (tuỳ sản phẩm)\r\n\r\nSử dụng: Ngon hơn khi uống lạnh\r\n\r\nBảo quản: Để nơi thoáng mát', 'Coca-Cola Zero Sugar – nước giải khát có gas, giữ trọn vị ngon của Coca-Cola nguyên bản nhưng không đường, phù hợp cho người ăn kiêng hoặc kiểm soát calo.', 17800, 0, 38, 0, '20250815020239.jpg', 1, 1, '2024-12-29 02:47:43', '2025-08-14 19:02:39', NULL, 1, 0, 0),
(18, 4, 1, 1, 'Coca-cola vị chanh', 'coca-cola-vi-chanh', 'Coca-Cola vị chanh (Coca-Cola with Lime) là một loại nước ngọt có ga, kết hợp hương vị Coca-Cola truyền thống với hương chanh. Sản phẩm này đã được giới thiệu ở nhiều thị trường trên thế giới, đôi khi ở dạng phiên bản giới hạn hoặc phiên bản \"Zero\" (không đường).', 'Việc thời tiết tại Nhật Bản đang chuyển mình dần sang mùa hè và ý tưởng trong những ngày nắng nóng không có gì tuyệt hơn một ly đá bào hoặc một chai Coca ướp lạnh chính là động lực thúc đẩy khiến cho nhà sản xuất này cho ra đời phiên bản Coca đông đá kết hợp với vị chanh tươi mát.', 16000, 0, 21, 0, '20250815005020.jpg', 1, 1, '2025-08-14 17:50:20', '2026-04-24 02:01:39', NULL, 1, 0, 0),
(19, 4, 1, 2, 'Coca Cola Stevia xanh mint', 'coca-cola-stevia-xanh-mint', 'Là một dòng sản phẩm được điều chế bởi thương hiệu đa quốc gia Coca Cola và đại diện chi nhánh tại Hy Lạp Coca Cola 3E, sản phẩm dễ dàng chiếm trọn tình cảm khách hàng bởi bao bì thiết kế màu xanh mint tinh tế, xen lẫn các đường kẻ màu đỏ nổi bật và được làm bằng nhôm cùng loại nhựa PET có thể tái chế dễ dàng.', 'Nhờ có bảng nguyên liệu đặc biệt gồm các thành phần làm ngọt từ cây cỏ tự nhiên, sản phẩm vẫn có hương vị “Cola” đặc trưng của Coca Cola, nhưng có lượng đường ít hơn các phiên bản trước đó ngoài ra còn kết hợp thêm tinh chất bạc hà cũng như không hề chứa calo, sản phẩm mang đến một cảm giác ngọt dịu cũng như vô cùng sảng khoái, nhờ đó mà gây được ấn tượng mạnh mẽ với người tiêu dùng quốc tế chỉ ngay lần thử đầu tiên.\r\nHiện nay, Coca Cola Stevia xanh mint vẫn chưa được bày bán chính thức tại thị trường Việt Nam, giá tham khảo của phiên bản Coco cola Stevia xanh mint tại thị trường Hy Lạp khoảng 31.200 đồng/ lon 320ml và khoảng 39.000 đồng/ chai 500ml.\r\nVì thế nếu hứng thú về phiên bản mới này của Coca Cola thì bạn đừng quên tiếp tục theo dõi LanShop để có thể mua được sản phẩm với những mức giá hợp lý, ưu đãi nhất nhé!', 18000, 15000, 17, 0, '20250815020641.jpg', 1, 1, '2025-08-14 19:06:42', '2025-09-05 05:35:53', NULL, 1, 0, 0),
(20, 6, 3, 1, 'Nước táo ép Vfresh', 'nuoc-ep-tao-vfresh', 'Nước táo ép Vfresh với thành phần 100% táo tươi được lựa chọn kĩ càng, chế biến qua quy trình hiện đại đảm bảo giữ được vị ngon, hương vị ngọt dịu, thơm mát từ những trái táo tươi ngon, sản phẩm chứa nhiều khoáng chất, dinh dưỡng, chất chống oxy hóa, lượng vitamin C cao tốt cho hệ miễn dịch và cơ thể, giúp phòng ngừa ung thư một cách hiệu quả.', 'Nước ép táo Vfresh là sản phẩm nước trái cây nguyên chất từ thương hiệu Vfresh, thuộc công ty Vinamilk, nổi bật với hương vị ngọt dịu, tự nhiên và nhiều lợi ích cho sức khỏe.\r\nThành phần và chất lượng\r\n\r\nThành phần chính: 99,8% nước ép táo tự nhiên, không biến đổi gen. Mỗi lít nước ép được chế biến từ khoảng 2kg táo tươi, đảm bảo giữ nguyên hương vị và dưỡng chất .\r\n\r\nKhông chất bảo quản: Sản phẩm không chứa chất bảo quản, an toàn cho sức khỏe người tiêu dùng.\r\n\r\n\r\nHàm lượng dinh dưỡng: Giàu vitamin C, chất chống oxy hóa và khoáng chất, hỗ trợ hệ miễn dịch và sức khỏe tổng thể .\r\nLợi ích sức khỏe\r\n\r\nHỗ trợ hệ tiêu hóa: Hàm lượng axit malic thấp giúp dễ dàng hấp thụ và duy trì vóc dáng hiệu quả.\r\n\r\n\r\nCung cấp vitamin C: Giúp tăng cường sức đề kháng và bảo vệ cơ thể khỏi các tác nhân gây hại.\r\n\r\nGiải độc cơ thể: Giúp làm sạch cơ thể, hỗ trợ điều trị bệnh thiếu máu, giảm viêm khớp và yếu cơ .\r\n\r\n\r\n Đóng gói và bảo quản\r\n\r\nĐóng gói: Hộp 1L, tiện lợi cho gia đình hoặc sử dụng cá nhân.\r\n\r\nBảo quản: Nên bảo quản ở nhiệt độ phòng, nơi khô ráo, thoáng mát.\r\n\r\n\r\n Thương hiệu Vfresh\r\n\r\nVfresh là thương hiệu nước trái cây nổi tiếng tại Việt Nam, được sản xuất bởi Vinamilk. Sản phẩm được lựa chọn kỹ càng từ nguồn trái cây tươi ngon trên thế giới như cam Valencia, nho Tây Ban Nha, ổi Ấn Độ… và áp dụng công nghệ sản xuất hoàn toàn không có chất bảo quản, luôn giữ được hương vị tự nhiên chứa hàm lượng vitamin cao .\r\n\r\nNếu bạn đang tìm kiếm một loại nước ép táo nguyên chất, bổ dưỡng và an toàn, Nước ép táo Vfresh là lựa chọn lý tưởng cho gia đình bạn.', 20000, 0, 18, 0, '20250815023337.jpg', 1, 1, '2025-08-14 19:33:37', '2026-06-05 07:43:08', NULL, 1, 0, 0),
(21, 6, 3, 2, 'Nước ép ổi Vfresh', 'nuoc-ep-oi-vfresh', 'Nước ép ổi Vfresh được làm từ 100% nguyên liệu ổi tươi (chứa đến 25% ổi ép) được chọn lựa kỹ càng không qua biến đổi gen, trải qua quy trình chế biến nghiêm ngặt giúp giữ trọn hương vị tươi ngon, nguyên chất từ những trái ổi tươi ngon, mọng nước. Đặc biệt, nước ép ổi còn chứa nhiều vitamin (vitamin A,C) và chất dinh dưỡng giúp bổ sung năng lượng, tăng cường hệ miễn dịch, hỗ trợ bảo vệ sức khỏe cả gia đình.', 'Nước ép ổi Vfresh là sản phẩm nước trái cây nguyên chất từ thương hiệu Vfresh, được chế biến hoàn toàn từ ổi tươi chọn lọc. Sản phẩm không chứa chất bảo quản, giữ trọn hương vị thơm ngon tự nhiên và giàu vitamin C, giúp tăng cường sức đề kháng, hỗ trợ tiêu hóa và duy trì sức khỏe tổng thể. Đóng gói tiện lợi 1L, phù hợp sử dụng cho cả gia đình hoặc cá nhân.', 23000, 0, 20, 0, '20250815023643.jpg', 1, NULL, '2025-08-14 19:36:43', '2025-08-14 19:36:43', NULL, 1, 0, 0),
(22, 6, 3, 1, 'Nước ép lựu của Vfresh', 'nuoc-ep-luu-vfresh', 'Nước ép lựu của Vfresh là sản phẩm thuộc thương hiệu Vinamilk. Nước ép này thường được kết hợp với táo, tạo nên hương vị ngọt thanh và chua nhẹ. Bạn có thể tìm mua nước ép lựu táo Vfresh tại các cửa hàng, siêu thị hoặc trên các trang thương mại điện tử.', 'Nước ép lựu Vfresh là sản phẩm nước trái cây nguyên chất từ thương hiệu Vfresh của Vinamilk, được chế biến hoàn toàn từ lựu tươi chọn lọc. Mỗi lít nước ép được làm từ khoảng 2kg lựu, giữ nguyên hương vị tự nhiên và giàu dưỡng chất, đồng thời không chứa chất bảo quản, an toàn cho sức khỏe. Sản phẩm giàu vitamin, khoáng chất và chất chống oxy hóa, giúp tăng cường sức đề kháng, hỗ trợ tiêu hóa và bảo vệ cơ thể khỏi các tác nhân gây hại. Đóng gói tiện lợi 1L, nước ép lựu Vfresh là lựa chọn lý tưởng cho cả gia đình hoặc sử dụng cá nhân.', 24000, 22000, 4, 0, '20250815024026.jpg', 1, 1, '2025-08-14 19:40:26', '2026-04-24 02:10:05', NULL, 1, 0, 0),
(23, 6, 3, 2, 'Nước ép lựu táo Vfresh', 'nuoc-ep-luu-tao-vfresh', 'Nước ép lựu táo Vfresh là sản phẩm của Vinamilk, kết hợp giữa vị ngọt thanh của táo và vị chua nhẹ của lựu, được làm từ 100% trái cây tươi nguyên chất, không thêm đường, không chất bảo quản và không biến đổi gen. Sản phẩm cung cấp nhiều vitamin và chất chống oxy hóa, tốt cho hệ miễn dịch và sức khỏe tổng thể nhất.', 'Thành phần: Nước ép lựu và táo tươi nguyên chất, không thêm đường, không chất bảo quản và không biến đổi gen. \r\nHương vị: Kết hợp vị ngọt thanh của táo và vị chua nhẹ của lựu, tạo nên một thức uống thơm ngon, dễ uống. \r\nLợi ích:\r\nCung cấp vitamin C và chất chống oxy hóa, giúp tăng cường hệ miễn dịch. \r\nHỗ trợ tiêu hóa và tốt cho sức khỏe tim mạch. \r\nGiúp thanh nhiệt, giải khát. \r\nHướng dẫn sử dụng: Lắc đều trước khi uống, ngon hơn khi ướp lạnh. \r\nBảo quản: Bảo quản nơi khô ráo, thoáng mát.', 22000, 21000, 14, 0, '20250815024245.jpg', 1, 1, '2025-08-14 19:42:45', '2025-09-05 02:01:45', NULL, 1, 0, 0),
(24, 4, 1, 1, 'Coca-cola vị đào', 'coca-cola-vi-chanh1', 'acd', 'ád', 12000, 0, 12, 0, '20250815034352.jpg', 1, 1, '2025-08-14 20:43:52', '2025-08-14 20:55:06', '2025-08-14 20:55:06', 1, 0, 0),
(25, 6, 4, 2, 'Vĩnh Hảo', 'vnh-ho', 'abc', 'abc', 12000, 1000, 10, 0, '20250905123342.jpg', 1, 1, '2025-09-05 02:14:08', '2025-09-05 05:34:12', '2025-09-05 05:34:12', 1, 0, 0),
(26, 3, 4, 1, 'Vĩnh Hảo', 'vnh-hoa', 'ád', 'ád', 1000, 1000, 10, 0, '20250905123524.jpg', 1, 1, '2025-09-05 05:35:24', '2025-09-05 05:36:55', '2025-09-05 05:36:55', 1, 0, 0),
(27, 3, 12, 2, 'Vĩnh Hảo', 'vinh-hoa', 'ád', 'ád', 1000, 1000, 10, 0, '20250905123803.jpg', 1, NULL, '2025-09-05 05:38:03', '2025-09-05 05:38:13', '2025-09-05 05:38:13', 1, 0, 0),
(28, 3, 12, 1, 'Vĩnh Hảo', 'vinh-ho', 'ád', 'ád', 1000, 1000, 10, 0, '20250905124659.jpg', 1, 1, '2025-09-05 05:46:59', '2025-09-05 05:47:28', '2025-09-05 05:47:28', 1, 0, 0),
(29, 3, 12, 2, 'Vĩnh Hảo', 'viinh-ho', 'ád', 'ád', 1000, 1000, 10, 0, '20250905125748.jpg', 1, 1, '2025-09-05 05:57:48', '2025-09-05 05:58:13', '2025-09-05 05:58:13', 1, 0, 0),
(30, 1, 1, 1, 'Coca-Cola Classic 330ml', 'coca-cola-classic-330ml', 'Chi tiết sản phẩm: Coca-Cola Classic 330ml', 'Mô tả: Đây là Coca-Cola Classic 330ml - Sản phẩm chất lượng cao, an toàn sử dụng', 15004, 17172, 278, 0, 'product-1.jpg', 1, NULL, '2026-04-16 19:26:05', '2026-04-23 00:32:37', '2026-04-23 00:32:37', 1, 0, 0),
(31, 1, 1, 2, 'Coca-Cola Diet 330ml', 'coca-cola-diet-330ml', 'Chi tiết sản phẩm: Coca-Cola Diet 330ml', 'Mô tả: Đây là Coca-Cola Diet 330ml - Sản phẩm chất lượng cao, an toàn sử dụng', 27755, 19863, 487, 0, 'product-2.jpg', 1, NULL, '2026-04-16 19:26:05', '2026-04-23 00:32:38', '2026-04-23 00:32:38', 1, 0, 0),
(32, 4, 1, 1, 'Coca-Cola Zero Sugar 330ml', 'coca-cola-zero-sugar-330ml', 'Chi tiết sản phẩm: Coca-Cola Zero Sugar 330ml', 'Mô tả: Đây là Coca-Cola Zero Sugar 330ml - Sản phẩm chất lượng cao, an toàn sử dụng', 46147, 43053, 405, 0, 'product-3.jpg', 1, NULL, '2026-04-16 19:26:05', '2026-04-23 00:32:38', '2026-04-23 00:32:38', 1, 0, 0),
(33, 4, 1, 2, 'Sprite Lemonade 330ml', 'sprite-lemonade-330ml', 'Chi tiết sản phẩm: Sprite Lemonade 330ml', 'Mô tả: Đây là Sprite Lemonade 330ml - Sản phẩm chất lượng cao, an toàn sử dụng', 37738, 27082, 260, 0, '20260423073423.jpg', 1, 1, '2026-04-16 19:26:05', '2026-06-05 07:42:50', NULL, 1, 0, 0),
(34, 4, 1, 1, 'Fanta Orange 330ml', 'fanta-orange-330ml', 'Chi tiết sản phẩm: Fanta Orange 330ml', 'Mô tả: Đây là Fanta Orange 330ml - Sản phẩm chất lượng cao, an toàn sử dụng', 47101, 15675, 492, 0, 'product-5.jpg', 1, NULL, '2026-04-16 19:26:05', '2026-04-23 00:32:06', '2026-04-23 00:32:06', 1, 0, 0),
(35, 5, 2, 2, 'Red Bull Energy 250ml', 'red-bull-energy-250ml', 'Chi tiết sản phẩm: Red Bull Energy 250ml', 'Mô tả: Đây là Red Bull Energy 250ml - Sản phẩm chất lượng cao, an toàn sử dụng', 47741, 31537, 164, 0, 'product-6.jpg', 1, NULL, '2026-04-16 19:26:05', '2026-04-23 00:32:37', '2026-04-23 00:32:37', 1, 0, 0),
(36, 3, 2, 1, 'Red Bull Tropical Edition 250ml', 'red-bull-tropical-edition-250ml', 'Chi tiết sản phẩm: Red Bull Tropical Edition 250ml', 'Mô tả: Đây là Red Bull Tropical Edition 250ml - Sản phẩm chất lượng cao, an toàn sử dụng', 20130, 42852, 395, 0, 'product-7.jpg', 1, NULL, '2026-04-16 19:26:05', '2026-04-23 00:32:39', '2026-04-23 00:32:39', 1, 0, 0),
(37, 5, 2, 2, 'Red Bull Sugar Free 250ml', 'red-bull-sugar-free-250ml', 'Chi tiết sản phẩm: Red Bull Sugar Free 250ml', 'Mô tả: Đây là Red Bull Sugar Free 250ml - Sản phẩm chất lượng cao, an toàn sử dụng', 19080, 17167, 67, 0, 'product-8.jpg', 1, NULL, '2026-04-16 19:26:05', '2026-04-23 00:32:39', '2026-04-23 00:32:39', 1, 0, 0),
(38, 5, 2, 1, 'Red Bull Pear Edition 250ml', 'red-bull-pear-edition-250ml', 'Chi tiết sản phẩm: Red Bull Pear Edition 250ml', 'Mô tả: Đây là Red Bull Pear Edition 250ml - Sản phẩm chất lượng cao, an toàn sử dụng', 22700, 28319, 432, 0, 'product-9.jpg', 1, NULL, '2026-04-16 19:26:05', '2026-04-23 00:32:40', '2026-04-23 00:32:40', 1, 0, 0),
(39, 4, 2, 2, 'Red Bull Blueberry Edition 250ml', 'red-bull-blueberry-edition-250ml', 'Chi tiết sản phẩm: Red Bull Blueberry Edition 250ml', 'Mô tả: Đây là Red Bull Blueberry Edition 250ml - Sản phẩm chất lượng cao, an toàn sử dụng', 38814, 36752, 226, 0, '20260423072828.jpg', 1, 1, '2026-04-16 19:26:05', '2026-06-05 07:46:57', NULL, 1, 0, 0),
(40, 4, 3, 1, 'Vfresh Orange Juice 1L', 'vfresh-orange-juice-1l', 'Chi tiết sản phẩm: Vfresh Orange Juice 1L', 'Mô tả: Đây là Vfresh Orange Juice 1L - Sản phẩm chất lượng cao, an toàn sử dụng', 17340, 22646, 145, 0, 'product-11.jpg', 1, NULL, '2026-04-16 19:26:05', '2026-04-23 00:35:46', '2026-04-23 00:35:46', 1, 0, 0),
(41, 6, 3, 2, 'Vfresh Apple Juice 1L', 'vfresh-apple-juice-1l', 'Chi tiết sản phẩm: Vfresh Apple Juice 1L', 'Mô tả: Đây là Vfresh Apple Juice 1L - Sản phẩm chất lượng cao, an toàn sử dụng', 26265, 19200, 421, 0, '20260423072911.jpg', 1, 1, '2026-04-16 19:26:05', '2026-06-05 07:46:33', NULL, 1, 0, 0),
(42, 6, 3, 1, 'Vfresh Đào Juice 1L', 'vfresh-dao-juice-1l', 'Chi tiết sản phẩm: Vfresh Mango Juice 1L', 'Mô tả: Đây là Vfresh Mango Juice 1L - Sản phẩm chất lượng cao, an toàn sử dụng', 33864, 21075, 130, 0, '20260423073053.jpg', 1, 1, '2026-04-16 19:26:05', '2026-06-05 07:41:42', NULL, 1, 0, 0),
(43, 6, 3, 2, 'Vfresh Mixed Fruit 1L', 'vfresh-mixed-fruit-1l', 'Chi tiết sản phẩm: Vfresh Mixed Fruit 1L', 'Mô tả: Đây là Vfresh Mixed Fruit 1L - Sản phẩm chất lượng cao, an toàn sử dụng', 44879, 33989, 110, 0, '20260423073145.jpg', 1, 1, '2026-04-16 19:26:05', '2026-06-05 07:46:13', NULL, 1, 0, 0),
(44, 6, 3, 1, 'Vfresh Lemon Mint 500ml', 'vfresh-lemon-mint-500ml', 'Chi tiết sản phẩm: Vfresh Lemon Mint 500ml', 'Mô tả: Đây là Vfresh Lemon Mint 500ml - Sản phẩm chất lượng cao, an toàn sử dụng', 43913, 18153, 373, 0, '20260423073659.jpg', 1, 1, '2026-04-16 19:26:05', '2026-06-05 07:38:54', NULL, 1, 0, 0),
(45, 4, 1, 2, 'Coca-Cola Classic', 'coca-cola-classic', 'Chi tiết sản phẩm: Coca-Cola Classic 330ml', 'Mô tả: Đây là Coca-Cola Classic 330ml - Sản phẩm chất lượng cao, an toàn sử dụng', 3380, 2704, 271, 0, '20260423072241.jpg', 1, 20, '2026-04-16 19:29:32', '2026-06-23 10:22:26', NULL, 1, 0, 0),
(46, 4, 1, 1, 'Coca-Cola Diet 330ml', 'coca-cola-diet-330ml', 'Chi tiết sản phẩm: Coca-Cola Diet 330ml', 'Mô tả: Đây là Coca-Cola Diet 330ml - Sản phẩm chất lượng cao, an toàn sử dụng', 37877, 36752, 182, 0, '20260423071724.jpg', 1, 1, '2026-04-16 19:29:32', '2026-06-05 07:44:04', NULL, 1, 0, 0),
(47, 3, 1, 2, 'Coca-Cola Zero Sugar 330ml', 'coca-cola-zero-sugar-330ml', 'Chi tiết sản phẩm: Coca-Cola Zero Sugar 330ml', 'Mô tả: Đây là Coca-Cola Zero Sugar 330ml - Sản phẩm chất lượng cao, an toàn sử dụng', 31076, 31011, 85, 0, 'product-3.jpg', 1, NULL, '2026-04-16 19:29:32', '2026-04-23 00:34:31', '2026-04-23 00:34:31', 1, 0, 0),
(48, 4, 1, 1, 'Sprite Lemonade 330ml', 'sprite-lemonade-330ml', 'Thành phần\r\nNước bão hòa CO₂.\r\nĐường.\r\nAxit citric.\r\nHương chanh tự nhiên.\r\nChất điều chỉnh độ axit.\r\nChất bảo quản theo quy định thực phẩm.\r\nCông dụng\r\nGiải khát nhanh.\r\nMang lại cảm giác mát lạnh và sảng khoái.\r\nHỗ trợ kích thích vị giác.\r\nGiúp giảm cảm giác nóng bức trong thời tiết nóng.\r\nThích hợp dùng trong các bữa ăn hoặc hoạt động ngoài trời.\r\nHướng dẫn sử dụng\r\nUống trực tiếp.\r\nNgon hơn khi uống lạnh từ 6–10°C.\r\nCó thể dùng với đá.\r\nDùng ngay sau khi mở nắp để giữ độ ga.\r\nBảo quản\r\nBảo quản nơi khô ráo, thoáng mát.\r\nTránh ánh nắng trực tiếp.\r\nKhông để sản phẩm ở nơi có nhiệt độ cao.\r\nĐối tượng sử dụng\r\nNgười trưởng thành.\r\nThanh thiếu niên.\r\nNgười cần giải khát.\r\nNgười vận động nhẹ hoặc hoạt động ngoài trời.\r\nTình huống sử dụng\r\nSau khi đi nắng.\r\nSau khi vận động nhẹ.\r\nSau khi chạy bộ.\r\nKhi thời tiết nóng.\r\nTrong các buổi họp mặt.\r\nKhi ăn đồ cay hoặc đồ chiên.\r\nNhu cầu đáp ứng\r\nKhát nước.\r\nMuốn giải khát.\r\nMuốn cảm giác mát lạnh.\r\nMuốn đồ uống có ga.\r\nMuốn thức uống dễ uống.\r\nCảm giác khi sử dụng\r\nMát lạnh.\r\nSảng khoái.\r\nTươi mát.\r\nDễ chịu.', 'Mô tả: Sprite Lemonade là nước giải khát có ga hương chanh mang vị tươi mát đặc trưng, giúp giải khát nhanh và tạo cảm giác sảng khoái. Vị chanh thanh mát kết hợp cùng lớp ga nhẹ mang lại trải nghiệm dễ uống, phù hợp trong nhiều hoàn cảnh khác nhau như sau khi vận động, thời tiết nóng hoặc dùng kèm bữa ăn.', 1092, 900, 195, 0, '20260423071812.jpg', 1, 20, '2026-04-16 19:29:32', '2026-06-23 10:24:55', NULL, 1, 0, 0),
(49, 4, 1, 2, 'Fanta Orange 330ml', 'fanta-orange-330ml', 'Chi tiết sản phẩm: Fanta Orange 330ml', 'Mô tả: Đây là Fanta Orange 330ml - Sản phẩm chất lượng cao, an toàn sử dụng', 39752, 24429, 55, 0, '20260423071557.jpg', 1, 1, '2026-04-16 19:29:32', '2026-06-05 23:15:44', NULL, 1, 0, 0),
(50, 4, 2, 1, 'Red Bull Energy 250ml', 'red-bull-energy-250ml', 'Chi tiết sản phẩm: Red Bull Energy 250ml', 'Mô tả: Đây là Red Bull Energy 250ml - Sản phẩm chất lượng cao, an toàn sử dụng', 44260, 22372, 413, 0, '20260423071231.jpg', 1, 1, '2026-04-16 19:29:32', '2026-06-05 07:45:26', NULL, 1, 0, 0),
(51, 4, 2, 2, 'Red Bull Tropical Edition 250ml', 'red-bull-tropical-edition-250ml', 'Chi tiết sản phẩm: Red Bull Tropical Edition 250ml', 'Mô tả: Đây là Red Bull Tropical Edition 250ml - Sản phẩm chất lượng cao, an toàn sử dụng', 49552, 24565, 301, 0, '20260423071947.jpg', 1, 1, '2026-04-16 19:29:32', '2026-06-05 07:54:27', NULL, 1, 0, 0),
(52, 4, 2, 1, 'Red Bull Sugar Free 250ml', 'red-bull-sugar-free-250ml', 'Chi tiết sản phẩm: Red Bull Sugar Free 250ml', 'Mô tả: Đây là Red Bull Sugar Free 250ml - Sản phẩm chất lượng cao, an toàn sử dụng', 31475, 30288, 243, 0, '20260423072337.jpg', 1, 1, '2026-04-16 19:29:32', '2026-06-05 07:53:50', NULL, 1, 0, 0),
(53, 4, 2, 2, 'Red Bull Pear Edition 250ml', 'red-bull-pear-edition-250ml', 'Chi tiết sản phẩm: Red Bull Pear Edition 250ml', 'Mô tả: Đây là Red Bull Pear Edition 250ml - Sản phẩm chất lượng cao, an toàn sử dụng', 29869, 28104, 52, 0, '20260423071503.jpg', 1, 1, '2026-04-16 19:29:32', '2026-06-22 04:27:34', NULL, 1, 0, 0),
(54, 4, 2, 1, 'Red Bull Blueberry Edition 250ml', 'red-bull-blueberry-edition-250ml', 'Chi tiết sản phẩm: Red Bull Blueberry Edition 250ml', 'Mô tả: Đây là Red Bull Blueberry Edition 250ml - Sản phẩm chất lượng cao, an toàn sử dụng', 33213, 31225, 458, 0, '20260423072056.jpg', 1, 1, '2026-04-16 19:29:32', '2026-06-05 07:40:16', NULL, 1, 0, 0),
(55, 6, 3, 2, 'Vfresh Orange Juice 1L', 'vfresh-orange-juice-1l', 'Chi tiết sản phẩm: Vfresh Orange Juice 1L', 'Mô tả: Đây là Vfresh Orange Juice 1L - Sản phẩm chất lượng cao, an toàn sử dụng', 29729, 15000, 305, 0, '20260423072613.jpg', 1, 1, '2026-04-16 19:29:32', '2026-06-05 07:45:09', NULL, 1, 0, 0),
(56, 6, 3, 1, 'Vfresh Apple Juice 1L', 'vfresh-apple-juice-1l', 'Chi tiết sản phẩm: Vfresh Apple Juice 1L', 'Mô tả: Đây là Vfresh Apple Juice 1L - Sản phẩm chất lượng cao, an toàn sử dụng', 16355, NULL, 121, 0, '20260423072510.jpg', 1, 1, '2026-04-16 19:29:32', '2026-06-05 07:45:48', NULL, 1, 0, 0),
(57, 6, 3, 2, 'Vfresh Mango Juice 1L', 'vfresh-mango-juice-1l', 'Chi tiết sản phẩm: Vfresh Mango Juice 1L', 'Mô tả: Đây là Vfresh Mango Juice 1L - Sản phẩm chất lượng cao, an toàn sử dụng', 47911, 38363, 415, 0, '20260423073530.jpg', 1, 1, '2026-04-16 19:29:32', '2026-06-22 04:33:38', NULL, 1, 0, 0),
(58, 2, 3, 1, 'Vfresh Mixed Fruit 1L', 'vfresh-mixed-fruit-1l', 'Chi tiết sản phẩm: Vfresh Mixed Fruit 1L', 'Mô tả: Đây là Vfresh Mixed Fruit 1L - Sản phẩm chất lượng cao, an toàn sử dụng', 26444, 28844, 419, 0, 'product-14.jpg', 1, NULL, '2026-04-16 19:29:32', '2026-04-23 01:37:59', '2026-04-23 01:37:59', 1, 0, 0),
(59, 4, 3, 2, 'Vfresh Lemon Mint 500ml', 'vfresh-lemon-mint-500ml', 'Chi tiết sản phẩm: Vfresh Lemon Mint 500ml', 'Mô tả: Đây là Vfresh Lemon Mint 500ml - Sản phẩm chất lượng cao, an toàn sử dụng', 26686, 17070, 89, 0, 'product-15.jpg', 1, NULL, '2026-04-16 19:29:32', '2026-04-23 01:37:29', '2026-04-23 01:37:29', 1, 0, 0),
(62, 6, 4, 1, 'nước ép táo đỏ nguyên chất12', 'nuoc-ep-tao-do-nguyen-chat12', 'asd', 'asd', 20000, NULL, 50, 0, '20260422170812.jpg', 1, 1, '2026-04-22 10:08:12', '2026-04-22 10:10:01', '2026-04-22 10:10:01', 1, 0, 0),
(63, 6, 2, 2, 'nước ép táo đỏ nguyên chất13', 'nuoc-ep-tao-do-nguyen-chat13', 'ád', 'ádd', 40000, NULL, 59, 0, '20260423013634.jpg', 1, 1, '2026-04-22 18:36:34', '2026-04-22 18:37:39', NULL, 2, 0, 0),
(64, 5, 3, 1, 'aaaaa', 'aaaaa', 'ád', 'ád', 20000, NULL, 0, 0, '20260604092940.png', 1, 1, '2026-06-04 02:29:40', '2026-06-05 08:38:04', '2026-06-05 08:38:04', 2, 0, 0);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `product_favorites`
--

CREATE TABLE `product_favorites` (
  `id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `product_images`
--

CREATE TABLE `product_images` (
  `id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `image` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int UNSIGNED NOT NULL DEFAULT '0',
  `status` tinyint UNSIGNED NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image`, `sort_order`, `status`, `created_at`, `updated_at`) VALUES
(4, 17, 'tamdao1.jpg', 1, 1, '2025-08-15 03:24:26', '2025-08-15 03:24:27'),
(5, 17, 'tamdao2.jpg', 1, 1, '2025-08-15 03:24:26', '2025-08-15 03:24:27'),
(6, 17, 'tamdao3.jpg', 1, 1, '2025-08-15 03:24:26', '2025-08-15 03:24:27'),
(10, 15, 'polo1.webp', 1, 1, '2025-08-15 03:35:44', '2025-08-15 03:35:45'),
(11, 15, 'polo2.jpg\r\n', 1, 1, '2025-08-15 03:35:59', '2025-08-15 03:36:00'),
(12, 15, 'polo3.jpg', 1, 1, '2025-08-15 03:36:19', '2025-08-15 03:36:19'),
(37, 112, '20250818105730_0.png', 0, 1, '2025-08-18 03:57:30', '2025-08-18 03:57:30'),
(39, 113, '20250818130142_0.jpg', 0, 1, '2025-08-18 06:01:42', '2025-08-18 06:01:42'),
(40, 114, '20250819045309_0.jpg', 0, 1, '2025-08-18 21:53:09', '2025-08-18 21:53:09'),
(41, 25, '20250905091408_0.webp', 0, 1, '2025-09-05 02:14:08', '2025-09-05 02:14:08'),
(42, 25, '20250905091408_1.webp', 1, 1, '2025-09-05 02:14:08', '2025-09-05 02:14:08'),
(43, 18, '20250905120657_0.jpg', 0, 1, '2025-09-05 05:06:57', '2025-09-05 05:06:57'),
(44, 18, '20250905120746_0.jpg', 0, 1, '2025-09-05 05:07:46', '2025-09-05 05:07:46'),
(45, 16, '20250905120916_0.jpg', 0, 1, '2025-09-05 05:09:16', '2025-09-05 05:09:16'),
(46, 6, '20250905123327_0.jpg', 0, 1, '2025-09-05 05:33:27', '2025-09-05 05:33:27'),
(47, 26, '20250905123524_0.jpg', 0, 1, '2025-09-05 05:35:24', '2025-09-05 05:35:24'),
(48, 27, '20250905123803_0.jpg', 0, 1, '2025-09-05 05:38:03', '2025-09-05 05:38:03'),
(49, 28, '20250905124659_0.jpg', 0, 1, '2025-09-05 05:46:59', '2025-09-05 05:46:59'),
(50, 29, '20250905125748_0.jpg', 0, 1, '2025-09-05 05:57:48', '2025-09-05 05:57:48'),
(57, 62, '20260422170812_0.jpg', 0, 1, '2026-04-22 10:08:12', '2026-04-22 10:08:12'),
(58, 63, '20260423013634_0.jpg', 0, 1, '2026-04-22 18:36:34', '2026-04-22 18:36:34'),
(59, 50, '20260423071231_0.jpg', 0, 1, '2026-04-23 00:12:31', '2026-04-23 00:12:31'),
(60, 53, '20260423071503_0.jpg', 0, 1, '2026-04-23 00:15:03', '2026-04-23 00:15:03'),
(61, 49, '20260423071557_0.jpg', 0, 1, '2026-04-23 00:15:57', '2026-04-23 00:15:57'),
(62, 46, '20260423071724_0.jpg', 0, 1, '2026-04-23 00:17:24', '2026-04-23 00:17:24'),
(63, 48, '20260423071812_0.jpg', 0, 1, '2026-04-23 00:18:12', '2026-04-23 00:18:12'),
(64, 51, '20260423071947_0.jpg', 0, 1, '2026-04-23 00:19:47', '2026-04-23 00:19:47'),
(65, 54, '20260423072056_0.jpg', 0, 1, '2026-04-23 00:20:56', '2026-04-23 00:20:56'),
(66, 45, '20260423072241_0.jpg', 0, 1, '2026-04-23 00:22:41', '2026-04-23 00:22:41'),
(67, 52, '20260423072337_0.jpg', 0, 1, '2026-04-23 00:23:37', '2026-04-23 00:23:37'),
(68, 56, '20260423072511_0.jpg', 0, 1, '2026-04-23 00:25:11', '2026-04-23 00:25:11'),
(69, 55, '20260423072613_0.jpg', 0, 1, '2026-04-23 00:26:13', '2026-04-23 00:26:13'),
(70, 39, '20260423072828_0.jpg', 0, 1, '2026-04-23 00:28:28', '2026-04-23 00:28:28'),
(71, 41, '20260423072911_0.jpg', 0, 1, '2026-04-23 00:29:11', '2026-04-23 00:29:11'),
(72, 41, '20260423072911_1.jpg', 1, 1, '2026-04-23 00:29:11', '2026-04-23 00:29:11'),
(73, 42, '20260423073054_0.jpg', 0, 1, '2026-04-23 00:30:54', '2026-04-23 00:30:54'),
(74, 43, '20260423073145_0.jpg', 0, 1, '2026-04-23 00:31:45', '2026-04-23 00:31:45'),
(75, 33, '20260423073423_0.jpg', 0, 1, '2026-04-23 00:34:23', '2026-04-23 00:34:23'),
(76, 57, '20260423073530_0.jpg', 0, 1, '2026-04-23 00:35:30', '2026-04-23 00:35:30'),
(77, 44, '20260423073659_0.jpg', 0, 1, '2026-04-23 00:36:59', '2026-04-23 00:36:59'),
(78, 64, '20260604092940_0.png', 0, 1, '2026-06-04 02:29:40', '2026-06-04 02:29:40'),
(79, 5, '20260622085930_0.webp', 0, 1, '2026-06-22 01:59:30', '2026-06-22 01:59:30');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `product_reviews`
--

CREATE TABLE `product_reviews` (
  `id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `rating` tinyint UNSIGNED NOT NULL,
  `author_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `product_reviews`
--

INSERT INTO `product_reviews` (`id`, `product_id`, `user_id`, `rating`, `author_name`, `content`, `created_at`, `updated_at`) VALUES
(37, 18, NULL, 5, 'tt', 'tt', '2025-08-07 21:00:44', '2025-08-07 21:00:44'),
(38, 3, NULL, 4, 'tt', 'tt', '2025-08-07 21:00:45', '2025-08-07 21:00:45'),
(39, 3, NULL, 4, 'tt', 'tt', '2025-08-07 21:00:45', '2025-08-07 21:00:45'),
(40, 17, NULL, 5, 'tt', 'tt', '2025-08-18 21:51:39', '2025-08-18 21:51:39'),
(41, 7, NULL, 4, 'lan', 'ngon', '2026-04-15 06:21:48', '2026-04-15 06:21:48'),
(42, 57, 20, 2, 'Ẩn danh', NULL, '2026-06-05 23:41:07', '2026-06-05 23:41:07');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `product_variants`
--

CREATE TABLE `product_variants` (
  `id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `volume` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `capacity_ml` int UNSIGNED DEFAULT NULL,
  `price_buy` double DEFAULT NULL,
  `price_sale` double DEFAULT NULL,
  `qty` int UNSIGNED NOT NULL DEFAULT '0',
  `thumbnail` varchar(1000) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint UNSIGNED NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `product_variants`
--

INSERT INTO `product_variants` (`id`, `product_id`, `type`, `volume`, `name`, `capacity_ml`, `price_buy`, `price_sale`, `qty`, `thumbnail`, `status`, `created_at`, `updated_at`) VALUES
(73, 1, 'Lon', '330ml', 'Lon 330ml', 330, 3746, 2997, 56, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(74, 1, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 3861, 3089, 114, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(75, 1, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 1175, 940, 110, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(76, 2, 'Lon', '330ml', 'Lon 330ml', 330, 1344, 1075, 56, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(77, 2, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 2317, 1854, 46, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(78, 2, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 3141, 2513, 104, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(79, 3, 'Lon', '330ml', 'Lon 330ml', 330, 4781, 3825, 86, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(80, 3, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 2580, 2064, 50, NULL, 1, '2026-04-16 19:58:52', '2026-06-02 19:42:10'),
(81, 3, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 4347, 3478, 146, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(82, 4, 'Lon', '330ml', 'Lon 330ml', 330, 1706, 1365, 43, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(83, 4, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 1352, 1082, 106, NULL, 1, '2026-04-16 19:58:52', '2026-06-04 02:21:40'),
(84, 4, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 3365, 2692, 178, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(85, 5, 'Lon', '330ml', 'Lon 330ml', 330, 3908, 3126, 27, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(86, 5, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 3842, 3074, 124, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(87, 5, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 2186, 1749, 200, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(88, 6, 'Lon', '330ml', 'Lon 330ml', 330, 2978, 2382, 49, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(89, 6, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 2065, 1652, 72, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(90, 6, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 4079, 3263, 118, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(91, 7, 'Lon', '330ml', 'Lon 330ml', 330, 1243, 994, 32, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(92, 7, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 4870, 3896, 99, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(93, 7, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 4808, 3846, 78, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(94, 8, 'Lon', '330ml', 'Lon 330ml', 330, 4221, 3377, 65, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(95, 8, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 1340, 1072, 130, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(96, 8, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 4687, 3750, 184, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(97, 9, 'Lon', '330ml', 'Lon 330ml', 330, 4449, 3559, 48, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(98, 9, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 1328, 1062, 114, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(99, 9, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 1458, 1166, 70, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(100, 10, 'Lon', '330ml', 'Lon 330ml', 330, 2242, 1794, 46, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(101, 10, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 2673, 2138, 138, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(102, 10, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 3772, 3018, 48, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(103, 12, 'Lon', '330ml', 'Lon 330ml', 330, 3571, 2857, 35, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(104, 12, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 1458, 1166, 132, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(105, 12, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 1064, 900, 94, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(106, 13, 'Lon', '330ml', 'Lon 330ml', 330, 4394, 3515, 72, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(107, 13, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 4023, 3218, 99, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(108, 13, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 2751, 2201, 46, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(109, 14, 'Lon', '330ml', 'Lon 330ml', 330, 3300, 2640, 59, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(110, 14, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 2638, 2110, 129, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(111, 14, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 3128, 2502, 172, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(112, 15, 'Lon', '330ml', 'Lon 330ml', 330, 2497, 1998, 48, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(113, 15, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 1561, 1249, 128, NULL, 1, '2026-04-16 19:58:52', '2026-06-03 02:56:54'),
(114, 15, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 3675, 2940, 64, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(115, 16, 'Lon', '330ml', 'Lon 330ml', 330, 2860, 2288, 78, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(116, 16, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 4916, 3933, 39, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(117, 16, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 3300, 2640, 98, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(118, 17, 'Lon', '330ml', 'Lon 330ml', 330, 3832, 3066, 99, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(119, 17, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 3614, 2891, 132, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(120, 17, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 3077, 2462, 122, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(121, 18, 'Lon', '330ml', 'Lon 330ml', 330, 3894, 3115, 75, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(122, 18, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 1120, 900, 148, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(123, 18, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 2379, 1903, 64, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(124, 19, 'Lon', '330ml', 'Lon 330ml', 330, 2979, 2383, 26, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(125, 19, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 1130, 904, 112, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(126, 19, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 2714, 2171, 170, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(127, 20, 'Lon', '330ml', 'Lon 330ml', 330, 2307, 1846, 67, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(128, 20, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 3316, 2653, 54, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(129, 20, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 4079, 3263, 40, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(130, 21, 'Lon', '330ml', 'Lon 330ml', 330, 2304, 1843, 44, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(131, 21, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 3371, 2697, 99, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(132, 21, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 1442, 1154, 148, NULL, 1, '2026-04-16 19:58:52', '2026-04-16 19:58:52'),
(133, 22, 'Lon', '330ml', 'Lon 330ml', 330, 1701, 1361, 65, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(134, 22, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 3982, 3186, 82, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(135, 22, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 4923, 3938, 136, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(136, 23, 'Lon', '330ml', 'Lon 330ml', 330, 1492, 1194, 85, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(137, 23, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 2157, 1726, 102, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(138, 23, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 2380, 1904, 92, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(139, 30, 'Lon', '330ml', 'Lon 330ml', 330, 2167, 1734, 56, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(140, 30, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 2332, 1866, 33, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(141, 30, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 2998, 2398, 66, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(142, 31, 'Lon', '330ml', 'Lon 330ml', 330, 1785, 1428, 99, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(143, 31, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 3911, 3129, 87, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(144, 31, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 4316, 3453, 104, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(145, 32, 'Lon', '330ml', 'Lon 330ml', 330, 4009, 3207, 47, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(146, 32, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 1883, 1506, 31, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(147, 32, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 4941, 3953, 64, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(148, 33, 'Lon', '330ml', 'Lon 330ml', 330, 4909, 3927, 39, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(149, 33, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 4728, 3782, 75, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(150, 33, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 4428, 3542, 144, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(151, 34, 'Lon', '330ml', 'Lon 330ml', 330, 2567, 2054, 91, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(152, 34, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 2474, 1979, 100, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(153, 34, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 4626, 3701, 64, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(154, 35, 'Lon', '330ml', 'Lon 330ml', 330, 2074, 1659, 32, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(155, 35, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 4855, 3884, 91, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(156, 35, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 4813, 3850, 102, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(157, 36, 'Lon', '330ml', 'Lon 330ml', 330, 1930, 1544, 46, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(158, 36, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 4733, 3786, 34, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(159, 36, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 2958, 2366, 124, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(160, 37, 'Lon', '330ml', 'Lon 330ml', 330, 2134, 1707, 70, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(161, 37, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 3896, 3117, 138, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(162, 37, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 2012, 1610, 128, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(163, 38, 'Lon', '330ml', 'Lon 330ml', 330, 3149, 2519, 98, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(164, 38, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 1747, 1398, 150, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(165, 38, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 3963, 3170, 40, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(166, 39, 'Lon', '330ml', 'Lon 330ml', 330, 2512, 2010, 69, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(167, 39, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 3620, 2896, 108, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(168, 39, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 2604, 2083, 188, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(169, 40, 'Lon', '330ml', 'Lon 330ml', 330, 1657, 1326, 52, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(170, 40, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 3953, 3162, 55, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(171, 40, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 1713, 1370, 74, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(172, 41, 'Lon', '330ml', 'Lon 330ml', 330, 2975, 2380, 49, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(173, 41, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 1216, 973, 33, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(174, 41, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 2782, 2226, 98, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(175, 42, 'Lon', '330ml', 'Lon 330ml', 330, 4167, 3334, 89, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(176, 42, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 2062, 1650, 72, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(177, 42, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 1237, 990, 120, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(178, 43, 'Lon', '330ml', 'Lon 330ml', 330, 2066, 1653, 78, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(179, 43, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 1776, 1421, 70, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(180, 43, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 3925, 3140, 84, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(181, 44, 'Lon', '330ml', 'Lon 330ml', 330, 2816, 2253, 96, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(182, 44, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 4223, 3378, 133, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(183, 44, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 2003, 1602, 134, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(184, 45, 'Lon', '330ml', 'Lon 330ml', 330, 3380, 2704, 91, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(185, 45, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 4803, 3842, 84, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(186, 45, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 3703, 2962, 96, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(187, 46, 'Lon', '330ml', 'Lon 330ml', 330, 1585, 1268, 100, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(188, 46, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 3148, 2518, 112, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(189, 46, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 2676, 2141, 118, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(190, 47, 'Lon', '330ml', 'Lon 330ml', 330, 2845, 2276, 82, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(191, 47, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 2341, 1873, 90, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(192, 47, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 3885, 3108, 176, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(193, 48, 'Lon', '330ml', 'Lon 330ml', 330, 1092, 900, 41, NULL, 1, '2026-04-16 19:58:53', '2026-06-05 23:10:55'),
(194, 48, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 2156, 1725, 64, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(195, 48, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 1536, 1229, 90, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(196, 49, 'Lon', '330ml', 'Lon 330ml', 330, 3649, 2919, 64, NULL, 1, '2026-04-16 19:58:53', '2026-06-05 23:15:44'),
(197, 49, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 3702, 2962, 105, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(198, 49, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 4969, 3975, 168, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(199, 50, 'Lon', '330ml', 'Lon 330ml', 330, 4227, 3382, 38, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(200, 50, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 2738, 2190, 126, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(201, 50, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 3321, 2657, 42, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(202, 51, 'Lon', '330ml', 'Lon 330ml', 330, 2331, 1865, 85, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(203, 51, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 1770, 1416, 120, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(204, 51, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 2662, 2130, 126, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(205, 52, 'Lon', '330ml', 'Lon 330ml', 330, 4765, 3812, 43, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(206, 52, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 4163, 3330, 63, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(207, 52, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 2745, 2196, 120, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(208, 53, 'Lon', '330ml', 'Lon 330ml', 330, 3809, 3047, 74, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(209, 53, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 3289, 2631, 98, NULL, 1, '2026-04-16 19:58:53', '2026-06-22 04:27:34'),
(210, 53, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 4843, 3874, 72, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(211, 54, 'Lon', '330ml', 'Lon 330ml', 330, 3356, 2685, 43, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(212, 54, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 2412, 1930, 52, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(213, 54, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 4572, 3658, 114, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(214, 55, 'Lon', '330ml', 'Lon 330ml', 330, 3833, 3066, 55, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(215, 55, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 1363, 1090, 76, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(216, 55, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 1761, 1409, 184, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(217, 56, 'Lon', '330ml', 'Lon 330ml', 330, 1724, 1379, 31, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(218, 56, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 4646, 3717, 127, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(219, 56, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 4218, 3374, 192, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(220, 57, 'Lon', '330ml', 'Lon 330ml', 330, 1305, 1044, 58, NULL, 1, '2026-04-16 19:58:53', '2026-06-22 04:33:38'),
(221, 57, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 1655, 1324, 31, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(222, 57, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 1942, 1554, 46, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(223, 58, 'Lon', '330ml', 'Lon 330ml', 330, 1623, 1298, 95, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(224, 58, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 4620, 3696, 34, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(225, 58, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 2598, 2078, 124, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(226, 59, 'Lon', '330ml', 'Lon 330ml', 330, 1542, 1234, 68, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(227, 59, 'Hộp chai', '500ml', 'Hộp chai 500ml', 500, 2187, 1750, 127, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(228, 59, 'Hộp carton', '1L', 'Hộp carton 1L', 1000, 4856, 3885, 102, NULL, 1, '2026-04-16 19:58:53', '2026-04-16 19:58:53'),
(230, 62, 'Hộp chai', '330ml', 'Hộp chai 330ml', NULL, NULL, NULL, 50, NULL, 1, '2026-04-22 10:08:12', '2026-04-22 10:08:12'),
(231, 63, 'Hộp chai', '330ml', 'Hộp chai 330ml', NULL, NULL, NULL, 59, NULL, 1, '2026-04-22 18:36:34', '2026-04-22 18:36:34');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `shops`
--

CREATE TABLE `shops` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Shop name - e.g., Giải khát A, Giải khát B',
  `slug` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `image` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `banner` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Shop banner image',
  `rating` decimal(3,2) NOT NULL DEFAULT '5.00' COMMENT 'Average rating',
  `response_rate` decimal(5,2) NOT NULL DEFAULT '100.00' COMMENT 'Chat response rate percentage',
  `total_products` int NOT NULL DEFAULT '0' COMMENT 'Total products in shop',
  `total_followers` int NOT NULL DEFAULT '0' COMMENT 'Total followers',
  `joined_date` timestamp NULL DEFAULT NULL COMMENT 'Date shop joined platform',
  `is_verified` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Is shop verified',
  `status` int UNSIGNED NOT NULL DEFAULT '1' COMMENT '1: Active, 0: Inactive',
  `created_by` int UNSIGNED DEFAULT NULL,
  `updated_by` int UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `shops`
--

INSERT INTO `shops` (`id`, `name`, `slug`, `description`, `address`, `latitude`, `longitude`, `image`, `banner`, `rating`, `response_rate`, `total_products`, `total_followers`, `joined_date`, `is_verified`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Đại Lý Nước Suối Bình Thạnh', 'dai-ly-nuoc-suoi-binh-thanh', 'Chuyên cung cấp nước khoáng, nước tinh khiết chính hãng tại khu vực Bình Thạnh và các quận lân cận. Giao hàng siêu tốc trong 2 giờ.', '128 Điện Biên Phủ, Phường 25, Bình Thạnh, TP. HCM', 10.80180000, 106.71190000, 'shop1.jpg', 'shop_banner1.jpg', 4.80, 95.00, 30, 150, '2026-06-04 09:56:36', 1, 1, NULL, NULL, '2026-06-04 09:56:36', '2026-06-04 09:56:36', NULL),
(2, 'Tổng Kho Đồ Uống Sài Gòn', 'tong-kho-do-uong-sai-gon', 'Phân phối sỉ và lẻ các loại bia, nước ngọt, soda, nước tăng lực nhập khẩu. Đầy đủ quy cách đóng gói dạng lon, chai, thùng.', '450 Song Hành, Quận 2, TP. HCM', 10.79810000, 106.74560000, 'shop2.jpg', 'shop_banner2.jpg', 4.90, 98.00, 31, 320, '2026-06-04 09:56:36', 1, 1, NULL, NULL, '2026-06-04 09:56:36', '2026-06-04 09:56:36', NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `stock_movements`
--

CREATE TABLE `stock_movements` (
  `id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `variant_id` bigint UNSIGNED DEFAULT NULL,
  `type` enum('in','out','adjustment') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` int NOT NULL,
  `note` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_id` bigint UNSIGNED DEFAULT NULL COMMENT 'Đơn hàng liên quan đến movement này',
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `stock_movements`
--

INSERT INTO `stock_movements` (`id`, `product_id`, `variant_id`, `type`, `quantity`, `note`, `order_id`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 18, NULL, 'in', 1, NULL, NULL, 1, '2026-04-24 02:01:21', '2026-04-24 02:01:21'),
(2, 18, NULL, 'out', 10, NULL, NULL, 1, '2026-04-24 02:01:39', '2026-04-24 02:01:39'),
(3, 22, NULL, 'out', -8, NULL, NULL, 1, '2026-04-24 02:03:02', '2026-04-24 02:03:02'),
(4, 22, NULL, 'out', 8, NULL, NULL, 1, '2026-04-24 02:03:13', '2026-04-24 02:03:13'),
(5, 22, NULL, 'out', 8, NULL, NULL, 1, '2026-04-24 02:03:41', '2026-04-24 02:03:41'),
(6, 22, NULL, 'out', -1, NULL, NULL, 1, '2026-04-24 02:04:00', '2026-04-24 02:04:00'),
(7, 22, NULL, 'in', -10, NULL, NULL, 1, '2026-04-24 02:04:26', '2026-04-24 02:04:26'),
(8, 22, NULL, 'out', 4, NULL, NULL, NULL, '2026-04-24 02:09:40', '2026-04-24 02:09:40'),
(9, 22, NULL, 'out', -10, NULL, NULL, NULL, '2026-04-24 02:10:05', '2026-04-24 02:10:05'),
(10, 4, 83, 'out', -1, 'Thanh toán VNPay (Đơn hàng #30)', NULL, NULL, '2026-06-02 18:53:57', '2026-06-02 18:53:57'),
(11, 53, 209, 'out', -1, 'Bán hàng (Đơn hàng #31)', NULL, NULL, '2026-06-02 19:09:09', '2026-06-02 19:09:09'),
(12, 3, 80, 'out', -1, 'Bán hàng (Đơn hàng #32)', NULL, NULL, '2026-06-02 19:42:10', '2026-06-02 19:42:10'),
(13, 3, NULL, 'out', -4, 'Khách hàng tăng số lượng sản phẩm trong đơn hàng #32', 32, 20, '2026-06-03 02:56:17', '2026-06-03 02:56:17'),
(14, 15, 113, 'out', -1, 'Khách hàng thêm sản phẩm vào đơn hàng #32', 32, 20, '2026-06-03 02:56:54', '2026-06-03 02:56:54'),
(15, 4, 83, 'out', -2, 'Bán hàng (Đơn hàng #33)', NULL, 20, '2026-06-04 02:21:40', '2026-06-04 02:21:40'),
(16, 53, NULL, 'out', -1, 'Xác nhận đơn hàng #31', NULL, NULL, '2026-06-05 08:38:57', '2026-06-05 08:38:57'),
(17, 1, NULL, 'out', -2, 'Bán hàng (Đơn hàng #34)', NULL, 2, '2026-06-05 20:55:32', '2026-06-05 20:55:32'),
(18, 1, NULL, 'out', -2, 'Bán hàng (Đơn hàng #35)', NULL, 2, '2026-06-05 21:02:49', '2026-06-05 21:02:49'),
(19, 1, NULL, 'out', -2, 'Bán hàng (Đơn hàng #36)', NULL, 2, '2026-06-05 21:16:14', '2026-06-05 21:16:14'),
(20, 48, 193, 'out', -1, 'Bán hàng (Đơn hàng #37)', NULL, 20, '2026-06-05 23:10:55', '2026-06-05 23:10:55'),
(21, 49, 196, 'out', -1, 'Bán hàng (Đơn hàng #38)', NULL, 20, '2026-06-05 23:15:44', '2026-06-05 23:15:44'),
(22, 1, NULL, 'out', -2, 'Bán hàng (Đơn hàng #39)', NULL, 2, '2026-06-22 04:09:31', '2026-06-22 04:09:31'),
(23, 53, 209, 'out', -1, 'Bán hàng (Đơn hàng #40)', NULL, 20, '2026-06-22 04:27:34', '2026-06-22 04:27:34'),
(24, 57, 220, 'out', -1, 'Thanh toán VNPay (Đơn hàng #41)', NULL, 20, '2026-06-22 04:33:38', '2026-06-22 04:33:38'),
(25, 1, NULL, 'out', -2, 'Bán hàng (Đơn hàng #42)', NULL, 2, '2026-06-22 04:54:20', '2026-06-22 04:54:20'),
(26, 1, NULL, 'out', -2, 'Bán hàng (Đơn hàng #43)', NULL, 2, '2026-06-22 20:07:07', '2026-06-22 20:07:07');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `topic`
--

CREATE TABLE `topic` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int UNSIGNED NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` int UNSIGNED NOT NULL,
  `updated_by` int UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `status` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `topic`
--

INSERT INTO `topic` (`id`, `name`, `slug`, `sort_order`, `description`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`, `status`) VALUES
(1, 'Tin Tức', 'tin-tuc', 1, 'Description for Topic 11', 1, 1, '2024-12-29 02:47:43', '2026-04-20 19:26:31', NULL, 1),
(2, 'Quãng cáo', 'quang-cao', 1, 'Description for Topic 2', 1, NULL, '2024-12-29 02:47:43', NULL, NULL, 1),
(11, 'Vĩnh Hảo', 'vin222', 1, 'ád', 1, 1, '2025-09-05 06:35:33', '2025-09-05 06:35:52', '2025-09-05 06:35:52', 1),
(12, 'Coca-cola vị chanh11', 'coca-cola-vi-chanh11', 1, 'asd', 1, 1, '2025-09-05 06:36:14', '2025-09-05 06:36:34', '2025-09-05 06:36:34', 1),
(13, 'nước ép táo đỏ nguyên chất1', 'nuoc-ep-tao-do-nguyen-chat1', 0, 'ád', 1, 1, '2026-04-22 11:52:28', '2026-04-22 11:52:48', '2026-04-22 11:52:48', 2),
(14, 'khuyến mãi', 'khuyen-mai', 0, 'ad1', 1, 1, '2026-04-22 12:33:57', '2026-04-22 12:34:36', '2026-04-22 12:34:36', 2);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `username` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `fullname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `thumbnail` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `roles` enum('admin','customer') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `membership_level` enum('bronze','gold','diamond') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'bronze',
  `created_by` int UNSIGNED DEFAULT NULL,
  `updated_by` int UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `status` int UNSIGNED NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `fullname`, `gender`, `thumbnail`, `email`, `phone`, `address`, `roles`, `membership_level`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`, `status`) VALUES
(1, 'user1', '123456', 'User 1 uodate 2', 'Female', '20241229111507.jpg', 'user1@example.com', '1234567891', 'Address 1', 'admin', 'bronze', 1, 1, '2024-12-29 02:47:43', '2025-08-14 20:56:31', '2025-08-14 20:56:31', 1),
(2, 'user2', '$2y$10$q8E.MP7nYLz7IhYySChxFeoeBB.4MI8ZsSOzgWeuWv3CYoz36tsyy', 'User 2', 'Male', 'user-2.jpg', 'user2@example.com', '1234567892', 'Address 2', 'admin', 'bronze', 1, NULL, '2024-12-29 02:47:43', NULL, NULL, 1),
(3, 'user3', '$2y$10$pskua5eRZXtkE3lfLuaLXu1wkkj16eMcN04AO8bvL1V08AzhPSByC', 'User 3', 'Female', 'user-3.jpg', 'user3@example.com', '1234567893', 'Address 3', 'customer', 'bronze', 1, NULL, '2024-12-29 02:47:43', '2025-08-14 20:56:36', '2025-08-14 20:56:36', 1),
(4, 'user4', '$2y$10$uG/f57XXffkadUQDgY4vnOca5r7sinmm/V8/.EgwNg41rW/N8h676', 'User 4', 'Male', 'user-4.jpg', 'user4@example.com', '1234567894', 'Address 4', 'admin', 'bronze', 1, NULL, '2024-12-29 02:47:43', NULL, NULL, 1),
(5, 'user5', '$2y$10$qX2O/3AL/TUK4fGbXVHI1OiMhnBPVLwtlY62SQGyLG2amVubwC6iO', 'User 5', 'Female', 'user-5.jpg', 'user5@example.com', '1234567895', 'Address 5', 'customer', 'bronze', 1, NULL, '2024-12-29 02:47:43', NULL, NULL, 1),
(6, 'user6', '$2y$10$sqvDHU/foazgkaqI4EI/HOe8.iLXqPpYXmk.g9ughODhimTZkOEvG', 'User 6', 'Male', 'user-6.jpg', 'user6@example.com', '1234567896', 'Address 6', 'admin', 'bronze', 1, NULL, '2024-12-29 02:47:43', NULL, NULL, 1),
(7, 'user7', '$2y$10$4MRQUD1gvk7wWkVK.V4SYek2x8yC4iMXgdEX3f2Xfgf7Wzm39bEMO', 'User 7', 'Female', 'user-7.jpg', 'user7@example.com', '1234567897', 'Address 7', 'customer', 'bronze', 1, NULL, '2024-12-29 02:47:43', NULL, NULL, 1),
(8, 'user8', '$2y$10$6MVSrKI46QQmywiysd/7yOBfa7OViFh7D8rOgorzVAL/CjaWtCnB6', 'User 8', 'Male', 'user-8.jpg', 'user8@example.com', '1234567898', 'Address 8', 'admin', 'bronze', 1, NULL, '2024-12-29 02:47:43', NULL, NULL, 1),
(9, 'user9', '$2y$10$NY/iXstBrFv2ltYydtSdYeubP2HpxXxwlADPwEq27VZpkSBAcDC7G', 'User 9', 'Female', 'user-9.jpg', 'user9@example.com', '1234567899', 'Address 9', 'customer', 'bronze', 1, NULL, '2024-12-29 02:47:43', NULL, NULL, 1),
(10, 'user10', '$2y$10$YQOvLXXIMDRmzy9KbC6.Cu3qo6vC7aNtSmFvoGtqethwu8mpDYJh2', 'User 10', 'Male', 'user-10.jpg', 'user10@example.com', '12345678910', 'Address 10', 'admin', 'bronze', 1, NULL, '2024-12-29 02:47:43', NULL, NULL, 1),
(11, 'userlogin', '$2y$10$JNeewSDD.GjHOnwbuaPdrel2vVJG29xMrxxcQgIE7sfRYEBvW7WOe', 'userlogin', '1', '20250107123324.png', 'nguyenvoanhkiet2@gmail.com', '111111111111', 'Default Address', 'admin', 'bronze', 1, NULL, '2025-01-07 05:33:24', '2025-08-14 20:56:27', '2025-08-14 20:56:27', 2),
(12, 'sitelogin', '$2y$10$Xu9aCL9YUMxcNEmDIVvgHOCge6Ha6Dy610HtBc3x.j8BOwcrmpMlm', '1e2', '1', '20250107125937.png', '2me@gmail.com', '111', 'Default Address', 'customer', 'bronze', 1, NULL, '2025-01-07 05:59:37', '2025-08-14 20:56:22', '2025-08-14 20:56:22', 1),
(13, 'dangky', '$2y$10$1qcgSs2Pt/Wzki6VUZ1T.O0561PpRfSn12fk83uc1RzEwjyzwdNNS', NULL, NULL, NULL, 'uqn79628231@omeie.com', NULL, NULL, NULL, 'bronze', NULL, NULL, '2025-01-07 06:15:08', '2025-09-05 06:22:38', '2025-09-05 06:22:38', 1),
(14, 'customer', '$2y$10$2nyB63yDpnqTtaRe7wEKaOeGWkTRTkMo1kJ/zHSbVbeXwt6e.kS22', 'custom1', 'Male', NULL, 'cus@gmail.com', '0388722197', 'asd', 'customer', 'bronze', NULL, 1, '2025-01-13 00:58:09', '2026-06-05 09:26:57', NULL, 1),
(15, 'user23', '$2y$10$7m5C8lDJi3VTSvD3IdoI/OPJE0ZyYDUKp.DFf4dRiw4xpmCBMGT/C', NULL, NULL, NULL, 'tuyet@gmail.com', NULL, NULL, NULL, 'bronze', NULL, 1, '2025-08-14 10:03:10', '2026-04-20 21:19:35', NULL, 1),
(16, 'user234', '$2y$10$oDhEmlUNEJ25HhvBx1s0l.hBPmXKLF7uxYtRXYQjsdvVCUBJrFC6u', 'lan', '1', '20250905132318.jpg', 'lan111@gmail.com', '01010101111', 'Default Address', 'customer', 'bronze', 1, 1, '2025-09-05 06:23:18', '2025-09-05 06:26:54', '2025-09-05 06:26:54', 1),
(18, 'as', '$2y$10$TMbvFxesRj/MAfn3TD0ym.jXUnBIKgma5QjqY4/zVaBUFl26jAGVK', 'lan', 'Male', '20260422183812.jpg', 'as@gmail.com', '12345678', 'phường 12', 'customer', 'bronze', NULL, 1, '2026-04-21 20:47:04', '2026-04-22 11:38:12', NULL, 1),
(19, 'as12', '$2y$10$HhepviNjsw05O2d6wpb2wubp7a1JVr6kJ/GCq.HhWjIj7yIB/.MMq', 'Handmade', 'Male', 'default-user.png', 'as1@gmail.com', '12345678', 'asd', 'customer', 'bronze', 1, 1, '2026-04-22 10:52:07', '2026-04-22 11:36:52', '2026-04-22 11:36:52', 1),
(20, 'thumovit', '$2y$10$7Jye/Lwp9GkXaSFLSG1.TebIxiLHVZRD0VjfaEwTcqmQeQ2Ko1QnG', 'Tuyết Lan Nguyễn Thị', 'Male', NULL, 'tuyetlannguyenthi.work@gmail.com', '0388722199', '22', 'customer', 'bronze', NULL, 20, '2026-05-14 19:25:52', '2026-06-25 03:29:31', NULL, 1),
(21, 'asd', '$2y$10$qu4P.HhLB8kN72UkpA3xXOhaJlEXGxhRIgzJlbKDTez801o1E5biO', NULL, NULL, NULL, 'hailycontactwork@gmail.com', NULL, NULL, 'customer', 'bronze', 0, NULL, '2026-06-22 17:17:23', '2026-06-22 17:17:23', NULL, 1),
(22, 'admin', '$2y$10$QMVze4wEYPvbscuDJtmFUOPMK6BZLhm8uAh7iXSs8NuqsP7Xz19bq', 'admin01', 'Male', NULL, 'nguyenvantuyen12102006666@gmail.com', '0388722198', 'p4', 'admin', 'bronze', NULL, 20, '2026-06-25 03:27:40', '2026-06-25 03:28:52', NULL, 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `vouchers`
--

CREATE TABLE `vouchers` (
  `id` bigint UNSIGNED NOT NULL,
  `code` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('fixed','percent','free_shipping','gift') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'fixed',
  `value` decimal(12,2) NOT NULL DEFAULT '0.00',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `minimum_order_amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `max_quantity` int UNSIGNED NOT NULL DEFAULT '1',
  `remaining_quantity` int UNSIGNED NOT NULL DEFAULT '1',
  `per_user_limit` int UNSIGNED NOT NULL DEFAULT '1',
  `target_category_id` bigint UNSIGNED DEFAULT NULL,
  `target_customer_type` enum('all','new_customer','resurrect','vip') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'all',
  `gift_product_id` bigint UNSIGNED DEFAULT NULL,
  `status` enum('inactive','active') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `expires_at` datetime DEFAULT NULL,
  `created_by` int UNSIGNED DEFAULT NULL,
  `updated_by` int UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `vouchers`
--

INSERT INTO `vouchers` (`id`, `code`, `type`, `value`, `description`, `minimum_order_amount`, `max_quantity`, `remaining_quantity`, `per_user_limit`, `target_category_id`, `target_customer_type`, `gift_product_id`, `status`, `expires_at`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'freeship50%FS', 'percent', 50.00, '“Nhanh tay đặt hàng, ưu đãi vận chuyển giảm 50% đang chờ bạn!”', 0.00, 1, 10, 3, NULL, 'all', NULL, 'inactive', '2026-04-18 12:54:00', NULL, NULL, '2026-04-16 22:54:38', '2026-04-16 22:55:14');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `voucher_redemptions`
--

CREATE TABLE `voucher_redemptions` (
  `id` bigint UNSIGNED NOT NULL,
  `voucher_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED DEFAULT NULL,
  `discount_amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `shipping_discount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `gift_product_id` bigint UNSIGNED DEFAULT NULL,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `voucher_user`
--

CREATE TABLE `voucher_user` (
  `id` bigint UNSIGNED NOT NULL,
  `voucher_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `saved_by` int UNSIGNED DEFAULT NULL,
  `saved_at` datetime DEFAULT NULL,
  `used_count` int UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `banner`
--
ALTER TABLE `banner`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `chat_histories`
--
ALTER TABLE `chat_histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `chat_histories_user_id_index` (`user_id`),
  ADD KEY `chat_histories_session_id_index` (`session_id`);

--
-- Chỉ mục cho bảng `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Chỉ mục cho bảng `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `order`
--
ALTER TABLE `order`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_voucher_id_foreign` (`voucher_id`),
  ADD KEY `order_gift_product_id_foreign` (`gift_product_id`);

--
-- Chỉ mục cho bảng `orderdetail`
--
ALTER TABLE `orderdetail`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `order_histories`
--
ALTER TABLE `order_histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_histories_order_id_foreign` (`order_id`);

--
-- Chỉ mục cho bảng `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`email`);

--
-- Chỉ mục cho bảng `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Chỉ mục cho bảng `post`
--
ALTER TABLE `post`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `product_favorites`
--
ALTER TABLE `product_favorites`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_favorites_product_id_user_id_unique` (`product_id`,`user_id`),
  ADD KEY `product_favorites_product_id_index` (`product_id`),
  ADD KEY `product_favorites_user_id_index` (`user_id`);

--
-- Chỉ mục cho bảng `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_images_product_id_index` (`product_id`);

--
-- Chỉ mục cho bảng `product_reviews`
--
ALTER TABLE `product_reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_reviews_product_id_index` (`product_id`);

--
-- Chỉ mục cho bảng `product_variants`
--
ALTER TABLE `product_variants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_variants_product_id_name_unique` (`product_id`,`name`),
  ADD KEY `product_variants_product_id_index` (`product_id`),
  ADD KEY `product_variants_capacity_ml_index` (`capacity_ml`);

--
-- Chỉ mục cho bảng `shops`
--
ALTER TABLE `shops`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stock_movements_product_id_foreign` (`product_id`),
  ADD KEY `stock_movements_variant_id_foreign` (`variant_id`),
  ADD KEY `stock_movements_created_by_foreign` (`created_by`),
  ADD KEY `stock_movements_order_id_foreign` (`order_id`);

--
-- Chỉ mục cho bảng `topic`
--
ALTER TABLE `topic`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `vouchers`
--
ALTER TABLE `vouchers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vouchers_code_unique` (`code`);

--
-- Chỉ mục cho bảng `voucher_redemptions`
--
ALTER TABLE `voucher_redemptions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `voucher_redemptions_voucher_id_foreign` (`voucher_id`),
  ADD KEY `voucher_redemptions_user_id_foreign` (`user_id`),
  ADD KEY `voucher_redemptions_order_id_foreign` (`order_id`);

--
-- Chỉ mục cho bảng `voucher_user`
--
ALTER TABLE `voucher_user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `voucher_user_voucher_id_user_id_unique` (`voucher_id`,`user_id`),
  ADD KEY `voucher_user_user_id_foreign` (`user_id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `banner`
--
ALTER TABLE `banner`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT cho bảng `brands`
--
ALTER TABLE `brands`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT cho bảng `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT cho bảng `chat_histories`
--
ALTER TABLE `chat_histories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT cho bảng `contact`
--
ALTER TABLE `contact`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `menu`
--
ALTER TABLE `menu`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT cho bảng `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT cho bảng `order`
--
ALTER TABLE `order`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT cho bảng `orderdetail`
--
ALTER TABLE `orderdetail`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT cho bảng `order_histories`
--
ALTER TABLE `order_histories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT cho bảng `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `post`
--
ALTER TABLE `post`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT cho bảng `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT cho bảng `product_favorites`
--
ALTER TABLE `product_favorites`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=80;

--
-- AUTO_INCREMENT cho bảng `product_reviews`
--
ALTER TABLE `product_reviews`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT cho bảng `product_variants`
--
ALTER TABLE `product_variants`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=232;

--
-- AUTO_INCREMENT cho bảng `shops`
--
ALTER TABLE `shops`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `stock_movements`
--
ALTER TABLE `stock_movements`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT cho bảng `topic`
--
ALTER TABLE `topic`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT cho bảng `vouchers`
--
ALTER TABLE `vouchers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `voucher_redemptions`
--
ALTER TABLE `voucher_redemptions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `voucher_user`
--
ALTER TABLE `voucher_user`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Ràng buộc đối với các bảng kết xuất
--

--
-- Ràng buộc cho bảng `order`
--
ALTER TABLE `order`
  ADD CONSTRAINT `order_gift_product_id_foreign` FOREIGN KEY (`gift_product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `order_voucher_id_foreign` FOREIGN KEY (`voucher_id`) REFERENCES `vouchers` (`id`) ON DELETE SET NULL;

--
-- Ràng buộc cho bảng `order_histories`
--
ALTER TABLE `order_histories`
  ADD CONSTRAINT `order_histories_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `order` (`id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD CONSTRAINT `stock_movements_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `stock_movements_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `order` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `stock_movements_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `stock_movements_variant_id_foreign` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE SET NULL;

--
-- Ràng buộc cho bảng `voucher_redemptions`
--
ALTER TABLE `voucher_redemptions`
  ADD CONSTRAINT `voucher_redemptions_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `order` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `voucher_redemptions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `voucher_redemptions_voucher_id_foreign` FOREIGN KEY (`voucher_id`) REFERENCES `vouchers` (`id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `voucher_user`
--
ALTER TABLE `voucher_user`
  ADD CONSTRAINT `voucher_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `voucher_user_voucher_id_foreign` FOREIGN KEY (`voucher_id`) REFERENCES `vouchers` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
