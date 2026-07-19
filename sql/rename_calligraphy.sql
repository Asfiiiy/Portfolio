-- Rename Consulting category to Calligraphy (slug stored in projects.category)
-- Import in phpMyAdmin: select syeda_portfolio → Import → rename_calligraphy.sql

USE `syeda_portfolio`;

UPDATE `projects` SET `category` = 'calligraphy' WHERE `category` = 'consulting';
