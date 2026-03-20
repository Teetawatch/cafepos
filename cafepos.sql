-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.4.3 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for cafepos
CREATE DATABASE IF NOT EXISTS `cafepos` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `cafepos`;

-- Dumping structure for table cafepos.categories
CREATE TABLE IF NOT EXISTS `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `sort_order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table cafepos.categories: ~5 rows (approximately)
INSERT INTO `categories` (`id`, `name`, `description`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
	(1, 'กาแฟร้อน', NULL, 1, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(2, 'กาแฟเย็น', NULL, 2, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(3, 'ปั่น', NULL, 3, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(4, 'ชา', NULL, 4, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(5, 'เบเกอรี่', NULL, 5, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05');

-- Dumping structure for table cafepos.delivery_locations
CREATE TABLE IF NOT EXISTS `delivery_locations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `fee_per_cup` decimal(10,2) NOT NULL DEFAULT '0.00',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table cafepos.delivery_locations: ~3 rows (approximately)
INSERT INTO `delivery_locations` (`id`, `name`, `address`, `fee_per_cup`, `is_active`, `created_at`, `updated_at`) VALUES
	(1, 'อาคาร A', 'อาคาร A ชั้น 1', 5.00, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(2, 'อาคาร B', 'อาคาร B ชั้น 2', 8.00, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(3, 'หอพัก C', 'หอพัก C ล็อบบี้', 10.00, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05');

-- Dumping structure for table cafepos.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table cafepos.failed_jobs: ~0 rows (approximately)

-- Dumping structure for table cafepos.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table cafepos.migrations: ~0 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '2014_10_12_000000_create_users_table', 1),
	(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
	(3, '2019_08_19_000000_create_failed_jobs_table', 1),
	(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
	(5, '2024_01_01_000001_create_shop_settings_table', 1),
	(6, '2024_01_01_000002_create_categories_table', 1),
	(7, '2024_01_01_000003_create_products_table', 1),
	(8, '2024_01_01_000004_create_product_options_table', 1),
	(9, '2024_01_01_000005_create_delivery_locations_table', 1),
	(10, '2024_01_01_000006_create_orders_table', 1),
	(11, '2024_01_01_000007_create_order_items_table', 1),
	(12, '2024_01_01_000008_create_order_item_options_table', 1),
	(13, '2024_01_01_000009_create_payments_table', 1),
	(14, '2024_01_01_000010_create_stock_logs_table', 1);

-- Dumping structure for table cafepos.orders
CREATE TABLE IF NOT EXISTS `orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `delivery_method` enum('pickup','delivery') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pickup',
  `delivery_location_id` bigint unsigned DEFAULT NULL,
  `delivery_fee` decimal(10,2) NOT NULL DEFAULT '0.00',
  `subtotal` decimal(10,2) NOT NULL DEFAULT '0.00',
  `total_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `status` enum('pending_payment','confirmed','preparing','ready','completed','expired','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending_payment',
  `expires_at` timestamp NULL DEFAULT NULL,
  `customer_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `customer_phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `ref` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_order_number_unique` (`order_number`),
  KEY `orders_delivery_location_id_foreign` (`delivery_location_id`),
  CONSTRAINT `orders_delivery_location_id_foreign` FOREIGN KEY (`delivery_location_id`) REFERENCES `delivery_locations` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table cafepos.orders: ~1 rows (approximately)
INSERT INTO `orders` (`id`, `order_number`, `delivery_method`, `delivery_location_id`, `delivery_fee`, `subtotal`, `total_amount`, `status`, `expires_at`, `customer_name`, `customer_phone`, `note`, `ref`, `created_at`, `updated_at`) VALUES
	(1, 'CF2603200001', 'pickup', NULL, 0.00, 105.00, 105.00, 'completed', '2026-03-19 21:49:46', 'ธีร์ธวัช', '0626126006', 'ไปรับช่วงเที่ยง', NULL, '2026-03-19 21:44:46', '2026-03-19 21:46:46');

-- Dumping structure for table cafepos.order_items
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `product_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `product_price` decimal(10,2) NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `sweetness_level` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '100%',
  `additional_shot` tinyint(1) NOT NULL DEFAULT '0',
  `additional_shot_price` decimal(10,2) NOT NULL DEFAULT '0.00',
  `item_total` decimal(10,2) NOT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  KEY `order_items_product_id_foreign` (`product_id`),
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table cafepos.order_items: ~1 rows (approximately)
INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `product_price`, `quantity`, `sweetness_level`, `additional_shot`, `additional_shot_price`, `item_total`, `note`, `created_at`, `updated_at`) VALUES
	(1, 1, 5, 'มอคค่าร้อน', 70.00, 1, '100%', 0, 0.00, 105.00, '', '2026-03-19 21:44:46', '2026-03-19 21:44:46');

-- Dumping structure for table cafepos.order_item_options
CREATE TABLE IF NOT EXISTS `order_item_options` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_item_id` bigint unsigned NOT NULL,
  `product_option_id` bigint unsigned NOT NULL,
  `option_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `additional_price` decimal(10,2) NOT NULL DEFAULT '0.00',
  PRIMARY KEY (`id`),
  KEY `order_item_options_order_item_id_foreign` (`order_item_id`),
  KEY `order_item_options_product_option_id_foreign` (`product_option_id`),
  CONSTRAINT `order_item_options_order_item_id_foreign` FOREIGN KEY (`order_item_id`) REFERENCES `order_items` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_item_options_product_option_id_foreign` FOREIGN KEY (`product_option_id`) REFERENCES `product_options` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table cafepos.order_item_options: ~2 rows (approximately)
INSERT INTO `order_item_options` (`id`, `order_item_id`, `product_option_id`, `option_name`, `additional_price`) VALUES
	(1, 1, 9, 'วิปครีม', 15.00),
	(2, 1, 10, 'นมโอ๊ต', 20.00);

-- Dumping structure for table cafepos.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table cafepos.password_reset_tokens: ~0 rows (approximately)

-- Dumping structure for table cafepos.payments
CREATE TABLE IF NOT EXISTS `payments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` enum('promptpay','cash') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'promptpay',
  `status` enum('pending','verified','failed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `verified_at` timestamp NULL DEFAULT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payments_order_id_foreign` (`order_id`),
  CONSTRAINT `payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table cafepos.payments: ~1 rows (approximately)
INSERT INTO `payments` (`id`, `order_id`, `amount`, `payment_method`, `status`, `verified_at`, `note`, `created_at`, `updated_at`) VALUES
	(1, 1, 105.00, 'promptpay', 'verified', '2026-03-19 21:45:41', '', '2026-03-19 21:44:46', '2026-03-19 21:45:41');

-- Dumping structure for table cafepos.personal_access_tokens
CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table cafepos.personal_access_tokens: ~0 rows (approximately)

-- Dumping structure for table cafepos.products
CREATE TABLE IF NOT EXISTS `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stock_total` int NOT NULL DEFAULT '0',
  `stock_reserved` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `products_category_id_foreign` (`category_id`),
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table cafepos.products: ~19 rows (approximately)
INSERT INTO `products` (`id`, `category_id`, `name`, `description`, `price`, `image`, `stock_total`, `stock_reserved`, `is_active`, `created_at`, `updated_at`) VALUES
	(1, 1, 'เอสเปรสโซ', 'กาแฟเอสเปรสโซเข้มข้น', 50.00, NULL, 100, 0, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(2, 1, 'อเมริกาโน่ร้อน', 'เอสเปรสโซเติมน้ำร้อน', 55.00, NULL, 100, 0, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(3, 1, 'คาปูชิโน่', 'เอสเปรสโซ นม ฟองนมนุ่ม', 65.00, NULL, 80, 0, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(4, 1, 'ลาเต้ร้อน', 'เอสเปรสโซเติมนมร้อน', 65.00, NULL, 80, 0, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(5, 1, 'มอคค่าร้อน', 'เอสเปรสโซ ช็อกโกแลต นม', 70.00, NULL, 69, 0, 1, '2026-03-19 21:26:05', '2026-03-19 21:45:41'),
	(6, 2, 'อเมริกาโน่เย็น', 'เอสเปรสโซเติมน้ำเย็น', 60.00, NULL, 100, 0, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(7, 2, 'ลาเต้เย็น', 'เอสเปรสโซเติมนมเย็น', 70.00, NULL, 90, 0, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(8, 2, 'มอคค่าเย็น', 'เอสเปรสโซ ช็อกโกแลต นมเย็น', 75.00, NULL, 80, 0, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(9, 2, 'คาราเมลมัคคิอาโต้', 'เอสเปรสโซ คาราเมล นม', 80.00, NULL, 70, 0, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(10, 2, 'ดัตช์คอฟฟี่', 'กาแฟสกัดเย็นพรีเมียม', 90.00, NULL, 50, 0, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(11, 3, 'ฟราปปูชิโน่', 'กาแฟปั่นเนื้อละเอียด', 85.00, NULL, 60, 0, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(12, 3, 'ช็อกโกแลตปั่น', 'ช็อกโกแลตปั่นหอมเข้มข้น', 80.00, NULL, 60, 0, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(13, 3, 'ชาเขียวปั่น', 'ชาเขียวมัทฉะปั่น', 80.00, NULL, 60, 0, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(14, 4, 'ชาเขียวร้อน', 'ชาเขียวมัทฉะร้อน', 55.00, NULL, 80, 0, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(15, 4, 'ชาไทยเย็น', 'ชาไทยใส่นมเย็น', 55.00, NULL, 80, 0, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(16, 4, 'ชามะนาว', 'ชาเลมอนสดชื่น', 50.00, NULL, 80, 0, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(17, 5, 'ครัวซองต์', 'ครัวซองต์เนยฝรั่งเศส', 65.00, NULL, 30, 0, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(18, 5, 'บราวนี่', 'บราวนี่ช็อกโกแลตเข้มข้น', 55.00, NULL, 30, 0, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(19, 5, 'คุกกี้', 'คุกกี้ช็อกชิพโฮมเมด', 40.00, NULL, 40, 0, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05');

-- Dumping structure for table cafepos.product_options
CREATE TABLE IF NOT EXISTS `product_options` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `additional_price` decimal(10,2) NOT NULL DEFAULT '0.00',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_options_product_id_foreign` (`product_id`),
  CONSTRAINT `product_options_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table cafepos.product_options: ~26 rows (approximately)
INSERT INTO `product_options` (`id`, `product_id`, `name`, `additional_price`, `is_active`, `created_at`, `updated_at`) VALUES
	(1, 1, 'วิปครีม', 15.00, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(2, 1, 'นมโอ๊ต', 20.00, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(3, 2, 'วิปครีม', 15.00, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(4, 2, 'นมโอ๊ต', 20.00, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(5, 3, 'วิปครีม', 15.00, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(6, 3, 'นมโอ๊ต', 20.00, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(7, 4, 'วิปครีม', 15.00, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(8, 4, 'นมโอ๊ต', 20.00, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(9, 5, 'วิปครีม', 15.00, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(10, 5, 'นมโอ๊ต', 20.00, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(11, 6, 'วิปครีม', 15.00, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(12, 6, 'นมโอ๊ต', 20.00, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(13, 7, 'วิปครีม', 15.00, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(14, 7, 'นมโอ๊ต', 20.00, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(15, 8, 'วิปครีม', 15.00, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(16, 8, 'นมโอ๊ต', 20.00, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(17, 9, 'วิปครีม', 15.00, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(18, 9, 'นมโอ๊ต', 20.00, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(19, 10, 'วิปครีม', 15.00, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(20, 10, 'นมโอ๊ต', 20.00, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(21, 11, 'วิปครีม', 15.00, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(22, 11, 'นมโอ๊ต', 20.00, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(23, 12, 'วิปครีม', 15.00, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(24, 12, 'นมโอ๊ต', 20.00, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(25, 13, 'วิปครีม', 15.00, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(26, 13, 'นมโอ๊ต', 20.00, 1, '2026-03-19 21:26:05', '2026-03-19 21:26:05');

-- Dumping structure for table cafepos.shop_settings
CREATE TABLE IF NOT EXISTS `shop_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `shop_settings_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table cafepos.shop_settings: ~6 rows (approximately)
INSERT INTO `shop_settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES
	(1, 'shop_name', 'Coffee Shop', '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(2, 'is_open', '1', '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(3, 'promptpay_number', '0626126006', '2026-03-19 21:26:05', '2026-03-19 21:32:54'),
	(4, 'fee_per_cup', '5', '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(5, 'free_delivery_cups', '10', '2026-03-19 21:26:05', '2026-03-19 21:26:05'),
	(6, 'additional_shot_price', '10', '2026-03-19 21:26:05', '2026-03-19 21:26:05');

-- Dumping structure for table cafepos.stock_logs
CREATE TABLE IF NOT EXISTS `stock_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `type` enum('reserve','release','deduct','adjust') COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` int NOT NULL,
  `order_id` bigint unsigned DEFAULT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `stock_logs_product_id_foreign` (`product_id`),
  KEY `stock_logs_order_id_foreign` (`order_id`),
  CONSTRAINT `stock_logs_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL,
  CONSTRAINT `stock_logs_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table cafepos.stock_logs: ~2 rows (approximately)
INSERT INTO `stock_logs` (`id`, `product_id`, `type`, `quantity`, `order_id`, `note`, `created_at`) VALUES
	(1, 5, 'reserve', 1, 1, 'จอง stock', '2026-03-19 21:44:46'),
	(2, 5, 'deduct', 1, 1, 'ตัด stock (ชำระเงินสำเร็จ)', '2026-03-19 21:45:41');

-- Dumping structure for table cafepos.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table cafepos.users: ~0 rows (approximately)
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 'Admin', 'admin@coffee.com', NULL, '$2y$12$ZQfCKTVjzbnNDF/h57tCO.Wd35j2e8xqVTTFzT8hbu.73zBpI6DCS', NULL, '2026-03-19 21:26:05', '2026-03-19 21:26:05');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
