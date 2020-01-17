/*
SQLyog Ultimate v13.1.1 (64 bit)
MySQL - 10.3.15-MariaDB : Database - yii2escyber
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`yii2escyber` /*!40100 DEFAULT CHARACTER SET latin1 */;

USE `yii2escyber`;

/*Table structure for table `tx_academic_year` */

DROP TABLE IF EXISTS `tx_academic_year`;

CREATE TABLE `tx_academic_year` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(10) DEFAULT NULL,
  `sequence` int(11) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

/*Data for the table `tx_academic_year` */

insert  into `tx_academic_year`(`id`,`title`,`sequence`,`description`,`create_time`,`update_time`,`create_by`,`update_by`,`verlock`) values 
(1,'2019-2020',1,'Tahun Ajaran 2019 / 2020',1551288227,1551288227,1,1,0);

/*Table structure for table `tx_album` */

DROP TABLE IF EXISTS `tx_album`;

CREATE TABLE `tx_album` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `album_type` int(11) DEFAULT NULL,
  `cover` varchar(500) DEFAULT NULL,
  `title` varchar(200) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `album_name_UNIQUE` (`title`),
  KEY `FK_tx_album_type` (`album_type`),
  CONSTRAINT `FK_tx_album_type` FOREIGN KEY (`album_type`) REFERENCES `tx_lookup` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

/*Data for the table `tx_album` */

/*Table structure for table `tx_applicant` */

DROP TABLE IF EXISTS `tx_applicant`;

CREATE TABLE `tx_applicant` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `record_number` varchar(15) DEFAULT NULL,
  `identity_number` varchar(50) DEFAULT NULL COMMENT 'NIK',
  `birth_certificate_number` varchar(100) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `gender_status` int(11) DEFAULT NULL,
  `birth_place` varchar(50) DEFAULT NULL,
  `date_birth` int(11) DEFAULT NULL,
  `religion_id` int(11) DEFAULT NULL,
  `citizenship_id` int(11) DEFAULT NULL,
  `address_street` varchar(50) DEFAULT NULL,
  `address_village` varchar(50) DEFAULT NULL,
  `address_sub_district` varchar(50) DEFAULT NULL,
  `address_city` varchar(50) DEFAULT NULL,
  `address_province` varchar(50) DEFAULT NULL,
  `phone_number` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `hobby` tinytext DEFAULT NULL,
  `blood_type` int(11) DEFAULT NULL,
  `height` int(11) DEFAULT NULL,
  `weight` int(11) DEFAULT NULL,
  `number_of_sibling` tinyint(4) DEFAULT NULL,
  `number_of_dependent` tinyint(4) DEFAULT NULL,
  `number_of_step_sibling` tinyint(4) DEFAULT NULL,
  `child_status` int(11) DEFAULT NULL,
  `birth_order` tinyint(4) DEFAULT NULL,
  `native_language` varchar(100) DEFAULT NULL,
  `illness` tinytext DEFAULT NULL,
  `disablility` tinytext DEFAULT NULL,
  `file_name` varchar(100) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_tx_applicant_user` (`user_id`),
  KEY `FK_tx_applicant_citizenship` (`citizenship_id`),
  KEY `FK_tx_applicant_religion` (`religion_id`),
  KEY `FK_tx_applicant_gender` (`gender_status`),
  KEY `FK_tx_applicant_blood_type` (`blood_type`),
  KEY `FK_tx_applicant_child_status` (`child_status`),
  CONSTRAINT `FK_tx_applicant_blood_type` FOREIGN KEY (`blood_type`) REFERENCES `tx_lookup` (`id`),
  CONSTRAINT `FK_tx_applicant_child_status` FOREIGN KEY (`child_status`) REFERENCES `tx_lookup` (`id`),
  CONSTRAINT `FK_tx_applicant_citizenship` FOREIGN KEY (`citizenship_id`) REFERENCES `tx_citizenship` (`id`),
  CONSTRAINT `FK_tx_applicant_gender` FOREIGN KEY (`gender_status`) REFERENCES `tx_lookup` (`id`),
  CONSTRAINT `FK_tx_applicant_religion` FOREIGN KEY (`religion_id`) REFERENCES `tx_religion` (`id`),
  CONSTRAINT `FK_tx_applicant_user` FOREIGN KEY (`user_id`) REFERENCES `tx_user` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

/*Data for the table `tx_applicant` */

insert  into `tx_applicant`(`id`,`user_id`,`record_number`,`identity_number`,`birth_certificate_number`,`title`,`gender_status`,`birth_place`,`date_birth`,`religion_id`,`citizenship_id`,`address_street`,`address_village`,`address_sub_district`,`address_city`,`address_province`,`phone_number`,`email`,`hobby`,`blood_type`,`height`,`weight`,`number_of_sibling`,`number_of_dependent`,`number_of_step_sibling`,`child_status`,`birth_order`,`native_language`,`illness`,`disablility`,`file_name`,`description`,`create_time`,`update_time`,`create_by`,`update_by`,`verlock`) values 
(3,4,'1900002','','','',NULL,'',18000,NULL,NULL,'','','','','','','test@oke.com','',NULL,NULL,NULL,NULL,NULL,NULL,15,NULL,'','','','oH0mciXn5dcisXDxW6jUDdZ-pfsx7JQ1.jpg','',1551370567,1551625925,NULL,4,5);

/*Table structure for table `tx_applicant_academic` */

DROP TABLE IF EXISTS `tx_applicant_academic`;

CREATE TABLE `tx_applicant_academic` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `applicant_id` int(11) DEFAULT NULL,
  `title` varchar(50) DEFAULT NULL,
  `academic_year_id` int(11) DEFAULT NULL,
  `national_registration_number` varchar(20) DEFAULT NULL COMMENT 'NISN',
  `school_registration_number` varchar(20) DEFAULT NULL COMMENT 'NIS',
  `residence_id` int(11) DEFAULT NULL,
  `address_street` varchar(50) DEFAULT NULL,
  `address_village` varchar(50) DEFAULT NULL,
  `address_sub_district` varchar(50) DEFAULT NULL,
  `address_city` varchar(50) DEFAULT NULL,
  `address_province` varchar(50) DEFAULT NULL,
  `distance` tinyint(4) DEFAULT NULL,
  `transportation_id` int(11) DEFAULT NULL,
  `tuition_payer_status` int(11) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_tx_applicant_academic` (`applicant_id`),
  KEY `FK_tx_applicant_academic_year` (`academic_year_id`),
  KEY `FK_tx_applicant_academic_residence` (`residence_id`),
  KEY `FK_tx_applicant_academic_transportation` (`transportation_id`),
  KEY `FK_tx_applicant_academic_tuition` (`tuition_payer_status`),
  CONSTRAINT `FK_tx_applicant_academic` FOREIGN KEY (`applicant_id`) REFERENCES `tx_applicant` (`id`),
  CONSTRAINT `FK_tx_applicant_academic_residence` FOREIGN KEY (`residence_id`) REFERENCES `tx_residence` (`id`),
  CONSTRAINT `FK_tx_applicant_academic_transportation` FOREIGN KEY (`transportation_id`) REFERENCES `tx_transportation` (`id`),
  CONSTRAINT `FK_tx_applicant_academic_tuition` FOREIGN KEY (`tuition_payer_status`) REFERENCES `tx_lookup` (`id`),
  CONSTRAINT `FK_tx_applicant_academic_year` FOREIGN KEY (`academic_year_id`) REFERENCES `tx_academic_year` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*Data for the table `tx_applicant_academic` */

/*Table structure for table `tx_applicant_almamater` */

DROP TABLE IF EXISTS `tx_applicant_almamater`;

CREATE TABLE `tx_applicant_almamater` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `applicant_id` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL COMMENT 'almamater name',
  `national_registration_number` varchar(20) DEFAULT NULL,
  `school_registration_number` varchar(20) DEFAULT NULL,
  `educational_stage_id` int(11) DEFAULT NULL,
  `school_status` int(11) DEFAULT NULL,
  `phone_number` varchar(100) DEFAULT NULL,
  `date_graduation` int(11) DEFAULT NULL,
  `study_time_length` tinyint(4) DEFAULT NULL,
  `certificate_serial_number` varchar(15) DEFAULT NULL COMMENT 'nomor seri ijazah',
  `examination_serial_number` varchar(15) DEFAULT NULL COMMENT 'nomor seri skhun',
  `examination_card_number` varchar(15) DEFAULT NULL COMMENT 'nomor peserta ujian',
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_tx_applicant_almamater` (`applicant_id`),
  KEY `FK_tx_applicant_almamater_school_status` (`school_status`),
  KEY `FK_tx_applicant_almamater_educational_stage` (`educational_stage_id`),
  CONSTRAINT `FK_tx_applicant_almamater` FOREIGN KEY (`applicant_id`) REFERENCES `tx_applicant` (`id`),
  CONSTRAINT `FK_tx_applicant_almamater_educational_stage` FOREIGN KEY (`educational_stage_id`) REFERENCES `tx_educational_stage` (`id`),
  CONSTRAINT `FK_tx_applicant_almamater_school_status` FOREIGN KEY (`school_status`) REFERENCES `tx_lookup` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

/*Data for the table `tx_applicant_almamater` */

insert  into `tx_applicant_almamater`(`id`,`applicant_id`,`title`,`national_registration_number`,`school_registration_number`,`educational_stage_id`,`school_status`,`phone_number`,`date_graduation`,`study_time_length`,`certificate_serial_number`,`examination_serial_number`,`examination_card_number`,`description`,`create_time`,`update_time`,`create_by`,`update_by`,`verlock`) values 
(3,3,'asdf','24234','23424',3,26,'6465',1552366800,3,'2342','234','234','No Telpon Wali Kelas & Guru BP : ',1551370567,1551623991,NULL,4,2);

/*Table structure for table `tx_applicant_document` */

DROP TABLE IF EXISTS `tx_applicant_document`;

CREATE TABLE `tx_applicant_document` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `applicant_id` int(11) DEFAULT NULL,
  `document_id` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `file_name` varchar(200) DEFAULT NULL,
  `document_status` int(11) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_tx_applicant_document_applicant` (`applicant_id`),
  KEY `FK_tx_applicant_document_document` (`document_id`),
  KEY `FK_tx_applicant_document_lookup_status` (`document_status`),
  CONSTRAINT `FK_tx_applicant_document_applicant` FOREIGN KEY (`applicant_id`) REFERENCES `tx_applicant` (`id`),
  CONSTRAINT `FK_tx_applicant_document_document` FOREIGN KEY (`document_id`) REFERENCES `tx_document` (`id`),
  CONSTRAINT `FK_tx_applicant_document_lookup_status` FOREIGN KEY (`document_status`) REFERENCES `tx_lookup` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*Data for the table `tx_applicant_document` */

/*Table structure for table `tx_applicant_family` */

DROP TABLE IF EXISTS `tx_applicant_family`;

CREATE TABLE `tx_applicant_family` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `applicant_id` int(11) DEFAULT NULL,
  `family_type` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `identity_number` varchar(50) DEFAULT NULL,
  `birth_place` varchar(100) DEFAULT NULL,
  `date_birth` int(11) DEFAULT NULL,
  `religion_id` int(11) DEFAULT NULL,
  `educational_stage_id` int(11) DEFAULT NULL,
  `occupation_id` int(11) DEFAULT NULL,
  `income_id` int(11) DEFAULT NULL,
  `phone_number` varchar(50) DEFAULT NULL,
  `citizenship_id` int(11) DEFAULT NULL,
  `address_street` varchar(50) DEFAULT NULL,
  `address_village` varchar(50) DEFAULT NULL,
  `address_sub_district` varchar(50) DEFAULT NULL,
  `address_city` varchar(50) DEFAULT NULL,
  `address_province` varchar(50) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_tx_applicant_family` (`applicant_id`),
  KEY `FK_tx_applicant_family_type` (`family_type`),
  KEY `FK_tx_applicant_family_income` (`income_id`),
  KEY `FK_tx_applicant_family_religion` (`religion_id`),
  KEY `FK_tx_applicant_family_occupation` (`occupation_id`),
  KEY `FK_tx_applicant_family_citizenship` (`citizenship_id`),
  KEY `FK_tx_applicant_family_educational_stage` (`educational_stage_id`),
  CONSTRAINT `FK_tx_applicant_family` FOREIGN KEY (`applicant_id`) REFERENCES `tx_applicant` (`id`),
  CONSTRAINT `FK_tx_applicant_family_citizenship` FOREIGN KEY (`citizenship_id`) REFERENCES `tx_citizenship` (`id`),
  CONSTRAINT `FK_tx_applicant_family_educational_stage` FOREIGN KEY (`educational_stage_id`) REFERENCES `tx_educational_stage` (`id`),
  CONSTRAINT `FK_tx_applicant_family_income` FOREIGN KEY (`income_id`) REFERENCES `tx_income` (`id`),
  CONSTRAINT `FK_tx_applicant_family_occupation` FOREIGN KEY (`occupation_id`) REFERENCES `tx_occupation` (`id`),
  CONSTRAINT `FK_tx_applicant_family_religion` FOREIGN KEY (`religion_id`) REFERENCES `tx_religion` (`id`),
  CONSTRAINT `FK_tx_applicant_family_type` FOREIGN KEY (`family_type`) REFERENCES `tx_lookup` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=latin1;

/*Data for the table `tx_applicant_family` */

insert  into `tx_applicant_family`(`id`,`applicant_id`,`family_type`,`title`,`identity_number`,`birth_place`,`date_birth`,`religion_id`,`educational_stage_id`,`occupation_id`,`income_id`,`phone_number`,`citizenship_id`,`address_street`,`address_village`,`address_sub_district`,`address_city`,`address_province`,`description`,`create_time`,`update_time`,`create_by`,`update_by`,`verlock`) values 
(6,3,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,1551370567,1551370567,NULL,NULL,0),
(7,3,28,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,1551445246,1551445246,4,4,0),
(8,3,29,'asdfasdf','asdf','asdf',1553446800,4,NULL,NULL,NULL,'',NULL,'','','','','','',1551445253,1551602076,4,4,1),
(9,3,30,'wwerwre','werwer','werwrw',1553533200,4,4,5,NULL,'',1,'','','','','','',1551445522,1551602159,4,4,1);

/*Table structure for table `tx_applicant_grade` */

DROP TABLE IF EXISTS `tx_applicant_grade`;

CREATE TABLE `tx_applicant_grade` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `applicant_id` int(11) DEFAULT NULL,
  `course_id` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `semester_id` int(11) DEFAULT NULL,
  `grade` decimal(18,2) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_tx_applicant_grade_semester` (`semester_id`),
  KEY `FK_tx_applicant_grade_course` (`course_id`),
  KEY `FK_tx_applicant_grade_applicnat` (`applicant_id`),
  CONSTRAINT `FK_tx_applicant_grade_applicnat` FOREIGN KEY (`applicant_id`) REFERENCES `tx_applicant` (`id`),
  CONSTRAINT `FK_tx_applicant_grade_course` FOREIGN KEY (`course_id`) REFERENCES `tx_course` (`id`),
  CONSTRAINT `FK_tx_applicant_grade_semester` FOREIGN KEY (`semester_id`) REFERENCES `tx_semester` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=latin1;

/*Data for the table `tx_applicant_grade` */

insert  into `tx_applicant_grade`(`id`,`applicant_id`,`course_id`,`title`,`semester_id`,`grade`,`description`,`create_time`,`update_time`,`create_by`,`update_by`,`verlock`) values 
(18,3,NULL,NULL,NULL,NULL,NULL,1551370568,1551370568,NULL,NULL,0),
(19,3,1,'Pendidikan Agama',1,78.98,NULL,1551445565,1551602541,4,4,1),
(20,3,2,'Bahasa Indonesia',1,0.00,NULL,1551445565,1551602541,4,4,2),
(21,3,3,'Bahasa Inggris',1,0.00,NULL,1551445565,1551602541,4,4,2),
(22,3,4,'Matematika',1,0.00,NULL,1551445566,1551602541,4,4,2),
(23,3,5,'IPA',1,0.00,NULL,1551445566,1551602541,4,4,2),
(24,3,1,'Pendidikan Agama',2,0.00,NULL,1551625485,1551625485,4,4,0),
(25,3,2,'Bahasa Indonesia',2,0.00,NULL,1551625485,1551625485,4,4,0),
(26,3,3,'Bahasa Inggris',2,0.00,NULL,1551625485,1551625485,4,4,0),
(27,3,4,'Matematika',2,0.00,NULL,1551625486,1551625486,4,4,0),
(28,3,5,'IPA',2,0.00,NULL,1551625486,1551625486,4,4,0),
(29,3,1,'Pendidikan Agama',3,0.00,NULL,1551625490,1551625490,4,4,0),
(30,3,2,'Bahasa Indonesia',3,0.00,NULL,1551625490,1551625490,4,4,0),
(31,3,3,'Bahasa Inggris',3,0.00,NULL,1551625490,1551625490,4,4,0),
(32,3,4,'Matematika',3,0.00,NULL,1551625490,1551625490,4,4,0),
(33,3,5,'IPA',3,0.00,NULL,1551625490,1551625490,4,4,0);

/*Table structure for table `tx_applicant_standing` */

DROP TABLE IF EXISTS `tx_applicant_standing`;

CREATE TABLE `tx_applicant_standing` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `applicant_id` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `final_status` int(11) DEFAULT NULL,
  `date_final` int(11) DEFAULT NULL,
  `approval_status` int(11) DEFAULT NULL,
  `date_approval` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_tx_applicant_standing_applicant` (`applicant_id`),
  KEY `FK_tx_applicant_standing_final` (`final_status`),
  KEY `FK_tx_applicant_standing_approval` (`approval_status`),
  CONSTRAINT `FK_tx_applicant_standing_applicant` FOREIGN KEY (`applicant_id`) REFERENCES `tx_applicant` (`id`),
  CONSTRAINT `FK_tx_applicant_standing_approval` FOREIGN KEY (`approval_status`) REFERENCES `tx_lookup` (`id`),
  CONSTRAINT `FK_tx_applicant_standing_final` FOREIGN KEY (`final_status`) REFERENCES `tx_lookup` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

/*Data for the table `tx_applicant_standing` */

insert  into `tx_applicant_standing`(`id`,`applicant_id`,`title`,`final_status`,`date_final`,`approval_status`,`date_approval`,`description`,`create_time`,`update_time`,`create_by`,`update_by`,`verlock`) values 
(2,3,NULL,2,1551624039,2,NULL,NULL,1551370607,1551625153,4,1,8);

/*Table structure for table `tx_archive` */

DROP TABLE IF EXISTS `tx_archive`;

CREATE TABLE `tx_archive` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(200) DEFAULT NULL,
  `file_name` varchar(200) DEFAULT NULL,
  `archive_url` varchar(500) DEFAULT NULL,
  `size` int(11) DEFAULT NULL,
  `mime_type` varchar(100) DEFAULT NULL,
  `download_counter` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

/*Data for the table `tx_archive` */

/*Table structure for table `tx_area` */

DROP TABLE IF EXISTS `tx_area`;

CREATE TABLE `tx_area` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*Data for the table `tx_area` */

/*Table structure for table `tx_auth_assignment` */

DROP TABLE IF EXISTS `tx_auth_assignment`;

CREATE TABLE `tx_auth_assignment` (
  `item_name` varchar(64) COLLATE utf8_unicode_ci NOT NULL,
  `user_id` varchar(64) COLLATE utf8_unicode_ci NOT NULL,
  `created_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`item_name`,`user_id`),
  KEY `auth_assignment_user_id_idx` (`user_id`),
  CONSTRAINT `tx_auth_assignment_ibfk_1` FOREIGN KEY (`item_name`) REFERENCES `tx_auth_item` (`name`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Data for the table `tx_auth_assignment` */

insert  into `tx_auth_assignment`(`item_name`,`user_id`,`created_at`) values 
('admin','1',1525160867),
('reguler','4',1551370567);

/*Table structure for table `tx_auth_item` */

DROP TABLE IF EXISTS `tx_auth_item`;

CREATE TABLE `tx_auth_item` (
  `name` varchar(64) COLLATE utf8_unicode_ci NOT NULL,
  `type` smallint(6) NOT NULL,
  `description` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `rule_name` varchar(64) COLLATE utf8_unicode_ci DEFAULT NULL,
  `data` blob DEFAULT NULL,
  `created_at` int(11) DEFAULT NULL,
  `updated_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`name`),
  KEY `rule_name` (`rule_name`),
  KEY `idx-auth_item-type` (`type`),
  CONSTRAINT `tx_auth_item_ibfk_1` FOREIGN KEY (`rule_name`) REFERENCES `tx_auth_rule` (`name`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Data for the table `tx_auth_item` */

insert  into `tx_auth_item`(`name`,`type`,`description`,`rule_name`,`data`,`created_at`,`updated_at`) values 
('admin',1,'Admin',NULL,NULL,1512398979,1546191619),
('create-academic-year',2,'Create Academic Year',NULL,NULL,1546180222,1546180222),
('create-album',2,'Create Album',NULL,NULL,1525157509,1525157509),
('create-applicant',2,'Create Applicant',NULL,NULL,1546180495,1546180495),
('create-archive',2,'Create Archive',NULL,NULL,1525157675,1525157675),
('create-author',2,'Create Author',NULL,NULL,1525157796,1525157796),
('create-blog',2,'Create Blog',NULL,NULL,1525157867,1525157867),
('create-category',2,'Create Category',NULL,NULL,1525157955,1525157955),
('create-citizenship',2,'Create Citizenship',NULL,NULL,1546187097,1546187097),
('create-comment',2,'Create Comment',NULL,NULL,1525158012,1525158012),
('create-content',2,'Create Content',NULL,NULL,1525158072,1525158072),
('create-course',2,'Create Course',NULL,NULL,1546187162,1546187162),
('create-document',2,'Create Document',NULL,NULL,1551191603,1551191603),
('create-educational-stage',2,'Create Educational Stage',NULL,NULL,1546187233,1546187233),
('create-employment',2,'Create Employment',NULL,NULL,1525158127,1525158127),
('create-event',2,'Create Event',NULL,NULL,1525158262,1525158262),
('create-feature',2,'Create Feature',NULL,NULL,1546187309,1546187309),
('create-income',2,'Create Income',NULL,NULL,1546187391,1546187391),
('create-lookup',2,'Create Lookup',NULL,NULL,1525158317,1525158317),
('create-master',2,'Create Master',NULL,NULL,1525157380,1551191887),
('create-measure',2,'Create Measure',NULL,NULL,1546187463,1546187463),
('create-occupation',2,'Create Occupation',NULL,NULL,1546187540,1546187540),
('create-office',2,'Create Office',NULL,NULL,1525158381,1525158381),
('create-page',2,'Create Page',NULL,NULL,1525158462,1525158462),
('create-page-type',2,'Create Page Type',NULL,NULL,1525158549,1525158549),
('create-photo',2,'Create Photo',NULL,NULL,1525158617,1525158617),
('create-pricing',2,'Create Pricing',NULL,NULL,1546187710,1546187710),
('create-product',2,'Create Product',NULL,NULL,1546187013,1546187013),
('create-product-type',2,'Create Product Type',NULL,NULL,1546191477,1546191477),
('create-profile',2,'Create Profile',NULL,NULL,1525158723,1525158723),
('create-quote',2,'Create Quote',NULL,NULL,1525158789,1525158789),
('create-religion',2,'Create Religion',NULL,NULL,1546188986,1546188986),
('create-residence',2,'Create Residence',NULL,NULL,1546189079,1546189079),
('create-semester',2,'Create Semester',NULL,NULL,1551191714,1551191714),
('create-staff',2,'Create Staff',NULL,NULL,1525158861,1525158861),
('create-subscriber',2,'Create Subscriber',NULL,NULL,1525159056,1525159056),
('create-theme',2,'Create Theme',NULL,NULL,1525159126,1525159126),
('create-transaction',2,'Create Transaction',NULL,NULL,1525157439,1525160284),
('create-transportation',2,'Create Transportation',NULL,NULL,1546189149,1546189822),
('delete-academic-year',2,'Delete Academic Year',NULL,NULL,1546180306,1546180306),
('delete-album',2,'Delete Album',NULL,NULL,1525157549,1525157549),
('delete-applicant',2,'Delete Applicant',NULL,NULL,1546180531,1546180531),
('delete-archive',2,'Delete Archive',NULL,NULL,1525157720,1525157720),
('delete-author',2,'Delete Author',NULL,NULL,1525157843,1525157843),
('delete-blog',2,'Delete Blog',NULL,NULL,1525157896,1525157896),
('delete-category',2,'Delete Category',NULL,NULL,1525157992,1525157992),
('delete-citizenship',2,'Delete Citizenship',NULL,NULL,1546187124,1546187124),
('delete-comment',2,'Delete Comment',NULL,NULL,1525158049,1525158049),
('delete-content',2,'Delete Content',NULL,NULL,1525158100,1525158100),
('delete-course',2,'Delete Course',NULL,NULL,1546187189,1546187189),
('delete-document',2,'Delete Document',NULL,NULL,1551191642,1551191642),
('delete-educational-stage',2,'Delete Educational Stage',NULL,NULL,1546187265,1546187265),
('delete-employment',2,'Delete Employment',NULL,NULL,1525158168,1525158168),
('delete-event',2,'Delete Event',NULL,NULL,1525158293,1525158293),
('delete-feature',2,'Delete Feature',NULL,NULL,1546187338,1546187338),
('delete-income',2,'Delete Income',NULL,NULL,1546187425,1546187425),
('delete-lookup',2,'Delete Lookup',NULL,NULL,1525158353,1525158353),
('delete-master',2,'Delete Master',NULL,NULL,1525157409,1551191865),
('delete-measure',2,'Delete Measure',NULL,NULL,1546187502,1546187502),
('delete-occupation',2,'Delete Occupation',NULL,NULL,1546187574,1546187574),
('delete-office',2,'Delete Office',NULL,NULL,1525158430,1525158430),
('delete-page',2,'Delete Page',NULL,NULL,1525158528,1525158528),
('delete-page-type',2,'Delete Page Type',NULL,NULL,1525158589,1525158589),
('delete-photo',2,'Delete Photo',NULL,NULL,1525158698,1525158698),
('delete-pricing',2,'Delete Pricing',NULL,NULL,1546187739,1546187739),
('delete-product',2,'Delete Product',NULL,NULL,1546187051,1546187051),
('delete-product-type',2,'Delete Product Type',NULL,NULL,1546191506,1546191506),
('delete-profile',2,'Delete Profile',NULL,NULL,1525158764,1525158764),
('delete-quote',2,'Delete Quote',NULL,NULL,1525158841,1525158841),
('delete-religion',2,'Delete Religion',NULL,NULL,1546189028,1546189028),
('delete-residence',2,'Delete Residence',NULL,NULL,1546189108,1546189108),
('delete-semester',2,'Delete Semester',NULL,NULL,1551191743,1551191743),
('delete-staff',2,'Delete Staff',NULL,NULL,1525158966,1525158966),
('delete-subscriber',2,'Delete Subscriber',NULL,NULL,1525159103,1525159103),
('delete-theme',2,'Delete Theme',NULL,NULL,1525159181,1525159181),
('delete-transaction',2,'Delete Transaction',NULL,NULL,1525157483,1525160303),
('delete-transportation',2,'Delete Transportation',NULL,NULL,1546189176,1546189733),
('guest',1,'Guest',NULL,NULL,1525156986,1525156986),
('index-academic-year',2,'Index Academic Year',NULL,NULL,1546180280,1546180280),
('index-album',2,'Index Album',NULL,NULL,1525157526,1525157526),
('index-applicant',2,'Index Applicant',NULL,NULL,1546180506,1546180506),
('index-archive',2,'Index Archive',NULL,NULL,1525157695,1525157695),
('index-author',2,'Index Author',NULL,NULL,1525157816,1525157816),
('index-blog',2,'Index Blog',NULL,NULL,1525157881,1525157881),
('index-category',2,'Index Category',NULL,NULL,1525157975,1525157975),
('index-citizenship',2,'Index Citizenship',NULL,NULL,1546187133,1546187133),
('index-comment',2,'Index Comment',NULL,NULL,1525158032,1525158032),
('index-content',2,'Index Content',NULL,NULL,1525158085,1525158085),
('index-course',2,'Index Course',NULL,NULL,1546187197,1546187197),
('index-document',2,'Index Document',NULL,NULL,1551191625,1551191625),
('index-educational-stage',2,'Index Educational Stage',NULL,NULL,1546187277,1546187277),
('index-employment',2,'Index Employment',NULL,NULL,1525158150,1525158150),
('index-event',2,'Index Event',NULL,NULL,1525158276,1525158276),
('index-feature',2,'Index Feature',NULL,NULL,1546187347,1546187347),
('index-income',2,'Index Income',NULL,NULL,1546187436,1546187436),
('index-lookup',2,'Index Lookup',NULL,NULL,1525158333,1525158333),
('index-master',2,'Index Master',NULL,NULL,1525157393,1551191960),
('index-measure',2,'Index Measure',NULL,NULL,1546187510,1546187510),
('index-occupation',2,'Index Occupation',NULL,NULL,1546187585,1546187585),
('index-office',2,'Index Office',NULL,NULL,1525158405,1525158405),
('index-page',2,'Index Page',NULL,NULL,1525158477,1525158477),
('index-page-type',2,'Index Page Type',NULL,NULL,1525158570,1525158570),
('index-photo',2,'Index Photo',NULL,NULL,1525158641,1525158641),
('index-pricing',2,'Index Pricing',NULL,NULL,1546187759,1546187759),
('index-product',2,'Index Product',NULL,NULL,1546187042,1546187042),
('index-product-type',2,'Index Product Type',NULL,NULL,1546191517,1546191517),
('index-profile',2,'Index Profile',NULL,NULL,1525158743,1525158743),
('index-quote',2,'Index Quote',NULL,NULL,1525158812,1525158812),
('index-religion',2,'Index Religion',NULL,NULL,1546189050,1546189050),
('index-residence',2,'Index Residence',NULL,NULL,1546189117,1546189117),
('index-semester',2,'Index Semester',NULL,NULL,1551191723,1551191723),
('index-staff',2,'Index Staff',NULL,NULL,1525158877,1525158877),
('index-subscriber',2,'Index Subscriber',NULL,NULL,1525159080,1525159080),
('index-theme',2,'Index Theme',NULL,NULL,1525159151,1525159151),
('index-transaction',2,'Index Transaction',NULL,NULL,1525157460,1525160347),
('index-transportation',2,'Index Transportation',NULL,NULL,1546189188,1546189827),
('reguler',1,'Reguler',NULL,NULL,1514393890,1546190217),
('update-academic-year',2,'Update Academic Year',NULL,NULL,1546180333,1546180333),
('update-album',2,'Update Album',NULL,NULL,1525157518,1525157518),
('update-applicant',2,'Update Applicant',NULL,NULL,1546180541,1546180541),
('update-archive',2,'Update Archive',NULL,NULL,1525157684,1525157684),
('update-author',2,'Update Author',NULL,NULL,1525157804,1525157804),
('update-blog',2,'Update Blog',NULL,NULL,1525157875,1525157875),
('update-category',2,'Update Category',NULL,NULL,1525157964,1525157964),
('update-citizenship',2,'Update Citizenship',NULL,NULL,1546187107,1546187107),
('update-comment',2,'Update Comment',NULL,NULL,1525158019,1525158019),
('update-content',2,'Update Content',NULL,NULL,1525158079,1525158079),
('update-course',2,'Update Course',NULL,NULL,1546187173,1546187173),
('update-document',2,'Update Document',NULL,NULL,1551191652,1551191652),
('update-educational-stage',2,'Update Educational Stage',NULL,NULL,1546187243,1546187243),
('update-employment',2,'Update Employment',NULL,NULL,1525158139,1525158139),
('update-event',2,'Update Event',NULL,NULL,1525158269,1525158269),
('update-feature',2,'Update Feature',NULL,NULL,1546187317,1546187317),
('update-income',2,'Update Income',NULL,NULL,1546187400,1546187400),
('update-lookup',2,'Update Lookup',NULL,NULL,1525158323,1525158323),
('update-master',2,'Update Master',NULL,NULL,1525157385,1551191976),
('update-measure',2,'Update Mesure',NULL,NULL,1546187481,1546187481),
('update-occupation',2,'Update Occupation',NULL,NULL,1546187552,1546187552),
('update-office',2,'Update Office',NULL,NULL,1525158392,1525158392),
('update-page',2,'Update Page',NULL,NULL,1525158469,1525158469),
('update-page-type',2,'Update Page Type',NULL,NULL,1525158557,1525158557),
('update-photo',2,'Update Photo',NULL,NULL,1525158625,1525158625),
('update-pricing',2,'Update Pricing',NULL,NULL,1546187719,1546187719),
('update-product',2,'Update Product',NULL,NULL,1546187023,1546187023),
('update-product-type',2,'Update Product Type',NULL,NULL,1546191486,1546191486),
('update-profile',2,'Update Profile',NULL,NULL,1525158735,1525158735),
('update-quote',2,'Update Quote',NULL,NULL,1525158802,1525158802),
('update-religion',2,'Update Religion',NULL,NULL,1546188996,1546188996),
('update-residence',2,'Update Residence',NULL,NULL,1546189089,1546189089),
('update-semester',2,'Update Semester',NULL,NULL,1551191776,1551191776),
('update-staff',2,'Update Staff',NULL,NULL,1525158867,1525158867),
('update-subscriber',2,'Update Subscriber',NULL,NULL,1525159068,1525159068),
('update-theme',2,'Update Theme',NULL,NULL,1525159142,1525159142),
('update-transaction',2,'Update Transaction',NULL,NULL,1525157449,1525160372),
('update-transportation',2,'Update Transportation',NULL,NULL,1546189158,1546189829),
('view-academic-year',2,'View Academic Year',NULL,NULL,1546180264,1546180264),
('view-album',2,'View Album',NULL,NULL,1525157535,1525157535),
('view-applicant',2,'View Applicant',NULL,NULL,1546180518,1546180518),
('view-archive',2,'View Archive',NULL,NULL,1525157709,1525157709),
('view-author',2,'View Author',NULL,NULL,1525157824,1525157824),
('view-blog',2,'View Blog',NULL,NULL,1525157889,1525157889),
('view-category',2,'View Category',NULL,NULL,1525157984,1525157984),
('view-citizenship',2,'View Citizenship',NULL,NULL,1546187115,1546187115),
('view-comment',2,'View Comment',NULL,NULL,1525158040,1525158040),
('view-content',2,'View Content',NULL,NULL,1525158092,1525158092),
('view-course',2,'View Course',NULL,NULL,1546187182,1546187182),
('view-document',2,'View Document',NULL,NULL,1551191634,1551191634),
('view-educational-stage',2,'View Educational Stage',NULL,NULL,1546187253,1546187253),
('view-employment',2,'View Employment',NULL,NULL,1525158158,1525158158),
('view-event',2,'View Event',NULL,NULL,1525158284,1525158284),
('view-feature',2,'View Feature',NULL,NULL,1546187329,1546187329),
('view-income',2,'View Income',NULL,NULL,1546187416,1546187416),
('view-lookup',2,'View Lookup',NULL,NULL,1525158343,1525158343),
('view-master',2,'View Master',NULL,NULL,1525157402,1551192249),
('view-measure',2,'View Measure',NULL,NULL,1546187493,1546187493),
('view-occupation',2,'View Occupation',NULL,NULL,1546187563,1546187563),
('view-office',2,'View Office',NULL,NULL,1525158416,1525158416),
('view-page',2,'View Page',NULL,NULL,1525158499,1525158499),
('view-page-type',2,'View Page Type',NULL,NULL,1525158580,1525158580),
('view-photo',2,'View Photo',NULL,NULL,1525158689,1525158689),
('view-pricing',2,'View Pricing',NULL,NULL,1546187728,1546187728),
('view-product',2,'View Product',NULL,NULL,1546187033,1546187033),
('view-product-type',2,'View Product Type',NULL,NULL,1546191494,1546191494),
('view-profile',2,'View Profile',NULL,NULL,1525158752,1525158752),
('view-quote',2,'View Quote',NULL,NULL,1525158823,1525158823),
('view-religion',2,'View Religion',NULL,NULL,1546189021,1546189021),
('view-residence',2,'View Residence',NULL,NULL,1546189099,1546189099),
('view-semester',2,'View Semester',NULL,NULL,1551191733,1551191733),
('view-staff',2,'View Staff',NULL,NULL,1525158885,1525158885),
('view-subscriber',2,'View Subscriber',NULL,NULL,1525159091,1525159091),
('view-theme',2,'View Theme',NULL,NULL,1525159172,1525159172),
('view-transaction',2,'View Transaction',NULL,NULL,1525157471,1525160397),
('view-transportation',2,'View Transportation',NULL,NULL,1546189167,1546189838);

/*Table structure for table `tx_auth_item_child` */

DROP TABLE IF EXISTS `tx_auth_item_child`;

CREATE TABLE `tx_auth_item_child` (
  `parent` varchar(64) COLLATE utf8_unicode_ci NOT NULL,
  `child` varchar(64) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`parent`,`child`),
  KEY `child` (`child`),
  CONSTRAINT `tx_auth_item_child_ibfk_1` FOREIGN KEY (`parent`) REFERENCES `tx_auth_item` (`name`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `tx_auth_item_child_ibfk_2` FOREIGN KEY (`child`) REFERENCES `tx_auth_item` (`name`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Data for the table `tx_auth_item_child` */

insert  into `tx_auth_item_child`(`parent`,`child`) values 
('admin','create-academic-year'),
('admin','create-album'),
('admin','create-applicant'),
('admin','create-archive'),
('admin','create-author'),
('admin','create-blog'),
('admin','create-category'),
('admin','create-citizenship'),
('admin','create-comment'),
('admin','create-content'),
('admin','create-course'),
('admin','create-educational-stage'),
('admin','create-employment'),
('admin','create-event'),
('admin','create-feature'),
('admin','create-income'),
('admin','create-lookup'),
('admin','create-master'),
('admin','create-measure'),
('admin','create-occupation'),
('admin','create-office'),
('admin','create-page'),
('admin','create-page-type'),
('admin','create-photo'),
('admin','create-pricing'),
('admin','create-product'),
('admin','create-product-type'),
('admin','create-profile'),
('admin','create-quote'),
('admin','create-religion'),
('admin','create-residence'),
('admin','create-staff'),
('admin','create-subscriber'),
('admin','create-theme'),
('admin','create-transaction'),
('admin','create-transportation'),
('admin','delete-academic-year'),
('admin','delete-album'),
('admin','delete-applicant'),
('admin','delete-archive'),
('admin','delete-author'),
('admin','delete-blog'),
('admin','delete-category'),
('admin','delete-citizenship'),
('admin','delete-comment'),
('admin','delete-content'),
('admin','delete-course'),
('admin','delete-educational-stage'),
('admin','delete-employment'),
('admin','delete-event'),
('admin','delete-feature'),
('admin','delete-income'),
('admin','delete-lookup'),
('admin','delete-master'),
('admin','delete-measure'),
('admin','delete-occupation'),
('admin','delete-office'),
('admin','delete-page'),
('admin','delete-page-type'),
('admin','delete-photo'),
('admin','delete-pricing'),
('admin','delete-product'),
('admin','delete-product-type'),
('admin','delete-profile'),
('admin','delete-quote'),
('admin','delete-religion'),
('admin','delete-residence'),
('admin','delete-staff'),
('admin','delete-subscriber'),
('admin','delete-theme'),
('admin','delete-transaction'),
('admin','delete-transportation'),
('admin','guest'),
('admin','index-academic-year'),
('admin','index-album'),
('admin','index-applicant'),
('admin','index-archive'),
('admin','index-author'),
('admin','index-blog'),
('admin','index-category'),
('admin','index-citizenship'),
('admin','index-comment'),
('admin','index-content'),
('admin','index-course'),
('admin','index-educational-stage'),
('admin','index-employment'),
('admin','index-event'),
('admin','index-feature'),
('admin','index-income'),
('admin','index-lookup'),
('admin','index-master'),
('admin','index-measure'),
('admin','index-occupation'),
('admin','index-office'),
('admin','index-page'),
('admin','index-page-type'),
('admin','index-photo'),
('admin','index-pricing'),
('admin','index-product'),
('admin','index-product-type'),
('admin','index-profile'),
('admin','index-quote'),
('admin','index-religion'),
('admin','index-residence'),
('admin','index-staff'),
('admin','index-subscriber'),
('admin','index-theme'),
('admin','index-transaction'),
('admin','index-transportation'),
('admin','reguler'),
('admin','update-academic-year'),
('admin','update-album'),
('admin','update-applicant'),
('admin','update-archive'),
('admin','update-author'),
('admin','update-blog'),
('admin','update-category'),
('admin','update-citizenship'),
('admin','update-comment'),
('admin','update-content'),
('admin','update-course'),
('admin','update-educational-stage'),
('admin','update-employment'),
('admin','update-event'),
('admin','update-feature'),
('admin','update-income'),
('admin','update-lookup'),
('admin','update-master'),
('admin','update-measure'),
('admin','update-occupation'),
('admin','update-office'),
('admin','update-page'),
('admin','update-page-type'),
('admin','update-photo'),
('admin','update-pricing'),
('admin','update-product'),
('admin','update-product-type'),
('admin','update-profile'),
('admin','update-quote'),
('admin','update-religion'),
('admin','update-residence'),
('admin','update-staff'),
('admin','update-subscriber'),
('admin','update-theme'),
('admin','update-transaction'),
('admin','update-transportation'),
('admin','view-academic-year'),
('admin','view-album'),
('admin','view-applicant'),
('admin','view-archive'),
('admin','view-author'),
('admin','view-blog'),
('admin','view-category'),
('admin','view-citizenship'),
('admin','view-comment'),
('admin','view-content'),
('admin','view-course'),
('admin','view-educational-stage'),
('admin','view-employment'),
('admin','view-event'),
('admin','view-feature'),
('admin','view-income'),
('admin','view-lookup'),
('admin','view-master'),
('admin','view-measure'),
('admin','view-occupation'),
('admin','view-office'),
('admin','view-page'),
('admin','view-page-type'),
('admin','view-photo'),
('admin','view-pricing'),
('admin','view-product'),
('admin','view-product-type'),
('admin','view-profile'),
('admin','view-quote'),
('admin','view-religion'),
('admin','view-residence'),
('admin','view-staff'),
('admin','view-subscriber'),
('admin','view-theme'),
('admin','view-transaction'),
('admin','view-transportation'),
('create-master','create-academic-year'),
('create-master','create-album'),
('create-master','create-archive'),
('create-master','create-author'),
('create-master','create-category'),
('create-master','create-citizenship'),
('create-master','create-course'),
('create-master','create-document'),
('create-master','create-educational-stage'),
('create-master','create-employment'),
('create-master','create-event'),
('create-master','create-feature'),
('create-master','create-income'),
('create-master','create-measure'),
('create-master','create-occupation'),
('create-master','create-page'),
('create-master','create-page-type'),
('create-master','create-product-type'),
('create-master','create-quote'),
('create-master','create-religion'),
('create-master','create-residence'),
('create-master','create-semester'),
('create-master','create-staff'),
('create-master','create-transportation'),
('create-transaction','create-blog'),
('create-transaction','create-photo'),
('delete-master','delete-academic-year'),
('delete-master','delete-album'),
('delete-master','delete-archive'),
('delete-master','delete-author'),
('delete-master','delete-category'),
('delete-master','delete-citizenship'),
('delete-master','delete-content'),
('delete-master','delete-course'),
('delete-master','delete-document'),
('delete-master','delete-educational-stage'),
('delete-master','delete-employment'),
('delete-master','delete-event'),
('delete-master','delete-feature'),
('delete-master','delete-income'),
('delete-master','delete-measure'),
('delete-master','delete-occupation'),
('delete-master','delete-page'),
('delete-master','delete-page-type'),
('delete-master','delete-product-type'),
('delete-master','delete-quote'),
('delete-master','delete-religion'),
('delete-master','delete-residence'),
('delete-master','delete-semester'),
('delete-master','delete-staff'),
('delete-master','delete-subscriber'),
('delete-master','delete-transportation'),
('delete-transaction','delete-blog'),
('delete-transaction','delete-photo'),
('index-master','index-academic-year'),
('index-master','index-album'),
('index-master','index-archive'),
('index-master','index-author'),
('index-master','index-category'),
('index-master','index-citizenship'),
('index-master','index-content'),
('index-master','index-course'),
('index-master','index-document'),
('index-master','index-educational-stage'),
('index-master','index-employment'),
('index-master','index-event'),
('index-master','index-feature'),
('index-master','index-income'),
('index-master','index-lookup'),
('index-master','index-measure'),
('index-master','index-occupation'),
('index-master','index-page'),
('index-master','index-page-type'),
('index-master','index-photo'),
('index-master','index-product-type'),
('index-master','index-quote'),
('index-master','index-religion'),
('index-master','index-residence'),
('index-master','index-semester'),
('index-master','index-staff'),
('index-master','index-subscriber'),
('index-master','index-theme'),
('index-master','index-transportation'),
('index-transaction','index-blog'),
('index-transaction','index-photo'),
('reguler','create-applicant'),
('reguler','delete-applicant'),
('reguler','index-applicant'),
('reguler','update-applicant'),
('reguler','view-applicant'),
('update-master','update-academic-year'),
('update-master','update-album'),
('update-master','update-archive'),
('update-master','update-author'),
('update-master','update-category'),
('update-master','update-citizenship'),
('update-master','update-course'),
('update-master','update-document'),
('update-master','update-educational-stage'),
('update-master','update-employment'),
('update-master','update-event'),
('update-master','update-feature'),
('update-master','update-income'),
('update-master','update-measure'),
('update-master','update-occupation'),
('update-master','update-office'),
('update-master','update-page'),
('update-master','update-page-type'),
('update-master','update-product-type'),
('update-master','update-profile'),
('update-master','update-quote'),
('update-master','update-religion'),
('update-master','update-residence'),
('update-master','update-semester'),
('update-master','update-staff'),
('update-master','update-transportation'),
('update-transaction','update-blog'),
('update-transaction','update-photo'),
('view-master','view-academic-year'),
('view-master','view-album'),
('view-master','view-archive'),
('view-master','view-author'),
('view-master','view-category'),
('view-master','view-citizenship'),
('view-master','view-content'),
('view-master','view-course'),
('view-master','view-document'),
('view-master','view-educational-stage'),
('view-master','view-employment'),
('view-master','view-event'),
('view-master','view-feature'),
('view-master','view-income'),
('view-master','view-measure'),
('view-master','view-occupation'),
('view-master','view-office'),
('view-master','view-page'),
('view-master','view-product-type'),
('view-master','view-profile'),
('view-master','view-quote'),
('view-master','view-religion'),
('view-master','view-residence'),
('view-master','view-semester'),
('view-master','view-staff'),
('view-master','view-theme'),
('view-master','view-transportation'),
('view-transaction','view-blog'),
('view-transaction','view-photo');

/*Table structure for table `tx_auth_rule` */

DROP TABLE IF EXISTS `tx_auth_rule`;

CREATE TABLE `tx_auth_rule` (
  `name` varchar(64) COLLATE utf8_unicode_ci NOT NULL,
  `data` blob DEFAULT NULL,
  `created_at` int(11) DEFAULT NULL,
  `updated_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Data for the table `tx_auth_rule` */

/*Table structure for table `tx_author` */

DROP TABLE IF EXISTS `tx_author`;

CREATE TABLE `tx_author` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `phone_number` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `google_plus` varchar(100) DEFAULT NULL,
  `instagram` varchar(100) DEFAULT NULL,
  `facebook` varchar(100) DEFAULT NULL,
  `twitter` varchar(100) DEFAULT NULL,
  `file_name` varchar(100) DEFAULT NULL,
  `address` tinytext DEFAULT NULL,
  `description` text DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_tx_author_user` (`user_id`),
  CONSTRAINT `FK_tx_author_user` FOREIGN KEY (`user_id`) REFERENCES `tx_user` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

/*Data for the table `tx_author` */

insert  into `tx_author`(`id`,`user_id`,`title`,`phone_number`,`email`,`google_plus`,`instagram`,`facebook`,`twitter`,`file_name`,`address`,`description`,`create_time`,`update_time`,`create_by`,`update_by`,`verlock`) values 
(1,NULL,'Admin','081804292926','ombakrinai@gmail.com','','','','','-cpvB7eHeweHmgkI0RiOdqiWfu2K1Yyr.png','-','<p>-</p>\r\n',1551601145,1551601145,1,1,0);

/*Table structure for table `tx_blog` */

DROP TABLE IF EXISTS `tx_blog`;

CREATE TABLE `tx_blog` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) NOT NULL,
  `author_id` int(11) DEFAULT NULL,
  `title` varchar(150) NOT NULL,
  `cover` varchar(300) DEFAULT NULL,
  `url` varchar(300) DEFAULT NULL,
  `content` longtext NOT NULL,
  `description` longtext DEFAULT NULL,
  `tags` text DEFAULT NULL,
  `month_period` varchar(6) DEFAULT NULL,
  `publish_status` int(11) NOT NULL,
  `pinned_status` int(11) DEFAULT NULL,
  `view_counter` int(11) DEFAULT NULL,
  `rating` float DEFAULT NULL,
  `date_issued` int(11) DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_tx_blog_author` (`author_id`),
  KEY `FK_tx_blog_category` (`category_id`),
  KEY `FK_tx_blog_publish` (`publish_status`),
  KEY `FK_tx_blog_pinned` (`pinned_status`),
  CONSTRAINT `FK_tx_blog_author` FOREIGN KEY (`author_id`) REFERENCES `tx_author` (`id`),
  CONSTRAINT `FK_tx_blog_category` FOREIGN KEY (`category_id`) REFERENCES `tx_category` (`id`),
  CONSTRAINT `FK_tx_blog_pinned` FOREIGN KEY (`pinned_status`) REFERENCES `tx_lookup` (`id`),
  CONSTRAINT `FK_tx_blog_publish` FOREIGN KEY (`publish_status`) REFERENCES `tx_lookup` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;

/*Data for the table `tx_blog` */

insert  into `tx_blog`(`id`,`category_id`,`author_id`,`title`,`cover`,`url`,`content`,`description`,`tags`,`month_period`,`publish_status`,`pinned_status`,`view_counter`,`rating`,`date_issued`,`create_time`,`update_time`,`create_by`,`update_by`,`verlock`) values 
(1,1,1,'PSB 2019-2020',NULL,NULL,'<ol>\r\n	<li><strong>SYARAT-SYARAT PENDAFTARAN</strong></li>\r\n</ol>\r\n\r\n<p>1. Beragama Islam</p>\r\n\r\n<p>2. Nilai Raport SMP/MTs (Pelajaran Agama, Bahasa Indonesia, Bahasa Inggris, Matematika dan IPA) dari semester 3, 4 dan 5 rata-rata minimal 72,00</p>\r\n\r\n<p>3. Foto copy Buku Raport SMP/MTs semester 3, 4 dan 5.</p>\r\n\r\n<p>4. Bagi siswa yang juara I , II dan III Olimpiade sains, tingkat Kab/Kota, Provinsi atau Nasional dibebaskan Tes Tulis dengan memperlihatkan sertifikat juaranya (asli dan foto Copy)</p>\r\n\r\n<p>5. Bagi siswa yang juara I Olimpiade sains tingkat Provinsi akan mendapatkan diskon dana Komite 100%, dan siswa yang juara I tingkat Kab/Kota akan mendapatkan diskon dana Komite 50%.</p>\r\n\r\n<p>6. Siswa yang Ranking I kelas, Juara MTQ kab/kota/Provinsi, Tahfiz 10 juz diberikan BEBAS Tes Tulis (sertakan sertifikat)</p>\r\n\r\n<p>7. Mengisi formulir pendaftaran secara online</p>\r\n\r\n<p>8. Mampu membaca Al- Quran dengan baik dan benar</p>\r\n\r\n<p>9. Memiliki kemampuan dasar berbahasa Inggris</p>\r\n\r\n<p>10. Berbadan sehat, tidak cacat fisik yang dapat mengganggu proses belajar</p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<ol start=\"2\">\r\n	<li><strong>WAKTU DAN TEMPAT PENDAFTARAN</strong></li>\r\n</ol>\r\n\r\n<p>1. Pendaftaran mulai tanggal 1 s.d 9 Maret 2019 dengan mengisi fomulir pendaftaran secara online melalui website<a href=\"https://psb.smanmba.sch.id/\" rel=\"nofollow\">https://psb.smanmba.sch.id</a>&nbsp;dan dapat juga pendaftaran di Kampus SMA Negeri Modal Bangsa Arun. Jln.Bontang Komplek Perumahan PT. PAG, Batuphat, Lhokseumawe ( pukul 08.30 s.d 16.00 WIB ).</p>\r\n\r\n<p>2. Tes Tahap I ( Ujian Tulis /Akademik ) dilaksanakan pada hari Minggu tanggal 10 Maret 2019, peserta tes wajib menggunakan seragam sekolah asal.</p>\r\n\r\n<p>3. Pengumuman Tes Tahap I akan diinformasikan saat Tes Tahap I.</p>\r\n\r\n<p>4. Tes Tahap II ( Wawancara dan Kesehatan ) akan diinformasikan saat Tes Tahap I</p>\r\n\r\n<p>5. Pengumuman Tes Tahap-II akan diinformasikan saat Tes Tahap II</p>\r\n\r\n<p>6. Pendaftaran ulang dan Tes Psikotes akan diinformasikan pada saat Pengumuman hasil Tes Tahap II (Pengumuman Kelulusan).</p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<ol start=\"3\">\r\n	<li><strong>ADM PENGAMBILAN KARTU PESERTA PPDB</strong></li>\r\n</ol>\r\n\r\n<p>1. Mengisi Formulir Pendaftaran secara online (<a href=\"https://psb.smanmba.sch.id/\" rel=\"nofollow\">https://psb.smanmba.sch.id</a>)</p>\r\n\r\n<p>2. Memperlihatkan rapor asli SMP/MTs atau yang sederajat.</p>\r\n\r\n<p>3. Surat keterangan dari Kepala Sekolah yang menyatakan pendaftar sebagai calon peserta UN 2019 dilengkapi dengan Nomor Peserta UN dan NISN.</p>\r\n\r\n<p>4. Foto copy Sertifikat Juara I,II &amp; III Olimpiade tingkat kota, provinsi atau nasional.</p>\r\n\r\n<p>5. Pasfoto Warna ukuran 3 x 4 cm, 2 lembar (latar merah)</p>\r\n\r\n<p>6. Bahan yang tersebut pada poin c, d, e dimasukkan dalam Map Merah (laki-laki) dan Map Kuning (perempuan).</p>\r\n\r\n<p>7. Berkas yang sudah diserahkan ke panitia menjadi milik Panitia Penerima Peserta Didik Baru SMA Negeri Modal Bangsa Arun dan tidak dapat dikembalikan.</p>\r\n\r\n<p>8. Ketentuan lainnya dapat ditanyakan pada waktu pendaftaran.</p>\r\n','PSB 2019-2020','psb','032019',7,2,1,NULL,1551589200,1551601251,1551622993,1,NULL,2);

/*Table structure for table `tx_category` */

DROP TABLE IF EXISTS `tx_category`;

CREATE TABLE `tx_category` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) DEFAULT NULL,
  `label` varchar(20) DEFAULT NULL,
  `sequence` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `time_line` int(11) DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `category_name_UNIQUE` (`title`),
  KEY `FK_tx_category_time_line` (`time_line`),
  CONSTRAINT `FK_tx_category_time_line` FOREIGN KEY (`time_line`) REFERENCES `tx_lookup` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;

/*Data for the table `tx_category` */

insert  into `tx_category`(`id`,`title`,`label`,`sequence`,`description`,`time_line`,`create_time`,`update_time`,`create_by`,`update_by`,`verlock`) values 
(1,'Informasi',NULL,1,'-',2,1527784489,1551601193,1,1,5);

/*Table structure for table `tx_citizenship` */

DROP TABLE IF EXISTS `tx_citizenship`;

CREATE TABLE `tx_citizenship` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

/*Data for the table `tx_citizenship` */

insert  into `tx_citizenship`(`id`,`title`,`description`,`create_time`,`update_time`,`create_by`,`update_by`,`verlock`) values 
(1,'WNI','Warga Negara Indonesia',1551288250,1551288250,1,1,0),
(2,'WNA','Warga Negara Asing',1551288263,1551288263,1,1,0);

/*Table structure for table `tx_comment` */

DROP TABLE IF EXISTS `tx_comment`;

CREATE TABLE `tx_comment` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `blog_id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL COMMENT 'author',
  `email` varchar(100) DEFAULT NULL,
  `url` varchar(100) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `category_status` int(11) NOT NULL,
  `publish_status` int(11) DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_tx_comment_content` (`blog_id`),
  KEY `FK_tx_comment_lookup` (`publish_status`),
  KEY `FK_tx_comment_category` (`category_status`),
  CONSTRAINT `FK_tx_comment_blog` FOREIGN KEY (`blog_id`) REFERENCES `tx_blog` (`id`),
  CONSTRAINT `FK_tx_comment_category` FOREIGN KEY (`category_status`) REFERENCES `tx_lookup` (`id`),
  CONSTRAINT `FK_tx_comment_publish` FOREIGN KEY (`publish_status`) REFERENCES `tx_lookup` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

/*Data for the table `tx_comment` */

/*Table structure for table `tx_content` */

DROP TABLE IF EXISTS `tx_content`;

CREATE TABLE `tx_content` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `theme_id` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `token` varchar(5) DEFAULT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `label` varchar(100) DEFAULT NULL,
  `file_name` varchar(300) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `layout_code_UNIQUE` (`token`),
  KEY `FK_tx_content_theme` (`theme_id`),
  CONSTRAINT `FK_tx_content_theme` FOREIGN KEY (`theme_id`) REFERENCES `tx_theme` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=94 DEFAULT CHARSET=latin1;

/*Data for the table `tx_content` */

insert  into `tx_content`(`id`,`theme_id`,`title`,`token`,`icon`,`label`,`file_name`,`content`,`description`,`verlock`,`create_time`,`update_time`,`create_by`,`update_by`) values 
(1,1,'Logo 1','001','','','b3MYTwJeYCkb4IUmLrPkjcePntzALUBi.png','','Logo 1 - Bagian Atas Kiri',2,NULL,1515422835,NULL,1),
(2,1,'Logo 2','002','','','q8Z7e_TqQrBwU8URdcZ4I7t62u3-EHCm.png','','Logo 2 - Bagian Bawah Kiri',2,NULL,1515422849,NULL,1),
(3,1,'SEO Description','011',NULL,NULL,'-',NULL,'SEO Description',0,NULL,NULL,NULL,NULL),
(4,1,'SEO Keyword','012',NULL,NULL,'-',NULL,'SEO Keyword',0,NULL,NULL,NULL,NULL),
(5,2,'Main Image','100','','','-','','Home Slider - transparent2.png null',0,NULL,NULL,NULL,NULL),
(6,2,'Button','101','','','-','<p>Launch</p>\r\n','Home Slider - LAYER NR. 1',0,NULL,NULL,NULL,NULL),
(7,2,'Image 900 x 600','102','','','MuDjkdesMw_NhJi7MlEeuNloPV4yv4Ze.jpg','','Home Slider - LAYER NR. 2',0,NULL,NULL,NULL,NULL),
(8,2,'Projects','107','','','-','<p>PROJECTS</p>\r\n','Home Slider - LAYER NR. 7',0,NULL,NULL,NULL,NULL),
(9,2,'The beauty of nature','108','','','-','<p>The beauty of nature is hidden in details.</p>\r\n','Home Slider - LAYER NR. 8',0,NULL,NULL,NULL,NULL),
(11,2,'Creative ideas','154','','','-','<p>We strive to embrace and drive change in our industry which allows us to keep our clients relevant.</p>\r\n','About - Icon Block',0,NULL,NULL,NULL,NULL),
(12,2,'What people say','155','','','-','<p>What people say</p>\r\n','About - Team Container',0,NULL,NULL,NULL,NULL),
(13,2,'Daniel Ramirez','156','','Designer','-','<p>I am an ambitious workaholic, but apart from that, pretty simple person. Understanding who you are and what you want is my strategy for your brand. I am always figuring out ways to capture your vision, so people can get on board.</p>\r\n','About - Team Container',0,NULL,NULL,NULL,NULL),
(14,2,'Projects','103','','','-','<p>PROJECTS</p>\r\n','Home Slider - LAYER NR. 3',0,NULL,NULL,NULL,NULL),
(15,2,'The force of nature.','104','','','-','<p>The force of nature felt in waves crashing.</p>\r\n','Home Slider - LAYER NR. 4',0,NULL,NULL,NULL,NULL),
(16,2,'Image 900 x 600','105','','','UFS1w_FTWSHCdZ0LF-pFDzH9y4QEQQen.jpg','','Home Slider - LAYER NR. 5',0,NULL,NULL,NULL,NULL),
(18,2,'We Are Unify','151','','','-','<p>We are <strong>Unify </strong>a creative studio focusing on culture, luxury, editorial &amp; art. Somewhere between sophistication and simplicity.</p>\r\n','About - Promo Block',0,NULL,NULL,NULL,NULL),
(19,2,'Extensive documentation','152','','','-','<p>We strive to embrace and drive change in our industry which allows us to keep our clients relevant.</p>\r\n','About - Icon Block',0,NULL,NULL,NULL,NULL),
(21,2,'Button','106','','','/uploads/web/img59382f536bc44.jpg','<p>Launch</p>\r\n','Home Slider - LAYER NR. 6',0,NULL,NULL,NULL,NULL),
(22,2,'Modern design','153','','','/uploads/web/img59382ff6324fb.jpg','<p>We strive to embrace and drive change in our industry which allows us to keep our clients relevant.</p>\r\n','About - Icon Block',0,NULL,NULL,NULL,NULL),
(23,2,'Sara Anderson','157','','Developer','-','<p>I am an ambitious workaholic, but apart from that, pretty simple person. Understanding who you are and what you want is my strategy for your brand. I am always figuring out ways to capture your vision, so people can get on board.</p>\r\n','About - Team Container	',0,NULL,NULL,NULL,NULL),
(24,2,'Popularised','158','','','-','<p>Ipsum passages</p>\r\n','About - Gallery',0,NULL,NULL,NULL,NULL),
(25,2,'Dictumst','159','','','-','<p>Habitasse platea</p>\r\n','About - Gallery	',0,NULL,NULL,NULL,NULL),
(26,2,'Simply dummy','160','','','/uploads/web/img5938308378044.jpg','<p>Electronic typesetting</p>\r\n','About - Gallery',0,NULL,NULL,NULL,NULL),
(32,1,'Deskripsi Bawah','006','','','-','','-',0,NULL,NULL,NULL,NULL),
(39,1,'Footer Links','007',NULL,NULL,'-','<ul>\r\n	<li><a href=\"http://www.escyber.com\">www.escyber.com</a></li>\r\n</ul>\r\n',NULL,0,NULL,NULL,NULL,NULL),
(40,1,'Facebook','021','<i class=\"fa fa-facebook\"></i>',NULL,'-',NULL,NULL,0,NULL,NULL,NULL,NULL),
(41,1,'Skype','022','<i class=\"fa fa-skype\"></i>',NULL,'-',NULL,NULL,0,NULL,NULL,NULL,NULL),
(42,1,'Google Plus','023','<i class=\"fa fa-google-plus\"></i>',NULL,'-',NULL,NULL,0,NULL,NULL,NULL,NULL),
(43,1,'Linkedin','024','<i class=\"fa fa-linkedin\"></i>',NULL,'-',NULL,NULL,0,NULL,NULL,NULL,NULL),
(44,1,'Pinterest','025','<i class=\"fa fa-pinterest\"></i>',NULL,'-',NULL,NULL,0,NULL,NULL,NULL,NULL),
(45,1,'Twitter','026','<i class=\"fa fa-twitter\"></i>',NULL,'-',NULL,NULL,0,NULL,NULL,NULL,NULL),
(46,1,'Dribbble','027','<i class=\"fa fa-dribbble\"></i>',NULL,'-',NULL,NULL,0,NULL,NULL,NULL,NULL),
(47,1,'Profile','005',NULL,NULL,'/uploads/web/img5985a8c7b0133.jpg',NULL,'-',0,NULL,NULL,NULL,NULL),
(48,2,'Terms & Conditions','131','','',NULL,'<p><span style=\"background-color:#ffffff; color:#555555; font-family:&quot;Open Sans&quot;,Helvetica,Arial,sans-serif; font-size:14px\">This is where we sit down, grab a cup of coffee and dial in the details. Understanding the task at hand and ironing out the wrinkles is key. Now that we&#39;ve aligned the details, it&#39;s time to get things mapped out and organized. This part is really crucial in keeping the project in line to completion.</span></p>\r\n','Terms',0,NULL,NULL,NULL,NULL),
(49,2,'License','132','','',NULL,'<p style=\"text-align:start\">This is where we sit down, grab a cup of coffee and dial in the details. Understanding the task at hand and ironing out the wrinkles is key. Now that we&#39;ve aligned the details, it&#39;s time to get things mapped out and organized. This part is really crucial in keeping the project in line to completion.</p>\r\n\r\n<p style=\"text-align:start\">Whether through commerce or just an experience to tell your brand&#39;s story, the time has come to start using development languages that fit your projects needs. Now that your brand is all dressed up and ready to party, it&#39;s time to release it to the world. By the way, let&#39;s celebrate already. We get it, you&#39;re busy and it&#39;s important that someone keeps up with marketing and driving people to your brand. We&#39;ve got you covered.</p>\r\n','Terms',0,NULL,NULL,NULL,NULL),
(50,2,'Ownership','133','','',NULL,'<p style=\"text-align:start\">This is where we sit down, grab a cup of coffee and dial in the details. Understanding the task at hand and ironing out the wrinkles is key. Now that we&#39;ve aligned the details, it&#39;s time to get things mapped out and organized. This part is really crucial in keeping the project in line to completion.</p>\r\n\r\n<p style=\"text-align:start\">Whether through commerce or just an experience to tell your brand&#39;s story, the time has come to start using development languages that fit your projects needs. Now that your brand is all dressed up and ready to party, it&#39;s time to release it to the world. By the way, let&#39;s celebrate already. We get it, you&#39;re busy and it&#39;s important that someone keeps up with marketing and driving people to your brand. We&#39;ve got you covered.</p>\r\n','Terms',0,NULL,NULL,NULL,NULL),
(51,2,'Usage','134','','',NULL,'<p style=\"text-align:start\">This is where we sit down, grab a cup of coffee and dial in the details. Understanding the task at hand and ironing out the wrinkles is key. Now that we&#39;ve aligned the details, it&#39;s time to get things mapped out and organized. This part is really crucial in keeping the project in line to completion.</p>\r\n\r\n<p style=\"text-align:start\">Whether through commerce or just an experience to tell your brand&#39;s story, the time has come to start using development languages that fit your projects needs. Now that your brand is all dressed up and ready to party, it&#39;s time to release it to the world. By the way, let&#39;s celebrate already. We get it, you&#39;re busy and it&#39;s important that someone keeps up with marketing and driving people to your brand. We&#39;ve got you covered.</p>\r\n\r\n<p>&nbsp;</p>\r\n','Terms',0,NULL,NULL,NULL,NULL),
(52,2,'Refunds','135','','',NULL,'<p style=\"text-align:start\">This is where we sit down, grab a cup of coffee and dial in the details. Understanding the task at hand and ironing out the wrinkles is key. Now that we&#39;ve aligned the details, it&#39;s time to get things mapped out and organized. This part is really crucial in keeping the project in line to completion.</p>\r\n\r\n<p style=\"text-align:start\">Whether through commerce or just an experience to tell your brand&#39;s story, the time has come to start using development languages that fit your projects needs. Now that your brand is all dressed up and ready to party, it&#39;s time to release it to the world. By the way, let&#39;s celebrate already. We get it, you&#39;re busy and it&#39;s important that someone keeps up with marketing and driving people to your brand. We&#39;ve got you covered.</p>\r\n','Terms',0,NULL,NULL,NULL,NULL),
(53,2,'We Are Unify Agency','109','','Buy Full Version','ZgCcknjckEKZ87PayT4nNDq-BgrNjDLj.png','<p>Unify&nbsp;<strong>creative</strong>&nbsp;technology company providing key digital services. Focused on helping our clients to build a&nbsp;<strong>successful</strong>&nbsp;business on web and mobile.</p>\r\n\r\n<p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don&#39;t look even slightly believable.</p>\r\n','Home',0,NULL,NULL,NULL,NULL),
(54,2,'Focused on Product','110','','Buy Full Version','85Z23__sXkgHbp9JonYCDZRmSCnxm9ke.png','<p>Unify&nbsp;<strong>creative</strong>&nbsp;technology company providing key digital services. Focused on helping our clients to build a&nbsp;<strong>successful</strong>&nbsp;business on web and mobile.</p>\r\n\r\n<p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don&#39;t look even slightly believable.</p>\r\n','Home',0,NULL,NULL,NULL,NULL),
(55,2,'Solution For Web','111','','Buy Full Version','knqeCtptDJEc0qJE3ySFOIowikA7sVMm.png','<p>Unify&nbsp;<strong>creative</strong>&nbsp;technology company providing key digital services. Focused on helping our clients to build a&nbsp;<strong>successful</strong>&nbsp;business on web and mobile.</p>\r\n\r\n<p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don&#39;t look even slightly believable.</p>\r\n','Home',0,NULL,NULL,NULL,NULL),
(56,2,'Our Vision and Mission','112','','Buy Full Version','xhhgeTZGb57JWiJ7GnPTbgErXO0rPvg6.png','<p>Unify&nbsp;<strong>creative</strong>&nbsp;technology company providing key digital services. Focused on helping our clients to build a&nbsp;<strong>successful</strong>&nbsp;business on web and mobile.</p>\r\n\r\n<p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don&#39;t look even slightly believable.</p>\r\n','Home',0,NULL,NULL,NULL,NULL),
(57,2,'Variations of Passages','113','','Buy Full Version','pDmI6yDsWVKFaH3cpGE99wEJ0gmrri2d.png','<p>Unify&nbsp;<strong>creative</strong>&nbsp;technology company providing key digital services. Focused on helping our clients to build a&nbsp;<strong>successful</strong>&nbsp;business on web and mobile.</p>\r\n\r\n<p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don&#39;t look even slightly believable.</p>\r\n','Home',0,NULL,NULL,NULL,NULL),
(58,2,'Key Digital Services','114','','Buy Full Version','ljK0AIuJJafnZ-YqMs2xqdc2XtVKcIzT.png','<p>Unify&nbsp;<strong>creative</strong>&nbsp;technology company providing key digital services. Focused on helping our clients to build a&nbsp;<strong>successful</strong>&nbsp;business on web and mobile.</p>\r\n\r\n<p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don&#39;t look even slightly believable.</p>\r\n','Home',0,NULL,NULL,NULL,NULL),
(59,2,'Invest To Us','115','<i class=\"icon-finance-226 u-line-icon-pro\"></i>','',NULL,'<p>We strive to embrace and drive change in our industry which allows us to keep our clients relevant.</p>\r\n','Home - Icon Block',0,NULL,NULL,NULL,NULL),
(60,2,'Increase Income','116','<i class=\"icon-finance-196 u-line-icon-pro\"></i>','',NULL,'<p>We strive to embrace and drive change in our industry which allows us to keep our clients relevant.</p>\r\n','Home - Icon Block',0,NULL,NULL,NULL,NULL),
(61,2,'Collect Cash','117','<i class=\"icon-finance-147 u-line-icon-pro\"></i>','',NULL,'<p>We strive to embrace and drive change in our industry which allows us to keep our clients relevant.</p>\r\n','Home - Icon Block',0,NULL,NULL,NULL,NULL),
(62,3,'Tentang JHI','200','','','VD6pJHgk7ikBhHW6gmW59mfrWLQhjpFx.png','<p>Donec id elit non mi porta gravida at eget metus. Fusce dapibus, tellus ac cursus commodo, tortor mauris condimentum nibh, ut fermentum massa justo sit amet risus etiam semDonec id elit non mi porta gravida at eget metus. Fusce dapibus, tellus ac cursus commodo, tortor mauris condimentum nibh, ut fermentum massa justo sit amet risus etiam sem</p>\r\n\r\n<p>Donec id elit non mi porta gravida at eget metus. Fusce dapibus, tellus ac cursus commodo, tortor mauris condimentum nibh, ut fermentum massa justo sit amet risus etiam semDonec id elit non mi porta gravida at eget metus. Fusce dapibus, tellus ac cursus commodo, tortor mauris condimentum nibh, ut fermentum massa justo sit amet risus etiam sem</p>\r\n\r\n<p>Donec id elit non mi porta gravida at eget metus. Fusce dapibus, tellus ac cursus commodo, tortor mauris condimentum nibh, ut fermentum massa justo sit amet risus etiam semDonec id elit non mi porta gravida at eget metus. Fusce dapibus, tellus ac cursus commodo, tortor mauris condimentum nibh, ut fermentum massa justo sit amet risus etiam sem</p>\r\n','Award winning digital agency. We bring a personal and effective approach to every project we work on, which is why.',1,1512228835,1512229165,1,1),
(63,4,'Logo 1','301','','','RgAOt8MtC--guJtNolyeI22pJl5K2zcu.jpg','','245px ; 55px',4,1521348607,1527101483,1,1),
(64,4,'Logo 2','302','','',NULL,'','245px ; 55px',1,1521348793,1521354075,1,1),
(65,4,'Slider 01','306','','NAM ULTRICIES ACCUMSAN PELLENTESQUE','5cSIwb7xkM9JHht61QY7SnJ7VdySdkwE.jpg','<p>In justo orci, ornare vitae nulla sed, suscipit suscipit augue</p>\r\n','width:1110px;height:340px',2,1521349650,1521352380,1,1),
(66,4,'Slider 02','307','','NAM ULTRICIES ACCUMSAN PELLENTESQUE','wwF_CH-F47NXUGU3lI9pZ_xIclR17j4c.jpg','<p>In justo orci, ornare vitae nulla sed, suscipit suscipit augue</p>\r\n','width:1110px;height:340px',1,1521350896,1521352375,1,1),
(67,4,'Slider 03','308','','NAM ULTRICIES ACCUMSAN PELLENTESQUE','ff-Sk7jXamcX0HOrdQJtkp41jV37_49L.jpg','<p>In justo orci, ornare vitae nulla sed, suscipit suscipit augue</p>\r\n','width:1110px;height:340px',1,1521350946,1521352372,1,1),
(68,4,'Slider 04','309','','NAM ULTRICIES ACCUMSAN PELLENTESQUE','5VrgO2ZH2PSiSTNjjLOxVMC1aFDI1MmJ.jpg','<p>In justo orci, ornare vitae nulla sed, suscipit suscipit augue</p>\r\n','width:1110px;height:340px',1,1521351035,1521352370,1,1),
(69,4,'Slider 05','310','','NAM ULTRICIES ACCUMSAN PELLENTESQUE','M7lU6ARMfpVenx9gIGSCvpoFmmTbZiOU.jpg','<p>In justo orci, ornare vitae nulla sed, suscipit suscipit augue</p>\r\n','width:1110px;height:340px',1,1521351163,1521352392,1,1),
(70,5,'Logo 1','401','','','C6mkIWGmgP8KqvDMd0_HsosG82eNsDjQ.png','','103 x 39 px',2,1528814574,1528815476,1,1),
(71,5,'Logo 2','402','','','E9de9-6ipBCbj6wFRTC-eDwnpVz3f2ij.png','','85 x  32 px',1,1528815120,1528815468,1,1),
(72,5,'Background Slider','403','','','kQzQSxtrgV6NChZD_GEq2hy-YyEM_e74.jpg','','1349 x 425 px',0,1528816775,1528816775,1,1),
(73,5,'Text Slider 1','406','','<i>NAM ULTRICIES</i> <br><i>ACCUMSAN</i> <br> <i> PELLENTESQUE</i>','3hYmNoClff5D4TEBuQ2zafsuqGfMA6V3.jpg','<p>In justo orci, ornare</p>\r\n\r\n<p>vitae nulla sed, suscipit</p>\r\n\r\n<p>suscipit augue</p>\r\n','',9,1528817146,1530806756,1,1),
(74,5,'Text Slider 2','407','','NAM ULTRICIES ACCUMSAN PELLENTESQUE','R4zS2rUun9IaC0DqQPtqc3T8sBGVi-wL.jpg','<p>In justo orci, ornare vitae nulla sed, suscipit suscipit augue</p>\r\n','',4,1528817330,1530806762,1,1),
(75,5,'Text Slider 3','408','','NAM ULTRICIES ACCUMSAN PELLENTESQUE','riR1SV7FCKFiNB8K7KbFmwmoDSn7mv97.jpg','<p>In justo orci, ornare vitae nulla sed, suscipit suscipit augue</p>\r\n','',4,1528817360,1530806750,1,1),
(76,5,'Text Slider 4','409','','NAM ULTRICIES ACCUMSAN PELLENTESQUE','b3hHz-ym37HJ9cHqhKR7pRcPILp20ImU.JPG','<p>In justo orci, ornare vitae nulla sed, suscipit suscipit augue</p>\r\n','',3,1528817397,1530806785,1,1),
(77,5,'Text Slider 5','410','','NAM ULTRICIES ACCUMSAN PELLENTESQUE','QziN9YD6_aCObvgmMCRD0GDse1b_VN_M.jpg','<p>In justo orci, ornare vitae nulla sed, suscipit suscipit augue</p>\r\n','',3,1528817421,1530806791,1,1),
(78,5,'Promo Block','411','','Unify is a clean and fully responsive incredible Template.',NULL,'<p>At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi &nbsp;vehicula sem ut volutpat. Ut non libero magna fusce condimentum eleifend enim a feugiat corrupti quos.</p>\r\n','Promo Block',0,1528921712,1528921712,1,1),
(79,5,'Promo Link','412','<i class=\"fa fa-cloud-download\"></i>','Download Now',NULL,'<p>http://www.escyber.com/</p>\r\n','',2,1528921781,1530553302,1,1),
(80,5,'Welcome Message','413','','Welcome To Unify','rUSsGfwMQoXqKDsVDNem2jHVmJ94yY_d.jpg','<p>Unify is an incredibly beautiful responsive Bootstrap Template for corporate and creative professionals. It works on all major web browsers, tablets and phone.</p>\r\n\r\n<p>Unify is an incredibly beautiful responsive Bootstrap Template for corporate and creative professionals. It works on all major web browsers, tablets and phone.</p>\r\n\r\n<p>Unify is an incredibly beautiful responsive Bootstrap Template for corporate and creative professionals. It works on all major web browsers, tablets and phone.</p>\r\n','Unify is an incredibly beautiful responsive Bootstrap Template for corporate and creative professionals. It works on all major web browsers, tablets and phone.',2,1530627921,1530629159,1,1),
(81,5,'About','414','','SMAN MBA','I09NIwiHiPg3V_4hJYn5JJyvTsyQEp-7.JPG','<div class=\"row\">\r\n<div class=\"col-md-12 col-sm-12\">\r\n<p>SMA Negeri Modal Bangsa Arun melaksanakan Program Reguler dan Program Plus, Pengembangan Diri serta akan dilaksanakan juga Boarding School. Semua program dikemas dan diarahkan juga dengan tujuan agar siswa termotivasi, bersemangat dan menggemari proses belajar belajar,merasakan kenyamanan dan senang dalam mengikuti pelajaran, sehingga mereka dapat menyerap ilmu lebih banyak dan dapat mengembangkan seluruh potensi kemampuan yang dimilikinya seoptimal mungkin. Struktur kurikulum Struktur kurikulum SMA Negeri Modal Bangsa Arun memuat kelompok mata pelajaran sebagai berikut :</p>\r\n\r\n<ol>\r\n	<li>Kelompok mata pelajaran Pendidikan Agama dan Akhlak mulia.</li>\r\n	<li>Kelompok mata pelajaran kewarganegaraan dan kepribadian</li>\r\n	<li>Kelompok mata pelajaran ilmu pengetahuan dan tehnologi</li>\r\n	<li>Kelompok mata pelajaran estetika</li>\r\n	<li>Kelompok mata pelajaran jasmani, olahraga, dan kesehatan.</li>\r\n</ol>\r\n\r\n<p>Masing masing kelompok mata pelajaran tersebut di implementasikan dalam kegiatan pembelajaran pada setiap mata pelajaran secara menyeluruh. Dengan demikian cakupan dari masing masing kelompok dapat diwujudkan melalui mata pelajaran yang relevan.</p>\r\n</div>\r\n</div>\r\n','',3,1530802480,1530804031,1,1),
(85,5,'About Slider 1','416','','','aFE5SglU7o4FUnu3iuLqz8OOMvRrSXDt.jpg','','',1,1530806828,1530806885,1,1),
(86,5,'About Slider 2','417','','','fMCDUkFq97eaAcy3nqxfhsw-oOMQ-Hwh.jpg','','',0,1530806850,1530806850,1,1),
(87,5,'About Slider 3','418','','','-KAidVQdtKWW_0seAtniuMkstDIdMIS-.jpg','','',0,1530806873,1530806873,1,1),
(88,6,'Call Action','500','','',NULL,'<p>Penerimaan Siswa Baru SMAN Modal Bangsa Arun&nbsp;dimulai tanggal 01 s.d.&nbsp;09 Maret 2019. Calon peserta diharapkan melengkapi data Online dan semua berkas yang dibutuhkan.</p>\r\n','call-action',6,1550847428,1551290937,1,1),
(89,6,'Syarat & Ketentuan','501','','',NULL,'<ol style=\"list-style-type:upper-alpha\">\r\n	<li><span style=\"font-size:14px\"><strong><span style=\"font-family:&quot;Futura Md BT&quot;,sans-serif\">SYARAT-SYARAT PENDAFTARAN</span></strong></span></li>\r\n</ol>\r\n\r\n<p style=\"margin-left:66px; text-align:start\"><span style=\"font-size:14px\"><span style=\"color:#555555\"><span style=\"font-family:&quot;Helvetica Neue&quot;,Helvetica,Arial,sans-serif\"><span style=\"background-color:#ffffff\"><span style=\"font-family:&quot;Futura Md BT&quot;,sans-serif\">1. Beragama Islam</span></span></span></span></span></p>\r\n\r\n<p style=\"margin-left:66px; text-align:start\"><span style=\"font-size:14px\"><span style=\"color:#555555\"><span style=\"font-family:&quot;Helvetica Neue&quot;,Helvetica,Arial,sans-serif\"><span style=\"background-color:#ffffff\"><span style=\"font-family:&quot;Futura Md BT&quot;,sans-serif\">2. Nilai Raport SMP/MTs (Pelajaran Agama, Bahasa Indonesia, Bahasa Inggris, Matematika dan IPA) dari semester 3, 4 dan 5 rata-rata minimal 72,00</span></span></span></span></span></p>\r\n\r\n<p style=\"margin-left:66px; text-align:start\"><span style=\"font-size:14px\"><span style=\"color:#555555\"><span style=\"font-family:&quot;Helvetica Neue&quot;,Helvetica,Arial,sans-serif\"><span style=\"background-color:#ffffff\"><span style=\"font-family:&quot;Futura Md BT&quot;,sans-serif\">3. Foto copy Buku Raport SMP/MTs semester 3, 4 dan 5.</span></span></span></span></span></p>\r\n\r\n<p style=\"margin-left:66px; text-align:start\"><span style=\"font-size:14px\"><span style=\"color:#555555\"><span style=\"font-family:&quot;Helvetica Neue&quot;,Helvetica,Arial,sans-serif\"><span style=\"background-color:#ffffff\"><span style=\"font-family:&quot;Futura Md BT&quot;,sans-serif\">4. Bagi siswa yang juara I , II dan III Olimpiade sains, tingkat Kab/Kota, Provinsi atau Nasional dibebaskan Tes Tulis dengan memperlihatkan sertifikat juaranya (asli dan foto Copy)</span></span></span></span></span></p>\r\n\r\n<p style=\"margin-left:66px; text-align:start\"><span style=\"font-size:14px\"><span style=\"font-family:&quot;Futura Md BT&quot;,sans-serif\">5. Bagi siswa yang juara I Olimpiade sains tingkat Provinsi akan mendapatkan diskon dana Komite 100%, dan siswa yang juara I tingkat Kab/Kota akan mendapatkan diskon dana Komite 50%.</span></span></p>\r\n\r\n<p style=\"margin-left:66px; text-align:start\"><span style=\"font-size:14px\"><span style=\"color:#555555\"><span style=\"font-family:&quot;Helvetica Neue&quot;,Helvetica,Arial,sans-serif\"><span style=\"background-color:#ffffff\"><span style=\"font-family:&quot;Futura Md BT&quot;,sans-serif\">6. Siswa yang Ranking I kelas, Juara MTQ kab/kota/Provinsi, Tahfiz 10 juz diberikan BEBAS Tes Tulis (sertakan sertifikat)</span></span></span></span></span></p>\r\n\r\n<p style=\"margin-left:66px; text-align:start\"><span style=\"font-size:14px\"><span style=\"color:#555555\"><span style=\"font-family:&quot;Helvetica Neue&quot;,Helvetica,Arial,sans-serif\"><span style=\"background-color:#ffffff\"><span style=\"font-family:&quot;Futura Md BT&quot;,sans-serif\">7. Mengisi formulir pendaftaran secara online</span></span></span></span></span></p>\r\n\r\n<p style=\"margin-left:66px; text-align:start\"><span style=\"font-size:14px\"><span style=\"color:#555555\"><span style=\"font-family:&quot;Helvetica Neue&quot;,Helvetica,Arial,sans-serif\"><span style=\"background-color:#ffffff\"><span style=\"font-family:&quot;Futura Md BT&quot;,sans-serif\">8. Mampu membaca Al- Quran dengan baik dan benar</span></span></span></span></span></p>\r\n\r\n<p style=\"margin-left:66px; text-align:start\"><span style=\"font-size:14px\"><span style=\"color:#555555\"><span style=\"font-family:&quot;Helvetica Neue&quot;,Helvetica,Arial,sans-serif\"><span style=\"background-color:#ffffff\"><span style=\"font-family:&quot;Futura Md BT&quot;,sans-serif\">9. Memiliki kemampuan dasar berbahasa Inggris</span></span></span></span></span></p>\r\n\r\n<p style=\"margin-left:66px; text-align:start\"><span style=\"font-size:14px\"><span style=\"color:#555555\"><span style=\"font-family:&quot;Helvetica Neue&quot;,Helvetica,Arial,sans-serif\"><span style=\"background-color:#ffffff\"><span style=\"font-family:&quot;Futura Md BT&quot;,sans-serif\">10. Berbadan sehat, tidak cacat fisik yang dapat mengganggu proses belajar</span></span></span></span></span></p>\r\n\r\n<p style=\"margin-left:66px; text-align:start\"><span style=\"font-size:14px\"><span style=\"color:#555555\"><span style=\"font-family:&quot;Helvetica Neue&quot;,Helvetica,Arial,sans-serif\"><span style=\"background-color:#ffffff\">&nbsp;</span></span></span></span></p>\r\n\r\n<ol start=\"2\" style=\"list-style-type:upper-alpha\">\r\n	<li><span style=\"font-size:14px\"><strong><span style=\"font-family:&quot;Futura Md BT&quot;,sans-serif\">WAKTU DAN TEMPAT PENDAFTARAN</span></strong></span></li>\r\n</ol>\r\n\r\n<p style=\"margin-left:66px; text-align:start\"><span style=\"font-size:14px\"><span style=\"color:#555555\"><span style=\"font-family:&quot;Helvetica Neue&quot;,Helvetica,Arial,sans-serif\"><span style=\"background-color:#ffffff\"><span style=\"font-family:&quot;Futura Md BT&quot;,sans-serif\">1. Pendaftaran mulai tanggal 1 s.d 9 Maret 2019 dengan mengisi fomulir pendaftaran secara online melalui website<a class=\"vglnk\" href=\"https://psb.smanmba.sch.id/\" rel=\"nofollow\" style=\"box-sizing:border-box; border-radius:0px; color:#72c02c; text-decoration:none; outline:0px !important\">https://psb.smanmba.sch.id</a>&nbsp;dan dapat juga pendaftaran di Kampus SMA Negeri Modal Bangsa Arun. Jln.Bontang Komplek Perumahan PT. PAG, Batuphat, Lhokseumawe ( pukul 08.30 s.d 16.00 WIB ).</span></span></span></span></span></p>\r\n\r\n<p style=\"margin-left:66px; text-align:start\"><span style=\"font-size:14px\"><span style=\"font-family:&quot;Futura Md BT&quot;,sans-serif\">2. Tes Tahap I ( Ujian Tulis /Akademik ) dilaksanakan pada hari Minggu tanggal 10 Maret 2019, peserta tes wajib menggunakan seragam sekolah asal.</span></span></p>\r\n\r\n<p style=\"margin-left:66px; text-align:start\"><span style=\"font-size:14px\"><span style=\"color:#555555\"><span style=\"font-family:&quot;Helvetica Neue&quot;,Helvetica,Arial,sans-serif\"><span style=\"background-color:#ffffff\"><span style=\"font-family:&quot;Futura Md BT&quot;,sans-serif\">3. Pengumuman Tes Tahap I akan diinformasikan saat Tes Tahap I.</span></span></span></span></span></p>\r\n\r\n<p style=\"margin-left:66px; text-align:start\"><span style=\"font-size:14px\"><span style=\"color:#555555\"><span style=\"font-family:&quot;Helvetica Neue&quot;,Helvetica,Arial,sans-serif\"><span style=\"background-color:#ffffff\"><span style=\"font-family:&quot;Futura Md BT&quot;,sans-serif\">4. Tes Tahap II ( Wawancara dan Kesehatan ) akan diinformasikan saat Tes Tahap I</span></span></span></span></span></p>\r\n\r\n<p style=\"margin-left:66px; text-align:start\"><span style=\"font-size:14px\"><span style=\"color:#555555\"><span style=\"font-family:&quot;Helvetica Neue&quot;,Helvetica,Arial,sans-serif\"><span style=\"background-color:#ffffff\"><span style=\"font-family:&quot;Futura Md BT&quot;,sans-serif\">5. Pengumuman Tes Tahap-II akan diinformasikan saat Tes Tahap II</span></span></span></span></span></p>\r\n\r\n<p style=\"margin-left:66px; text-align:start\"><span style=\"font-size:14px\"><span style=\"color:#555555\"><span style=\"font-family:&quot;Helvetica Neue&quot;,Helvetica,Arial,sans-serif\"><span style=\"background-color:#ffffff\"><span style=\"font-family:&quot;Futura Md BT&quot;,sans-serif\">6. Pendaftaran ulang dan Tes Psikotes akan diinformasikan pada saat Pengumuman hasil Tes Tahap II (Pengumuman Kelulusan).</span></span></span></span></span></p>\r\n\r\n<p style=\"margin-left:66px; text-align:start\"><span style=\"font-size:14px\"><span style=\"color:#555555\"><span style=\"font-family:&quot;Helvetica Neue&quot;,Helvetica,Arial,sans-serif\"><span style=\"background-color:#ffffff\">&nbsp;</span></span></span></span></p>\r\n\r\n<ol start=\"3\" style=\"list-style-type:upper-alpha\">\r\n	<li><span style=\"font-size:14px\"><strong><span style=\"font-family:&quot;Futura Md BT&quot;,sans-serif\">ADM PENGAMBILAN KARTU PESERTA PPDB</span></strong></span></li>\r\n</ol>\r\n\r\n<p style=\"margin-left:66px; text-align:start\"><span style=\"font-size:14px\"><span style=\"color:#555555\"><span style=\"font-family:&quot;Helvetica Neue&quot;,Helvetica,Arial,sans-serif\"><span style=\"background-color:#ffffff\"><span style=\"font-family:&quot;Futura Md BT&quot;,sans-serif\">1. Mengisi Formulir Pendaftaran secara online (<a class=\"vglnk\" href=\"https://psb.smanmba.sch.id/\" rel=\"nofollow\" style=\"box-sizing:border-box; border-radius:0px; color:#72c02c; text-decoration:none; outline:0px !important\">https://psb.smanmba.sch.id</a>)</span></span></span></span></span></p>\r\n\r\n<p style=\"margin-left:66px; text-align:start\"><span style=\"font-size:14px\"><span style=\"color:#555555\"><span style=\"font-family:&quot;Helvetica Neue&quot;,Helvetica,Arial,sans-serif\"><span style=\"background-color:#ffffff\"><span style=\"font-family:&quot;Futura Md BT&quot;,sans-serif\">2. Memperlihatkan rapor asli SMP/MTs atau yang sederajat.</span></span></span></span></span></p>\r\n\r\n<p style=\"margin-left:66px; text-align:start\"><span style=\"font-size:14px\"><span style=\"color:#555555\"><span style=\"font-family:&quot;Helvetica Neue&quot;,Helvetica,Arial,sans-serif\"><span style=\"background-color:#ffffff\"><span style=\"font-family:&quot;Futura Md BT&quot;,sans-serif\">3. Surat keterangan dari Kepala Sekolah yang menyatakan pendaftar sebagai calon peserta UN 2019 dilengkapi dengan Nomor Peserta UN dan NISN.</span></span></span></span></span></p>\r\n\r\n<p style=\"margin-left:66px; text-align:start\"><span style=\"font-size:14px\"><span style=\"color:#555555\"><span style=\"font-family:&quot;Helvetica Neue&quot;,Helvetica,Arial,sans-serif\"><span style=\"background-color:#ffffff\"><span style=\"font-family:&quot;Futura Md BT&quot;,sans-serif\">4. Foto copy Sertifikat Juara I,II &amp; III Olimpiade tingkat kota, provinsi atau nasional.</span></span></span></span></span></p>\r\n\r\n<p style=\"margin-left:66px; text-align:start\"><span style=\"font-size:14px\"><span style=\"color:#555555\"><span style=\"font-family:&quot;Helvetica Neue&quot;,Helvetica,Arial,sans-serif\"><span style=\"background-color:#ffffff\"><span style=\"font-family:&quot;Futura Md BT&quot;,sans-serif\">5. Pasfoto Warna ukuran 3 x 4 cm, 2 lembar (latar merah)</span></span></span></span></span></p>\r\n\r\n<p style=\"margin-left:66px; text-align:start\"><span style=\"font-size:14px\"><span style=\"color:#555555\"><span style=\"font-family:&quot;Helvetica Neue&quot;,Helvetica,Arial,sans-serif\"><span style=\"background-color:#ffffff\"><span style=\"font-family:&quot;Futura Md BT&quot;,sans-serif\">6. Bahan yang tersebut pada poin c, d, e dimasukkan dalam Map Merah (laki-laki) dan Map Kuning (perempuan).</span></span></span></span></span></p>\r\n\r\n<p style=\"margin-left:66px; text-align:start\"><span style=\"font-size:14px\"><span style=\"color:#555555\"><span style=\"font-family:&quot;Helvetica Neue&quot;,Helvetica,Arial,sans-serif\"><span style=\"background-color:#ffffff\"><span style=\"font-family:&quot;Futura Md BT&quot;,sans-serif\">7. Berkas yang sudah diserahkan ke panitia menjadi milik Panitia Penerima Peserta Didik Baru SMA Negeri Modal Bangsa Arun dan tidak dapat dikembalikan.</span></span></span></span></span></p>\r\n\r\n<p style=\"margin-left:66px; text-align:start\"><span style=\"font-size:14px\"><span style=\"color:#555555\"><span style=\"font-family:&quot;Helvetica Neue&quot;,Helvetica,Arial,sans-serif\"><span style=\"background-color:#ffffff\"><span style=\"font-family:&quot;Futura Md BT&quot;,sans-serif\">8. Ketentuan lainnya dapat ditanyakan pada waktu pendaftaran.</span></span></span></span></span></p>\r\n','Content box sebelah kiri',5,1550847476,1551291142,1,1),
(90,6,'Keterangan','502','','',NULL,'Et harum quidem rerum facilis est et expedita distinctio lorem ipsum dolor sit amet consectetur adipiscing elit. Ut non libero consectetur adipiscing elit magna. Sed et quam lacus. Fusce condimentum eleifend enim a feugiat. Pellentesque viverra vehicula sem ut volutpat.','Catatan tambahan untuk cetak kartu',0,1551373841,1551373841,1,1),
(91,6,'Keterangan','503','','',NULL,'<p>-</p>\r\n','Catatan tambahan untuk cetak dokumen',0,1551373945,1551373945,1,1),
(92,6,'Report Kiri','504','','','ZijHlGer_Byhz-WZZtt2YXZTPbZ19GqF.jpg','','Logo Report Kiri',1,1551374342,1551374627,1,1),
(93,6,'Report Kanan','505','','','d3ZhYGoF9uqu7EdpPVKgRkVJHaOVFEqS.png','','Logo Report Kanan',0,1551374670,1551374670,1,1);

/*Table structure for table `tx_counter` */

DROP TABLE IF EXISTS `tx_counter`;

CREATE TABLE `tx_counter` (
  `id` varchar(8) NOT NULL,
  `counter` int(11) DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

/*Data for the table `tx_counter` */

insert  into `tx_counter`(`id`,`counter`,`create_time`,`update_time`,`create_by`,`update_by`,`verlock`) values 
('19',2,1551321689,1551370567,NULL,NULL,1);

/*Table structure for table `tx_course` */

DROP TABLE IF EXISTS `tx_course`;

CREATE TABLE `tx_course` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) DEFAULT NULL,
  `sequence` int(11) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;

/*Data for the table `tx_course` */

insert  into `tx_course`(`id`,`title`,`sequence`,`description`,`create_time`,`update_time`,`create_by`,`update_by`,`verlock`) values 
(1,'Pendidikan Agama',1,'',1546140159,1546140159,1,1,0),
(2,'Bahasa Indonesia',2,'',1546140247,1546140247,1,1,0),
(3,'Bahasa Inggris',3,'',1546140260,1546140260,1,1,0),
(4,'Matematika',4,'',1546140276,1546140276,1,1,0),
(5,'IPA',5,'Mapel SMP, untuk penerimaan siswa di SMA',1546140302,1546140302,1,1,0);

/*Table structure for table `tx_customer` */

DROP TABLE IF EXISTS `tx_customer`;

CREATE TABLE `tx_customer` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `area_id` int(11) DEFAULT NULL,
  `village_id` int(11) DEFAULT NULL,
  `customer_number` varchar(10) DEFAULT NULL,
  `identity_number` varchar(50) DEFAULT NULL,
  `title` varchar(50) DEFAULT NULL,
  `gender_status` int(11) DEFAULT NULL,
  `address` tinytext DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `date_issued` int(11) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `customer_number_UNIQUE` (`customer_number`),
  KEY `FK_tx_customer_area` (`area_id`),
  KEY `FK_tx_customer_village` (`village_id`),
  KEY `FK_tx_customer_gender_lookup` (`gender_status`),
  CONSTRAINT `FK_tx_customer_area` FOREIGN KEY (`area_id`) REFERENCES `tx_area` (`id`),
  CONSTRAINT `FK_tx_customer_gender` FOREIGN KEY (`gender_status`) REFERENCES `tx_lookup` (`id`),
  CONSTRAINT `FK_tx_customer_village` FOREIGN KEY (`village_id`) REFERENCES `tx_village` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*Data for the table `tx_customer` */

/*Table structure for table `tx_dashblock` */

DROP TABLE IF EXISTS `tx_dashblock`;

CREATE TABLE `tx_dashblock` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL DEFAULT '',
  `actions` text DEFAULT NULL,
  `weight` int(11) unsigned NOT NULL DEFAULT 0,
  `status` tinyint(4) unsigned NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

/*Data for the table `tx_dashblock` */

/*Table structure for table `tx_document` */

DROP TABLE IF EXISTS `tx_document`;

CREATE TABLE `tx_document` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `sequence` int(11) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

/*Data for the table `tx_document` */

insert  into `tx_document`(`id`,`title`,`quantity`,`sequence`,`description`,`create_time`,`update_time`,`create_by`,`update_by`,`verlock`) values 
(1,'Fotocopy Kartu Keluarga',3,NULL,'lembar',1550162526,1550163487,1,1,1),
(2,'Fotocopy Ijazah',3,NULL,'',1550163607,1550163607,1,1,0);

/*Table structure for table `tx_educational_stage` */

DROP TABLE IF EXISTS `tx_educational_stage`;

CREATE TABLE `tx_educational_stage` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) DEFAULT NULL,
  `sequence` int(11) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=latin1;

/*Data for the table `tx_educational_stage` */

insert  into `tx_educational_stage`(`id`,`title`,`sequence`,`description`,`create_time`,`update_time`,`create_by`,`update_by`,`verlock`) values 
(1,'Tidak Sekolah',1,'',1551288428,1551288428,1,1,0),
(2,'Putus SD',2,'',1551288440,1551288440,1,1,0),
(3,'SD Sederajat',3,'',1551288452,1551288452,1,1,0),
(4,'SMP Sederajat',4,'',1551288468,1551288468,1,1,0),
(5,'SMA Sederajat',5,'',1551288479,1551288479,1,1,0),
(6,'D1',6,'',1551288489,1551288596,1,1,1),
(7,'D2',7,'',1551288505,1551288598,1,1,1),
(8,'D3',8,'',1551288514,1551288601,1,1,1),
(9,'D4',9,'',1551288529,1551288605,1,1,1),
(10,'S1',10,'',1551288547,1551288612,1,1,1),
(11,'S2',11,'',1551288560,1551288614,1,1,1),
(12,'S3',12,'',1551288565,1551288618,1,1,1);

/*Table structure for table `tx_employment` */

DROP TABLE IF EXISTS `tx_employment`;

CREATE TABLE `tx_employment` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `sequence` tinyint(4) DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `job_title_name_UNIQUE` (`title`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8;

/*Data for the table `tx_employment` */

insert  into `tx_employment`(`id`,`title`,`description`,`sequence`,`create_time`,`update_time`,`create_by`,`update_by`,`verlock`) values 
(2,'Administrasi','-',NULL,1441114705,1441114705,1,NULL,0),
(3,'Guru','-',NULL,1441114738,1441114738,1,NULL,0),
(4,'Siswa','-',NULL,1441638718,1441638718,1,NULL,0);

/*Table structure for table `tx_event` */

DROP TABLE IF EXISTS `tx_event`;

CREATE TABLE `tx_event` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(200) DEFAULT NULL,
  `date_start` int(11) DEFAULT NULL,
  `date_end` int(11) DEFAULT NULL,
  `location` tinytext DEFAULT NULL,
  `description` text DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

/*Data for the table `tx_event` */

/*Table structure for table `tx_feature` */

DROP TABLE IF EXISTS `tx_feature`;

CREATE TABLE `tx_feature` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) DEFAULT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `label` varchar(100) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_tx_product_feature_index` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;

/*Data for the table `tx_feature` */

insert  into `tx_feature`(`id`,`title`,`icon`,`label`,`content`,`description`,`create_time`,`update_time`,`create_by`,`update_by`,`verlock`) values 
(1,'Free customisation','<i class=\"fa fa-gift\"></i>','','','At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium',1542433717,1544972074,1,1,3),
(2,'24 hour support','<i class=\"fa fa-inbox\"></i>','','','Umum',1542897527,1544972115,1,1,1),
(3,'10 GB Disckspace','<i class=\"fa fa-globe\"></i>',NULL,NULL,'Umum',1544972511,1544972511,1,1,0),
(4,'Cloud Storage','<i class=\"fa fa-cloud-upload\"></i>',NULL,NULL,'-',1544972537,1544972537,1,1,0),
(5,'Online Protection','<i class=\"fa fa-umbrella\"></i>',NULL,NULL,'-',1544972560,1544972560,1,1,0);

/*Table structure for table `tx_import_attribute` */

DROP TABLE IF EXISTS `tx_import_attribute`;

CREATE TABLE `tx_import_attribute` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `import_data_id` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL COMMENT 'column title',
  `column_index` int(11) DEFAULT NULL,
  `conversion` int(11) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_tx_import_attribute_import` (`import_data_id`),
  CONSTRAINT `FK_tx_import_attribute_import` FOREIGN KEY (`import_data_id`) REFERENCES `tx_import_data` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=latin1;

/*Data for the table `tx_import_attribute` */

insert  into `tx_import_attribute`(`id`,`import_data_id`,`title`,`column_index`,`conversion`,`description`,`create_time`,`update_time`,`create_by`,`update_by`,`verlock`) values 
(1,1,'id',0,1,'',1523769614,1528653903,1,1,7),
(2,1,'category_id',2,1,'',1523769614,1528653903,1,1,7),
(3,1,'author_id',1,1,'',1523769614,1528653903,1,1,7),
(4,1,'title',3,1,'',1523769614,1528653903,1,1,7),
(5,1,'cover',4,1,'',1523769614,1528653903,1,1,7),
(6,1,'url',5,1,'',1523769614,1528653903,1,1,7),
(7,1,'content',6,14,'',1523769614,1528653903,1,1,7),
(8,1,'description',7,14,'',1523769614,1528653903,1,1,7),
(9,1,'tags',8,1,'',1523769614,1528653903,1,1,7),
(10,1,'publish_status',9,4,'',1523769614,1528653903,1,1,7),
(11,1,'pinned_status',11,4,'',1523769614,1528653903,1,1,7),
(12,1,'view_counter',12,1,'',1523769614,1528653903,1,1,7),
(13,1,'rating',13,1,'',1523769614,1528653903,1,1,7),
(14,1,'date_issued',14,1,'',1523769614,1528653903,1,1,7),
(15,1,'create_time',14,1,'',1523769614,1528653903,1,1,7),
(16,1,'update_time',15,1,'',1523769614,1528653903,1,1,7),
(17,1,'create_by',16,1,'',1523769614,1528653903,1,1,7),
(18,1,'update_by',17,1,'',1523769614,1528653903,1,1,7);

/*Table structure for table `tx_import_data` */

DROP TABLE IF EXISTS `tx_import_data`;

CREATE TABLE `tx_import_data` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `modul_type` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `row_start` int(11) DEFAULT NULL,
  `row_end` int(11) DEFAULT NULL,
  `file_name` varchar(100) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

/*Data for the table `tx_import_data` */

insert  into `tx_import_data`(`id`,`modul_type`,`title`,`row_start`,`row_end`,`file_name`,`description`,`create_time`,`update_time`,`create_by`,`update_by`,`verlock`) values 
(1,17,'blog.xlsx',1,100,'SCcCrBw2APTWedwO6VJNZO4Hv8HXXTUf.xlsx','-',1523769614,1528654029,1,1,21);

/*Table structure for table `tx_income` */

DROP TABLE IF EXISTS `tx_income`;

CREATE TABLE `tx_income` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) DEFAULT NULL,
  `sequence` int(11) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;

/*Data for the table `tx_income` */

insert  into `tx_income`(`id`,`title`,`sequence`,`description`,`create_time`,`update_time`,`create_by`,`update_by`,`verlock`) values 
(1,'Kurang dari Rp. 500,000',1,'',1551288972,1551288972,1,1,0),
(2,'Rp. 500,000 - Rp. 999.999',2,'',1551289023,1551289023,1,1,0),
(3,'Rp. 1.000.000 - Rp. 1.999.999',3,'',1551289058,1551289058,1,1,0),
(4,'Rp. 2.000.000 - 4.999.999',4,'',1551289087,1551289087,1,1,0),
(5,'Rp. 5.000.000 - Rp. 20.000.000',5,'',1551289120,1551289120,1,1,0),
(6,'Lebih dari Rp. 20.000.000',6,'',1551289151,1551289151,1,1,0);

/*Table structure for table `tx_lookup` */

DROP TABLE IF EXISTS `tx_lookup`;

CREATE TABLE `tx_lookup` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `token` varchar(5) COLLATE utf8_unicode_ci DEFAULT NULL,
  `category` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
  `sequence` int(11) DEFAULT NULL,
  `editable` tinyint(4) DEFAULT NULL,
  `description` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `token_UNIQUE` (`token`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Data for the table `tx_lookup` */

insert  into `tx_lookup`(`id`,`title`,`token`,`category`,`sequence`,`editable`,`description`,`create_time`,`update_time`,`create_by`,`update_by`,`verlock`) values 
(1,'NA','XNA','NA',0,0,'Not Available',NULL,NULL,NULL,NULL,0),
(2,'No','XNO','YesNo',0,0,'-',NULL,NULL,NULL,NULL,0),
(3,'Yes','YES','YesNo',1,0,'',NULL,NULL,NULL,NULL,0),
(4,'Private','PRI','PrivatePublic',0,0,'-',NULL,NULL,NULL,NULL,0),
(5,'Public','PBC','PrivatePublic',1,0,'-',NULL,NULL,NULL,NULL,0),
(6,'Draft','DRF','DraftPublish',0,0,'-',NULL,NULL,NULL,NULL,0),
(7,'Publish','PBH','DraftPublish',1,0,'-',NULL,NULL,NULL,NULL,0),
(8,'Approved','APR','Approval',0,0,'-',NULL,NULL,NULL,NULL,0),
(9,'Rejected','REJ','Approval',1,0,'-',NULL,NULL,NULL,NULL,0),
(10,'Pending','PEN','Approval',2,0,'-',NULL,NULL,NULL,NULL,0),
(11,'Male','MLE','Gender',0,0,'-',NULL,NULL,NULL,NULL,0),
(12,'Female','FML','Gender',1,0,'-',NULL,NULL,NULL,NULL,0),
(13,'Blog','BLG','CommentCategory',0,0,'-',1513358918,1513358918,1,1,0),
(14,'Picture','PCT','CommentCategory',1,0,'-',1513359156,1513359156,1,1,0),
(15,'Kandung','CBL','ChildStatus',0,0,'Biological Children',1546698954,1546698954,1,1,0),
(16,'Anak Tiri','STE','ChildStatus',1,0,'-',1546699109,1546699109,1,1,0),
(17,'Anak Angkat','ADP','ChildStatus',2,0,'-',1546699143,1546699143,1,1,0),
(18,'Darah A','BTA','BloodType',0,0,'',1546699178,1546700958,1,1,1),
(19,'Darah B','BTB','BloodType',1,0,'',1546699201,1546699201,1,1,0),
(20,'Darah AB','BTX','BloodType',3,0,'-',1546700989,1546700989,1,1,0),
(21,'Darah O','BTO','BloodType',3,0,'',1546701060,1546701060,1,1,0),
(22,'Ayah','TPF','TuitionPayer',0,0,'',1546704275,1546704275,1,1,0),
(23,'Ibu','TPM','TuitionPayer',1,0,'',1546704291,1546704291,1,1,0),
(24,'Wali','TPW','TuitionPayer',2,0,'',1546704307,1546704307,1,1,0),
(25,'Mandiri','TPD','TuitionPayer',3,0,'',1546704325,1546704325,1,1,0),
(26,'Negeri','SNT','SchoolStatus',0,0,'',1546705966,1546705966,1,1,0),
(27,'Swasta','SST','SchoolStatus',1,0,'',1546705976,1546705976,1,1,0),
(28,'Ayah','FFA','FamilyType',0,0,'',1547820999,1547820999,1,1,0),
(29,'Ibu','FMO','FamilyType',1,0,'',1547821018,1547821018,1,1,0),
(30,'Wali','FGU','FamilyType',2,0,'',1547821089,1547821089,1,1,0);

/*Table structure for table `tx_measure` */

DROP TABLE IF EXISTS `tx_measure`;

CREATE TABLE `tx_measure` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

/*Data for the table `tx_measure` */

insert  into `tx_measure`(`id`,`title`,`description`,`create_time`,`update_time`,`create_by`,`update_by`,`verlock`) values 
(1,'Per Tahun','-',1541603176,1544973329,1,1,1);

/*Table structure for table `tx_migration` */

DROP TABLE IF EXISTS `tx_migration`;

CREATE TABLE `tx_migration` (
  `version` varchar(180) NOT NULL,
  `apply_time` int(11) DEFAULT NULL,
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*Data for the table `tx_migration` */

insert  into `tx_migration`(`version`,`apply_time`) values 
('Da\\User\\Migration\\m000000_000001_create_user_table',1507740966),
('Da\\User\\Migration\\m000000_000002_create_profile_table',1507740968),
('Da\\User\\Migration\\m000000_000003_create_social_account_table',1507740970),
('Da\\User\\Migration\\m000000_000004_create_token_table',1507740972),
('Da\\User\\Migration\\m000000_000005_add_last_login_at',1507740973),
('Da\\User\\Migration\\m000000_000006_add_two_factor_fields',1514392155),
('m140506_102106_rbac_init',1507741269),
('m170907_052038_rbac_add_index_on_auth_assignment_user_id',1514392156);

/*Table structure for table `tx_notification` */

DROP TABLE IF EXISTS `tx_notification`;

CREATE TABLE `tx_notification` (
  `id` bigint(11) NOT NULL AUTO_INCREMENT,
  `notification_type` int(11) DEFAULT NULL,
  `reference` int(11) DEFAULT NULL,
  `url` varchar(200) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `notify_from` varchar(100) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `approval_status` int(11) DEFAULT NULL,
  `read_status` tinyint(4) DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_tx_notification_given_by` (`notify_from`),
  KEY `FK_tx_notification_lookup` (`notification_type`),
  KEY `FK_tx_notification_given_to` (`user_id`),
  KEY `FK_tx_notification_approval` (`approval_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

/*Data for the table `tx_notification` */

/*Table structure for table `tx_occupation` */

DROP TABLE IF EXISTS `tx_occupation`;

CREATE TABLE `tx_occupation` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) DEFAULT NULL,
  `sequence` int(11) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=latin1;

/*Data for the table `tx_occupation` */

insert  into `tx_occupation`(`id`,`title`,`sequence`,`description`,`create_time`,`update_time`,`create_by`,`update_by`,`verlock`) values 
(1,'Tidak Bekerja',1,'',1551288660,1551288660,1,1,0),
(2,'Nelayan',2,'',1551288665,1551288665,1,1,0),
(3,'Petani',3,'',1551288694,1551288694,1,1,0),
(4,'Peternak',4,'',1551288700,1551288700,1,1,0),
(5,'PNS/TNI/Polri',5,'',1551288711,1551288711,1,1,0),
(6,'Karyawan Swasta',6,'',1551288730,1551288730,1,1,0),
(7,'Pedagang Kecil',7,'',1551288747,1551288747,1,1,0),
(8,'Pedagang Besar',8,'',1551288756,1551288756,1,1,0),
(9,'Wiraswasta',9,'',1551288865,1551288865,1,1,0),
(10,'Wirausaha',10,'',1551288871,1551288871,1,1,0),
(11,'Buruh',11,'',1551288877,1551288877,1,1,0),
(12,'Pensiunan',12,'',1551288894,1551288894,1,1,0),
(13,'Lain-lain',13,'',1551288901,1551288901,1,1,0);

/*Table structure for table `tx_office` */

DROP TABLE IF EXISTS `tx_office`;

CREATE TABLE `tx_office` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `token` varchar(5) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `phone_number` varchar(100) DEFAULT NULL,
  `fax_number` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `web` varchar(100) DEFAULT NULL,
  `address` varchar(100) DEFAULT NULL,
  `latitude` varchar(100) DEFAULT NULL,
  `longitude` varchar(100) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;

/*Data for the table `tx_office` */

insert  into `tx_office`(`id`,`token`,`title`,`phone_number`,`fax_number`,`email`,`web`,`address`,`latitude`,`longitude`,`description`,`create_time`,`update_time`,`create_by`,`update_by`,`verlock`) values 
(1,'007','SMAN Modal Bangsa Arun','0645 65 3247,3248,3249','0645 65 3342 ','tatausaha@modalbangsaarun.sch.id','www.modalbangsaarun.sch.id','Jl Bontang Komplek Perumahan PT. Perta Arun Gas','5.210698','97.056603','Suspendisse mollis neque augue, vitae malesuada mi dictum quis. Ut mollis purus vel orci aliquam sagittis. Aliquam erat volutpat. ',1430536627,1523106090,1,1,1);

/*Table structure for table `tx_page` */

DROP TABLE IF EXISTS `tx_page`;

CREATE TABLE `tx_page` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `page_type_id` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `sequence` int(11) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `content` text DEFAULT NULL,
  `view_counter` int(11) DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_tx_page_page_type` (`page_type_id`),
  CONSTRAINT `FK_tx_page_page_type` FOREIGN KEY (`page_type_id`) REFERENCES `tx_page_type` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

/*Data for the table `tx_page` */

insert  into `tx_page`(`id`,`page_type_id`,`title`,`sequence`,`description`,`content`,`view_counter`,`create_time`,`update_time`,`create_by`,`update_by`,`verlock`) values 
(1,1,'Pramuka',0,'-','<p><strong>Materi Pramuka</strong>&nbsp;kali ini sangat sederhana sekali, karena sahabat-sahabat pramuka di seluruh Nusantara pasti secara umum telah mengetahuinya, sehingga postingan kali ini hanya berfungsi sebagai feedback (umpan balik) dari ilmu-ilmu pramuka yang telah diketahui, khusus para pembina mungkin saja dapat memberikan masukkan sebagai penambahan relevansi yang lebih baik.</p>\r\n\r\n<p>Berikut Beberapa Kegiatan Pramuka yang ada berdasarkan golongan keanggotaan.</p>\r\n\r\n<p><img alt=\"\" src=\"/application/yii2escyber/backend/web/uploads/page/sBtOJi5RBka4Q40J.jpg\" style=\"height:265px; width:420px\" /></p>\r\n',38,1515915714,1528646596,1,1,39);

/*Table structure for table `tx_page_type` */

DROP TABLE IF EXISTS `tx_page_type`;

CREATE TABLE `tx_page_type` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) DEFAULT NULL,
  `sequence` int(11) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

/*Data for the table `tx_page_type` */

insert  into `tx_page_type`(`id`,`title`,`sequence`,`description`,`create_time`,`update_time`,`create_by`,`update_by`,`verlock`) values 
(1,'Umum',0,'-',1515915159,1515915159,1,1,0);

/*Table structure for table `tx_photo` */

DROP TABLE IF EXISTS `tx_photo`;

CREATE TABLE `tx_photo` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `album_id` int(11) NOT NULL,
  `title` varchar(200) DEFAULT NULL,
  `file_name` varchar(200) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `url` varchar(500) DEFAULT NULL,
  `thumb` varchar(500) DEFAULT NULL,
  `size` int(11) DEFAULT NULL,
  `mime_type` varchar(20) DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_tx_photo_album` (`album_id`),
  CONSTRAINT `FK_tx_photo_album` FOREIGN KEY (`album_id`) REFERENCES `tx_album` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

/*Data for the table `tx_photo` */

/*Table structure for table `tx_pricing` */

DROP TABLE IF EXISTS `tx_pricing`;

CREATE TABLE `tx_pricing` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `price` decimal(18,2) DEFAULT NULL,
  `quantity` decimal(18,2) DEFAULT NULL,
  `measure_id` int(11) DEFAULT NULL,
  `sequence` int(11) DEFAULT NULL,
  `total` decimal(18,2) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_tx_pricing_product` (`product_id`),
  KEY `FK_tx_pricing_measure` (`measure_id`),
  CONSTRAINT `FK_tx_pricing_measure` FOREIGN KEY (`measure_id`) REFERENCES `tx_measure` (`id`),
  CONSTRAINT `FK_tx_pricing_product` FOREIGN KEY (`product_id`) REFERENCES `tx_product` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*Data for the table `tx_pricing` */

/*Table structure for table `tx_pricing_detail` */

DROP TABLE IF EXISTS `tx_pricing_detail`;

CREATE TABLE `tx_pricing_detail` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pricing_id` int(11) DEFAULT NULL,
  `feature_id` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `sequence` int(11) DEFAULT NULL,
  `available_status` int(11) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_tx_pricing_detail_pricing` (`pricing_id`),
  KEY `FK_tx_pricing_detail_feature` (`feature_id`),
  KEY `FK_tx_pricing_detail_lookup` (`available_status`),
  CONSTRAINT `FK_tx_pricing_detail_feature` FOREIGN KEY (`feature_id`) REFERENCES `tx_feature` (`id`),
  CONSTRAINT `FK_tx_pricing_detail_lookup` FOREIGN KEY (`available_status`) REFERENCES `tx_lookup` (`id`),
  CONSTRAINT `FK_tx_pricing_detail_pricing` FOREIGN KEY (`pricing_id`) REFERENCES `tx_pricing` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*Data for the table `tx_pricing_detail` */

/*Table structure for table `tx_product` */

DROP TABLE IF EXISTS `tx_product`;

CREATE TABLE `tx_product` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) DEFAULT NULL,
  `product_type_id` int(11) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `cover` varchar(300) DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_tx_product_type` (`product_type_id`),
  CONSTRAINT `FK_tx_product_type` FOREIGN KEY (`product_type_id`) REFERENCES `tx_product_type` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*Data for the table `tx_product` */

/*Table structure for table `tx_product_feature` */

DROP TABLE IF EXISTS `tx_product_feature`;

CREATE TABLE `tx_product_feature` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) DEFAULT NULL,
  `feature_id` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `sequence` int(11) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_tx_product_feature_feature` (`feature_id`),
  KEY `FK_tx_product_feature_product` (`product_id`),
  CONSTRAINT `FK_tx_product_feature_feature` FOREIGN KEY (`feature_id`) REFERENCES `tx_feature` (`id`),
  CONSTRAINT `FK_tx_product_feature_product` FOREIGN KEY (`product_id`) REFERENCES `tx_product` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=latin1;

/*Data for the table `tx_product_feature` */

insert  into `tx_product_feature`(`id`,`product_id`,`feature_id`,`title`,`sequence`,`description`,`create_time`,`update_time`,`create_by`,`update_by`,`verlock`) values 
(1,NULL,1,'Free customisation',1,'At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium',1545841156,1545841156,1,1,0),
(2,NULL,2,'24 hour support',2,'Umum',1545841156,1545841156,1,1,0),
(3,NULL,3,'10 GB Disckspace',3,'Umum',1545841156,1545841156,1,1,0),
(4,NULL,4,'Cloud Storage',4,'-',1545841156,1545841156,1,1,0),
(5,NULL,5,'Online Protection',5,'-',1545841156,1545841156,1,1,0),
(6,NULL,1,'Free customisation',1,'At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium',1545841390,1545841390,1,1,0),
(7,NULL,2,'24 hour support',2,'Umum',1545841390,1545841390,1,1,0),
(8,NULL,3,'10 GB Disckspace',3,'Umum',1545841390,1545841390,1,1,0),
(9,NULL,4,'Cloud Storage',4,'-',1545841390,1545841390,1,1,0),
(10,NULL,5,'Online Protection',5,'-',1545841390,1545841390,1,1,0);

/*Table structure for table `tx_product_image` */

DROP TABLE IF EXISTS `tx_product_image`;

CREATE TABLE `tx_product_image` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `file_name` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_tx_product_image_product` (`product_id`),
  CONSTRAINT `FK_tx_product_image_product` FOREIGN KEY (`product_id`) REFERENCES `tx_product` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*Data for the table `tx_product_image` */

/*Table structure for table `tx_product_type` */

DROP TABLE IF EXISTS `tx_product_type`;

CREATE TABLE `tx_product_type` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

/*Data for the table `tx_product_type` */

insert  into `tx_product_type`(`id`,`title`,`description`,`create_time`,`update_time`,`create_by`,`update_by`,`verlock`) values 
(3,'Profile','-',1541603308,1542895956,1,1,1),
(4,'Landing Page','',1542895974,1542895974,1,1,0);

/*Table structure for table `tx_profile` */

DROP TABLE IF EXISTS `tx_profile`;

CREATE TABLE `tx_profile` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `public_email` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `gravatar_email` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `gravatar_id` varchar(32) COLLATE utf8_unicode_ci DEFAULT NULL,
  `location` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `website` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `timezone` varchar(40) COLLATE utf8_unicode_ci DEFAULT NULL,
  `bio` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `file_name` varchar(200) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`user_id`),
  CONSTRAINT `fk_profile_user` FOREIGN KEY (`user_id`) REFERENCES `tx_user` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Data for the table `tx_profile` */

insert  into `tx_profile`(`user_id`,`name`,`public_email`,`gravatar_email`,`gravatar_id`,`location`,`website`,`timezone`,`bio`,`file_name`) values 
(1,'Nanta Es','ombakrinai@gmail.com','','d41d8cd98f00b204e9800998ecf8427e','Lhokseumawe','https://escyber.com/',NULL,'-','DBv6ptTbTKuTM6QtftkuLlQrikiL-3l9.JPG'),
(4,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL);

/*Table structure for table `tx_quote` */

DROP TABLE IF EXISTS `tx_quote`;

CREATE TABLE `tx_quote` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `source` varchar(100) DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

/*Data for the table `tx_quote` */

/*Table structure for table `tx_ranking` */

DROP TABLE IF EXISTS `tx_ranking`;

CREATE TABLE `tx_ranking` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) DEFAULT NULL,
  `sequence` int(11) DEFAULT NULL,
  `minimum` int(11) DEFAULT NULL COMMENT 'minimum post',
  `label` varchar(100) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `file_name` varchar(100) DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

/*Data for the table `tx_ranking` */

insert  into `tx_ranking`(`id`,`title`,`sequence`,`minimum`,`label`,`description`,`file_name`,`create_time`,`update_time`,`create_by`,`update_by`,`verlock`) values 
(1,'VIP',1,1,NULL,'Reserved',NULL,1532260395,1532260395,1,1,0);

/*Table structure for table `tx_religion` */

DROP TABLE IF EXISTS `tx_religion`;

CREATE TABLE `tx_religion` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=latin1;

/*Data for the table `tx_religion` */

insert  into `tx_religion`(`id`,`title`,`description`,`create_time`,`update_time`,`create_by`,`update_by`,`verlock`) values 
(1,'Islam','-',1551289232,1551289232,1,1,0),
(2,'Kristen Protestan','-',1551289249,1551289249,1,1,0),
(3,'Kristen Katolik','-',1551289256,1551289256,1,1,0),
(4,'Hindu','-',1551289265,1551289265,1,1,0),
(5,'Budha','-',1551289271,1551289271,1,1,0),
(6,'Konghucu','',1551289305,1551289305,1,1,0),
(7,'Lainnya','',1551289340,1551289340,1,1,0);

/*Table structure for table `tx_residence` */

DROP TABLE IF EXISTS `tx_residence`;

CREATE TABLE `tx_residence` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;

/*Data for the table `tx_residence` */

insert  into `tx_residence`(`id`,`title`,`description`,`create_time`,`update_time`,`create_by`,`update_by`,`verlock`) values 
(1,'Bersama Orang Tua','-',1551289378,1551289378,1,1,0),
(2,'Bersama Wali','-',1551289383,1551289383,1,1,0),
(3,'Kos','-',1551289389,1551289389,1,1,0),
(4,'Asrama','-',1551289392,1551289392,1,1,0),
(5,'Panti Asuhan','',1551289410,1551289410,1,1,0),
(6,'Lainnya','',1551289415,1551289415,1,1,0);

/*Table structure for table `tx_semester` */

DROP TABLE IF EXISTS `tx_semester`;

CREATE TABLE `tx_semester` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

/*Data for the table `tx_semester` */

insert  into `tx_semester`(`id`,`title`,`description`,`create_time`,`update_time`,`create_by`,`update_by`,`verlock`) values 
(1,'Semester III','',1548081285,1548081285,1,1,0),
(2,'Semester IV','',1548081380,1548081380,1,1,0),
(3,'Semester V','',1548081392,1548081392,1,1,0);

/*Table structure for table `tx_session` */

DROP TABLE IF EXISTS `tx_session`;

CREATE TABLE `tx_session` (
  `id` char(32) NOT NULL,
  `expire` int(11) DEFAULT NULL,
  `data` longblob DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

/*Data for the table `tx_session` */

/*Table structure for table `tx_social_account` */

DROP TABLE IF EXISTS `tx_social_account`;

CREATE TABLE `tx_social_account` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `provider` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `client_id` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `code` varchar(32) COLLATE utf8_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `username` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `data` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `created_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_social_account_provider_client_id` (`provider`,`client_id`),
  UNIQUE KEY `idx_social_account_code` (`code`),
  KEY `fk_social_account_user` (`user_id`),
  CONSTRAINT `fk_social_account_user` FOREIGN KEY (`user_id`) REFERENCES `tx_user` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Data for the table `tx_social_account` */

/*Table structure for table `tx_staff` */

DROP TABLE IF EXISTS `tx_staff`;

CREATE TABLE `tx_staff` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `employment_id` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `identity_number` varchar(100) DEFAULT NULL,
  `phone_number` varchar(50) DEFAULT NULL,
  `gender_lookup` int(11) DEFAULT NULL,
  `address` tinytext DEFAULT NULL,
  `file_name` varchar(200) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `google_plus` varchar(100) DEFAULT NULL,
  `instagram` varchar(100) DEFAULT NULL,
  `facebook` varchar(100) DEFAULT NULL,
  `twitter` varchar(100) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_tx_staff_gender` (`gender_lookup`),
  KEY `FK_tx_staff_role` (`employment_id`),
  CONSTRAINT `FK_tx_staff_employment` FOREIGN KEY (`employment_id`) REFERENCES `tx_employment` (`id`),
  CONSTRAINT `FK_tx_staff_gender` FOREIGN KEY (`gender_lookup`) REFERENCES `tx_lookup` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8;

/*Data for the table `tx_staff` */

insert  into `tx_staff`(`id`,`employment_id`,`title`,`identity_number`,`phone_number`,`gender_lookup`,`address`,`file_name`,`email`,`google_plus`,`instagram`,`facebook`,`twitter`,`description`,`create_time`,`update_time`,`create_by`,`update_by`,`verlock`) values 
(1,3,'Mikel Andrews','1234567890','081 888 990077',11,'Donec non dignissim eros. Mauris faucibus turpis volutpat sagittis rhoncus. Pellentesque et rhoncus sapien, sed ullamcorper justo.','N7YtH-CW-N6jM_KfA7MkD0xjdkc-ih75.jpg','mike@andrew.com','http://localhost/application/yii2escyber/web','http://localhost/application/yii2escyber/web','','','Kepala Sekolah',1511799015,1528212677,1,1,4),
(2,3,'Natasha Kolnikova','0987654321','081 888 123456',12,'Donec non dignissim eros. Mauris faucibus turpis volutpat sagittis rhoncus. Pellentesque et rhoncus sapien, sed ullamcorper justo.','Q1_Irm4HnrUfUpTOqBy3fFTVs53PheWC.jpg','natasha@kolnikova','','http://localhost/application/yii2escyber/web','http://localhost/application/yii2escyber/web','','Guru Bahasa Indonesia',1511799269,1528212684,1,1,1),
(3,2,'Sasha Elli','1234509876','081 222 44 5673',12,'Donec non dignissim eros. Mauris faucibus turpis volutpat sagittis rhoncus. Pellentesque et rhoncus sapien, sed ullamcorper justo.\r\n\r\n','scAZiivNNRAX10qPJ2SKlp-j0Mj2cxjm.jpg','sasha@eli','','','http://localhost/application/yii2escyber/web','http://localhost/application/yii2escyber/web','Staff Tata Usaha\r\n',1511799388,1528212692,1,1,1),
(4,3,'Mariah Syifa Salsabila','','',12,'','S4E9kdOToKDBpOEu48WuVy30FAHtEAFu.jpg','','','','','','MBA 16',1528136205,1528212705,1,1,2),
(5,4,'Nadia Alvya Djaelani','','',12,'','W_kwgD0egzTWi9p3eUBmQJ1FzjoC5p3p.jpg','','','','','','MBA 16',1528136224,1528212711,1,1,2),
(6,3,'Mariah Syifa Salsabila','','',12,'','WJ7oJTzE73ZUPq84gKeY1uVAvXWdrX5-.jpg','','','','','','',1528284554,1528284554,1,1,0),
(7,4,'Nadia Alvya Djaelani','','',12,'','J_fLwzZqUx55Bu0pQwI7kC2c4zb9sWej.jpg','','','','','','',1528284575,1528284575,1,1,0),
(8,2,'Nadia Alvya Djaelani','','',12,'','gDzMxRbgqp1tIM_k7vMaqq4vS4C32A7k.jpg','','','','','','',1528284593,1528284593,1,1,0),
(9,3,'Nadia Alvya Djaelani','','',12,'','0R8GiqO77fW8M9uvVLY-aZQgDQyuFWPb.jpg','','','','','','',1528284611,1528284611,1,1,0),
(10,4,'Nadia Alvya Djaelani','','',12,'','A_hdpW-_RlRynqaaVyXBaN_1rQF3T2eP.jpg','','','','','','',1528284633,1528284633,1,1,0);

/*Table structure for table `tx_subscriber` */

DROP TABLE IF EXISTS `tx_subscriber`;

CREATE TABLE `tx_subscriber` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(30) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `active_status` int(11) DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_tx_subscriber_lookup` (`active_status`),
  CONSTRAINT `FK_tx_subscriber_lookup` FOREIGN KEY (`active_status`) REFERENCES `tx_lookup` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*Data for the table `tx_subscriber` */

/*Table structure for table `tx_tag` */

DROP TABLE IF EXISTS `tx_tag`;

CREATE TABLE `tx_tag` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tag_name` varchar(150) NOT NULL,
  `frequency` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;

/*Data for the table `tx_tag` */

insert  into `tx_tag`(`id`,`tag_name`,`frequency`) values 
(1,'psb',1);

/*Table structure for table `tx_theme` */

DROP TABLE IF EXISTS `tx_theme`;

CREATE TABLE `tx_theme` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `title_UNIQUE` (`title`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;

/*Data for the table `tx_theme` */

insert  into `tx_theme`(`id`,`title`,`description`,`verlock`,`create_time`,`update_time`,`create_by`,`update_by`) values 
(1,'Global','Dipakai di semua halaman',0,NULL,NULL,NULL,NULL),
(2,'Home14','Style : Unify Home14\r\nStart Code : 100',0,NULL,NULL,NULL,NULL),
(3,'Blog19','Unify V 1.9.6\r\nStart Code 200',1,1512226913,1512226962,1,1),
(4,'College','College Green v2.0\r\nStart 300',1,1521317612,1521317642,1,1),
(5,'Unify196','Unify196 Default\r\nStart Code 400',1,1528814390,1528814622,1,1),
(6,'Home8','unify-v1.9.6',0,1550762296,1550762296,1,1);

/*Table structure for table `tx_token` */

DROP TABLE IF EXISTS `tx_token`;

CREATE TABLE `tx_token` (
  `user_id` int(11) DEFAULT NULL,
  `code` varchar(32) COLLATE utf8_unicode_ci NOT NULL,
  `type` smallint(6) NOT NULL,
  `created_at` int(11) NOT NULL,
  UNIQUE KEY `idx_token_user_id_code_type` (`user_id`,`code`,`type`),
  CONSTRAINT `fk_token_user` FOREIGN KEY (`user_id`) REFERENCES `tx_user` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Data for the table `tx_token` */

insert  into `tx_token`(`user_id`,`code`,`type`,`created_at`) values 
(1,'XxnfcSJhSl93g2OskP24qV-XBKvNS9bj',0,1507741399),
(4,'fDXjktiOBRTZfVe9aNrVvsU-h8wV-AD1',0,1551370568);

/*Table structure for table `tx_transportation` */

DROP TABLE IF EXISTS `tx_transportation`;

CREATE TABLE `tx_transportation` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=latin1;

/*Data for the table `tx_transportation` */

insert  into `tx_transportation`(`id`,`title`,`description`,`create_time`,`update_time`,`create_by`,`update_by`,`verlock`) values 
(1,'Jalan Kaki','',1551289447,1551289447,1,1,0),
(2,'Kendaraan Pribadi','',1551289453,1551289453,1,1,0),
(3,'Kendaraan Umum','',1551289458,1551289458,1,1,0),
(4,'Jemputan Sekolah','',1551289469,1551289469,1,1,0),
(5,'Kereta Api','',1551289474,1551289474,1,1,0),
(6,'Ojek','',1551289491,1551289491,1,1,0),
(7,'Andong','',1551289503,1551289503,1,1,0),
(8,'Perahu','',1551289508,1551289508,1,1,0),
(9,'Lainnya','',1551289510,1551289510,1,1,0);

/*Table structure for table `tx_user` */

DROP TABLE IF EXISTS `tx_user`;

CREATE TABLE `tx_user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `password_hash` varchar(60) COLLATE utf8_unicode_ci NOT NULL,
  `auth_key` varchar(32) COLLATE utf8_unicode_ci NOT NULL,
  `unconfirmed_email` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `registration_ip` varchar(45) COLLATE utf8_unicode_ci DEFAULT NULL,
  `flags` int(11) NOT NULL DEFAULT 0,
  `confirmed_at` int(11) DEFAULT NULL,
  `blocked_at` int(11) DEFAULT NULL,
  `updated_at` int(11) NOT NULL,
  `created_at` int(11) NOT NULL,
  `last_login_at` int(11) DEFAULT NULL,
  `auth_tf_key` varchar(16) COLLATE utf8_unicode_ci DEFAULT NULL,
  `auth_tf_enabled` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_user_username` (`username`),
  UNIQUE KEY `idx_user_email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Data for the table `tx_user` */

insert  into `tx_user`(`id`,`username`,`email`,`password_hash`,`auth_key`,`unconfirmed_email`,`registration_ip`,`flags`,`confirmed_at`,`blocked_at`,`updated_at`,`created_at`,`last_login_at`,`auth_tf_key`,`auth_tf_enabled`) values 
(1,'admin','ombakrinai@gmail.com','$2y$12$tq.V50AsQDHDCKVwi3i/E.E6V83r35NKLTFdBBBf2jcjWLhHvnuji','e0ee8dwDplLVaGlKGZteMSqPp1ikJFQm',NULL,'::1',0,1525156961,NULL,1527960555,1507741399,1551623908,NULL,0),
(4,'test@oke.com','test@oke.com','$2y$12$YKUWn6imQB0CjQougTuQMe7Y/Rc7TQbkd3AJWvBY6rCnL7hDA2J.S','Khr76CyfLgAqA8F8VLHohXOQvNdyOdyA',NULL,'::1',0,1551370594,NULL,1551370567,1551370567,1551623092,NULL,0);

/*Table structure for table `tx_village` */

DROP TABLE IF EXISTS `tx_village`;

CREATE TABLE `tx_village` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `area_id` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_tx_village_area` (`area_id`),
  CONSTRAINT `FK_tx_village_area` FOREIGN KEY (`area_id`) REFERENCES `tx_area` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*Data for the table `tx_village` */

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
