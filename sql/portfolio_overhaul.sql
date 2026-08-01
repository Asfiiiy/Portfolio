-- =============================================================================
-- Portfolio overhaul migration — AI Engineer positioning
-- Safe to re-run (UPSERT / replace patterns)
-- =============================================================================

USE `syeda_portfolio`;

-- A) Settings
INSERT INTO `settings` (`skey`, `svalue`) VALUES
('site_name', 'Atiqa.'),
('site_tagline', 'AI Engineer & Full-Stack Developer'),
('site_title', 'Atiqa. | AI Engineer & Full-Stack Developer'),
('hero_headline', 'AI Engineer. Problem Solver. Builder.'),
('hero_subheadline', 'I design and ship intelligent systems — RAG pipelines, LLM-powered apps, automation workflows, and full-stack platforms — from prototype to production.'),
('hero_subtitle', 'AI Engineer & Full-Stack Developer'),
('hero_tagline', 'I design and ship intelligent systems — RAG pipelines, LLM-powered apps, automation workflows, and full-stack platforms — from prototype to production.'),
('hero_intro', 'I design and ship intelligent systems — RAG pipelines, LLM-powered apps, automation workflows, and full-stack platforms — from prototype to production.'),
('about_bio', 'I''m Atiqa — an AI Engineer and Full-Stack Developer with a Gold Medal in Artificial Intelligence. I build systems that are actually useful: RAG pipelines that answer questions from your own documents, automation workflows that eliminate hours of manual work, and full-stack platforms that scale in production.\n\nI work closely with ZevIQ AI, a UK-based AI development and automation agency, leading end-to-end delivery across ML engineering, web platforms, DevOps, and intelligent automation.'),
('about_intro', 'I''m Atiqa — an AI Engineer and Full-Stack Developer with a Gold Medal in Artificial Intelligence.'),
('contact_blurb', 'Have an AI project, automation challenge, or a platform to build? Let''s talk.'),
('footer_contact_blurb', 'Have an AI project, automation challenge, or a platform to build? Let''s talk.'),
('footer_newsletter_text', 'AI Engineer & Full-Stack Developer · ZevIQ AI'),
('portfolio_intro', 'Real projects. Real problems solved.'),
('social_linkedin', '#'),
('social_github', '#'),
('social_email', 'hello@zeviqai.co.uk'),
('contact_email', 'hello@zeviqai.co.uk')
ON DUPLICATE KEY UPDATE `svalue` = VALUES(`svalue`);

-- B) Services (replace all)
DELETE FROM `services`;
INSERT INTO `services` (`title`, `description`, `icon`, `sort_order`) VALUES
('AI Chatbots & LLM Apps', 'Custom GPT-powered chatbots, document Q&A tools, and LLM-integrated apps built with OpenAI, Claude, or open-source models via Ollama.', 'robot', 1),
('RAG Pipelines & Knowledge Systems', 'Retrieval-Augmented Generation systems using ChromaDB or FAISS that let your AI answer accurately from your own documents and databases.', 'database', 2),
('Intelligent Automation (n8n)', 'End-to-end workflow automation using n8n — connecting CRMs, APIs, email, Moodle, Google Workspace, and internal tools without repetitive code.', 'workflow', 3),
('Full-Stack Web Platforms', 'Production-ready platforms built with React/Next.js + Node.js/FastAPI + MySQL/PostgreSQL, deployed on VPS with Nginx, PM2, and Cloudflare.', 'layers', 4),
('ML & Data Engineering', 'Classification models, fuzzy matching pipelines, employee performance scoring, and data preprocessing for real business use cases.', 'chart', 5),
('Technical SEO & AI Content', 'Bot SSR middleware, dynamic sitemaps, schema markup (JSON-LD), Semrush-driven keyword research, and AI-assisted content workflows.', 'search', 6);

-- C) Projects — pin IDs 13–18 (no FKs reference projects; stable across re-runs)
DELETE FROM `projects`;
INSERT INTO `projects` (
  `id`, `title`, `slug`, `category`, `description`, `tech_stack`, `image`,
  `project_url`, `featured`, `is_for_sale`, `price`, `sort_order`, `created_at`,
  `client`, `project_role`
) VALUES
(
  13,
  'Zeviq RAG Application',
  'zeviq-rag-application',
  'ai-rag',
  'Built a RAG app for ZevIQ AI — users query internal documents via natural language. FastAPI backend, ChromaDB vector store, HuggingFace embeddings, Ollama local LLM.',
  'FastAPI · ChromaDB · HuggingFace · Ollama · Python · React',
  '',
  NULL, 1, 0, NULL, 1, NOW(),
  'ZevIQ AI', 'AI Engineer'
),
(
  14,
  'CarePulse Business Platform',
  'carepulse-business-platform',
  'full-stack-saas',
  'Complete business management platform for a UK care org — client management, staff scheduling, compliance tracking, internal messaging. VPS-deployed with Nginx + PM2 + Cloudflare.',
  'React · Node.js · MySQL · Socket.io · Nginx · PM2 · Cloudflare',
  '',
  NULL, 1, 0, NULL, 2, NOW(),
  NULL, 'Full-Stack Developer'
),
(
  15,
  'Inspire LMS',
  'inspire-lms',
  'edtech',
  'Custom LMS for Inspire London College — Moodle integration, branded frontend, automated student onboarding via n8n, VPS migration from shared hosting to Ubuntu server.',
  'Moodle · n8n · PHP · MySQL · React · VPS · Nginx',
  '',
  NULL, 1, 0, NULL, 3, NOW(),
  'Inspire London College', 'Full-Stack Developer'
),
(
  16,
  'n8n Automation Suite',
  'n8n-automation-suite',
  'automation',
  'Suite of n8n workflows automating student registration, course enrolment, WhatsApp notifications, Google Sheets sync, and email triggers for UK education clients. 80%+ manual work reduced.',
  'n8n · Google Workspace · WhatsApp Business API · Moodle REST · MySQL',
  '',
  NULL, 1, 0, NULL, 4, NOW(),
  'Lets Care All / UKPDA', 'Automation Engineer'
),
(
  17,
  'Employee Performance ML Pipeline',
  'employee-performance-ml-pipeline',
  'machine-learning',
  'End-to-end ML pipeline for HR data — fuzzy name deduplication, feature engineering, scikit-learn classification, exportable performance reports via FastAPI.',
  'Python · scikit-learn · pandas · fuzzy matching · FastAPI',
  '',
  NULL, 1, 0, NULL, 5, NOW(),
  NULL, 'ML Engineer'
),
(
  18,
  'DigiToolVault',
  'digitoolvault',
  'seo-web-product',
  'Built and scaled a free online tools platform from zero to organic traffic using technical SEO, bot SSR middleware, dynamic sitemaps, schema markup, and Semrush-driven content strategy.',
  'React · Node.js · Cloudflare · Semrush · JSON-LD · SSR Middleware',
  '',
  NULL, 1, 0, NULL, 6, NOW(),
  NULL, 'Full-Stack / SEO'
);

ALTER TABLE `projects` AUTO_INCREMENT = 19;
