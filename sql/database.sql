-- =============================================================================
-- Syeda Atiqa Kanwal — Portfolio CMS
-- MySQL 5.7+ / MariaDB 10.3+ | InnoDB | utf8mb4
-- =============================================================================
-- Import via phpMyAdmin or: mysql -u USER -p < database.sql
--
-- Default admin login after import:
--   Username: admin
--   Password: password   (CHANGE IMMEDIATELY — see setup instructions)
-- =============================================================================

SET NAMES utf8mb4;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

CREATE DATABASE IF NOT EXISTS `syeda_portfolio`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `syeda_portfolio`;

-- -----------------------------------------------------------------------------
-- admins
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `messages`;
DROP TABLE IF EXISTS `testimonials`;
DROP TABLE IF EXISTS `posts`;
DROP TABLE IF EXISTS `services`;
DROP TABLE IF EXISTS `projects`;
DROP TABLE IF EXISTS `settings`;
DROP TABLE IF EXISTS `admins`;

CREATE TABLE `admins` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(64) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_admins_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- password_hash for plaintext: password  (regenerate with sql/generate_admin_hash.php)
INSERT INTO `admins` (`username`, `password_hash`, `created_at`) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW());

-- -----------------------------------------------------------------------------
-- settings (key/value)
-- -----------------------------------------------------------------------------
CREATE TABLE `settings` (
  `skey` VARCHAR(128) NOT NULL,
  `svalue` TEXT NULL,
  PRIMARY KEY (`skey`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `settings` (`skey`, `svalue`) VALUES
('site_title', 'Syeda Atiqa Kanwal | AI Automation & Web Development'),
('hero_subtitle', 'Gold Medalist in Artificial Intelligence'),
('hero_name_line1', 'Syeda Atiqa'),
('hero_name_line2', 'Kanwal'),
('hero_tagline', 'I design intelligent automations and modern web experiences that help teams work smarter and scale faster.'),
('stat_1_value', '5'),
('stat_1_label', 'Years of\nexperience'),
('stat_2_value', '40'),
('stat_2_label', 'Automation &\nweb projects'),
('stat_3_value', '15'),
('stat_3_label', 'Industries\nserved'),
('stat_4_value', '12'),
('stat_4_label', 'AI workflows\ndeployed'),
('about_intro', 'As a Gold Medalist in Artificial Intelligence, I combine research rigor with hands-on engineering to deliver AI automation pipelines and production-ready web applications.'),
('bio_short', 'Syeda Atiqa Kanwal specializes in AI automation, intelligent workflows, and full-stack web development. She helps startups and enterprises turn complex processes into reliable, user-friendly digital products.'),
('bio_long', 'With a Gold Medal in Artificial Intelligence, Syeda focuses on practical AI systems—chatbots, document processing, predictive dashboards, and API integrations—paired with clean, responsive web interfaces. Her work spans Python automation, modern JavaScript front ends, PHP/MySQL backends, and cloud deployment on shared hosting and VPS environments.'),
('contact_email', 'contact@syedaatiqakanwal.com'),
('contact_phone', '+92 300 0000000'),
('contact_location', 'Pakistan'),
('footer_newsletter_text', 'Subscribe for updates on AI automation, web development tips, and new project launches.'),
('footer_contact_blurb', 'Reach out to collaborate on AI automation, intelligent workflows, or custom web development.'),
('social_github', 'https://github.com/'),
('social_linkedin', 'https://linkedin.com/'),
('social_twitter', 'https://twitter.com/'),
('social_whatsapp', 'https://wa.me/'),
('social_behance', 'https://behance.net/'),
('social_facebook', 'https://facebook.com/'),
('social_telegram', 'https://t.me/'),
('education_json', '[{"period":"2018 – 2022","title":"BSc (Hons) Artificial Intelligence","detail":"Gold Medal — focused on machine learning, NLP, and intelligent systems."},{"period":"2022 – 2024","title":"MSc Artificial Intelligence","detail":"Advanced coursework in deep learning, MLOps, and AI product design."}]'),
('experience_json', '[{"period":"2022 – 2024","title":"AI Automation Engineer — TechVentures","detail":"Built RPA-style workflows, LLM integrations, and internal tools reducing manual ops by 60%."},{"period":"2024 – present","title":"Freelance AI & Web Developer","detail":"Delivering automation platforms, dashboards, and portfolio sites for clients worldwide."}]'),
('interests_json', '[{"period":"Ongoing","title":"AI Workflow Design","detail":"n8n, Zapier-style pipelines, custom Python agents, and API orchestration."},{"period":"Ongoing","title":"Web Development","detail":"Responsive sites with PHP, MySQL, Bootstrap, and modern JavaScript."}]'),
('references_json', '[{"period":"Academic","title":"Dr. Ayesha Malik","detail":"Professor of Artificial Intelligence — research supervisor."},{"period":"Professional","title":"Hassan Raza","detail":"CTO, TechVentures — automation & product strategy."}]'),
('portfolio_intro', 'From intelligent document processing to full-stack client portals, here is a selection of AI automation and web development work.');

-- -----------------------------------------------------------------------------
-- projects
-- -----------------------------------------------------------------------------
CREATE TABLE `projects` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(191) DEFAULT NULL,
  `category` VARCHAR(64) NOT NULL COMMENT 'Filter slug: ai-automation, web-development, machine-learning, calligraphy',
  `description` TEXT NULL,
  `full_description` MEDIUMTEXT DEFAULT NULL,
  `problem` TEXT DEFAULT NULL,
  `solution` TEXT DEFAULT NULL,
  `features` TEXT DEFAULT NULL,
  `results` TEXT DEFAULT NULL,
  `tech_stack` VARCHAR(500) DEFAULT NULL,
  `client` VARCHAR(150) DEFAULT NULL,
  `project_role` VARCHAR(150) DEFAULT NULL,
  `duration` VARCHAR(100) DEFAULT NULL,
  `gallery` TEXT DEFAULT NULL,
  `image` VARCHAR(512) NOT NULL DEFAULT '',
  `project_url` VARCHAR(512) NULL DEFAULT NULL,
  `featured` TINYINT(1) NOT NULL DEFAULT 0,
  `is_for_sale` TINYINT(1) NOT NULL DEFAULT 0,
  `price` VARCHAR(50) DEFAULT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_projects_slug` (`slug`),
  KEY `idx_projects_category` (`category`),
  KEY `idx_projects_featured` (`featured`),
  KEY `idx_projects_sort` (`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `projects` (`title`, `category`, `description`, `image`, `project_url`, `featured`, `sort_order`, `created_at`) VALUES
('Customer Support AI Agent', 'ai-automation', 'WhatsApp and web chatbot with RAG over company docs, ticket routing, and human handoff.', 'images/illustration-1.jpg', NULL, 1, 1, '2024-06-01 10:00:00'),
('Invoice Processing Pipeline', 'ai-automation', 'OCR + LLM extraction pipeline that validates invoices and syncs to accounting software.', 'images/illustration-2.jpg', NULL, 1, 2, '2024-07-15 10:00:00'),
('Lead Qualification Workflow', 'ai-automation', 'Automated scoring and CRM updates from form submissions and email threads.', 'images/illustration-3.jpg', NULL, 0, 3, '2024-08-20 10:00:00'),
('Portfolio CMS (PHP + MySQL)', 'web-development', 'Dynamic portfolio with admin panel, content management, and secure uploads.', 'images/illustration-4.jpg', NULL, 1, 4, '2024-09-10 10:00:00'),
('E-Learning Dashboard', 'web-development', 'Student progress tracking, assignments, and responsive Bootstrap UI.', 'images/illustration-5.jpg', NULL, 0, 5, '2024-10-05 10:00:00'),
('Sentiment Analysis API', 'machine-learning', 'REST API for product review sentiment with batch inference and admin metrics.', 'images/portfolio-image-1.jpg', NULL, 1, 6, '2024-11-01 10:00:00'),
('Demand Forecasting Model', 'machine-learning', 'Time-series forecasting for inventory planning with explainable outputs.', 'images/portfolio-image-2.jpg', NULL, 0, 7, '2024-11-20 10:00:00'),
('AI Strategy Workshop', 'calligraphy', 'Half-day workshop for teams adopting automation: use cases, risks, and roadmap.', 'images/portfolio-image-3.jpg', NULL, 0, 8, '2025-01-08 10:00:00'),
('Internal Knowledge Base Bot', 'ai-automation', 'Slack bot answering HR and IT questions from indexed Confluence pages.', 'images/illustration-2.jpg', NULL, 0, 9, '2025-02-14 10:00:00'),
('Clinic Appointment Portal', 'web-development', 'Online booking, reminders, and admin scheduling for a healthcare client.', 'images/illustration-3.jpg', NULL, 0, 10, '2025-03-01 10:00:00'),
('Document Classifier', 'machine-learning', 'Multi-class text classifier for legal document triage with 94% validation accuracy.', 'images/portfolio-image-4.jpg', NULL, 0, 11, '2025-03-22 10:00:00'),
('Automation Audit', 'calligraphy', 'End-to-end review of manual processes with ROI estimates and implementation plan.', 'images/portfolio-image-5.jpg', NULL, 0, 12, '2025-04-10 10:00:00');

-- -----------------------------------------------------------------------------
-- services
-- -----------------------------------------------------------------------------
CREATE TABLE `services` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT NULL,
  `icon` VARCHAR(64) NOT NULL DEFAULT 'monitor' COMMENT 'SVG symbol id: monitor, notes, laptop',
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_services_sort` (`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `services` (`title`, `description`, `icon`, `sort_order`) VALUES
('AI Automation', 'Design and deploy intelligent workflows—chatbots, document AI, and API integrations that eliminate repetitive work.', 'monitor', 1),
('Web Development', 'Build fast, secure, responsive websites and web apps with PHP, MySQL, Bootstrap, and modern front-end practices.', 'laptop', 2),
('Machine Learning Solutions', 'From prototypes to production: classification, forecasting, and NLP tailored to your business data.', 'notes', 3);

-- -----------------------------------------------------------------------------
-- posts (blog)
-- -----------------------------------------------------------------------------
CREATE TABLE `posts` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(191) NOT NULL,
  `category` VARCHAR(128) NOT NULL DEFAULT 'AI',
  `excerpt` TEXT NULL,
  `content` LONGTEXT NULL,
  `image` VARCHAR(512) NOT NULL DEFAULT '',
  `published` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_posts_slug` (`slug`),
  KEY `idx_posts_published` (`published`),
  KEY `idx_posts_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `posts` (`title`, `slug`, `category`, `excerpt`, `content`, `image`, `published`, `created_at`) VALUES
(
  '5 Ways AI Automation Saves Small Teams 10+ Hours a Week',
  '5-ways-ai-automation-saves-time',
  'AI Automation',
  'Practical automation patterns any team can adopt without a massive budget.',
  '<p>Small teams often drown in repetitive tasks: data entry, email triage, report generation. AI automation—when scoped correctly—can return hours every week.</p><p>Start with one painful workflow, map inputs and outputs, then add a human review step before full autonomy. Tools like webhooks, Python scripts, and no-code connectors make iteration fast.</p>',
  'images/post-thumb-1.jpg',
  1,
  '2024-11-12 09:00:00'
),
(
  'Building a Secure PHP + MySQL Admin Panel',
  'building-secure-php-mysql-admin-panel',
  'Web Development',
  'Lessons from turning a static HTML template into a dynamic, manageable site.',
  '<p>Moving from static HTML to PHP requires disciplined structure: PDO prepared statements, password hashing, CSRF tokens, and upload validation.</p><p>Keep the public design unchanged while the database drives content. Separate includes for config, database access, and helpers keeps the codebase maintainable on shared hosting.</p>',
  'images/post-thumb-2.jpg',
  1,
  '2024-12-01 09:00:00'
),
(
  'RAG Chatbots: What Works in Production',
  'rag-chatbots-production-tips',
  'Machine Learning',
  'Retrieval-augmented generation is powerful when your knowledge base is clean and scoped.',
  '<p>Production RAG systems need chunking strategy, metadata filters, and evaluation sets. Monitor hallucination rates and provide citations to build user trust.</p><p>Combine semantic search with keyword fallback for domain-specific vocabulary.</p>',
  'images/post-thumb-3.jpg',
  1,
  '2025-01-18 09:00:00'
),
(
  'From Gold Medal Research to Client Projects',
  'gold-medal-research-to-client-projects',
  'Career',
  'How academic excellence translates into real-world AI and web deliverables.',
  '<p>Research teaches rigor: hypothesis, experiment, measure. Client work adds constraints—deadlines, hosting limits, and stakeholder communication.</p><p>The best projects bridge both: solid evaluation metrics and a polished user experience.</p>',
  'images/post-thumb-4.jpg',
  1,
  '2025-02-28 09:00:00'
);

-- -----------------------------------------------------------------------------
-- testimonials
-- -----------------------------------------------------------------------------
CREATE TABLE `testimonials` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `author` VARCHAR(128) NOT NULL,
  `role` VARCHAR(255) NULL DEFAULT NULL,
  `quote` TEXT NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_testimonials_sort` (`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `testimonials` (`author`, `role`, `quote`, `sort_order`) VALUES
('Sarah M.', 'Operations Manager, Retail', 'Syeda automated our weekly reporting and invoice checks. We cut manual work by more than half within the first month.', 1),
('Omar K.', 'Founder, SaaS Startup', 'The AI support bot she built understands our docs and escalates cleanly to humans. Our response time dropped dramatically.', 2),
('Dr. Fatima N.', 'Director, Training Institute', 'Our new student portal is fast, mobile-friendly, and easy for staff to update. Exactly what we needed.', 3),
('James L.', 'Product Lead, FinTech', 'Clear communication, strong engineering, and thoughtful ML evaluation. A rare combination.', 4),
('Amina R.', 'Clinic Administrator', 'Appointment booking went from phone-only to online in weeks. Patients love it.', 5);

-- -----------------------------------------------------------------------------
-- messages (contact form inbox)
-- -----------------------------------------------------------------------------
CREATE TABLE `messages` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(128) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `body` TEXT NOT NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_messages_read` (`is_read`),
  KEY `idx_messages_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `messages` (`name`, `email`, `body`, `is_read`, `created_at`) VALUES
('Demo User', 'demo@example.com', 'Sample message — replace with real contact form submissions once the site is live.', 1, '2025-01-01 12:00:00');

SET foreign_key_checks = 1;
