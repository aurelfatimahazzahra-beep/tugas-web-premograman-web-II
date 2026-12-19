CREATE DATABASE  IF NOT EXISTS `db_truffle_belly` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `db_truffle_belly`;
-- MySQL dump 10.13  Distrib 8.0.46, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: db_truffle_belly
-- ------------------------------------------------------
-- Server version	8.0.46

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `detail_transaksi`
--

DROP TABLE IF EXISTS `detail_transaksi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `detail_transaksi` (
  `id_detail` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_transaksi` bigint unsigned NOT NULL,
  `id_produk` bigint unsigned NOT NULL,
  `nama_produk_snapshot` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori_snapshot` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `qty` int unsigned NOT NULL DEFAULT '1',
  `harga_satuan` decimal(12,2) NOT NULL DEFAULT '0.00',
  `subtotal` decimal(12,2) NOT NULL DEFAULT '0.00',
  PRIMARY KEY (`id_detail`),
  KEY `idx_detail_transaksi` (`id_transaksi`),
  KEY `idx_detail_produk` (`id_produk`),
  CONSTRAINT `fk_detail_produk` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_detail_transaksi` FOREIGN KEY (`id_transaksi`) REFERENCES `transaksi` (`id_transaksi`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detail_transaksi`
--

LOCK TABLES `detail_transaksi` WRITE;
/*!40000 ALTER TABLE `detail_transaksi` DISABLE KEYS */;
INSERT INTO `detail_transaksi` VALUES (1,1,1,'Truffle Chicken Mentai Sauce','Menu Utama',1,39000.00,39000.00),(2,1,2,'Pilihan Karbo - Steamed Rice','Kustomisasi Karbo',1,0.00,0.00),(3,1,3,'Size Mentai - Mentai Regular','Kustomisasi Ukuran',1,11000.00,11000.00),(4,1,4,'Pilihan Telur - No Egg','Kustomisasi Telur',1,0.00,0.00),(5,1,5,'Pilihan Ayam - Hot Grill Chicken','Kustomisasi Ayam',1,1000.00,1000.00),(6,1,6,'TB Drinks - Pineapple Cloud','Minuman',1,15000.00,15000.00),(7,1,7,'Chicken with White Cheese Truffle','Menu Utama',1,39000.00,39000.00),(8,1,8,'Pilihan Karbo - Upgrade Butter Rice','Kustomisasi Karbo',1,7000.00,7000.00),(9,1,9,'Size WCT - White Cheese Truffle Reg','Kustomisasi Ukuran',1,11000.00,11000.00),(10,1,10,'Pilihan Telur - No Egg','Kustomisasi Telur',1,0.00,0.00),(11,1,11,'Pilihan Ayam - Crispy Chicken Original','Kustomisasi Ayam',1,0.00,0.00),(12,1,12,'TB Drinks - Manggo Tea','Minuman',1,12000.00,12000.00),(13,2,2,'Pilihan Karbo - Steamed Rice','Kustomisasi Karbo',1,0.00,0.00),(14,2,6,'TB Drinks - Pineapple Cloud','Minuman',1,15000.00,15000.00),(15,2,12,'TB Drinks - Manggo Tea','Minuman',1,12000.00,12000.00),(16,3,3,'Size Mentai - Mentai Regular','Kustomisasi Ukuran',1,11000.00,11000.00),(17,3,9,'Size WCT - White Cheese Truffle Reg','Kustomisasi Ukuran',1,11000.00,11000.00),(18,3,8,'Pilihan Karbo - Upgrade Butter Rice','Kustomisasi Karbo',1,7000.00,7000.00),(19,3,2,'Pilihan Karbo - Steamed Rice','Kustomisasi Karbo',1,0.00,0.00),(20,4,6,'TB Drinks - Pineapple Cloud','Minuman',2,15000.00,30000.00),(21,4,7,'Chicken with White Cheese Truffle','Menu Utama',1,39000.00,39000.00),(22,4,3,'Size Mentai - Mentai Regular','Kustomisasi Ukuran',1,11000.00,11000.00),(23,4,9,'Size WCT - White Cheese Truffle Reg','Kustomisasi Ukuran',1,11000.00,11000.00),(24,5,9,'Size WCT - White Cheese Truffle Reg','Kustomisasi Ukuran',1,11000.00,11000.00),(25,5,3,'Size Mentai - Mentai Regular','Kustomisasi Ukuran',1,11000.00,11000.00),(26,5,10,'Pilihan Telur - No Egg','Kustomisasi Telur',1,0.00,0.00),(27,5,12,'TB Drinks - Manggo Tea','Minuman',1,12000.00,12000.00);
/*!40000 ALTER TABLE `detail_transaksi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kasir`
--

DROP TABLE IF EXISTS `kasir`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kasir` (
  `id_kasir` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_kasir` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_kasir` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_hp` varchar(25) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_kasir`),
  UNIQUE KEY `uq_kasir_kode` (`kode_kasir`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kasir`
--

LOCK TABLES `kasir` WRITE;
/*!40000 ALTER TABLE `kasir` DISABLE KEYS */;
INSERT INTO `kasir` VALUES (1,'C-001','Cashier TB Entrop',NULL,'aktif','2026-12-15 02:40:59','2026-12-15 02:40:59');
/*!40000 ALTER TABLE `kasir` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kategori`
--

DROP TABLE IF EXISTS `kategori`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kategori` (
  `id_kategori` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_kategori`),
  UNIQUE KEY `uq_kategori_nama` (`nama_kategori`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kategori`
--

LOCK TABLES `kategori` WRITE;
/*!40000 ALTER TABLE `kategori` DISABLE KEYS */;
INSERT INTO `kategori` VALUES (1,'Menu Utama','2026-12-15 02:40:59','2026-12-15 02:40:59'),(2,'Kustomisasi Karbo','2026-12-15 02:40:59','2026-12-15 02:40:59'),(3,'Kustomisasi Ukuran','2026-12-15 02:40:59','2026-12-15 02:40:59'),(4,'Kustomisasi Telur','2026-12-15 02:40:59','2026-12-15 02:40:59'),(5,'Kustomisasi Ayam','2026-12-15 02:40:59','2026-12-15 02:40:59'),(6,'Minuman','2026-12-15 02:40:59','2026-12-15 02:40:59');
/*!40000 ALTER TABLE `kategori` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `metode_pembayaran`
--

DROP TABLE IF EXISTS `metode_pembayaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `metode_pembayaran` (
  `id_metode_pembayaran` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_metode` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bank` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nomor` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_cash` tinyint(1) NOT NULL DEFAULT '0',
  `status` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_metode_pembayaran`),
  UNIQUE KEY `uq_metode_nama` (`nama_metode`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `metode_pembayaran`
--

LOCK TABLES `metode_pembayaran` WRITE;
/*!40000 ALTER TABLE `metode_pembayaran` DISABLE KEYS */;
INSERT INTO `metode_pembayaran` VALUES (1,'Tunai',NULL,NULL,1,'aktif','2026-12-15 02:40:59','2026-12-15 02:40:59'),(2,'Transfer',NULL,NULL,0,'aktif','2026-12-15 02:40:59','2026-12-15 11:01:43');
/*!40000 ALTER TABLE `metode_pembayaran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `produk`
--

DROP TABLE IF EXISTS `produk`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `produk` (
  `id_produk` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_produk` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_produk` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_kategori` bigint unsigned NOT NULL,
  `harga` decimal(12,2) NOT NULL DEFAULT '0.00',
  `stok` int unsigned DEFAULT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_produk`),
  UNIQUE KEY `uq_produk_kode` (`kode_produk`),
  KEY `idx_produk_kategori` (`id_kategori`),
  KEY `idx_produk_active` (`is_active`),
  CONSTRAINT `fk_produk_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `produk`
--

LOCK TABLES `produk` WRITE;
/*!40000 ALTER TABLE `produk` DISABLE KEYS */;
INSERT INTO `produk` VALUES (1,'PRD-001','Truffle Chicken Mentai Sauce',1,39000.00,NULL,NULL,1,'2026-12-15 02:40:59','2026-12-15 02:40:59'),(2,'PRD-002','Pilihan Karbo - Steamed Rice',2,0.00,NULL,NULL,1,'2026-12-15 02:40:59','2026-12-15 02:40:59'),(3,'PRD-003','Size Mentai - Mentai Regular',3,11000.00,NULL,NULL,1,'2026-12-15 02:40:59','2026-12-15 02:40:59'),(4,'PRD-004','Pilihan Telur - No Egg',4,0.00,NULL,NULL,1,'2026-12-15 02:40:59','2026-12-15 02:40:59'),(5,'PRD-005','Pilihan Ayam - Hot Grill Chicken',5,1000.00,NULL,NULL,1,'2026-12-15 02:40:59','2026-12-15 02:40:59'),(6,'PRD-006','TB Drinks - Pineapple Cloud',6,15000.00,NULL,NULL,1,'2026-12-15 02:40:59','2026-12-15 02:40:59'),(7,'PRD-007','Chicken with White Cheese Truffle',1,39000.00,NULL,NULL,1,'2026-12-15 02:40:59','2026-12-15 02:40:59'),(8,'PRD-008','Pilihan Karbo - Upgrade Butter Rice',2,7000.00,NULL,NULL,1,'2026-12-15 02:40:59','2026-12-15 02:40:59'),(9,'PRD-009','Size WCT - White Cheese Truffle Reg',3,11000.00,NULL,NULL,1,'2026-12-15 02:40:59','2026-12-15 02:40:59'),(10,'PRD-010','Pilihan Telur - No Egg',4,0.00,NULL,NULL,1,'2026-12-15 02:40:59','2026-12-15 02:40:59'),(11,'PRD-011','Pilihan Ayam - Crispy Chicken Original',5,0.00,NULL,NULL,1,'2026-12-15 02:40:59','2026-12-15 02:40:59'),(12,'PRD-012','TB Drinks - Manggo Tea',6,12000.00,NULL,NULL,1,'2026-12-15 02:40:59','2026-12-15 02:40:59');
/*!40000 ALTER TABLE `produk` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `promo`
--

DROP TABLE IF EXISTS `promo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `promo` (
  `id_promo` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_promo` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_promo` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_diskon` enum('persen','nominal') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'nominal',
  `nilai_diskon` decimal(12,2) NOT NULL,
  `minimal_pembelian` decimal(12,2) NOT NULL DEFAULT '0.00',
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `status` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_promo`),
  UNIQUE KEY `uq_promo_kode` (`kode_promo`),
  KEY `idx_promo_status_periode` (`status`,`tanggal_mulai`,`tanggal_selesai`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `promo`
--

LOCK TABLES `promo` WRITE;
/*!40000 ALTER TABLE `promo` DISABLE KEYS */;
INSERT INTO `promo` VALUES (1,'PRM-001','Promo 20% Soft Openin','nominal',27000.00,0.00,NULL,NULL,'aktif','2026-12-15 02:40:59','2026-12-15 02:40:59');
/*!40000 ALTER TABLE `promo` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `transaksi`
--

DROP TABLE IF EXISTS `transaksi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `transaksi` (
  `id_transaksi` bigint unsigned NOT NULL AUTO_INCREMENT,
  `no_struk` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` date NOT NULL,
  `waktu` time NOT NULL,
  `order_no` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order_type` enum('Dine In','Take Away') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Dine In',
  `no_antrean` int unsigned NOT NULL DEFAULT '1',
  `id_kasir` bigint unsigned DEFAULT NULL,
  `nama_kasir_snapshot` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_promo` bigint unsigned DEFAULT NULL,
  `id_metode_pembayaran` bigint unsigned DEFAULT NULL,
  `subtotal` decimal(12,2) NOT NULL DEFAULT '0.00',
  `diskon` decimal(12,2) NOT NULL DEFAULT '0.00',
  `total_akhir` decimal(12,2) NOT NULL DEFAULT '0.00',
  `jumlah_bayar` decimal(12,2) DEFAULT NULL,
  `kembalian` decimal(12,2) DEFAULT NULL,
  `catatan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('selesai','batal') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'selesai',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_transaksi`),
  UNIQUE KEY `uq_transaksi_struk` (`no_struk`),
  UNIQUE KEY `uq_transaksi_order` (`order_no`),
  KEY `idx_transaksi_tanggal` (`tanggal`),
  KEY `idx_transaksi_kasir` (`id_kasir`),
  KEY `idx_transaksi_promo` (`id_promo`),
  KEY `fk_transaksi_metode` (`id_metode_pembayaran`),
  CONSTRAINT `fk_transaksi_kasir` FOREIGN KEY (`id_kasir`) REFERENCES `kasir` (`id_kasir`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_transaksi_metode` FOREIGN KEY (`id_metode_pembayaran`) REFERENCES `metode_pembayaran` (`id_metode_pembayaran`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_transaksi_promo` FOREIGN KEY (`id_promo`) REFERENCES `promo` (`id_promo`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `transaksi`
--

LOCK TABLES `transaksi` WRITE;
/*!40000 ALTER TABLE `transaksi` DISABLE KEYS */;
INSERT INTO `transaksi` VALUES (1,'RDpPRf4','2026-08-11','15:36:00','P8VQE01','Dine In',43,1,'Cashier TB Entrop',1,NULL,135000.00,27000.00,108000.00,NULL,NULL,NULL,'selesai','2026-12-15 02:40:59','2026-12-15 02:40:59'),(2,'2612-44029','2026-12-15','02:50:29','D5B42F4','Dine In',1,1,'Cashier TB Entrop',NULL,1,27000.00,0.00,27000.00,30000.00,3000.00,NULL,'selesai','2026-12-15 02:50:29','2026-12-15 02:50:29'),(3,'2612-14660','2026-12-15','03:05:07','19CCFBA','Take Away',2,1,'Cashier TB Entrop',NULL,1,29000.00,0.00,29000.00,30000.00,1000.00,NULL,'selesai','2026-12-15 03:05:07','2026-12-15 03:05:07'),(4,'2612-66233','2026-12-15','03:11:44','8DC1FAF','Dine In',3,1,'Cashier TB Entrop',1,2,91000.00,27000.00,64000.00,64000.00,0.00,NULL,'selesai','2026-12-15 03:11:44','2026-12-15 03:11:44'),(5,'2612-38437','2026-12-15','11:02:51','33DE8AF','Dine In',4,1,'Cashier TB Entrop',NULL,1,34000.00,0.00,34000.00,50000.00,16000.00,NULL,'selesai','2026-12-15 11:02:51','2026-12-15 11:02:51');
/*!40000 ALTER TABLE `transaksi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id_user` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_kasir` bigint unsigned DEFAULT NULL,
  `nama_pengguna` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','kasir') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'kasir',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `last_login` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `uq_users_username` (`username`),
  UNIQUE KEY `uq_users_kasir` (`id_kasir`),
  CONSTRAINT `fk_users_kasir` FOREIGN KEY (`id_kasir`) REFERENCES `kasir` (`id_kasir`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,NULL,'Administrator Truffle Belly','admin','$2y$12$UOqscta6Q7TIQkSIL3am9eced2nvqXf2KcL2fBBej9NSJLZ33y71u','admin',1,'2026-12-15 20:15:18','2026-12-15 02:40:59','2026-12-15 20:15:18'),(2,1,'Cashier TB Entrop','kasir','$2y$12$7vI/.Wi1SQHSxXLld03b7.v8ADQU6PD.ypOEeDqNiIv3sC3SCGNMi','kasir',1,'2026-12-15 11:02:11','2026-12-15 02:40:59','2026-12-15 11:02:11');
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

-- Dump completed on 2026-12-20  0:27:50
