-- =============================================================================
-- FAQs table for Syeda Atiqa Kanwal portfolio
-- Import in phpMyAdmin: select database syeda_portfolio → Import → faqs.sql
-- =============================================================================

USE `syeda_portfolio`;

CREATE TABLE IF NOT EXISTS `faqs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `question` VARCHAR(255) NOT NULL,
  `answer` TEXT NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `faqs` (`question`, `answer`, `sort_order`) VALUES
(
  'Can I use credit cards or USD for payment?',
  'Yes. I invoice in PKR or USD and accept bank transfer, PayPal, and major cards where available. For international clients, USD is usually simplest. I will confirm the payment method and currency in your proposal before work begins.',
  1
),
(
  'What times are you available for calls?',
  'I am based in Pakistan (PKT, UTC+5) and typically schedule discovery and review calls between 10:00 AM and 8:00 PM PKT, Monday to Saturday. I also accommodate US and UK time zones with advance booking. Share your preferred window in the contact form and I will reply with available slots.',
  2
),
(
  'How do I hire you for a few months?',
  'For a multi-month engagement, we start with a short discovery call to define scope, milestones, and weekly check-ins. I then send a simple statement of work covering deliverables, timeline, and monthly or milestone-based billing. Most retainer clients book 10–20 hours per week for AI automation builds, web development, or a mix of both.',
  3
),
(
  'Will I get the source files of my order?',
  'Yes. Unless we agree otherwise in writing, you receive full source code, automation scripts, database exports, and deployment notes when the project is delivered. I also provide a brief handover document so your team can maintain or extend the work after launch.',
  4
);
