-- ============================================================================
-- DATABASE SCHEMA: portfolio_wcms
-- ADS 133 - Web Content Management System (WCMS)
-- Micah Sedigo - Professional Portfolio Showcase
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `portfolio_wcms` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `portfolio_wcms`;

-- ----------------------------------------------------------------------------
-- 1. Admin Users Table
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `admin_users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `admin_users` (`username`, `password_hash`, `email`) 
VALUES ('admin', '$2y$10$Y145YgA15iY08eQsmw7k0.G3s5k67p7iG/sKj2z2R5f6Q/05YhV5q', 'micahsedigo200615@gmail.com')
ON DUPLICATE KEY UPDATE `username` = `username`;

-- ----------------------------------------------------------------------------
-- 2. Projects Showcase Table
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `projects` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) DEFAULT NULL,
  `category` VARCHAR(100) NOT NULL DEFAULT 'Web Applications',
  `category_slug` VARCHAR(50) DEFAULT 'webapp',
  `year` VARCHAR(10) DEFAULT '2026',
  `client` VARCHAR(150) DEFAULT NULL,
  `role` VARCHAR(150) DEFAULT 'Web Developer',
  `summary` TEXT NOT NULL,
  `description` LONGTEXT DEFAULT NULL,
  `challenge` LONGTEXT DEFAULT NULL,
  `solution` LONGTEXT DEFAULT NULL,
  `image` VARCHAR(255) DEFAULT 'assets/images/dictsaro.png',
  `technologies` JSON DEFAULT NULL,
  `features` JSON DEFAULT NULL,
  `metrics` JSON DEFAULT NULL,
  `demo_url` VARCHAR(255) DEFAULT '#',
  `github_url` VARCHAR(255) DEFAULT 'https://github.com/micseed',
  `is_featured` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed Initial 5 Projects
INSERT INTO `projects` (`id`, `title`, `slug`, `category`, `category_slug`, `year`, `client`, `role`, `summary`, `description`, `challenge`, `solution`, `image`, `technologies`, `features`, `is_featured`)
VALUES
(
  1,
  'DICT SARO Management Portal',
  'dict-saro-portal',
  'Web Applications',
  'webapp',
  '2026',
  'Department of Information and Communications Technology (DICT)',
  'Web Developer Intern',
  'Internal government management portal designed for tracking, processing, and monitoring Special Allotment Release Orders (SARO).',
  'Developed during internship at the Department of Information and Communications Technology (DICT) in Zamboanga City to streamline allotment tracking, record verification, and document auditing across administrative workflows.',
  'Manual paperwork and fragmented spreadsheets made tracking allotment releases prone to delays and record discrepancies.',
  'Engineered an accessible web platform with secure user authentication, indexed status logs, and instant allotment summary dashboards.',
  'assets/images/dictsaro.png',
  '["PHP", "MySQL", "JavaScript", "HTML5 & CSS3", "Tailwind CSS"]',
  '["Allotment tracking with real-time status progression indicators", "Secure role-based dashboard for administrative staff and officers", "Downloadable allotment logs and reporting summaries", "Responsive UI optimized for desktop and tablet office workstations"]',
  1
),
(
  2,
  'Business Permit & Licensing System',
  'business-permit-licensing-system',
  'Web Applications',
  'webapp',
  '2025',
  'Local Government Case Study',
  'Web Developer',
  'Comprehensive municipal web application for automated business permit applications, tax assessments, and approval tracking.',
  'A centralized web application enabling local business owners to register accounts, submit regulatory verification credentials, and track permit renewal schedules transparently.',
  'Long queues and manual verification bottlenecks at local licensing offices created friction for entrepreneurs.',
  'Constructed an end-to-end digital submission flow with structured document upload checks, automated assessment calculators, and administrative approval queues.',
  'assets/images/businesspermit.png',
  '["PHP", "MySQL", "JavaScript", "CSS Grid", "HTML5"]',
  '["Online permit application form with instant requirement validation", "Administrative review queue with approval and revision notes", "Automated permit generation with verifiable authorization details", "Responsive design accessible across all modern web browsers"]',
  1
),
(
  5,
  'Sorty Mobile Application',
  'sorty-mobile-app',
  'UI/UX Mobile',
  'uiux',
  '2025',
  'Mobile Innovation Project',
  'UI/UX Designer',
  'Intuitive smart task classification and sorting mobile interface with tactile feedback and minimalist aesthetic.',
  'A mobile product UI designed to streamline item organization and task prioritization through color-coded sorting buckets, fluid gestures, and instant feedback.',
  'Traditional productivity tools feel cluttered and overwhelm users with too many configuration steps.',
  'Created a minimalist UI centered around intuitive categorization gestures, micro-feedback, and clean visual hierarchy.',
  'assets/images/sorty.png',
  '["Figma", "Mobile UI", "Interaction Design", "Wireframing"]',
  '["Gesture-driven category sorting and drag-and-drop workflows", "Minimalist visual aesthetic reducing cognitive load", "Adaptive dark and light color palettes", "Haptic-inspired tactile UI states and smooth transitions"]',
  1
),
(
  3,
  'Gym Center Management System',
  'gym-center-management-system',
  'Web Applications',
  'webapp',
  '2024',
  'Fitness & Health Business Project',
  'Web Developer',
  'Member subscription tracker, workout scheduling, and fitness facility administration web portal.',
  'A modern full-stack web application engineered to handle gym member enrollment, attendance check-ins, personal trainer slot reservations, and membership plan billing cycles.',
  'Gym staff struggled to track expired memberships, trainer assignments, and facility capacity simultaneously.',
  'Implemented an intuitive web dashboard with member profile status cards, renewal reminders, and calendar booking slots.',
  'assets/images/gymcenter.png',
  '["PHP", "MySQL", "JavaScript", "Tailwind CSS", "HTML5"]',
  '["Member database with active/expired subscription alerts", "Trainer appointment booking with slot availability locks", "Revenue and plan overview reporting dashboard", "Sleek dark and light mode interface for gym reception front desks"]',
  1
),
(
  4,
  'WMSU i-Elect Mobile Voting App',
  'wmsu-ielect-mobile-voting',
  'UI/UX Mobile',
  'uiux',
  '2024',
  'Western Mindanao State University',
  'UI/UX Designer',
  'Secure student council mobile voting interface designed for transparent, authenticated campus elections.',
  'A human-centered mobile application UI crafted for Western Mindanao State University students to participate in campus elections seamlessly from their smartphones.',
  'Low voter turnout caused by long ballot lines and lack of candidate information accessible on mobile devices.',
  'Designed a friction-free mobile experience with student biometric/ID verification, comprehensive candidate policy cards, and instant ballot confirmation.',
  'assets/images/wmsuielect.png',
  '["Figma", "UI/UX Design", "Mobile Prototyping", "Design Systems"]',
  '["One-tap student verification and ballot access", "Candidate platform browsing with position category tabs", "Visual ballot review before final submission", "Accessible high-contrast UI tailored for mobile screens"]',
  1
)
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`), `year` = VALUES(`year`), `image` = VALUES(`image`);

-- ----------------------------------------------------------------------------
-- 3. Site Profile (Hero & About Content)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `site_profile` (
  `id` INT PRIMARY KEY DEFAULT 1,
  `name` VARCHAR(150) NOT NULL,
  `role_headline` VARCHAR(255) NOT NULL,
  `intro` TEXT NOT NULL,
  `bio` TEXT NOT NULL,
  `years_exp` VARCHAR(50) DEFAULT '3+',
  `years_label` VARCHAR(100) DEFAULT 'Years Experience',
  `projects_count` VARCHAR(50) DEFAULT '5',
  `projects_label` VARCHAR(100) DEFAULT 'Projects Developed',
  `location` VARCHAR(150) DEFAULT 'Zamboanga City, Philippines',
  `availability` VARCHAR(255) DEFAULT 'Direct availability from Zamboanga City, Philippines',
  `email` VARCHAR(150) DEFAULT 'micahsedigo200615@gmail.com',
  `github` VARCHAR(255) DEFAULT 'https://github.com/micseed',
  `linkedin` VARCHAR(255) DEFAULT NULL,
  `avatar` VARCHAR(255) DEFAULT 'assets/images/MicahSedigo_Photo.jpg',
  `bio_title` VARCHAR(255) DEFAULT 'Driven by Craftsmanship & Precision',
  `bio_p1` TEXT DEFAULT NULL,
  `bio_p2` TEXT DEFAULT NULL,
  `principles` JSON DEFAULT NULL,
  `key_tech` JSON DEFAULT NULL,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `site_profile` (`id`, `name`, `role_headline`, `intro`, `bio`, `years_exp`, `years_label`, `projects_count`, `projects_label`, `location`, `availability`, `email`, `github`, `linkedin`, `avatar`, `bio_title`, `bio_p1`, `bio_p2`, `principles`, `key_tech`)
VALUES (
  1,
  'Micah Sedigo',
  'Web Developer & UI/UX Designer',
  'Hello! I\'m Micah Sedigo, a Web Developer & UI/UX Designer.',
  'I bridge the gap between robust server-side architecture and refined, human-centric user interfaces.',
  '3+',
  'Years Experience',
  '5',
  'Projects Developed',
  'Zamboanga City, Philippines',
  'Direct availability from Zamboanga City, Philippines',
  'micahsedigo200615@gmail.com',
  'https://github.com/micseed',
  'https://www.linkedin.com/in/micah-sedigo-6b2926383?utm_source=share_via&utm_content=profile&utm_medium=member_android',
  'assets/images/MicahSedigo_Photo.jpg',
  'Driven by Craftsmanship & Precision',
  'I specialize in building full-stack web applications that don\'t compromise on speed, accessibility, or visual elegance. From conceptualizing responsive interface workflows to optimizing database query executions in PHP and MySQL, I strive for clean, maintainable architecture.',
  'Currently expanding my expertise in progressive UI frameworks to deliver digital experiences that delight users and scale seamlessly.',
  '["Clean Architecture", "High Performance First", "Accessible & Responsive", "Secure by Design"]',
  '["PHP", "MySQL", "JavaScript", "HTML5 & CSS3", "Tailwind CSS", "Git & GitHub"]'
)
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- ----------------------------------------------------------------------------
-- 4. Technical Skills Table
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `skill_categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `slug` VARCHAR(50) DEFAULT NULL,
  `title` VARCHAR(150) NOT NULL,
  `subtitle` VARCHAR(255) DEFAULT NULL,
  `skills` JSON NOT NULL,
  `sort_order` INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `skill_categories` (`id`, `slug`, `title`, `subtitle`, `skills`, `sort_order`)
VALUES
(1, 'frontend', 'Frontend Engineering', 'UI, UX & Interactivity', '["HTML5 / Semantic Markup", "Modern CSS3 & Grid", "JavaScript", "Responsive Web Design", "Tailwind CSS"]', 1),
(2, 'backend', 'Backend & Database', 'Data, Logic & Security', '["PHP", "MySQL & MariaDB", "PDO Prepared Statements", "Session & Auth Tokens", "CRUD Management"]', 2),
(3, 'tools', 'Tools & Best Practices', 'DevOps & Prototyping', '["Git / GitHub Versioning", "XAMPP / Apache", "VS Code & Extensions", "Postman API Testing", "Figma Wireframing"]', 3)
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`);

-- ----------------------------------------------------------------------------
-- 5. Work Experience & Internships Table
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `experiences` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `tag` VARCHAR(50) DEFAULT 'Internship',
  `title` VARCHAR(150) NOT NULL,
  `org` VARCHAR(255) NOT NULL,
  `location` VARCHAR(255) DEFAULT 'Zamboanga City, Philippines',
  `year` VARCHAR(50) DEFAULT '2026',
  `duties` JSON NOT NULL,
  `sort_order` INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `experiences` (`id`, `tag`, `title`, `org`, `location`, `year`, `duties`, `sort_order`)
VALUES
(
  1,
  'Internship',
  'Web Developer Intern',
  'Department of Information and Communications Technology (DICT)',
  'Barangay Talon-Talon, Zamboanga City',
  '2026',
  '["Collaborated on government web systems, contributing to frontend interactivity and backend data flow.", "Built and styled responsive page components using HTML5, modern CSS, JavaScript, and PHP.", "Participated in code reviews and standardizing digital service delivery interfaces."]',
  1
),
(
  2,
  'Internship',
  'UI/UX Designer Intern',
  'Department of Information and Communications Technology (DICT)',
  'Barangay Talon-Talon, Zamboanga City',
  '2026',
  '["Formulated user flows, wireframes, and high-fidelity prototypes in Figma for digital government tools.", "Conducted usability walkthroughs to ensure human-centered accessibility and intuitive navigation.", "Created consistent visual design system tokens, typography scales, and interface component kits."]',
  2
)
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`);

-- ----------------------------------------------------------------------------
-- 6. Education & Credentials Table
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `education_credentials` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `section_type` ENUM('degree', 'achievement', 'credential') NOT NULL DEFAULT 'degree',
  `tag` VARCHAR(100) DEFAULT 'Degree Program',
  `badge` VARCHAR(100) DEFAULT NULL,
  `title` VARCHAR(255) NOT NULL,
  `org` VARCHAR(255) NOT NULL,
  `location` VARCHAR(255) DEFAULT NULL,
  `year` VARCHAR(50) DEFAULT '2026',
  `points` JSON DEFAULT NULL,
  `sort_order` INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `education_credentials` (`id`, `section_type`, `tag`, `badge`, `title`, `org`, `location`, `year`, `points`, `sort_order`)
VALUES
(
  1,
  'degree',
  'Degree Program',
  NULL,
  'Bachelor of Science in Computer Science',
  'Western Mindanao State University',
  'Normal Road, Barangay Baliwasan, Zamboanga City',
  'Undergraduate',
  '["Comprehensive study of software engineering principles, algorithms, data structures, and database systems.", "Active involvement in web development coursework, interface design research, and computer systems architecture."]',
  1
),
(
  2,
  'achievement',
  'Hackathon Achievement',
  'Hackathon Champion',
  'Champion — "Build With A.I Hackathon"',
  'Google Developer Groups Zamboanga',
  'KCC Mall de Zamboanga, Zamboanga City',
  '2026',
  '["Awarded 1st Place Champion for developing an innovative artificial intelligence solution addressing community workflow challenges.", "Engineered an interactive product prototype under competitive time constraints, presenting to technical judges and industry leaders."]',
  2
)
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`);
