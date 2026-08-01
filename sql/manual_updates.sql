-- =============================================================================
-- manual_updates.sql — safe one-off SQL snippets
-- Run individually in phpMyAdmin or CLI. Never auto-executed.
-- DB: syeda_portfolio
-- =============================================================================

-- ① Update LinkedIn URL (paste real URL and run)
UPDATE settings SET svalue = 'https://linkedin.com/in/YOUR_HANDLE' WHERE skey = 'social_linkedin';

-- ② Update GitHub URL
UPDATE settings SET svalue = 'https://github.com/YOUR_HANDLE' WHERE skey = 'social_github';

-- ③ Update email
UPDATE settings SET svalue = 'your@email.com' WHERE skey = 'social_email';
UPDATE settings SET svalue = 'your@email.com' WHERE skey = 'contact_email';

-- ④ Add real project image (replace ID and filename)
-- Create folder images/projects/ on the server, then upload files and run:
UPDATE projects SET image = 'images/projects/zeviq-rag.jpg' WHERE id = 13;
UPDATE projects SET image = 'images/projects/carepulse.jpg' WHERE id = 14;
UPDATE projects SET image = 'images/projects/inspire-lms.jpg' WHERE id = 15;
UPDATE projects SET image = 'images/projects/n8n-suite.jpg' WHERE id = 16;
UPDATE projects SET image = 'images/projects/ml-pipeline.jpg' WHERE id = 17;
UPDATE projects SET image = 'images/projects/digitoolvault.jpg' WHERE id = 18;

-- ⑤ Add case study detail fields for a project (example for project 13)
UPDATE projects SET
  problem   = 'Internal documents were scattered and unsearchable.',
  solution  = 'Built a RAG pipeline with ChromaDB + HuggingFace + Ollama for local inference.',
  results   = 'Query response time under 2s; zero API cost using local LLM.',
  features  = 'Document ingestion · Semantic search · Natural language Q&A · FastAPI REST'
WHERE id = 13;

-- ⑥ Add Instagram / Facebook / Gmail social settings
INSERT INTO settings (skey, svalue) VALUES ('social_instagram', '#')
ON DUPLICATE KEY UPDATE svalue = VALUES(svalue);

INSERT INTO settings (skey, svalue) VALUES ('social_facebook', '#')
ON DUPLICATE KEY UPDATE svalue = VALUES(svalue);

INSERT INTO settings (skey, svalue) VALUES ('social_gmail', 'mailto:hello@zeviqai.co.uk')
ON DUPLICATE KEY UPDATE svalue = VALUES(svalue);
