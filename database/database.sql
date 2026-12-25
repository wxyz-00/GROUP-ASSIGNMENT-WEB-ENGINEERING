CREATE DATABASE IF NOT EXISTS myintern_lab CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE myintern_lab;


CREATE TABLE `students` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `matric` varchar(24) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(160) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('student') NOT NULL DEFAULT 'student',
  `programme` varchar(100) NOT NULL,
  `semester` tinyint(3) unsigned NOT NULL,
  `phone` varchar(24) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `matric` (`matric`),
  UNIQUE KEY `email` (`email`),
  CONSTRAINT `semester_range` CHECK (`semester` between 1 and 16)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `courses` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(16) DEFAULT NULL,
  `category` varchar(40) NOT NULL,
  `title` varchar(100) NOT NULL,
  `credits` tinyint(3) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `courses` VALUES (1,'KT14303','Faculty core','Programming Principles',3);
INSERT INTO `courses` VALUES (2,'KT14603','Faculty core','Data Structures and Algorithms',3);
INSERT INTO `courses` VALUES (3,'KT24603','Faculty core','Database',3);
INSERT INTO `courses` VALUES (4,NULL,'Faculty core','Remaining faculty core courses',24);
INSERT INTO `courses` VALUES (5,'KK24503','Programme core','Requirements Engineering',3);
INSERT INTO `courses` VALUES (6,'KK24803','Programme core','Software Design',3);
INSERT INTO `courses` VALUES (7,'KK34703','Programme core','Web Engineering',3);
INSERT INTO `courses` VALUES (8,NULL,'Programme core','Remaining programme core courses',33);
INSERT INTO `courses` VALUES (9,NULL,'University core','University core courses',12);
INSERT INTO `courses` VALUES (10,NULL,'Language','Language courses',8);
INSERT INTO `courses` VALUES (11,NULL,'Co-curriculum','Co-curricular courses',3);
INSERT INTO `courses` VALUES (12,NULL,'Electives','Elective courses',12);

CREATE TABLE `companies` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `city` varchar(60) NOT NULL,
  `state` varchar(50) NOT NULL,
  `description` varchar(300) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `companies` VALUES (1,'Bayu Digital','Kota Kinabalu','Sabah','Build booking tools for island tour operators and test them on low-bandwidth connections.');
INSERT INTO `companies` VALUES (2,'Canopy Maps','Kuching','Sarawak','Turn field observations into interactive maps for rainforest conservation teams.');
INSERT INTO `companies` VALUES (3,'Kota Circuit','Kota Kinabalu','Sabah','Connect water sensors to a monitoring dashboard used by coastal farms.');
INSERT INTO `companies` VALUES (4,'Layar Studio','George Town','Penang','Prototype accessible ticketing screens and run usability sessions with ferry passengers.');
INSERT INTO `companies` VALUES (5,'Meranti Systems','Cyberjaya','Selangor','Help deploy inventory software and monitor its reliability for small manufacturers.');
INSERT INTO `companies` VALUES (6,'Northline Labs','Sandakan','Sabah','Develop mobile tools that help field teams record wildlife sightings offline.');
INSERT INTO `companies` VALUES (7,'Padi Analytics','Kuala Lumpur','Kuala Lumpur','Clean crop yield data and build reports for agricultural cooperatives.');
INSERT INTO `companies` VALUES (8,'Reefworks','Kota Kinabalu','Sabah','Test dive log software and improve the way instructors record equipment checks.');
INSERT INTO `companies` VALUES (9,'Sinar Networks','Johor Bahru','Johor','Document local networks and help maintain access policies for college campuses.');
INSERT INTO `companies` VALUES (10,'Tamu Creative','Kota Belud','Sabah','Design storefronts that let local craft sellers manage their own listings.');

CREATE TABLE `completions` (
  `student_id` int(10) unsigned NOT NULL,
  `course_id` int(10) unsigned NOT NULL,
  PRIMARY KEY (`student_id`,`course_id`),
  KEY `course_id` (`course_id`),
  CONSTRAINT `completions_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  CONSTRAINT `completions_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `opportunities` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `company_id` int(10) unsigned NOT NULL,
  `area` varchar(80) NOT NULL,
  `title` varchar(100) NOT NULL,
  `work_mode` enum('On-site','Hybrid','Remote') NOT NULL,
  `openings` smallint(5) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `company_id` (`company_id`,`title`),
  CONSTRAINT `opportunities_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `opportunities` VALUES (1,1,'Web development','Full-stack Developer Intern','Hybrid',3);
INSERT INTO `opportunities` VALUES (2,1,'Product design','UX Research Intern','On-site',1);
INSERT INTO `opportunities` VALUES (3,2,'Data analytics','Geospatial Data Intern','Hybrid',2);
INSERT INTO `opportunities` VALUES (4,3,'Embedded systems','IoT Engineering Intern','On-site',2);
INSERT INTO `opportunities` VALUES (5,4,'Product design','UI Design Intern','Hybrid',1);
INSERT INTO `opportunities` VALUES (6,5,'Cloud computing','Cloud Operations Intern','Hybrid',2);
INSERT INTO `opportunities` VALUES (7,6,'Mobile development','Android Developer Intern','Remote',2);
INSERT INTO `opportunities` VALUES (8,7,'Data analytics','Data Analyst Intern','On-site',3);
INSERT INTO `opportunities` VALUES (9,8,'Software testing','QA Automation Intern','Hybrid',2);
INSERT INTO `opportunities` VALUES (10,9,'Networking','Network Support Intern','On-site',1);
INSERT INTO `opportunities` VALUES (11,10,'Web development','Frontend Developer Intern','Remote',2);

CREATE TABLE `placements` (
  `student_id` int(10) unsigned NOT NULL,
  `company_id` int(10) unsigned NOT NULL,
  `position` varchar(100) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` enum('Draft','Confirmed') NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`student_id`),
  KEY `company_id` (`company_id`),
  CONSTRAINT `placements_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  CONSTRAINT `placements_ibfk_2` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`),
  CONSTRAINT `period_order` CHECK (`end_date` > `start_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `documents` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` int(10) unsigned NOT NULL,
  `kind` enum('transcript','letter','form','report','other') NOT NULL,
  `filename` varchar(150) NOT NULL,
  `byte_count` int(10) unsigned NOT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('Uploaded','Verified','Rejected') NOT NULL DEFAULT 'Uploaded',
  `remark` varchar(255) DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `student_id` (`student_id`,`kind`),
  CONSTRAINT `documents_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `document_parts` (
  `document_id` int(10) unsigned NOT NULL,
  `part_no` smallint(5) unsigned NOT NULL,
  `content` mediumblob NOT NULL,
  PRIMARY KEY (`document_id`,`part_no`),
  CONSTRAINT `document_parts_ibfk_1` FOREIGN KEY (`document_id`) REFERENCES `documents` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Module 7: staff accounts and supervision
-- Staff who sign in to the portal. Students stay in their own table.
-- 'coordinator' is reserved for the Industrial Training Coordinator role.
CREATE TABLE IF NOT EXISTS `staff` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `staff_no` varchar(24) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(160) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('supervisor','coordinator') NOT NULL DEFAULT 'supervisor',
  `department` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `staff_no` (`staff_no`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Module 6: weekly student logbook with supervisor review.
CREATE TABLE `logbook` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` int(10) unsigned NOT NULL,
  `week_number` tinyint(3) unsigned NOT NULL,
  `log_date` date DEFAULT NULL,
  `task_description` text NOT NULL,
  `learning_outcomes` text NOT NULL,
  `challenges` text DEFAULT NULL,
  `progress` text NOT NULL,
  `status` enum('Draft','Submitted','Reviewed','Approved') NOT NULL DEFAULT 'Draft',
  `supervisor_comment` varchar(1000) DEFAULT NULL,
  `submitted_at` timestamp NULL DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_logbook_student_week` (`student_id`,`week_number`),
  KEY `idx_logbook_status` (`status`,`student_id`),
  CONSTRAINT `fk_logbook_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  CONSTRAINT `logbook_week_range` CHECK (`week_number` BETWEEN 1 AND 52)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Each student has exactly one academic supervisor (student_id is the primary key).
CREATE TABLE IF NOT EXISTS `supervision` (
  `student_id` int(10) unsigned NOT NULL,
  `supervisor_id` int(10) unsigned NOT NULL,
  `assigned_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`student_id`),
  KEY `supervisor_id` (`supervisor_id`),
  CONSTRAINT `supervision_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  CONSTRAINT `supervision_ibfk_2` FOREIGN KEY (`supervisor_id`) REFERENCES `staff` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Fictional demo supervisors. Password for both: Supervisor@2026
INSERT IGNORE INTO `staff` (`id`, `staff_no`, `full_name`, `email`, `password_hash`, `role`, `department`) VALUES
(1, 'FKI-SV01', 'Dr. Hana Lim Mei Ling', 'hana.sv@myintern.test', '$2y$10$onpu5sdm86mKDGio0r4Q1OUH1K6puJF1PiVNG5khQ1xU68Z7j3vZm', 'supervisor', 'Software Engineering'),
(2, 'FKI-SV02', 'Dr. Faizal Rahman', 'faizal.sv@myintern.test', '$2y$10$onpu5sdm86mKDGio0r4Q1OUH1K6puJF1PiVNG5khQ1xU68Z7j3vZm', 'supervisor', 'Software Engineering');

-- Module 7 step 2: supervisor feedback to a student. Students read it on their Feedback page.
-- Logbook-specific review comments are stored on the weekly entries.
CREATE TABLE IF NOT EXISTS `feedback` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` int(10) unsigned NOT NULL,
  `supervisor_id` int(10) unsigned NOT NULL,
  `topic` enum('General','Eligibility','Placement','Documents','Logbook') NOT NULL DEFAULT 'General',
  `comment` varchar(1000) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `student_id` (`student_id`,`created_at`),
  KEY `supervisor_id` (`supervisor_id`),
  CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  CONSTRAINT `feedback_ibfk_2` FOREIGN KEY (`supervisor_id`) REFERENCES `staff` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
