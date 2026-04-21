ALTER TABLE `crm_main_table` ADD `loss_ratio_collect_from_insurer_flag` ENUM('Yes','No') NOT NULL DEFAULT 'No' AFTER `date_of_technical_approach`, ADD `employee_collect_from_insurer_flag` ENUM('Yes','No') NOT NULL DEFAULT 'No' AFTER `loss_ratio_collect_from_insurer_flag`;

/****************************************************************************************** Salesperson target setting related *****************************************/
-- phpMyAdmin SQL Dump
-- version 5.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 31, 2023 at 09:56 AM
-- Server version: 10.4.11-MariaDB
-- PHP Version: 7.2.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dibportal`
--

-- --------------------------------------------------------

--
-- Table structure for table `dib_salesperson_targets`
--

CREATE TABLE `dib_salesperson_targets` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `lob_type` int(11) NOT NULL DEFAULT 1,
  `premium_target` float(10,3) NOT NULL DEFAULT 0.000,
  `commission_target` float(10,3) NOT NULL DEFAULT 0.000,
  `bor_target` int(11) NOT NULL DEFAULT 0,
  `target_month` int(11) NOT NULL DEFAULT 1,
  `target_year` int(11) NOT NULL DEFAULT 0,
  `created_by` int(11) DEFAULT NULL,
  `modified_by` int(11) NOT NULL,
  `created_date` datetime NOT NULL DEFAULT current_timestamp(),
  `modified_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `dib_salesperson_targets`
--
ALTER TABLE `dib_salesperson_targets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `dib_salesperson_targets`
--
ALTER TABLE `dib_salesperson_targets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `dib_salesperson_targets`
--
ALTER TABLE `dib_salesperson_targets`
  ADD CONSTRAINT `dib_salesperson_targets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;



INSERT INTO `dib_salesperson_targets` (`id`, `user_id`, `lob_type`, `premium_target`, `commission_target`, `bor_target`, `target_month`, `target_year`, `created_by`, `modified_by`, `created_date`, `modified_date`) VALUES 
(NULL, '154', '1', '500000', '25000', '15', '1', '2023', '1', '1', current_timestamp(), current_timestamp()), 
(NULL, '154', '2', '500000', '25000', '10', '1', '2023', '1', '1', current_timestamp(), current_timestamp()),
(NULL, '154', '3', '500000', '25000', '5', '1', '2023', '1', '1', current_timestamp(), current_timestamp()),
(NULL, '154', '4', '500000', '25000', '2', '1', '2023', '1', '1', current_timestamp(), current_timestamp()),
(NULL, '154', '1', '500000', '25000', '2', '2', '2023', '1', '1', current_timestamp(), current_timestamp()),
(NULL, '154', '2', '500000', '25000', '5', '2', '2023', '1', '1', current_timestamp(), current_timestamp()),
(NULL, '154', '3', '500000', '25000', '2', '2', '2023', '1', '1', current_timestamp(), current_timestamp()),
(NULL, '154', '4', '500000', '25000', '5', '2', '2023', '1', '1', current_timestamp(), current_timestamp()),
(NULL, '154', '1', '500000', '25000', '2', '3', '2023', '1', '1', current_timestamp(), current_timestamp()),
(NULL, '154', '2', '500000', '25000', '5', '3', '2023', '1', '1', current_timestamp(), current_timestamp()),
(NULL, '154', '3', '500000', '25000', '2', '3', '2023', '1', '1', current_timestamp(), current_timestamp()),
(NULL, '154', '4', '500000', '25000', '2', '3', '2023', '1', '1', current_timestamp(), current_timestamp());


/**************************************  UPDATE TARGET *********************************************************************************************/
UPDATE `dib_salesperson_targets` SET `premium_target`=16667 WHERE `lob_type`=4 and user_id NOT IN(66,85,99,154)
UPDATE `dib_salesperson_targets` SET `premium_target`=29166 WHERE `lob_type`=4 and user_id IN(85,99)
UPDATE `dib_salesperson_targets` SET `premium_target`=41666 WHERE `lob_type`=4 and user_id IN(66,156)

-- phpMyAdmin SQL Dump
-- version 5.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 28, 2023 at 07:33 AM
-- Server version: 10.4.11-MariaDB
-- PHP Version: 7.2.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dibportal`
--

-- --------------------------------------------------------

--
-- Table structure for table `crm_request_sla`
--

CREATE TABLE `crm_request_sla` (
  `id` int(11) NOT NULL,
  `crm_req_id` int(11) NOT NULL,
  `status` tinyint(5) NOT NULL DEFAULT 1,
  `entry_type` tinyint(4) NOT NULL DEFAULT 1 COMMENT '1-entry, 2-Exit',
  `entry_time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `crm_request_sla`
--
ALTER TABLE `crm_request_sla`
  ADD PRIMARY KEY (`id`),
  ADD KEY `crm_req_id` (`crm_req_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `crm_request_sla`
--
ALTER TABLE `crm_request_sla`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

CREATE TRIGGER `crm_sla_table_entry_upda` AFTER UPDATE ON `crm_main_table`
 FOR EACH ROW BEGIN
                                        if(new.status != old.status) then
					INSERT INTO crm_request_sla (crm_req_id, status, entry_type, entry_time)
					VALUES(new.id,new.status, 1, new.updated_date);
                                        INSERT INTO crm_request_sla (crm_req_id, status, entry_type, entry_time)
					VALUES(new.id,old.status, 2, new.updated_date);
                                        end if;
                                        
					END


/*********************************** NEW TRIGGER FOR ENDORSEMENT UPDATION ***********************************************************/

CREATE DEFINER=`root`@`localhost` TRIGGER `policy_endorsement_amount_upd` AFTER UPDATE ON `policy_endorsement` FOR EACH ROW BEGIN
 declare gross_amount,endorsement_sum,new_endorsement_amount DECIMAL(20,4); 

 Select gross_amount INTO gross_amount from policies where id=new.policy_id;
                                        if(new.endorsement_status = 2) then

					SELECT SUM(amount) INTO endorsement_sum 
					FROM `policy_endorsement` 
					WHERE (endorsement_status =2 AND policy_id = new.policy_id);
					
					set new_endorsement_amount = gross_amount +endorsement_sum;
		 UPDATE  policies set
				    endorsement_amount= new_endorsement_amount 
				                       
                    where id = new.policy_id;

                                        end if;
                                        
					END



/********************************************************************/

CREATE DEFINER=`root`@`localhost` TRIGGER `policy_endorsement_after_del` AFTER DELETE ON `policy_endorsement` FOR EACH ROW BEGIN
 declare gross_amount,endorsement_sum,new_endorsement_amount DECIMAL(20,4); 

 Select gross_amount INTO gross_amount from policies where id=old.policy_id;
                                        
					SELECT SUM(amount) INTO endorsement_sum 
					FROM `policy_endorsement` 
					WHERE (endorsement_status =2 AND policy_id = old.policy_id);
					
				set new_endorsement_amount = gross_amount+endorsement_sum;
		 UPDATE  policies set
				   endorsement_amount= new_endorsement_amount 
				                       
                    where id = old.policy_id;

                                  
                                        
					END

/*******         CITIES ADDED                       *******************************************/
INSERT INTO `dib_cities` (`province`,`region`,`city`)
 VALUES ('Western','Mecca','Jeddah'),
('Western','Mecca','Mecca'),
('Western','Mecca','Ta`if'),
('Western','Mecca','Qunfudhah'),
('Western','Mecca','Laith'),
('Western','Mecca','Jumum'),
('Western','Mecca','Rabigh'),
('Western','Mecca','Khulays'),
('Western','Mecca','Ranyah'),
('Western','Mecca','Turbah'),
('Western','Mecca','Khurmah'),
('Western','Mecca','Kamil'),
('Central','Riyadh','Riyadh'),
('Central','Riyadh','Layla'),
('Central','Riyadh','Afif'),
('Central','Riyadh','Al-Duwadmi'),
('Central','Riyadh','Al-Ghat'),
('Central','Riyadh','Al-Gway`iyyah'),
('Central','Riyadh','Al-Hareeg'),
('Central','Riyadh','Al Kharj'),
('Central','Riyadh','Al Majma`ah'),
('Central','Riyadh','Al-Muzahmiyyah'),
('Central','Riyadh','Al-Sulayyil'),
('Central','Riyadh','Dhruma'),
('Central','Riyadh','Dir`iyyah'),
('Central','Riyadh','Hotat Bani Tamim'),
('Central','Riyadh','Huraymila'),
('Central','Riyadh','Rimah'),
('Central','Riyadh','Shagra'),
('Central','Riyadh','Thadig'),
('Central','Riyadh','Wadi ad-Dawasir'),
('Central','Riyadh','Markaz of Marat'),
('Central','Riyadh','Yabrin'),
('Central','Riyadh','Zulfy City'),
('Eastern','Eastern','Ahsa'),
('Eastern','Eastern','Hofuf'),
('Eastern','Eastern','Dammam'),
('Eastern','Eastern','Khobar'),
('Eastern','Eastern','Qatif'),
('Eastern','Eastern','Hafar al-Batin'),
('Eastern','Eastern','Jubail'),
('Eastern','Eastern','Khafji'),
('Eastern','Eastern','Ra`s Tanura'),
('Eastern','Eastern','Rahimah'),
('Eastern','Eastern','Abqaiq'),
('Eastern','Eastern','Nariyah'),
('Eastern','Eastern','Qaryat al-Ulya'),
('Southern','Asir','Abha'),
('Southern','Asir','Muhayil'),
('Southern','Asir','An-Namas'),
('Southern','Asir','Billasmar'),
('Southern','Asir','Billahmar'),
('Southern','Asir','Balqarn'),
('Southern','Asir','Bareq'),
('Southern','Asir','Bishah'),
('Southern','Asir','Khamis Mushayt'),
('Southern','Asir','Rijal Alma'),
('Southern','Asir','Zahran Al-Janub'),
('Southern','Asir','Tathlith'),
('Southern','Asir','Sarat Abidah'),
('Southern','Asir','Ahad Rifaydah'),
('Southern','Asir','Al-Majardah'),
('Southern','Asir','Al-Harajah'),
('Southern','Jazan','Abu Arish'),
('Southern','Jazan','Alddair'),
('Southern','Jazan','Alddarb'),
('Southern','Jazan','Ahad Almasarihah'),
('Southern','Jazan','Alaridah'),
('Southern','Jazan','Alaydabi'),
('Southern','Jazan','Alharth'),
('Southern','Jazan','Alraith'),
('Southern','Jazan','Baish'),
('Southern','Jazan','Damad'),
('Southern','Jazan','Farasan'),
('Southern','Jazan','Jazan'),
('Southern','Jazan','Sabya'),
('Southern','Jazan','Samtah'),
('Western','Medina','Medina'),
('Western','Medina','Al Hunakiyah'),
('Western','Medina','Mahd Al Thahab'),
('Western','Medina','Al-Ula'),
('Western','Medina','Badr'),
('Western','Medina','Yanbu Al Bahar'),
('Western','Medina','Khaybar'),
('Central','Al-Qassim','Buraydah'),
('Central','Al-Qassim','Unaizah'),
('Central','Al-Qassim','Ar Rass'),
('Central','Al-Qassim','Al Mithnab'),
('Central','Al-Qassim','Al Bukayriyah'),
('Central','Al-Qassim','Al Badayea'),
('Central','Al-Qassim','Al-`Asyāḥ'),
('Central','Al-Qassim','Al Nabhaniyah'),
('Central','Al-Qassim','Uyun AlJiwa'),
('Central','Al-Qassim','Riyadh Al Khabra'),
('Central','Al-Qassim','Al Shimasiyah'),
('Northern','Tabuk','Tabuk'),
('Northern','Tabuk','Tayma'),
('Northern','Tabuk','Duba'),
('Northern','Tabuk','Al Wajh'),
('Northern','Tabuk','Haql'),
('Northern','Tabuk','Umluj'),
('Northern','Tabuk','Al-Bad'),
('Northern','Tabuk','Neom'),
('Northern','Tabuk','Amaala'),
('Northern','Ha`il','Ha`il'),
('Northern','Ha`il','Baq`aa'),
('Northern','Ha`il','Ghazalah'),
('Northern','Ha`il','Shanan'),
('Northern','Ha`il','Sumairah'),
('Northern','Ha`il','Mawqaq'),
('Northern','Ha`il','Shamli'),
('Northern','Ha`il','Sulaimi'),
('Northern','Ha`il','Ha`it'),
('Southern','Najran','Al Khirkhir'),
('Southern','Najran','Badr Al Janub'),
('Southern','Najran','Hubuna'),
('Southern','Najran','Khubash'),
('Southern','Najran','Najran'),
('Southern','Najran','Sharurah'),
('Southern','Najran','Thar'),
('Southern','Najran','Yadamah'),
('Southern','Najran','Al-Wadiah'),
('Northern','Al-Jawf','Sakaka'),
('Northern','Al-Jawf','Swayer'),
('Northern','Al-Jawf','KHowaa'),
('Northern','Al-Jawf','Al-Fayyad'),
('Northern','Al-Jawf','Athefa'),
('Northern','Al-Jawf','Morair'),
('Northern','Al-Jawf','Talaa Amar'),
('Northern','Al-Jawf','Zalom'),
('Northern','Al-Jawf','Um Athen'),
('Northern','Al-Jawf','Al-showehatiah'),
('Northern','Al-Jawf','Al-rafaeah'),
('Northern','Al-Jawf','Hodab'),
('Northern','Al-Jawf','Moq’era'),
('Northern','Al-Jawf','Hurrah'),
('Northern','Al-Jawf','Gader Al-khail'),
('Northern','Al-Jawf','Qurayyat'),
('Northern','Al-Jawf','Haditha port'),
('Northern','Al-Jawf','Al-essayuiah'),
('Northern','Al-Jawf','Ein Al-Hawas'),
('Northern','Al-Jawf','Al nasfaah'),
('Northern','Al-Jawf','Al-hamad'),
('Northern','Al-Jawf','Al-wadi'),
('Northern','Al-Jawf','Qulib Khodoor'),
('Northern','Al-Jawf','Duma al-Jandal'),
('Northern','Al-Jawf','Radeefah Al-Jamajm'),
('Northern','Al-Jawf','Abu-Ajram'),
('Northern','Al-Jawf','Al-Adhara'),
('Northern','Al-Jawf','Asfan'),
('Northern','Al-Jawf','Tabarjal'),
('Northern','Al-Jawf','Al-shagig'),
('Northern','Al-Jawf','Al-radeefah'),
('Northern','Al-Jawf','Nabk Abu-qasir'),
('Southern','Al-Bahah','Al Bahah'),
('Southern','Al-Bahah','Baljurashi'),
('Southern','Al-Bahah','Al-Mandaq'),
('Southern','Al-Bahah','Al-Mikhwah'),
('Southern','Al-Bahah','Al-Aqeeq'),
('Northern','Northern Borders','Arar'),
('Northern','Northern Borders','Rafha'),
('Northern','Northern Borders','Turayf'),
('Northern','Northern Borders','Al Uwayqilah');


ALTER TABLE `customers` ADD `city_id` INT(11) NULL DEFAULT '13' AFTER `sort_order`, ADD INDEX (`city_id`);
ALTER TABLE `customers` ADD FOREIGN KEY (`city_id`) REFERENCES `dib_cities`(`id`) ON DELETE CASCADE ON UPDATE NO ACTION;

/********************************* TECHNICAL DASHBOARD RELATED ***********************************************************/

ALTER TABLE `crm_request_sla` CHANGE `status` `new_status` TINYINT(5) NOT NULL DEFAULT '1';
ALTER TABLE `crm_request_sla` CHANGE `entry_type` `old_status` TINYINT(4) NOT NULL DEFAULT '1';
DROP TRIGGER IF EXISTS `crm_sla_table_entry_upda`;CREATE DEFINER=`root`@`localhost` TRIGGER `crm_sla_table_entry_upda` AFTER UPDATE ON `crm_main_table` FOR EACH ROW BEGIN if(new.status != old.status) then INSERT INTO crm_request_sla (crm_req_id, new_status, old_status, entry_time) VALUES(new.id,new.status, old.status, now()); end if; END

/********************************* QUOTE SELECTION  RELATED ***********************************************************/
ALTER TABLE `quote` ADD `selection_flag` TINYINT NOT NULL DEFAULT '0' AFTER `display_flag`;

/********************************* DATABASE BACKUP  RELATED ***********************************************************/
CREATE TABLE `db_backup_details` (
  `id` int(11) NOT NULL,
  `created_date` datetime NOT NULL DEFAULT current_timestamp(),
  `file_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `db_backup_details`
--
ALTER TABLE `db_backup_details`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `db_backup_details`
--
ALTER TABLE `db_backup_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `db_backup_details` ADD `status` TINYINT NOT NULL DEFAULT '1' AFTER `file_name`;