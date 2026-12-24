-- MySQL dump 10.13  Distrib 8.4.13, for Linux (x86_64)
--
-- Host: localhost    Database: academic_advising
-- ------------------------------------------------------
-- Server version	8.4.13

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
-- Table structure for table `advising_topics`
--

DROP TABLE IF EXISTS `advising_topics`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `advising_topics` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `advising_topics_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `advising_topics`
--

LOCK TABLES `advising_topics` WRITE;
/*!40000 ALTER TABLE `advising_topics` DISABLE KEYS */;
INSERT INTO `advising_topics` VALUES (1,'WEB','Lập trình web','Laravel, Bootstrap, bảo mật ứng dụng web',1,'2026-12-24 08:27:10','2026-12-24 08:27:10'),(2,'DB','Cơ sở dữ liệu','Thiết kế ERD, MySQL, tối ưu truy vấn',1,'2026-12-24 08:27:10','2026-12-24 08:27:10'),(3,'SDD','Phân tích thiết kế hệ thống','Use Case, ERD, mô hình MVC',1,'2026-12-24 08:27:10','2026-12-24 08:27:10'),(4,'NET','Mạng máy tính','Docker, triển khai hệ thống, mạng nội bộ',1,'2026-12-24 08:27:10','2026-12-24 08:27:10'),(5,'THESIS','Hướng dẫn đồ án chuyên ngành','Đề cương, báo cáo và kiểm thử đồ án',1,'2026-12-24 08:27:10','2026-12-24 08:27:10');
/*!40000 ALTER TABLE `advising_topics` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `advisor_availabilities`
--

DROP TABLE IF EXISTS `advisor_availabilities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `advisor_availabilities` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `advisor_profile_id` bigint unsigned NOT NULL,
  `available_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `advisor_availabilities_advisor_profile_id_available_date_index` (`advisor_profile_id`,`available_date`),
  CONSTRAINT `advisor_availabilities_advisor_profile_id_foreign` FOREIGN KEY (`advisor_profile_id`) REFERENCES `advisor_profiles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `advisor_availabilities`
--

LOCK TABLES `advisor_availabilities` WRITE;
/*!40000 ALTER TABLE `advisor_availabilities` DISABLE KEYS */;
INSERT INTO `advisor_availabilities` VALUES (1,1,'2026-12-25','08:00:00','09:30:00',1,'2026-12-24 08:27:11','2026-12-24 08:27:11'),(2,1,'2026-12-25','10:00:00','11:30:00',1,'2026-12-24 08:27:11','2026-12-24 08:27:11'),(3,1,'2026-12-25','14:00:00','15:30:00',1,'2026-12-24 08:27:11','2026-12-24 08:27:11'),(4,1,'2026-12-28','10:00:00','11:30:00',1,'2026-12-24 08:27:11','2026-12-24 08:27:11'),(5,1,'2026-12-28','14:00:00','15:30:00',1,'2026-12-24 08:27:11','2026-12-24 08:27:11'),(6,1,'2026-12-29','08:00:00','09:30:00',1,'2026-12-24 08:27:11','2026-12-24 08:27:11'),(7,1,'2026-12-29','10:00:00','11:30:00',1,'2026-12-24 08:27:11','2026-12-24 08:27:11'),(8,1,'2026-12-29','14:00:00','15:30:00',1,'2026-12-24 08:27:11','2026-12-24 08:27:11'),(9,1,'2026-12-30','08:00:00','09:30:00',1,'2026-12-24 08:27:11','2026-12-24 08:27:11'),(10,1,'2026-12-30','10:00:00','11:30:00',1,'2026-12-24 08:27:11','2026-12-24 08:27:11'),(11,1,'2026-12-31','08:00:00','09:30:00',1,'2026-12-24 08:27:11','2026-12-24 08:27:11'),(12,1,'2026-12-31','14:00:00','15:30:00',1,'2026-12-24 08:27:11','2026-12-24 08:27:11'),(13,2,'2026-12-25','08:00:00','09:30:00',1,'2026-12-24 08:27:11','2026-12-24 08:27:11'),(14,2,'2026-12-25','10:00:00','11:30:00',1,'2026-12-24 08:27:11','2026-12-24 08:27:11'),(15,2,'2026-12-28','08:00:00','09:30:00',1,'2026-12-24 08:27:11','2026-12-24 08:27:11'),(16,2,'2026-12-28','10:00:00','11:30:00',1,'2026-12-24 08:27:11','2026-12-24 08:27:11'),(17,2,'2026-12-28','14:00:00','15:30:00',1,'2026-12-24 08:27:11','2026-12-24 08:27:11'),(18,2,'2026-12-29','08:00:00','09:30:00',1,'2026-12-24 08:27:11','2026-12-24 08:27:11'),(19,2,'2026-12-29','10:00:00','11:30:00',1,'2026-12-24 08:27:11','2026-12-24 08:27:11'),(20,2,'2026-12-30','08:00:00','09:30:00',1,'2026-12-24 08:27:11','2026-12-24 08:27:11'),(21,2,'2026-12-30','14:00:00','15:30:00',1,'2026-12-24 08:27:11','2026-12-24 08:27:11'),(22,2,'2026-12-31','10:00:00','11:30:00',1,'2026-12-24 08:27:11','2026-12-24 08:27:11'),(23,2,'2026-12-31','14:00:00','15:30:00',1,'2026-12-24 08:27:11','2026-12-24 08:27:11'),(24,3,'2026-12-25','08:00:00','09:30:00',1,'2026-12-24 08:27:11','2026-12-24 08:27:11'),(25,3,'2026-12-25','14:00:00','15:30:00',1,'2026-12-24 08:27:11','2026-12-24 08:27:11'),(26,3,'2026-12-28','08:00:00','09:30:00',1,'2026-12-24 08:27:11','2026-12-24 08:27:11'),(27,3,'2026-12-28','10:00:00','11:30:00',1,'2026-12-24 08:27:11','2026-12-24 08:27:11'),(28,3,'2026-12-29','08:00:00','09:30:00',1,'2026-12-24 08:27:11','2026-12-24 08:27:11'),(29,3,'2026-12-29','14:00:00','15:30:00',1,'2026-12-24 08:27:11','2026-12-24 08:27:11'),(30,3,'2026-12-30','10:00:00','11:30:00',1,'2026-12-24 08:27:11','2026-12-24 08:27:11'),(31,3,'2026-12-30','14:00:00','15:30:00',1,'2026-12-24 08:27:11','2026-12-24 08:27:11'),(32,3,'2026-12-31','08:00:00','09:30:00',1,'2026-12-24 08:27:11','2026-12-24 08:27:11'),(33,3,'2026-12-31','10:00:00','11:30:00',1,'2026-12-24 08:27:11','2026-12-24 08:27:11'),(34,3,'2026-12-31','14:00:00','15:30:00',1,'2026-12-24 08:27:11','2026-12-24 08:27:11');
/*!40000 ALTER TABLE `advisor_availabilities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `advisor_profiles`
--

DROP TABLE IF EXISTS `advisor_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `advisor_profiles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `academic_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `department` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `office` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `advisor_profiles_user_id_unique` (`user_id`),
  CONSTRAINT `advisor_profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `advisor_profiles`
--

LOCK TABLES `advisor_profiles` WRITE;
/*!40000 ALTER TABLE `advisor_profiles` DISABLE KEYS */;
INSERT INTO `advisor_profiles` VALUES (1,2,'ThS.','Khoa Kỹ thuật và Công nghệ','Phòng Khoa Kỹ thuật và Công nghệ','Chuyên môn: lập trình web, xây dựng hệ thống thông tin với Laravel và MySQL.',1,'2026-12-24 08:27:10','2026-12-24 08:27:10'),(2,3,'TS.','Khoa Kỹ thuật và Công nghệ','Phòng 302 - Tòa nhà Công nghệ','Chuyên môn: phân tích thiết kế hệ thống, kỹ thuật dữ liệu và chuẩn hóa CSDL.',1,'2026-12-24 08:27:10','2026-12-24 08:27:10'),(3,4,'ThS.','Khoa Kỹ thuật và Công nghệ','Phòng 305 - Tòa nhà Công nghệ','Chuyên môn: mạng máy tính, triển khai ứng dụng bằng Docker.',1,'2026-12-24 08:27:11','2026-12-24 08:27:11');
/*!40000 ALTER TABLE `advisor_profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `advisor_topic`
--

DROP TABLE IF EXISTS `advisor_topic`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `advisor_topic` (
  `advisor_profile_id` bigint unsigned NOT NULL,
  `advising_topic_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`advisor_profile_id`,`advising_topic_id`),
  KEY `advisor_topic_advising_topic_id_foreign` (`advising_topic_id`),
  CONSTRAINT `advisor_topic_advising_topic_id_foreign` FOREIGN KEY (`advising_topic_id`) REFERENCES `advising_topics` (`id`) ON DELETE CASCADE,
  CONSTRAINT `advisor_topic_advisor_profile_id_foreign` FOREIGN KEY (`advisor_profile_id`) REFERENCES `advisor_profiles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `advisor_topic`
--

LOCK TABLES `advisor_topic` WRITE;
/*!40000 ALTER TABLE `advisor_topic` DISABLE KEYS */;
INSERT INTO `advisor_topic` VALUES (1,1),(3,1),(1,2),(2,2),(2,3),(3,4),(1,5),(2,5),(3,5);
/*!40000 ALTER TABLE `advisor_topic` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `appointment_status_logs`
--

DROP TABLE IF EXISTS `appointment_status_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `appointment_status_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `appointment_id` bigint unsigned NOT NULL,
  `from_status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `to_status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `changed_by` bigint unsigned DEFAULT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `appointment_status_logs_appointment_id_foreign` (`appointment_id`),
  KEY `appointment_status_logs_changed_by_foreign` (`changed_by`),
  CONSTRAINT `appointment_status_logs_appointment_id_foreign` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `appointment_status_logs_changed_by_foreign` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `appointment_status_logs`
--

LOCK TABLES `appointment_status_logs` WRITE;
/*!40000 ALTER TABLE `appointment_status_logs` DISABLE KEYS */;
INSERT INTO `appointment_status_logs` VALUES (1,1,NULL,'pending',5,'Gửi yêu cầu đăng ký tư vấn','2026-12-24 08:27:11','2026-12-24 08:27:11'),(2,1,'pending','approved',2,'Duyệt lịch và cung cấp link họp trực tuyến','2026-12-24 08:27:11','2026-12-24 08:27:11'),(3,2,NULL,'pending',6,'Gửi yêu cầu đăng ký tư vấn','2026-12-24 08:27:11','2026-12-24 08:27:11'),(4,3,NULL,'pending',5,'Gửi yêu cầu đăng ký tư vấn','2026-12-24 08:27:11','2026-12-24 08:27:11'),(5,3,'pending','rejected',3,'Trùng lịch họp khoa','2026-12-24 08:27:11','2026-12-24 08:27:11'),(6,4,NULL,'pending',6,'Gửi yêu cầu đăng ký tư vấn','2026-12-24 08:27:12','2026-12-24 08:27:12'),(7,4,'pending','approved',3,'Duyệt lịch','2026-12-24 08:27:12','2026-12-24 08:27:12'),(8,4,'approved','completed',3,'Hoàn thành buổi tư vấn','2026-12-24 08:27:12','2026-12-24 08:27:12');
/*!40000 ALTER TABLE `appointment_status_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `appointments`
--

DROP TABLE IF EXISTS `appointments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `appointments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `student_id` bigint unsigned NOT NULL,
  `advisor_profile_id` bigint unsigned NOT NULL,
  `advising_topic_id` bigint unsigned DEFAULT NULL,
  `availability_id` bigint unsigned DEFAULT NULL,
  `scheduled_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `meeting_link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rejection_reason` text COLLATE utf8mb4_unicode_ci,
  `lecturer_note` text COLLATE utf8mb4_unicode_ci,
  `approved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `appointments_code_unique` (`code`),
  KEY `appointments_student_id_foreign` (`student_id`),
  KEY `appointments_advisor_profile_id_foreign` (`advisor_profile_id`),
  KEY `appointments_advising_topic_id_foreign` (`advising_topic_id`),
  KEY `appointments_availability_id_foreign` (`availability_id`),
  KEY `appointments_scheduled_date_status_index` (`scheduled_date`,`status`),
  KEY `appointments_status_index` (`status`),
  CONSTRAINT `appointments_advising_topic_id_foreign` FOREIGN KEY (`advising_topic_id`) REFERENCES `advising_topics` (`id`) ON DELETE SET NULL,
  CONSTRAINT `appointments_advisor_profile_id_foreign` FOREIGN KEY (`advisor_profile_id`) REFERENCES `advisor_profiles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `appointments_availability_id_foreign` FOREIGN KEY (`availability_id`) REFERENCES `advisor_availabilities` (`id`) ON DELETE SET NULL,
  CONSTRAINT `appointments_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `appointments`
--

LOCK TABLES `appointments` WRITE;
/*!40000 ALTER TABLE `appointments` DISABLE KEYS */;
INSERT INTO `appointments` VALUES (1,'APT-2026-0001',5,1,5,1,'2026-12-25','08:00:00','09:30:00','Tư vấn đề cương đồ án chuyên ngành','Cần góp ý về đề cương và hướng thiết kế CSDL cho website đăng ký tư vấn học tập.','approved','https://meet.google.com/tvu-advising-001',NULL,'Đã duyệt, chuẩn bị slide đề cương trước khi họp.','2026-12-23 08:27:11','2026-12-24 08:27:11','2026-12-24 08:27:11'),(2,'APT-2026-0002',6,1,1,NULL,'2026-12-26','10:00:00','11:30:00','Hỗ trợ triển khai Laravel trên Docker','Cấu hình Nginx, PHP-FPM và kết nối MySQL trong container.','pending',NULL,NULL,NULL,NULL,'2026-12-24 08:27:11','2026-12-24 08:27:11'),(3,'APT-2026-0003',5,2,2,NULL,'2026-12-21','14:00:00','15:30:00','Tư vấn thiết kế ERD','Rà soát quan hệ giữa các bảng và khóa ngoại.','rejected',NULL,'Khung giờ này trùng lịch họp khoa, vui lòng chọn ca khác.',NULL,NULL,'2026-12-24 08:27:11','2026-12-24 08:27:11'),(4,'APT-2026-0004',6,2,3,NULL,'2026-12-17','08:00:00','09:30:00','Review sơ đồ Use Case','Kiểm tra luồng phân quyền student/lecturer/admin.','completed','https://meet.google.com/tvu-advising-002',NULL,NULL,NULL,'2026-12-24 08:27:12','2026-12-24 08:27:12');
/*!40000 ALTER TABLE `appointments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `backup_logs`
--

DROP TABLE IF EXISTS `backup_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `backup_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `target` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'database',
  `file_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_size` bigint unsigned DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'success',
  `performed_by` bigint unsigned DEFAULT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `backup_logs_performed_by_foreign` (`performed_by`),
  CONSTRAINT `backup_logs_performed_by_foreign` FOREIGN KEY (`performed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `backup_logs`
--

LOCK TABLES `backup_logs` WRITE;
/*!40000 ALTER TABLE `backup_logs` DISABLE KEYS */;
INSERT INTO `backup_logs` VALUES (1,'backup','database','academic_advising_sample.sql',24576,'success',1,'Bản sao lưu dữ liệu mẫu phục vụ demo đồ án.','2026-12-24 08:27:12','2026-12-24 08:27:12');
/*!40000 ALTER TABLE `backup_logs` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_12_24_000001_create_advisor_profiles_table',1),(5,'2026_12_24_000002_create_advising_topics_table',1),(6,'2026_12_24_000003_create_advisor_topic_table',1),(7,'2026_12_24_000004_create_advisor_availabilities_table',1),(8,'2026_12_24_000005_create_appointments_table',1),(9,'2026_12_24_000006_create_appointment_status_logs_table',1),(10,'2026_12_24_000007_create_backup_logs_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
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
  `role` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'student',
  `student_code` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `department` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_student_code_unique` (`student_code`),
  KEY `users_role_index` (`role`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Quản trị viên','admin@tvu.edu.vn',NULL,'$2y$12$xgJHsBhxIG26FmkVJd0.0udAKYY8c6GzCczCJlGYNqvPP1n34wmT.','admin',NULL,NULL,'Khoa Kỹ thuật và Công nghệ',NULL,'2026-12-24 08:27:10','2026-12-24 08:27:10'),(2,'Nguyễn Hoàng Duy Thiện','thiennhd@tvu.edu.vn',NULL,'$2y$12$xgJHsBhxIG26FmkVJd0.0udAKYY8c6GzCczCJlGYNqvPP1n34wmT.','lecturer',NULL,NULL,'Khoa Kỹ thuật và Công nghệ',NULL,'2026-12-24 08:27:10','2026-12-24 08:27:10'),(3,'Trần Thị Lan','lantt@tvu.edu.vn',NULL,'$2y$12$xgJHsBhxIG26FmkVJd0.0udAKYY8c6GzCczCJlGYNqvPP1n34wmT.','lecturer',NULL,NULL,'Khoa Kỹ thuật và Công nghệ',NULL,'2026-12-24 08:27:10','2026-12-24 08:27:10'),(4,'Nguyễn Văn Minh','minhnv@tvu.edu.vn',NULL,'$2y$12$xgJHsBhxIG26FmkVJd0.0udAKYY8c6GzCczCJlGYNqvPP1n34wmT.','lecturer',NULL,NULL,'Khoa Kỹ thuật và Công nghệ',NULL,'2026-12-24 08:27:10','2026-12-24 08:27:10'),(5,'Nguyễn Thị Trúc Hà','170123701@tvu.edu.vn',NULL,'$2y$12$xgJHsBhxIG26FmkVJd0.0udAKYY8c6GzCczCJlGYNqvPP1n34wmT.','student','170123701',NULL,'DX23TT12',NULL,'2026-12-24 08:27:10','2026-12-24 08:27:10'),(6,'Lê Văn Bình','170123702@tvu.edu.vn',NULL,'$2y$12$xgJHsBhxIG26FmkVJd0.0udAKYY8c6GzCczCJlGYNqvPP1n34wmT.','student','170123702',NULL,'DX23TT12',NULL,'2026-12-24 08:27:10','2026-12-24 08:27:10'),(7,'Phạm Thị Chiều','170123703@tvu.edu.vn',NULL,'$2y$12$xgJHsBhxIG26FmkVJd0.0udAKYY8c6GzCczCJlGYNqvPP1n34wmT.','student','170123703',NULL,'DX23TT12',NULL,'2026-12-24 08:27:10','2026-12-24 08:27:10');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'academic_advising'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-24  8:27:12
