-- Add For Sale fields to projects
-- Import in phpMyAdmin: select syeda_portfolio → Import → projects_sale.sql

USE `syeda_portfolio`;

ALTER TABLE `projects` ADD COLUMN `is_for_sale` TINYINT(1) NOT NULL DEFAULT 0;
ALTER TABLE `projects` ADD COLUMN `price` VARCHAR(50) DEFAULT NULL;
