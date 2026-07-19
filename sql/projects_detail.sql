-- Project detail fields (slug, story, gallery, metadata)
-- Import in phpMyAdmin: select syeda_portfolio → Import → projects_detail.sql

USE `syeda_portfolio`;

ALTER TABLE `projects` ADD COLUMN `slug` VARCHAR(191) DEFAULT NULL;
ALTER TABLE `projects` ADD COLUMN `full_description` MEDIUMTEXT DEFAULT NULL;
ALTER TABLE `projects` ADD COLUMN `problem` TEXT DEFAULT NULL;
ALTER TABLE `projects` ADD COLUMN `solution` TEXT DEFAULT NULL;
ALTER TABLE `projects` ADD COLUMN `features` TEXT DEFAULT NULL;
ALTER TABLE `projects` ADD COLUMN `results` TEXT DEFAULT NULL;
ALTER TABLE `projects` ADD COLUMN `tech_stack` VARCHAR(500) DEFAULT NULL;
ALTER TABLE `projects` ADD COLUMN `client` VARCHAR(150) DEFAULT NULL;
ALTER TABLE `projects` ADD COLUMN `project_role` VARCHAR(150) DEFAULT NULL;
ALTER TABLE `projects` ADD COLUMN `duration` VARCHAR(100) DEFAULT NULL;
ALTER TABLE `projects` ADD COLUMN `gallery` TEXT DEFAULT NULL;

ALTER TABLE `projects` ADD UNIQUE KEY `uk_projects_slug` (`slug`);
