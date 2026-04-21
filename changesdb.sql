/*****************************07/03/2024********************************************************************************************/
ALTER TABLE `customers` ADD `company_status` TINYINT NOT NULL DEFAULT '1' AFTER `city_id`, ADD `approve_status` TINYINT NOT NULL DEFAULT '1' AFTER `company_status`;
ALTER TABLE `customers` ADD `assigned_by` INT NULL DEFAULT NULL AFTER `approve_status`, ADD `approved_by` INT NULL DEFAULT NULL AFTER `assigned_by`, ADD INDEX (`assigned_by`), ADD INDEX (`approved_by`);
ALTER TABLE `customers` ADD `approved_date` DATETIME NULL DEFAULT NULL AFTER `approved_by`;
ALTER TABLE `customers` ADD FOREIGN KEY (`approved_by`) REFERENCES `users`(`id`) ON DELETE CASCADE ON UPDATE NO ACTION; ALTER TABLE `customers` ADD FOREIGN KEY (`assigned_by`) REFERENCES `users`(`id`) ON DELETE CASCADE ON UPDATE NO ACTION;
/************************************** OPERATION REQUEST CHANGES******************************************************************/
ALTER TABLE `crm_endorsement` ADD `service_provider_name` VARCHAR(255) NULL AFTER `endorsement_id`, ADD `provided_service` VARCHAR(255) NULL AFTER `service_provider_name`;

ALTER TABLE `crm_endorsement` ADD `expected_premium` DECIMAL(20,4) NOT NULL DEFAULT '0' AFTER `cancel_reason`;
/******************************************** 08/07/2025******************************************************************************/
ALTER TABLE `crm_endorsement` ADD `processed_by` INT(11) NULL DEFAULT NULL AFTER `assign_to`, ADD INDEX (`processed_by`);
ALTER TABLE `crm_endorsement` ADD FOREIGN KEY (`processed_by`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE NO ACTION;
ALTER TABLE `crm_endorsement_comments` ADD `reply_to` INT(11) NULL DEFAULT NULL AFTER `created_user`, ADD INDEX (`reply_to`);
ALTER TABLE `crm_endorsement` ADD `delete_status` TINYINT NOT NULL DEFAULT '0' AFTER `expected_premium`, ADD INDEX (`delete_status`);

UPDATE `users` SET `roles` = '[\"ROLE_OPERATION\",\"ROLE_OPERATION_LEAD\",\"ROLE_ENDORSEMENT_SUPERVISOR\"]' WHERE `users`.`id` = 28;
UPDATE `users` SET `roles` = '[\"ROLE_OPERATION\",\"ROLE_ENDORSEMENT_OFFICERS\"]' WHERE `users`.`id` = 410;
UPDATE `users` SET `roles` = '[\"ROLE_OPERATION\",\"ROLE_OPERATION_LEAD\",\"ROLE_ENDORSEMENT_OFFICERS\"]' WHERE `users`.`id` = 30;
UPDATE `users` SET `roles` = '[\"ROLE_OPERATION\",\"ROLE_ENDORSEMENT_OFFICERS\"]' WHERE `users`.`id` = 416;
UPDATE `users` SET `roles` = '[\"ROLE_OPERATION\",\"ROLE_ACCOUNT_HANDLER\"]' WHERE `users`.`id` = 418;
UPDATE `users` SET `roles` = '[\"ROLE_OPERATION\",\"ROLE_ACCOUNT_HANDLER\"]' WHERE `users`.`id` = 421;
UPDATE `users` SET `roles` = '[\"ROLE_FINANCE_MANAGER\",\"ROLE_FINANCE_ADMIN\",\"ROLE_FINANCE_ENDORSEMENT_SUPERVISOR\"]' WHERE `users`.`id` = 15;
ALTER TABLE `crm_endorsement_comments` ADD `send_to` TINYINT NOT NULL DEFAULT '0' AFTER `created_user`, ADD INDEX (`send_to`);


update crm_endorsement set processed_by=assign_to where id in (select id from crm_endorsement where status in (1,2,4,5,6,9,14) and assign_to !=8 and processed_by is null);

/******************************************** 19/08/2025******************************************************************************/
ALTER TABLE `prorata_setting`  ADD `updated_by` INT(11) NULL DEFAULT NULL  AFTER `created_by`,  ADD   INDEX  (`updated_by`);

ALTER TABLE `prorata_setting` ADD `updated_at` DATETIME NULL DEFAULT NULL AFTER `updated_by`;

ALTER TABLE `prorata_setting` ADD FOREIGN KEY (`updated_by`) REFERENCES `users`(`id`) ON DELETE CASCADE ON UPDATE NO ACTION;
/******************************************** 07/09/2025******************************************************************************/
ALTER TABLE `crm_endorsement` ADD `approved_status` TINYINT NULL DEFAULT NULL AFTER `delete_status`;
/******************************************** 28/09/2025******************************************************************************/
ALTER TABLE `customers` ADD `policy_admin` INT(11) NULL DEFAULT NULL COMMENT 'handling operation requests' AFTER `approved_date`, ADD INDEX (`policy_admin`);
ALTER TABLE `customers` ADD FOREIGN KEY (`policy_admin`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE NO ACTION;
/******************************************** 06/10/2025******************************************************************************/
ALTER TABLE `customers` ADD `customer_category` ENUM('Small','Medium','Large','Key account') NULL DEFAULT NULL AFTER `policy_admin`;
/******************************************** 13/10/2025******************************************************************************/
ALTER TABLE `crm_endorsement` ADD `delete_reason` TEXT NULL DEFAULT NULL COMMENT 'area for delete comment' AFTER `approved_status`;

/*********************************************************************STORE PROCEDURE FOR CALENDAR ENTRY 11/04/2025*****************************/
-- Choose the range you want to pre-fill
CREATE TABLE IF NOT EXISTS calendar (
  d DATE PRIMARY KEY,
  is_business_day TINYINT(1) NOT NULL
);






SET @start_date = '2025-01-01';
SET @end_date   = '2030-12-31';

DROP PROCEDURE IF EXISTS fill_calendar;
DELIMITER $$
CREATE PROCEDURE fill_calendar(IN d1 DATE, IN d2 DATE)
BEGIN
  DECLARE cur DATE;
  SET cur = d1;
  WHILE cur <= d2 DO
    INSERT IGNORE INTO calendar (d, is_business_day)
    VALUES (
      cur,
      CASE
        WHEN DAYOFWEEK(cur) BETWEEN 1 AND 5 THEN 1   -- 1=Sun … 5=Thu
        ELSE 0                                       -- 6=Fri, 7=Sat
      END
    );
    SET cur = DATE_ADD(cur, INTERVAL 1 DAY);
  END WHILE;
END$$
DELIMITER ;

CALL fill_calendar(@start_date, @end_date);

/*********************************************************************STORE PROCEDURE FOR CALENDAR ENTRY  END*****************************/


ALTER TABLE `policy_complaints` ADD FOREIGN KEY (`compliant_type`) REFERENCES `complaint_types`(`id`) ON DELETE SET NULL ON UPDATE NO ACTION;
ALTER TABLE `policy_complaints` ADD FOREIGN KEY (`request_status`) REFERENCES `complaint_status`(`id`) ON DELETE SET NULL ON UPDATE NO ACTION;


ALTER TABLE `users`  ADD `otp` INT(11) NULL AFTER `office_flag`;
ALTER TABLE `users` ADD `otp_expires_at` TIMESTAMP NULL AFTER `otp`;

ALTER TABLE `users` ADD `reset_otp` INT(11) NULL AFTER `otp_expires_at`, ADD `reset_otp_expires_at` TIMESTAMP NULL AFTER `reset_otp`;