-- ============================================================================
-- ShopEase Online Store — Database Schema & Seed Data (MySQL / MariaDB)
-- Database: db_shopease
-- Generated: 2026-12-11 04:02:18
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `db_shopease` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db_shopease`;

SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for `users`
-- ----------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'customer',
  `phone` varchar(30) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `role` (`role`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed data for `users`
INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `phone`, `is_active`, `created_at`, `updated_at`) VALUES ('1', 'Administrator ShopEase', 'admin@shopease.test', '$2y$12$zk14aCMwKlhCBlwd3IdU8uAq9XqPlOWJBvV6NFMvT1kq1oTC4ckMC', 'admin', '0811-0000-0001', '1', '2026-12-10 01:39:50', '2026-12-10 01:39:50');
INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `phone`, `is_active`, `created_at`, `updated_at`) VALUES ('2', 'Rina Operator Toko', 'operator@shopease.test', '$2y$12$HYQ1of33hu1BDhLI7hoXXu8EKQ1NrvJrqBfGNTb90aCu1RjXlkb4i', 'operator', '0811-0000-0002', '1', '2026-12-10 01:39:50', '2026-12-10 01:39:50');
INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `phone`, `is_active`, `created_at`, `updated_at`) VALUES ('3', 'Budi Santoso', 'budi@shopease.test', '$2y$12$nhejFlyYGv7SnAjBYzoit.wNJf0y73U2XOXiLT4LSduMjMIhWHTJa', 'customer', '0812-3456-7801', '1', '2026-12-10 01:39:50', '2026-12-10 01:39:50');
INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `phone`, `is_active`, `created_at`, `updated_at`) VALUES ('4', 'Siti Aminah', 'siti@shopease.test', '$2y$12$5QA13qHCzVetWabI89/eJO/ZMZWADUEywmZ9jgDOaVtwEwdHdOybu', 'customer', '0813-9876-5402', '0', '2026-12-10 01:39:50', '2026-12-11 09:25:34');

-- ----------------------------
-- Table structure for `categories`
-- ----------------------------
DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `slug` varchar(140) NOT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed data for `categories`
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('1', 'Elektronik', 'elektronik', 'Perangkat elektronik harian, audio, dan kebutuhan kerja modern.', '1', '2026-12-10 01:39:50', '2026-12-10 01:39:50');
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('2', 'Fashion Pria', 'fashion-pria', 'Pakaian kasual, kemeja, jaket, dan sepatu pria pilihan.', '1', '2026-12-10 01:39:50', '2026-12-10 01:39:50');
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('3', 'Fashion Wanita', 'fashion-wanita', 'Koleksi busana, tas, dan aksesoris elegan untuk wanita.', '1', '2026-12-10 01:39:50', '2026-12-10 01:39:50');
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('4', 'Perlengkapan Rumah', 'perlengkapan-rumah', 'Dekorasi, peralatan dapur, dan perlengkapan rumah tangga minimalis.', '1', '2026-12-10 01:39:50', '2026-12-10 01:39:50');
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('5', 'Aksesoris & Gadget', 'aksesoris-gadget', 'Charger cepat, casing, stand laptop, dan perlengkapan gadget.', '1', '2026-12-10 01:39:50', '2026-12-10 01:39:50');

-- ----------------------------
-- Table structure for `products`
-- ----------------------------
DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` int(11) unsigned NOT NULL,
  `name` varchar(180) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `stock` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `category_id` (`category_id`),
  KEY `status` (`status`),
  KEY `name` (`name`),
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed data for `products`
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `status`, `created_at`, `updated_at`) VALUES ('1', '1', 'Headphone Bluetooth Studio Pro', 'headphone-bluetooth-studio-pro', 'Headphone nirkabel dengan Active Noise Cancellation, daya tahan baterai hingga 40 jam, bantalan telinga empuk, dan koneksi Bluetooth 5.3 yang stabil untuk kerja maupun hiburan.', '649000.00', '18', 'seed_headphone.png', 'active', '2026-12-10 01:39:50', '2026-12-10 01:39:50');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `status`, `created_at`, `updated_at`) VALUES ('2', '1', 'Keyboard Mekanikal Compact 75%', 'keyboard-mekanikal-compact-75', 'Keyboard mekanikal layout 75% dengan switch tactile senyap, keycaps PBT double-shot, serta koneksi dual-mode USB-C dan Bluetooth.', '525000.00', '14', 'seed_keyboard.png', 'active', '2026-12-10 01:39:50', '2026-12-10 01:39:50');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `status`, `created_at`, `updated_at`) VALUES ('3', '1', 'Smartwatch FitTrack AMOLED', 'smartwatch-fittrack-amoled', 'Jam tangan pintar layar AMOLED 1.43 inci, pemantau detak jantung, pelacakan olahraga 100+ mode, tahan air 5ATM, dan baterai hingga 10 hari.', '789000.00', '10', 'seed_smartwatch.png', 'active', '2026-12-10 01:39:50', '2026-12-10 01:39:50');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `status`, `created_at`, `updated_at`) VALUES ('4', '2', 'Kemeja Linen Kasual Navy', 'kemeja-linen-kasual-navy', 'Kemeja pria berbahan katun linen adem dan ringan, potongan regular fit modern, cocok untuk aktivitas kantor maupun santai akhir pekan.', '185000.00', '25', 'seed_kemeja.png', 'active', '2026-12-10 01:39:50', '2026-12-10 01:39:50');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `status`, `created_at`, `updated_at`) VALUES ('5', '2', 'Jaket Windbreaker Urban Olive', 'jaket-windbreaker-urban-olive', 'Jaket anti angin berbahan parasut water-repellent dengan furing breathable, saku resleting aman, dan desain minimalis.', '279000.00', '12', 'seed_jaket.png', 'active', '2026-12-10 01:39:50', '2026-12-10 01:39:50');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `status`, `created_at`, `updated_at`) VALUES ('6', '3', 'Tas Tote Kulit Sintetis Elegan', 'tas-tote-kulit-sintetis-elegan', 'Tas tote wanita berkapasitas luas muat laptop 14 inci, dilengkapi kompartemen organizer bagian dalam dan resleting penuh.', '245000.00', '20', 'seed_tote.png', 'active', '2026-12-10 01:39:50', '2026-12-10 01:39:50');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `status`, `created_at`, `updated_at`) VALUES ('7', '3', 'Cardigan Rajut Hangat Krem', 'cardigan-rajut-hangat-krem', 'Cardigan rajut lembut berbahan benang katun premium yang nyaman dipakai seharian tanpa terasa gatal.', '199000.00', '15', 'seed_cardigan.png', 'active', '2026-12-10 01:39:50', '2026-12-11 06:16:11');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `status`, `created_at`, `updated_at`) VALUES ('8', '4', 'Lampu Meja LED Minimalis Touch', 'lampu-meja-led-minimalis-touch', 'Lampu belajar & kerja LED hemat energi dengan 3 tingkat kecerahan, mode warm/cool light, serta lengan fleksibel.', '159000.00', '30', 'seed_lampu.png', 'active', '2026-12-10 01:39:50', '2026-12-10 01:39:50');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `status`, `created_at`, `updated_at`) VALUES ('9', '4', 'Tumbler Stainless Vacuum 600ml', 'tumbler-stainless-vacuum-600ml', 'Botol minum insulasi vakum stainless steel 304 yang menjaga minuman dingin hingga 18 jam dan panas hingga 12 jam, anti bocor.', '135000.00', '39', 'seed_tumbler.png', 'active', '2026-12-10 01:39:50', '2026-12-11 06:16:11');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `status`, `created_at`, `updated_at`) VALUES ('10', '5', 'Charger GaN Fast Charging 65W', 'charger-gan-fast-charging-65w', 'Adaptor pengisi daya cepat teknologi GaN 3-port (2x USB-C PD + 1x USB-A) kompatibel dengan laptop, tablet, dan smartphone.', '229000.00', '22', 'seed_charger.png', 'active', '2026-12-10 01:39:50', '2026-12-10 01:39:50');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `status`, `created_at`, `updated_at`) VALUES ('11', '5', 'Stand Laptop Aluminium Ergonomis', 'stand-laptop-aluminium-ergonomis', 'Dudukan laptop lipat berbahan aluminium alloy kokoh dengan 6 tingkat ketinggian dan bantalan silikon anti selip.', '145000.00', '27', 'seed_stand.png', 'active', '2026-12-10 01:39:50', '2026-12-11 06:16:11');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `status`, `created_at`, `updated_at`) VALUES ('12', '5', 'Power Bank 20000mAh (Edisi Lama - Nonaktif)', 'power-bank-20000mah-edisi-lama', 'Produk contoh berstatus nonaktif untuk memverifikasi aturan bisnis BR-002 dan AC-04 agar tidak muncul di katalog customer.', '175000.00', '5', 'seed_powerbank.png', 'inactive', '2026-12-10 01:39:50', '2026-12-10 01:39:50');

-- ----------------------------
-- Table structure for `carts`
-- ----------------------------
DROP TABLE IF EXISTS `carts`;
CREATE TABLE `carts` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed data for `carts`
INSERT INTO `carts` (`id`, `user_id`, `created_at`, `updated_at`) VALUES ('1', '3', '2026-12-10 21:41:57', '2026-12-10 21:41:57');

-- ----------------------------
-- Table structure for `cart_items`
-- ----------------------------
DROP TABLE IF EXISTS `cart_items`;
CREATE TABLE `cart_items` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `cart_id` int(11) unsigned NOT NULL,
  `product_id` int(11) unsigned NOT NULL,
  `quantity` int(11) unsigned NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cart_id_product_id` (`cart_id`,`product_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `cart_items_cart_id_foreign` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `cart_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Table structure for `addresses`
-- ----------------------------
DROP TABLE IF EXISTS `addresses`;
CREATE TABLE `addresses` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned NOT NULL,
  `recipient_name` varchar(120) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `address` text NOT NULL,
  `city` varchar(100) NOT NULL,
  `province` varchar(100) NOT NULL,
  `postal_code` varchar(20) NOT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `addresses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed data for `addresses`
INSERT INTO `addresses` (`id`, `user_id`, `recipient_name`, `phone`, `address`, `city`, `province`, `postal_code`, `is_default`, `created_at`, `updated_at`) VALUES ('1', '3', 'Budi Santoso', '0812-3456-7801', 'Jl. Merdeka Raya No. 45, Kel. Sukamaju', 'Surabaya', 'Jawa Timur', '60111', '1', '2026-12-10 01:39:50', '2026-12-10 01:39:50');
INSERT INTO `addresses` (`id`, `user_id`, `recipient_name`, `phone`, `address`, `city`, `province`, `postal_code`, `is_default`, `created_at`, `updated_at`) VALUES ('2', '4', 'Siti Aminah', '0813-9876-5402', 'Jl. Diponegoro No. 18, Perum Griya Asri Blok B2', 'Bandung', 'Jawa Barat', '40115', '1', '2026-12-10 01:39:50', '2026-12-10 01:39:50');

-- ----------------------------
-- Table structure for `orders`
-- ----------------------------
DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned NOT NULL,
  `address_id` int(11) unsigned NOT NULL,
  `order_number` varchar(40) NOT NULL,
  `order_date` datetime NOT NULL,
  `shipping_service` varchar(40) NOT NULL DEFAULT 'reguler',
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `shipping_cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `order_status` varchar(30) NOT NULL DEFAULT 'pending_payment',
  `notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_number` (`order_number`),
  KEY `user_id` (`user_id`),
  KEY `address_id` (`address_id`),
  KEY `order_status` (`order_status`),
  KEY `order_date` (`order_date`),
  CONSTRAINT `orders_address_id_foreign` FOREIGN KEY (`address_id`) REFERENCES `addresses` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed data for `orders`
INSERT INTO `orders` (`id`, `user_id`, `address_id`, `order_number`, `order_date`, `shipping_service`, `subtotal`, `shipping_cost`, `total`, `order_status`, `notes`, `created_at`, `updated_at`) VALUES ('1', '3', '1', 'SE-20261101-0001', '2026-12-06 01:39:51', 'reguler', '834000.00', '15000.00', '849000.00', 'completed', 'Tolong dibungkus bubble wrap tebal.', '2026-12-06 01:39:51', '2026-12-10 01:39:50');
INSERT INTO `orders` (`id`, `user_id`, `address_id`, `order_number`, `order_date`, `shipping_service`, `subtotal`, `shipping_cost`, `total`, `order_status`, `notes`, `created_at`, `updated_at`) VALUES ('2', '4', '2', 'SE-20261103-0002', '2026-12-09 01:39:51', 'ekspres', '380000.00', '30000.00', '410000.00', 'waiting_verification', 'Mohon dikirim segera.', '2026-12-09 01:39:51', '2026-12-10 01:39:50');
INSERT INTO `orders` (`id`, `user_id`, `address_id`, `order_number`, `order_date`, `shipping_service`, `subtotal`, `shipping_cost`, `total`, `order_status`, `notes`, `created_at`, `updated_at`) VALUES ('3', '3', '1', 'SE-20261104-0003', '2026-12-10 01:39:50', 'reguler', '458000.00', '15000.00', '473000.00', 'pending_payment', NULL, '2026-12-10 01:39:50', '2026-12-10 01:39:50');
INSERT INTO `orders` (`id`, `user_id`, `address_id`, `order_number`, `order_date`, `shipping_service`, `subtotal`, `shipping_cost`, `total`, `order_status`, `notes`, `created_at`, `updated_at`) VALUES ('4', '3', '1', 'SE-20261211-E54281', '2026-12-11 06:16:11', 'reguler', '479000.00', '15000.00', '494000.00', 'pending_payment', NULL, '2026-12-11 06:16:11', '2026-12-11 06:16:11');

-- ----------------------------
-- Table structure for `order_items`
-- ----------------------------
DROP TABLE IF EXISTS `order_items`;
CREATE TABLE `order_items` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int(11) unsigned NOT NULL,
  `product_id` int(11) unsigned NOT NULL,
  `product_name` varchar(180) NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `quantity` int(11) unsigned NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed data for `order_items`
INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `price`, `quantity`, `subtotal`) VALUES ('1', '1', '1', 'Headphone Bluetooth Studio Pro', '649000.00', '1', '649000.00');
INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `price`, `quantity`, `subtotal`) VALUES ('2', '1', '4', 'Kemeja Linen Kasual Navy', '185000.00', '1', '185000.00');
INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `price`, `quantity`, `subtotal`) VALUES ('3', '2', '6', 'Tas Tote Kulit Sintetis Elegan', '245000.00', '1', '245000.00');
INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `price`, `quantity`, `subtotal`) VALUES ('4', '2', '9', 'Tumbler Stainless Vacuum 600ml', '135000.00', '1', '135000.00');
INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `price`, `quantity`, `subtotal`) VALUES ('5', '3', '10', 'Charger GaN Fast Charging 65W', '229000.00', '2', '458000.00');
INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `price`, `quantity`, `subtotal`) VALUES ('6', '4', '7', 'Cardigan Rajut Hangat Krem', '199000.00', '1', '199000.00');
INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `price`, `quantity`, `subtotal`) VALUES ('7', '4', '9', 'Tumbler Stainless Vacuum 600ml', '135000.00', '1', '135000.00');
INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `price`, `quantity`, `subtotal`) VALUES ('8', '4', '11', 'Stand Laptop Aluminium Ergonomis', '145000.00', '1', '145000.00');

-- ----------------------------
-- Table structure for `payments`
-- ----------------------------
DROP TABLE IF EXISTS `payments`;
CREATE TABLE `payments` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int(11) unsigned NOT NULL,
  `method` varchar(50) NOT NULL DEFAULT 'bank_transfer',
  `amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `proof_file` varchar(255) DEFAULT NULL,
  `payment_status` varchar(30) NOT NULL DEFAULT 'unpaid',
  `rejection_reason` text DEFAULT NULL,
  `verified_by` int(11) unsigned DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_id` (`order_id`),
  KEY `payment_status` (`payment_status`),
  KEY `verified_by` (`verified_by`),
  CONSTRAINT `payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `payments_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed data for `payments`
INSERT INTO `payments` (`id`, `order_id`, `method`, `amount`, `proof_file`, `payment_status`, `rejection_reason`, `verified_by`, `verified_at`, `created_at`, `updated_at`) VALUES ('1', '1', 'Transfer Bank BCA', '849000.00', 'seed_bukti_001.png', 'verified', NULL, '1', '2026-12-07 01:39:51', '2026-12-06 01:39:51', '2026-12-10 01:39:50');
INSERT INTO `payments` (`id`, `order_id`, `method`, `amount`, `proof_file`, `payment_status`, `rejection_reason`, `verified_by`, `verified_at`, `created_at`, `updated_at`) VALUES ('2', '2', 'Transfer Bank Mandiri', '410000.00', 'seed_bukti_002.png', 'submitted', NULL, NULL, NULL, '2026-12-09 01:39:51', '2026-12-10 01:39:50');
INSERT INTO `payments` (`id`, `order_id`, `method`, `amount`, `proof_file`, `payment_status`, `rejection_reason`, `verified_by`, `verified_at`, `created_at`, `updated_at`) VALUES ('3', '3', 'Transfer Bank BCA', '473000.00', NULL, 'unpaid', NULL, NULL, NULL, '2026-12-10 01:39:50', '2026-12-10 01:39:50');
INSERT INTO `payments` (`id`, `order_id`, `method`, `amount`, `proof_file`, `payment_status`, `rejection_reason`, `verified_by`, `verified_at`, `created_at`, `updated_at`) VALUES ('4', '4', 'Transfer Bank Manual', '494000.00', NULL, 'unpaid', NULL, NULL, NULL, '2026-12-11 06:16:11', '2026-12-11 06:16:11');

-- ----------------------------
-- Table structure for `shipments`
-- ----------------------------
DROP TABLE IF EXISTS `shipments`;
CREATE TABLE `shipments` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int(11) unsigned NOT NULL,
  `courier` varchar(80) DEFAULT NULL,
  `tracking_number` varchar(100) DEFAULT NULL,
  `shipment_status` varchar(30) NOT NULL DEFAULT 'pending',
  `shipped_at` datetime DEFAULT NULL,
  `delivered_at` datetime DEFAULT NULL,
  `updated_by` int(11) unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_id` (`order_id`),
  KEY `shipments_updated_by_foreign` (`updated_by`),
  KEY `shipment_status` (`shipment_status`),
  CONSTRAINT `shipments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `shipments_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed data for `shipments`
INSERT INTO `shipments` (`id`, `order_id`, `courier`, `tracking_number`, `shipment_status`, `shipped_at`, `delivered_at`, `updated_by`, `created_at`, `updated_at`) VALUES ('1', '1', 'JNE', 'JNE202611018899', 'delivered', '2026-12-08 01:39:51', '2026-12-09 01:39:51', '2', '2026-12-06 01:39:51', '2026-12-10 01:39:50');
INSERT INTO `shipments` (`id`, `order_id`, `courier`, `tracking_number`, `shipment_status`, `shipped_at`, `delivered_at`, `updated_by`, `created_at`, `updated_at`) VALUES ('2', '2', NULL, NULL, 'pending', NULL, NULL, NULL, '2026-12-09 01:39:51', '2026-12-10 01:39:50');
INSERT INTO `shipments` (`id`, `order_id`, `courier`, `tracking_number`, `shipment_status`, `shipped_at`, `delivered_at`, `updated_by`, `created_at`, `updated_at`) VALUES ('3', '3', NULL, NULL, 'pending', NULL, NULL, NULL, '2026-12-10 01:39:50', '2026-12-10 01:39:50');
INSERT INTO `shipments` (`id`, `order_id`, `courier`, `tracking_number`, `shipment_status`, `shipped_at`, `delivered_at`, `updated_by`, `created_at`, `updated_at`) VALUES ('4', '4', NULL, NULL, 'pending', NULL, NULL, NULL, '2026-12-11 06:16:11', '2026-12-11 06:16:11');

-- ----------------------------
-- Table structure for `order_status_logs`
-- ----------------------------
DROP TABLE IF EXISTS `order_status_logs`;
CREATE TABLE `order_status_logs` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int(11) unsigned NOT NULL,
  `entity_type` varchar(20) NOT NULL,
  `from_status` varchar(30) DEFAULT NULL,
  `to_status` varchar(30) NOT NULL,
  `changed_by` int(11) unsigned DEFAULT NULL,
  `note` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `changed_by` (`changed_by`),
  CONSTRAINT `order_status_logs_changed_by_foreign` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `order_status_logs_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed data for `order_status_logs`
INSERT INTO `order_status_logs` (`id`, `order_id`, `entity_type`, `from_status`, `to_status`, `changed_by`, `note`, `created_at`) VALUES ('1', '1', 'order', NULL, 'pending_payment', '3', 'Pesanan dibuat oleh customer.', '2026-12-06 01:39:51');
INSERT INTO `order_status_logs` (`id`, `order_id`, `entity_type`, `from_status`, `to_status`, `changed_by`, `note`, `created_at`) VALUES ('2', '1', 'payment', 'submitted', 'verified', '1', 'Pembayaran diverifikasi oleh admin.', '2026-12-07 01:39:51');
INSERT INTO `order_status_logs` (`id`, `order_id`, `entity_type`, `from_status`, `to_status`, `changed_by`, `note`, `created_at`) VALUES ('3', '1', 'order', 'processing', 'shipped', '2', 'Dikirim via JNE (Resi: JNE202611018899).', '2026-12-08 01:39:51');
INSERT INTO `order_status_logs` (`id`, `order_id`, `entity_type`, `from_status`, `to_status`, `changed_by`, `note`, `created_at`) VALUES ('4', '1', 'order', 'shipped', 'completed', '3', 'Pesanan telah diterima customer.', '2026-12-09 01:39:51');
INSERT INTO `order_status_logs` (`id`, `order_id`, `entity_type`, `from_status`, `to_status`, `changed_by`, `note`, `created_at`) VALUES ('5', '2', 'order', NULL, 'pending_payment', '4', 'Pesanan dibuat oleh customer.', '2026-12-09 01:39:51');
INSERT INTO `order_status_logs` (`id`, `order_id`, `entity_type`, `from_status`, `to_status`, `changed_by`, `note`, `created_at`) VALUES ('6', '2', 'payment', 'unpaid', 'submitted', '4', 'Customer mengunggah bukti pembayaran.', '2026-12-10 01:39:50');
INSERT INTO `order_status_logs` (`id`, `order_id`, `entity_type`, `from_status`, `to_status`, `changed_by`, `note`, `created_at`) VALUES ('7', '3', 'order', NULL, 'pending_payment', '3', 'Pesanan dibuat oleh customer.', '2026-12-10 01:39:50');
INSERT INTO `order_status_logs` (`id`, `order_id`, `entity_type`, `from_status`, `to_status`, `changed_by`, `note`, `created_at`) VALUES ('8', '4', 'order', NULL, 'pending_payment', '3', 'Pesanan dibuat dari checkout.', '2026-12-11 06:16:11');

-- ----------------------------
-- Table structure for `store_settings`
-- ----------------------------
DROP TABLE IF EXISTS `store_settings`;
CREATE TABLE `store_settings` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(80) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `updated_by` int(11) unsigned DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`),
  KEY `store_settings_updated_by_foreign` (`updated_by`),
  CONSTRAINT `store_settings_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed data for `store_settings`
INSERT INTO `store_settings` (`id`, `setting_key`, `setting_value`, `updated_by`, `updated_at`) VALUES ('1', 'store_name', 'ShopEase', '1', '2026-12-11 10:52:34');
INSERT INTO `store_settings` (`id`, `setting_key`, `setting_value`, `updated_by`, `updated_at`) VALUES ('2', 'store_tagline', 'Belanja Online Mudah, Aman, dan Terstruktur', '1', '2026-12-11 10:52:34');
INSERT INTO `store_settings` (`id`, `setting_key`, `setting_value`, `updated_by`, `updated_at`) VALUES ('3', 'store_email', 'support@shopease.test', '1', '2026-12-11 10:52:34');
INSERT INTO `store_settings` (`id`, `setting_key`, `setting_value`, `updated_by`, `updated_at`) VALUES ('4', 'store_phone', '0812-3456-7890', '1', '2026-12-11 10:52:34');
INSERT INTO `store_settings` (`id`, `setting_key`, `setting_value`, `updated_by`, `updated_at`) VALUES ('5', 'store_address', 'Jl. Teknik Kimia No. 10, Sukolilo, Surabaya 60111', '1', '2026-12-11 10:52:34');
INSERT INTO `store_settings` (`id`, `setting_key`, `setting_value`, `updated_by`, `updated_at`) VALUES ('6', 'low_stock_threshold', '10', '1', '2026-12-11 10:52:34');
INSERT INTO `store_settings` (`id`, `setting_key`, `setting_value`, `updated_by`, `updated_at`) VALUES ('7', 'shipping_hemat', '10000', '1', '2026-12-11 10:52:34');
INSERT INTO `store_settings` (`id`, `setting_key`, `setting_value`, `updated_by`, `updated_at`) VALUES ('8', 'shipping_reguler', '15000', '1', '2026-12-11 10:52:34');
INSERT INTO `store_settings` (`id`, `setting_key`, `setting_value`, `updated_by`, `updated_at`) VALUES ('9', 'shipping_ekspres', '30000', '1', '2026-12-11 10:52:34');
INSERT INTO `store_settings` (`id`, `setting_key`, `setting_value`, `updated_by`, `updated_at`) VALUES ('10', 'bank_primary_name', 'Bank BCA', '1', '2026-12-11 10:52:34');
INSERT INTO `store_settings` (`id`, `setting_key`, `setting_value`, `updated_by`, `updated_at`) VALUES ('11', 'bank_primary_number', '1234-567-890', '1', '2026-12-11 10:52:34');
INSERT INTO `store_settings` (`id`, `setting_key`, `setting_value`, `updated_by`, `updated_at`) VALUES ('12', 'bank_primary_holder', 'PT ShopEase Nusantara (Demo)', '1', '2026-12-11 10:52:34');
INSERT INTO `store_settings` (`id`, `setting_key`, `setting_value`, `updated_by`, `updated_at`) VALUES ('13', 'bank_secondary_name', 'Bank Mandiri', '1', '2026-12-11 10:52:34');
INSERT INTO `store_settings` (`id`, `setting_key`, `setting_value`, `updated_by`, `updated_at`) VALUES ('14', 'bank_secondary_number', '1400-0987-65432', '1', '2026-12-11 10:52:34');
INSERT INTO `store_settings` (`id`, `setting_key`, `setting_value`, `updated_by`, `updated_at`) VALUES ('15', 'bank_secondary_holder', 'PT ShopEase Nusantara (Demo)', '1', '2026-12-11 10:52:34');

-- ----------------------------
-- Table structure for `stock_movements`
-- ----------------------------
DROP TABLE IF EXISTS `stock_movements`;
CREATE TABLE `stock_movements` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int(11) unsigned NOT NULL,
  `order_id` int(11) unsigned DEFAULT NULL,
  `movement_type` varchar(20) NOT NULL,
  `quantity_change` int(11) NOT NULL,
  `stock_before` int(11) NOT NULL,
  `stock_after` int(11) NOT NULL,
  `note` varchar(255) DEFAULT NULL,
  `created_by` int(11) unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stock_movements_created_by_foreign` (`created_by`),
  KEY `product_id` (`product_id`),
  KEY `order_id` (`order_id`),
  KEY `movement_type` (`movement_type`),
  KEY `created_at` (`created_at`),
  CONSTRAINT `stock_movements_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `stock_movements_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `stock_movements_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed data for `stock_movements`
INSERT INTO `stock_movements` (`id`, `product_id`, `order_id`, `movement_type`, `quantity_change`, `stock_before`, `stock_after`, `note`, `created_by`, `created_at`) VALUES ('1', '1', NULL, 'in', '18', '0', '18', 'Pencatatan stok awal katalog ShopEase.', '1', '2026-12-06 10:52:34');
INSERT INTO `stock_movements` (`id`, `product_id`, `order_id`, `movement_type`, `quantity_change`, `stock_before`, `stock_after`, `note`, `created_by`, `created_at`) VALUES ('2', '2', NULL, 'in', '14', '0', '14', 'Pencatatan stok awal katalog ShopEase.', '1', '2026-12-06 10:52:34');
INSERT INTO `stock_movements` (`id`, `product_id`, `order_id`, `movement_type`, `quantity_change`, `stock_before`, `stock_after`, `note`, `created_by`, `created_at`) VALUES ('3', '3', NULL, 'in', '10', '0', '10', 'Pencatatan stok awal katalog ShopEase.', '1', '2026-12-06 10:52:34');
INSERT INTO `stock_movements` (`id`, `product_id`, `order_id`, `movement_type`, `quantity_change`, `stock_before`, `stock_after`, `note`, `created_by`, `created_at`) VALUES ('4', '4', NULL, 'in', '25', '0', '25', 'Pencatatan stok awal katalog ShopEase.', '1', '2026-12-06 10:52:34');
INSERT INTO `stock_movements` (`id`, `product_id`, `order_id`, `movement_type`, `quantity_change`, `stock_before`, `stock_after`, `note`, `created_by`, `created_at`) VALUES ('5', '5', NULL, 'in', '12', '0', '12', 'Pencatatan stok awal katalog ShopEase.', '1', '2026-12-06 10:52:34');

SET FOREIGN_KEY_CHECKS = 1;
