/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Other/SQLTemplate.sql to edit this template
 */
/**
 * Author:  Cassiopeia
 * Created: Jan 8, 2023
 */

/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;

USE `zttrhcuc_psb`;

SET SQL_SAFE_UPDATES = 0;
DELETE FROM tx_event;
ALTER TABLE tx_event AUTO_INCREMENT = 0;


/* Foreign Keys must be dropped in the target to ensure that requires changes can be done*/

ALTER TABLE `tx_applicant` 
	DROP FOREIGN KEY `FK_tx_applicant_religion`  ;

ALTER TABLE `tx_applicant_almamater` 
	DROP FOREIGN KEY `FK_tx_applicant_almamater_educational_stage`  , 
	DROP FOREIGN KEY `FK_tx_applicant_almamater_residence`  , 
	DROP FOREIGN KEY `FK_tx_applicant_almamater_transportation`  , 
	DROP FOREIGN KEY `FK_tx_applicant_almamater`  ;

ALTER TABLE `tx_applicant_document` 
	DROP FOREIGN KEY `FK_tx_applicant_document_applicant`  , 
	DROP FOREIGN KEY `FK_tx_applicant_document_document`  ;

ALTER TABLE `tx_applicant_family` 
	DROP FOREIGN KEY `FK_tx_applicant_family_educational_stage`  , 
	DROP FOREIGN KEY `FK_tx_applicant_family_income`  , 
	DROP FOREIGN KEY `FK_tx_applicant_family_occupation`  , 
	DROP FOREIGN KEY `FK_tx_applicant_family_religion`  , 
	DROP FOREIGN KEY `FK_tx_applicant_family`  ;

ALTER TABLE `tx_applicant_grade` 
	DROP FOREIGN KEY `FK_tx_applicant_grade_applicnat`  , 
	DROP FOREIGN KEY `FK_tx_applicant_grade_course`  , 
	DROP FOREIGN KEY `FK_tx_applicant_grade_semester`  ;


/* Drop in Second database */
DROP TABLE `tx_academic_year`;


/* Alter table in target */
ALTER TABLE `tx_applicant` 
	ADD COLUMN `event_id` INT(11)   NULL AFTER `id` , 
	CHANGE `user_id` `user_id` INT(11)   NULL AFTER `event_id` , 
	CHANGE `email` `email` VARCHAR(100)  COLLATE latin1_swedish_ci NULL AFTER `user_id` , 
	CHANGE `record_number` `record_number` VARCHAR(15)  COLLATE latin1_swedish_ci NULL AFTER `email` , 
	CHANGE `hobby` `hobby` TINYTEXT  COLLATE latin1_swedish_ci NULL AFTER `phone_number` , 
	ADD KEY `FK_tx_applicant_event`(`event_id`) , 
	DROP FOREIGN KEY `FK_tx_applicant_user`  ;
ALTER TABLE `tx_applicant`
	ADD CONSTRAINT `FK_tx_applicant_event` 
	FOREIGN KEY (`event_id`) REFERENCES `tx_event` (`id`) ;


/* Alter table in target */
ALTER TABLE `tx_applicant_almamater` 
	ADD COLUMN `event_id` INT(11)   NULL AFTER `applicant_id` , 
	CHANGE `title` `title` VARCHAR(100)  COLLATE latin1_swedish_ci NULL COMMENT 'almamater name' AFTER `event_id` , 
	ADD KEY `FK_tx_applicant_almamater_event`(`event_id`) ;
ALTER TABLE `tx_applicant_almamater`
	ADD CONSTRAINT `FK_tx_applicant_almamater_event` 
	FOREIGN KEY (`event_id`) REFERENCES `tx_event` (`id`) ;


/* Alter table in target */
ALTER TABLE `tx_applicant_document` 
	ADD COLUMN `event_id` INT(11)   NULL AFTER `applicant_id` , 
	CHANGE `document_id` `document_id` INT(11)   NULL AFTER `event_id` , 
	ADD KEY `FK_tx_applicant_document_event`(`event_id`) , 
	DROP KEY `FK_tx_applicant_document_lookup_status` , 
	ADD KEY `FK_tx_applicant_document_status`(`document_status`) ;
ALTER TABLE `tx_applicant_document`
	ADD CONSTRAINT `FK_tx_applicant_document_event` 
	FOREIGN KEY (`event_id`) REFERENCES `tx_event` (`id`) ;


/* Alter table in target */
ALTER TABLE `tx_applicant_family` 
	ADD COLUMN `event_id` INT(11)   NULL AFTER `applicant_id` , 
	CHANGE `family_type` `family_type` INT(11)   NULL AFTER `event_id` , 
	ADD KEY `FK_tx_applicant_family_event`(`event_id`) ;
ALTER TABLE `tx_applicant_family`
	ADD CONSTRAINT `FK_tx_applicant_family_event` 
	FOREIGN KEY (`event_id`) REFERENCES `tx_event` (`id`) ;


/* Alter table in target */
ALTER TABLE `tx_applicant_grade` 
	ADD COLUMN `event_id` INT(11)   NULL AFTER `applicant_id` , 
	CHANGE `course_id` `course_id` INT(11)   NULL AFTER `event_id` , 
	ADD KEY `FK_tx_applicant_grade_event`(`event_id`) ;
ALTER TABLE `tx_applicant_grade`
	ADD CONSTRAINT `FK_tx_applicant_grade_event` 
	FOREIGN KEY (`event_id`) REFERENCES `tx_event` (`id`) ;


/* Drop in Second database */
DROP TABLE `tx_comment`;


/* Alter table in target */
ALTER TABLE `tx_customer` 
	ADD KEY `FK_tx_customer_gender`(`gender_status`) , 
	DROP KEY `FK_tx_customer_gender_lookup` ;

/* Alter table in target */
ALTER TABLE `tx_event` 
	ADD COLUMN `is_open_registration` TINYINT(1)   NULL AFTER `description` , 
	ADD COLUMN `is_using_comingsoon` TINYINT(1)   NULL AFTER `is_open_registration` , 
	ADD COLUMN `days_for_comingsoon` TINYINT(2)   NULL AFTER `is_using_comingsoon` , 
        ADD COLUMN `is_active` tinyint(1)   NULL after `is_using_comingsoon` ,  
	CHANGE `created_at` `created_at` INT(11)   NULL AFTER `days_for_comingsoon` ;


/* Alter table in target */
ALTER TABLE `tx_notification` 
	DROP KEY `FK_tx_notification_lookup` ;

/* Alter table in target */
ALTER TABLE `tx_pricing_detail` 
	DROP FOREIGN KEY `FK_tx_pricing_detail_lookup`  ;

/* Alter table in target */
ALTER TABLE `tx_staff` 
	DROP FOREIGN KEY `FK_tx_staff_gender`  ;

/* Alter table in target */
ALTER TABLE `tx_subscriber` 
	DROP FOREIGN KEY `FK_tx_subscriber_lookup`  ;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;


/* Drop in Second database */
DROP TABLE `tx_lookup`;


/* Alter table in target */
ALTER TABLE `tx_notification` 
	DROP KEY `FK_tx_notification_lookup` ;

/* Alter table in target */
ALTER TABLE `tx_pricing_detail` 
	DROP FOREIGN KEY `FK_tx_pricing_detail_lookup`  ;

/* Alter table in target */
ALTER TABLE `tx_staff` 
	DROP FOREIGN KEY `FK_tx_staff_gender`  ;

/* Alter table in target */
ALTER TABLE `tx_subscriber` 
	DROP FOREIGN KEY `FK_tx_subscriber_lookup`  ; 

/* The foreign keys that were dropped are now re-created*/

ALTER TABLE `tx_applicant` 
	ADD CONSTRAINT `FK_tx_applicant_religion` 
	FOREIGN KEY (`religion_id`) REFERENCES `tx_religion` (`id`) ;

ALTER TABLE `tx_applicant_almamater` 
	ADD CONSTRAINT `FK_tx_applicant_almamater_educational_stage` 
	FOREIGN KEY (`educational_stage_id`) REFERENCES `tx_educational_stage` (`id`) , 
	ADD CONSTRAINT `FK_tx_applicant_almamater_residence` 
	FOREIGN KEY (`residence_id`) REFERENCES `tx_residence` (`id`) , 
	ADD CONSTRAINT `FK_tx_applicant_almamater_transportation` 
	FOREIGN KEY (`transportation_id`) REFERENCES `tx_transportation` (`id`) , 
	ADD CONSTRAINT `FK_tx_applicant_almamater` 
	FOREIGN KEY (`applicant_id`) REFERENCES `tx_applicant` (`id`) ;

ALTER TABLE `tx_applicant_document` 
	ADD CONSTRAINT `FK_tx_applicant_document_applicant` 
	FOREIGN KEY (`applicant_id`) REFERENCES `tx_applicant` (`id`) , 
	ADD CONSTRAINT `FK_tx_applicant_document_document` 
	FOREIGN KEY (`document_id`) REFERENCES `tx_document` (`id`) ;

ALTER TABLE `tx_applicant_family` 
	ADD CONSTRAINT `FK_tx_applicant_family_educational_stage` 
	FOREIGN KEY (`educational_stage_id`) REFERENCES `tx_educational_stage` (`id`) , 
	ADD CONSTRAINT `FK_tx_applicant_family_income` 
	FOREIGN KEY (`income_id`) REFERENCES `tx_income` (`id`) , 
	ADD CONSTRAINT `FK_tx_applicant_family_occupation` 
	FOREIGN KEY (`occupation_id`) REFERENCES `tx_occupation` (`id`) , 
	ADD CONSTRAINT `FK_tx_applicant_family_religion` 
	FOREIGN KEY (`religion_id`) REFERENCES `tx_religion` (`id`) , 
	ADD CONSTRAINT `FK_tx_applicant_family` 
	FOREIGN KEY (`applicant_id`) REFERENCES `tx_applicant` (`id`) ;

ALTER TABLE `tx_applicant_grade` 
	ADD CONSTRAINT `FK_tx_applicant_grade_applicnat` 
	FOREIGN KEY (`applicant_id`) REFERENCES `tx_applicant` (`id`) , 
	ADD CONSTRAINT `FK_tx_applicant_grade_course` 
	FOREIGN KEY (`course_id`) REFERENCES `tx_course` (`id`) , 
	ADD CONSTRAINT `FK_tx_applicant_grade_semester` 
	FOREIGN KEY (`semester_id`) REFERENCES `tx_semester` (`id`) ;



INSERT  INTO `tx_event`(`id`,`title`,`date_start`,`date_end`,`location`,`content`,`view_counter`,`description`,`is_open_registration`,`is_using_comingsoon`,`days_for_comingsoon`,`created_at`,`updated_at`,`created_by`,`updated_by`,`is_deleted`,`deleted_at`,`deleted_by`,`verlock`) VALUES 
(1,'TA 2020/2021',1577811600,1580403600,'SMAN Modal Bangsa Arun','',NULL,'',1,1,29,1673150043,1673160108,1,1,0,NULL,NULL,8),
(2,'TA 2021/2022',1577811600,1580403600,'SMAN Modal Bangsa Arun','',NULL,'',1,1,29,1673150043,1673160108,1,1,0,NULL,NULL,8),
(3,'TA 2022/2023',1577811600,1580403600,'SMAN Modal Bangsa Arun','',NULL,'',1,1,29,1673150043,1673160108,1,1,0,NULL,NULL,8);

update tx_event set is_active = 3;

update tx_applicant set event_id = 3;
update tx_applicant_almamater set event_id = 3;
update tx_applicant_document set event_id = 3;
update tx_applicant_family set event_id = 3;
update tx_applicant_grade set event_id = 3;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;