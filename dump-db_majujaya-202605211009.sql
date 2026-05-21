/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19-11.7.2-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: db_majujaya
-- ------------------------------------------------------
-- Server version	10.11.16-MariaDB-ubu2204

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
-- Table structure for table `m_produk`
--

DROP TABLE IF EXISTS `m_produk`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `m_produk` (
  `id_produk` int(11) NOT NULL AUTO_INCREMENT,
  `nama_produk` varchar(100) NOT NULL,
  `harga_jual` decimal(10,2) NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_produk`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `m_produk`
--

LOCK TABLES `m_produk` WRITE;
/*!40000 ALTER TABLE `m_produk` DISABLE KEYS */;
INSERT INTO `m_produk` VALUES
(1,'Sarden',10000.00,99),
(2,'Gula 1kg',15000.00,99),
(3,'Mie Goreng Garut',10000.00,99);
/*!40000 ALTER TABLE `m_produk` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `m_user`
--

DROP TABLE IF EXISTS `m_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `m_user` (
  `id_user` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Admin','Kasir') NOT NULL,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `m_user`
--

LOCK TABLES `m_user` WRITE;
/*!40000 ALTER TABLE `m_user` DISABLE KEYS */;
INSERT INTO `m_user` VALUES
(1,'admin','$2y$10$mXTFMuGL4DVEHof.RFQCD.OUupZa6RE9hmshxfOzDEBOdoKGiYlem','Admin'),
(3,'kasir','$2y$10$cEb9x1RiJMDzKn2qAAqIHuKIJSS8MnU2HIg4GoD/.Bfa.8sh8V0U.','Kasir'),
(4,'Aprizal','$2y$10$GhkyyZrbJybiu.US8SuciO2GauG5GOM.ZDgDqG9raRUI9gotOWRqu','Kasir');
/*!40000 ALTER TABLE `m_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `t_log_stok`
--

DROP TABLE IF EXISTS `t_log_stok`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `t_log_stok` (
  `id_log` int(11) NOT NULL AUTO_INCREMENT,
  `id_produk` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `tipe` enum('Masuk','Keluar') NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `waktu_log` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_log`),
  KEY `id_produk` (`id_produk`),
  CONSTRAINT `t_log_stok_ibfk_1` FOREIGN KEY (`id_produk`) REFERENCES `m_produk` (`id_produk`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `t_log_stok`
--

LOCK TABLES `t_log_stok` WRITE;
/*!40000 ALTER TABLE `t_log_stok` DISABLE KEYS */;
INSERT INTO `t_log_stok` VALUES
(1,1,10,'Masuk','Penyesuaian stok produk','2026-05-17 12:46:45'),
(2,2,10,'Masuk','Stok awal produk','2026-05-17 12:47:25'),
(3,2,1,'Keluar','Penjualan Nota PJN-20260517124821','2026-05-17 12:48:21'),
(4,1,1,'Keluar','Penjualan Nota PJN-20260517124821','2026-05-17 12:48:21'),
(5,3,10,'Masuk','Stok awal produk','2026-05-19 08:57:10'),
(6,3,1,'Keluar','Penjualan Nota PJN-20260519085816','2026-05-19 08:58:16'),
(7,1,1,'Masuk','Penyesuaian stok produk','2026-05-19 17:20:13'),
(9,1,10,'Keluar','Penyesuaian stok produk','2026-05-19 17:22:41'),
(10,3,4,'Keluar','Penjualan Nota PJN-20260519173532','2026-05-19 17:35:32'),
(11,2,3,'Keluar','Penjualan Nota PJN-20260520073724','2026-05-20 07:37:24'),
(12,3,3,'Keluar','Penjualan Nota PJN-20260520073724','2026-05-20 07:37:24'),
(13,3,2,'Keluar','Penjualan Nota PJN-20260520074530','2026-05-20 07:45:30'),
(14,2,6,'Keluar','Penjualan Nota PJN-20260520074530','2026-05-20 07:45:30'),
(15,3,100,'Masuk','Penyesuaian stok produk','2026-05-20 07:46:40'),
(16,2,100,'Masuk','Penyesuaian stok produk','2026-05-20 07:46:55'),
(17,1,100,'Masuk','Penyesuaian stok produk','2026-05-20 07:47:01'),
(18,2,1,'Keluar','Penjualan Nota PJN-20260520142928','2026-05-20 14:29:28'),
(19,3,1,'Keluar','Penjualan Nota PJN-20260520142928','2026-05-20 14:29:28'),
(20,1,1,'Keluar','Penjualan Nota PJN-20260520142928','2026-05-20 14:29:28');
/*!40000 ALTER TABLE `t_log_stok` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `t_penjualan`
--

DROP TABLE IF EXISTS `t_penjualan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `t_penjualan` (
  `id_penjualan` int(11) NOT NULL AUTO_INCREMENT,
  `nomor_nota` varchar(20) NOT NULL,
  `tgl_transaksi` datetime NOT NULL,
  `total_bayar` decimal(12,2) NOT NULL,
  `id_user` int(11) NOT NULL,
  PRIMARY KEY (`id_penjualan`),
  UNIQUE KEY `nomor_nota` (`nomor_nota`),
  KEY `id_user` (`id_user`),
  CONSTRAINT `t_penjualan_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `m_user` (`id_user`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `t_penjualan`
--

LOCK TABLES `t_penjualan` WRITE;
/*!40000 ALTER TABLE `t_penjualan` DISABLE KEYS */;
INSERT INTO `t_penjualan` VALUES
(1,'PJN-20260517124821','2026-05-17 12:48:21',25000.00,3),
(2,'PJN-20260519085816','2026-05-19 08:58:16',10000.00,3),
(3,'PJN-20260519173532','2026-05-19 17:35:32',40000.00,3),
(4,'PJN-20260520073724','2026-05-20 07:37:24',75000.00,3),
(5,'PJN-20260520074530','2026-05-20 07:45:30',110000.00,3),
(6,'PJN-20260520142928','2026-05-20 14:29:28',35000.00,4);
/*!40000 ALTER TABLE `t_penjualan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `t_penjualan_detail`
--

DROP TABLE IF EXISTS `t_penjualan_detail`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `t_penjualan_detail` (
  `id_detail` int(11) NOT NULL AUTO_INCREMENT,
  `id_penjualan` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  PRIMARY KEY (`id_detail`),
  KEY `id_penjualan` (`id_penjualan`),
  KEY `id_produk` (`id_produk`),
  CONSTRAINT `t_penjualan_detail_ibfk_1` FOREIGN KEY (`id_penjualan`) REFERENCES `t_penjualan` (`id_penjualan`),
  CONSTRAINT `t_penjualan_detail_ibfk_2` FOREIGN KEY (`id_produk`) REFERENCES `m_produk` (`id_produk`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `t_penjualan_detail`
--

LOCK TABLES `t_penjualan_detail` WRITE;
/*!40000 ALTER TABLE `t_penjualan_detail` DISABLE KEYS */;
INSERT INTO `t_penjualan_detail` VALUES
(1,1,2,1,15000.00),
(2,1,1,1,10000.00),
(3,2,3,1,10000.00),
(4,3,3,4,40000.00),
(5,4,2,3,45000.00),
(6,4,3,3,30000.00),
(7,5,3,2,20000.00),
(8,5,2,6,90000.00),
(9,6,2,1,15000.00),
(10,6,3,1,10000.00),
(11,6,1,1,10000.00);
/*!40000 ALTER TABLE `t_penjualan_detail` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'db_majujaya'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-05-21 10:09:08
