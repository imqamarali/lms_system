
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
DROP TABLE IF EXISTS `activitylogs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `activitylogs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `activity` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `activitytype` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `refid` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `module` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `uid` int DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `additional_data` text COLLATE utf8mb4_unicode_ci,
  `date` date DEFAULT NULL,
  `datetime` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_uid` (`uid`),
  KEY `idx_date` (`date`),
  KEY `idx_datetime` (`datetime`),
  KEY `idx_module` (`module`),
  KEY `idx_activitytype` (`activitytype`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `admission_inquiry`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `admission_inquiry` (
  `id` int NOT NULL AUTO_INCREMENT,
  `session_id` int DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(15) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_general_ci,
  `description` text COLLATE utf8mb4_general_ci,
  `note` text COLLATE utf8mb4_general_ci,
  `date` date NOT NULL,
  `follow_up_date` date NOT NULL,
  `assigned` int DEFAULT NULL,
  `reference` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `source` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `class` int DEFAULT NULL,
  `status` varchar(200) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `no_of_child` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `session_id` (`session_id`),
  KEY `fk_admission_inquiry_school` (`school_id`),
  CONSTRAINT `admission_inquiry_ibfk_1` FOREIGN KEY (`session_id`) REFERENCES `session` (`session_id`) ON DELETE CASCADE,
  CONSTRAINT `fk_admission_inquiry_school` FOREIGN KEY (`school_id`) REFERENCES `school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `api_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `api_settings` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `school_id` int NOT NULL,
  `setting_key` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `setting_value` text COLLATE utf8mb4_unicode_ci,
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_school_setting` (`school_id`,`setting_key`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `api_test_results`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `api_test_results` (
  `id` int NOT NULL AUTO_INCREMENT,
  `api_name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `test_status` enum('success','failed','pending') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `response_time` int DEFAULT NULL COMMENT 'Response time in milliseconds',
  `error_message` text COLLATE utf8mb4_unicode_ci,
  `tested_by` int DEFAULT NULL,
  `tested_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_api_name` (`api_name`),
  KEY `idx_tested_at` (`tested_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Stores API connection test results';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `attendance`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `attendance` (
  `id` int NOT NULL AUTO_INCREMENT,
  `student_id` int NOT NULL,
  `class_id` int NOT NULL,
  `section_id` int DEFAULT NULL,
  `period_id` int DEFAULT NULL COMMENT 'Time period ID when attendance was marked',
  `attendance_date` date NOT NULL,
  `status` enum('present','absent','late','excused') COLLATE utf8mb4_unicode_ci DEFAULT 'present',
  `remarks` text COLLATE utf8mb4_unicode_ci,
  `marked_by` int DEFAULT NULL,
  `school_id` int NOT NULL,
  `session_id` int NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_attendance` (`student_id`,`attendance_date`,`period_id`,`school_id`,`session_id`),
  KEY `idx_student` (`student_id`),
  KEY `idx_class_section` (`class_id`,`section_id`),
  KEY `idx_period` (`period_id`),
  KEY `idx_date` (`attendance_date`),
  KEY `idx_school_session` (`school_id`,`session_id`),
  KEY `idx_status` (`status`),
  KEY `idx_date_class` (`attendance_date`,`class_id`),
  KEY `idx_date_range` (`attendance_date`,`school_id`,`session_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `attendance_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `attendance_settings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `school_id` int NOT NULL,
  `working_days` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT '1,2,3,4,5,6',
  `attendance_required` tinyint(1) DEFAULT '1',
  `late_threshold_minutes` int DEFAULT '15',
  `minimum_attendance_percentage` decimal(5,2) DEFAULT '75.00',
  `notify_on_absent` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `attendance_statistics`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `attendance_statistics` (
  `id` int NOT NULL AUTO_INCREMENT,
  `student_id` int NOT NULL,
  `class_id` int NOT NULL,
  `section_id` int DEFAULT NULL,
  `month` int NOT NULL,
  `year` int NOT NULL,
  `total_days` int DEFAULT '0',
  `present_days` int DEFAULT '0',
  `absent_days` int DEFAULT '0',
  `late_days` int DEFAULT '0',
  `excused_days` int DEFAULT '0',
  `attendance_percentage` decimal(5,2) DEFAULT '0.00',
  `school_id` int NOT NULL,
  `session_id` int NOT NULL,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_student_month` (`student_id`,`class_id`,`month`,`year`,`school_id`,`session_id`),
  KEY `idx_student` (`student_id`),
  KEY `idx_class_section` (`class_id`,`section_id`),
  KEY `idx_month_year` (`month`,`year`),
  KEY `idx_school_session` (`school_id`,`session_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `bank_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bank_details` (
  `bank_id` int NOT NULL AUTO_INCREMENT,
  `staff_id` int NOT NULL,
  `account_title` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `account_no` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `bank_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `fsc_code` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `bank_branch` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`bank_id`),
  KEY `fk_bank_details_school` (`school_id`),
  CONSTRAINT `fk_bank_details_school` FOREIGN KEY (`school_id`) REFERENCES `school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `blood_groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `blood_groups` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(3) COLLATE utf8mb4_general_ci NOT NULL,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`),
  KEY `fk_blood_groups_school` (`school_id`),
  CONSTRAINT `fk_blood_groups_school` FOREIGN KEY (`school_id`) REFERENCES `school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `books`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `books` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `book_number` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `isbn_number` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `publisher` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `author` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `subject` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `rack_number` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `qty` int DEFAULT '0',
  `available` int DEFAULT '0',
  `book_price` decimal(10,2) DEFAULT NULL,
  `post_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `book_number` (`book_number`),
  UNIQUE KEY `isbn_number` (`isbn_number`),
  KEY `fk_books_school` (`school_id`),
  CONSTRAINT `fk_books_school` FOREIGN KEY (`school_id`) REFERENCES `school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `chat_conversations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `chat_conversations` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user1_id` int NOT NULL COMMENT 'First participant',
  `user2_id` int NOT NULL COMMENT 'Second participant',
  `last_message_id` int DEFAULT NULL,
  `last_message_time` timestamp NULL DEFAULT NULL,
  `school_id` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_conversation` (`user1_id`,`user2_id`,`school_id`),
  KEY `user1_id` (`user1_id`),
  KEY `user2_id` (`user2_id`),
  KEY `school_id` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `chat_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `chat_messages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `conversation_id` int NOT NULL,
  `sender_id` int NOT NULL,
  `receiver_id` int NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci,
  `file_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_type` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message_type` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'text',
  `whatsapp_sent` tinyint(1) DEFAULT '0' COMMENT 'Whether message was sent via WhatsApp',
  `whatsapp_status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp_message_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'WhatsApp message ID from API response',
  `file_path` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT '0',
  `read_at` timestamp NULL DEFAULT NULL,
  `is_deleted_by_sender` tinyint(1) DEFAULT '0',
  `is_deleted_by_receiver` tinyint(1) DEFAULT '0',
  `school_id` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `conversation_id` (`conversation_id`),
  KEY `sender_id` (`sender_id`),
  KEY `receiver_id` (`receiver_id`),
  KEY `school_id` (`school_id`),
  KEY `created_at` (`created_at`),
  KEY `idx_file_type` (`file_type`),
  KEY `idx_whatsapp_sent` (`whatsapp_sent`),
  KEY `idx_whatsapp_status` (`whatsapp_status`),
  CONSTRAINT `fk_messages_conversation` FOREIGN KEY (`conversation_id`) REFERENCES `chat_conversations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `chat_user_status`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `chat_user_status` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `is_online` tinyint(1) DEFAULT '0',
  `last_seen` timestamp NULL DEFAULT NULL,
  `school_id` int NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`,`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `class_notes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `class_notes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `class_id` int NOT NULL COMMENT 'Reference to classes table',
  `section_id` int DEFAULT NULL COMMENT 'Optional section reference - NULL means for all sections',
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Title/name of the note',
  `description` text COLLATE utf8mb4_unicode_ci COMMENT 'Optional description of the note',
  `file_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Original filename',
  `file_path` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Path to uploaded file',
  `file_size` int DEFAULT NULL COMMENT 'File size in bytes',
  `file_type` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'File extension (pdf, doc, etc.)',
  `uploaded_by_id` int DEFAULT NULL COMMENT 'User ID who uploaded the note',
  `school_id` int NOT NULL COMMENT 'School reference',
  `session_id` int NOT NULL COMMENT 'Academic session reference',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP COMMENT 'Upload timestamp',
  PRIMARY KEY (`id`),
  KEY `idx_class` (`class_id`),
  KEY `idx_section` (`section_id`),
  KEY `idx_school_session` (`school_id`,`session_id`),
  KEY `idx_uploaded_by` (`uploaded_by_id`),
  KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Stores class notes and study materials uploaded by teachers';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `class_sections`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `class_sections` (
  `id` int NOT NULL AUTO_INCREMENT,
  `class_id` int NOT NULL COMMENT 'Reference to classes table',
  `section_id` int NOT NULL COMMENT 'Reference to sections table',
  `is_active` tinyint(1) DEFAULT '1' COMMENT 'Whether this mapping is active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_class_section` (`class_id`,`section_id`,`school_id`),
  KEY `idx_class_id` (`class_id`),
  KEY `idx_section_id` (`section_id`),
  KEY `idx_school_id` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `class_students`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `class_students` (
  `id` int NOT NULL AUTO_INCREMENT,
  `student_id` int NOT NULL,
  `class_id` int NOT NULL,
  `section_id` int DEFAULT NULL,
  `school_id` int NOT NULL,
  `session_id` int NOT NULL,
  `assigned_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_student_assignment` (`student_id`,`school_id`,`session_id`),
  KEY `idx_class_id` (`class_id`),
  KEY `idx_section_id` (`section_id`),
  KEY `idx_school_session` (`school_id`,`session_id`),
  KEY `idx_student_id` (`student_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `class_teachers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `class_teachers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `class_id` int NOT NULL,
  `section_id` int NOT NULL,
  `teacher_ids` text COLLATE utf8mb4_general_ci COMMENT 'Comma-separated teacher IDs or JSON array',
  `session_id` int NOT NULL,
  `description` varchar(256) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `session_id` (`session_id`),
  KEY `class_id` (`class_id`),
  KEY `section_id` (`section_id`),
  KEY `fk_class_teachers_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `classes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `classes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `class_name` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `class_code` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `total_seats` int DEFAULT NULL,
  `assets` text COLLATE utf8mb4_general_ci,
  `description` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_classes_school` (`school_id`),
  CONSTRAINT `fk_classes_school` FOREIGN KEY (`school_id`) REFERENCES `school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `complaint_type`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `complaint_type` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_complaint_type_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `complaints`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `complaints` (
  `id` int NOT NULL AUTO_INCREMENT,
  `complaint_type` int NOT NULL,
  `source_id` int NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `date` date NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `action_taken` text COLLATE utf8mb4_general_ci,
  `assigned` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `note` text COLLATE utf8mb4_general_ci,
  `file_path` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `session_id` int NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `complaint_type` (`complaint_type`),
  KEY `source_id` (`source_id`),
  KEY `session_id` (`session_id`),
  KEY `fk_complaints_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `contract_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `contract_types` (
  `contract_id` int NOT NULL AUTO_INCREMENT,
  `type_name` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`contract_id`),
  UNIQUE KEY `type_name` (`type_name`),
  KEY `fk_contract_types_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `course_enrollments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `course_enrollments` (
  `enrollment_id` int NOT NULL AUTO_INCREMENT,
  `course_id` int NOT NULL,
  `student_id` int DEFAULT NULL,
  `guest_email` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `guest_name` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `enrollment_type` enum('student','guest') COLLATE utf8mb4_general_ci DEFAULT 'student',
  `enrollment_date` datetime DEFAULT CURRENT_TIMESTAMP,
  `enrolled_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `completion_percentage` decimal(5,2) DEFAULT '0.00',
  `status` enum('enrolled','completed','dropped','suspended') COLLATE utf8mb4_general_ci DEFAULT 'enrolled',
  `subscription_status` enum('active','expired','cancelled') COLLATE utf8mb4_general_ci DEFAULT 'active',
  `subscription_start` date DEFAULT NULL,
  `subscription_end` date DEFAULT NULL,
  `session_id` int DEFAULT NULL,
  `school_id` int NOT NULL,
  `created_by` int DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`enrollment_id`),
  KEY `course_id` (`course_id`),
  KEY `student_id` (`student_id`),
  KEY `session_id` (`session_id`),
  KEY `school_id` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `course_modules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `course_modules` (
  `module_id` int NOT NULL AUTO_INCREMENT,
  `course_id` int NOT NULL,
  `module_title` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `module_description` text COLLATE utf8mb4_general_ci,
  `module_order` int DEFAULT '0',
  `duration_minutes` int DEFAULT NULL,
  `video_url` text COLLATE utf8mb4_general_ci,
  `materials` text COLLATE utf8mb4_general_ci,
  `is_free` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`module_id`),
  KEY `course_id` (`course_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `course_progress`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `course_progress` (
  `progress_id` int NOT NULL AUTO_INCREMENT,
  `enrollment_id` int NOT NULL,
  `module_id` int NOT NULL,
  `completion_status` enum('not_started','in_progress','completed') COLLATE utf8mb4_general_ci DEFAULT 'not_started',
  `progress_percentage` decimal(5,2) DEFAULT '0.00',
  `last_accessed` datetime DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`progress_id`),
  KEY `enrollment_id` (`enrollment_id`),
  KEY `module_id` (`module_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `course_subscriptions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `course_subscriptions` (
  `subscription_id` int NOT NULL AUTO_INCREMENT,
  `enrollment_id` int NOT NULL,
  `subscription_plan` enum('monthly','quarterly','yearly','lifetime') COLLATE utf8mb4_general_ci DEFAULT 'monthly',
  `amount_paid` decimal(10,2) DEFAULT '0.00',
  `payment_status` enum('pending','paid','failed','refunded') COLLATE utf8mb4_general_ci DEFAULT 'pending',
  `payment_date` datetime DEFAULT NULL,
  `payment_method` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `transaction_id` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `auto_renew` tinyint(1) DEFAULT '0',
  `status` enum('active','expired','cancelled') COLLATE utf8mb4_general_ci DEFAULT 'active',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`subscription_id`),
  KEY `enrollment_id` (`enrollment_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `crm_accounts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `crm_accounts` (
  `account_id` int NOT NULL AUTO_INCREMENT,
  `account_code` varchar(50) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Unique account identifier',
  `account_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `account_type` enum('customer','prospect','partner','competitor','vendor','other') COLLATE utf8mb4_general_ci DEFAULT 'customer',
  `account_status` enum('active','inactive','lost') COLLATE utf8mb4_general_ci DEFAULT 'active',
  `industry` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `website` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `phone` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `fax` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `annual_revenue` decimal(15,2) DEFAULT NULL,
  `employees_count` int DEFAULT NULL,
  `billing_address` text COLLATE utf8mb4_general_ci,
  `billing_city` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `billing_state` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `billing_country` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `billing_zip_code` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `shipping_address` text COLLATE utf8mb4_general_ci,
  `shipping_city` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `shipping_state` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `shipping_country` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `shipping_zip_code` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `parent_account_id` int DEFAULT NULL COMMENT 'Parent company',
  `description` text COLLATE utf8mb4_general_ci,
  `notes` text COLLATE utf8mb4_general_ci,
  `assigned_to` int DEFAULT NULL,
  `school_id` int NOT NULL,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `is_deleted` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`account_id`),
  UNIQUE KEY `account_code` (`account_code`),
  KEY `idx_account_type` (`account_type`),
  KEY `idx_assigned_to` (`assigned_to`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_parent_account` (`parent_account_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `crm_activities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `crm_activities` (
  `activity_id` int NOT NULL AUTO_INCREMENT,
  `activity_type` enum('task','call','meeting','email','note') COLLATE utf8mb4_general_ci NOT NULL,
  `subject` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `status` enum('not_started','in_progress','completed','deferred','waiting') COLLATE utf8mb4_general_ci DEFAULT 'not_started',
  `priority` enum('low','normal','high','urgent') COLLATE utf8mb4_general_ci DEFAULT 'normal',
  `due_date` datetime DEFAULT NULL,
  `completed_date` datetime DEFAULT NULL,
  `duration` int DEFAULT NULL COMMENT 'Duration in minutes',
  `location` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `related_to_type` enum('lead','contact','account','opportunity','case') COLLATE utf8mb4_general_ci DEFAULT NULL,
  `related_to_id` int DEFAULT NULL,
  `assigned_to` int DEFAULT NULL,
  `reminder_date` datetime DEFAULT NULL,
  `reminder_sent` tinyint(1) DEFAULT '0',
  `notes` text COLLATE utf8mb4_general_ci,
  `school_id` int NOT NULL,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `is_deleted` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`activity_id`),
  KEY `idx_activity_type` (`activity_type`),
  KEY `idx_status` (`status`),
  KEY `idx_assigned_to` (`assigned_to`),
  KEY `idx_due_date` (`due_date`),
  KEY `idx_related` (`related_to_type`,`related_to_id`),
  KEY `idx_school_id` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `crm_campaign_members`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `crm_campaign_members` (
  `member_id` int NOT NULL AUTO_INCREMENT,
  `campaign_id` int NOT NULL,
  `member_type` enum('lead','contact','account') COLLATE utf8mb4_unicode_ci NOT NULL,
  `member_entity_id` int NOT NULL,
  `member_status` enum('sent','responded','opened','clicked','bounced','unsubscribed') COLLATE utf8mb4_unicode_ci DEFAULT 'sent',
  `response_date` datetime DEFAULT NULL,
  `conversion_status` enum('not_converted','converted','opportunity_created','won','lost') COLLATE utf8mb4_unicode_ci DEFAULT 'not_converted',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `school_id` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`member_id`),
  KEY `campaign_id` (`campaign_id`),
  KEY `member_type_entity` (`member_type`,`member_entity_id`),
  KEY `member_status` (`member_status`),
  KEY `school_id` (`school_id`),
  KEY `idx_campaign_member` (`campaign_id`,`member_type`,`member_entity_id`),
  CONSTRAINT `fk_campaign_members_campaign` FOREIGN KEY (`campaign_id`) REFERENCES `crm_campaigns` (`campaign_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `crm_campaigns`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `crm_campaigns` (
  `campaign_id` int NOT NULL AUTO_INCREMENT,
  `campaign_code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `campaign_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `campaign_type` enum('email','sms','social','direct_mail','telemarketing','webinar','event','other') COLLATE utf8mb4_unicode_ci DEFAULT 'email',
  `campaign_status` enum('planning','active','paused','completed','cancelled') COLLATE utf8mb4_unicode_ci DEFAULT 'planning',
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `budget` decimal(15,2) DEFAULT NULL,
  `actual_cost` decimal(15,2) DEFAULT NULL,
  `expected_revenue` decimal(15,2) DEFAULT NULL,
  `actual_revenue` decimal(15,2) DEFAULT NULL,
  `target_audience` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `objectives` text COLLATE utf8mb4_unicode_ci,
  `total_leads` int DEFAULT '0',
  `total_contacts` int DEFAULT '0',
  `total_opportunities` int DEFAULT '0',
  `total_responses` int DEFAULT '0',
  `conversion_rate` decimal(5,2) DEFAULT '0.00',
  `roi` decimal(10,2) DEFAULT '0.00',
  `assigned_to` int DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `school_id` int NOT NULL,
  `is_deleted` tinyint(1) DEFAULT '0',
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`campaign_id`),
  UNIQUE KEY `campaign_code` (`campaign_code`),
  KEY `school_id` (`school_id`),
  KEY `assigned_to` (`assigned_to`),
  KEY `campaign_status` (`campaign_status`),
  KEY `campaign_type` (`campaign_type`),
  KEY `start_date` (`start_date`),
  KEY `end_date` (`end_date`),
  KEY `idx_school_status` (`school_id`,`campaign_status`,`is_deleted`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `crm_cases`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `crm_cases` (
  `case_id` int NOT NULL AUTO_INCREMENT,
  `case_number` varchar(50) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Unique case identifier',
  `subject` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `case_type` enum('question','problem','feature_request','complaint','other','support','inquiry','feedback','bug_report') COLLATE utf8mb4_general_ci DEFAULT 'question',
  `case_status` enum('new','in_progress','waiting_info','escalated','resolved','closed','open') COLLATE utf8mb4_general_ci DEFAULT 'new',
  `priority` enum('low','normal','high','critical','medium','urgent') COLLATE utf8mb4_general_ci DEFAULT 'normal',
  `contact_id` int DEFAULT NULL,
  `account_id` int DEFAULT NULL,
  `assigned_to` int DEFAULT NULL,
  `escalated_to` int DEFAULT NULL,
  `opened_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `closed_date` datetime DEFAULT NULL,
  `resolution` text COLLATE utf8mb4_general_ci,
  `resolution_time_hours` decimal(10,2) DEFAULT NULL,
  `customer_satisfaction` int DEFAULT NULL COMMENT 'Rating 1-5',
  `notes` text COLLATE utf8mb4_general_ci,
  `school_id` int NOT NULL,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `is_deleted` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`case_id`),
  UNIQUE KEY `case_number` (`case_number`),
  KEY `idx_case_status` (`case_status`),
  KEY `idx_priority` (`priority`),
  KEY `idx_contact_id` (`contact_id`),
  KEY `idx_assigned_to` (`assigned_to`),
  KEY `idx_school_id` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `crm_contacts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `crm_contacts` (
  `contact_id` int NOT NULL AUTO_INCREMENT,
  `contact_code` varchar(50) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Unique contact identifier',
  `first_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `last_name` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `phone` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `mobile` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `job_title` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `department` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `account_id` int DEFAULT NULL COMMENT 'Related company/account',
  `contact_type` enum('customer','prospect','partner','vendor','other') COLLATE utf8mb4_general_ci DEFAULT 'customer',
  `contact_status` enum('active','inactive','lost') COLLATE utf8mb4_general_ci DEFAULT 'active',
  `birth_date` date DEFAULT NULL,
  `address` text COLLATE utf8mb4_general_ci,
  `city` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `state` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `country` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `zip_code` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `linkedin_url` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `twitter_handle` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `facebook_url` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `notes` text COLLATE utf8mb4_general_ci,
  `assigned_to` int DEFAULT NULL,
  `lead_source` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `school_id` int NOT NULL,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `is_deleted` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`contact_id`),
  UNIQUE KEY `contact_code` (`contact_code`),
  KEY `idx_account_id` (`account_id`),
  KEY `idx_assigned_to` (`assigned_to`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `crm_documents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `crm_documents` (
  `document_id` int NOT NULL AUTO_INCREMENT,
  `document_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `category` enum('contract','proposal','invoice','report','presentation','agreement','policy','manual','brochure','certificate','letter','other','general') COLLATE utf8mb4_unicode_ci DEFAULT 'general',
  `file_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_path` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_size` bigint DEFAULT NULL COMMENT 'File size in bytes',
  `file_type` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'File extension',
  `related_to_type` enum('lead','contact','account','opportunity','campaign','case') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `related_to_id` int DEFAULT NULL,
  `is_public` tinyint(1) DEFAULT '0' COMMENT '1=public, 0=private',
  `download_count` int DEFAULT '0',
  `uploaded_by` int DEFAULT NULL,
  `version` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT '1.0',
  `tags` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `school_id` int NOT NULL,
  `is_deleted` tinyint(1) DEFAULT '0',
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`document_id`),
  KEY `school_id` (`school_id`),
  KEY `uploaded_by` (`uploaded_by`),
  KEY `category` (`category`),
  KEY `related_to` (`related_to_type`,`related_to_id`),
  KEY `is_public` (`is_public`),
  KEY `idx_school_category` (`school_id`,`category`,`is_deleted`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `crm_email_analytics`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `crm_email_analytics` (
  `analytics_id` int NOT NULL AUTO_INCREMENT,
  `email_id` int NOT NULL,
  `campaign_id` int DEFAULT NULL,
  `total_sent` int DEFAULT '0',
  `total_delivered` int DEFAULT '0',
  `total_opened` int DEFAULT '0',
  `total_clicked` int DEFAULT '0',
  `total_bounced` int DEFAULT '0',
  `total_unsubscribed` int DEFAULT '0',
  `open_rate` decimal(5,2) DEFAULT '0.00',
  `click_rate` decimal(5,2) DEFAULT '0.00',
  `bounce_rate` decimal(5,2) DEFAULT '0.00',
  `unsubscribe_rate` decimal(5,2) DEFAULT '0.00',
  `school_id` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`analytics_id`),
  KEY `idx_email_id` (`email_id`),
  KEY `idx_campaign_id` (`campaign_id`),
  KEY `idx_school_id` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Email Performance Analytics';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `crm_email_campaigns`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `crm_email_campaigns` (
  `campaign_id` int NOT NULL AUTO_INCREMENT,
  `campaign_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `campaign_type` enum('single','recurring','drip') COLLATE utf8mb4_unicode_ci DEFAULT 'single',
  `description` text COLLATE utf8mb4_unicode_ci,
  `status` enum('draft','active','paused','completed','cancelled') COLLATE utf8mb4_unicode_ci DEFAULT 'draft',
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `recurrence_pattern` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `target_audience` text COLLATE utf8mb4_unicode_ci,
  `email_template_id` int DEFAULT NULL,
  `school_id` int NOT NULL,
  `created_by` int NOT NULL,
  `updated_by` int DEFAULT NULL,
  `is_deleted` tinyint(1) DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`campaign_id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_campaign_type` (`campaign_type`),
  KEY `idx_status` (`status`),
  KEY `idx_created_by` (`created_by`),
  KEY `fk_campaigns_template` (`email_template_id`),
  CONSTRAINT `fk_campaigns_template` FOREIGN KEY (`email_template_id`) REFERENCES `crm_email_templates` (`template_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Email Campaign Management';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `crm_email_recipients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `crm_email_recipients` (
  `recipient_id` int NOT NULL AUTO_INCREMENT,
  `email_id` int NOT NULL,
  `recipient_email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `recipient_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `recipient_type` enum('lead','contact','account','custom') COLLATE utf8mb4_unicode_ci DEFAULT 'lead',
  `recipient_entity_id` int DEFAULT NULL,
  `status` enum('pending','sent','delivered','opened','clicked','bounced','failed','unsubscribed') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `sent_at` datetime DEFAULT NULL,
  `delivered_at` datetime DEFAULT NULL,
  `opened_at` datetime DEFAULT NULL,
  `clicked_at` datetime DEFAULT NULL,
  `bounced_at` datetime DEFAULT NULL,
  `unsubscribed_at` datetime DEFAULT NULL,
  `error_message` text COLLATE utf8mb4_unicode_ci,
  `school_id` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`recipient_id`),
  KEY `email_id` (`email_id`),
  KEY `recipient_email` (`recipient_email`),
  KEY `status` (`status`),
  KEY `school_id` (`school_id`),
  CONSTRAINT `fk_email_recipients_email` FOREIGN KEY (`email_id`) REFERENCES `crm_emails` (`email_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `crm_email_templates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `crm_email_templates` (
  `template_id` int NOT NULL AUTO_INCREMENT,
  `template_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `template_type` enum('welcome','follow_up','newsletter','promotional','notification','custom') COLLATE utf8mb4_unicode_ci DEFAULT 'custom',
  `is_active` tinyint(1) DEFAULT '1',
  `school_id` int NOT NULL,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`template_id`),
  KEY `school_id` (`school_id`),
  KEY `template_type` (`template_type`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `crm_emails`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `crm_emails` (
  `email_id` int NOT NULL AUTO_INCREMENT,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_body` text COLLATE utf8mb4_unicode_ci,
  `email_type` enum('campaign','newsletter','notification','promotional','transactional') COLLATE utf8mb4_unicode_ci DEFAULT 'campaign',
  `status` enum('draft','scheduled','sent','failed','cancelled') COLLATE utf8mb4_unicode_ci DEFAULT 'draft',
  `recipient_type` enum('leads','contacts','accounts','opportunities','custom') COLLATE utf8mb4_unicode_ci DEFAULT 'leads',
  `scheduled_at` datetime DEFAULT NULL,
  `sent_at` datetime DEFAULT NULL,
  `template_id` int DEFAULT NULL,
  `sent_by` int DEFAULT NULL,
  `total_recipients` int DEFAULT '0',
  `total_sent` int DEFAULT '0',
  `total_delivered` int DEFAULT '0',
  `total_opened` int DEFAULT '0',
  `total_clicked` int DEFAULT '0',
  `total_bounced` int DEFAULT '0',
  `total_unsubscribed` int DEFAULT '0',
  `school_id` int NOT NULL,
  `is_deleted` tinyint(1) DEFAULT '0',
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`email_id`),
  KEY `school_id` (`school_id`),
  KEY `sent_by` (`sent_by`),
  KEY `status` (`status`),
  KEY `email_type` (`email_type`),
  KEY `created_at` (`created_at`),
  KEY `idx_school_status` (`school_id`,`status`,`is_deleted`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `crm_leads`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `crm_leads` (
  `lead_id` int NOT NULL AUTO_INCREMENT,
  `lead_code` varchar(50) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Unique lead identifier',
  `first_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `last_name` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `phone` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `company_name` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `job_title` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `lead_source` enum('website','referral','social_media','email_campaign','cold_call','event','advertisement','other') COLLATE utf8mb4_general_ci DEFAULT 'website',
  `lead_status` enum('new','contacted','qualified','unqualified','converted','lost') COLLATE utf8mb4_general_ci DEFAULT 'new',
  `lead_score` int DEFAULT '0' COMMENT 'Lead scoring 0-100',
  `industry` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `country` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `state` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `city` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_general_ci,
  `zip_code` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `website` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `annual_revenue` decimal(15,2) DEFAULT NULL,
  `employees_count` int DEFAULT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `notes` text COLLATE utf8mb4_general_ci,
  `external_source` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `external_id` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `external_payload` longtext COLLATE utf8mb4_general_ci,
  `assigned_to` int DEFAULT NULL COMMENT 'User ID of assigned sales rep',
  `converted_to_contact_id` int DEFAULT NULL,
  `converted_to_account_id` int DEFAULT NULL,
  `converted_to_opportunity_id` int DEFAULT NULL,
  `converted_date` datetime DEFAULT NULL,
  `school_id` int NOT NULL,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `is_deleted` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`lead_id`),
  UNIQUE KEY `lead_code` (`lead_code`),
  UNIQUE KEY `idx_crm_leads_external_source_id` (`external_source`,`external_id`),
  KEY `idx_lead_status` (`lead_status`),
  KEY `idx_assigned_to` (`assigned_to`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `crm_notes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `crm_notes` (
  `note_id` int NOT NULL AUTO_INCREMENT,
  `related_to_type` enum('lead','contact','account','opportunity','case','campaign') COLLATE utf8mb4_general_ci NOT NULL,
  `related_to_id` int NOT NULL,
  `note_title` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `note_content` text COLLATE utf8mb4_general_ci NOT NULL,
  `is_private` tinyint(1) DEFAULT '0',
  `school_id` int NOT NULL,
  `created_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `is_deleted` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`note_id`),
  KEY `idx_related` (`related_to_type`,`related_to_id`),
  KEY `idx_school_id` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `crm_opportunities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `crm_opportunities` (
  `opportunity_id` int NOT NULL AUTO_INCREMENT,
  `opportunity_code` varchar(50) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Unique opportunity identifier',
  `opportunity_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `account_id` int DEFAULT NULL,
  `contact_id` int DEFAULT NULL,
  `amount` decimal(15,2) DEFAULT NULL,
  `expected_revenue` decimal(15,2) DEFAULT NULL,
  `stage` enum('prospecting','qualification','proposal','negotiation','closed_won','closed_lost') COLLATE utf8mb4_general_ci DEFAULT 'prospecting',
  `probability` int DEFAULT '0' COMMENT 'Win probability 0-100%',
  `expected_close_date` date DEFAULT NULL,
  `actual_close_date` date DEFAULT NULL,
  `lead_source` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `next_step` text COLLATE utf8mb4_general_ci,
  `opportunity_type` enum('new_business','existing_business','renewal') COLLATE utf8mb4_general_ci DEFAULT 'new_business',
  `campaign_id` int DEFAULT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `notes` text COLLATE utf8mb4_general_ci,
  `assigned_to` int DEFAULT NULL,
  `loss_reason` text COLLATE utf8mb4_general_ci,
  `school_id` int NOT NULL,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `is_deleted` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`opportunity_id`),
  UNIQUE KEY `opportunity_code` (`opportunity_code`),
  KEY `idx_stage` (`stage`),
  KEY `idx_account_id` (`account_id`),
  KEY `idx_assigned_to` (`assigned_to`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_expected_close_date` (`expected_close_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `crm_pipeline_stages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `crm_pipeline_stages` (
  `stage_id` int NOT NULL AUTO_INCREMENT,
  `stage_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `stage_code` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `stage_order` int NOT NULL,
  `probability` int DEFAULT '0' COMMENT 'Default win probability for this stage',
  `is_closed` tinyint(1) DEFAULT '0',
  `is_won` tinyint(1) DEFAULT '0',
  `color` varchar(7) COLLATE utf8mb4_general_ci DEFAULT '#3498db',
  `stage_icon` varchar(256) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `school_id` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`stage_id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_stage_order` (`stage_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `crm_record_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `crm_record_permissions` (
  `permission_id` int NOT NULL AUTO_INCREMENT,
  `role_id` int NOT NULL,
  `record_type` varchar(50) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'leads, contacts, accounts, opportunities, activities, cases, campaigns, emails, documents',
  `permission_level` enum('none','own','team','all') COLLATE utf8mb4_general_ci DEFAULT 'own' COMMENT 'none=no access, own=only assigned, team=team records, all=all records',
  `school_id` int DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`permission_id`),
  UNIQUE KEY `unique_role_record` (`role_id`,`record_type`,`school_id`),
  KEY `idx_role_id` (`role_id`),
  KEY `idx_record_type` (`record_type`),
  KEY `idx_school_id` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='CRM Record-Level Permissions';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `dashboard_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `dashboard_permissions` (
  `permission_id` int NOT NULL AUTO_INCREMENT,
  `role_id` int NOT NULL,
  `stat_type` varchar(50) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'students, teachers, classes, exams, fees_today, fees_month, outstanding, meetings, tickets, subjects, documents, attendance, recent_students, upcoming_exams, meetings_list, tickets_list, reports',
  `is_visible` tinyint(1) DEFAULT '1' COMMENT '0=hidden, 1=visible',
  `school_id` int DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`permission_id`),
  UNIQUE KEY `unique_role_stat` (`role_id`,`stat_type`,`school_id`),
  KEY `idx_role_id` (`role_id`),
  KEY `idx_school_id` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Dashboard visibility permissions for roles';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `departments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `departments` (
  `department_id` int NOT NULL AUTO_INCREMENT,
  `department_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`department_id`),
  KEY `fk_departments_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `designations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `designations` (
  `designation_id` int NOT NULL AUTO_INCREMENT,
  `designation_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`designation_id`),
  KEY `fk_designations_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `disabled_staff`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `disabled_staff` (
  `disable_id` int NOT NULL AUTO_INCREMENT,
  `staff_id` int NOT NULL,
  `dated` date NOT NULL,
  `disable_reason` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `comments` text COLLATE utf8mb4_general_ci,
  `session_id` int NOT NULL,
  `active_comments` text COLLATE utf8mb4_general_ci,
  `active_time` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`disable_id`),
  KEY `staff_id` (`staff_id`),
  KEY `session_id` (`session_id`),
  KEY `fk_disabled_staff_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `disabled_students`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `disabled_students` (
  `disable_id` int NOT NULL AUTO_INCREMENT,
  `student_id` int NOT NULL,
  `dated` datetime DEFAULT CURRENT_TIMESTAMP,
  `disable_reason` text COLLATE utf8mb4_general_ci,
  `comments` text COLLATE utf8mb4_general_ci,
  `session_id` int DEFAULT NULL,
  `active_comments` text COLLATE utf8mb4_general_ci,
  `active_time` datetime DEFAULT NULL,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`disable_id`),
  KEY `std_key` (`student_id`),
  KEY `sessions_key` (`session_id`),
  KEY `fk_disabled_students_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `divisions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `divisions` (
  `division_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `percentage_from` decimal(5,2) NOT NULL,
  `percentage_upto` decimal(5,2) NOT NULL,
  `session_id` int NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`division_id`),
  KEY `session_id` (`session_id`),
  KEY `fk_divisions_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `document_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `document_logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `document_id` int NOT NULL,
  `action` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'created, updated, deleted, downloaded, printed',
  `user_id` int DEFAULT NULL,
  `school_id` int NOT NULL,
  `details` text COLLATE utf8mb4_unicode_ci COMMENT 'JSON data with change details',
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_document` (`document_id`),
  KEY `idx_action` (`action`),
  KEY `idx_school` (`school_id`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Audit trail for document operations';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `documentation_folders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `documentation_folders` (
  `id` int NOT NULL AUTO_INCREMENT,
  `folder_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `color` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT '#3498db',
  `icon` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'fa-folder',
  `school_id` int NOT NULL,
  `session_id` int DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `document_type` enum('general','role_based') COLLATE utf8mb4_unicode_ci DEFAULT 'general' COMMENT 'Type of folder: general or role_based',
  `role_id` int DEFAULT NULL COMMENT 'Role ID for role-based folders',
  `assigned_user_id` int DEFAULT NULL COMMENT 'User ID assigned to this folder (for role-based)',
  `parent_id` int DEFAULT NULL COMMENT 'Parent folder ID for sub-folders',
  `visibility` enum('public','private') COLLATE utf8mb4_unicode_ci DEFAULT 'public' COMMENT 'Visibility: public (visible to all in role) or private (current user only)',
  PRIMARY KEY (`id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_created_at` (`created_at`),
  KEY `idx_folder_document_type` (`document_type`),
  KEY `idx_folder_role_id` (`role_id`),
  KEY `idx_folder_assigned_user_id` (`assigned_user_id`),
  KEY `idx_folder_parent_id` (`parent_id`),
  KEY `idx_folder_visibility` (`visibility`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `documentations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `documentations` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `file` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `folder_id` int DEFAULT NULL,
  `file_size` bigint DEFAULT '0',
  `file_type` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `school_id` int NOT NULL,
  `session_id` int DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `document_type` enum('general','role_based') COLLATE utf8mb4_unicode_ci DEFAULT 'general' COMMENT 'Type of document: general or role_based',
  `role_id` int DEFAULT NULL COMMENT 'Role ID for role-based documents',
  `assigned_user_id` int DEFAULT NULL COMMENT 'User ID assigned to this document (for role-based)',
  `visibility` enum('public','private') COLLATE utf8mb4_unicode_ci DEFAULT 'public' COMMENT 'Visibility: public (visible to all in role) or private (current user only)',
  PRIMARY KEY (`id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_folder_id` (`folder_id`),
  KEY `idx_school_folder` (`school_id`,`folder_id`),
  KEY `idx_created_at` (`created_at`),
  KEY `idx_document_type` (`document_type`),
  KEY `idx_role_id` (`role_id`),
  KEY `idx_assigned_user_id` (`assigned_user_id`),
  KEY `idx_document_visibility` (`visibility`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `documents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `documents` (
  `id` int NOT NULL AUTO_INCREMENT,
  `student_id` int NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `file` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `session_id` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `student_id` (`student_id`),
  KEY `sessions_idd` (`session_id`),
  KEY `fk_documents_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `exam`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `exam` (
  `exam_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `session_id` int NOT NULL,
  `exam_group_id` int NOT NULL,
  `subjects_included` int DEFAULT NULL,
  `publish_exam` tinyint(1) DEFAULT NULL,
  `publish_result` tinyint(1) DEFAULT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`exam_id`),
  KEY `session_id` (`session_id`),
  KEY `exam_group_id` (`exam_group_id`),
  KEY `fk_exam_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `exam_grades`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `exam_grades` (
  `exam_grade_id` int NOT NULL AUTO_INCREMENT,
  `exam_type_id` int NOT NULL DEFAULT '1',
  `grade_name` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `percent_from` decimal(5,2) NOT NULL,
  `percent_upto` decimal(5,2) NOT NULL,
  `grade_point` decimal(3,1) NOT NULL,
  `session_id` int NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`exam_grade_id`),
  KEY `exam_type_id` (`exam_type_id`),
  KEY `session_id` (`session_id`),
  KEY `fk_exam_grades_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `exam_grading_schemes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `exam_grading_schemes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `school_id` int NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `base_type` enum('percentage','marks','gpa') COLLATE utf8mb4_unicode_ci DEFAULT 'percentage',
  `is_default` tinyint(1) DEFAULT '0',
  `rules_json` longtext COLLATE utf8mb4_unicode_ci,
  `created_by` int DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_school_scheme` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `exam_groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `exam_groups` (
  `exam_group_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `no_of_exams` int DEFAULT NULL,
  `exam_type_id` int NOT NULL DEFAULT '1',
  `session_id` int NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`exam_group_id`),
  KEY `exam_type_id` (`exam_type_id`),
  KEY `session_id` (`session_id`),
  KEY `fk_exam_groups_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `exam_invigilators`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `exam_invigilators` (
  `id` int NOT NULL AUTO_INCREMENT,
  `exam_paper_id` int NOT NULL,
  `teacher_id` int NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_exam_paper` (`exam_paper_id`),
  CONSTRAINT `fk_invigilator_paper` FOREIGN KEY (`exam_paper_id`) REFERENCES `exam_papers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `exam_marks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `exam_marks` (
  `exam_marks_id` int NOT NULL AUTO_INCREMENT,
  `exam_id` int DEFAULT NULL,
  `student_exam_id` int DEFAULT NULL,
  `exam_subject_id` int DEFAULT NULL,
  `student_id` int DEFAULT NULL,
  `attendance` int DEFAULT '1',
  `marks` decimal(10,2) DEFAULT NULL,
  `comments` text COLLATE utf8mb4_general_ci,
  `status` varchar(256) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`exam_marks_id`),
  KEY `exam_id` (`exam_id`),
  KEY `student_exam_id` (`student_exam_id`),
  KEY `exam_subject_id` (`exam_subject_id`),
  KEY `student_id` (`student_id`),
  KEY `fk_exam_marks_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `exam_papers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `exam_papers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `exam_id` int NOT NULL,
  `school_id` int NOT NULL,
  `session_id` int NOT NULL,
  `class_id` int NOT NULL,
  `section_id` int DEFAULT NULL,
  `subject_id` int NOT NULL,
  `subject_group_id` int DEFAULT NULL,
  `exam_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `room` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_marks` decimal(6,2) DEFAULT '100.00',
  `passing_marks` decimal(6,2) DEFAULT '33.00',
  `syllabus` text COLLATE utf8mb4_unicode_ci,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `attachments_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `created_by` int DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_exam` (`exam_id`),
  KEY `idx_timetable` (`school_id`,`session_id`,`class_id`,`section_id`),
  CONSTRAINT `fk_exam_papers_exam` FOREIGN KEY (`exam_id`) REFERENCES `exams` (`id`) ON DELETE CASCADE,
  CONSTRAINT `exam_papers_chk_1` CHECK (json_valid(`attachments_json`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `exam_passing_criteria`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `exam_passing_criteria` (
  `id` int NOT NULL AUTO_INCREMENT,
  `school_id` int NOT NULL,
  `exam_type_id` int DEFAULT NULL,
  `class_id` int DEFAULT NULL,
  `subject_id` int DEFAULT NULL,
  `min_marks` decimal(6,2) DEFAULT NULL,
  `min_percentage` decimal(5,2) DEFAULT NULL,
  `min_grade` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_by` int DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_school_criteria` (`school_id`),
  KEY `idx_exam_type_criteria` (`exam_type_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `exam_patterns`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `exam_patterns` (
  `id` int NOT NULL AUTO_INCREMENT,
  `school_id` int NOT NULL,
  `exam_type_id` int DEFAULT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `total_marks` decimal(6,2) DEFAULT NULL,
  `total_duration` int DEFAULT NULL,
  `sections_json` longtext COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) DEFAULT '1',
  `created_by` int DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_school_pattern` (`school_id`),
  KEY `idx_exam_type_pattern` (`exam_type_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `exam_remarks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `exam_remarks` (
  `exam_remarks_id` int NOT NULL AUTO_INCREMENT,
  `exam_group_id` int NOT NULL,
  `exam_id` int NOT NULL,
  `student_exam_id` int NOT NULL,
  `student_id` int NOT NULL,
  `remarks` text COLLATE utf8mb4_general_ci,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`exam_remarks_id`),
  KEY `exam_group_id` (`exam_group_id`),
  KEY `exam_id` (`exam_id`),
  KEY `student_exam_id` (`student_exam_id`),
  KEY `student_key_ibfk_4` (`student_id`),
  KEY `fk_exam_remarks_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `exam_results`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `exam_results` (
  `id` int NOT NULL AUTO_INCREMENT,
  `exam_id` int NOT NULL,
  `exam_paper_id` int DEFAULT NULL,
  `school_id` int NOT NULL,
  `session_id` int NOT NULL,
  `student_id` int NOT NULL,
  `obtained_marks` decimal(6,2) DEFAULT NULL,
  `grade` varchar(5) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remarks` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_absent` tinyint(1) DEFAULT '0',
  `added_by` int DEFAULT NULL,
  `added_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_unique_result` (`exam_id`,`exam_paper_id`,`student_id`),
  KEY `idx_exam_student` (`exam_id`,`student_id`),
  KEY `fk_exam_results_paper` (`exam_paper_id`),
  CONSTRAINT `fk_exam_results_exam` FOREIGN KEY (`exam_id`) REFERENCES `exams` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_exam_results_paper` FOREIGN KEY (`exam_paper_id`) REFERENCES `exam_papers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `exam_student`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `exam_student` (
  `student_exam_id` int NOT NULL AUTO_INCREMENT,
  `exam_id` int NOT NULL,
  `student_id` int NOT NULL,
  `class_id` int NOT NULL,
  `section_id` int NOT NULL,
  `session_id` int NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`student_exam_id`),
  KEY `exam_id` (`exam_id`),
  KEY `student_id` (`student_id`),
  KEY `class_id` (`class_id`),
  KEY `section_id` (`section_id`),
  KEY `session_id` (`session_id`),
  KEY `fk_exam_student_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `exam_student_assignments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `exam_student_assignments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `exam_paper_id` int NOT NULL,
  `student_id` int NOT NULL,
  `seat_number` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `row_number` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_assignment` (`exam_paper_id`,`student_id`),
  CONSTRAINT `fk_exam_assignment_paper` FOREIGN KEY (`exam_paper_id`) REFERENCES `exam_papers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `exam_subjects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `exam_subjects` (
  `exam_subject_id` int NOT NULL AUTO_INCREMENT,
  `exam_id` int NOT NULL,
  `subject_id` int NOT NULL,
  `exam_date` date NOT NULL,
  `start_time` time NOT NULL,
  `duration` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `credit_hours` int NOT NULL,
  `room_no` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `marks_max` int NOT NULL,
  `marks_min` int NOT NULL,
  `file_uploaded` varchar(256) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`exam_subject_id`),
  KEY `exam_id` (`exam_id`),
  KEY `subject_id` (`subject_id`),
  KEY `fk_exam_subjects_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `exam_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `exam_types` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `code` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `color` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `default_duration` int DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `created_by` int DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_exam_types_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `exams`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `exams` (
  `id` int NOT NULL AUTO_INCREMENT,
  `school_id` int NOT NULL,
  `session_id` int NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `exam_type` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `academic_term` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `status` enum('draft','scheduled','ongoing','completed','evaluations','archived') COLLATE utf8mb4_unicode_ci DEFAULT 'draft',
  `total_papers` int DEFAULT '0',
  `published_at` datetime DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_school_session` (`school_id`,`session_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `expense_head`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `expense_head` (
  `expense_head_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`expense_head_id`),
  KEY `fk_expense_head_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `expense_list`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `expense_list` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `invoice_number` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `expense_date` date NOT NULL,
  `expense_head` int NOT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `session_id` int NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `expense_head` (`expense_head`),
  KEY `session_id` (`session_id`),
  KEY `fk_expense_list_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fee_carry_forward_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `fee_carry_forward_log` (
  `log_id` int NOT NULL AUTO_INCREMENT,
  `from_session_id` int NOT NULL,
  `to_session_id` int NOT NULL,
  `total_students` int DEFAULT '0',
  `total_amount_carried` decimal(10,2) DEFAULT '0.00',
  `status` enum('pending','processing','completed','failed') COLLATE utf8mb4_general_ci DEFAULT 'pending',
  `processed_by` int NOT NULL,
  `started_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `error_log` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`log_id`),
  KEY `idx_from_session` (`from_session_id`),
  KEY `idx_to_session` (`to_session_id`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fee_discount`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `fee_discount` (
  `discount_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `discount_code` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `discount_type` enum('percentage','fixed') COLLATE utf8mb4_general_ci DEFAULT 'percentage',
  `discount_value` decimal(10,2) NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `session_id` int DEFAULT NULL,
  `valid_from` date DEFAULT NULL,
  `valid_to` date DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `school_id` int NOT NULL DEFAULT '1',
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`discount_id`),
  UNIQUE KEY `discount_code` (`discount_code`),
  KEY `idx_active` (`is_active`),
  KEY `idx_session` (`session_id`),
  KEY `idx_code` (`discount_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fee_generation_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `fee_generation_log` (
  `generation_id` int NOT NULL AUTO_INCREMENT,
  `session_id` int NOT NULL,
  `school_id` int NOT NULL,
  `start_month` int NOT NULL,
  `start_year` int NOT NULL,
  `end_month` int NOT NULL,
  `end_year` int NOT NULL,
  `generated_count` int NOT NULL DEFAULT '0',
  `skipped_count` int NOT NULL DEFAULT '0',
  `months_processed` int NOT NULL DEFAULT '0',
  `classes_processed` text COLLATE utf8mb4_unicode_ci COMMENT 'Comma-separated list of classes',
  `generated_months` text COLLATE utf8mb4_unicode_ci COMMENT 'Comma-separated list of months in YYYY-MM format',
  `created_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`generation_id`),
  KEY `idx_session_id` (`session_id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_created_at` (`created_at`),
  KEY `idx_session_created` (`session_id`,`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fee_group`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `fee_group` (
  `fee_group_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `session_id` int DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `school_id` int NOT NULL DEFAULT '1',
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`fee_group_id`),
  KEY `idx_active` (`is_active`),
  KEY `idx_session` (`session_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fee_installments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `fee_installments` (
  `installment_id` int NOT NULL AUTO_INCREMENT,
  `fee_structure_id` int NOT NULL,
  `installment_number` int NOT NULL,
  `installment_name` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'e.g., "First Installment"',
  `amount` decimal(10,2) NOT NULL,
  `due_date` date NOT NULL,
  `paid_amount` decimal(10,2) DEFAULT '0.00',
  `fine_amount` decimal(10,2) DEFAULT '0.00',
  `paid_date` date DEFAULT NULL,
  `status` enum('pending','paid','partial','overdue') COLLATE utf8mb4_general_ci DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`installment_id`),
  UNIQUE KEY `unique_structure_number` (`fee_structure_id`,`installment_number`),
  KEY `idx_status` (`status`),
  KEY `idx_due_date` (`due_date`),
  CONSTRAINT `fee_installments_ibfk_1` FOREIGN KEY (`fee_structure_id`) REFERENCES `fee_structure` (`fee_structure_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fee_master`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `fee_master` (
  `fee_master_id` int NOT NULL AUTO_INCREMENT,
  `fee_group_id` int NOT NULL,
  `name` varchar(200) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `session_id` int NOT NULL,
  `school_id` int DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `is_deleted` tinyint(1) DEFAULT '0',
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`fee_master_id`),
  KEY `fee_group_id` (`fee_group_id`),
  KEY `idx_active` (`is_active`),
  KEY `idx_deleted` (`is_deleted`),
  KEY `idx_session` (`session_id`),
  KEY `idx_school` (`school_id`),
  CONSTRAINT `fee_master_ibfk_1` FOREIGN KEY (`fee_group_id`) REFERENCES `fee_group` (`fee_group_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fee_master_codes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `fee_master_codes` (
  `fee_master_codes_id` int NOT NULL AUTO_INCREMENT,
  `fee_master_id` int NOT NULL,
  `fee_type_id` int NOT NULL,
  `amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `due_day` int DEFAULT NULL,
  `fine_type` enum('none','percentage','fixed') COLLATE utf8mb4_general_ci DEFAULT 'none',
  `fine_value` decimal(10,2) DEFAULT '0.00',
  `grace_period_days` int DEFAULT '0' COMMENT 'Days before fine applies',
  `is_active` tinyint(1) DEFAULT '1',
  `is_deleted` tinyint(1) DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`fee_master_codes_id`),
  UNIQUE KEY `unique_master_type` (`fee_master_id`,`fee_type_id`),
  KEY `fee_type_id` (`fee_type_id`),
  KEY `idx_active` (`is_active`),
  KEY `idx_deleted` (`is_deleted`),
  CONSTRAINT `fee_master_codes_ibfk_1` FOREIGN KEY (`fee_master_id`) REFERENCES `fee_master` (`fee_master_id`) ON DELETE CASCADE,
  CONSTRAINT `fee_master_codes_ibfk_2` FOREIGN KEY (`fee_type_id`) REFERENCES `fee_type` (`fee_type_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fee_payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `fee_payments` (
  `payment_id` int NOT NULL AUTO_INCREMENT,
  `receipt_number` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `transaction_id` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `student_id` int NOT NULL,
  `fee_structure_id` int NOT NULL,
  `fee_master_codes_id` int DEFAULT NULL COMMENT 'Specific fee type paid',
  `installment_id` int DEFAULT NULL COMMENT 'If paying installment',
  `payment_date` date NOT NULL,
  `fee_month` date DEFAULT NULL COMMENT 'Month for which fee was paid',
  `payment_time` time DEFAULT NULL,
  `amount_paid` decimal(10,2) NOT NULL,
  `discount_applied` decimal(10,2) DEFAULT '0.00',
  `fine_applied` decimal(10,2) DEFAULT '0.00',
  `balance_before` decimal(10,2) DEFAULT '0.00',
  `balance_after` decimal(10,2) DEFAULT '0.00',
  `payment_mode` enum('cash','cheque','bank_transfer','online','card','other') COLLATE utf8mb4_general_ci DEFAULT 'cash',
  `gateway` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `cheque_number` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `bank_name` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `reference_number` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `remarks` text COLLATE utf8mb4_general_ci,
  `session_id` int NOT NULL,
  `school_id` int DEFAULT NULL,
  `status` enum('success','pending','failed','reversed') COLLATE utf8mb4_general_ci DEFAULT 'success',
  `reversed_at` timestamp NULL DEFAULT NULL,
  `reversed_by` int DEFAULT NULL,
  `reversal_reason` text COLLATE utf8mb4_general_ci,
  `created_by` int NOT NULL,
  `updated_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `approval_status` enum('pending_approval','approved','rejected') COLLATE utf8mb4_general_ci DEFAULT 'approved' COMMENT 'Payment approval status for online transactions',
  `approved_by` int DEFAULT NULL COMMENT 'User ID who approved/rejected the payment',
  `approved_at` datetime DEFAULT NULL COMMENT 'Timestamp when payment was approved/rejected',
  PRIMARY KEY (`payment_id`),
  UNIQUE KEY `receipt_number` (`receipt_number`),
  UNIQUE KEY `transaction_id` (`transaction_id`),
  KEY `fee_structure_id` (`fee_structure_id`),
  KEY `fee_master_codes_id` (`fee_master_codes_id`),
  KEY `installment_id` (`installment_id`),
  KEY `idx_student` (`student_id`),
  KEY `idx_date` (`payment_date`),
  KEY `idx_status` (`status`),
  KEY `idx_session` (`session_id`),
  KEY `idx_receipt` (`receipt_number`),
  KEY `idx_payment_date_session` (`payment_date`,`session_id`,`status`),
  KEY `idx_payment_fee_month` (`fee_month`),
  KEY `idx_gateway` (`gateway`),
  KEY `idx_transaction` (`transaction_id`),
  KEY `idx_approval_status` (`approval_status`),
  KEY `idx_approved_by` (`approved_by`),
  CONSTRAINT `fee_payments_ibfk_1` FOREIGN KEY (`fee_structure_id`) REFERENCES `fee_structure` (`fee_structure_id`),
  CONSTRAINT `fee_payments_ibfk_2` FOREIGN KEY (`fee_master_codes_id`) REFERENCES `fee_master_codes` (`fee_master_codes_id`) ON DELETE SET NULL,
  CONSTRAINT `fee_payments_ibfk_3` FOREIGN KEY (`installment_id`) REFERENCES `fee_installments` (`installment_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fee_receipts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `fee_receipts` (
  `receipt_id` int NOT NULL AUTO_INCREMENT,
  `receipt_number` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `payment_id` int NOT NULL,
  `student_id` int NOT NULL,
  `receipt_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin COMMENT 'Complete receipt information',
  `generated_by` int NOT NULL,
  `generated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `print_count` int DEFAULT '0',
  `last_printed_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`receipt_id`),
  UNIQUE KEY `receipt_number` (`receipt_number`),
  KEY `payment_id` (`payment_id`),
  KEY `idx_receipt_number` (`receipt_number`),
  KEY `idx_student` (`student_id`),
  CONSTRAINT `fee_receipts_ibfk_1` FOREIGN KEY (`payment_id`) REFERENCES `fee_payments` (`payment_id`),
  CONSTRAINT `fee_receipts_chk_1` CHECK (json_valid(`receipt_data`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fee_reminders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `fee_reminders` (
  `reminder_id` int NOT NULL AUTO_INCREMENT,
  `student_id` int NOT NULL,
  `fee_structure_id` int NOT NULL,
  `reminder_type` enum('sms','email','whatsapp','notification') COLLATE utf8mb4_general_ci NOT NULL,
  `reminder_category` enum('due_soon','overdue','final_notice') COLLATE utf8mb4_general_ci NOT NULL,
  `message` text COLLATE utf8mb4_general_ci NOT NULL,
  `sent_to` varchar(255) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Phone/Email',
  `status` enum('pending','sent','failed','delivered') COLLATE utf8mb4_general_ci DEFAULT 'pending',
  `sent_at` timestamp NULL DEFAULT NULL,
  `delivered_at` timestamp NULL DEFAULT NULL,
  `error_message` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`reminder_id`),
  KEY `idx_student` (`student_id`),
  KEY `idx_status` (`status`),
  KEY `idx_type` (`reminder_type`),
  KEY `idx_reminder_date` (`sent_at`),
  KEY `idx_reminder_status` (`status`,`sent_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fee_structure`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `fee_structure` (
  `fee_structure_id` int NOT NULL AUTO_INCREMENT,
  `student_id` int NOT NULL,
  `fee_master_id` int NOT NULL,
  `session_id` int NOT NULL,
  `school_id` int DEFAULT NULL,
  `gross_amount` decimal(10,2) DEFAULT '0.00' COMMENT 'Total before discount',
  `discount_id` int DEFAULT NULL,
  `discount_amount` decimal(10,2) DEFAULT '0.00',
  `waiver_amount` decimal(10,2) DEFAULT '0.00',
  `net_amount` decimal(10,2) DEFAULT '0.00' COMMENT 'Amount to be paid',
  `paid_amount` decimal(10,2) DEFAULT '0.00',
  `fine_amount` decimal(10,2) DEFAULT '0.00',
  `balance_amount` decimal(10,2) DEFAULT '0.00',
  `installment_enabled` tinyint(1) DEFAULT '0',
  `installment_count` int DEFAULT '1',
  `payment_status` enum('pending','partial','paid','overdue','waived') COLLATE utf8mb4_general_ci DEFAULT 'pending',
  `due_date` date DEFAULT NULL,
  `fee_month` date DEFAULT NULL,
  `last_payment_date` date DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `is_deleted` tinyint(1) DEFAULT '0',
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`fee_structure_id`),
  UNIQUE KEY `unique_student_master_session` (`student_id`,`fee_master_id`,`session_id`,`fee_month`) USING BTREE,
  KEY `fee_master_id` (`fee_master_id`),
  KEY `discount_id` (`discount_id`),
  KEY `idx_student` (`student_id`),
  KEY `idx_session` (`session_id`),
  KEY `idx_status` (`payment_status`),
  KEY `idx_active` (`is_active`),
  KEY `idx_deleted` (`is_deleted`),
  KEY `idx_structure_student_session` (`student_id`,`session_id`,`payment_status`),
  KEY `idx_student_session_active` (`student_id`,`session_id`,`is_active`,`is_deleted`),
  KEY `idx_session_balance` (`session_id`,`balance_amount`),
  KEY `idx_payment_status` (`payment_status`),
  KEY `idx_due_date` (`due_date`),
  KEY `idx_is_deleted` (`is_deleted`),
  KEY `idx_fee_month` (`fee_month`),
  CONSTRAINT `fee_structure_ibfk_1` FOREIGN KEY (`fee_master_id`) REFERENCES `fee_master` (`fee_master_id`),
  CONSTRAINT `fee_structure_ibfk_2` FOREIGN KEY (`discount_id`) REFERENCES `fee_discount` (`discount_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fee_type`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `fee_type` (
  `fee_type_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `fee_code` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `is_mandatory` tinyint(1) DEFAULT '1' COMMENT '1=Mandatory, 0=Optional',
  `payment_type` enum('one_time','monthly') COLLATE utf8mb4_general_ci DEFAULT 'one_time' COMMENT 'Payment schedule: one_time=once per session, monthly=recurring monthly',
  `applicable_months` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'Comma-separated month numbers (1-12) for monthly payment types',
  `sort` int DEFAULT '0',
  `is_active` tinyint(1) DEFAULT '1',
  `school_id` int NOT NULL DEFAULT '1',
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`fee_type_id`),
  UNIQUE KEY `fee_code` (`fee_code`),
  KEY `idx_active` (`is_active`),
  KEY `idx_code` (`fee_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fee_waivers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `fee_waivers` (
  `waiver_id` int NOT NULL AUTO_INCREMENT,
  `student_id` int NOT NULL,
  `fee_structure_id` int NOT NULL,
  `waiver_type` enum('full','partial','custom') COLLATE utf8mb4_general_ci DEFAULT 'partial',
  `waiver_amount` decimal(10,2) NOT NULL,
  `waiver_percentage` decimal(5,2) DEFAULT '0.00',
  `reason` text COLLATE utf8mb4_general_ci NOT NULL,
  `remarks` text COLLATE utf8mb4_general_ci,
  `status` enum('pending','approved','rejected') COLLATE utf8mb4_general_ci DEFAULT 'pending',
  `requested_by` int NOT NULL,
  `approved_by` int DEFAULT NULL,
  `approved_date` date DEFAULT NULL,
  `rejection_reason` text COLLATE utf8mb4_general_ci,
  `valid_from` date DEFAULT NULL,
  `valid_to` date DEFAULT NULL,
  `session_id` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`waiver_id`),
  KEY `fee_structure_id` (`fee_structure_id`),
  KEY `idx_student` (`student_id`),
  KEY `idx_status` (`status`),
  KEY `idx_session` (`session_id`),
  CONSTRAINT `fee_waivers_ibfk_1` FOREIGN KEY (`fee_structure_id`) REFERENCES `fee_structure` (`fee_structure_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `front_cms_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `front_cms_settings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `sidebar_option` enum('News','Complain') COLLATE utf8mb4_general_ci DEFAULT 'News',
  `language_id` int DEFAULT NULL,
  `rtl_mode` tinyint(1) DEFAULT '0',
  `logo_path` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `favicon_path` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `footer_text` text COLLATE utf8mb4_general_ci,
  `cookie_consent` tinyint(1) DEFAULT '0',
  `google_analytics_script` text COLLATE utf8mb4_general_ci,
  `whatsapp_url` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `facebook_url` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `twitter_url` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `youtube_url` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `google_plus_url` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `linkedin_url` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `instagram_url` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `pinterest_url` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `language_id` (`language_id`),
  KEY `fk_front_cms_settings_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `guardians`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `guardians` (
  `guardian_id` int NOT NULL AUTO_INCREMENT,
  `student_id` int DEFAULT NULL,
  `guardian_name` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `guardian_is` enum('Father','Mother','Other') COLLATE utf8mb4_general_ci NOT NULL,
  `relation` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `guardian_phone` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `guardian_occupation` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `guardian_email` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `guardian_photo_path` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `guardian_address` text COLLATE utf8mb4_general_ci,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`guardian_id`),
  KEY `student_id` (`student_id`),
  KEY `fk_guardians_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `import_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `import_history` (
  `id` int NOT NULL AUTO_INCREMENT,
  `import_type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'students, staff, classes, sections',
  `filename` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_path` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_records` int DEFAULT '0',
  `records_imported` int DEFAULT '0',
  `records_failed` int DEFAULT '0',
  `status` enum('pending','processing','completed','failed','cancelled') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `error_log` text COLLATE utf8mb4_unicode_ci,
  `uploaded_by` int NOT NULL,
  `school_id` int NOT NULL,
  `session_id` int NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `started_at` datetime DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_session_id` (`session_id`),
  KEY `idx_import_type` (`import_type`),
  KEY `idx_status` (`status`),
  KEY `idx_uploaded_by` (`uploaded_by`),
  KEY `idx_created_at` (`created_at`),
  KEY `idx_school_status` (`school_id`,`status`),
  KEY `idx_school_type` (`school_id`,`import_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `incidents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `incidents` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `point` int NOT NULL,
  `description` text COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_incidents_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `income_head`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `income_head` (
  `income_head_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`income_head_id`),
  KEY `fk_income_head_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `income_list`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `income_list` (
  `income_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `invoice_number` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `income_date` date NOT NULL,
  `income_head_id` int NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `file` varchar(256) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `session_id` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`income_id`),
  KEY `income_head_id` (`income_head_id`),
  KEY `session_id` (`session_id`),
  KEY `fk_income_list_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `languages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `languages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `code` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `name` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `fk_languages_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `leave_approval_config`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `leave_approval_config` (
  `config_id` int NOT NULL AUTO_INCREMENT,
  `applicant_role_id` int NOT NULL COMMENT 'The role that applies for leave',
  `applicant_department_id` int DEFAULT NULL COMMENT 'The department that applies for leave (NULL = all departments)',
  `approver_type` enum('role','department') COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Type of approver: role or department',
  `approver_id` int NOT NULL COMMENT 'ID of the role or department that can approve',
  `min_days` int DEFAULT '0' COMMENT 'Minimum days for this approval level (0 = all leaves)',
  `max_days` int DEFAULT NULL COMMENT 'Maximum days for this approval level (NULL = no limit)',
  `approval_level` int DEFAULT '1' COMMENT 'Approval level/order (1 = first, 2 = second, etc.)',
  `is_active` tinyint(1) DEFAULT '1',
  `school_id` int NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`config_id`),
  UNIQUE KEY `unique_applicant_approver_level` (`applicant_role_id`,`applicant_department_id`,`approver_type`,`approver_id`,`approval_level`,`school_id`),
  KEY `idx_applicant_role` (`applicant_role_id`),
  KEY `idx_applicant_department` (`applicant_department_id`),
  KEY `idx_approver` (`approver_type`,`approver_id`),
  KEY `idx_school` (`school_id`),
  KEY `idx_approval_level` (`approval_level`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Leave approval workflow configuration';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `leave_approvals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `leave_approvals` (
  `approval_id` int NOT NULL AUTO_INCREMENT,
  `leave_id` int NOT NULL,
  `approval_level` int NOT NULL COMMENT 'Approval level (1, 2, 3, etc.)',
  `approver_type` enum('role','department') COLLATE utf8mb4_unicode_ci NOT NULL,
  `approver_id` int NOT NULL,
  `approver_user_id` int NOT NULL COMMENT 'The actual user who approved',
  `status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `remarks` text COLLATE utf8mb4_unicode_ci,
  `approved_at` datetime DEFAULT NULL,
  `school_id` int NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`approval_id`),
  UNIQUE KEY `unique_leave_level_approver` (`leave_id`,`approval_level`,`approver_type`,`approver_id`),
  KEY `idx_leave_id` (`leave_id`),
  KEY `idx_approval_level` (`approval_level`),
  KEY `idx_school` (`school_id`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Leave approval tracking by level';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `leave_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `leave_types` (
  `leave_type_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `code` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `max_days` int DEFAULT '0',
  `max_days_staff` int DEFAULT NULL,
  `max_days_student` int DEFAULT NULL,
  `carry_forward` tinyint(1) DEFAULT '0',
  `status` tinyint(1) DEFAULT '1',
  `widget_color` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`leave_type_id`),
  KEY `fk_leave_types_school` (`school_id`),
  KEY `idx_school_status` (`school_id`,`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `leaves`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `leaves` (
  `leave_id` int NOT NULL AUTO_INCREMENT,
  `applicant_id` int NOT NULL,
  `applicant_type` enum('student','staff') COLLATE utf8mb4_general_ci NOT NULL,
  `leave_type_id` int NOT NULL,
  `applicant_role` int DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `reason` text COLLATE utf8mb4_general_ci,
  `status` enum('pending','approved','rejected','on hold') COLLATE utf8mb4_general_ci DEFAULT 'pending',
  `session_id` int NOT NULL,
  `submitted_by` int NOT NULL DEFAULT '1',
  `update_status` text COLLATE utf8mb4_general_ci,
  `entertain_by` int NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`leave_id`),
  KEY `fk_leave_type` (`leave_type_id`),
  KEY `fk_session_id` (`session_id`),
  KEY `fk_leaves_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `lesson_list`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lesson_list` (
  `lesson_id` int NOT NULL AUTO_INCREMENT,
  `class_id` int NOT NULL,
  `section_id` int NOT NULL,
  `subject_group_id` int NOT NULL,
  `subject_id` int NOT NULL,
  `comments` text COLLATE utf8mb4_general_ci,
  `session_id` int NOT NULL,
  `school_id` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`lesson_id`),
  KEY `session_id` (`session_id`),
  KEY `school_id` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `lesson_plan_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lesson_plan_history` (
  `id` int NOT NULL AUTO_INCREMENT,
  `lesson_plan_id` int NOT NULL,
  `version_number` int NOT NULL DEFAULT '1',
  `class_id` int NOT NULL,
  `section_id` int DEFAULT NULL,
  `subject_id` int NOT NULL,
  `topic_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `sub_topic` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `lesson_date` date DEFAULT NULL,
  `duration` int DEFAULT NULL,
  `objectives` text COLLATE utf8mb4_general_ci,
  `teaching_method` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `resources_required` text COLLATE utf8mb4_general_ci,
  `lesson_content` text COLLATE utf8mb4_general_ci,
  `homework_assignment` text COLLATE utf8mb4_general_ci,
  `assessment_method` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `remarks` text COLLATE utf8mb4_general_ci,
  `status` enum('draft','pending','approved','rejected','completed') COLLATE utf8mb4_general_ci DEFAULT 'draft',
  `changed_by` int NOT NULL,
  `change_reason` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_lesson_plan` (`lesson_plan_id`),
  KEY `idx_version` (`version_number`),
  CONSTRAINT `fk_lesson_plan_history_lesson_plan` FOREIGN KEY (`lesson_plan_id`) REFERENCES `lesson_plans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `lesson_plans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lesson_plans` (
  `id` int NOT NULL AUTO_INCREMENT,
  `school_id` int NOT NULL,
  `session_id` int NOT NULL,
  `class_id` int NOT NULL,
  `section_id` int DEFAULT NULL,
  `subject_id` int NOT NULL,
  `topic_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `sub_topic` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `lesson_date` date DEFAULT NULL,
  `duration` int DEFAULT NULL COMMENT 'Duration in minutes',
  `objectives` text COLLATE utf8mb4_general_ci,
  `teaching_method` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `resources_required` text COLLATE utf8mb4_general_ci,
  `lesson_content` text COLLATE utf8mb4_general_ci,
  `homework_assignment` text COLLATE utf8mb4_general_ci,
  `assessment_method` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `remarks` text COLLATE utf8mb4_general_ci,
  `status` enum('draft','pending','approved','rejected','completed') COLLATE utf8mb4_general_ci DEFAULT 'draft',
  `created_by` int NOT NULL,
  `approved_by` int DEFAULT NULL,
  `approval_date` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_school_session` (`school_id`,`session_id`),
  KEY `idx_class_section` (`class_id`,`section_id`),
  KEY `idx_subject` (`subject_id`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `lesson_progress`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lesson_progress` (
  `id` int NOT NULL AUTO_INCREMENT,
  `lesson_plan_id` int NOT NULL,
  `completion_status` enum('not_started','in_progress','completed','postponed') COLLATE utf8mb4_general_ci DEFAULT 'not_started',
  `completion_percentage` decimal(5,2) DEFAULT '0.00',
  `actual_date` date DEFAULT NULL,
  `actual_duration` int DEFAULT NULL COMMENT 'Actual duration in minutes',
  `students_present` int DEFAULT NULL,
  `students_total` int DEFAULT NULL,
  `feedback` text COLLATE utf8mb4_general_ci,
  `challenges_faced` text COLLATE utf8mb4_general_ci,
  `updated_by` int NOT NULL,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_lesson_plan` (`lesson_plan_id`),
  KEY `idx_completion_status` (`completion_status`),
  CONSTRAINT `fk_lesson_progress_lesson_plan` FOREIGN KEY (`lesson_plan_id`) REFERENCES `lesson_plans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `lesson_resources`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lesson_resources` (
  `id` int NOT NULL AUTO_INCREMENT,
  `lesson_plan_id` int NOT NULL,
  `resource_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `resource_type` enum('document','video','audio','link','image','other') COLLATE utf8mb4_general_ci DEFAULT 'document',
  `file_path` varchar(500) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `external_link` varchar(500) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `file_size` bigint DEFAULT NULL COMMENT 'File size in bytes',
  `uploaded_by` int NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_lesson_plan` (`lesson_plan_id`),
  KEY `idx_resource_type` (`resource_type`),
  CONSTRAINT `fk_lesson_resources_lesson_plan` FOREIGN KEY (`lesson_plan_id`) REFERENCES `lesson_plans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `lesson_topics`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lesson_topics` (
  `id` int NOT NULL AUTO_INCREMENT,
  `lesson_info` int NOT NULL,
  `lesson_id` int NOT NULL,
  `topic` text COLLATE utf8mb4_general_ci,
  `status` enum('complete','inprogress') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'inprogress',
  `completion_date` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `lesson_info` (`lesson_info`),
  KEY `lesson_id` (`lesson_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `lessons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lessons` (
  `id` int NOT NULL AUTO_INCREMENT,
  `lesson` text COLLATE utf8mb4_general_ci,
  `lesson_id` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `lesson_id` (`lesson_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `marital_status`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `marital_status` (
  `status_id` int NOT NULL AUTO_INCREMENT,
  `status_name` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`status_id`),
  UNIQUE KEY `status_name` (`status_name`),
  KEY `fk_marital_status_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `meeting_chat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `meeting_chat` (
  `id` int NOT NULL AUTO_INCREMENT,
  `room_code` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `user_id` int NOT NULL,
  `user_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `message` text COLLATE utf8mb4_general_ci NOT NULL,
  `reply_to` int DEFAULT NULL,
  `timestamp` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `room_code` (`room_code`),
  KEY `user_id` (`user_id`),
  KEY `timestamp` (`timestamp`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `meeting_cron_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `meeting_cron_logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `task_type` enum('auto_start','create_recurring','send_reminders') COLLATE utf8mb4_general_ci NOT NULL,
  `executed_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `result` text COLLATE utf8mb4_general_ci,
  `meetings_processed` int DEFAULT '0',
  `success` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `meeting_history_view`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `meeting_history_view` (
  `id` varchar(36) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `room_code` varchar(20) DEFAULT NULL,
  `meeting_type` enum('single','daily','weekly') DEFAULT NULL,
  `status` enum('scheduled','ongoing','ended','canceled') DEFAULT NULL,
  `start_datetime` datetime DEFAULT NULL,
  `end_datetime` datetime DEFAULT NULL,
  `auto_start` tinyint(1) DEFAULT NULL,
  `cancellation_reason` text,
  `cancelled_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `host_name` varchar(101) DEFAULT NULL,
  `cancelled_by_name` varchar(101) DEFAULT NULL,
  `total_members` bigint DEFAULT NULL,
  `total_recordings` bigint DEFAULT NULL,
  `meeting_status_display` varchar(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `meeting_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `meeting_logs` (
  `id` int DEFAULT NULL,
  `room_code` varchar(256) DEFAULT NULL,
  `user_id` int NOT NULL,
  `peer_id` varchar(255) DEFAULT NULL,
  `join_time` datetime DEFAULT NULL,
  `leave_time` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `meeting_members`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `meeting_members` (
  `id` varchar(36) NOT NULL COMMENT 'UUID for member',
  `meeting_id` varchar(36) NOT NULL COMMENT 'UUID of meeting',
  `user_id` int NOT NULL,
  `peer_id` varchar(256) DEFAULT NULL,
  `permissions_template_id` int DEFAULT NULL,
  `can_speak` tinyint(1) DEFAULT NULL,
  `can_share_video` tinyint(1) DEFAULT NULL,
  `can_share_screen` tinyint(1) DEFAULT NULL,
  `is_allowed` int NOT NULL DEFAULT '1',
  `invited_by` int NOT NULL,
  `joined_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `meeting_notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `meeting_notifications` (
  `id` varchar(36) COLLATE utf8mb4_general_ci NOT NULL,
  `meeting_id` varchar(36) COLLATE utf8mb4_general_ci NOT NULL,
  `user_id` int NOT NULL,
  `notification_type` enum('reminder','cancellation','reschedule','auto_start') COLLATE utf8mb4_general_ci NOT NULL,
  `message` text COLLATE utf8mb4_general_ci NOT NULL,
  `sent_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_meeting_id` (`meeting_id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_notification_type` (`notification_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `meeting_participant_status`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `meeting_participant_status` (
  `id` int NOT NULL AUTO_INCREMENT,
  `room_code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` int NOT NULL,
  `peer_id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `video_enabled` tinyint(1) DEFAULT '1',
  `audio_enabled` tinyint(1) DEFAULT '1',
  `is_joined` tinyint(1) DEFAULT '0',
  `joined_at` datetime DEFAULT NULL,
  `last_activity` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_user_room` (`room_code`,`user_id`),
  KEY `idx_room_code` (`room_code`),
  KEY `idx_peer_id` (`peer_id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_is_joined` (`is_joined`),
  KEY `idx_last_activity` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `meeting_participants_view`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `meeting_participants_view` (
  `id` int DEFAULT NULL,
  `room_code` varchar(50) DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `peer_id` varchar(100) DEFAULT NULL,
  `user_name` varchar(255) DEFAULT NULL,
  `video_enabled` tinyint(1) DEFAULT NULL,
  `audio_enabled` tinyint(1) DEFAULT NULL,
  `is_joined` tinyint(1) DEFAULT NULL,
  `joined_at` datetime DEFAULT NULL,
  `last_activity` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `meeting_id` varchar(36) DEFAULT NULL,
  `can_speak` tinyint(1) DEFAULT NULL,
  `can_share_video` tinyint(1) DEFAULT NULL,
  `can_share_screen` tinyint(1) DEFAULT NULL,
  `is_allowed` int DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `first_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `meeting_peers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `meeting_peers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `room_code` varchar(50) NOT NULL,
  `user_id` int NOT NULL,
  `user_name` varchar(255) DEFAULT NULL,
  `video_enabled` tinyint(1) DEFAULT '1',
  `audio_enabled` tinyint(1) DEFAULT '1',
  `is_joined` tinyint(1) DEFAULT '1',
  `joined_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `last_activity` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `peer_id` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_user_room` (`room_code`,`user_id`),
  KEY `idx_video_enabled` (`video_enabled`),
  KEY `idx_audio_enabled` (`audio_enabled`),
  KEY `idx_is_joined` (`is_joined`),
  KEY `idx_last_activity` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `meeting_recordings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `meeting_recordings` (
  `id` varchar(36) COLLATE utf8mb4_general_ci NOT NULL,
  `meeting_id` varchar(36) COLLATE utf8mb4_general_ci NOT NULL,
  `file_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `file_path` varchar(500) COLLATE utf8mb4_general_ci NOT NULL,
  `file_size` bigint DEFAULT NULL,
  `duration` int DEFAULT NULL COMMENT 'Duration in seconds',
  `recorded_by` int NOT NULL,
  `recorded_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `meeting_id` (`meeting_id`),
  KEY `recorded_by` (`recorded_by`),
  KEY `idx_meeting_id` (`meeting_id`),
  KEY `idx_recorded_at` (`recorded_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `meeting_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `meeting_settings` (
  `id` varchar(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `meeting_id` varchar(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `meeting_platform` enum('system','zoom') COLLATE utf8mb4_unicode_ci DEFAULT 'system',
  `zoom_meeting_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `zoom_meeting_link` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `zoom_passcode` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `auto_record` tinyint(1) DEFAULT '0',
  `recording_mode` enum('manual','auto','disabled') COLLATE utf8mb4_unicode_ci DEFAULT 'manual',
  `waiting_room` tinyint(1) DEFAULT '0',
  `mute_on_entry` tinyint(1) DEFAULT '0',
  `disable_video_on_entry` tinyint(1) DEFAULT '0',
  `allow_screen_share` tinyint(1) DEFAULT '1',
  `screen_share_permission` enum('all','host_only','host_and_teachers') COLLATE utf8mb4_unicode_ci DEFAULT 'all',
  `require_password` tinyint(1) DEFAULT '0',
  `meeting_password` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `enable_chat` tinyint(1) DEFAULT '1',
  `enable_breakout_rooms` tinyint(1) DEFAULT '0',
  `enable_polls` tinyint(1) DEFAULT '0',
  `max_participants` int DEFAULT '100',
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_meeting` (`meeting_id`),
  KEY `idx_meeting_platform` (`meeting_platform`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `meetings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `meetings` (
  `id` varchar(36) NOT NULL COMMENT 'UUID for meeting',
  `peer_id` varchar(256) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text,
  `host_id` int NOT NULL,
  `room_code` varchar(20) NOT NULL,
  `start_datetime` datetime NOT NULL,
  `end_datetime` datetime NOT NULL,
  `status` enum('scheduled','ongoing','ended','canceled') DEFAULT 'scheduled',
  `meeting_type` enum('single','daily','weekly') DEFAULT 'single',
  `auto_start` tinyint(1) DEFAULT '0',
  `recurrence_end` date DEFAULT NULL,
  `cancellation_reason` text,
  `cancelled_at` datetime DEFAULT NULL,
  `cancelled_by` int DEFAULT NULL,
  `parent_meeting_id` varchar(36) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `room_code` (`room_code`),
  KEY `idx_meeting_type` (`meeting_type`),
  KEY `idx_auto_start` (`auto_start`),
  KEY `idx_parent_meeting` (`parent_meeting_id`),
  KEY `idx_recurrence_end` (`recurrence_end`),
  KEY `idx_status_auto_start` (`status`,`auto_start`),
  KEY `idx_status` (`status`),
  KEY `idx_start_datetime` (`start_datetime`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `menu_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `menu_items` (
  `id` int NOT NULL AUTO_INCREMENT,
  `parent_id` int DEFAULT NULL,
  `title` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `link` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `icon` varchar(150) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `position` enum('sidebar','navbar') COLLATE utf8mb4_general_ci DEFAULT 'sidebar',
  `order_position` int DEFAULT '0',
  `is_active` int DEFAULT '1',
  `view` int DEFAULT '1',
  `delete` int DEFAULT '1',
  `update` int NOT NULL DEFAULT '1',
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `parent_id` (`parent_id`),
  KEY `fk_menu_items_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `miscellaneous`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `miscellaneous` (
  `miscellaneous_id` int NOT NULL AUTO_INCREMENT,
  `student_id` int NOT NULL,
  `bank_account_number` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `bank_name` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ifsc_code` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `national_id_number` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `local_id_number` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `rte` varchar(5) COLLATE utf8mb4_general_ci DEFAULT '0',
  `previous_school` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `additional_note` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`miscellaneous_id`),
  KEY `student_id` (`student_id`),
  KEY `fk_miscellaneous_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `modules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `modules` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `icon` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `link` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `active` tinyint NOT NULL DEFAULT '0',
  `order_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  `type` int NOT NULL DEFAULT '1' COMMENT '1. Sidebar\r\n2. Navbar',
  PRIMARY KEY (`id`),
  KEY `fk_modules_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `modules_features`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `modules_features` (
  `id` int NOT NULL AUTO_INCREMENT,
  `module_id` int NOT NULL,
  `icon` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `classs` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `link` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `order_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  `is_active` tinyint NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `module_id` (`module_id`),
  KEY `fk_modules_features_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `noticeboard`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `noticeboard` (
  `id` int NOT NULL AUTO_INCREMENT,
  `school_id` int NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` enum('academic','events','exams','reminders','general','holiday','policy','homework') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general',
  `priority` enum('normal','urgent','important') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'normal',
  `target_audience` enum('all','students','teachers','staff','parents','specific') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'all',
  `target_class_ids` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Comma-separated class IDs for specific targeting',
  `target_section_ids` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Comma-separated section IDs for specific targeting',
  `attachment_path` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `attachment_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `is_pinned` tinyint(1) NOT NULL DEFAULT '0',
  `views_count` int NOT NULL DEFAULT '0',
  `created_by` int NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `is_deleted` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_category` (`category`),
  KEY `idx_priority` (`priority`),
  KEY `idx_target_audience` (`target_audience`),
  KEY `idx_dates` (`start_date`,`end_date`),
  KEY `idx_active` (`is_active`,`is_deleted`),
  KEY `idx_created_by` (`created_by`),
  KEY `idx_is_pinned` (`is_pinned`,`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `noticeboard_notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `noticeboard_notifications` (
  `id` int NOT NULL AUTO_INCREMENT,
  `noticeboard_id` int NOT NULL,
  `school_id` int NOT NULL,
  `user_id` int NOT NULL,
  `user_type` enum('student','teacher','staff','parent','admin') COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `is_sent` tinyint(1) NOT NULL DEFAULT '0',
  `sent_at` datetime DEFAULT NULL,
  `read_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_noticeboard_id` (`noticeboard_id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_user` (`user_id`,`user_type`,`is_read`),
  CONSTRAINT `noticeboard_notifications_ibfk_1` FOREIGN KEY (`noticeboard_id`) REFERENCES `noticeboard` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `noticeboard_views`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `noticeboard_views` (
  `id` int NOT NULL AUTO_INCREMENT,
  `noticeboard_id` int NOT NULL,
  `school_id` int NOT NULL,
  `user_id` int NOT NULL,
  `user_type` enum('student','teacher','staff','parent','admin') COLLATE utf8mb4_unicode_ci NOT NULL,
  `viewed_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_noticeboard_id` (`noticeboard_id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_user` (`user_id`,`user_type`),
  CONSTRAINT `noticeboard_views_ibfk_1` FOREIGN KEY (`noticeboard_id`) REFERENCES `noticeboard` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `notification_event`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notification_event` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `code` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sample_message` text COLLATE utf8mb4_general_ci,
  `email` tinyint NOT NULL DEFAULT '1',
  `sms` tinyint NOT NULL DEFAULT '1',
  `push` tinyint NOT NULL DEFAULT '1',
  `student` tinyint NOT NULL DEFAULT '1',
  `guardian` tinyint NOT NULL DEFAULT '1',
  `admin` tinyint NOT NULL DEFAULT '1',
  `session_id` int DEFAULT NULL,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_notification_event_session` (`session_id`),
  KEY `fk_notification_event_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `meeting_id` char(36) DEFAULT NULL,
  `message` text NOT NULL,
  `send_at` datetime NOT NULL,
  `sent` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `online_courses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `online_courses` (
  `course_id` int NOT NULL AUTO_INCREMENT,
  `course_title` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `course_code` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `instructor_id` int DEFAULT NULL,
  `category` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `level` enum('beginner','intermediate','advanced') COLLATE utf8mb4_general_ci DEFAULT 'beginner',
  `duration_hours` decimal(10,2) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT '0.00',
  `status` enum('active','inactive','draft') COLLATE utf8mb4_general_ci DEFAULT 'draft',
  `access_type` enum('students','guests','both') COLLATE utf8mb4_general_ci DEFAULT 'students',
  `is_paid` tinyint(1) DEFAULT '0',
  `thumbnail` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `video_url` text COLLATE utf8mb4_general_ci,
  `materials` text COLLATE utf8mb4_general_ci,
  `school_id` int NOT NULL,
  `session_id` int DEFAULT NULL,
  `is_deleted` tinyint(1) DEFAULT '0',
  `created_by` int DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`course_id`),
  KEY `school_id` (`school_id`),
  KEY `session_id` (`session_id`),
  KEY `instructor_id` (`instructor_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `online_payment_transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `online_payment_transactions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `student_id` int NOT NULL,
  `amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `gateway` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','processing','completed','failed','refunded') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `transaction_reference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gateway_transaction_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gateway_response` text COLLATE utf8mb4_unicode_ci,
  `selected_fees` text COLLATE utf8mb4_unicode_ci COMMENT 'JSON array of selected fee structure IDs',
  `payment_method_details` text COLLATE utf8mb4_unicode_ci COMMENT 'JSON data from gateway',
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `school_id` int NOT NULL,
  `session_id` int NOT NULL,
  `created_at` datetime NOT NULL,
  `created_by` int DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_student` (`student_id`),
  KEY `idx_status` (`status`),
  KEY `idx_gateway` (`gateway`),
  KEY `idx_school` (`school_id`),
  KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `parents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `parents` (
  `parent_id` int NOT NULL AUTO_INCREMENT,
  `student_id` int DEFAULT NULL,
  `father_name` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `father_phone` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `father_occupation` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `father_photo_path` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `mother_name` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `mother_phone` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `mother_occupation` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `mother_photo_path` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`parent_id`),
  KEY `student_id` (`student_id`),
  KEY `fk_parents_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `payroll`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payroll` (
  `payroll_id` int NOT NULL AUTO_INCREMENT,
  `staff_id` int NOT NULL,
  `epfno` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `basic_salary` decimal(10,2) NOT NULL,
  `contract_type` int NOT NULL DEFAULT '1',
  `work_shift` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `work_location` text COLLATE utf8mb4_general_ci,
  `leave_id` int DEFAULT NULL,
  `medical_leaves` int DEFAULT '0',
  `casual_leaves` int DEFAULT '0',
  `maternity_leaves` int DEFAULT '0',
  `sick_leaves` int DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`payroll_id`),
  KEY `contract_type` (`contract_type`),
  KEY `payroll_ibfk_1` (`staff_id`),
  KEY `fk_payroll_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `payroll_allowance_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payroll_allowance_types` (
  `id` int NOT NULL AUTO_INCREMENT,
  `type_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `default_amount` decimal(10,2) DEFAULT '0.00',
  `is_active` tinyint(1) DEFAULT '1',
  `school_id` int NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_type_school` (`type_name`,`school_id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_type_name` (`type_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `payroll_allowances`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payroll_allowances` (
  `allowance_id` int NOT NULL AUTO_INCREMENT,
  `payroll_id` int DEFAULT NULL,
  `type` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`allowance_id`),
  KEY `payroll_id` (`payroll_id`),
  KEY `fk_payroll_allowances_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `payroll_approval_config`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payroll_approval_config` (
  `config_id` int NOT NULL AUTO_INCREMENT,
  `department_id` int NOT NULL,
  `approver_role_id` int NOT NULL,
  `multi_level_approval` tinyint(1) DEFAULT '0' COMMENT '1 = Requires 2 approvers, 0 = Single approver',
  `auto_approve_days` int DEFAULT '0' COMMENT 'Auto-approve after N days, 0 = disabled',
  `is_active` tinyint(1) DEFAULT '1',
  `school_id` int NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`config_id`),
  UNIQUE KEY `unique_dept_school` (`department_id`,`school_id`),
  KEY `idx_department` (`department_id`),
  KEY `idx_school` (`school_id`),
  KEY `idx_approver_role` (`approver_role_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Payroll approval workflow configuration';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `payroll_configuration`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payroll_configuration` (
  `id` int NOT NULL AUTO_INCREMENT,
  `school_id` int NOT NULL,
  `include_allowances` tinyint(1) DEFAULT '1',
  `include_deductions` tinyint(1) DEFAULT '1',
  `include_attendance` tinyint(1) DEFAULT '1',
  `include_leaves` tinyint(1) DEFAULT '1',
  `include_tax` tinyint(1) DEFAULT '1',
  `deduct_for_absent` tinyint(1) DEFAULT '1',
  `deduct_for_late` tinyint(1) DEFAULT '0',
  `deduct_for_half_day` tinyint(1) DEFAULT '1',
  `per_day_salary_divisor` int DEFAULT '30',
  `half_day_deduction_percentage` decimal(5,2) DEFAULT '50.00',
  `late_deduction_amount` decimal(10,2) DEFAULT '0.00',
  `deduct_for_unpaid_leave` tinyint(1) DEFAULT '1',
  `max_paid_leaves_per_month` int DEFAULT '2',
  `working_days_per_month` int DEFAULT '26',
  `working_hours_per_day` decimal(5,2) DEFAULT '8.00',
  `currency_symbol` varchar(10) COLLATE utf8mb4_general_ci DEFAULT 'PKR',
  `decimal_places` int DEFAULT '2',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `payroll_deduction_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payroll_deduction_types` (
  `id` int NOT NULL AUTO_INCREMENT,
  `type_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `default_amount` decimal(10,2) DEFAULT '0.00',
  `is_active` tinyint(1) DEFAULT '1',
  `school_id` int NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_type_school` (`type_name`,`school_id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_type_name` (`type_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `payroll_deductions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payroll_deductions` (
  `deduction_id` int NOT NULL AUTO_INCREMENT,
  `payroll_id` int DEFAULT NULL,
  `type` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`deduction_id`),
  KEY `payroll_id` (`payroll_id`),
  KEY `fk_payroll_deductions_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `payroll_tax_slabs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payroll_tax_slabs` (
  `slab_id` int NOT NULL AUTO_INCREMENT,
  `min_salary` decimal(15,2) NOT NULL DEFAULT '0.00',
  `max_salary` decimal(15,2) NOT NULL DEFAULT '0.00',
  `tax_percentage` decimal(5,2) NOT NULL DEFAULT '0.00',
  `school_id` int NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`slab_id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_salary_range` (`min_salary`,`max_salary`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `module_id` int DEFAULT NULL,
  `feature_id` int DEFAULT NULL,
  `role_id` int NOT NULL,
  `is_active` tinyint NOT NULL DEFAULT '1',
  `can_view` tinyint(1) DEFAULT '0',
  `can_add` tinyint(1) DEFAULT '0',
  `can_edit` tinyint(1) DEFAULT '0',
  `can_delete` tinyint(1) DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `module_id` (`module_id`),
  KEY `feature_id` (`feature_id`),
  KEY `role_id` (`role_id`),
  KEY `fk_permissions_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `permissions_template`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissions_template` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `can_speak` tinyint(1) DEFAULT '0',
  `can_share_video` tinyint(1) DEFAULT '0',
  `can_share_screen` tinyint(1) DEFAULT '0',
  `description` varchar(256) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `phone_call_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `phone_call_logs` (
  `call_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `date` date NOT NULL,
  `next_follow_up_date` date NOT NULL,
  `call_type` enum('Incoming','Outgoing','Missed') COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `session_id` int DEFAULT '1',
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`call_id`),
  KEY `session_id` (`session_id`),
  KEY `fk_phone_call_logs_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `print_designs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `print_designs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `design_data` longtext COLLATE utf8mb4_general_ci NOT NULL COMMENT 'HTML/JSON data of the design',
  `thumbnail` longtext COLLATE utf8mb4_general_ci COMMENT 'Base64 encoded thumbnail image',
  `school_id` int NOT NULL,
  `session_id` int NOT NULL,
  `created_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL COMMENT 'User who last updated',
  PRIMARY KEY (`id`),
  KEY `school_id` (`school_id`),
  KEY `session_id` (`session_id`),
  KEY `idx_school_session` (`school_id`,`session_id`),
  KEY `idx_title` (`title`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `purpose`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `purpose` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_purpose_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `recruitment_active_vacancies_summary`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `recruitment_active_vacancies_summary` (
  `vacancy_id` int DEFAULT NULL,
  `designation` varchar(255) DEFAULT NULL,
  `subjects` varchar(500) DEFAULT NULL,
  `no_of_posts` int DEFAULT NULL,
  `status` enum('Active','Closed') DEFAULT NULL,
  `total_applications` bigint DEFAULT NULL,
  `pending_applications` bigint DEFAULT NULL,
  `shortlisted_applications` bigint DEFAULT NULL,
  `selected_applications` bigint DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `recruitment_applicants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `recruitment_applicants` (
  `applicant_id` int NOT NULL AUTO_INCREMENT,
  `vacancy_id` int NOT NULL,
  `first_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `last_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `gender` enum('Male','Female','Other') COLLATE utf8mb4_general_ci NOT NULL,
  `dob` date NOT NULL,
  `address` text COLLATE utf8mb4_general_ci,
  `qualification` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `institution` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `passing_year` int NOT NULL,
  `grade` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `experience_years` decimal(5,2) DEFAULT '0.00',
  `last_organization` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `last_designation` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `certifications` text COLLATE utf8mb4_general_ci,
  `application_status` enum('Pending','Shortlisted','Selected','Rejected') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Pending',
  `school_id` int NOT NULL,
  `session_id` int DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `is_deleted` tinyint(1) NOT NULL DEFAULT '0' COMMENT '0=Active, 1=Deleted',
  PRIMARY KEY (`applicant_id`),
  KEY `idx_vacancy_id` (`vacancy_id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_email` (`email`),
  KEY `idx_status` (`application_status`),
  KEY `idx_is_deleted` (`is_deleted`),
  CONSTRAINT `fk_applicant_vacancy` FOREIGN KEY (`vacancy_id`) REFERENCES `recruitment_vacancies` (`vacancy_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 */ /*!50003 TRIGGER `recruitment_applicants_before_update` BEFORE UPDATE ON `recruitment_applicants` FOR EACH ROW BEGIN
    SET NEW.updated_at = NOW();
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
DROP TABLE IF EXISTS `recruitment_documents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `recruitment_documents` (
  `document_id` int NOT NULL AUTO_INCREMENT,
  `applicant_id` int NOT NULL,
  `document_type` enum('Resume','Certificate','Other') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Other',
  `file_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `file_path` varchar(500) COLLATE utf8mb4_general_ci NOT NULL,
  `school_id` int NOT NULL,
  `uploaded_at` datetime DEFAULT NULL,
  `is_deleted` tinyint(1) NOT NULL DEFAULT '0' COMMENT '0=Active, 1=Deleted',
  PRIMARY KEY (`document_id`),
  KEY `idx_applicant_id` (`applicant_id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_is_deleted` (`is_deleted`),
  CONSTRAINT `fk_document_applicant` FOREIGN KEY (`applicant_id`) REFERENCES `recruitment_applicants` (`applicant_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `recruitment_interviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `recruitment_interviews` (
  `interview_id` int NOT NULL AUTO_INCREMENT,
  `applicant_id` int NOT NULL,
  `interview_date` date NOT NULL,
  `interview_time` time NOT NULL,
  `interview_mode` enum('In-Person','Online','Phone') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'In-Person',
  `location` varchar(500) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `panel_members` text COLLATE utf8mb4_general_ci,
  `technical_score` decimal(5,2) DEFAULT NULL,
  `communication_score` decimal(5,2) DEFAULT NULL,
  `overall_score` decimal(5,2) DEFAULT NULL,
  `feedback` text COLLATE utf8mb4_general_ci,
  `result` enum('Pending','Selected','Rejected') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Pending',
  `school_id` int NOT NULL,
  `session_id` int DEFAULT NULL,
  `scheduled_by` int DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `is_deleted` tinyint(1) NOT NULL DEFAULT '0' COMMENT '0=Active, 1=Deleted',
  PRIMARY KEY (`interview_id`),
  KEY `idx_applicant_id` (`applicant_id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_interview_date` (`interview_date`),
  KEY `idx_result` (`result`),
  KEY `idx_is_deleted` (`is_deleted`),
  CONSTRAINT `fk_interview_applicant` FOREIGN KEY (`applicant_id`) REFERENCES `recruitment_applicants` (`applicant_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 */ /*!50003 TRIGGER `recruitment_interviews_before_update` BEFORE UPDATE ON `recruitment_interviews` FOR EACH ROW BEGIN
    SET NEW.updated_at = NOW();
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
DROP TABLE IF EXISTS `recruitment_shortlisted`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `recruitment_shortlisted` (
  `shortlist_id` int NOT NULL AUTO_INCREMENT,
  `applicant_id` int NOT NULL,
  `remarks` text COLLATE utf8mb4_general_ci,
  `school_id` int NOT NULL,
  `session_id` int DEFAULT NULL,
  `shortlisted_by` int DEFAULT NULL,
  `shortlisted_at` datetime DEFAULT NULL,
  `is_deleted` tinyint(1) NOT NULL DEFAULT '0' COMMENT '0=Active, 1=Deleted',
  PRIMARY KEY (`shortlist_id`),
  KEY `idx_applicant_id` (`applicant_id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_is_deleted` (`is_deleted`),
  CONSTRAINT `fk_shortlist_applicant` FOREIGN KEY (`applicant_id`) REFERENCES `recruitment_applicants` (`applicant_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `recruitment_upcoming_interviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `recruitment_upcoming_interviews` (
  `interview_id` int DEFAULT NULL,
  `interview_date` date DEFAULT NULL,
  `interview_time` time DEFAULT NULL,
  `interview_mode` enum('In-Person','Online','Phone') DEFAULT NULL,
  `location` varchar(500) DEFAULT NULL,
  `applicant_name` varchar(201) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `designation` varchar(255) DEFAULT NULL,
  `result` enum('Pending','Selected','Rejected') DEFAULT NULL,
  `scheduled_by_name` varchar(101) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `recruitment_vacancies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `recruitment_vacancies` (
  `vacancy_id` int NOT NULL AUTO_INCREMENT,
  `designation_id` int DEFAULT NULL COMMENT 'FK to designations table',
  `designation` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `subjects` varchar(500) COLLATE utf8mb4_general_ci NOT NULL,
  `no_of_posts` int NOT NULL DEFAULT '1',
  `status` enum('Active','Closed') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Active',
  `description` text COLLATE utf8mb4_general_ci,
  `school_id` int NOT NULL,
  `session_id` int DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `is_deleted` tinyint(1) NOT NULL DEFAULT '0' COMMENT '0=Active, 1=Deleted',
  PRIMARY KEY (`vacancy_id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_status` (`status`),
  KEY `idx_designation_id` (`designation_id`),
  KEY `idx_is_deleted` (`is_deleted`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 */ /*!50003 TRIGGER `recruitment_vacancies_before_update` BEFORE UPDATE ON `recruitment_vacancies` FOR EACH ROW BEGIN
    SET NEW.updated_at = NOW();
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
DROP TABLE IF EXISTS `reference`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reference` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_reference_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `reports`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reports` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `description` text,
  `link` varchar(255) DEFAULT NULL,
  `active` tinyint(1) DEFAULT '1',
  `order_by` int DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `feature_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `feature_id` (`feature_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `reports_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reports_permissions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `report_id` int DEFAULT NULL,
  `feature_id` int DEFAULT NULL,
  `role_id` int DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `can_view` tinyint(1) DEFAULT '0',
  `can_add` tinyint(1) DEFAULT '0',
  `can_edit` tinyint(1) DEFAULT '0',
  `can_delete` tinyint(1) DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `mfeaturekey` (`feature_id`),
  KEY `reportkey` (`report_id`),
  KEY `rrolekey` (`role_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `active` int NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`),
  KEY `fk_roles_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `school`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `school` (
  `school_id` int NOT NULL AUTO_INCREMENT,
  `school_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(30) COLLATE utf8mb4_general_ci NOT NULL,
  `address` text COLLATE utf8mb4_general_ci NOT NULL,
  `url` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `date_of_establishment` date NOT NULL,
  `principal_name` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `school_type` enum('Public','Private','Charter') COLLATE utf8mb4_general_ci NOT NULL,
  `number_of_students` int DEFAULT '0',
  `accreditation` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `motto` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `logo` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `navbar_color` varchar(20) COLLATE utf8mb4_general_ci DEFAULT '#0f4c29',
  `active` int NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`school_id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `school_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `school_permissions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `role_id` int NOT NULL,
  `school_id` int NOT NULL,
  `active` int NOT NULL DEFAULT '1',
  `can_add` tinyint(1) DEFAULT '0',
  `can_view` tinyint(1) DEFAULT '0',
  `can_edit` tinyint(1) DEFAULT '0',
  `can_delete` tinyint(1) DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `role_id` (`role_id`),
  KEY `school_id` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `sections`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sections` (
  `id` int NOT NULL AUTO_INCREMENT,
  `section_name` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `class_id` int DEFAULT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_sections_school` (`school_id`),
  KEY `idx_class_id` (`class_id`),
  KEY `idx_school_id` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `session`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `session` (
  `session_id` int NOT NULL AUTO_INCREMENT,
  `session_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `icon` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '0',
  `view_permission` tinyint(1) DEFAULT '0',
  `edit_permission` tinyint(1) DEFAULT '0',
  `update_permission` tinyint(1) DEFAULT '0',
  `delete_permission` tinyint(1) DEFAULT '0',
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`session_id`),
  KEY `fk_session_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `session_events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `session_events` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `start_datetime` datetime NOT NULL,
  `end_datetime` datetime NOT NULL,
  `location` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `event_color` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `event_type` enum('Public','Private','All','Super Admin','Protected') COLLATE utf8mb4_general_ci NOT NULL,
  `session_id` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `session_id` (`session_id`),
  KEY `fk_session_events_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `setting_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `setting_permissions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `role_id` int NOT NULL,
  `setting_id` int NOT NULL,
  `can_add` int NOT NULL DEFAULT '0',
  `can_view` tinyint(1) DEFAULT '0',
  `can_edit` tinyint(1) DEFAULT '0',
  `can_delete` tinyint(1) DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `role_id` (`role_id`),
  KEY `setting_id` (`setting_id`),
  KEY `fk_setting_permissions_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `smtp_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `smtp_settings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email_engine` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `smtp_server` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `smtp_port` int NOT NULL,
  `smtp_username` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `smtp_password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `smtp_security` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `smtp_auth` tinyint(1) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `active` tinyint(1) DEFAULT '1',
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_smtp_settings_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `social_links`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `social_links` (
  `social_id` int NOT NULL AUTO_INCREMENT,
  `staff_id` int NOT NULL,
  `facebook_url` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `x_url` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `linkedin_url` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `instagram_url` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`social_id`),
  KEY `fk_social_links_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `source`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `source` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_source_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `staff`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `staff` (
  `staff_id` int NOT NULL AUTO_INCREMENT,
  `role_id` int DEFAULT NULL,
  `designation_id` int DEFAULT NULL,
  `department_id` int DEFAULT NULL,
  `first_name` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `last_name` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `father_name` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `mother_name` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `gender` enum('','Male','Female','Other') COLLATE utf8mb4_general_ci DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `doj` date DEFAULT NULL,
  `phone` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `emergency_phone` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `religion` varchar(200) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `caste` varchar(200) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `blood_group` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `medical_history` text COLLATE utf8mb4_general_ci,
  `marital_status` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `current_address` text COLLATE utf8mb4_general_ci,
  `permanent_address` text COLLATE utf8mb4_general_ci,
  `pan` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `qualification` text COLLATE utf8mb4_general_ci,
  `experience` text COLLATE utf8mb4_general_ci,
  `basic_salary` double DEFAULT '0',
  `note` text COLLATE utf8mb4_general_ci,
  `disable_id` int DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`staff_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `staff_attendance`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `staff_attendance` (
  `attendance_id` int NOT NULL AUTO_INCREMENT,
  `staff_id` int DEFAULT NULL,
  `is_student` int DEFAULT NULL,
  `session_id` int NOT NULL,
  `attendance_date` date NOT NULL,
  `attendance_type` enum('present','late','absent','half_day','holiday') COLLATE utf8mb4_general_ci NOT NULL,
  `check_in_time` time DEFAULT NULL,
  `check_out_time` time DEFAULT NULL,
  `comments` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`attendance_id`),
  KEY `staff_id` (`staff_id`),
  KEY `session_id` (`session_id`),
  KEY `fk_staff_attendance_school` (`school_id`),
  KEY `idx_staff_date` (`staff_id`,`attendance_date`,`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `staff_payroll`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `staff_payroll` (
  `payroll_id` int NOT NULL AUTO_INCREMENT,
  `staff_payroll_id` int NOT NULL,
  `staff_id` int NOT NULL,
  `month` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `year` int DEFAULT NULL,
  `basic_salary` decimal(10,2) DEFAULT NULL,
  `total_allowance` decimal(10,2) DEFAULT NULL,
  `total_deduction` decimal(10,2) DEFAULT NULL,
  `gross_salary` decimal(10,2) DEFAULT NULL,
  `tax` decimal(10,2) DEFAULT NULL,
  `net_salary` decimal(10,2) DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `session_id` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`payroll_id`),
  KEY `session_id` (`session_id`),
  KEY `staff_payroll_id` (`staff_payroll_id`),
  KEY `fk_staff_payroll_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `student_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `student_categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`),
  KEY `fk_student_categories_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `student_documents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `student_documents` (
  `document_id` int NOT NULL AUTO_INCREMENT,
  `student_id` int DEFAULT NULL,
  `document_title` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `document_path` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`document_id`),
  KEY `student_id` (`student_id`),
  KEY `fk_student_documents_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `student_incidents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `student_incidents` (
  `std_incident_id` int NOT NULL AUTO_INCREMENT,
  `student_id` int NOT NULL,
  `incident_id` int NOT NULL,
  `session_id` int NOT NULL,
  `assigned_by` int DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`std_incident_id`),
  KEY `student_id` (`student_id`),
  KEY `session_id` (`session_id`),
  KEY `incident_id` (`incident_id`),
  KEY `fk_student_incidents_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `student_misc`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `student_misc` (
  `misc_id` int NOT NULL AUTO_INCREMENT,
  `student_id` int DEFAULT NULL,
  `bank_account_number` varchar(30) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `bank_name` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ifsc_code` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `national_id_number` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `local_id_number` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `rte` enum('Yes','No') COLLATE utf8mb4_general_ci DEFAULT NULL,
  `previous_school_details` text COLLATE utf8mb4_general_ci,
  `additional_note` text COLLATE utf8mb4_general_ci,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`misc_id`),
  KEY `student_id` (`student_id`),
  KEY `fk_student_misc_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `student_promotions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `student_promotions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `student_id` int NOT NULL,
  `from_class_id` int NOT NULL,
  `from_section_id` int DEFAULT NULL,
  `to_class_id` int NOT NULL,
  `to_section_id` int DEFAULT NULL,
  `from_session_id` int NOT NULL,
  `to_session_id` int NOT NULL,
  `promotion_status` enum('promoted','demoted','retained') COLLATE utf8mb4_general_ci DEFAULT 'promoted',
  `remarks` text COLLATE utf8mb4_general_ci,
  `promoted_by` int DEFAULT NULL COMMENT 'User ID who performed the promotion',
  `promoted_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_student_id` (`student_id`),
  KEY `idx_from_class` (`from_class_id`),
  KEY `idx_to_class` (`to_class_id`),
  KEY `idx_session` (`from_session_id`,`to_session_id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_promoted_at` (`promoted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Tracks student promotions between classes and sessions';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `students`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `students` (
  `student_id` int NOT NULL AUTO_INCREMENT,
  `admission_no` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `roll_no` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `class_id` int DEFAULT NULL,
  `section_id` int DEFAULT NULL,
  `first_name` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `last_name` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `gender` enum('Male','Female','Other') COLLATE utf8mb4_general_ci NOT NULL,
  `dob` date NOT NULL,
  `religion` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `caste` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `mobile_number` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `admission_date` date DEFAULT NULL,
  `photo_path` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `house_id` int DEFAULT NULL,
  `height` varchar(10) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `weight` varchar(10) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `measurement_date` date DEFAULT NULL,
  `medical_history` text COLLATE utf8mb4_general_ci,
  `blood_group_id` int DEFAULT NULL,
  `category_id` int DEFAULT NULL,
  `session_id` int NOT NULL,
  `disable_id` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`student_id`),
  UNIQUE KEY `admission_no` (`admission_no`),
  KEY `blood_group_id` (`blood_group_id`),
  KEY `category_id` (`category_id`),
  KEY `sessions_keys` (`session_id`),
  KEY `fk_students_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `subject_groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `subject_groups` (
  `subject_group_id` int NOT NULL AUTO_INCREMENT,
  `group_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `class_id` int NOT NULL,
  `section_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `subject_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `session_id` int NOT NULL,
  `comments` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`subject_group_id`),
  KEY `session_id` (`session_id`),
  KEY `fk_subject_groups_school` (`school_id`),
  KEY `idx_class_id` (`class_id`),
  KEY `idx_session_id` (`session_id`),
  KEY `idx_school_id` (`school_id`),
  CONSTRAINT `subject_groups_chk_1` CHECK (json_valid(`section_ids`)),
  CONSTRAINT `subject_groups_chk_2` CHECK (json_valid(`subject_ids`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `subject_teachers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `subject_teachers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `subject_id` int NOT NULL COMMENT 'Foreign key to subjects table',
  `teacher_id` int NOT NULL COMMENT 'Foreign key to system_users table (role_id=3)',
  `school_id` int NOT NULL COMMENT 'Foreign key to schools table',
  `assigned_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'When the teacher was assigned',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_subject_teacher_school` (`subject_id`,`teacher_id`,`school_id`),
  KEY `idx_subject_id` (`subject_id`),
  KEY `idx_teacher_id` (`teacher_id`),
  KEY `idx_school_id` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Stores subject-teacher assignments';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `subjects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `subjects` (
  `id` int NOT NULL AUTO_INCREMENT,
  `subject_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `subject_code` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `session_id` int DEFAULT NULL,
  `school_id` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `session_id` (`session_id`),
  KEY `fk_subjects_school` (`school_id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_session_id` (`session_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `syllabus_mapping`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `syllabus_mapping` (
  `id` int NOT NULL AUTO_INCREMENT,
  `school_id` int NOT NULL,
  `session_id` int NOT NULL,
  `class_id` int NOT NULL,
  `subject_id` int NOT NULL,
  `chapter_number` int DEFAULT NULL,
  `chapter_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `topic_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `estimated_hours` decimal(5,2) DEFAULT NULL,
  `start_month` int DEFAULT NULL COMMENT '1-12 representing months',
  `end_month` int DEFAULT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `learning_outcomes` text COLLATE utf8mb4_general_ci,
  `display_order` int DEFAULT '0',
  `is_active` tinyint(1) DEFAULT '1',
  `created_by` int NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_school_session` (`school_id`,`session_id`),
  KEY `idx_class_subject` (`class_id`,`subject_id`),
  KEY `idx_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `system_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `system_settings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `icon` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci NOT NULL,
  `href` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `view` varchar(150) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `active` int DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_system_settings_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `system_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `system_users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `first_name` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `last_name` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` varchar(30) COLLATE utf8mb4_general_ci DEFAULT 'active',
  `phone` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `role_id` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `is_active` tinyint(1) DEFAULT '1',
  `is_deleted` tinyint(1) DEFAULT '0',
  `last_login` datetime DEFAULT NULL,
  `failed_login_attempts` int DEFAULT '0',
  `profile_picture` varchar(255) COLLATE utf8mb4_general_ci DEFAULT 'assets/images/avatars/default-avatar.jpg',
  `address` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `country` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `city` varchar(150) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` enum('Male','Female','Other') COLLATE utf8mb4_general_ci DEFAULT NULL,
  `whatsapp` varchar(256) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `facebook` varchar(256) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `pinterest` varchar(256) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `instagram` varchar(256) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `about` text COLLATE utf8mb4_general_ci,
  `school_id` int DEFAULT NULL,
  `referance` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_role` (`role_id`),
  KEY `fk_system_users_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `ticket_files`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ticket_files` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ticket_id` int NOT NULL,
  `file_name` varchar(255) DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `uploaded_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `ticket_id` (`ticket_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `ticket_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ticket_logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ticket_id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `action` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `field_name` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `old_value` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `new_value` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `ticket_id` (`ticket_id`),
  KEY `user_id` (`user_id`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Tracks all changes made to tickets';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `ticket_replies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ticket_replies` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ticket_id` int DEFAULT NULL,
  `message` text,
  `file` text,
  `replied_by` int DEFAULT NULL,
  `replied_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `ticket_id` (`ticket_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `tickets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tickets` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) DEFAULT NULL,
  `description` text,
  `requester_name` varchar(256) DEFAULT NULL,
  `requester_email` varchar(50) DEFAULT NULL,
  `file` text,
  `category` enum('General','Technical','Academic','Fee Related') NOT NULL,
  `status` enum('Open','Pending','On hold','Solved','Closed') DEFAULT 'Open',
  `priority` enum('Low','Medium','High') DEFAULT 'Medium',
  `created_by` int DEFAULT NULL,
  `assigned_to` int DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `school_id` int DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `time_periods`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `time_periods` (
  `id` int NOT NULL AUTO_INCREMENT,
  `period_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `period_order` int NOT NULL,
  `period_type` enum('assembly','class','lunch_break') COLLATE utf8mb4_general_ci DEFAULT 'class' COMMENT 'short_break removed - only lunch break used',
  `class_id` int DEFAULT NULL COMMENT 'NULL = applies to all classes',
  `section_id` int DEFAULT NULL COMMENT 'NULL = applies to all sections',
  `school_id` int NOT NULL,
  `session_id` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_school_session` (`school_id`,`session_id`),
  KEY `idx_class_section` (`class_id`,`section_id`),
  KEY `idx_period_order` (`period_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Time periods generated from settings';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `timetable_generation_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `timetable_generation_log` (
  `id` int NOT NULL AUTO_INCREMENT,
  `class_id` int NOT NULL,
  `section_id` int DEFAULT NULL,
  `total_periods` int NOT NULL,
  `filled_periods` int NOT NULL,
  `generation_status` enum('success','partial','failed') COLLATE utf8mb4_general_ci DEFAULT 'success',
  `generation_notes` text COLLATE utf8mb4_general_ci,
  `generated_by` int NOT NULL,
  `school_id` int NOT NULL,
  `session_id` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_class_section` (`class_id`,`section_id`),
  KEY `idx_school_session` (`school_id`,`session_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Track timetable generation history';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `timetable_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `timetable_settings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `class_id` int DEFAULT NULL COMMENT 'NULL = global settings',
  `section_id` int DEFAULT NULL COMMENT 'NULL = class-level settings',
  `days_per_week` tinyint(1) DEFAULT '5' COMMENT 'Working days (5 or 6)',
  `school_start_time` time DEFAULT '08:00:00',
  `school_end_time` time DEFAULT '15:00:00',
  `period_duration` int DEFAULT '45' COMMENT 'Minutes per period',
  `assembly_time` time DEFAULT '07:45:00',
  `assembly_duration` int DEFAULT '15' COMMENT 'Minutes',
  `lunch_break_time` time DEFAULT '12:00:00',
  `lunch_break_duration` int DEFAULT '45' COMMENT 'Minutes',
  `periods_before_lunch` int DEFAULT '5',
  `short_break_time` time DEFAULT '00:00:00' COMMENT 'Deprecated - not used',
  `short_break_duration` int DEFAULT '0' COMMENT 'Deprecated - not used',
  `periods_before_short_break` int DEFAULT '0' COMMENT 'Deprecated - not used',
  `school_id` int NOT NULL,
  `session_id` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_settings` (`class_id`,`section_id`,`school_id`,`session_id`),
  KEY `idx_school_session` (`school_id`,`session_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Timetable generation settings';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `timetables`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `timetables` (
  `id` int NOT NULL AUTO_INCREMENT,
  `class_id` int NOT NULL,
  `section_id` int DEFAULT NULL,
  `subject_id` int NOT NULL,
  `teacher_id` int DEFAULT NULL,
  `time_period_id` int DEFAULT NULL,
  `day_of_week` tinyint(1) NOT NULL COMMENT '1=Mon, 2=Tue, ... 6=Sat',
  `room_number` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_general_ci,
  `is_generated` tinyint(1) DEFAULT '0' COMMENT '1=auto-generated, 0=manual',
  `school_id` int NOT NULL,
  `session_id` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_slot` (`class_id`,`section_id`,`time_period_id`,`day_of_week`,`session_id`),
  KEY `idx_class_section` (`class_id`,`section_id`),
  KEY `idx_teacher` (`teacher_id`),
  KEY `idx_subject` (`subject_id`),
  KEY `idx_school_session` (`school_id`,`session_id`),
  KEY `idx_day_period` (`day_of_week`,`time_period_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Timetable entries';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `video_comments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `video_comments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `recording_id` varchar(46) COLLATE utf8mb4_general_ci NOT NULL,
  `user_id` int NOT NULL,
  `comment_text` text COLLATE utf8mb4_general_ci NOT NULL,
  `timestamp_seconds` int DEFAULT '0',
  `color_scheme` varchar(20) COLLATE utf8mb4_general_ci DEFAULT 'default',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_recording_id` (`recording_id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `video_lectures`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `video_lectures` (
  `id` int NOT NULL AUTO_INCREMENT,
  `class_id` int NOT NULL COMMENT 'Reference to classes table',
  `section_id` int DEFAULT NULL COMMENT 'Optional section reference - NULL means for all sections',
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Video title',
  `description` text COLLATE utf8mb4_unicode_ci COMMENT 'Optional video description',
  `video_type` enum('youtube','external','upload') COLLATE utf8mb4_unicode_ci DEFAULT 'youtube' COMMENT 'Type of video source',
  `video_url` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'YouTube URL, external link, or path to uploaded video',
  `thumbnail_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Optional thumbnail image URL',
  `uploaded_by_id` int DEFAULT NULL COMMENT 'User ID who added the video',
  `school_id` int NOT NULL COMMENT 'School reference',
  `session_id` int NOT NULL COMMENT 'Academic session reference',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP COMMENT 'Upload timestamp',
  PRIMARY KEY (`id`),
  KEY `idx_class` (`class_id`),
  KEY `idx_section` (`section_id`),
  KEY `idx_school_session` (`school_id`,`session_id`),
  KEY `idx_uploaded_by` (`uploaded_by_id`),
  KEY `idx_video_type` (`video_type`),
  KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Stores video lectures for classes - YouTube links, external links, or uploaded videos';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `view_daily_collection`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `view_daily_collection` (
  `collection_date` date DEFAULT NULL,
  `total_students` bigint DEFAULT NULL,
  `total_transactions` bigint DEFAULT NULL,
  `total_collection` decimal(32,2) DEFAULT NULL,
  `total_fines` decimal(32,2) DEFAULT NULL,
  `total_discounts` decimal(32,2) DEFAULT NULL,
  `payment_mode` enum('cash','cheque','bank_transfer','online','card','other') DEFAULT NULL,
  `session_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `view_student_outstanding`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `view_student_outstanding` (
  `student_id` int DEFAULT NULL,
  `student_name` varchar(101) DEFAULT NULL,
  `admission_no` varchar(20) DEFAULT NULL,
  `class_name` varchar(50) DEFAULT NULL,
  `section_name` varchar(200) DEFAULT NULL,
  `fee_structure_id` int DEFAULT NULL,
  `fee_group` varchar(100) DEFAULT NULL,
  `net_amount` decimal(10,2) DEFAULT NULL,
  `paid_amount` decimal(10,2) DEFAULT NULL,
  `balance_amount` decimal(10,2) DEFAULT NULL,
  `payment_status` enum('pending','partial','paid','overdue','waived') DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `days_overdue` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `visitors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `visitors` (
  `visitor_id` int NOT NULL AUTO_INCREMENT,
  `purpose` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `meeting_with` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `visitor_name` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `phone` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `id_card` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `number_of_persons` int DEFAULT NULL,
  `status` varchar(50) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Active',
  `date` date DEFAULT NULL,
  `in_time` time DEFAULT NULL,
  `out_time` time DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `session_id` int DEFAULT NULL,
  `school_id` int DEFAULT NULL,
  PRIMARY KEY (`visitor_id`),
  KEY `session_id` (`session_id`),
  KEY `fk_visitors_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `webrtc_signals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `webrtc_signals` (
  `id` int NOT NULL AUTO_INCREMENT,
  `room_code` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `from_peer_id` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `to_peer_id` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `signal_type` enum('offer','answer','ice-candidate') COLLATE utf8mb4_general_ci NOT NULL,
  `signal_data` text COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `read` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `idx_room_to_peer` (`room_code`,`to_peer_id`,`read`),
  KEY `idx_created_at` (`created_at`),
  KEY `idx_from_peer` (`from_peer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Stores WebRTC signaling data for peer connections';
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

