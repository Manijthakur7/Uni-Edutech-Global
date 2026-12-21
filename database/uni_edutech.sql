-- Uni Edutech admission website: database (MySQL 5.7+ / MariaDB 10.3+)
-- Generated 2026-12-21 06:34 UTC from includes/data.php. Import into an empty database.
-- University facts and fees come from each university's official website; confirm fees before quoting them.

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `rate_limits`;
DROP TABLE IF EXISTS `enquiries`;
DROP TABLE IF EXISTS `reviews`;
DROP TABLE IF EXISTS `news`;
DROP TABLE IF EXISTS `university_facts`;
DROP TABLE IF EXISTS `university_courses`;
DROP TABLE IF EXISTS `university_exams`;
DROP TABLE IF EXISTS `university_approvals`;
DROP TABLE IF EXISTS `universities`;
DROP TABLE IF EXISTS `cities`;
DROP TABLE IF EXISTS `course_exams`;
DROP TABLE IF EXISTS `exams`;
DROP TABLE IF EXISTS `courses`;
DROP TABLE IF EXISTS `streams`;
DROP TABLE IF EXISTS `settings`;

-- Site settings: brand name, phone, email, address, admission session
CREATE TABLE `settings` (
  `setting_key` VARCHAR(64) NOT NULL PRIMARY KEY,
  `setting_value` TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Streams (Engineering, Management, …)
CREATE TABLE `streams` (
  `id` VARCHAR(40) NOT NULL PRIMARY KEY,
  `name` VARCHAR(80) NOT NULL,
  `icon` VARCHAR(16) NOT NULL DEFAULT '',
  `sort_order` INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Courses (B.Tech, MBA, …)
CREATE TABLE `courses` (
  `name` VARCHAR(60) NOT NULL PRIMARY KEY,
  `full_name` VARCHAR(160) NOT NULL,
  `stream_id` VARCHAR(40) NOT NULL,
  `level` VARCHAR(20) NOT NULL,
  `years` DECIMAL(3,1) NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  FOREIGN KEY (`stream_id`) REFERENCES `streams` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Entrance exams (dates are tentative)
CREATE TABLE `exams` (
  `id` VARCHAR(40) NOT NULL PRIMARY KEY,
  `name` VARCHAR(60) NOT NULL UNIQUE,
  `full_name` VARCHAR(160) NOT NULL,
  `stream_id` VARCHAR(40) NOT NULL,
  `level` VARCHAR(30) NOT NULL,
  `mode` VARCHAR(40) NOT NULL,
  `apply_by` VARCHAR(40) NOT NULL,
  `exam_date` VARCHAR(40) NOT NULL,
  `result` VARCHAR(40) NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  FOREIGN KEY (`stream_id`) REFERENCES `streams` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Which entrance exams lead to which course
CREATE TABLE `course_exams` (
  `course_name` VARCHAR(60) NOT NULL,
  `exam_name` VARCHAR(60) NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`course_name`, `exam_name`),
  FOREIGN KEY (`course_name`) REFERENCES `courses` (`name`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Study places shown on the home page
CREATE TABLE `cities` (
  `name` VARCHAR(80) NOT NULL PRIMARY KEY,
  `image` VARCHAR(255) NOT NULL DEFAULT '',
  `sort_order` INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Partner universities (placement figures are in LPA)
CREATE TABLE `universities` (
  `id` VARCHAR(40) NOT NULL PRIMARY KEY,
  `name` VARCHAR(160) NOT NULL,
  `city` VARCHAR(80) NOT NULL,
  `city_group` VARCHAR(80) NOT NULL,
  `state` VARCHAR(80) NOT NULL,
  `type` VARCHAR(20) NOT NULL DEFAULT 'Private',
  `established` SMALLINT NOT NULL,
  `is_online` TINYINT(1) NOT NULL DEFAULT 0,
  `ranking` VARCHAR(255) NOT NULL DEFAULT '',
  `website` VARCHAR(255) NOT NULL DEFAULT '',
  `fee_source` VARCHAR(255) NOT NULL DEFAULT '',
  `fee_note` TEXT,
  `image` VARCHAR(255) NOT NULL DEFAULT '',
  `photo_credit_text` VARCHAR(255) NULL,
  `photo_credit_url` VARCHAR(255) NULL,
  `placement_avg` DECIMAL(7,2) NULL,
  `placement_high` DECIMAL(7,2) NULL,
  `placement_pct` DECIMAL(5,2) NULL,
  `placement_avg_label` VARCHAR(160) NULL,
  `placement_avg_short` VARCHAR(60) NULL,
  `placement_high_label` VARCHAR(160) NULL,
  `placement_note` TEXT,
  `placement_source` VARCHAR(255) NULL,
  `admission_note` TEXT,
  `sort_order` INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `university_approvals` (
  `university_id` VARCHAR(40) NOT NULL,
  `approval` VARCHAR(60) NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`university_id`, `approval`),
  FOREIGN KEY (`university_id`) REFERENCES `universities` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `university_exams` (
  `university_id` VARCHAR(40) NOT NULL,
  `exam_name` VARCHAR(60) NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`university_id`, `exam_name`),
  FOREIGN KEY (`university_id`) REFERENCES `universities` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Courses offered by each university with the first-year tuition fee (INR)
CREATE TABLE `university_courses` (
  `university_id` VARCHAR(40) NOT NULL,
  `course_name` VARCHAR(60) NOT NULL,
  `first_year_fee` INT UNSIGNED NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`university_id`, `course_name`),
  FOREIGN KEY (`university_id`) REFERENCES `universities` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`course_name`) REFERENCES `courses` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Extra "highlights" rows on each university page (NAAC grade, recruiters, helpline …)
CREATE TABLE `university_facts` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `university_id` VARCHAR(40) NOT NULL,
  `label` VARCHAR(120) NOT NULL,
  `value` VARCHAR(255) NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  FOREIGN KEY (`university_id`) REFERENCES `universities` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `news` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `tag` VARCHAR(60) NOT NULL,
  `date_label` VARCHAR(40) NOT NULL,
  `university_id` VARCHAR(40) NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  FOREIGN KEY (`university_id`) REFERENCES `universities` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Genuine student reviews only (empty until real reviews are added)
CREATE TABLE `reviews` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `university_id` VARCHAR(40) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `course` VARCHAR(100) NOT NULL,
  `rating` DECIMAL(2,1) NOT NULL,
  `review_text` TEXT NOT NULL,
  `created_at` DATETIME NOT NULL,
  FOREIGN KEY (`university_id`) REFERENCES `universities` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Student enquiries from the website forms
CREATE TABLE `enquiries` (
  `id` CHAR(32) NOT NULL PRIMARY KEY,
  `created_at` DATETIME NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `mobile` VARCHAR(15) NOT NULL,
  `email` VARCHAR(160) NOT NULL DEFAULT '',
  `city` VARCHAR(80) NOT NULL DEFAULT '',
  `course` VARCHAR(120) NOT NULL DEFAULT '',
  `university_id` VARCHAR(160) NOT NULL DEFAULT '',
  `form_type` VARCHAR(20) NOT NULL DEFAULT 'counselling',
  `message` VARCHAR(500) NOT NULL DEFAULT '',
  `crm_status` VARCHAR(20) NOT NULL DEFAULT 'not_configured',
  `crm_lead_id` VARCHAR(40) NULL,
  `crm_error` VARCHAR(255) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE INDEX `idx_enquiries_created` ON `enquiries` (`created_at`);
CREATE INDEX `idx_enquiries_mobile` ON `enquiries` (`mobile`);

-- Rate limiting for the enquiry form and admin sign-in (rows expire after a few minutes)
CREATE TABLE `rate_limits` (
  `bucket` VARCHAR(120) NOT NULL PRIMARY KEY,
  `hits` INT NOT NULL DEFAULT 0,
  `expires_at` INT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
  ('brand_name', 'Uni Edutech'),
  ('tagline', 'Find the right college. We''ll handle the rest.'),
  ('phone', '+91 75288 64087'),
  ('email', 'info@uniedutech.com'),
  ('address', 'Your office address, City, State'),
  ('admission_session', '2027-28');

INSERT INTO `streams` (`id`, `name`, `icon`, `sort_order`) VALUES
  ('engineering', 'Engineering', '⚙️', 1),
  ('management', 'Management', '📊', 2),
  ('medical', 'Medical', '🩺', 3),
  ('commerce', 'Commerce', '💼', 4),
  ('science', 'Science', '🔬', 5),
  ('law', 'Law', '⚖️', 6),
  ('design', 'Design', '🎨', 7),
  ('computer', 'Computer Applications', '💻', 8),
  ('arts', 'Arts & Humanities', '📚', 9);

INSERT INTO `courses` (`name`, `full_name`, `stream_id`, `level`, `years`, `sort_order`) VALUES
  ('B.Tech', 'Bachelor of Technology', 'engineering', 'UG', 4, 1),
  ('M.Tech', 'Master of Technology', 'engineering', 'PG', 2, 2),
  ('Diploma (Engg.)', 'Diploma in Engineering', 'engineering', 'Diploma', 3, 3),
  ('MBA', 'Master of Business Administration', 'management', 'PG', 2, 4),
  ('BBA', 'Bachelor of Business Administration', 'management', 'UG', 3, 5),
  ('Executive MBA', 'Executive MBA', 'management', 'PG', 1, 6),
  ('BDS', 'Bachelor of Dental Surgery', 'medical', 'UG', 5, 7),
  ('B.Sc Nursing', 'B.Sc in Nursing', 'medical', 'UG', 4, 8),
  ('B.Pharm', 'Bachelor of Pharmacy', 'medical', 'UG', 4, 9),
  ('B.Com', 'Bachelor of Commerce', 'commerce', 'UG', 3, 10),
  ('M.Com', 'Master of Commerce', 'commerce', 'PG', 2, 11),
  ('B.Sc', 'Bachelor of Science', 'science', 'UG', 3, 12),
  ('M.Sc', 'Master of Science', 'science', 'PG', 2, 13),
  ('LLB', 'Bachelor of Laws', 'law', 'UG', 3, 14),
  ('BA LLB', 'BA LLB (Integrated)', 'law', 'UG', 5, 15),
  ('LLM', 'Master of Laws', 'law', 'PG', 1, 16),
  ('B.Des', 'Bachelor of Design', 'design', 'UG', 4, 17),
  ('M.Des', 'Master of Design', 'design', 'PG', 2, 18),
  ('BCA', 'Bachelor of Computer Applications', 'computer', 'UG', 3, 19),
  ('MCA', 'Master of Computer Applications', 'computer', 'PG', 2, 20),
  ('BA', 'Bachelor of Arts', 'arts', 'UG', 3, 21),
  ('MA', 'Master of Arts', 'arts', 'PG', 2, 22);

INSERT INTO `exams` (`id`, `name`, `full_name`, `stream_id`, `level`, `mode`, `apply_by`, `exam_date`, `result`, `sort_order`) VALUES
  ('jee-main', 'JEE Main', 'Joint Entrance Examination (Main)', 'engineering', 'National', 'Online (CBT)', 'Nov 2026', 'Jan & Apr 2027', 'Feb & Apr 2027', 1),
  ('jee-advanced', 'JEE Advanced', 'Joint Entrance Examination (Advanced)', 'engineering', 'National', 'Online (CBT)', 'May 2027', 'May 2027', 'Jun 2027', 2),
  ('bitsat', 'BITSAT', 'BITS Admission Test', 'engineering', 'University', 'Online (CBT)', 'Apr 2027', 'May–Jun 2027', 'Jun 2027', 3),
  ('mht-cet', 'MHT CET', 'Maharashtra Common Entrance Test', 'engineering', 'State', 'Online (CBT)', 'Feb 2027', 'Apr–May 2027', 'Jun 2027', 4),
  ('gate', 'GATE', 'Graduate Aptitude Test in Engineering', 'engineering', 'National', 'Online (CBT)', 'Oct 2026', 'Feb 2027', 'Mar 2027', 5),
  ('neet-ug', 'NEET UG', 'National Eligibility cum Entrance Test (UG)', 'medical', 'National', 'Offline (Pen & Paper)', 'Mar 2027', 'May 2027', 'Jun 2027', 6),
  ('cat', 'CAT', 'Common Admission Test', 'management', 'National', 'Online (CBT)', 'Sep 2026', 'Nov 2026', 'Jan 2027', 7),
  ('xat', 'XAT', 'Xavier Aptitude Test', 'management', 'National', 'Online (CBT)', 'Dec 2026', 'Jan 2027', 'Jan 2027', 8),
  ('mat', 'MAT', 'Management Aptitude Test', 'management', 'National', 'Online / Paper', 'Rolling', 'Feb, May, Sep, Dec', 'Within 2 weeks', 9),
  ('cuet-ug', 'CUET UG', 'Common University Entrance Test (UG)', 'arts', 'National', 'Online (CBT)', 'Mar 2027', 'May–Jun 2027', 'Jul 2027', 10),
  ('clat', 'CLAT', 'Common Law Admission Test', 'law', 'National', 'Offline (Pen & Paper)', 'Nov 2026', 'Dec 2026', 'Dec 2026', 11),
  ('nid-dat', 'NID DAT', 'NID Design Aptitude Test', 'design', 'National', 'Offline', 'Nov 2026', 'Jan 2027', 'Mar 2027', 12);

INSERT INTO `course_exams` (`course_name`, `exam_name`, `sort_order`) VALUES
  ('B.Tech', 'JEE Main', 1),
  ('B.Tech', 'BITSAT', 2),
  ('B.Tech', 'MHT CET', 3),
  ('M.Tech', 'GATE', 1),
  ('MBA', 'CAT', 1),
  ('MBA', 'MAT', 2),
  ('MBA', 'XAT', 3),
  ('BBA', 'CUET UG', 1),
  ('BDS', 'NEET UG', 1),
  ('B.Sc Nursing', 'NEET UG', 1),
  ('B.Pharm', 'MHT CET', 1),
  ('B.Com', 'CUET UG', 1),
  ('B.Sc', 'CUET UG', 1),
  ('BA LLB', 'CLAT', 1),
  ('LLM', 'CLAT', 1),
  ('B.Des', 'NID DAT', 1),
  ('M.Des', 'NID DAT', 1),
  ('BCA', 'CUET UG', 1),
  ('BA', 'CUET UG', 1);

INSERT INTO `cities` (`name`, `image`, `sort_order`) VALUES
  ('Jalandhar', 'images/hero-lpu.jpg', 1),
  ('Solan', 'images/uni-shoolini.jpg', 2),
  ('Delhi NCR', 'images/uni-bennett.jpg', 3),
  ('Online', 'images/uni-muj.jpg', 4);

INSERT INTO `universities` (`id`, `name`, `city`, `city_group`, `state`, `type`, `established`, `is_online`, `ranking`, `website`, `fee_source`, `fee_note`, `image`, `photo_credit_text`, `photo_credit_url`, `placement_avg`, `placement_high`, `placement_pct`, `placement_avg_label`, `placement_avg_short`, `placement_high_label`, `placement_note`, `placement_source`, `admission_note`, `sort_order`) VALUES
  ('lpu', 'Lovely Professional University (LPU)', 'Phagwara', 'Jalandhar', 'Punjab', 'Private', 2005, 0, 'NIRF 2025: #31 among universities · THE World University Rankings 2027: 4th in India', 'https://www.lpu.in/', 'https://www.lpu.in/programmes/', 'LPU publishes fees per semester; first-year fee shown = 2 semesters, before LPUNEST and other scholarships. Exam fee (₹5,000 per semester) and hostel are extra. LPU currently shows its Admission 2026 fees and says the 2027 fees will be updated soon.', 'images/hero-lpu.jpg', 'LPU campus, Phagwara. Photo: Dhiraj Chouhan / Unsplash', 'https://unsplash.com/', 7.4, 250, 86, 'Median package (UG 4-year, NIRF 2025 data, 2023-24 batch)', 'Median (UG 4-yr)', NULL, 'From lpu.in/placements.php: 3000+ LPU students secured packages of ₹10 Lakh to ₹2.5 Crore (batches 2021 to 2026); the average salary of the top 25% placed students is ₹10.23 Lakh; 2225+ recruiters and 6000+ offers from Fortune 500 companies. The LPU home page also mentions packages of up to ₹3 Crore (overseas). LPU does not publish an overall average package. Median ₹7.4 LPA and 86% placed (4,417 of 5,150) are for 4-year UG graduates of 2023-24, from LPU’s NIRF 2025 data as reported by Collegedunia; the 2-year PG median was ₹6.3 LPA (we could not open the NIRF file itself).', 'https://www.lpu.in/placements.php', 'LPUNEST (LPU National Entrance and Scholarship Test) decides eligibility and scholarship for most programmes; it can be taken online from home or at a test centre. JEE Main and CUET scores are also accepted for some programmes. A typical B.Tech requirement is 60% in 10+2 with Physics, Mathematics and English. Scholarships of 30% to 50% of the programme fee are given on LPUNEST score, and on 10+2 marks (75% and above); 7 out of 10 students get a scholarship. A seat can be reserved provisionally with ₹10,000, adjusted against the semester fee.', 1),
  ('shoolini', 'Shoolini University', 'Solan', 'Solan', 'Himachal Pradesh', 'Private', 2009, 0, 'QS World University Rankings 2027: #452 globally, No.1 private university in India · NIRF 2025: #69 among universities', 'https://shooliniuniversity.com/', 'https://shooliniuniversity.com/shoolini-university-fee-structure', 'Fees shown are for students from outside Himachal Pradesh (HP and J&K domicile fees are lower): 2 semesters of the 2026-27 fee, before scholarships. Tuition rises 5% a year; a refundable ₹10,000 academic security deposit is charged once. Shoolini’s website now shows the 2027-28 fees, which are higher; ask our counsellor for the fee of your session.', 'images/uni-shoolini.jpg', 'Shoolini University campus, Solan. Photo: Dreamz abhi, CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Sholini_university_campus_2.jpg', 4.5, 42, 54, 'Median package (UG 4-year, NIRF 2026 data, 2024-25 batch)', 'Median (UG 4-yr)', NULL, 'From shooliniuniversity.com: 900+ unique recruiters and 5000+ placements across all disciplines (recruiters include Airtel, HDFC Bank, Kotak Bank, Nestle, Genpact, Decathlon, Jio and Zomato). The highest recorded package is ₹42 LPA (B.Tech CSE, at Algo8), as stated on the university’s B.Tech CSE pages. From Shoolini’s official NIRF 2026 data (2024-25 graduates): 4-year UG median ₹4.5 LPA with 191 of 356 placed (54%); 2-year PG median ₹4.8 LPA with 290 of 441 placed; 3-year UG median ₹3.5 LPA. Many other graduates went for higher studies.', 'https://shooliniuniversity.com/nirf', 'Admission is on merit or on entrance scores (SAT India, JEE Main, CUET, NEET, CAT, MAT); Shoolini also runs its own SU-SAT test for select courses. Apply online and pay the application fee; there are three admission rounds a year, and a firm offer is possible on NEET, JEE, CLAT or SAT scores before board results. Enrolment is confirmed by paying the first-semester fee. About 500 merit, need or merit-cum-need scholarships (10% to 100% tuition waiver) are given each year.', 2),
  ('bennett', 'Bennett University', 'Greater Noida', 'Delhi NCR', 'Uttar Pradesh', 'Private', 2016, 0, 'Established by The Times Group', 'https://www.bennett.edu.in/', 'https://www.bennett.edu.in/admission/fee-structure/', 'Year-1 tuition from the official 2026-27 fee structure. A one-time registration fee (₹45,000 for most programmes), hostel (from ₹1,70,000 a year) and other charges are extra. Fees are subject to revision as per university policy.', 'images/uni-bennett.jpg', 'Bennett University campus, Greater Noida (aerial). Photo: Rohitsoniverma, CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:BU_DRONE_IMAGE_-2.jpg', 11.1, 62, NULL, 'Average package (B.Tech, 2025)', 'Avg. (B.Tech 2025)', 'Highest package (domestic, 2025)', 'Bennett’s website could not be read by our system, so these 2025 figures are as reported by Shiksha: highest domestic package ₹62 LPA and B.Tech average ₹11.1 LPA. An international offer of ₹1.37 Crore (2023) is also reported. Confirm with Bennett’s official placement report.', 'https://www.shiksha.com/university/bennett-university-greater-noida-48472/placement', NULL, 3),
  ('online-manipal', 'Manipal University Jaipur (MUJ) – Online', 'Online', 'Online', 'Pan India', 'Private', 2011, 1, 'Online degrees from Manipal University Jaipur, NAAC A+ accredited', 'https://www.onlinemanipal.com/', 'https://www.onlinemanipal.com/institution/manipal-university-jaipur', 'Online programmes. Fee shown = total programme fee ÷ years (MBA ₹1,84,000 over 2 years; BBA and BCA ₹1,44,000 over 3 years; MCA ₹1,64,000 over 2 years; B.Com ₹1,05,000 over 3 years). Some specialisations cost less; a ₹500 application fee applies; discounts for paying the full fee upfront. Confirm the current fee with Online Manipal before applying.', 'images/uni-muj.jpg', 'Manipal University Jaipur campus. Photo: Aditya Kumar / Unsplash', 'https://unsplash.com/photos/white-concrete-building-under-blue-sky-during-daytime-RUPpRqsNjHk', NULL, NULL, NULL, NULL, NULL, NULL, 'Online degree programme: Online Manipal offers placement assistance (job portal, career workshops), but no highest or average package is published for online learners.', 'https://www.onlinemanipal.com/', NULL, 4),
  ('smu-online', 'Sikkim Manipal University (SMU) – Online', 'Online', 'Online', 'Pan India', 'Private', 1995, 1, 'Online degrees from Sikkim Manipal University through Online Manipal, NAAC A+ accredited', 'https://www.onlinemanipal.com/institution/sikkim-manipal-university', 'https://www.onlinemanipal.com/institution/sikkim-manipal-university', 'Online programmes. Fee shown = total programme fee ÷ years (MBA ₹1,20,000 over 2 years; MCA ₹1,10,000 over 2 years; BBA ₹90,000 over 3 years; B.Com ₹75,000 over 3 years; M.Com and MA ₹75,000 over 2 years). A ₹500 application fee applies; discounts for paying the full fee upfront. BCA is offered too, but its published fee was inconsistent, so ask a counsellor. Confirm the current fee with Online Manipal before applying.', 'images/uni-smu.jpg', 'Sikkim Manipal Institute of Technology gate, Majitar (part of Sikkim Manipal University). Photo: Krushna Sundar, CC BY 3.0', 'https://commons.wikimedia.org/wiki/File:SIKKIM_MANIPAL_INSTITUTE_OF_TECHNOLOGY_-_panoramio.jpg', NULL, NULL, NULL, NULL, NULL, NULL, 'Online degree programme: Online Manipal offers placement assistance (job portal, career workshops), but no highest or average package is published for online learners.', 'https://www.onlinemanipal.com/', NULL, 5);

INSERT INTO `university_approvals` (`university_id`, `approval`, `sort_order`) VALUES
  ('lpu', 'UGC', 1),
  ('lpu', 'NAAC A++', 2),
  ('lpu', 'BCI', 3),
  ('lpu', 'PCI', 4),
  ('lpu', 'COA', 5),
  ('lpu', 'NCTE', 6),
  ('lpu', 'NBA', 7),
  ('shoolini', 'UGC', 1),
  ('shoolini', 'NAAC A+', 2),
  ('shoolini', 'BCI', 3),
  ('shoolini', 'PCI', 4),
  ('shoolini', 'NBA', 5),
  ('bennett', 'UGC', 1),
  ('online-manipal', 'UGC-entitled', 1),
  ('online-manipal', 'NAAC A+', 2),
  ('smu-online', 'UGC-entitled', 1),
  ('smu-online', 'NAAC A+', 2);

INSERT INTO `university_exams` (`university_id`, `exam_name`, `sort_order`) VALUES
  ('lpu', 'LPUNEST', 1);

INSERT INTO `university_courses` (`university_id`, `course_name`, `first_year_fee`, `sort_order`) VALUES
  ('lpu', 'B.Tech', 320000, 1),
  ('lpu', 'MBA', 440000, 2),
  ('lpu', 'BBA', 160000, 3),
  ('lpu', 'BCA', 160000, 4),
  ('shoolini', 'B.Tech', 253000, 1),
  ('shoolini', 'MBA', 433500, 2),
  ('shoolini', 'BBA', 117500, 3),
  ('shoolini', 'BCA', 154000, 4),
  ('shoolini', 'MCA', 178500, 5),
  ('shoolini', 'B.Com', 150500, 6),
  ('shoolini', 'B.Sc', 181000, 7),
  ('shoolini', 'B.Pharm', 193000, 8),
  ('shoolini', 'BA', 140000, 9),
  ('shoolini', 'BA LLB', 156000, 10),
  ('shoolini', 'LLB', 145000, 11),
  ('shoolini', 'B.Des', 239500, 12),
  ('bennett', 'B.Tech', 380000, 1),
  ('bennett', 'BBA', 308000, 2),
  ('bennett', 'BCA', 180000, 3),
  ('bennett', 'BA LLB', 360000, 4),
  ('bennett', 'B.Des', 550000, 5),
  ('bennett', 'B.Sc', 175000, 6),
  ('bennett', 'BA', 325000, 7),
  ('bennett', 'LLM', 150000, 8),
  ('online-manipal', 'MBA', 92000, 1),
  ('online-manipal', 'BBA', 48000, 2),
  ('online-manipal', 'BCA', 48000, 3),
  ('online-manipal', 'MCA', 82000, 4),
  ('online-manipal', 'B.Com', 35000, 5),
  ('smu-online', 'MBA', 60000, 1),
  ('smu-online', 'MCA', 55000, 2),
  ('smu-online', 'BBA', 30000, 3),
  ('smu-online', 'B.Com', 25000, 4),
  ('smu-online', 'M.Com', 37500, 5),
  ('smu-online', 'MA', 37500, 6);

INSERT INTO `university_facts` (`university_id`, `label`, `value`, `sort_order`) VALUES
  ('lpu', 'NAAC grade', 'A++ (CGPA 3.68)', 1),
  ('lpu', 'ARIIA (innovation)', '3rd in India', 2),
  ('lpu', 'Students', '30,000+ incl. 3,000+ international', 3),
  ('lpu', 'Total programmes at the university', '150+ across 40+ disciplines', 4),
  ('lpu', 'Recruiters', '2,225+', 5),
  ('lpu', 'Avg. of top 25% placed', '₹10.23 LPA', 6),
  ('lpu', 'Campus address', 'Jalandhar-Delhi G.T. Road, Phagwara, Punjab 144411', 7),
  ('lpu', 'LPU helpline', '01824-517000 / 01824-404404', 8),
  ('shoolini', 'NAAC grade', 'A+', 1),
  ('shoolini', 'THE World University Rankings 2027', 'No.3 in India (451-500 globally)', 2),
  ('shoolini', 'NIRF 2025 Pharmacy', '#44 in India', 3),
  ('shoolini', 'Total programmes at the university', '150+', 4),
  ('shoolini', 'Research', '1,900+ patents filed; 250+ international collaborations', 5),
  ('shoolini', 'Recruiters', '900+', 6),
  ('shoolini', 'Campus address', 'Solan-Oachghat-Kumarhatti Highway, Bajhol, Himachal Pradesh 173229', 7),
  ('shoolini', 'Admissions helpline', '+91 70180 07000 · admissions@shooliniuniversity.com', 8);

INSERT INTO `news` (`title`, `tag`, `date_label`, `university_id`, `sort_order`) VALUES
  ('Admission Session 2027-28: apply to Lovely Professional University (LPU) through Uni Edutech counsellors', 'Admission 2027-28', '10 Oct 2026', 'lpu', 1),
  ('Admission Session 2027-28: Shoolini University applications with free counselling', 'Admission 2027-28', '10 Oct 2026', 'shoolini', 2),
  ('Admission Session 2027-28: Bennett University programmes now on Uni Edutech', 'Admission 2027-28', '10 Oct 2026', 'bennett', 3),
  ('Online MBA, BBA, BCA, MCA and B.Com from Manipal University Jaipur through Online Manipal', 'Online Degrees', '18 Dec 2026', 'online-manipal', 4),
  ('Online MBA, MCA, BBA, B.Com, M.Com and MA from Sikkim Manipal University through Online Manipal', 'Online Degrees', '18 Dec 2026', 'smu-online', 5);

SET FOREIGN_KEY_CHECKS = 1;
