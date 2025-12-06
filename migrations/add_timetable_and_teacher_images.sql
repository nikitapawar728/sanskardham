-- Migration: Add timetable table and teacher image_path column
-- Run this SQL in your database

-- Add image_path to teachers table
ALTER TABLE teachers ADD COLUMN IF NOT EXISTS image_path VARCHAR(255) DEFAULT NULL AFTER qualification;

-- Create timetables table
CREATE TABLE IF NOT EXISTS timetables (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  class_id INT UNSIGNED NOT NULL,
  day_of_week TINYINT UNSIGNED NOT NULL COMMENT '1=Monday, 2=Tuesday, ..., 7=Sunday',
  period_number TINYINT UNSIGNED NOT NULL,
  subject_id INT UNSIGNED DEFAULT NULL,
  teacher_id INT UNSIGNED DEFAULT NULL,
  room VARCHAR(50) DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_timetable (class_id, day_of_week, period_number),
  KEY idx_timetable_class (class_id),
  KEY idx_timetable_subject (subject_id),
  KEY idx_timetable_teacher (teacher_id),
  FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
  FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE SET NULL,
  FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

