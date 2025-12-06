-- sanskardham.sql
CREATE DATABASE IF NOT EXISTS `sanskardham` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `sanskardham`;
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS grades;
DROP TABLE IF EXISTS attendance;
DROP TABLE IF EXISTS contact_messages;
DROP TABLE IF EXISTS admissions;
DROP TABLE IF EXISTS subjects;
DROP TABLE IF EXISTS students;
DROP TABLE IF EXISTS classes;
DROP TABLE IF EXISTS teachers;
DROP TABLE IF EXISTS admins;
DROP TABLE IF EXISTS mediums;
DROP TABLE IF EXISTS departments;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS roles;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE roles ( id TINYINT UNSIGNED NOT NULL AUTO_INCREMENT, name VARCHAR(32) NOT NULL UNIQUE, PRIMARY KEY (id) ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  role_id TINYINT UNSIGNED NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  full_name VARCHAR(120) NOT NULL,
  phone VARCHAR(20),
  gender ENUM('male','female','other') DEFAULT NULL,
  dob DATE DEFAULT NULL,
  address VARCHAR(255) DEFAULT NULL,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_users_role (role_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE departments ( id SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT, name VARCHAR(100) NOT NULL UNIQUE, PRIMARY KEY (id) ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE mediums ( id TINYINT UNSIGNED NOT NULL AUTO_INCREMENT, name VARCHAR(40) NOT NULL UNIQUE, PRIMARY KEY (id) ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE admins ( user_id INT UNSIGNED NOT NULL, title VARCHAR(80) DEFAULT NULL, PRIMARY KEY (user_id) ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE teachers (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id INT UNSIGNED NOT NULL,
  department_id SMALLINT UNSIGNED DEFAULT NULL,
  qualification VARCHAR(120) DEFAULT NULL,
  hire_date DATE DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_teachers_user (user_id),
  KEY idx_teachers_dept (department_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE classes (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(40) NOT NULL,
  section VARCHAR(10) DEFAULT NULL,
  medium_id TINYINT UNSIGNED DEFAULT NULL,
  class_teacher_id INT UNSIGNED DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_class (name, section, medium_id),
  KEY idx_class_medium (medium_id),
  KEY idx_class_teacher (class_teacher_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE students (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id INT UNSIGNED NOT NULL,
  class_id INT UNSIGNED DEFAULT NULL,
  roll_no VARCHAR(20) DEFAULT NULL,
  admission_date DATE DEFAULT NULL,
  guardian_name VARCHAR(120) DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_students_user (user_id),
  KEY idx_students_class (class_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE subjects (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(120) NOT NULL,
  class_id INT UNSIGNED NOT NULL,
  teacher_id INT UNSIGNED DEFAULT NULL,
  PRIMARY KEY (id),
  KEY idx_subjects_class (class_id),
  KEY idx_subjects_teacher (teacher_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE attendance (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  student_id INT UNSIGNED NOT NULL,
  date DATE NOT NULL,
  status ENUM('present','absent','late','excused') NOT NULL DEFAULT 'present',
  remark VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_attendance (student_id, date),
  KEY idx_attn_student (student_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE grades (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  student_id INT UNSIGNED NOT NULL,
  subject_id INT UNSIGNED NOT NULL,
  exam VARCHAR(50) NOT NULL,
  marks_obtained DECIMAL(5,2) NOT NULL,
  max_marks DECIMAL(5,2) NOT NULL DEFAULT 100.00,
  graded_on DATE DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_grade (student_id, subject_id, exam),
  KEY idx_grade_student (student_id),
  KEY idx_grade_subject (subject_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE admissions (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  student_name VARCHAR(120) NOT NULL,
  parent_contact VARCHAR(40) NOT NULL,
  class_applied_id INT UNSIGNED DEFAULT NULL,
  message VARCHAR(255) DEFAULT NULL,
  status ENUM('new','review','accepted','rejected') NOT NULL DEFAULT 'new',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_adm_class (class_applied_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE contact_messages (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(120) NOT NULL,
  subject VARCHAR(140) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO roles (name) VALUES ('admin'),('teacher'),('student');
INSERT INTO departments (name) VALUES ('Primary'),('Secondary'),('Higher Secondary');
INSERT INTO mediums (name) VALUES ('English'),('Marathi'),('Hindi');

-- NOTE: storing plain password text in password_hash column (you asked no hash)
INSERT INTO users (role_id, username, email, password_hash, full_name, status) VALUES
(1,'admin','admin@gmail.com','admin@123','Site Administrator','active'),
(2,'teacher1','teacher@gmail.com','teacher@123','John Teacher','active'),
(3,'student1','student@gmail.com','student@123','Jane Student','active');

INSERT INTO admins (user_id,title) SELECT id,'Super Admin' FROM users WHERE email='admin@gmail.com';
INSERT INTO teachers (user_id,department_id,qualification,hire_date) SELECT id,1,'B.Ed, M.Sc Mathematics',CURDATE() FROM users WHERE email='teacher@gmail.com';

INSERT INTO classes (name,section,medium_id) VALUES ('Grade 1','A',1),('Grade 10','A',1),('Grade 12','Science',1);

INSERT INTO students (user_id,class_id,roll_no,admission_date,guardian_name)
SELECT id,2,'10A-01',CURDATE(),'Mr. Student Guardian' FROM users WHERE email='student@gmail.com';

INSERT INTO subjects (name,class_id,teacher_id) VALUES
('Mathematics',1,2),
('English',1,2),
('EVS',1,NULL),
('Mathematics',2,2),
('English',2,2),
('Science',2,2),
('History',2,NULL),
('Geography',2,NULL),
('Physics',3,2),
('Chemistry',3,2),
('Biology',3,NULL),
('Computer Science',3,2);

INSERT INTO admissions (student_name,parent_contact,class_applied_id,message,status) VALUES
('Riya Patil','+91-90000-11111',2,'Interested in Grade 10 admissions','review'),
('Aarav Shah','+91-90000-22222',1,'Apply for Grade 1','new');

INSERT INTO contact_messages (name,email,subject,message) VALUES ('Parent Enquiry','parent@example.com','School timings','What are office visit hours?');

-- Done
