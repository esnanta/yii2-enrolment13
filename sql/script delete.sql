/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Other/SQLTemplate.sql to edit this template
 */
/**
 * Author:  Nanta Es
 * Created: Jan 26, 2022
 */

DELETE FROM tx_applicant_standing;
ALTER TABLE tx_applicant_standing AUTO_INCREMENT = 0;

DELETE FROM tx_applicant_grade;
ALTER TABLE tx_applicant_grade AUTO_INCREMENT = 0;

DELETE FROM tx_applicant_family;
ALTER TABLE tx_applicant_family AUTO_INCREMENT = 0;

DELETE FROM tx_applicant_document;
ALTER TABLE tx_applicant_document AUTO_INCREMENT = 0;

DELETE FROM tx_applicant_almamater;
ALTER TABLE tx_applicant_almamater AUTO_INCREMENT = 0;

DELETE FROM tx_applicant;
ALTER TABLE tx_applicant AUTO_INCREMENT = 0;


DELETE FROM tx_user WHERE id <> 1;
ALTER TABLE tx_applicant AUTO_INCREMENT = 2;