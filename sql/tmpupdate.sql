/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Other/SQLTemplate.sql to edit this template
 */
/**
 * Author:  Nanta Es
 * Created: Jan 15, 2022
 */

/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;

USE `zttrhcuc_psb`;

/* Create table in target */
CREATE TABLE `tx_archive_category`(
	`id` int(11) NOT NULL  auto_increment , 
	`title` varchar(200) COLLATE utf8mb4_general_ci NULL  , 
	`sequence` int(11) NULL  , 
	`description` text COLLATE utf8mb4_general_ci NULL  , 
	`created_at` int(11) NULL  , 
	`updated_at` int(11) NULL  , 
	`created_by` int(11) NULL  , 
	`updated_by` int(11) NULL  , 
	`is_deleted` int(11) NULL  , 
	`deleted_at` int(11) NULL  , 
	`deleted_by` int(11) NULL  , 
	`verlock` bigint(20) NULL  , 
	PRIMARY KEY (`id`) 
) ENGINE=InnoDB DEFAULT CHARSET='utf8mb4' COLLATE='utf8mb4_general_ci';


/* Create table in target */
CREATE TABLE `tx_site_link`(
	`id` int(11) NOT NULL  auto_increment , 
	`title` varchar(100) COLLATE utf8mb4_general_ci NULL  , 
	`url` varchar(200) COLLATE utf8mb4_general_ci NULL  , 
	`sequence` int(11) NULL  , 
	`description` tinytext COLLATE utf8mb4_general_ci NULL  , 
	`created_at` int(11) NULL  , 
	`created_by` int(11) NULL  , 
	`updated_at` int(11) NULL  , 
	`updated_by` int(11) NULL  , 
	`is_deleted` int(11) NULL  , 
	`deleted_at` int(11) NULL  , 
	`deleted_by` int(11) NULL  , 
	`verlock` bigint(20) NULL  , 
	PRIMARY KEY (`id`) 
) ENGINE=InnoDB DEFAULT CHARSET='utf8mb4' COLLATE='utf8mb4_general_ci';

/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;




/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;


/* Foreign Keys must be dropped in the target to ensure that requires changes can be done*/

ALTER TABLE `tx_staff` 
	DROP FOREIGN KEY `FK_tx_staff_employment`  ;


/* Alter table in target */
ALTER TABLE `tx_archive` 
	ADD COLUMN `is_visible` int(11)   NULL after `id` , 
	ADD COLUMN `archive_type` int(11)   NULL after `is_visible` , 
	ADD COLUMN `archive_category_id` int(11)   NULL after `archive_type` , 
	CHANGE `title` `title` varchar(200)  COLLATE utf8_general_ci NULL after `archive_category_id` , 
	ADD COLUMN `date_issued` int(11)   NULL after `title` , 
	CHANGE `file_name` `file_name` varchar(200)  COLLATE utf8_general_ci NULL after `date_issued` , 
	ADD COLUMN `view_counter` int(11)   NULL after `mime_type` , 
	CHANGE `download_counter` `download_counter` int(11)   NULL after `view_counter` , 
	ADD KEY `FK_tx_archive_category`(`archive_category_id`) ;
ALTER TABLE `tx_archive`
	ADD CONSTRAINT `FK_tx_archive_category` 
	FOREIGN KEY (`archive_category_id`) REFERENCES `tx_archive_category` (`id`) ;


/* Alter table in target */
ALTER TABLE `tx_staff` 
	CHANGE `initial` `initial` varchar(10)  COLLATE utf8_general_ci NOT NULL after `title` , 
	CHANGE `active_status` `active_status` int(11)   NULL after `gender_status` , 
	CHANGE `address` `address` tinytext  COLLATE utf8_general_ci NULL after `active_status` , 
	CHANGE `description` `description` tinytext  COLLATE utf8_general_ci NULL after `twitter` , 
	DROP KEY `FK_tx_staff_active_status` ;
ALTER TABLE `tx_staff`
	ADD CONSTRAINT `FK_tx_staff_gender` 
	FOREIGN KEY (`gender_status`) REFERENCES `tx_lookup` (`id`) ;


/* Alter table in target */
ALTER TABLE `tx_theme` 
	CHANGE `verlock` `verlock` bigint(20)   NULL after `description` , 
	CHANGE `created_at` `created_at` int(11)   NULL after `verlock` ; 

/* The foreign keys that were dropped are now re-created*/

ALTER TABLE `tx_staff` 
	ADD CONSTRAINT `FK_tx_staff_employment` 
	FOREIGN KEY (`employment_id`) REFERENCES `tx_employment` (`id`) ;

/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;