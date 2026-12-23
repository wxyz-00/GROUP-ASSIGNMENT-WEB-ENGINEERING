-- Module 5 (Document Management) update for an EXISTING myintern_lab database.
-- Run this ONCE in phpMyAdmin (SQL tab) if you imported database.sql before Module 5 was added.
-- It keeps all existing students, transcripts and letters.
USE myintern_lab;

ALTER TABLE documents
  MODIFY `kind` enum('transcript','letter','form','report','other') NOT NULL,
  ADD COLUMN `status` enum('Uploaded','Verified','Rejected') NOT NULL DEFAULT 'Uploaded' AFTER `uploaded_at`,
  ADD COLUMN `remark` varchar(255) DEFAULT NULL AFTER `status`,
  ADD COLUMN `reviewed_at` timestamp NULL DEFAULT NULL AFTER `remark`;
