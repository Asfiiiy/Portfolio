-- =============================================================================
-- Replace testimonials with final client quotes
-- Import in phpMyAdmin: select database syeda_portfolio → Import → testimonials_update.sql
-- Or add/edit the same entries manually under Admin → Testimonials
-- =============================================================================

USE `syeda_portfolio`;

DELETE FROM `testimonials`;

INSERT INTO `testimonials` (`author`, `role`, `quote`, `sort_order`) VALUES
('Sarah M.', 'Operations Manager, Retail', 'Syeda automated our weekly reporting and invoice checks. We cut manual work by more than half within the first month.', 1),
('Omar K.', 'Founder, SaaS Startup', 'The AI support bot she built understands our docs and escalates cleanly to humans. Our response time dropped dramatically.', 2),
('Dr. Fatima N.', 'Director, Training Institute', 'Our new student portal is fast, mobile-friendly, and easy for staff to update. Exactly what we needed.', 3),
('James L.', 'Product Lead, FinTech', 'Clear communication, strong engineering, and thoughtful ML evaluation. A rare combination.', 4),
('Amina R.', 'Clinic Administrator', 'Appointment booking went from phone-only to online in weeks. Patients love it.', 5);
