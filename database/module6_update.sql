-- Module 6 (Weekly Logbook): add the logbook table to an existing myintern_lab database.
-- Safe to run more than once; it preserves existing students and logbook entries.
USE myintern_lab;

CREATE TABLE IF NOT EXISTS `logbook` (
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

ALTER TABLE `logbook`
  ADD COLUMN IF NOT EXISTS `learning_outcomes` text DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `challenges` text DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `progress` text DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `status` enum('Draft','Submitted','Reviewed','Approved') NOT NULL DEFAULT 'Draft',
  ADD COLUMN IF NOT EXISTS `supervisor_comment` varchar(1000) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `submitted_at` timestamp NULL DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `reviewed_at` timestamp NULL DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  ADD COLUMN IF NOT EXISTS `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  ADD KEY IF NOT EXISTS `idx_logbook_student_week` (`student_id`,`week_number`),
  ADD KEY IF NOT EXISTS `idx_logbook_status` (`status`,`student_id`);
