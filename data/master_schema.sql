
-- master_schema.sql
-- MASTER DOMAIN (Laravel-friendly): Unicode + TTF parallel fields, soft-deletes, auditing FKs
-- Safe to run on MySQL 8+
-- ------------------------------------------------------------
-- Usage:
--   mysql -u <user> -p <database> < master_schema.sql
-- ------------------------------------------------------------

SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;
SET @OLD_FOREIGN_KEY_CHECKS = @@FOREIGN_KEY_CHECKS;
SET FOREIGN_KEY_CHECKS = 0;

START TRANSACTION;

-- ------------------------------------------------------------
-- DROP (children first)
-- ------------------------------------------------------------
DROP TABLE IF EXISTS master_staff;
DROP TABLE IF EXISTS master_students;
DROP TABLE IF EXISTS master_families;
DROP TABLE IF EXISTS master_clubs;
DROP TABLE IF EXISTS master_resources;
DROP TABLE IF EXISTS master_posts;
DROP TABLE IF EXISTS master_departments;
DROP TABLE IF EXISTS master_grades;
DROP TABLE IF EXISTS master_subsections;
DROP TABLE IF EXISTS master_sections;
DROP TABLE IF EXISTS master_subjects;
DROP TABLE IF EXISTS master_schools;
DROP TABLE IF EXISTS master_academic_years;

-- ------------------------------------------------------------
-- CREATE TABLES
-- ------------------------------------------------------------

-- 1) master_academic_years
CREATE TABLE master_academic_years (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  year_code VARCHAR(32) NOT NULL,
  name_en VARCHAR(191) NULL,
  name_ta VARCHAR(191) NULL,
  name_si VARCHAR(191) NULL,
  name_ta_ttf VARCHAR(191) NULL,
  name_si_ttf VARCHAR(191) NULL,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  status ENUM('planned','active','archived') DEFAULT 'planned',
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_year_code (year_code),
  INDEX idx_status (status),
  CONSTRAINT fk_may_created_by FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_may_updated_by FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_may_deleted_by FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2) master_schools
CREATE TABLE master_schools (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  school_code VARCHAR(64) NOT NULL,
  name_en VARCHAR(191) NULL,
  name_ta VARCHAR(191) NULL,
  name_si VARCHAR(191) NULL,
  name_ta_ttf VARCHAR(191) NULL,
  name_si_ttf VARCHAR(191) NULL,
  address_en TEXT NULL,
  address_ta TEXT NULL,
  address_si TEXT NULL,
  address_ta_ttf TEXT NULL,
  address_si_ttf TEXT NULL,
  phone VARCHAR(64) NULL,
  email VARCHAR(191) NULL,
  website VARCHAR(191) NULL,
  logo_url TEXT NULL,
  status ENUM('active','inactive') DEFAULT 'active',
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_school_code (school_code),
  INDEX idx_status (status),
  CONSTRAINT fk_ms_created_by FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_ms_updated_by FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_ms_deleted_by FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- 3) master_sections
CREATE TABLE master_sections (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  section_code VARCHAR(32) NOT NULL,
  name_en VARCHAR(191) NULL,
  name_ta VARCHAR(191) NULL,
  name_si VARCHAR(191) NULL,
  name_ta_ttf VARCHAR(191) NULL,
  name_si_ttf VARCHAR(191) NULL,
  order_no INT UNSIGNED NULL,
  status ENUM('active','inactive') DEFAULT 'active',
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_section_code (section_code),
  INDEX idx_section_order (order_no),
  INDEX idx_section_status (status),
  CONSTRAINT fk_msec_created_by FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_msec_updated_by FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_msec_deleted_by FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4) master_subsections
CREATE TABLE master_subsections (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  subsection_code VARCHAR(32) NOT NULL,
  section_id BIGINT UNSIGNED NULL,
  name_en VARCHAR(191) NULL,
  name_ta VARCHAR(191) NULL,
  name_si VARCHAR(191) NULL,
  name_ta_ttf VARCHAR(191) NULL,
  name_si_ttf VARCHAR(191) NULL,
  order_no INT UNSIGNED NULL,
  status ENUM('active','inactive') DEFAULT 'active',
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_subsection_code (subsection_code),
  INDEX idx_subsection_order (order_no),
  INDEX idx_subsection_status (status),
  INDEX idx_subsection_section (section_id),
  CONSTRAINT fk_msubsec_section FOREIGN KEY (section_id) REFERENCES master_sections(id) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_msubsec_created_by FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_msubsec_updated_by FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_msubsec_deleted_by FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5) master_grades
CREATE TABLE master_grades (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  grade_code VARCHAR(32) NOT NULL,
  subsection_id BIGINT UNSIGNED NULL,
  name_en VARCHAR(191) NULL,
  name_ta VARCHAR(191) NULL,
  name_si VARCHAR(191) NULL,
  name_ta_ttf VARCHAR(191) NULL,
  name_si_ttf VARCHAR(191) NULL,
  order_no INT UNSIGNED NULL,
  status ENUM('active','inactive') DEFAULT 'active',
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_grade_code (grade_code),
  INDEX idx_grade_order (order_no),
  INDEX idx_grade_status (status),
  INDEX idx_grade_subsection (subsection_id),
  CONSTRAINT fk_mg_subsection FOREIGN KEY (subsection_id) REFERENCES master_subsections(id) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_mg_created_by FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_mg_updated_by FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_mg_deleted_by FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6) master_subjects
CREATE TABLE master_subjects (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  subject_code VARCHAR(64) NOT NULL,
  name_en VARCHAR(191) NULL,
  name_ta VARCHAR(191) NULL,
  name_si VARCHAR(191) NULL,
  name_ta_ttf VARCHAR(191) NULL,
  name_si_ttf VARCHAR(191) NULL,
  short_name_en VARCHAR(64) NULL,
  short_name_ta VARCHAR(64) NULL,
  short_name_si VARCHAR(64) NULL,
  short_name_ta_ttf VARCHAR(64) NULL,
  short_name_si_ttf VARCHAR(64) NULL,
  subject_type ENUM('core','elective','optional','other') DEFAULT 'core',
  status ENUM('active','inactive') DEFAULT 'active',
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_subject_code (subject_code),
  INDEX idx_status (status),
  CONSTRAINT fk_msub_created_by FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_msub_updated_by FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_msub_deleted_by FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7) master_departments
CREATE TABLE master_departments (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  department_code VARCHAR(64) NOT NULL,
  name_en VARCHAR(191) NULL,
  name_ta VARCHAR(191) NULL,
  name_si VARCHAR(191) NULL,
  name_ta_ttf VARCHAR(191) NULL,
  name_si_ttf VARCHAR(191) NULL,
  description_en TEXT NULL,
  description_ta TEXT NULL,
  description_si TEXT NULL,
  description_ta_ttf TEXT NULL,
  description_si_ttf TEXT NULL,
  category ENUM('administration','curriculum','co_curricular','other') DEFAULT 'administration',
  status ENUM('active','inactive') DEFAULT 'active',
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_department_code (department_code),
  INDEX idx_category (category),
  INDEX idx_status (status),
  CONSTRAINT fk_md_created_by FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_md_updated_by FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_md_deleted_by FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8) master_posts
CREATE TABLE master_posts (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  post_code VARCHAR(64) NOT NULL,
  name_en VARCHAR(191) NULL,
  name_ta VARCHAR(191) NULL,
  name_si VARCHAR(191) NULL,
  name_ta_ttf VARCHAR(191) NULL,
  name_si_ttf VARCHAR(191) NULL,
  description_en TEXT NULL,
  description_ta TEXT NULL,
  description_si TEXT NULL,
  description_ta_ttf TEXT NULL,
  description_si_ttf TEXT NULL,
  category ENUM('leadership','administrative','support','other') DEFAULT 'leadership',
  order_no INT UNSIGNED NULL,
  status ENUM('active','inactive') DEFAULT 'active',
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_post_code (post_code),
  INDEX idx_category (category),
  INDEX idx_order_no (order_no),
  INDEX idx_status (status),
  CONSTRAINT fk_mp_created_by FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_mp_updated_by FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_mp_deleted_by FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9) master_resources
CREATE TABLE master_resources (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  resource_code VARCHAR(64) NOT NULL,
  school_id BIGINT UNSIGNED NULL,
  type ENUM('room','lab','hall','equipment','vehicle','other') DEFAULT 'room',
  name_en VARCHAR(191) NULL,
  name_ta VARCHAR(191) NULL,
  name_si VARCHAR(191) NULL,
  name_ta_ttf VARCHAR(191) NULL,
  name_si_ttf VARCHAR(191) NULL,
  location_en VARCHAR(191) NULL,
  location_ta VARCHAR(191) NULL,
  location_si VARCHAR(191) NULL,
  location_ta_ttf VARCHAR(191) NULL,
  location_si_ttf VARCHAR(191) NULL,
  capacity INT UNSIGNED NULL,
  status ENUM('active','maintenance','inactive') DEFAULT 'active',
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_resource_code (resource_code),
  INDEX idx_school_id (school_id),
  INDEX idx_type (type),
  INDEX idx_status (status),
  CONSTRAINT fk_mr_school FOREIGN KEY (school_id) REFERENCES master_schools(id) ON DELETE SET NULL,
  CONSTRAINT fk_mr_created_by FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_mr_updated_by FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_mr_deleted_by FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10) master_clubs
CREATE TABLE master_clubs (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  club_code VARCHAR(64) NOT NULL,
  title_en VARCHAR(191) NULL,
  title_ta VARCHAR(191) NULL,
  title_si VARCHAR(191) NULL,
  title_ta_ttf VARCHAR(191) NULL,
  title_si_ttf VARCHAR(191) NULL,
  description_en TEXT NULL,
  description_ta TEXT NULL,
  description_si TEXT NULL,
  description_ta_ttf TEXT NULL,
  description_si_ttf TEXT NULL,
  status ENUM('active','inactive') DEFAULT 'active',
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_club_code (club_code),
  INDEX idx_status (status),
  CONSTRAINT fk_mc_created_by FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_mc_updated_by FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_mc_deleted_by FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11) master_staff
CREATE TABLE master_staff (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  emp_no VARCHAR(64) NULL,
  nic_no VARCHAR(32) NULL,
  email VARCHAR(191) NULL,
  phone VARCHAR(64) NULL,
  first_name_en VARCHAR(100) NULL,
  first_name_ta VARCHAR(100) NULL,
  first_name_si VARCHAR(100) NULL,
  first_name_ta_ttf VARCHAR(100) NULL,
  first_name_si_ttf VARCHAR(100) NULL,
  last_name_en VARCHAR(100) NULL,
  last_name_ta VARCHAR(100) NULL,
  last_name_si VARCHAR(100) NULL,
  last_name_ta_ttf VARCHAR(100) NULL,
  last_name_si_ttf VARCHAR(100) NULL,
  gender ENUM('male','female','other') NULL,
  dob DATE NULL,
  appointed_subject_id BIGINT UNSIGNED NULL,
  type_of_appointment VARCHAR(191) NULL,
  photo_url VARCHAR(191) NULL,
  status ENUM('active','inactive') DEFAULT 'active',
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_emp_no (emp_no),
  UNIQUE KEY uk_nic_no (nic_no),
  INDEX idx_email (email),
  INDEX idx_status (status),
  INDEX idx_appointed_subject_id (appointed_subject_id),
  CONSTRAINT fk_mstf_subj FOREIGN KEY (appointed_subject_id) REFERENCES master_subjects(id) ON DELETE SET NULL,
  CONSTRAINT fk_mstf_created_by FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_mstf_updated_by FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_mstf_deleted_by FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 12) master_families
CREATE TABLE master_families (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  family_code VARCHAR(64) NOT NULL,
  family_name_en VARCHAR(191) NULL,
  family_name_ta VARCHAR(191) NULL,
  family_name_si VARCHAR(191) NULL,
  family_name_ta_ttf VARCHAR(191) NULL,
  family_name_si_ttf VARCHAR(191) NULL,
  contact_name_en VARCHAR(191) NULL,
  contact_name_ta VARCHAR(191) NULL,
  contact_name_si VARCHAR(191) NULL,
  contact_name_ta_ttf VARCHAR(191) NULL,
  contact_name_si_ttf VARCHAR(191) NULL,
  contact_phone VARCHAR(64) NULL,
  contact_email VARCHAR(191) NULL,
  address_en TEXT NULL,
  address_ta TEXT NULL,
  address_si TEXT NULL,
  address_ta_ttf TEXT NULL,
  address_si_ttf TEXT NULL,
  status ENUM('active','inactive') DEFAULT 'active',
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_family_code (family_code),
  INDEX idx_status (status),
  CONSTRAINT fk_mfam_created_by FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_mfam_updated_by FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_mfam_deleted_by FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 13) master_students
CREATE TABLE master_students (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  admission_no VARCHAR(64) NULL,
  nic_no VARCHAR(32) NULL,
  email VARCHAR(191) NULL,
  phone VARCHAR(64) NULL,
  first_name_en VARCHAR(100) NULL,
  first_name_ta VARCHAR(100) NULL,
  first_name_si VARCHAR(100) NULL,
  first_name_ta_ttf VARCHAR(100) NULL,
  first_name_si_ttf VARCHAR(100) NULL,
  last_name_en VARCHAR(100) NULL,
  last_name_ta VARCHAR(100) NULL,
  last_name_si VARCHAR(100) NULL,
  last_name_ta_ttf VARCHAR(100) NULL,
  last_name_si_ttf VARCHAR(100) NULL,
  gender ENUM('male','female','other') NULL,
  dob DATE NULL,
  photo_url VARCHAR(191) NULL,
  family_id BIGINT UNSIGNED NULL,
  status ENUM('active','inactive') DEFAULT 'active',
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_admission_no (admission_no),
  UNIQUE KEY uk_student_nic (nic_no),
  INDEX idx_email (email),
  INDEX idx_status (status),
  INDEX idx_family_id (family_id),
  CONSTRAINT fk_mstd_family FOREIGN KEY (family_id) REFERENCES master_families(id) ON DELETE SET NULL,
  CONSTRAINT fk_mstd_created_by FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_mstd_updated_by FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_mstd_deleted_by FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

COMMIT;

SET FOREIGN_KEY_CHECKS = @OLD_FOREIGN_KEY_CHECKS;
