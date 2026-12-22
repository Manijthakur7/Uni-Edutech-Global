-- Uni Edutech admission website: database (MySQL 5.7+ / MariaDB 10.3+)
-- Generated 2026-12-22 09:17 UTC from includes/data.php. Import into an empty database.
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
  `official_url` VARCHAR(255) NULL,
  `papers_url` VARCHAR(255) NULL,
  `eligibility` TEXT NULL,
  `syllabus` TEXT NULL,
  `exam_pattern` TEXT NULL,
  `how_to_prepare` TEXT NULL,
  `previous_papers` TEXT NULL,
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
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `university_id` VARCHAR(40) NOT NULL,
  `course_name` VARCHAR(60) NOT NULL,
  `programme_name` VARCHAR(200) NULL,
  `years` DECIMAL(3,1) NULL,
  `first_year_fee` INT UNSIGNED NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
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
  ('tagline', 'Find the right university. We''ll handle the rest.'),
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
  ('arts', 'Arts & Humanities', '📚', 9),
  ('doctoral', 'Doctoral (Ph.D.)', '🎓', 10);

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
  ('LLB', 'Bachelor of Laws', 'law', 'PG', 3, 14),
  ('BA LLB', 'BA LLB (Integrated)', 'law', 'UG', 5, 15),
  ('LLM', 'Master of Laws', 'law', 'PG', 1, 16),
  ('B.Des', 'Bachelor of Design', 'design', 'UG', 4, 17),
  ('M.Des', 'Master of Design', 'design', 'PG', 2, 18),
  ('BCA', 'Bachelor of Computer Applications', 'computer', 'UG', 3, 19),
  ('MCA', 'Master of Computer Applications', 'computer', 'PG', 2, 20),
  ('BA', 'Bachelor of Arts', 'arts', 'UG', 3, 21),
  ('MA', 'Master of Arts', 'arts', 'PG', 2, 22),
  ('BBA LLB', 'BBA LLB (Integrated)', 'law', 'UG', 5, 23),
  ('PG Diploma', 'Post Graduate Diploma', 'computer', 'Diploma', 1, 24),
  ('Ph.D.', 'Doctor of Philosophy', 'doctoral', 'Doctorate', 3, 25),
  ('B.Arch', 'Bachelor of Architecture', 'design', 'UG', 5, 26),
  ('Pharm.D', 'Doctor of Pharmacy', 'medical', 'UG', 6, 27),
  ('BPT', 'Bachelor of Physiotherapy', 'medical', 'UG', 4.5, 28),
  ('Allied Health', 'Allied Health Sciences (Optometry, Radiology, Lab Technology and more)', 'medical', 'UG', 4, 29),
  ('BHMCT', 'Bachelor of Hotel Management and Catering Technology', 'management', 'UG', 4, 30),
  ('BFA', 'Bachelor of Fine Arts / Performing Arts', 'arts', 'UG', 4, 31),
  ('B.Ed (Integrated)', 'Integrated B.A. / B.Sc. B.Ed. (ITEP)', 'arts', 'UG', 4, 32),
  ('Diploma', 'Diploma (after 12th)', 'arts', 'Diploma', 1, 33),
  ('M.Pharm', 'Master of Pharmacy', 'medical', 'PG', 2, 34),
  ('MPT', 'Master of Physiotherapy', 'medical', 'PG', 2, 35),
  ('B.Ed', 'Bachelor of Education', 'arts', 'PG', 2, 36),
  ('B.P.Ed', 'Bachelor of Physical Education', 'arts', 'PG', 2, 37),
  ('B.Lib.I.Sc', 'Bachelor of Library and Information Sciences', 'arts', 'PG', 1, 38);

INSERT INTO `exams` (`id`, `name`, `full_name`, `stream_id`, `level`, `mode`, `apply_by`, `exam_date`, `result`, `official_url`, `papers_url`, `eligibility`, `syllabus`, `exam_pattern`, `how_to_prepare`, `previous_papers`, `sort_order`) VALUES
  ('jee-main', 'JEE Main', 'Joint Entrance Examination (Main)', 'engineering', 'National', 'Online (CBT)', 'Nov 2026', 'Jan & Apr 2027', 'Feb & Apr 2027', 'https://jeemain.nta.nic.in/', 'https://jeemain.nta.nic.in/', 'Class 12 (or equivalent) passed in the previous two years, or appearing in the exam year.
No age limit.
For B.E./B.Tech: Physics and Mathematics are compulsory, with Chemistry, Biology, Biotechnology or a technical vocational subject.
For NITs, IIITs and other centrally funded institutes you also need 75% in Class 12 (65% for SC/ST) or a place in the top 20 percentile of your board.
Private universities such as LPU also accept JEE Main scores for B.Tech admission.', 'Paper 1 (B.E./B.Tech): Physics, Chemistry and Mathematics from the Class 11 and 12 (NCERT) syllabus.
Physics: mechanics, thermodynamics, electrostatics, magnetism, optics, modern physics and experimental skills.
Chemistry: physical, organic and inorganic chemistry.
Mathematics: algebra, calculus, coordinate geometry, vectors and 3D geometry, trigonometry, statistics and probability.
Paper 2A (B.Arch) adds Aptitude and Drawing; Paper 2B (B.Planning) adds planning-based questions.
The official chapter-wise syllabus is in the NTA information bulletin.', 'Paper 1: 75 questions, 300 marks, 3 hours, computer-based test.
25 questions per subject: 20 multiple-choice and 5 numerical-value questions, all compulsory.
Marking: +4 for a correct answer, −1 for a wrong answer, 0 if not attempted.
Held in two sessions (January and April); your better score is used.
Paper 2A (B.Arch): Mathematics 25, Aptitude 50 and Drawing 2 questions, 400 marks.', 'Finish the NCERT Class 11 and 12 books first — most questions build directly on them.
Make a weekly plan that covers all three subjects, with one or two days for revision.
Practise numerical-value questions daily; there are no options to guess from.
Take full-length timed mock tests and analyse every mistake.
Solve the previous years’ papers released by NTA, shift by shift.', 'NTA publishes every shift’s question paper with its answer key on the official JEE Main website after the exam.
Free mock tests are available on NTA’s National Test Abhyas app.', 1),
  ('jee-advanced', 'JEE Advanced', 'Joint Entrance Examination (Advanced)', 'engineering', 'National', 'Online (CBT)', 'May 2027', 'May 2027', 'Jun 2027', 'https://jeeadv.ac.in/', 'https://jeeadv.ac.in/archive.html', 'You must be among the top candidates in JEE Main Paper 1 (about 2.5 lakh across all categories).
At most two attempts, in two consecutive years.
An upper age limit applies (relaxed for SC, ST and PwD candidates) — check the official brochure.
For IIT admission: 75% in Class 12 (65% for SC/ST/PwD) or a place in the top 20 percentile of your board.', 'Physics, Chemistry and Mathematics at Class 11–12 level, asked at a deeper, more conceptual level than JEE Main.
The official syllabus is published on the JEE Advanced website and differs slightly from JEE Main.', 'Two compulsory papers (Paper 1 and Paper 2), 3 hours each, computer-based, on the same day.
Each paper has separate Physics, Chemistry and Mathematics sections.
Question types and marking change every year: single-correct, multiple-correct (with partial marks), numerical and matching questions.
Negative marking applies to some question types.
Used for admission to the IITs.', 'Build strong concepts — JEE Advanced tests application, not memory.
Practise multi-concept and multiple-correct questions, and learn the partial-marking rules.
Solve the official past papers from the JEE Advanced archive in exam timing.
Prepare together with JEE Main: the same base, with more depth.', 'Official question papers and answer keys of past years are in the JEE Advanced archive.', 2),
  ('bitsat', 'BITSAT', 'BITS Admission Test', 'engineering', 'University', 'Online (CBT)', 'Apr 2027', 'May–Jun 2027', 'Jun 2027', 'https://www.bitsadmission.com/', 'https://www.bitsadmission.com/', 'Class 12 passed in the previous year, or appearing this year, with Physics, Chemistry and Mathematics (Biology for B.Pharm) and adequate English.
At least 75% aggregate in Physics, Chemistry and Mathematics (PCB for B.Pharm), with at least 60% in each subject.
First-rank holders of central and state boards get direct admission.', 'Physics, Chemistry and Mathematics (or Biology) at NCERT Class 11–12 level.
English Proficiency: grammar, vocabulary, reading comprehension.
Logical Reasoning: verbal and non-verbal reasoning.', 'Computer-based, 3 hours, 130 questions.
Physics 30, Chemistry 30, English 10, Logical Reasoning 20, Mathematics or Biology 40.
Marking: +3 for a correct answer, −1 for a wrong answer.
12 bonus questions if you answer all 130 within time (you cannot then change earlier answers).
Held in two sessions; your better score is used.', 'Speed matters — about 1.4 minutes per question. Practise timed sectional tests.
Do not skip English and Logical Reasoning; they are easy marks.
Revise NCERT formulas and reactions daily.
Take the official BITS practice test before the exam.', 'BITS does not publish past papers. Registered candidates get an official practice test on the BITS admission website.', 3),
  ('mht-cet', 'MHT CET', 'Maharashtra Common Entrance Test', 'engineering', 'State', 'Online (CBT)', 'Feb 2027', 'Apr–May 2027', 'Jun 2027', 'https://cetcell.mahacet.org/', 'https://cetcell.mahacet.org/', 'Class 12 with Physics and Mathematics, plus Chemistry, Biotechnology, Biology or a technical vocational subject.
At least 45% in these subjects (40% for reserved categories of Maharashtra).
Maharashtra domicile for state-quota seats; all-India candidates can apply for the remaining seats.', 'PCM group: Physics, Chemistry and Mathematics; PCB group: Physics, Chemistry and Biology.
Based on the Maharashtra State Board syllabus — about 20% from Class 11 and 80% from Class 12.', 'Computer-based, 3 hours in two papers.
Paper 1: Mathematics, 50 questions of 2 marks each (90 minutes).
Paper 2: Physics 50 + Chemistry 50 questions of 1 mark each (90 minutes).
Total 200 marks. No negative marking.
PCB group: Biology (100 questions, 1 mark each) instead of Mathematics.', 'Use the Maharashtra State Board textbooks, especially Class 12.
There is no negative marking, so attempt every question.
Work on Mathematics speed — it carries 100 of the 200 marks.
Practise with the mock tests on the State CET Cell website.', 'The State CET Cell publishes question papers and answer keys on its official website.', 4),
  ('gate', 'GATE', 'Graduate Aptitude Test in Engineering', 'engineering', 'National', 'Online (CBT)', 'Oct 2026', 'Feb 2027', 'Mar 2027', 'https://gate2026.iitg.ac.in/', 'https://gate2026.iitg.ac.in/', 'Bachelor’s degree holders, and students in the third or higher year of an undergraduate degree.
Open to engineering, technology, architecture, science, commerce, arts and humanities students.
No age limit. You can write one paper or two papers from the allowed combinations.', 'About 30 subject papers, such as Computer Science (CS), Electronics (EC), Electrical (EE), Mechanical (ME), Civil (CE), Data Science & AI (DA) and Biotechnology (BT).
Every paper has a common General Aptitude section plus the subject syllabus published on the GATE website.', 'Computer-based, 3 hours, 65 questions, 100 marks.
General Aptitude: 10 questions (15 marks); subject: 55 questions (85 marks).
Question types: multiple-choice (MCQ), multiple-select (MSQ) and numerical-answer (NAT).
Negative marking only for MCQs: 1/3 mark for 1-mark questions, 2/3 mark for 2-mark questions.
Used for M.Tech admission, PSU jobs and scholarships; the score is valid for 3 years.', 'Follow your paper’s official syllabus subject by subject, using standard textbooks.
Practise with the on-screen virtual calculator used in the exam.
Do not ignore General Aptitude — 15 easy marks.
Solve at least the last 10 years’ papers for your subject.', 'Previous years’ question papers and answer keys are on the official GATE website of the organising IIT (it changes every year).', 5),
  ('neet-ug', 'NEET UG', 'National Eligibility cum Entrance Test (UG)', 'medical', 'National', 'Offline (Pen & Paper)', 'Mar 2027', 'May 2027', 'Jun 2027', 'https://neet.nta.nic.in/', 'https://neet.nta.nic.in/', 'Class 12 with Physics, Chemistry, Biology/Biotechnology and English.
At least 50% in Physics, Chemistry and Biology together (40% for SC/ST/OBC, 45% for PwD).
Minimum age 17 years by 31 December of the admission year. No upper age limit.
Needed for MBBS, BDS and AYUSH courses, and for B.Sc Nursing at many institutes.', 'Physics, Chemistry and Biology (Botany and Zoology) from the Class 11 and 12 (NCERT) syllabus.
The official syllabus is published by the National Medical Commission.', 'Pen-and-paper (OMR), 3 hours, 180 questions, 720 marks.
Physics 45, Chemistry 45 and Biology 90 questions, all compulsory.
Marking: +4 for a correct answer, −1 for a wrong answer.', 'Read the NCERT Biology books line by line — Biology carries half the marks.
Practise Physics numericals every day.
Revise Chemistry reactions and NCERT examples.
Take full mock tests on an OMR sheet in 3 hours.', 'NTA publishes the question paper and answer key on the official NEET website after the exam.', 6),
  ('cat', 'CAT', 'Common Admission Test', 'management', 'National', 'Online (CBT)', 'Sep 2026', 'Nov 2026', 'Jan 2027', 'https://iimcat.ac.in/', 'https://iimcat.ac.in/', 'Bachelor’s degree with at least 50% marks (45% for SC, ST and PwD) from a recognised university.
Final-year students can also apply.', 'Verbal Ability & Reading Comprehension (VARC): passages, para-jumbles, para summary, odd sentence out.
Data Interpretation & Logical Reasoning (DILR): sets on tables, charts, arrangements and games.
Quantitative Ability (QA): arithmetic, algebra, geometry, number system and modern maths.
The IIMs do not publish an official syllabus.', 'Computer-based, 120 minutes: three sections of 40 minutes each, in a fixed order.
About 68 questions in CAT 2025: VARC 24, DILR 22, QA 22.
Multiple-choice: +3 for a correct answer, −1 for a wrong answer. Type-in-the-answer questions have no negative marking.
Used by the IIMs and many other B-schools.', 'Read daily (editorials, long-form articles) to build reading speed.
Solve DILR sets every day; choosing which sets to attempt is a key skill.
Revise QA fundamentals and practise mixed-topic tests.
Take full mocks with the 40-minute section timing and review each one.', 'The IIMs do not publish full past papers. An official mock test is released on the CAT website before the exam.', 7),
  ('xat', 'XAT', 'Xavier Aptitude Test', 'management', 'National', 'Online (CBT)', 'Dec 2026', 'Jan 2027', 'Jan 2027', 'https://xatonline.in/', 'https://xatonline.in/', 'Bachelor’s degree in any discipline, or in the final year of one.', 'Verbal & Logical Ability, Decision Making, Quantitative Ability & Data Interpretation.
General Knowledge (current affairs and static GK).', 'Computer-based. Part 1 (about 170 minutes): Verbal & Logical Ability, Decision Making, and Quantitative Ability & Data Interpretation.
Part 2: General Knowledge, about 25 questions in a short separate slot.
About 95 questions in total.
Marking: +1 for a correct answer, −0.25 for a wrong answer; no negative marking in General Knowledge.
A small penalty applies for leaving many questions unanswered.
Used by XLRI and many other B-schools.', 'Decision Making is unique to XAT — practise business and ethical case questions.
Read regularly for the verbal section, which is often tough.
Keep up with current affairs for the GK section.
Take the official mock test and full-length mocks.', 'An official mock test is available on the XAT website.', 8),
  ('mat', 'MAT', 'Management Aptitude Test', 'management', 'National', 'Online / Paper', 'Rolling', 'Feb, May, Sep, Dec', 'Within 2 weeks', 'https://mat.aima.in/', 'https://mat.aima.in/', 'Bachelor’s degree in any discipline; final-year students can apply.', 'Language Comprehension, Intelligence & Critical Reasoning, Mathematical Skills, Data Analysis & Sufficiency, and Economic & Business Environment.', '150 questions (30 in each of 5 sections), 120 minutes.
Marking: +1 for a correct answer, −0.25 for a wrong answer.
Held several times a year, as a paper-based, computer-based or internet-based (from home) test.
The Economic & Business Environment section is not counted in the composite score.', 'Practise speed — about 48 seconds per question.
Focus on the four scored sections first.
Take timed mock tests and keep the negative marking in mind.', 'Sample papers and mock tests are on the official MAT (AIMA) website.', 9),
  ('cuet-ug', 'CUET UG', 'Common University Entrance Test (UG)', 'arts', 'National', 'Online (CBT)', 'Mar 2027', 'May–Jun 2027', 'Jul 2027', 'https://cuet.nta.nic.in/', 'https://cuet.nta.nic.in/', 'Class 12 passed or appearing. No age limit.
Each university sets its own programme eligibility (subjects and marks).', 'Languages: reading comprehension, vocabulary and grammar.
Domain subjects (e.g., Physics, Accountancy, History): based on the NCERT Class 12 syllabus.
General Test: general knowledge, current affairs, mental ability, numerical ability and logical reasoning.', 'Computer-based. Choose up to 5 subjects (languages, domain subjects and the General Test).
50 questions per test, all compulsory, 60 minutes per test.
Marking: +5 for a correct answer, −1 for a wrong answer.', 'Choose your subjects according to the programmes and universities you want.
Study the NCERT Class 12 books for your domain subjects.
Practise with NTA’s mock tests to get used to the computer-based format.', 'Mock tests and earlier papers are available from NTA on the official CUET website.', 10),
  ('clat', 'CLAT', 'Common Law Admission Test', 'law', 'National', 'Offline (Pen & Paper)', 'Nov 2026', 'Dec 2026', 'Dec 2026', 'https://consortiumofnlus.ac.in/', 'https://consortiumofnlus.ac.in/', 'CLAT UG: Class 12 with at least 45% (40% for SC/ST); students appearing in Class 12 can apply. No upper age limit.
CLAT PG (LL.M.): LL.B. with at least 50% (45% for SC/ST).', 'English Language, Current Affairs including General Knowledge, Legal Reasoning, Logical Reasoning and Quantitative Techniques.
All sections are passage-based.', 'CLAT UG: 120 questions, 120 marks, 2 hours, pen-and-paper.
Marking: +1 for a correct answer, −0.25 for a wrong answer.
Used for admission to the National Law Universities and many private law schools.', 'Read a national newspaper every day for current affairs and reading speed.
Practise passage-based legal reasoning — apply the given principle, not outside knowledge.
Solve the Consortium’s previous papers in 2 hours.', 'The Consortium of NLUs publishes previous question papers on its official website.', 11),
  ('nid-dat', 'NID DAT', 'NID Design Aptitude Test', 'design', 'National', 'Offline', 'Nov 2026', 'Jan 2027', 'Mar 2027', 'https://admissions.nid.edu/', 'https://admissions.nid.edu/', 'B.Des: Class 12 passed or appearing, in any stream. An age limit applies (relaxed for reserved categories).
M.Des: a bachelor’s degree.', 'There is no fixed syllabus. The test checks drawing and sketching, visualisation, observation, creativity, colour sense and design awareness, plus general knowledge.', 'Two stages: DAT Prelims, a written test of design aptitude with objective and subjective questions.
DAT Mains for shortlisted candidates: studio test and interview or portfolio review.', 'Sketch every day — people, objects and spaces from observation.
Practise creative and visual-thinking exercises against the clock.
Follow design, art and current affairs news.', 'Check NID’s admissions portal for sample questions and the latest admission brochure.', 12);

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
  ('BA', 'CUET UG', 1),
  ('BBA LLB', 'CLAT', 1),
  ('M.Pharm', 'GATE', 1);

INSERT INTO `cities` (`name`, `image`, `sort_order`) VALUES
  ('Jalandhar', 'images/hero-lpu.jpg', 1),
  ('Solan', 'images/uni-shoolini.jpg', 2),
  ('Delhi NCR', 'images/uni-bennett.jpg', 3),
  ('Online', 'images/uni-muj.jpg', 4);

INSERT INTO `universities` (`id`, `name`, `city`, `city_group`, `state`, `type`, `established`, `is_online`, `ranking`, `website`, `fee_source`, `fee_note`, `image`, `photo_credit_text`, `photo_credit_url`, `placement_avg`, `placement_high`, `placement_pct`, `placement_avg_label`, `placement_avg_short`, `placement_high_label`, `placement_note`, `placement_source`, `admission_note`, `sort_order`) VALUES
  ('lpu', 'Lovely Professional University (LPU)', 'Phagwara', 'Jalandhar', 'Punjab', 'Private', 2005, 0, 'NIRF 2025: #31 among universities · THE World University Rankings 2027: 4th in India', 'https://www.lpu.in/', 'https://www.lpu.in/programmes/regular/12th', 'All 154 regular programmes open after 12th (lpu.in/programmes/regular/12th) and all 98 programmes open after graduation (lpu.in/programmes/all/graduation), as listed in December 2026. LPU publishes fees per semester; first-year fee shown = 2 semesters, before LPUNEST and other scholarships. Exam fee (₹5,000 per semester) and hostel are extra. LPU currently shows its Admission 2026 fees and says the 2027 fees will be updated soon.', 'images/hero-lpu.jpg', 'LPU campus, Phagwara. Photo: Dhiraj Chouhan / Unsplash', 'https://unsplash.com/', 7.4, 250, 86, 'Median package (UG 4-year, NIRF 2025 data, 2023-24 batch)', 'Median (UG 4-yr)', NULL, 'From lpu.in/placements.php: 3000+ LPU students secured packages of ₹10 Lakh to ₹2.5 Crore (batches 2021 to 2026); the average salary of the top 25% placed students is ₹10.23 Lakh; 2225+ recruiters and 6000+ offers from Fortune 500 companies. The LPU home page also mentions packages of up to ₹3 Crore (overseas). LPU does not publish an overall average package. Median ₹7.4 LPA and 86% placed (4,417 of 5,150) are for 4-year UG graduates of 2023-24, from LPU’s NIRF 2025 data as reported by Collegedunia; the 2-year PG median was ₹6.3 LPA (we could not open the NIRF file itself).', 'https://www.lpu.in/placements.php', 'LPUNEST (LPU National Entrance and Scholarship Test) decides eligibility and scholarship for most programmes; it can be taken online from home or at a test centre. JEE Main and CUET scores are also accepted for some programmes. A typical B.Tech requirement is 60% in 10+2 with Physics, Mathematics and English. Scholarships of 30% to 50% of the programme fee are given on LPUNEST score, and on 10+2 marks (75% and above); 7 out of 10 students get a scholarship. A seat can be reserved provisionally with ₹10,000, adjusted against the semester fee.', 1),
  ('shoolini', 'Shoolini University', 'Solan', 'Solan', 'Himachal Pradesh', 'Private', 2009, 0, 'QS World University Rankings 2027: #452 globally, No.1 private university in India · NIRF 2025: #69 among universities', 'https://shooliniuniversity.com/', 'https://shooliniuniversity.com/shoolini-university-fee-structure', 'Fees shown are for students from outside Himachal Pradesh (HP and J&K domicile fees are lower): 2 semesters of the official 2027-28 fee (non-HP), before scholarships. For “with Specialisations” programmes the lowest specialisation fee is shown. A refundable ₹10,000 academic security deposit is charged once. Programmes without a fee are not yet in Shoolini’s fee table; ask our counsellor.', 'images/uni-shoolini.jpg', 'Shoolini University campus, Solan. Photo: Dreamz abhi, CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Sholini_university_campus_2.jpg', 4.5, 42, 54, 'Median package (UG 4-year, NIRF 2026 data, 2024-25 batch)', 'Median (UG 4-yr)', NULL, 'From shooliniuniversity.com: 900+ unique recruiters and 5000+ placements across all disciplines (recruiters include Airtel, HDFC Bank, Kotak Bank, Nestle, Genpact, Decathlon, Jio and Zomato). The highest recorded package is ₹42 LPA (B.Tech CSE, at Algo8), as stated on the university’s B.Tech CSE pages. From Shoolini’s official NIRF 2026 data (2024-25 graduates): 4-year UG median ₹4.5 LPA with 191 of 356 placed (54%); 2-year PG median ₹4.8 LPA with 290 of 441 placed; 3-year UG median ₹3.5 LPA. Many other graduates went for higher studies.', 'https://shooliniuniversity.com/nirf', 'Admission is on merit or on entrance scores (SAT India, JEE Main, CUET, NEET, CAT, MAT); Shoolini also runs its own SU-SAT test for select courses. Apply online and pay the application fee; there are three admission rounds a year, and a firm offer is possible on NEET, JEE, CLAT or SAT scores before board results. Enrolment is confirmed by paying the first-semester fee. About 500 merit, need or merit-cum-need scholarships (10% to 100% tuition waiver) are given each year.', 2),
  ('bennett', 'Bennett University', 'Greater Noida', 'Delhi NCR', 'Uttar Pradesh', 'Private', 2016, 0, 'Established by The Times Group', 'https://www.bennett.edu.in/', 'https://www.bennett.edu.in/admission/fee-structure/', 'Year-1 tuition from the official 2026-27 fee structure where shown; for other programmes ask our counsellor for the latest fee. A one-time registration fee (₹45,000 for most programmes), hostel (from ₹1,70,000 a year) and other charges are extra. Fees are subject to revision as per university policy.', 'images/uni-bennett.jpg', 'Bennett University campus, Greater Noida (aerial). Photo: Rohitsoniverma, CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:BU_DRONE_IMAGE_-2.jpg', 11.1, 62, NULL, 'Average package (B.Tech, 2025)', 'Avg. (B.Tech 2025)', 'Highest package (domestic, 2025)', 'Bennett’s website could not be read by our system, so these 2025 figures are as reported by Shiksha: highest domestic package ₹62 LPA and B.Tech average ₹11.1 LPA. An international offer of ₹1.37 Crore (2023) is also reported. Confirm with Bennett’s official placement report.', 'https://www.shiksha.com/university/bennett-university-greater-noida-48472/placement', NULL, 3),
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

INSERT INTO `university_courses` (`university_id`, `course_name`, `programme_name`, `years`, `first_year_fee`, `sort_order`) VALUES
  ('lpu', 'B.Tech', 'B.Tech. (Computer Science and Engineering)', 4, 320000, 1),
  ('lpu', 'B.Tech', 'B.Tech. (Electronics and Communication Engineering)', 4, 280000, 2),
  ('lpu', 'B.Tech', 'B.Tech. (Electrical Engineering)', 4, 280000, 3),
  ('lpu', 'B.Tech', 'B.Tech. (Civil Engineering)', 4, 280000, 4),
  ('lpu', 'B.Tech', 'B.Tech. (ME - Mechatronics)', 4, 280000, 5),
  ('lpu', 'B.Tech', 'B.Tech. (Automobile Engineering)', 4, 280000, 6),
  ('lpu', 'B.Tech', 'B.Tech. (Chemical Engineering)', 4, 280000, 7),
  ('lpu', 'B.Tech', 'B.Tech. (Aerospace Engineering)', 4, 280000, 8),
  ('lpu', 'B.Tech', 'B.Tech. (Biomedical Engineering)', 4, 280000, 9),
  ('lpu', 'B.Tech', 'B.Tech. (Food Technology)', 4, 280000, 10),
  ('lpu', 'B.Tech', 'B.Tech. (Mechanical Engineering)', 4, 280000, 11),
  ('lpu', 'B.Tech', 'B.Tech. (Electrical and Electronics Engineering)', 4, 280000, 12),
  ('lpu', 'B.Tech', 'B.Tech. (Biotechnology)', 4, 280000, 13),
  ('lpu', 'B.Tech', 'B.Tech. (CSE - AI and System Design) with Global Tech Immersion', 4, 900000, 14),
  ('lpu', 'B.Tech', 'B.Tech. (Hons.) (CSE - AI and Cyber Security) in tie-up with CompTIA', 4, 400000, 15),
  ('lpu', 'B.Tech', 'B.Tech. (Hons.) (CSE- Data Science and Data Engineering) in tie-up with TransOrg Analytics', 4, 400000, 16),
  ('lpu', 'B.Tech', 'B.Tech (CSE - AI and Data Analytics) in tie-up with Quantiphi', 4, 360000, 17),
  ('lpu', 'B.Tech', 'B.Tech. (CSE - AI and Software Product Engineering) in tie-up with Kalvium', 4, 400000, 18),
  ('lpu', 'B.Tech', 'B.Tech. (CSE - AI and Data Engineering) in tie-up with Futurense', 4, 400000, 19),
  ('lpu', 'B.Tech', 'B.Tech. (ECE - Semiconductor and VLSI Design) in tie-up with Tru-Chip and FutureWiz', 4, 360000, 20),
  ('lpu', 'B.Tech', 'B.Tech. (CSE - Generative Artificial Intelligence) [Gen AI] in tie-up with Microsoft', 4, 400000, 21),
  ('lpu', 'B.Tech', 'B.Tech. (CSE - Artificial Intelligence and Fintech) in tie-up with Paytm', 4, 400000, 22),
  ('lpu', 'B.Tech', 'B.Tech. (CSE - Artificial Intelligence and DevOps) in tie-up with Xebia', 4, 400000, 23),
  ('lpu', 'B.Tech', 'B.Tech. (Civil Engineering - AI and ML)', 4, 280000, 24),
  ('lpu', 'B.Tech', 'B.Tech. (EE - Artificial Intelligence)', 4, 280000, 25),
  ('lpu', 'B.Tech', 'B.Tech. (ECE - Semiconductor and Chip Design)', 4, 320000, 26),
  ('lpu', 'B.Tech', 'B.Tech. (ECE - Artificial Intelligence and Automation)', 4, 360000, 27),
  ('lpu', 'B.Tech', 'B.Tech. (CSE - Computer Science and Business Systems)', 4, 320000, 28),
  ('lpu', 'B.Tech', 'B.Tech. (Genetics and Artificial Intelligence)', 4, 400000, 29),
  ('lpu', 'B.Tech', 'B.Tech. (CSE - Artificial Intelligence and Data Science)', 4, 400000, 30),
  ('lpu', 'B.Tech', 'B.Tech. (CSE - Artificial Intelligence and Robotics)', 4, 400000, 31),
  ('lpu', 'B.Tech', 'B.Tech. (CSE - Artificial Intelligence and Machine Learning)', 4, 400000, 32),
  ('lpu', 'B.Tech', 'B.Tech. (CSE - Artificial Intelligence and Cloud Computing)', 4, 400000, 33),
  ('lpu', 'B.Tech', 'B.Tech. (ME - Artificial Intelligence and Machine Learning)', 4, 280000, 34),
  ('lpu', 'B.Tech', 'B.Tech. (Robotics and Automation)', 4, 360000, 35),
  ('lpu', 'B.Tech', 'B.Tech. (CSE - Data Science with ML)', 4, 360000, 36),
  ('lpu', 'B.Tech', 'B.Tech. (Automobile Engineering) [2+2 with international credit transfer option]', 4, 280000, 37),
  ('lpu', 'B.Tech', 'B.Tech. (Mechanical Engineering) [2+2 with International Credit Transfer Option]', 4, 280000, 38),
  ('lpu', 'B.Tech', 'B.Tech. (ME - Mechatronics) [2+2 with International Credit Transfer Option]', 4, 280000, 39),
  ('lpu', 'B.Tech', 'B.Tech. (Civil Engineering) [2+2 with International Credit Transfer Option]', 4, 280000, 40),
  ('lpu', 'B.Tech', 'B Tech (Biotechnology) [2+2 with international credit transfer option]', 4, 280000, 41),
  ('lpu', 'B.Tech', 'B Tech (CSE) [2+2 with international credit transfer option]', 4, 320000, 42),
  ('lpu', 'B.Tech', 'B Tech (ECE) [2+2 with international credit transfer option]', 4, 280000, 43),
  ('lpu', 'B.Tech', 'Integrated B.Tech - M.Tech (Urban and Regional Planning)', 5, 180000, 44),
  ('lpu', 'BCA', 'BCA (Hons.)/ (Hons. with Research)', 3, 180000, 45),
  ('lpu', 'BCA', 'BCA (Bachelor of Computer Applications)', 3, 180000, 46),
  ('lpu', 'BCA', 'BCA (Artificial Intelligence and Machine Learning) in tie-up with IBM', 3, 240000, 47),
  ('lpu', 'BCA', 'BCA (Data Science) in tie-up with IBM', 3, 240000, 48),
  ('lpu', 'BCA', 'BCA (Cyber Security) in tie-up with CompTIA', 3, 240000, 49),
  ('lpu', 'BCA', 'BCA (Artificial Intelligence and Data Analytics)', 3, 240000, 50),
  ('lpu', 'BCA', 'BCA (AI and Robotics)', 3, 240000, 51),
  ('lpu', 'BCA', 'BCA (AI and Cloud Computing)', 3, 240000, 52),
  ('lpu', 'BBA', 'BBA (Bachelor of Business Administration)', 3, 180000, 53),
  ('lpu', 'BBA', 'BBA (Hons.) (Technology and Management) with Global Immersion', 4, 700000, 54),
  ('lpu', 'BBA', 'BBA (Fintech and Artificial Intelligence) in tie-up with Paytm', 3, 240000, 55),
  ('lpu', 'BBA', 'BBA (International Accounting) Integrated With UK-ACCA', 3, 240000, 56),
  ('lpu', 'BBA', 'BBA (Corporate Finance) Integrated with US CPA', 3, 240000, 57),
  ('lpu', 'BBA', 'BBA (Financial Markets) in tie-up with NSE Academy', 3, 240000, 58),
  ('lpu', 'BBA', 'BBA (Business Analytics) in tie-up with Institute of Analytics', 3, 240000, 59),
  ('lpu', 'BBA', 'BBA (International Finance) Integrated With US-CMA', 3, 240000, 60),
  ('lpu', 'BBA', 'BBA (Artificial Intelligence and Machine Learning)', 3, 240000, 61),
  ('lpu', 'BBA', 'BBA (Tourism, Hospitality and Event Management)', 3, 180000, 62),
  ('lpu', 'BBA', 'BBA (Digital Marketing and Artificial Intelligence)', 3, 240000, 63),
  ('lpu', 'BBA', 'BBA (Cargo, Logistics and Supply Chain Management)', 3, 180000, 64),
  ('lpu', 'BBA', 'BBA (Airlines and Airport Management)', 3, 180000, 65),
  ('lpu', 'BBA', 'BBA [2+2 with International Credit Transfer Option]', 3, 180000, 66),
  ('lpu', 'BBA', 'BBA (Hons.)/ (Hons. with Research)', 4, 180000, 67),
  ('lpu', 'BBA', 'Integrated BBA - MBA', 5, 240000, 68),
  ('lpu', 'B.Com', 'B.Com. (Bachelor of Commerce)', 3, 180000, 69),
  ('lpu', 'B.Com', 'B.Com. (International Accounting) with UK-ACCA', 3, 220000, 70),
  ('lpu', 'B.Com', 'B.Com. (Corporate Finance) Integrated with US CPA', 3, 220000, 71),
  ('lpu', 'B.Com', 'B.Com. (Fintech and Artificial Intelligence) in tie-up with Paytm', 3, 220000, 72),
  ('lpu', 'B.Com', 'B.Com. (Management Accounting and International Finance) Integrated with US-CMA', 3, 220000, 73),
  ('lpu', 'B.Com', 'B.Com. [2+2 with International Credit Transfer Option]', 3, 180000, 74),
  ('lpu', 'B.Com', 'B.Com. (Hons.)/ (Hons. with Research)', 4, 180000, 75),
  ('lpu', 'B.Des', 'B.Design (UI/UX)', 4, 280000, 76),
  ('lpu', 'B.Des', 'B.Design (Animation and VFX)', 4, 280000, 77),
  ('lpu', 'B.Des', 'B.Design (Interior and Furniture)', 4, 280000, 78),
  ('lpu', 'B.Des', 'B.Design (Product and Industrial)', 4, 280000, 79),
  ('lpu', 'B.Des', 'B.Design (Fashion)', 4, 280000, 80),
  ('lpu', 'B.Des', 'B.Design (Film and TV Production)', 4, 180000, 81),
  ('lpu', 'B.Des', 'B.Design (Graphics)', 4, 280000, 82),
  ('lpu', 'B.Des', 'B.Design (Gaming)', 4, 280000, 83),
  ('lpu', 'B.Des', 'B Design (Fashion) [2+2 with international credit transfer option]', 4, 280000, 84),
  ('lpu', 'B.Arch', 'B.Architecture (Bachelor of Architecture)', 5, 240000, 85),
  ('lpu', 'B.Sc', 'B.Sc. (Biotechnology)', 3, 180000, 86),
  ('lpu', 'B.Sc', 'B.Sc. (Microbiology)', 3, 180000, 87),
  ('lpu', 'B.Sc', 'B.Sc. (Economics)', 3, 180000, 88),
  ('lpu', 'B.Sc', 'B.Sc. (Hotel and Hospitality Management)', 3, 180000, 89),
  ('lpu', 'B.Sc', 'B.Sc. (Fashion Design)', 3, 280000, 90),
  ('lpu', 'B.Sc', 'B.Sc. (Gaming Design)', 3, 280000, 91),
  ('lpu', 'B.Sc', 'B.Sc. (Graphics Design)', 4, 280000, 92),
  ('lpu', 'B.Sc', 'B.Sc. (Interior and Furniture Design)', 3, 280000, 93),
  ('lpu', 'B.Sc', 'B.Sc. (Animation and VFX Design)', 3, 280000, 94),
  ('lpu', 'B.Sc', 'B.Sc. (Health and Physical Education)', 3, 120000, 95),
  ('lpu', 'B.Sc', 'B.Sc. (Film and TV Production)', 3, 180000, 96),
  ('lpu', 'B.Sc', 'B.Sc. (Forensic Sciences)', 3, 180000, 97),
  ('lpu', 'B.Sc', 'B.Sc. (Food Technology)', 3, 180000, 98),
  ('lpu', 'B.Sc', 'B.Sc. (Zoology)', 3, 120000, 99),
  ('lpu', 'B.Sc', 'B.Sc. (Chemistry)', 3, 120000, 100),
  ('lpu', 'B.Sc', 'B.Sc. (Physics)', 3, 120000, 101),
  ('lpu', 'B.Sc', 'B.Sc. (Mathematics)', 3, 120000, 102),
  ('lpu', 'B.Sc', 'B.Sc. (Information Technology)', 3, 180000, 103),
  ('lpu', 'B.Sc', 'B.Sc. (Computer Science - Cyber Security) in tie-up with CompTIA', 3, 240000, 104),
  ('lpu', 'B.Sc', 'B.Sc. (Public Policy) in tie-up with CRISP (Centre for Research in Schemes and Policies)', 3, 120000, 105),
  ('lpu', 'B.Sc', 'B.Sc. (Culinary Arts)', 3, 240000, 106),
  ('lpu', 'B.Sc', 'B.Sc. (Clinical Embryology)', 4, 240000, 107),
  ('lpu', 'B.Sc', 'B.Sc. (Airlines, Tourism and Hospitality)', 3, 180000, 108),
  ('lpu', 'B.Sc', 'B.Sc. (IT) [2+2 with International Credit Transfer Option]', 3, 180000, 109),
  ('lpu', 'B.Sc', 'B.Sc. (Hons.)/ (Hons with Research) Economics', 4, 180000, 110),
  ('lpu', 'B.Sc', 'B.Sc. (Hons.)/ (Hons with Research) Forensic Sciences', 4, 180000, 111),
  ('lpu', 'B.Sc', 'B.Sc. (Hons.)/ (Hons with Research) Biotechnology', 4, 180000, 112),
  ('lpu', 'B.Sc', 'B.Sc. (Hons.)/ (Hons with Research) Microbiology', 4, 180000, 113),
  ('lpu', 'B.Sc', 'B.Sc. (Hons.)/ (Hons with Research) Food Technology', 4, 180000, 114),
  ('lpu', 'B.Sc', 'B.Sc. (Hons.)/ (Hons with Research) Zoology', 4, 120000, 115),
  ('lpu', 'B.Sc', 'B.Sc. (Hons.)/ (Hons with Research) Physics', 4, 120000, 116),
  ('lpu', 'B.Sc', 'B.Sc. (Hons.)/ (Hons with Research) Chemistry', 4, 120000, 117),
  ('lpu', 'B.Sc', 'B.Sc. (Hons.)/ (Hons with Research) Mathematics', 4, 120000, 118),
  ('lpu', 'B.Sc', 'B.Sc. (Hons.) Agriculture', 4, 240000, 119),
  ('lpu', 'BA', 'Bachelor of Arts (B.A.)', 3, 120000, 120),
  ('lpu', 'BA', 'B.A. (Social Sciences)', 3, 120000, 121),
  ('lpu', 'BA', 'Bachelor of Social Work (BSW)', 3, 120000, 122),
  ('lpu', 'BA', 'B.A. (Journalism and Mass Communication)', 3, 180000, 123),
  ('lpu', 'BA', 'B.A. (Fine Arts)', 3, 120000, 124),
  ('lpu', 'BA', 'B.A. (Music Vocal)', 3, 120000, 125),
  ('lpu', 'BA', 'B.A. (Theatre)', 3, 120000, 126),
  ('lpu', 'BA', 'Bachelor of Physical Education and Sports (BPES)', 3, 120000, 127),
  ('lpu', 'BA', 'Bachelor of Psychology (B.Psy)', 4, 180000, 128),
  ('lpu', 'BA', 'Bachelor in Clinical Psychology (B.Clin. Psy) with Rehabilitation Council Of India (RCI Approved)', 4, 400000, 129),
  ('lpu', 'BA', 'B.A. (Hons.)/ (Hons. with Research)', 4, 120000, 130),
  ('lpu', 'BA', 'Bachelor of Social Work (Hons.)/ (Hons with Research)', 4, 120000, 131),
  ('lpu', 'BFA', 'BPA (Music Vocal)', 4, 120000, 132),
  ('lpu', 'BFA', 'BPA (Theatre)', 4, 120000, 133),
  ('lpu', 'BFA', 'Bachelor of Fine Arts (BFA)', 4, 120000, 134),
  ('lpu', 'BA LLB', 'B.A., LL.B.(Hons.)', 5, 320000, 135),
  ('lpu', 'BBA LLB', 'BBA, LL.B. (Hons.)', 5, 320000, 136),
  ('lpu', 'B.Pharm', 'B.Pharm. (Bachelor of Pharmacy)', 4, 320000, 137),
  ('lpu', 'Pharm.D', 'Pharm.D (Doctor of Pharmacy) in tie-up with Capitol Hospital, Jalandhar', 6, 320000, 138),
  ('lpu', 'Pharm.D', 'Pharm.D (PB) in tie-up with Capitol Hospital, Jalandhar', 3, 320000, 139),
  ('lpu', 'BPT', 'Bachelor of Physiotherapy (B.PT)', 5, 240000, 140),
  ('lpu', 'Allied Health', 'Diploma in Medical Laboratory Technology (DMLT)', 2, 120000, 141),
  ('lpu', 'Allied Health', 'Bachelor of Medical Laboratory Science', 3, 200000, 142),
  ('lpu', 'Allied Health', 'Bachelor of Occupational Therapy (B.OT)', 5, 240000, 143),
  ('lpu', 'Allied Health', 'Bachelor of Optometry', 5, 200000, 144),
  ('lpu', 'Allied Health', 'Bachelor of Medical Radiology and Imaging Technology', 4, 200000, 145),
  ('lpu', 'Allied Health', 'Bachelor of Cardiovascular Technology', 4, 200000, 146),
  ('lpu', 'Allied Health', 'Bachelor of Anaesthesia and Operation Theatre Technology', 4, 200000, 147),
  ('lpu', 'Allied Health', 'Bachelor of Radiation Therapy Technology (B.RTT)', 4, 200000, 148),
  ('lpu', 'Allied Health', 'Bachelor of Nutrition and Dietetics (Honours)', 4, 180000, 149),
  ('lpu', 'BHMCT', 'Bachelor of Hotel Mgt and Catering Technology (BHMCT)', 4, 180000, 150),
  ('lpu', 'BHMCT', 'Bachelor of Hotel Mgt and Catering Technology (BHMCT) [2+2 with international credit transfer option]', 4, 180000, 151),
  ('lpu', 'B.Ed (Integrated)', 'B.A. B.Ed. (Secondary Stage) - Four Year Integrated Teacher Education Programme (ITEP)', 4, 80000, 152),
  ('lpu', 'B.Ed (Integrated)', 'B.A. B.Ed. Spl. Ed. (Multiple Disability – Preparatory Stage) - ISITEP', 4, 80000, 153),
  ('lpu', 'B.Ed (Integrated)', 'B.Sc. B.Ed. (Secondary Stage) - Four Year Integrated Teacher Education Programme (ITEP)', 4, 80000, 154),
  ('lpu', 'Diploma', 'Diploma Library and information Sciences (D. Lib.I.Sc.)', 1, 20000, 155),
  ('lpu', 'M.Tech', 'M.Tech. (Aerospace Engineering)', 2, 180000, 156),
  ('lpu', 'M.Tech', 'M.Tech. (Biotechnology)', 2, 180000, 157),
  ('lpu', 'M.Tech', 'M.Tech. (Computer Science and Engineering)', 2, 200000, 158),
  ('lpu', 'M.Tech', 'M.Tech. (Food Technology)', 2, 180000, 159),
  ('lpu', 'M.Tech', 'M.Tech. (Structural Engineering)', 2, 180000, 160),
  ('lpu', 'M.Tech', 'M.Tech. (Construction Management)', 2, 180000, 161),
  ('lpu', 'M.Tech', 'M.Tech (Robotics and Artificial Intelligence)', 2, 180000, 162),
  ('lpu', 'M.Tech', 'M.Tech. (Data Science and Analytics)', 2, 200000, 163),
  ('lpu', 'M.Tech', 'M.Tech. (VLSI Design)', 2, 180000, 164),
  ('lpu', 'M.Tech', 'M.Tech. (Information Security and Cyber Forensics)', 2, 200000, 165),
  ('lpu', 'M.Tech', 'M.Tech. (Machine Learning and Artificial intelligence)', 2, 200000, 166),
  ('lpu', 'M.Tech', 'M.Tech. (Computer Science and Engineering) (by Research) [1+1 with international credit transfer option]', 2, 200000, 167),
  ('lpu', 'M.Tech', 'M.Tech. (Biotechnology) [1+1 with International Credit Transfer Option]', 2, 180000, 168),
  ('lpu', 'MBA', 'MBA (Master of Business Administration)', 2, 440000, 169),
  ('lpu', 'MBA', 'MBA (Business Analytics) in knowledge partnership with EY', 2, 540000, 170),
  ('lpu', 'MBA', 'MBA (Financial Markets) in tie-up with NSE Academy', 2, 540000, 171),
  ('lpu', 'MBA', 'MBA (Supply Chain and Logistics) in tie-up with CII Institute of Logistics', 2, 540000, 172),
  ('lpu', 'MBA', 'MBA (Data Science and Artificial intelligence)', 2, 540000, 173),
  ('lpu', 'MBA', 'MBA (Digital and Social Media Marketing)', 2, 440000, 174),
  ('lpu', 'MBA', 'MBA (Fintech and Artificial Intelligence)', 2, 540000, 175),
  ('lpu', 'MBA', 'MBA (Tourism, Aviation and Hospitality)', 2, 280000, 176),
  ('lpu', 'MBA', 'MBA (Hospital and Healthcare Management)', 2, 440000, 177),
  ('lpu', 'MBA', 'MBA (International Business)', 2, 440000, 178),
  ('lpu', 'MBA', 'MBA [1+1 with International Credit Transfer Option]', 2, 440000, 179),
  ('lpu', 'MCA', 'MCA (Artificial Intelligence and Data Analytics)', 2, 280000, 180),
  ('lpu', 'MCA', 'MCA (Master of Computer Applications)', 2, 200000, 181),
  ('lpu', 'MCA', 'MCA (Hons.) (Artificial Intelligence and Machine Learning) in tie-up with IBM', 2, 280000, 182),
  ('lpu', 'MCA', 'MCA (Hons.) (Data Science) in tie-up with GUVI (HCL)', 2, 280000, 183),
  ('lpu', 'MCA', 'MCA (Hons.) (Cyber Security) in tie-up with CompTIA and Quickheal', 2, 280000, 184),
  ('lpu', 'M.Com', 'M.Com. (Master of Commerce)', 2, 120000, 185),
  ('lpu', 'M.Des', 'M.Design (Interior and Furniture)', 2, 180000, 186),
  ('lpu', 'M.Sc', 'M.Sc. (UI/UX Design)', 2, 180000, 187),
  ('lpu', 'M.Sc', 'M.Sc. (Fashion Design)', 2, 180000, 188),
  ('lpu', 'M.Sc', 'M.Sc. (Interior and Furniture Design)', 2, 180000, 189),
  ('lpu', 'M.Sc', 'M.Sc. (Animation and VFX Design)', 2, 180000, 190),
  ('lpu', 'M.Sc', 'Masters of Nutrition and Dietetics', 2, 180000, 191),
  ('lpu', 'M.Sc', 'M.Sc. (Agriculture) Agronomy', 2, 240000, 192),
  ('lpu', 'M.Sc', 'M.Sc. (Economics)', 2, 120000, 193),
  ('lpu', 'M.Sc', 'M.Sc. (Forensic Sciences)', 2, 180000, 194),
  ('lpu', 'M.Sc', 'M.Sc. (Food Science and Technology)', 2, 180000, 195),
  ('lpu', 'M.Sc', 'M.Sc. (Geography)', 2, 120000, 196),
  ('lpu', 'M.Sc', 'M.Sc. (Mathematics)', 2, 120000, 197),
  ('lpu', 'M.Sc', 'M.Sc. (Film and TV Production)', 2, 180000, 198),
  ('lpu', 'M.Sc', 'M.Sc. (Statistics and Data Analytics)', 2, 120000, 199),
  ('lpu', 'M.Sc', 'M.Sc. (Agriculture) Genetics and Plant Breeding', 2, 240000, 200),
  ('lpu', 'M.Sc', 'M.Sc. (Agriculture) Soil Science', 2, 240000, 201),
  ('lpu', 'M.Sc', 'M.Sc. (Agriculture) Entomology', 2, 240000, 202),
  ('lpu', 'M.Sc', 'M.Sc. (Agriculture) Plant Pathology', 2, 240000, 203),
  ('lpu', 'M.Sc', 'M.Sc. (Horticulture) Fruit Science', 2, 240000, 204),
  ('lpu', 'M.Sc', 'M.Sc. (Horticulture) Vegetable Science', 2, 240000, 205),
  ('lpu', 'M.Sc', 'M.Sc. (Information Technology)', 2, 180000, 206),
  ('lpu', 'M.Sc', 'M.Sc. (Horticulture) Floriculture and Landscaping', 2, 240000, 207),
  ('lpu', 'M.Sc', 'M.Sc. (Data Science) in tie-up with IBM', 2, 280000, 208),
  ('lpu', 'M.Sc', 'M.Sc. (Public Policy) in tie-up with CRISP (Centre for Research in Schemes and Policies)', 2, 120000, 209),
  ('lpu', 'M.Sc', 'M.Sc. (Clinical Embryology) in tie-up with CooperSurgical', 2, 400000, 210),
  ('lpu', 'M.Sc', 'M.Sc. (Forensic Psychology)', 2, 180000, 211),
  ('lpu', 'M.Sc', 'M.Sc. (Digital Forensics and Cyber Security)', 2, 180000, 212),
  ('lpu', 'M.Sc', 'Master of Medical Laboratory Science in Medical Microbiology', 2, 200000, 213),
  ('lpu', 'M.Sc', 'M.Sc. (Hons.) Zoology', 2, 120000, 214),
  ('lpu', 'M.Sc', 'M.Sc. (Hons.) Microbiology', 2, 180000, 215),
  ('lpu', 'M.Sc', 'M.Sc. (Hons.) Chemistry', 2, 120000, 216),
  ('lpu', 'M.Sc', 'M.Sc. (Hons.) Physics', 2, 120000, 217),
  ('lpu', 'M.Sc', 'M.Sc. (Hons.) Biotechnology', 2, 180000, 218),
  ('lpu', 'MA', 'M.A. (Economics)', 2, 120000, 219),
  ('lpu', 'MA', 'M.A. (Mathematics)', 2, 120000, 220),
  ('lpu', 'MA', 'M.A. (History)', 2, 120000, 221),
  ('lpu', 'MA', 'M.A. (Sociology)', 2, 120000, 222),
  ('lpu', 'MA', 'M.A. (Political Science)', 2, 120000, 223),
  ('lpu', 'MA', 'M.A. (Psychology)', 2, 120000, 224),
  ('lpu', 'MA', 'M.A. (Education)', 2, 80000, 225),
  ('lpu', 'MA', 'Master of Social Work (MSW)', 2, 120000, 226),
  ('lpu', 'MA', 'M.A. (English)', 2, 120000, 227),
  ('lpu', 'MA', 'M.A. (Punjabi)', 2, 20000, 228),
  ('lpu', 'MA', 'M.P.Ed. (Master of Physical Education)', 2, 120000, 229),
  ('lpu', 'MA', 'M.A. (Hindi)', 2, 20000, 230),
  ('lpu', 'MA', 'Master of Library and Information Sciences (M. Lib. I. Sc.)', 1, 20000, 231),
  ('lpu', 'MA', 'Master of Fine Arts (MFA)', 2, 120000, 232),
  ('lpu', 'MA', 'M.A. (Journalism and Mass Communication)', 2, 180000, 233),
  ('lpu', 'MA', 'Master of Performing Arts (MPA)', 2, 120000, 234),
  ('lpu', 'MA', 'M.A. (Counselling Psychology)', 2, 180000, 235),
  ('lpu', 'MA', 'M.A. (Applied Psychology)', 2, 180000, 236),
  ('lpu', 'MA', 'Master in Clinical Psychology (M.Clin. Psy) with Rehabilitation Council Of India (RCI Approved)', 2, 400000, 237),
  ('lpu', 'LLB', 'LL.B.', 3, 180000, 238),
  ('lpu', 'LLM', 'LL.M.', 1, 180000, 239),
  ('lpu', 'M.Pharm', 'M.Pharm. (Pharmaceutics)', 2, 320000, 240),
  ('lpu', 'M.Pharm', 'M.Pharm. (Pharmaceutical Analysis)', 2, 320000, 241),
  ('lpu', 'M.Pharm', 'M.Pharm. (Pharmacology)', 2, 320000, 242),
  ('lpu', 'M.Pharm', 'M.Pharm. (Pharmaceutical Chemistry)', 2, 320000, 243),
  ('lpu', 'M.Pharm', 'M.Pharm. (Pharmacy Practice) in tie-up with CMC Ludhiana', 2, 320000, 244),
  ('lpu', 'MPT', 'M.PT (Musculoskeletal Sciences)', 2, 200000, 245),
  ('lpu', 'MPT', 'M.PT (Neuro Sciences)', 2, 200000, 246),
  ('lpu', 'MPT', 'M.PT (Sports Sciences)', 2, 200000, 247),
  ('lpu', 'B.Ed', 'B.Ed. (Bachelor of Education)', 2, 80000, 248),
  ('lpu', 'B.P.Ed', 'B.P.Ed. (Bachelor of Physical Education)', 2, 120000, 249),
  ('lpu', 'B.Lib.I.Sc', 'Bachelor of Library and Information Sciences (B. Lib. I.Sc.)', 1, 20000, 250),
  ('lpu', 'Ph.D.', 'Ph.D. (Computer Science and Engineering) [Full Time Mode]', 2, 100000, 251),
  ('lpu', 'Ph.D.', 'Ph.D. (Computer Science and Engineering) [Part Time Mode]', 3, 100000, 252),
  ('shoolini', 'B.Tech', 'B Tech Biomedical Engineering', 4, 251000, 1),
  ('shoolini', 'B.Tech', 'B Tech Biotechnology (with AI)', 4, 402000, 2),
  ('shoolini', 'B.Sc', 'BSc (Hons) Forensic Science', NULL, 210000, 3),
  ('shoolini', 'B.Tech', 'B Tech Biotechnology', 4, 301000, 4),
  ('shoolini', 'B.Sc', 'BSc (Hons) Biotechnology', NULL, 199000, 5),
  ('shoolini', 'B.Tech', 'B Tech (Summit Research Program)', 4, 402000, 6),
  ('shoolini', 'BA', 'BA (Hons) English', NULL, 154000, 7),
  ('shoolini', 'BA', 'BA (Hons) History', NULL, 154000, 8),
  ('shoolini', 'BA', 'BA (Hons) Political Science', NULL, 154000, 9),
  ('shoolini', 'BA', 'BA (Hons) Economics', NULL, 154000, 10),
  ('shoolini', 'BA', 'BA (Hons) Sociology', NULL, 154000, 11),
  ('shoolini', 'BA', 'BA Journalism and Mass Communication', NULL, 129000, 12),
  ('shoolini', 'B.Pharm', 'B Pharmacy', 4, 212000, 13),
  ('shoolini', 'B.Com', 'BCom (Hons)', NULL, 166000, 14),
  ('shoolini', 'B.Com', 'BCom (Hons) Also with ACCA', NULL, 172000, 15),
  ('shoolini', 'BBA', 'BBA (General) Also with ACCA', NULL, 129000, 16),
  ('shoolini', 'BBA', 'BBA (Specialisations) Also with ACCA', NULL, 209000, 17),
  ('shoolini', 'B.Sc', 'BSc (Hons) Nutrition and Dietetics', NULL, 154000, 18),
  ('shoolini', 'B.Sc', 'BSc (Hons) Agriculture', 4, 175000, 19),
  ('shoolini', 'B.Tech', 'B Tech Civil Engineering with Specialisations', 4, 227000, 20),
  ('shoolini', 'B.Tech', 'B Tech Artificial Intelligence with Specialisations', 4, 314000, 21),
  ('shoolini', 'B.Tech', 'B Tech CSE with Specialisations', 4, 278000, 22),
  ('shoolini', 'BCA', 'BCA with Specialisations', NULL, 169000, 23),
  ('shoolini', 'B.Sc', 'BSc (Hons) Microbiology', NULL, 196000, 24),
  ('shoolini', 'B.Tech', 'B Tech Bioinformatics', 4, 251000, 25),
  ('shoolini', 'BA LLB', 'BA LLB', 5, 172000, 26),
  ('shoolini', 'LLB', 'LLB', 3, 160000, 27),
  ('shoolini', 'BBA LLB', 'BBA LLB', 5, 183000, 28),
  ('shoolini', 'B.Sc', 'BSc (Hons) Yoga', NULL, 104000, 29),
  ('shoolini', 'B.Sc', 'BSc Hospitality and Hotel Administration', NULL, 182000, 30),
  ('shoolini', 'B.Tech', 'B Tech Food Technology', 4, 294000, 31),
  ('shoolini', 'B.Sc', 'BSc (Hons) Food Technology', NULL, 194000, 32),
  ('shoolini', 'BA', 'BA/ BSc (Hons) Psychology with Specialisations', NULL, 154000, 33),
  ('shoolini', 'B.Des', 'B Design', 4, 263000, 34),
  ('shoolini', 'B.Sc', 'BSc (Hons)', 4, 135000, 35),
  ('shoolini', 'M.Tech', 'M Tech Bioinformatics', 2, 221000, 36),
  ('shoolini', 'M.Sc', 'MSc Forensic Science', 2, 210000, 37),
  ('shoolini', 'M.Sc', 'MSc Biotechnology', 2, 202000, 38),
  ('shoolini', 'M.Sc', 'MSc Biotechnology (1 Year)', 1, 277000, 39),
  ('shoolini', 'M.Sc', 'MSc Microbiology', 2, 190000, 40),
  ('shoolini', 'M.Sc', 'MSc Microbiology (1 Year)', 1, 244000, 41),
  ('shoolini', 'M.Tech', 'M Tech Biotechnology', 2, 221000, 42),
  ('shoolini', 'M.Tech', 'M Tech Civil', 2, 215000, 43),
  ('shoolini', 'MA', 'MA (English Literature)', 2, 129000, 44),
  ('shoolini', 'MA', 'MA Journalism & Mass Communication', 2, 129000, 45),
  ('shoolini', 'LLM', 'LLM', 1, 147000, 46),
  ('shoolini', 'MCA', 'MCA with Specialisations', 2, 196000, 47),
  ('shoolini', 'M.Tech', 'M Tech CSE', 2, 215000, 48),
  ('shoolini', 'M.Sc', 'MSc Data Science', 2, 160000, 49),
  ('shoolini', 'MBA', 'MBA with Specialisations', 2, 477000, 50),
  ('shoolini', 'M.Sc', 'MSc Nutrition and Dietetics', 2, 184000, 51),
  ('shoolini', 'M.Sc', 'MSc Yoga', 2, 123000, 52),
  ('shoolini', 'M.Sc', 'MSc Yoga Therapy', 2, NULL, 53),
  ('shoolini', 'M.Sc', 'MSc Agriculture (Agronomy)', 2, 178000, 54),
  ('shoolini', 'M.Sc', 'MSc Agriculture Genetics & Plant Breeding', 2, 178000, 55),
  ('shoolini', 'M.Sc', 'MSc Agriculture (Entomology)', 2, NULL, 56),
  ('shoolini', 'M.Sc', 'MSc Botany', 2, 184000, 57),
  ('shoolini', 'M.Sc', 'MSc Zoology', 2, 184000, 58),
  ('shoolini', 'MA', 'MA Mathematics', 2, 129000, 59),
  ('shoolini', 'M.Sc', 'MSc Physics', 2, 184000, 60),
  ('shoolini', 'M.Sc', 'MSc Chemistry', 2, 184000, 61),
  ('shoolini', 'M.Sc', 'MSc Food Technology', 2, 196000, 62),
  ('shoolini', 'M.Sc', 'MSc Food Technology (1 Year)', 1, 277000, 63),
  ('shoolini', 'M.Tech', 'M Tech Food Technology', 2, 221000, 64),
  ('shoolini', 'MA', 'MA/ MSc Psychology with Specialisations', 2, 196000, 65),
  ('shoolini', 'M.Pharm', 'M Pharmacy Pharmaceutical Chemistry', 2, 254000, 66),
  ('shoolini', 'M.Pharm', 'M Pharmacy Pharmaceutics', 2, 254000, 67),
  ('shoolini', 'M.Pharm', 'M Pharmacy Pharmacology', 2, 254000, 68),
  ('shoolini', 'Ph.D.', 'PhD Biotechnology', NULL, 186000, 69),
  ('shoolini', 'Ph.D.', 'PhD Economics', NULL, 159000, 70),
  ('shoolini', 'Ph.D.', 'PhD Env Science', NULL, 186000, 71),
  ('shoolini', 'Ph.D.', 'PhD Legal Sciences', NULL, 170000, 72),
  ('shoolini', 'Ph.D.', 'PhD Microbiology', NULL, 186000, 73),
  ('shoolini', 'Ph.D.', 'PhD Mathematics', NULL, 159000, 74),
  ('shoolini', 'Ph.D.', 'PhD Pharma', NULL, 178000, 75),
  ('shoolini', 'Ph.D.', 'PhD Disaster Management', NULL, 159000, 76),
  ('shoolini', 'Ph.D.', 'PhD English', NULL, 159000, 77),
  ('shoolini', 'Ph.D.', 'PhD Genetics', NULL, 148500, 78),
  ('shoolini', 'Ph.D.', 'PhD Journalism', NULL, 170000, 79),
  ('shoolini', 'Ph.D.', 'PhD Mechanical', NULL, 170000, 80),
  ('shoolini', 'Ph.D.', 'PhD Psychology', NULL, 159000, 81),
  ('shoolini', 'Ph.D.', 'PhD Physics', NULL, 186000, 82),
  ('shoolini', 'Ph.D.', 'PhD Water Management', NULL, 159000, 83),
  ('shoolini', 'Ph.D.', 'PhD Botany', NULL, 186000, 84),
  ('shoolini', 'Ph.D.', 'PhD ECE', NULL, 148500, 85),
  ('shoolini', 'Ph.D.', 'PhD Food Technology', NULL, 186000, 86),
  ('shoolini', 'Ph.D.', 'PhD History', NULL, 148500, 87),
  ('shoolini', 'Ph.D.', 'PhD Management', NULL, 170000, 88),
  ('shoolini', 'Ph.D.', 'PhD Political Science', NULL, 159000, 89),
  ('shoolini', 'Ph.D.', 'PhD Zoology', NULL, 186000, 90),
  ('shoolini', 'Ph.D.', 'PhD Yoga', NULL, 159000, 91),
  ('shoolini', 'Ph.D.', 'PhD Data Sciences', NULL, 148500, 92),
  ('shoolini', 'Ph.D.', 'PhD Civil', NULL, 170000, 93),
  ('shoolini', 'Ph.D.', 'PhD Energy', NULL, 159000, 94),
  ('shoolini', 'Ph.D.', 'PhD Human Resource', NULL, 159000, 95),
  ('shoolini', 'Ph.D.', 'PhD Mass Communication', NULL, 170000, 96),
  ('shoolini', 'Ph.D.', 'PhD CSE', NULL, 170000, 97),
  ('shoolini', 'Ph.D.', 'PhD Chemistry', NULL, 186000, 98),
  ('shoolini', 'Ph.D.', 'PhD Biology', NULL, 186000, 99),
  ('shoolini', 'B.Sc', 'BSc (Hons) Dual Degree with The University of Melbourne', NULL, NULL, 100),
  ('shoolini', 'M.Sc', 'MSc (Biotechnology) Dual Degree with Royal Holloway University, London', NULL, NULL, 101),
  ('shoolini', 'M.Sc', 'MSc (Psychology) Dual Degree with Royal Holloway University, London', NULL, NULL, 102),
  ('shoolini', 'B.Tech', 'B Tech/ B Eng (Civil Engineering) Dual Degree Program with the University of Edinburgh', NULL, NULL, 103),
  ('shoolini', 'MBA', 'MBA (Master of Business Administration) – Online', 2, NULL, 104),
  ('shoolini', 'B.Com', 'BCom (Honours) – Online', NULL, NULL, 105),
  ('shoolini', 'MBA', 'MBA Premium – Online', 2, NULL, 106),
  ('shoolini', 'MA', 'MA (English Literature) – Online', 2, NULL, 107),
  ('shoolini', 'BCA', 'Bachelor of Computer Applications – Online', NULL, NULL, 108),
  ('shoolini', 'M.Sc', 'MSc in Data Science – Online', 2, NULL, 109),
  ('shoolini', 'BBA', 'BBA (Bachelor of Business Administration) – Online', NULL, NULL, 110),
  ('shoolini', 'MCA', 'MCA (Master of Computer Applications) – Online', 2, NULL, 111),
  ('shoolini', 'MA', 'MA in Journalism & Mass Communication – Online', 2, NULL, 112),
  ('bennett', 'B.Tech', 'B. Tech (Computer Science Engineering)', 4, 380000, 1),
  ('bennett', 'BBA', 'BBA', 3, 308000, 2),
  ('bennett', 'BCA', 'BCA', 3, 180000, 3),
  ('bennett', 'BA LLB', 'Integ. B.A. LL.B. (Hons.)', 5, 360000, 4),
  ('bennett', 'B.Des', 'B. Des (Hons.)', 4, 550000, 5),
  ('bennett', 'B.Sc', 'B.Sc. (Artificial Intelligence)', 3, 175000, 6),
  ('bennett', 'BA', 'B.A. (Mass Communication)', 3, 325000, 7),
  ('bennett', 'LLM', 'LL.M.', 1, 150000, 8),
  ('bennett', 'B.Tech', 'B.Tech (Artificial Intelligence)', 4, NULL, 9),
  ('bennett', 'BCA', 'BCA (Artificial Intelligence)', NULL, NULL, 10),
  ('bennett', 'B.Tech', 'B.Tech (Electronics & Communication Engineering)', 4, NULL, 11),
  ('bennett', 'B.Tech', 'B.Tech (Electronics & Computer Engineering)', 4, NULL, 12),
  ('bennett', 'B.Tech', 'B.Tech (Mechanical Engineering)', 4, NULL, 13),
  ('bennett', 'B.Tech', 'B.Tech (Engineering Physics)', 4, NULL, 14),
  ('bennett', 'B.Tech', 'B.Tech (Biotech)', 4, NULL, 15),
  ('bennett', 'B.Tech', 'B.Tech + M.Tech (Biotech) (Dual Degree)', NULL, NULL, 16),
  ('bennett', 'B.Tech', 'B.Tech + M.Tech (Computer Science & Engineering) (Dual Degree)', NULL, NULL, 17),
  ('bennett', 'BCA', 'BCA + MCA (Dual Degree)', NULL, NULL, 18),
  ('bennett', 'BA', 'B.A. (Hons.) Liberal Arts', NULL, NULL, 19),
  ('bennett', 'BA', 'B.A. (Hons.) Psychology', NULL, NULL, 20),
  ('bennett', 'BA', 'B.A. (Hons.) Economics', NULL, NULL, 21),
  ('bennett', 'BA', 'B.A. (Hons.) English Literature', NULL, NULL, 22),
  ('bennett', 'BA', 'B.A. (Hons.) Sociology', NULL, NULL, 23),
  ('bennett', 'BA', 'B.A. (Hons.) Philosophy', NULL, NULL, 24),
  ('bennett', 'BA', 'B.A. (Hons.) Business Studies', NULL, NULL, 25),
  ('bennett', 'BA', 'B.A. (Hons.) Political Science & International Relations', NULL, NULL, 26),
  ('bennett', 'BBA LLB', 'Integ. BBA LL.B. (Hons.)', 5, NULL, 27),
  ('bennett', 'BA', 'B.A. (Film, TV & Web Series)', NULL, NULL, 28),
  ('bennett', 'B.Des', 'B. Des (Hons.) Fashion Design', NULL, NULL, 29),
  ('bennett', 'B.Des', 'B. Des (Hons.) Intelligent Textile Design', NULL, NULL, 30),
  ('bennett', 'B.Des', 'B. Des (Hons) Product Design with AI', NULL, NULL, 31),
  ('bennett', 'B.Des', 'B. Des (Hons.) Game Design', NULL, NULL, 32),
  ('bennett', 'B.Des', 'B. Des (Hons.) Advanced Animation & VFX in partnership with CII', NULL, NULL, 33),
  ('bennett', 'B.Des', 'B. Des (Hons.) Communication Design', NULL, NULL, 34),
  ('bennett', 'BBA', 'BBA + MBA (Dual Degree)', NULL, NULL, 35),
  ('bennett', 'B.Com', 'B.Com (Finance & Accounting)', NULL, NULL, 36),
  ('bennett', 'B.Com', 'B.Com (International Accounting & Finance) Integrated with ACCA', NULL, NULL, 37),
  ('bennett', 'M.Tech', 'M.Tech (Artificial Intelligence)', 2, NULL, 38),
  ('bennett', 'M.Sc', 'M. Sc. (Artificial Intelligence)', 2, NULL, 39),
  ('bennett', 'MCA', 'MCA (Artificial Intelligence)', 2, NULL, 40),
  ('bennett', 'PG Diploma', 'PG Diploma AI in Healthcare in collaboration with MAX Healthcare', NULL, NULL, 41),
  ('bennett', 'M.Des', 'M.Des (Communication Design)', 2, NULL, 42),
  ('bennett', 'MCA', 'MCA', 2, NULL, 43),
  ('bennett', 'M.Tech', 'M.Tech (Computer Science Engineering)', 2, NULL, 44),
  ('bennett', 'M.Tech', 'M. Tech (Biotech)', 2, NULL, 45),
  ('bennett', 'M.Tech', 'M. Tech (Material Science & Engineering)', 2, NULL, 46),
  ('bennett', 'M.Tech', 'M. Tech Electronics and Communication Engineering (VLSI Design and Technology)', 2, NULL, 47),
  ('bennett', 'M.Tech', 'M.Tech (Computer Science & Engineering) + Ph.D. (Dual Degree)', NULL, NULL, 48),
  ('bennett', 'MBA', 'MBA', 2, NULL, 49),
  ('bennett', 'MBA', 'MBA (Marketing)', 2, NULL, 50),
  ('bennett', 'MBA', 'MBA (Business Analytics)', 2, NULL, 51),
  ('bennett', 'MBA', 'MBA (Finance)', 2, NULL, 52),
  ('bennett', 'MBA', 'MBA (Human Resource)', 2, NULL, 53),
  ('bennett', 'MBA', 'MBA (Media)', 2, NULL, 54),
  ('bennett', 'MBA', 'MBA (Logistics & Supply Chain)', 2, NULL, 55),
  ('bennett', 'MBA', 'MBA (Production & Operations)', 2, NULL, 56),
  ('bennett', 'MBA', 'MBA (Healthcare)', 2, NULL, 57),
  ('bennett', 'MBA', 'MBA (Sports)', 2, NULL, 58),
  ('bennett', 'MBA', 'MBA (Entrepreneurship & Family Business)', 2, NULL, 59),
  ('bennett', 'MA', 'Master''s in Economics', NULL, NULL, 60),
  ('bennett', 'Ph.D.', 'Ph.D. (Doctor of Philosophy)', NULL, NULL, 61),
  ('bennett', 'B.Des', 'B. Des (Fashion Design) Global (2+2) – Kent State University, USA', 4, NULL, 62),
  ('bennett', 'B.Tech', 'B. Tech (CSE) Global (2+2) – Iowa State University, USA', 4, NULL, 63),
  ('bennett', 'B.Tech', 'B. Tech (CSE) Global (2+2 or 3+1) – University of Essex, UK', 4, NULL, 64),
  ('bennett', 'BA', 'B.A. (Liberal Arts) Global (2+1) – University of Essex, UK', 3, NULL, 65),
  ('bennett', 'BBA', 'BBA Global (2+1) – University of Essex, UK', 3, NULL, 66),
  ('bennett', 'BA', 'B.A. (Film, TV & Web Series/Mass Comm.) Global (2+1) – University of Essex, UK', 3, NULL, 67),
  ('bennett', 'B.Tech', 'B. Tech (CSE) Global (2+1+1) - University of Birmingham, UK', 4, NULL, 68),
  ('bennett', 'BBA', 'BBA Global (1+1+1) - University of Reading, UK', 3, NULL, 69),
  ('bennett', 'B.Tech', 'B. Tech (Electronics Engineering) VLSI Design and Technology Powered by L&T EduTech', 4, NULL, 70),
  ('bennett', 'B.Tech', 'B. Tech (Mechanical Engineering) Smart Manufacturing Powered by L&T EduTech', 4, NULL, 71),
  ('bennett', 'B.Tech', 'B. Tech (Computer Science Engineering) AI Techniques and ML Algorithms Powered by L&T EduTech', 4, NULL, 72),
  ('bennett', 'B.Tech', 'B. Tech CSE Cyber Security Co-created & Co-delivered by KPMG in partnership with Macquarie University, Australia', 4, NULL, 73),
  ('bennett', 'BBA', 'BBA (Gen AI) Co-created & Co-delivered by KPMG', NULL, NULL, 74),
  ('bennett', 'BBA', 'BBA (Data Analytics) Co-created & Co-delivered by KPMG', NULL, NULL, 75),
  ('bennett', 'MBA', 'MBA (Data Science & Business Analytics) Co-created & Co-delivered by KPMG', 2, NULL, 76),
  ('bennett', 'MBA', 'MBA (Strategy, Management & Consulting) Co-created & Co-delivered by KPMG', 2, NULL, 77),
  ('bennett', 'MA', 'M.A. in Public Policy Co-created & Co-delivered by KPMG', NULL, NULL, 78),
  ('online-manipal', 'MBA', NULL, NULL, 92000, 1),
  ('online-manipal', 'BBA', NULL, NULL, 48000, 2),
  ('online-manipal', 'BCA', NULL, NULL, 48000, 3),
  ('online-manipal', 'MCA', NULL, NULL, 82000, 4),
  ('online-manipal', 'B.Com', NULL, NULL, 35000, 5),
  ('smu-online', 'MBA', NULL, NULL, 60000, 1),
  ('smu-online', 'MCA', NULL, NULL, 55000, 2),
  ('smu-online', 'BBA', NULL, NULL, 30000, 3),
  ('smu-online', 'B.Com', NULL, NULL, 25000, 4),
  ('smu-online', 'M.Com', NULL, NULL, 37500, 5),
  ('smu-online', 'MA', NULL, NULL, 37500, 6);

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
