-- MySQL dump 10.13  Distrib 26.7.0, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: catalogo_motos
-- ------------------------------------------------------
-- Server version	26.7.0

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
-- Current Database: `catalogo_motos`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `catalogo_motos` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `catalogo_motos`;

--
-- Table structure for table `brand_part`
--

DROP TABLE IF EXISTS `brand_part`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `brand_part` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `brand_id` bigint unsigned NOT NULL,
  `part_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `brand_part_brand_id_part_id_unique` (`brand_id`,`part_id`),
  KEY `brand_part_part_id_foreign` (`part_id`),
  CONSTRAINT `brand_part_brand_id_foreign` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE CASCADE,
  CONSTRAINT `brand_part_part_id_foreign` FOREIGN KEY (`part_id`) REFERENCES `parts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=65 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `brand_part`
--

LOCK TABLES `brand_part` WRITE;
/*!40000 ALTER TABLE `brand_part` DISABLE KEYS */;
INSERT INTO `brand_part` VALUES (1,1,1,NULL,NULL),(2,2,1,NULL,NULL),(3,3,1,NULL,NULL),(4,1,2,NULL,NULL),(5,3,2,NULL,NULL),(6,4,2,NULL,NULL),(7,1,3,NULL,NULL),(8,2,3,NULL,NULL),(9,3,3,NULL,NULL),(10,4,3,NULL,NULL),(11,5,3,NULL,NULL),(12,2,4,NULL,NULL),(13,4,4,NULL,NULL),(14,3,5,NULL,NULL),(15,5,5,NULL,NULL),(16,6,6,NULL,NULL),(17,6,7,NULL,NULL),(18,6,8,NULL,NULL),(19,6,9,NULL,NULL),(20,6,10,NULL,NULL),(21,6,11,NULL,NULL),(22,6,12,NULL,NULL),(23,6,13,NULL,NULL),(24,6,14,NULL,NULL),(25,6,15,NULL,NULL),(26,6,16,NULL,NULL),(27,6,17,NULL,NULL),(28,6,18,NULL,NULL),(29,6,19,NULL,NULL),(30,6,20,NULL,NULL),(31,7,21,NULL,NULL),(32,8,21,NULL,NULL),(33,7,22,NULL,NULL),(34,8,22,NULL,NULL),(35,7,23,NULL,NULL),(36,8,23,NULL,NULL),(37,7,24,NULL,NULL),(38,8,24,NULL,NULL),(39,7,25,NULL,NULL),(40,8,25,NULL,NULL),(41,7,26,NULL,NULL),(42,8,26,NULL,NULL),(43,7,27,NULL,NULL),(44,8,27,NULL,NULL),(45,7,28,NULL,NULL),(46,8,28,NULL,NULL),(47,7,29,NULL,NULL),(48,8,29,NULL,NULL),(49,9,30,NULL,NULL),(50,7,31,NULL,NULL),(51,8,31,NULL,NULL),(52,7,32,NULL,NULL),(53,8,32,NULL,NULL),(54,7,33,NULL,NULL),(55,8,33,NULL,NULL),(56,7,34,NULL,NULL),(57,8,34,NULL,NULL),(58,7,35,NULL,NULL),(59,8,35,NULL,NULL),(60,1,36,NULL,NULL),(61,10,37,NULL,NULL),(62,6,38,NULL,NULL),(63,10,38,NULL,NULL),(64,11,39,NULL,NULL);
/*!40000 ALTER TABLE `brand_part` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `brands`
--

DROP TABLE IF EXISTS `brands`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `brands` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `brands`
--

LOCK TABLES `brands` WRITE;
/*!40000 ALTER TABLE `brands` DISABLE KEYS */;
INSERT INTO `brands` VALUES (1,'Yamaha FZ 2.0','2026-11-25 07:39:09','2026-11-25 07:39:09'),(2,'Honda CB 190R','2026-11-25 07:39:09','2026-11-25 07:39:09'),(3,'Bajaj Boxer CT 100','2026-11-25 07:39:09','2026-11-25 07:39:09'),(4,'Suzuki GN 125','2026-11-25 07:39:09','2026-11-25 07:39:09'),(5,'AKT NKD 125','2026-11-25 07:39:09','2026-11-25 07:39:09'),(6,'NS','2026-11-25 07:39:09','2026-11-25 07:39:09'),(7,'KTM G2 200','2026-11-25 07:39:09','2026-11-25 07:39:09'),(8,'KTM G2 250','2026-11-25 07:39:09','2026-11-25 07:39:09'),(9,'KTM G3','2026-11-25 07:39:09','2026-11-25 07:39:09'),(10,'PDFR','2026-11-25 07:39:09','2026-11-25 07:39:09'),(11,'Apache','2026-11-25 07:39:09','2026-11-25 07:39:09');
/*!40000 ALTER TABLE `brands` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Frenos','2026-11-25 07:39:09','2026-11-25 07:39:09'),(2,'Motor','2026-11-25 07:39:09','2026-11-25 07:39:09'),(3,'Sistema eléctrico','2026-11-25 07:39:09','2026-11-25 07:39:09'),(4,'Transmisión','2026-11-25 07:39:09','2026-11-25 07:39:09'),(5,'Suspensión','2026-11-25 07:39:09','2026-11-25 07:39:09'),(6,'Protección','2026-11-25 07:39:09','2026-11-25 07:39:09'),(7,'Estética','2026-11-25 07:39:09','2026-11-25 07:39:09'),(8,'Sliders y defensas','2026-11-25 07:39:09','2026-11-25 07:39:09'),(9,'Otros accesorios','2026-11-25 07:39:09','2026-11-25 07:39:09');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_11_18_213759_create_categories_table',1),(5,'2026_11_18_213800_create_brands_table',1),(6,'2026_11_18_213801_create_parts_table',1),(7,'2026_11_18_213802_create_brand_part_table',1),(8,'2026_11_24_000001_add_inventario_to_parts_table',2);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `parts`
--

DROP TABLE IF EXISTS `parts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `parts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `precio` decimal(10,2) DEFAULT NULL,
  `cantidad` int unsigned DEFAULT NULL,
  `precio_compra` decimal(10,2) DEFAULT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `disponible` tinyint(1) NOT NULL DEFAULT '0',
  `categoria_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `parts_categoria_id_foreign` (`categoria_id`),
  CONSTRAINT `parts_categoria_id_foreign` FOREIGN KEY (`categoria_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `parts`
--

LOCK TABLES `parts` WRITE;
/*!40000 ALTER TABLE `parts` DISABLE KEYS */;
INSERT INTO `parts` VALUES (1,'Pastillas de freno delanteras','Pastillas orgánicas para freno de disco delantero.',450.00,NULL,NULL,NULL,0,1,'2026-11-25 07:39:09','2026-11-25 07:39:09'),(2,'Kit de arrastre','Cadena, piñón y catalina para mantenimiento de transmisión.',1250.00,NULL,NULL,NULL,0,4,'2026-11-25 07:39:09','2026-11-25 07:39:09'),(3,'Bujía NGK CR7HSA','Bujía de encendido estándar para motores de 125 cc a 190 cc.',185.00,NULL,NULL,NULL,0,3,'2026-11-25 07:39:09','2026-11-25 07:39:09'),(4,'Filtro de aceite','Filtro para mantenimiento preventivo del motor.',250.00,NULL,NULL,NULL,0,2,'2026-11-25 07:39:09','2026-11-25 07:39:09'),(5,'Amortiguador trasero','Amortiguador de gas para uso urbano.',1750.00,NULL,NULL,NULL,0,5,'2026-11-25 07:39:09','2026-11-25 07:39:09'),(6,'Protector de tablero NS',NULL,480.00,5,250.00,NULL,1,6,'2026-11-25 07:39:09','2026-11-25 07:39:45'),(7,'Protector radiador',NULL,780.00,8,650.00,NULL,1,6,'2026-11-25 07:39:09','2026-11-25 07:39:45'),(8,'Protectores laterales de radiador',NULL,600.00,10,450.00,NULL,1,6,'2026-11-25 07:39:09','2026-11-25 07:39:45'),(9,'Protectores laterales tornasol',NULL,680.00,8,500.00,NULL,1,7,'2026-11-25 07:39:09','2026-11-25 07:39:45'),(10,'Protector sprocket',NULL,450.00,8,350.00,NULL,1,4,'2026-11-25 07:39:09','2026-11-25 07:39:45'),(11,'Decorativo laterales',NULL,500.00,5,400.00,NULL,1,7,'2026-11-25 07:39:09','2026-11-25 07:39:45'),(12,'Protector bomba superior',NULL,350.00,10,250.00,NULL,1,2,'2026-11-25 07:39:09','2026-11-25 07:39:45'),(13,'Protector bomba inferior',NULL,350.00,10,220.00,NULL,1,2,'2026-11-25 07:39:09','2026-11-25 07:39:45'),(14,'Protector caliper',NULL,450.00,10,350.00,NULL,1,1,'2026-11-25 07:39:09','2026-11-25 07:39:45'),(15,'Protector tanque',NULL,350.00,7,220.00,NULL,1,6,'2026-11-25 07:39:09','2026-11-25 07:39:45'),(16,'Cubre cadena',NULL,550.00,12,450.00,NULL,1,4,'2026-11-25 07:39:09','2026-11-25 07:39:45'),(17,'Cubre cadena cromo',NULL,850.00,5,750.00,NULL,1,4,'2026-11-25 07:39:09','2026-11-25 07:39:45'),(18,'Decorativo lodera',NULL,380.00,10,220.00,NULL,1,7,'2026-11-25 07:39:09','2026-11-25 07:39:45'),(19,'Protector filtro aceite',NULL,280.00,14,180.00,NULL,1,2,'2026-11-25 07:39:09','2026-11-25 07:39:45'),(20,'Slider NS',NULL,1500.00,8,1200.00,NULL,1,8,'2026-11-25 07:39:09','2026-11-25 07:39:45'),(21,'Protector radiador KTM',NULL,1100.00,3,900.00,NULL,1,6,'2026-11-25 07:39:09','2026-11-25 07:39:45'),(22,'Protector laterales de radiador',NULL,880.00,3,780.00,NULL,1,6,'2026-11-25 07:39:09','2026-11-25 07:39:45'),(23,'Protector bomba superior',NULL,380.00,4,250.00,NULL,1,2,'2026-11-25 07:39:09','2026-11-25 07:39:46'),(24,'Protector bomba inferior',NULL,380.00,4,250.00,NULL,1,2,'2026-11-25 07:39:09','2026-11-25 07:39:46'),(25,'Protector caliper',NULL,450.00,3,350.00,NULL,1,1,'2026-11-25 07:39:09','2026-11-25 07:39:46'),(26,'Protector cadena',NULL,900.00,4,780.00,NULL,1,4,'2026-11-25 07:39:09','2026-11-25 07:39:46'),(27,'Lodera monoshock',NULL,650.00,4,550.00,NULL,1,5,'2026-11-25 07:39:09','2026-11-25 07:39:46'),(28,'Protector filtro aceite',NULL,280.00,5,150.00,NULL,1,2,'2026-11-25 07:39:09','2026-11-25 07:39:46'),(29,'Protectores de estribos KTM',NULL,980.00,5,780.00,NULL,1,6,'2026-11-25 07:39:09','2026-11-25 07:39:46'),(30,'Protector bomba superior KTM G3',NULL,480.00,NULL,300.00,NULL,0,2,'2026-11-25 07:39:09','2026-11-25 07:39:09'),(31,'Acutrix KTM',NULL,500.00,2,350.00,NULL,1,9,'2026-11-25 07:39:09','2026-11-25 07:39:46'),(32,'Decorativo chasis KTM',NULL,NULL,2,NULL,NULL,0,7,'2026-11-25 07:39:09','2026-11-25 07:39:09'),(33,'Protector tablero KTM',NULL,400.00,8,250.00,NULL,1,6,'2026-11-25 07:39:09','2026-11-25 07:39:46'),(34,'Manecillas KTM',NULL,1050.00,3,850.00,NULL,1,9,'2026-11-25 07:39:09','2026-11-25 07:39:46'),(35,'Protector de tablero KTM',NULL,480.00,6,250.00,NULL,1,6,'2026-11-25 07:39:09','2026-11-25 07:39:46'),(36,'Slider FZ 2.0',NULL,2200.00,2,1600.00,NULL,1,8,'2026-11-25 07:39:09','2026-11-25 07:39:46'),(37,'Slider PDFR',NULL,900.00,2,750.00,NULL,1,8,'2026-11-25 07:39:09','2026-11-25 07:39:46'),(38,'Slider PDFR NS',NULL,1000.00,2,800.00,NULL,1,8,'2026-11-25 07:39:09','2026-11-25 07:39:46'),(39,'Slider Apache',NULL,2350.00,2,1900.00,NULL,1,8,'2026-11-25 07:39:09','2026-11-25 07:39:46');
/*!40000 ALTER TABLE `parts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('9yqTQkMmG1x4DmQWH5goXsLRHFEicKoKhkhpM5Ox',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; es-HN) WindowsPowerShell/5.1.26100.9818','eyJfdG9rZW4iOiJLRjVMbXJKSWFzS2RXYVJaamRYZ3VOWnUyaGdkVDNFUGVLNlk2MXpjIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9yZXB1ZXN0b1wvMVwvZWxpbWluYXIiLCJyb3V0ZSI6InJlcHVlc3RvLmVsaW1pbmFyIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1795570843),('eXAhM8H2nCmbU2qqyvpXgoNhxssGxzhe5IGWBQQY',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; es-HN) WindowsPowerShell/5.1.26100.9818','eyJfdG9rZW4iOiJUdXlQeHhyaWZhZVFldFRYeWRETlFlalZudFRBRU9Qb3ZicHhPQnpDIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9yZXB1ZXN0b1wvMzMiLCJyb3V0ZSI6InJlcHVlc3RvLnNob3cifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1795570842),('FfSJ9kMAsZxtCxuKFS9OAKrrLbXDIR3Z6XG38uLY',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; es-HN) WindowsPowerShell/5.1.26100.9818','eyJfdG9rZW4iOiJnTFJtNWxoMjZpQllYT2dyV1Z2dm53dDZlZEVvb01YdElpWEVhRGZVIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9yZXB1ZXN0b1wvMSIsInJvdXRlIjoicmVwdWVzdG8uc2hvdyJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19',1795570842),('fXJ8KtlDR5cwss31Pq0WXygdFtufESenh5dtIVEZ',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; es-HN) WindowsPowerShell/5.1.26100.9818','eyJfdG9rZW4iOiJsV096M0l1bU1nRnRyOHNnSW5UTWNyRHRBdkdCdlhqejVtOWZNNUprIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9yZXB1ZXN0b1wvY3JlYXIiLCJyb3V0ZSI6InJlcHVlc3RvLmNyZWF0ZSJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19',1795570842),('gf7SZbSVLsQmaZAqNg1ppLaC2pRJxXcxnY1qRV6F',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; es-HN) WindowsPowerShell/5.1.26100.9818','eyJfdG9rZW4iOiJZSWZNaDBLZnBTVUJ0b0JNM0x4YW5yc1FHNjR2VXRZRWh3Q25nd29vIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9yZXB1ZXN0byIsInJvdXRlIjoicmVwdWVzdG8uaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1795570841),('GjZoeQ1G7ZW2tErFjep9xHBB7Eb9S6rZQvH48yWQ',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; es-HN) WindowsPowerShell/5.1.26100.9818','eyJfdG9rZW4iOiI0SVRWMFY3QkRmWTlsS1duVkpoWUQ1amFHckh0Q0piNTJJc2hBTjJEIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9yZXB1ZXN0b1wvY3JlYXIiLCJyb3V0ZSI6InJlcHVlc3RvLmNyZWF0ZSJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19',1795570948),('s7B3jUQh7PqPsSbaglk6Z4eMSJDpTj2orUWtAsfO',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; es-HN) WindowsPowerShell/5.1.26100.9818','eyJfdG9rZW4iOiJ3VEgwd0dqS2xaeDhlbHRzTDBqQ0Jab0JRMWdzaFJNcm9qdFdsSkdRIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9yZXB1ZXN0b1wvNlwvZWRpdGFyIiwicm91dGUiOiJyZXB1ZXN0by5lZGl0In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1795570973),('TOIgwYmVqUYLGBx9UaaAsF6mQ1dlejCgt7K5Jnas',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; es-HN) WindowsPowerShell/5.1.26100.9818','eyJfdG9rZW4iOiJESUNnejNXcTVHa1BmeFNURjJ3MUhsUXlRZEVpak1sbVlueDdBSkdxIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9yZXB1ZXN0b1wvMVwvZWRpdGFyIiwicm91dGUiOiJyZXB1ZXN0by5lZGl0In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1795570843),('USlyChyFjLMHUtEF42qjoq847GUXtawgEiPkeA1y',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; es-HN) WindowsPowerShell/5.1.26100.9818','eyJfdG9rZW4iOiJET3daMWdKaFExWDRBcmVVSmNjMTB0M0RMZXFJd0g4VXFHeXlOZGJOIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9yZXB1ZXN0byIsInJvdXRlIjoicmVwdWVzdG8uaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1795570841),('usMVNYMRi0JYromcUBIZIlD9qWWlizJ0Q935JYCj',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; es-HN) WindowsPowerShell/5.1.26100.9818','eyJfdG9rZW4iOiJRc1dHeDc2WVE0TG80a0MzSmZWMGtTUnFKQUs4ZUZVa1c2MDBySExKIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9yZXB1ZXN0b1wvNDFcL2VsaW1pbmFyIiwicm91dGUiOiJyZXB1ZXN0by5lbGltaW5hciJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19',1795570958);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'catalogo_motos'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-24 19:43:03
