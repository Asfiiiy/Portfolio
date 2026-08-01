-- =============================================================================
-- Courses & E-books + student enrollments
-- DB: syeda_portfolio
-- Safe to re-run (CREATE IF NOT EXISTS + seed via INSERT IGNORE)
-- =============================================================================

USE `syeda_portfolio`;

CREATE TABLE IF NOT EXISTS `learning_items` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(191) NOT NULL,
  `item_type` ENUM('course', 'ebook') NOT NULL DEFAULT 'course',
  `description` TEXT NULL,
  `level` VARCHAR(64) NOT NULL DEFAULT 'Beginner',
  `duration` VARCHAR(64) DEFAULT NULL,
  `price_label` VARCHAR(64) NOT NULL DEFAULT 'Free',
  `access_url` VARCHAR(512) DEFAULT NULL,
  `cover_image` VARCHAR(512) NOT NULL DEFAULT '',
  `published` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_learning_slug` (`slug`),
  KEY `idx_learning_type` (`item_type`),
  KEY `idx_learning_published` (`published`),
  KEY `idx_learning_sort` (`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `enrollments` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `learning_item_id` INT UNSIGNED NOT NULL,
  `name` VARCHAR(128) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `message` TEXT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_enroll_item` (`learning_item_id`),
  KEY `idx_enroll_email` (`email`),
  KEY `idx_enroll_created` (`created_at`),
  CONSTRAINT `fk_enroll_item`
    FOREIGN KEY (`learning_item_id`) REFERENCES `learning_items` (`id`)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `learning_items`
  (`id`, `title`, `slug`, `item_type`, `description`, `level`, `duration`, `price_label`, `access_url`, `cover_image`, `published`, `sort_order`)
VALUES
(1, 'RAG Pipelines from Scratch', 'rag-pipelines-from-scratch', 'course',
 'Build production RAG systems with ChromaDB/FAISS, embeddings, and local or cloud LLMs. Includes labs and deployment notes.',
 'Intermediate', '6 weeks', 'Free', '#', '', 1, 1),
(2, 'LLM Apps with FastAPI & React', 'llm-apps-fastapi-react', 'course',
 'Design and ship chat UIs, tool-calling backends, and secure API wrappers for OpenAI, Claude, and Ollama.',
 'Intermediate', '5 weeks', 'Free', '#', '', 1, 2),
(3, 'n8n Automation for Education & Care', 'n8n-automation-education-care', 'course',
 'Automate onboarding, WhatsApp alerts, Sheets sync, and Moodle workflows used in real UK client projects.',
 'Beginner', '4 weeks', 'Free', '#', '', 1, 3),
(4, 'AI Engineer Career Playbook', 'ai-engineer-career-playbook', 'ebook',
 'A practical guide to skills, portfolio projects, and interview prep for AI engineering and solutions roles.',
 'All levels', '48 pages', 'Free', '#', '', 1, 4),
(5, 'Prompt Engineering Handbook', 'prompt-engineering-handbook', 'ebook',
 'Patterns for reliable prompts, evaluation checklists, and RAG-friendly query design.',
 'Beginner', '36 pages', 'Free', '#', '', 1, 5),
(6, 'Deploying AI on VPS (Nginx + PM2)', 'deploying-ai-on-vps', 'ebook',
 'Checklist-style ebook for shipping FastAPI/Node AI apps behind Nginx, PM2, and Cloudflare.',
 'Intermediate', '28 pages', 'Free', '#', '', 1, 6);
