-- MySQL dump 10.13  Distrib 8.0.46, for Linux (x86_64)
--
-- Host: 127.0.0.1    Database: db_shopease
-- ------------------------------------------------------
-- Server version	5.5.5-10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `addresses`
--

DROP TABLE IF EXISTS `addresses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `addresses` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned NOT NULL,
  `label` varchar(50) NOT NULL,
  `receiver` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `city` varchar(100) NOT NULL,
  `postal_code` varchar(10) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `addresses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `addresses`
--

LOCK TABLES `addresses` WRITE;
/*!40000 ALTER TABLE `addresses` DISABLE KEYS */;
INSERT INTO `addresses` VALUES (1,3,'Rumah','Nabil Customer','081234560000','Jl. Teknik Kimia No. 5, Keputih','Surabaya','60111','2026-12-13 14:33:59'),(2,4,'Kos','Rina Customer','081234560001','Jl. Teknik Kimia No. 6, Keputih','Surabaya','60111','2026-12-13 14:33:59');
/*!40000 ALTER TABLE `addresses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cart_items`
--

DROP TABLE IF EXISTS `cart_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cart_items` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned NOT NULL,
  `product_id` int(11) unsigned NOT NULL,
  `qty` int(11) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id_product_id` (`user_id`,`product_id`),
  KEY `cart_items_product_id_foreign` (`product_id`),
  CONSTRAINT `cart_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `cart_items_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cart_items`
--

LOCK TABLES `cart_items` WRITE;
/*!40000 ALTER TABLE `cart_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `cart_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'elektronik','Elektronik','headphones','2026-12-13 14:33:59'),(2,'fashion','Fashion','bag','2026-12-13 14:33:59'),(3,'rumah-tangga','Rumah Tangga','house-door','2026-12-13 14:33:59'),(4,'kecantikan','Kecantikan','heart','2026-12-13 14:33:59'),(5,'olahraga','Olahraga','bicycle','2026-12-13 14:33:59'),(6,'buku','Buku','journal-bookmark','2026-12-13 14:33:59'),(7,'mainan','Mainan','teddy-bear','2026-12-13 14:38:16');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2026-12-13-000001','App\\Database\\Migrations\\CreateUsers','default','App',1797172438,1),(2,'2026-12-13-000002','App\\Database\\Migrations\\CreateCategories','default','App',1797172438,1),(3,'2026-12-13-000003','App\\Database\\Migrations\\CreateProducts','default','App',1797172438,1),(4,'2026-12-13-000004','App\\Database\\Migrations\\CreateAddresses','default','App',1797172438,1),(5,'2026-12-13-000005','App\\Database\\Migrations\\CreateCartItems','default','App',1797172438,1),(6,'2026-12-13-000006','App\\Database\\Migrations\\CreateOrders','default','App',1797172438,1),(7,'2026-12-13-000007','App\\Database\\Migrations\\CreateOrderItems','default','App',1797172438,1),(8,'2026-12-13-000008','App\\Database\\Migrations\\CreateOrderStatusLogs','default','App',1797172438,1),(9,'2026-12-13-000009','App\\Database\\Migrations\\CreatePayments','default','App',1797172438,1),(10,'2026-12-13-000010','App\\Database\\Migrations\\CreateShipments','default','App',1797172438,1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_items` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int(11) unsigned NOT NULL,
  `product_id` int(11) unsigned DEFAULT NULL,
  `product_name` varchar(150) NOT NULL,
  `price` int(11) unsigned NOT NULL,
  `qty` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES (1,1,1,'TWS Earbuds Pro',249000,4),(2,2,2,'Smart Lampu LED WiFi',89000,1);
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_status_logs`
--

DROP TABLE IF EXISTS `order_status_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_status_logs` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int(11) unsigned NOT NULL,
  `status` varchar(30) NOT NULL,
  `note` varchar(255) DEFAULT NULL,
  `user_id` int(11) unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  CONSTRAINT `order_status_logs_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_status_logs`
--

LOCK TABLES `order_status_logs` WRITE;
/*!40000 ALTER TABLE `order_status_logs` DISABLE KEYS */;
INSERT INTO `order_status_logs` VALUES (1,1,'pending_payment','Pesanan dibuat.',3,'2026-12-13 14:37:08'),(2,1,'waiting_verification','Bukti pembayaran diunggah.',3,'2026-12-13 14:37:17'),(3,1,'processing','Pembayaran disetujui.',1,'2026-12-13 14:37:25'),(4,1,'shipped','Paket dikirim via JNE (JNE123456789).',2,'2026-12-13 14:37:57'),(5,1,'completed','Pesanan diterima oleh pembeli.',3,'2026-12-13 14:38:02'),(6,2,'pending_payment','Pesanan dibuat.',3,'2026-12-13 14:38:57'),(7,2,'cancelled','Dibatalkan oleh pembeli.',3,'2026-12-13 14:38:58');
/*!40000 ALTER TABLE `order_status_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned NOT NULL,
  `code` varchar(30) NOT NULL,
  `status` enum('pending_payment','waiting_verification','processing','shipped','completed','cancelled') NOT NULL DEFAULT 'pending_payment',
  `subtotal` int(11) unsigned NOT NULL,
  `shipping_cost` int(11) unsigned NOT NULL DEFAULT 15000,
  `total` int(11) unsigned NOT NULL,
  `shipping_address` text NOT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,3,'SE-20261213-4D05D7','completed',996000,15000,1011000,'Nabil Customer (Rumah, 081234560000)\nJl. Teknik Kimia No. 5, Keputih, Surabaya 60111','2026-12-13 14:37:08'),(2,3,'SE-20261213-A27250','cancelled',89000,15000,104000,'Nabil Customer (Rumah, 081234560000)\nJl. Teknik Kimia No. 5, Keputih, Surabaya 60111','2026-12-13 14:38:57');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int(11) unsigned NOT NULL,
  `user_id` int(11) unsigned NOT NULL,
  `amount` int(11) unsigned NOT NULL,
  `proof` varchar(255) NOT NULL,
  `status` enum('waiting_verification','verified','rejected') NOT NULL DEFAULT 'waiting_verification',
  `note` varchar(255) DEFAULT NULL,
  `verified_by` int(11) unsigned DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payments_user_id_foreign` (`user_id`),
  KEY `order_id` (`order_id`),
  CONSTRAINT `payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `payments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES (1,1,3,1011000,'84e07ad1c2281c058629.png','verified',NULL,1,'2026-12-13 14:37:25','2026-12-13 14:37:17');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` int(11) unsigned NOT NULL,
  `slug` varchar(150) NOT NULL,
  `name` varchar(150) NOT NULL,
  `price` int(11) unsigned NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `sold` int(11) NOT NULL DEFAULT 0,
  `description` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `featured` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,1,'tws-earbuds-pro','TWS Earbuds Pro',249000,38,310,'Earbuds dengan Active Noise Cancelling, baterai 24 jam, dan bluetooth 5.3.',NULL,'nonaktif',1,'2026-12-02 09:00:00'),(2,1,'smart-lampu-led','Smart Lampu LED WiFi',89000,8,156,'Lampu LED pintar yang dikendalikan lewat aplikasi dan suara. Mendukung 16 juta warna.',NULL,'aktif',1,'2026-12-05 09:00:00'),(3,2,'kaos-polos-premium','Kaos Polos Premium',75000,120,540,'Kaos cotton combed 30s yang adem dan tidak mudah melar. Tersedia ukuran S sampai XXL.',NULL,'aktif',1,'2026-11-28 09:00:00'),(4,2,'tas-ransel-laptop','Tas Ransel Laptop 15.6 inch',185000,25,208,'Ransel anti air dengan kompartemen laptop empuk, port USB, dan saku anti-maling.',NULL,'aktif',1,'2026-12-07 09:00:00'),(5,3,'air-fryer-3l','Air Fryer 3 Liter',599000,15,97,'Menggoreng tanpa minyak dengan 8 menu otomatis. Spons keramik bebas PFOA.',NULL,'aktif',0,'2026-11-20 09:00:00'),(6,3,'set-pisau-dapur','Set Pisau Dapur 6 Pcs',165000,30,64,'Pisau stainless steel dengan pegangan ergonomis, dilengkapi talenan kayu.',NULL,'aktif',0,'2026-12-01 09:00:00'),(7,4,'serum-vitamin-c','Serum Vitamin C 20%',129000,9,421,'Serum pencerah wajah dengan vitamin C 20% dan niacinamide. BPOM terdaftar.',NULL,'aktif',1,'2026-12-09 09:00:00'),(8,4,'sunscreen-spf50','Sunscreen SPF 50 PA++++',95000,55,388,'Tabir surya ringan, tidak meninggalkan white cast, cocok untuk kulit berminyak.',NULL,'aktif',0,'2026-12-10 09:00:00'),(9,5,'matras-yoga-6mm','Matras Yoga Anti Slip 6mm',119000,40,132,'Matras TPE dengan permukaan dua sisi anti slip dan tali pengikat.',NULL,'aktif',0,'2026-11-25 09:00:00'),(10,5,'dumbbell-adjustable','Dumbbell Adjustable 10 Kg',349000,12,76,'Sepasang dumbbell dengan piringan besi yang bisa dilepas pas dari 2 kg sampai 10 kg.',NULL,'aktif',0,'2026-12-03 09:00:00'),(11,6,'buku-algoritma-dasar','Buku Algoritma dan Pemrograman Dasar',89000,70,45,'Panduan algoritma untuk pemula dengan contoh kode PHP dan Python.',NULL,'aktif',0,'2026-12-11 09:00:00'),(12,6,'planner-2026','Planner Harian 2026',55000,6,210,'Planner 12 bulan dengan halaman to-do list, tracker kebiasaan, dan kertas premium.',NULL,'aktif',0,'2026-12-12 09:00:00');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `shipments`
--

DROP TABLE IF EXISTS `shipments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `shipments` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int(11) unsigned NOT NULL,
  `courier` varchar(50) NOT NULL,
  `tracking_number` varchar(50) NOT NULL,
  `shipped_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_id` (`order_id`),
  CONSTRAINT `shipments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `shipments`
--

LOCK TABLES `shipments` WRITE;
/*!40000 ALTER TABLE `shipments` DISABLE KEYS */;
INSERT INTO `shipments` VALUES (1,1,'JNE','JNE123456789','2026-12-13 14:37:57');
/*!40000 ALTER TABLE `shipments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','operator','customer') NOT NULL DEFAULT 'customer',
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin ShopEase','admin@shopease.test','$2y$10$YtP6Ic7sm6DKMTV8OU13EO3VJYooG6QylKTYFpSOFmxCtsg3bg/16','admin','2026-12-13 14:33:59'),(2,'Operator Toko','operator@shopease.test','$2y$10$dHek/wabx1JAvL0GWNUw0Oys9b0BxychiBe/9hCe.m3eTIupe6jfm','operator','2026-12-13 14:33:59'),(3,'Nabil Customer','customer1@shopease.test','$2y$10$ZMjxZQuZBi.pSV.A655f8.IP1Tie6z6emcA1NiyMmYG59iuOH120K','customer','2026-12-13 14:33:59'),(4,'Rina Customer','customer2@shopease.test','$2y$10$iAhai.hF1uvyGvHpeNZOkeKCmVmjL6iLvFbWIdZ7w541ZMhWWT.ki','customer','2026-12-13 14:33:59');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-13 21:41:34
