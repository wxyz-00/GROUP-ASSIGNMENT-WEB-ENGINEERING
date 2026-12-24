-- Module 7 (Supervisor Review & Feedback): staff accounts, supervision and feedback.
-- Run this in phpMyAdmin (SQL tab) if you imported database.sql before Module 7 was added.
-- It is safe to run again: it only adds what is missing.
-- It keeps all existing students and documents, and gives every existing student a supervisor.
USE myintern_lab;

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

-- Share existing students between the two demo supervisors.
-- New students are assigned automatically when they register or sign in.
INSERT IGNORE INTO `supervision` (`student_id`, `supervisor_id`)
SELECT `id`, IF(`id` % 2 = 1, 1, 2) FROM `students`;

-- Module 7 step 2: supervisor feedback to a student. Students read it on their Feedback page.
-- 'Logbook' is ready for Module 6 (Weekly Logbook) feedback.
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
