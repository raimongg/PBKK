/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19-11.4.14-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: foodorder_db
-- ------------------------------------------------------
-- Server version	11.4.14-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Current Database: `foodorder_db`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `foodorder_db` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `foodorder_db`;

--
-- Table structure for table `carts`
--

DROP TABLE IF EXISTS `carts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `carts` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned NOT NULL,
  `menu_id` int(11) unsigned NOT NULL,
  `qty` int(11) NOT NULL DEFAULT 1,
  `varian` varchar(100) DEFAULT NULL,
  `addons` varchar(255) DEFAULT NULL,
  `harga_tambahan` decimal(12,2) DEFAULT 0.00,
  `catatan` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id_menu_id` (`user_id`,`menu_id`),
  KEY `carts_menu_id_foreign` (`menu_id`),
  CONSTRAINT `carts_menu_id_foreign` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `carts`
--

LOCK TABLES `carts` WRITE;
/*!40000 ALTER TABLE `carts` DISABLE KEYS */;
/*!40000 ALTER TABLE `carts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `ikon` varchar(50) DEFAULT 'bi-egg-fried',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES
(1,'Makanan Utama','makanan-utama','Hidangan utama khas Nusantara dan modern yang mengenyangkan.','ti-flame','2026-12-14 11:37:31','2026-12-14 11:37:31'),
(2,'Minuman','minuman','Aneka minuman segar, kopi racikan barista, dan teh pilihan.','ti-cup','2026-12-14 11:37:31','2026-12-14 11:37:31'),
(3,'Camilan','camilan','Makanan ringan renyah dan gurih cocok untuk teman santai.','ti-cookie','2026-12-14 11:37:31','2026-12-14 11:37:31'),
(4,'Dessert','dessert','Hidangan penutup manis untuk melengkapi santapan Anda.','ti-cake','2026-12-14 11:37:31','2026-12-14 11:37:31'),
(5,'Paket Hemat','paket-hemat','Kombinasi makanan dan minuman dengan harga lebih ekonomis.','ti-package','2026-12-14 11:37:31','2026-12-14 11:37:31'),
(6,'Makanan Western','makanan-western','Steak panggang, pasta creamy, burger brioche, dan hidangan khas Barat.','ti-meat','2026-12-14 11:37:31','2026-12-14 11:37:31');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `favorites`
--

DROP TABLE IF EXISTS `favorites`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `favorites` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned NOT NULL,
  `menu_id` int(11) unsigned NOT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id_menu_id` (`user_id`,`menu_id`),
  KEY `favorites_menu_id_foreign` (`menu_id`),
  CONSTRAINT `favorites_menu_id_foreign` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `favorites_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `favorites`
--

LOCK TABLES `favorites` WRITE;
/*!40000 ALTER TABLE `favorites` DISABLE KEYS */;
INSERT INTO `favorites` VALUES
(1,3,1,'2026-12-14 11:37:31'),
(2,3,5,'2026-12-14 11:37:31'),
(3,4,2,'2026-12-14 11:37:31');
/*!40000 ALTER TABLE `favorites` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `menus`
--

DROP TABLE IF EXISTS `menus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `menus` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` int(11) unsigned NOT NULL,
  `nama_menu` varchar(150) NOT NULL,
  `slug` varchar(170) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga` decimal(12,2) NOT NULL DEFAULT 0.00,
  `stok` int(11) NOT NULL DEFAULT 0,
  `gambar` varchar(255) DEFAULT NULL,
  `is_tersedia` tinyint(1) NOT NULL DEFAULT 1,
  `is_baru` tinyint(1) DEFAULT 0,
  `varian_json` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `menus_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `menus`
--

LOCK TABLES `menus` WRITE;
/*!40000 ALTER TABLE `menus` DISABLE KEYS */;
INSERT INTO `menus` VALUES
(1,1,'Nasi Goreng Spesial','nasi-goreng-spesial','Nasi goreng bumbu rempah dengan telur mata sapi, ayam suwir, sate ayam, dan kerupuk udang.',28000.00,35,'nasi-goreng.jpg',1,0,'{\"label\":\"Level Pedas\",\"options\":[{\"name\":\"Tidak Pedas\",\"price\":0},{\"name\":\"Pedas Sedang\",\"price\":0},{\"name\":\"Pedas\",\"price\":0},{\"name\":\"Ekstra Pedas\",\"price\":2000}],\"addons\":[{\"name\":\"Extra Telur Mata Sapi\",\"price\":5000},{\"name\":\"Extra Kerupuk Udang\",\"price\":3000},{\"name\":\"Nasi Putih Tambah\",\"price\":6000}]}','2026-12-14 11:37:31','2026-12-14 11:37:31'),
(2,1,'Ayam Bakar Madu','ayam-bakar-madu','Ayam kampung bakar olesan madu murni disajikan dengan nasi hangat, lalapan, dan sambal terasi.',34000.00,28,'ayam-bakar.jpg',1,0,'{\"label\":\"Level Pedas\",\"options\":[{\"name\":\"Tidak Pedas\",\"price\":0},{\"name\":\"Pedas Sedang\",\"price\":0},{\"name\":\"Pedas\",\"price\":0},{\"name\":\"Ekstra Pedas\",\"price\":2000}],\"addons\":[{\"name\":\"Extra Telur Mata Sapi\",\"price\":5000},{\"name\":\"Extra Kerupuk Udang\",\"price\":3000},{\"name\":\"Nasi Putih Tambah\",\"price\":6000}]}','2026-12-14 11:37:31','2026-12-14 11:37:31'),
(3,1,'Mie Goreng Seafood','mie-goreng-seafood','Mie telur tumis dengan udang segar, cumi, bakso ikan, dan sayuran hijau renyah.',32000.00,24,'mie-seafood.jpg',1,1,'{\"label\":\"Level Pedas\",\"options\":[{\"name\":\"Tidak Pedas\",\"price\":0},{\"name\":\"Pedas Sedang\",\"price\":0},{\"name\":\"Pedas\",\"price\":0},{\"name\":\"Ekstra Pedas\",\"price\":2000}],\"addons\":[{\"name\":\"Extra Telur Mata Sapi\",\"price\":5000},{\"name\":\"Extra Kerupuk Udang\",\"price\":3000},{\"name\":\"Nasi Putih Tambah\",\"price\":6000}]}','2026-12-14 11:37:31','2026-12-14 11:37:31'),
(4,1,'Soto Betawi Daging','soto-betawi-daging','Kuah santan gurih khas Betawi dengan potongan daging sapi empuk, kentang, tomat, dan emping.',36000.00,18,'soto-betawi.jpg',1,0,'{\"label\":\"Level Pedas\",\"options\":[{\"name\":\"Tidak Pedas\",\"price\":0},{\"name\":\"Pedas Sedang\",\"price\":0},{\"name\":\"Pedas\",\"price\":0},{\"name\":\"Ekstra Pedas\",\"price\":2000}],\"addons\":[{\"name\":\"Extra Telur Mata Sapi\",\"price\":5000},{\"name\":\"Extra Kerupuk Udang\",\"price\":3000},{\"name\":\"Nasi Putih Tambah\",\"price\":6000}]}','2026-12-14 11:37:31','2026-12-14 11:37:31'),
(5,2,'Es Kopi Susu Gula Aren','es-kopi-susu-gula-aren','Espresso arabika pilihan berpadu susu segar dan manis alami gula aren Nusantara.',22000.00,50,'kopi-susu.jpg',1,0,'{\"label\":\"Ukuran & Takaran\",\"options\":[{\"name\":\"Regular (Normal)\",\"price\":0},{\"name\":\"Regular (Less Sugar)\",\"price\":0},{\"name\":\"Regular (Less Ice)\",\"price\":0},{\"name\":\"Large (+4000)\",\"price\":4000}],\"addons\":[{\"name\":\"Extra Espresso Shot\",\"price\":6000},{\"name\":\"Topping Jelly\",\"price\":4000}]}','2026-12-14 11:37:31','2026-12-14 11:37:31'),
(6,2,'Es Teh Leci Segar','es-teh-leci-segar','Teh melati dingin disajikan dengan buah leci utuh dan daun mint menyegarkan.',16000.00,45,'teh-leci.jpg',1,0,'{\"label\":\"Ukuran & Takaran\",\"options\":[{\"name\":\"Regular (Normal)\",\"price\":0},{\"name\":\"Regular (Less Sugar)\",\"price\":0},{\"name\":\"Regular (Less Ice)\",\"price\":0},{\"name\":\"Large (+4000)\",\"price\":4000}],\"addons\":[{\"name\":\"Extra Espresso Shot\",\"price\":6000},{\"name\":\"Topping Jelly\",\"price\":4000}]}','2026-12-14 11:37:31','2026-12-14 11:37:31'),
(7,2,'Jus Alpukat Cokelat','jus-alpukat-cokelat','Alpukat mentega lembut diblender kental dengan topping saus cokelat premium.',20000.00,0,'jus-alpukat.jpg',1,0,'{\"label\":\"Ukuran & Takaran\",\"options\":[{\"name\":\"Regular (Normal)\",\"price\":0},{\"name\":\"Regular (Less Sugar)\",\"price\":0},{\"name\":\"Regular (Less Ice)\",\"price\":0},{\"name\":\"Large (+4000)\",\"price\":4000}],\"addons\":[{\"name\":\"Extra Espresso Shot\",\"price\":6000},{\"name\":\"Topping Jelly\",\"price\":4000}]}','2026-12-14 11:37:31','2026-12-14 11:37:31'),
(8,3,'Kentang Goreng Truffle','kentang-goreng-truffle','Kentang goreng renyah dibumbui garam laut, parmesan, dan aroma minyak truffle.',22000.00,40,'kentang-goreng.jpg',1,1,'{\"label\":\"Pilihan Saus\",\"options\":[{\"name\":\"Original\",\"price\":0},{\"name\":\"Saus Pedas Chili Oil\",\"price\":0},{\"name\":\"Saus Keju\",\"price\":3000}],\"addons\":[{\"name\":\"Extra Keju Parut\",\"price\":4000},{\"name\":\"Extra Saus Aioli\",\"price\":3000}]}','2026-12-14 11:37:31','2026-12-14 11:37:31'),
(9,3,'Dimsum Ayam Udang (4 pcs)','dimsum-ayam-udang','Dimsum kukus isi ayam dan udang cincang disajikan bersama saus chili oil rumahan.',25000.00,6,'dimsum.jpg',1,0,'{\"label\":\"Pilihan Saus\",\"options\":[{\"name\":\"Original\",\"price\":0},{\"name\":\"Saus Pedas Chili Oil\",\"price\":0},{\"name\":\"Saus Keju\",\"price\":3000}],\"addons\":[{\"name\":\"Extra Keju Parut\",\"price\":4000},{\"name\":\"Extra Saus Aioli\",\"price\":3000}]}','2026-12-14 11:37:31','2026-12-14 11:37:31'),
(10,4,'Pudding Karamel Klasik','pudding-karamel-klasik','Puding custard lembut dengan saus karamel keemasan yang lumer di mulut.',18000.00,22,'pudding-karamel.jpg',1,1,'{\"label\":\"Pilihan Saus\",\"options\":[{\"name\":\"Original\",\"price\":0},{\"name\":\"Saus Pedas Chili Oil\",\"price\":0},{\"name\":\"Saus Keju\",\"price\":3000}],\"addons\":[{\"name\":\"Extra Keju Parut\",\"price\":4000},{\"name\":\"Extra Saus Aioli\",\"price\":3000}]}','2026-12-14 11:37:31','2026-12-14 11:37:31'),
(11,4,'Pisang Goreng Keju Cokelat','pisang-goreng-keju-cokelat','Pisang kepok goreng krispi dengan taburan keju parut melimpah dan meses cokelat.',19000.00,25,'pisang-keju.jpg',1,0,'{\"label\":\"Pilihan Saus\",\"options\":[{\"name\":\"Original\",\"price\":0},{\"name\":\"Saus Pedas Chili Oil\",\"price\":0},{\"name\":\"Saus Keju\",\"price\":3000}],\"addons\":[{\"name\":\"Extra Keju Parut\",\"price\":4000},{\"name\":\"Extra Saus Aioli\",\"price\":3000}]}','2026-12-14 11:37:31','2026-12-14 11:37:31'),
(12,5,'Paket Kenyang Berdua','paket-kenyang-berdua','1 Nasi Goreng Spesial + 1 Ayam Bakar Madu + 2 Es Teh Leci Segar (lebih hemat Rp 12.000).',82000.00,15,'paket-berdua.jpg',1,0,'{\"label\":\"Level Pedas\",\"options\":[{\"name\":\"Tidak Pedas\",\"price\":0},{\"name\":\"Pedas Sedang\",\"price\":0},{\"name\":\"Pedas\",\"price\":0},{\"name\":\"Ekstra Pedas\",\"price\":2000}],\"addons\":[{\"name\":\"Extra Telur Mata Sapi\",\"price\":5000},{\"name\":\"Extra Kerupuk Udang\",\"price\":3000},{\"name\":\"Nasi Putih Tambah\",\"price\":6000}]}','2026-12-14 11:37:31','2026-12-14 11:37:31'),
(13,6,'Beef Sirloin Steak','beef-sirloin-steak','Steak daging sirloin 200gr panggang juicy disajikan dengan saus mushroom atau blackpepper, potato wedges, dan sayuran panggang.',78000.00,20,'beef-sirloin-steak.jpg',1,1,'{\"label\":\"Tingkat Kematangan & Saus\",\"options\":[{\"name\":\"Medium Rare (Mushroom)\",\"price\":0},{\"name\":\"Medium (Blackpepper)\",\"price\":0},{\"name\":\"Medium Well (BBQ)\",\"price\":0},{\"name\":\"Well Done (Mushroom)\",\"price\":0}],\"addons\":[{\"name\":\"Extra Potato Wedges\",\"price\":12000},{\"name\":\"Extra Mushroom Sauce\",\"price\":7000},{\"name\":\"Extra Melted Cheese\",\"price\":8000}]}','2026-12-14 11:37:31','2026-12-14 11:37:31'),
(14,6,'Spaghetti Carbonara Creamy','spaghetti-carbonara-creamy','Pasta spaghetti al dente berbalut saus krim keju parmesan lembut, smoked beef renyah, lada hitam, dan parsley segar.',42000.00,30,'spaghetti-carbonara.jpg',1,1,'{\"label\":\"Pilihan Porsi & Saus\",\"options\":[{\"name\":\"Regular Classic\",\"price\":0},{\"name\":\"Extra Creamy \\/ Spicy\",\"price\":3000},{\"name\":\"Large Portion\",\"price\":10000}],\"addons\":[{\"name\":\"Extra Smoked Beef\",\"price\":9000},{\"name\":\"Extra Mozzarella \\/ Cheddar\",\"price\":7000},{\"name\":\"Side French Fries\",\"price\":12000}]}','2026-12-14 11:37:31','2026-12-14 11:37:31'),
(15,6,'Classic Smash Cheese Burger','classic-smash-cheese-burger','Double beef patty panggang juicy dengan keju cheddar leleh, selada, tomat, acar, roti brioche panggang, dan french fries.',46000.00,25,'smash-cheese-burger.jpg',1,1,'{\"label\":\"Pilihan Porsi & Saus\",\"options\":[{\"name\":\"Regular Classic\",\"price\":0},{\"name\":\"Extra Creamy \\/ Spicy\",\"price\":3000},{\"name\":\"Large Portion\",\"price\":10000}],\"addons\":[{\"name\":\"Extra Smoked Beef\",\"price\":9000},{\"name\":\"Extra Mozzarella \\/ Cheddar\",\"price\":7000},{\"name\":\"Side French Fries\",\"price\":12000}]}','2026-12-14 11:37:31','2026-12-14 11:37:31'),
(16,6,'Crispy Chicken Parmigiana','crispy-chicken-parmigiana','Fillet dada ayam goreng renyah dilapisi saus marinara tomat dan keju mozzarella panggang, disajikan dengan creamy mashed potato.',48000.00,22,'chicken-parmigiana.jpg',1,0,'{\"label\":\"Pilihan Porsi & Saus\",\"options\":[{\"name\":\"Regular Classic\",\"price\":0},{\"name\":\"Extra Creamy \\/ Spicy\",\"price\":3000},{\"name\":\"Large Portion\",\"price\":10000}],\"addons\":[{\"name\":\"Extra Smoked Beef\",\"price\":9000},{\"name\":\"Extra Mozzarella \\/ Cheddar\",\"price\":7000},{\"name\":\"Side French Fries\",\"price\":12000}]}','2026-12-14 11:37:31','2026-12-14 11:37:31');
/*!40000 ALTER TABLE `menus` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'2026-12-01-000001','App\\Database\\Migrations\\CreateUsersTable','default','App',1797223050,1),
(2,'2026-12-01-000002','App\\Database\\Migrations\\CreateCategoriesTable','default','App',1797223050,1),
(3,'2026-12-01-000003','App\\Database\\Migrations\\CreateMenusTable','default','App',1797223050,1),
(4,'2026-12-01-000004','App\\Database\\Migrations\\CreateCartsTable','default','App',1797223050,1),
(5,'2026-12-01-000005','App\\Database\\Migrations\\CreateOrdersTable','default','App',1797223050,1),
(6,'2026-12-01-000006','App\\Database\\Migrations\\CreateOrderItemsTable','default','App',1797223050,1),
(7,'2026-12-09-000007','App\\Database\\Migrations\\AddStorefrontEnhancements','default','App',1797223051,1),
(8,'2026-12-10-000008','App\\Database\\Migrations\\CreateReservationsTable','default','App',1797223051,1),
(9,'2026-12-14-000009','App\\Database\\Migrations\\AddDpToReservations','default','App',1797223051,1),
(10,'2026-12-16-000010','App\\Database\\Migrations\\AddMidtransPaymentColumns','default','App',1797385200,2);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_items` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int(11) unsigned NOT NULL,
  `menu_id` int(11) unsigned NOT NULL,
  `nama_menu_snapshot` varchar(150) NOT NULL,
  `varian` varchar(100) DEFAULT NULL,
  `addons` varchar(255) DEFAULT NULL,
  `harga_satuan` decimal(12,2) NOT NULL DEFAULT 0.00,
  `qty` int(11) NOT NULL DEFAULT 1,
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `catatan` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `menu_id` (`menu_id`),
  CONSTRAINT `order_items_menu_id_foreign` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES
(1,1,1,'Nasi Goreng Spesial','Pedas Sedang',NULL,28000.00,2,56000.00,'1 pedas, 1 tidak pedas','2026-12-05 12:15:00'),
(2,1,6,'Es Teh Leci Segar','Regular (Less Ice)',NULL,16000.00,1,16000.00,NULL,'2026-12-05 12:15:00'),
(3,2,12,'Paket Kenyang Berdua','Pedas Sedang',NULL,82000.00,1,82000.00,NULL,'2026-12-06 18:30:00'),
(4,2,5,'Es Kopi Susu Gula Aren','Regular (Less Sugar)',NULL,22000.00,1,22000.00,'Less sugar','2026-12-06 18:30:00'),
(5,3,4,'Soto Betawi Daging','Pedas Sedang',NULL,36000.00,1,36000.00,NULL,'2026-12-07 13:05:00'),
(6,3,9,'Dimsum Ayam Udang (4 pcs)','Saus Pedas Chili Oil',NULL,25000.00,1,25000.00,NULL,'2026-12-07 13:05:00'),
(7,4,2,'Ayam Bakar Madu','Pedas',NULL,34000.00,2,68000.00,NULL,'2026-12-08 19:20:00'),
(8,4,8,'Kentang Goreng Truffle','Original',NULL,22000.00,1,22000.00,NULL,'2026-12-08 19:20:00'),
(9,5,1,'Nasi Goreng Spesial','Pedas',NULL,28000.00,1,28000.00,NULL,'2026-12-09 11:40:00'),
(10,5,5,'Es Kopi Susu Gula Aren','Regular (Less Ice)',NULL,22000.00,1,22000.00,'Less ice','2026-12-09 11:40:00'),
(11,6,12,'Paket Kenyang Berdua','Tidak Pedas',NULL,82000.00,1,82000.00,NULL,'2026-12-09 12:10:00');
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `kode_pesanan` varchar(30) NOT NULL,
  `user_id` int(11) unsigned NOT NULL,
  `handled_by` int(11) unsigned DEFAULT NULL,
  `tipe_pesanan` varchar(20) NOT NULL DEFAULT 'dine_in',
  `nomor_meja` varchar(20) DEFAULT NULL,
  `alamat_pengiriman` text DEFAULT NULL,
  `metode_pembayaran` varchar(20) NOT NULL DEFAULT 'tunai',
  `status_pembayaran` varchar(20) NOT NULL DEFAULT 'belum_bayar',
  `midtrans_order_id` varchar(60) DEFAULT NULL,
  `snap_token` varchar(255) DEFAULT NULL,
  `payment_url` varchar(500) DEFAULT NULL,
  `payment_type` varchar(50) DEFAULT NULL,
  `payment_status_detail` varchar(30) DEFAULT NULL,
  `paid_at` datetime DEFAULT NULL,
  `status_pesanan` varchar(20) NOT NULL DEFAULT 'menunggu',
  `total_harga` decimal(12,2) NOT NULL DEFAULT 0.00,
  `ongkir` decimal(12,2) DEFAULT 0.00,
  `voucher_code` varchar(40) DEFAULT NULL,
  `diskon` decimal(12,2) DEFAULT 0.00,
  `estimasi_menit` int(11) DEFAULT 20,
  `catatan` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_pesanan` (`kode_pesanan`),
  KEY `orders_handled_by_foreign` (`handled_by`),
  KEY `user_id` (`user_id`),
  KEY `status_pesanan` (`status_pesanan`),
  CONSTRAINT `orders_handled_by_foreign` FOREIGN KEY (`handled_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES
(1,'FO-20261205-0001',3,2,'dine_in','Meja 04',NULL,'qris','lunas',NULL,NULL,NULL,'qris','settlement','2026-12-05 12:16:00','selesai',72000.00,0.00,NULL,0.00,20,'Sambal dipisah ya','2026-12-05 12:15:00','2026-12-05 12:45:00'),
(2,'FO-20261206-0002',4,2,'delivery',NULL,'Jl. Sudirman No. 88, Jakarta Selatan','transfer','lunas',NULL,NULL,NULL,'bank_transfer','settlement','2026-12-06 18:35:00','selesai',104000.00,0.00,NULL,0.00,35,'Tolong tambahkan sendok plastik','2026-12-06 18:30:00','2026-12-06 19:10:00'),
(3,'FO-20261207-0003',3,2,'take_away',NULL,NULL,'ewallet','lunas',NULL,NULL,NULL,'gopay','settlement','2026-12-07 13:06:00','selesai',61000.00,0.00,NULL,0.00,15,'Level pedas sedang','2026-12-07 13:05:00','2026-12-07 13:30:00'),
(4,'FO-20261208-0004',4,2,'dine_in','Meja 07',NULL,'qris','lunas',NULL,NULL,NULL,'qris','settlement','2026-12-08 19:22:00','selesai',90000.00,0.00,NULL,0.00,20,NULL,'2026-12-08 19:20:00','2026-12-08 20:00:00'),
(5,'FO-20261209-0005',3,2,'dine_in','Meja 02',NULL,'tunai','lunas',NULL,NULL,NULL,NULL,NULL,'2026-12-09 11:42:00','diproses',50000.00,0.00,NULL,0.00,15,'Es sedikit untuk kopinya','2026-12-09 11:40:00','2026-12-09 11:45:00'),
(6,'FO-20261209-0006',4,NULL,'delivery',NULL,'Jl. Sudirman No. 88, Jakarta Selatan','qris','belum_bayar',NULL,NULL,NULL,NULL,NULL,NULL,'menunggu',82000.00,10000.00,'GRATISONGKIR',10000.00,30,'Hubungi saat kurir sampai lobby','2026-12-09 12:10:00','2026-12-09 12:10:00');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reservations`
--

DROP TABLE IF EXISTS `reservations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `reservations` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `kode_booking` varchar(30) NOT NULL,
  `user_id` int(11) unsigned DEFAULT NULL,
  `handled_by` int(11) unsigned DEFAULT NULL,
  `nama_pemesan` varchar(100) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `email` varchar(120) DEFAULT NULL,
  `tanggal_booking` date NOT NULL,
  `jam_booking` varchar(10) NOT NULL,
  `jumlah_tamu` int(11) NOT NULL DEFAULT 2,
  `area_tempat` varchar(30) NOT NULL DEFAULT 'indoor',
  `nomor_meja` varchar(25) DEFAULT NULL,
  `dp_nominal` decimal(12,2) DEFAULT 50000.00,
  `metode_dp` varchar(20) DEFAULT 'qris',
  `status_dp` varchar(20) DEFAULT 'belum_bayar',
  `midtrans_order_id` varchar(60) DEFAULT NULL,
  `snap_token` varchar(255) DEFAULT NULL,
  `payment_url` varchar(500) DEFAULT NULL,
  `payment_type` varchar(50) DEFAULT NULL,
  `payment_status_detail` varchar(30) DEFAULT NULL,
  `paid_at` datetime DEFAULT NULL,
  `status_booking` varchar(20) NOT NULL DEFAULT 'menunggu',
  `catatan` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_booking` (`kode_booking`),
  KEY `reservations_user_id_foreign` (`user_id`),
  KEY `reservations_handled_by_foreign` (`handled_by`),
  KEY `tanggal_booking` (`tanggal_booking`),
  KEY `status_booking` (`status_booking`),
  CONSTRAINT `reservations_handled_by_foreign` FOREIGN KEY (`handled_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `reservations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reservations`
--

LOCK TABLES `reservations` WRITE;
/*!40000 ALTER TABLE `reservations` DISABLE KEYS */;
INSERT INTO `reservations` VALUES
(1,'BK-20261214-0001',3,2,'Budi Santoso','081234567890','budi@foodorder.id','2026-12-14','19:00',4,'indoor','Meja 05',50000.00,'qris','lunas',NULL,NULL,NULL,'qris','settlement','2026-12-14 11:37:31','dikonfirmasi','Dekat jendela, makan malam keluarga.','2026-12-14 11:37:31','2026-12-14 11:37:31'),
(2,'BK-20261214-0002',4,NULL,'Siti Rahmawati','081298765432','siti@foodorder.id','2026-12-15','18:00',8,'vip_room',NULL,150000.00,'transfer','belum_bayar',NULL,NULL,NULL,NULL,NULL,NULL,'menunggu','Acara ulang tahun rekan kerja, mohon siapkan meja panjang.','2026-12-14 11:37:31','2026-12-14 11:37:31'),
(3,'BK-20261214-0003',NULL,2,'Dimas Pratama','081377889900','dimas@example.com','2026-12-15','12:00',2,'outdoor','Taman 02',50000.00,'ewallet','lunas',NULL,NULL,NULL,'gopay','settlement','2026-12-14 11:37:31','dikonfirmasi','Area bebas asap rokok.','2026-12-14 11:37:31','2026-12-14 11:37:31');
/*!40000 ALTER TABLE `reservations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `reviews` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned NOT NULL,
  `menu_id` int(11) unsigned NOT NULL,
  `order_id` int(11) unsigned DEFAULT NULL,
  `rating` tinyint(1) NOT NULL DEFAULT 5,
  `komentar` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `reviews_user_id_foreign` (`user_id`),
  KEY `reviews_order_id_foreign` (`order_id`),
  KEY `menu_id` (`menu_id`),
  CONSTRAINT `reviews_menu_id_foreign` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `reviews_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reviews`
--

LOCK TABLES `reviews` WRITE;
/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
INSERT INTO `reviews` VALUES
(1,3,1,1,5,'Bumbu rempahnya gurih, porsi pas dan sate ayamnya empuk.','2026-12-05 13:10:00'),
(2,3,6,1,5,'Segar banget, buah lecinya utuh dan tidak terlalu manis.','2026-12-05 13:12:00'),
(3,4,12,2,5,'Paket berdua super hemat dan pengiriman cepat masih hangat.','2026-12-06 19:45:00'),
(4,4,5,2,4,'Kopi susunya creamy, pilihan less sugar pas di lidah.','2026-12-06 19:46:00'),
(5,3,4,3,5,'Kuah soto Betawinya kental dan dagingnya lembut.','2026-12-07 14:00:00'),
(6,4,2,4,5,'Ayam bakar madunya harum, sambal terasinya mantap.','2026-12-08 20:30:00'),
(7,3,13,1,5,'Sirloin steak medium-nya juicy banget, saus mushroom-nya gurih.','2026-12-09 19:00:00'),
(8,4,14,2,5,'Spaghetti carbonara super creamy dan smoked beef melimpah.','2026-12-09 19:30:00');
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'customer',
  `no_hp` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `role` (`role`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'Administrator ManganRek','admin@foodorder.id','$2y$12$rW8lqsBc9K7eVDNIhp/FEuDZ0Az1LP9BfHoKm/4337pKoDgTu5bia','admin','081200000001','Jl. Tunjungan Kuliner No. 18, Surabaya, Jawa Timur',1,'2026-12-01 08:00:00','2026-12-01 08:00:00'),
(2,'Rina Kasir','kasir@foodorder.id','$2y$12$KVYw2M46YMimKvJxojPTBeLaO3oxbMFDFX0MKiiPFTul/Zv.P9iXC','kasir','081200000002','Jl. Tunjungan Kuliner No. 18, Surabaya, Jawa Timur',1,'2026-12-01 08:05:00','2026-12-01 08:05:00'),
(3,'Budi Santoso','budi@foodorder.id','$2y$12$TnDC4ikSi0HtFPZ5s7mwX.Xhb1cl6V2imRy1Ls8QwusbR1IFKDrUe','customer','081234567890','Jl. Darmo Permai No. 24, Surabaya',1,'2026-12-02 09:00:00','2026-12-02 09:00:00'),
(4,'Siti Rahmawati','siti@foodorder.id','$2y$12$rNnuFnlhCJM.abhJVxV6HOepn7.4mPxq5Rt0HSa5Acxq72EJZV3lm','customer','081298765432','Jl. Raya Gubeng No. 88, Surabaya',1,'2026-12-02 10:15:00','2026-12-02 10:15:00');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vouchers`
--

DROP TABLE IF EXISTS `vouchers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `vouchers` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(40) NOT NULL,
  `nama_promo` varchar(120) NOT NULL,
  `tipe` varchar(20) NOT NULL DEFAULT 'nominal',
  `nilai` decimal(12,2) NOT NULL DEFAULT 0.00,
  `maks_diskon` decimal(12,2) NOT NULL DEFAULT 0.00,
  `min_belanja` decimal(12,2) NOT NULL DEFAULT 0.00,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `berlaku_hingga` date DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode` (`kode`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vouchers`
--

LOCK TABLES `vouchers` WRITE;
/*!40000 ALTER TABLE `vouchers` DISABLE KEYS */;
INSERT INTO `vouchers` VALUES
(1,'HEMAT15','Diskon 15% (Maks. Rp 20.000)','percent',15.00,20000.00,50000.00,1,'2027-12-31','2026-12-14 11:37:31'),
(2,'GRATISONGKIR','Potongan Ongkir Rp 10.000','nominal',10000.00,10000.00,40000.00,1,'2027-12-31','2026-12-14 11:37:31'),
(3,'MAKANBARENG','Potongan Langsung Rp 15.000','nominal',15000.00,15000.00,80000.00,1,'2027-12-31','2026-12-14 11:37:31');
/*!40000 ALTER TABLE `vouchers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'foodorder_db'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-12-14 11:37:46
