-- AI-Solutions Database Schema and Seed Data
-- For deployment on XAMPP (MySQL)

CREATE DATABASE IF NOT EXISTS `ai_solutions` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `ai_solutions`;

-- 1. Admins Table
CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `email` VARCHAR(255) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed Admin (Password: AdminPass123!)
INSERT INTO `admins` (`email`, `password_hash`) VALUES
('admin@ai-solutions.com', '$2y$10$WaFWqeLFRr3DOVp13C1N4ePpVcRSlcSxG0oDM1q0LsirnC6YKjUwq')
ON DUPLICATE KEY UPDATE `password_hash` = VALUES(`password_hash`);

-- 2. Enquiries Table
CREATE TABLE IF NOT EXISTS `enquiries` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(30) DEFAULT NULL,
  `company` VARCHAR(100) DEFAULT NULL,
  `country` VARCHAR(100) DEFAULT NULL,
  `job_title` VARCHAR(100) DEFAULT NULL,
  `job_details` TEXT NOT NULL,
  `submitted_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed Sample Enquiries
INSERT INTO `enquiries` (`name`, `email`, `phone`, `company`, `country`, `job_title`, `job_details`, `submitted_at`) VALUES
('Alice Miller', 'alice.miller@example.com', '+44 7700 900077', 'TechCorp UK', 'United Kingdom', 'Operations Director', 'We are looking to implement a custom customer support chatbot on our website to handle common customer queries and integrate it with our Salesforce CRM.', '2026-06-28 09:30:00'),
('David Smith', 'david.smith@enterprise.com', '+1 555 0199', 'Global Solutions Inc.', 'United States', 'VP of IT', 'We need to migrate our legacy forecasting models to a predictive analytics suite using machine learning models.', '2026-06-29 14:15:00'),
('Helen Watson', 'h.watson@sunderlandretail.co.uk', '+44 7700 900122', 'Sunderland Retail Group', 'United Kingdom', 'Managing Director', 'Interested in workflow automation for order processing and inventory updates across our three retail branches.', '2026-06-30 11:05:00');

-- 3. Testimonials Table
CREATE TABLE IF NOT EXISTS `testimonials` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `client_name` VARCHAR(100) NOT NULL,
  `job_title` VARCHAR(100) NOT NULL,
  `company` VARCHAR(100) NOT NULL,
  `rating` INT NOT NULL CHECK (`rating` BETWEEN 1 AND 5),
  `quote` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed Sample Testimonials (Sarah Jenkins, Mark Roberts, Emily Chen)
INSERT INTO `testimonials` (`client_name`, `job_title`, `company`, `rating`, `quote`) VALUES
('Sarah Jenkins', 'Chief Technology Officer', 'Optima Health Solutions', 5, 'AI-Solutions transformed our patient booking flow. Their custom NLP models saved our medical staff over 20 hours a week in paperwork, and our patient satisfaction rate surged by 35%. Absolutely stellar support and implementation!'),
('Mark Roberts', 'VP of Logistics', 'North Freight Logistics', 5, 'We partnered with AI-Solutions to deploy predictive routing and predictive analytics for our regional fleet in the North East. The result? A 14% reduction in fuel costs and significantly better delivery times.'),
('Emily Chen', 'Director of E-Commerce', 'Glow Beauty UK', 4, 'The custom AI chatbot developed by the AI-Solutions team handles 75% of our customer queries automatically. Our customer support response times dropped from 2 hours to instantaneous responses. Highly recommended!');

-- 4. Articles Table
CREATE TABLE IF NOT EXISTS `articles` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `excerpt` TEXT NOT NULL,
  `image_url` VARCHAR(255) NOT NULL,
  `published_date` DATE NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed Sample Articles
INSERT INTO `articles` (`title`, `excerpt`, `image_url`, `published_date`) VALUES
('Navigating the Transition to an AI-Driven Enterprise', 'Learn the strategic steps, common pitfalls, and organizational transformations required to successfully transition your business operations to run on smart, automated AI infrastructures.', 'assets/images/article_enterprise.jpg', '2026-06-15'),
('5 Ways Smart Automation Reduces Operational Costs', 'Operational efficiency is critical for modern business survival. Explore how integrating lightweight workflow automation agents can eliminate manual redundancy, cut errors, and scale your savings.', 'assets/images/article_automation.jpg', '2026-06-20'),
('The Future of Generative AI in the Workplace', 'Generative AI is shifting from a novelty to an absolute necessity. Read our detailed analysis on how next-gen Large Language Models will redefine collaborative workspaces, content creation, and software development.', 'assets/images/article_future.jpg', '2026-06-28');

-- 5. Events Table
CREATE TABLE IF NOT EXISTS `events` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT NOT NULL,
  `image_url` VARCHAR(255) NOT NULL,
  `event_date` DATETIME NOT NULL,
  `location` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed Sample Events
INSERT INTO `events` (`title`, `description`, `image_url`, `event_date`, `location`) VALUES
('AI for Enterprise Workshop', 'Join us at the Sunderland Software Centre for a hands-on interactive workshop designed to help businesses build, test, and run secure, local-first AI applications and workflow automations.', 'assets/images/event_workshop.jpg', '2026-07-15 10:00:00', 'Sunderland Software Centre, SR1 3PL'),
('Webinar: Smart Workspaces', 'An online, interactive seminar discussing the impact of smart chatbots, automated schedulers, and intelligent CRM integrations on day-to-day corporate communication and productivity.', 'assets/images/event_webinar.jpg', '2026-07-22 14:00:00', 'Online (Zoom Video Link)'),
('Annual AI Innovations Conference', 'Our flagship annual conference featuring leading regional AI researchers, technology developers, and business executives highlighting the latest advancements in computer vision, robotics, and industrial automation.', 'assets/images/event_conference.jpg', '2026-08-12 09:00:00', 'The Fire Station, Sunderland, SR1 3HA');

-- 6. Gallery Table
CREATE TABLE IF NOT EXISTS `gallery` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `image_url` VARCHAR(255) NOT NULL,
  `caption` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed Sample Gallery Items
INSERT INTO `gallery` (`image_url`, `caption`) VALUES
('assets/images/gallery_lab.jpg', 'Our state-of-the-art AI Development and Research Lab in Sunderland.'),
('assets/images/gallery_team.jpg', 'The AI-Solutions engineering team conducting a collaborative sprint planning.'),
('assets/images/gallery_workshop.jpg', 'Conducting a local enterprise training workshop on machine learning models.'),
('assets/images/gallery_office.jpg', 'Our open-concept collaborative workspace overlooking the River Wear.'),
('assets/images/gallery_server.jpg', 'Local servers hosting and testing private, enterprise-grade AI models.'),
('assets/images/gallery_award.jpg', 'Receiving the Regional Tech Start-Up Innovation Award.'),
('assets/images/gallery_lab.jpg', 'Our state-of-the-art AI Development and Research Lab in Sunderland.');
