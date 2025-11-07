
-- admin_schema.sql
-- ADMIN DOMAIN (year-bound) for KTMV Principal Desk
-- Includes suggested integrity constraints and helper tables.
-- Safe to run on MySQL 8+ AFTER master_schema.sql has been applied.
-- ------------------------------------------------------------
-- Usage:
--   mysql -u <user> -p <database> < admin_schema.sql
-- ------------------------------------------------------------

SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;
SET @OLD_FOREIGN_KEY_CHECKS = @@FOREIGN_KEY_CHECKS;
SET FOREIGN_KEY_CHECKS = 0;

START TRANSACTION;

-- ------------------------------------------------------------
-- DROP (children first; reverse dependency order)
-- ------------------------------------------------------------
DROP TABLE IF EXISTS admin_event_participants;
DROP TABLE IF EXISTS admin_daily_substitutions;
DROP TABLE IF EXISTS admin_resource_allocations;
DROP TABLE IF EXISTS admin_club_assignments_students;
DROP TABLE IF EXISTS admin_club_assignments_staff;
DROP TABLE IF EXISTS admin_timetables;
DROP TABLE IF EXISTS admin_teacher_subject_allocations;
DROP TABLE IF EXISTS admin_grade_subjects;
DROP TABLE IF EXISTS admin_subject_grade_map;
DROP TABLE IF EXISTS admin_class_subjects;
DROP TABLE IF EXISTS admin_student_enrollments;
DROP TABLE IF EXISTS admin_events;
DROP TABLE IF EXISTS admin_school_visions;
DROP TABLE IF EXISTS admin_period_time_slots;
DROP TABLE IF EXISTS admin_subject_periods;
DROP TABLE IF EXISTS admin_class_allocations;
DROP TABLE IF EXISTS admin_subject_group_members;
DROP TABLE IF EXISTS admin_subject_groups;

-- ------------------------------------------------------------
-- CREATE TABLES
-- ------------------------------------------------------------

-- 1) admin_subject_groups
CREATE TABLE admin_subject_groups (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  group_code VARCHAR(50) NOT NULL,
  group_name VARCHAR(200) NOT NULL,
  academic_year_id BIGINT UNSIGNED NOT NULL,
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  INDEX idx_group_code (group_code),
  INDEX idx_academic_year_id (academic_year_id),
  UNIQUE KEY uk_group_code_year (group_code, academic_year_id),
  CONSTRAINT fk_asg_year FOREIGN KEY (academic_year_id) REFERENCES master_academic_years(id) ON DELETE CASCADE,
  CONSTRAINT fk_asg_cby FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_asg_uby FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_asg_dby FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 1a) admin_subject_group_members (suggested)
CREATE TABLE admin_subject_group_members (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  subject_group_id BIGINT UNSIGNED NOT NULL,
  subject_id BIGINT UNSIGNED NOT NULL,
  grade_id BIGINT UNSIGNED NULL,
  academic_year_id BIGINT UNSIGNED NOT NULL,
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_group_subject_year (subject_group_id, subject_id, academic_year_id),
  INDEX idx_grade_id (grade_id),
  INDEX idx_subject_group_id (subject_group_id),
  INDEX idx_subject_id (subject_id),
  INDEX idx_academic_year_id (academic_year_id),
  CONSTRAINT fk_asgm_group FOREIGN KEY (subject_group_id) REFERENCES admin_subject_groups(id) ON DELETE CASCADE,
  CONSTRAINT fk_asgm_subject FOREIGN KEY (subject_id) REFERENCES master_subjects(id) ON DELETE CASCADE,
  CONSTRAINT fk_asgm_grade FOREIGN KEY (grade_id) REFERENCES master_grades(id) ON DELETE SET NULL,
  CONSTRAINT fk_asgm_year FOREIGN KEY (academic_year_id) REFERENCES master_academic_years(id) ON DELETE CASCADE,
  CONSTRAINT fk_asgm_cby FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_asgm_uby FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_asgm_dby FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2) admin_class_allocations
CREATE TABLE admin_class_allocations (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  class_code VARCHAR(50) NOT NULL,
  grade_id BIGINT UNSIGNED NOT NULL,
  academic_year_id BIGINT UNSIGNED NOT NULL,
  class_name VARCHAR(100) NOT NULL,
  class_teacher_id BIGINT UNSIGNED NULL,
  max_students INT NULL,
  room_id BIGINT UNSIGNED NULL,
  status ENUM('active', 'inactive', 'completed') DEFAULT 'active',
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  INDEX idx_class_code (class_code),
  INDEX idx_grade_id (grade_id),
  INDEX idx_academic_year_id (academic_year_id),
  INDEX idx_class_teacher_id (class_teacher_id),
  INDEX idx_room_id (room_id),
  INDEX idx_status (status),
  UNIQUE KEY uk_class_code_year (class_code, academic_year_id),
  CONSTRAINT fk_aca_grade FOREIGN KEY (grade_id) REFERENCES master_grades(id) ON DELETE CASCADE,
  CONSTRAINT fk_aca_year FOREIGN KEY (academic_year_id) REFERENCES master_academic_years(id) ON DELETE CASCADE,
  CONSTRAINT fk_aca_teacher FOREIGN KEY (class_teacher_id) REFERENCES master_staff(id) ON DELETE SET NULL,
  CONSTRAINT fk_aca_room FOREIGN KEY (room_id) REFERENCES master_resources(id) ON DELETE SET NULL,
  CONSTRAINT fk_aca_cby FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_aca_uby FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_aca_dby FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3) admin_student_enrollments
CREATE TABLE admin_student_enrollments (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  student_id BIGINT UNSIGNED NOT NULL,
  class_allocation_id BIGINT UNSIGNED NOT NULL,
  academic_year_id BIGINT UNSIGNED NOT NULL,
  enrollment_date DATE NOT NULL,
  exit_date DATE NULL,
  exit_reason ENUM('graduated', 'transferred', 'withdrawn', 'other') NULL,
  status ENUM('enrolled', 'completed', 'transferred') DEFAULT 'enrolled',
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_student_class_year (student_id, class_allocation_id, academic_year_id),
  -- Optional policy guard: one class per year
  UNIQUE KEY uk_student_year (student_id, academic_year_id),
  INDEX idx_student_id (student_id),
  INDEX idx_class_allocation_id (class_allocation_id),
  INDEX idx_academic_year_id (academic_year_id),
  INDEX idx_enrollment_date (enrollment_date),
  INDEX idx_status (status),
  CONSTRAINT fk_ase_student FOREIGN KEY (student_id) REFERENCES master_students(id) ON DELETE CASCADE,
  CONSTRAINT fk_ase_class FOREIGN KEY (class_allocation_id) REFERENCES admin_class_allocations(id) ON DELETE CASCADE,
  CONSTRAINT fk_ase_year FOREIGN KEY (academic_year_id) REFERENCES master_academic_years(id) ON DELETE CASCADE,
  CONSTRAINT fk_ase_cby FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_ase_uby FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_ase_dby FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4) admin_subject_periods  (modified to include grade_id)
CREATE TABLE admin_subject_periods (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  subject_id BIGINT UNSIGNED NOT NULL,
  grade_id BIGINT UNSIGNED NOT NULL,
  academic_year_id BIGINT UNSIGNED NOT NULL,
  periods_per_week TINYINT UNSIGNED NOT NULL,
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_subject_grade_year (subject_id, grade_id, academic_year_id),
  INDEX idx_subject_id (subject_id),
  INDEX idx_grade_id (grade_id),
  INDEX idx_academic_year_id (academic_year_id),
  CONSTRAINT fk_asp_subject FOREIGN KEY (subject_id) REFERENCES master_subjects(id) ON DELETE CASCADE,
  CONSTRAINT fk_asp_grade FOREIGN KEY (grade_id) REFERENCES master_grades(id) ON DELETE CASCADE,
  CONSTRAINT fk_asp_year FOREIGN KEY (academic_year_id) REFERENCES master_academic_years(id) ON DELETE CASCADE,
  CONSTRAINT fk_asp_cby FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_asp_uby FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_asp_dby FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4a) admin_grade_subjects (per-year grade → subject availability matrix)
CREATE TABLE admin_grade_subjects (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  grade_id BIGINT UNSIGNED NOT NULL,
  subject_id BIGINT UNSIGNED NOT NULL,
  academic_year_id BIGINT UNSIGNED NOT NULL,
  is_compulsory BOOLEAN DEFAULT TRUE,
  stream_label VARCHAR(100) NULL,
  status ENUM('active','inactive') DEFAULT 'active',
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_grade_subject_year (grade_id, subject_id, academic_year_id),
  INDEX idx_grade_id (grade_id),
  INDEX idx_subject_id (subject_id),
  INDEX idx_academic_year_id (academic_year_id),
  INDEX idx_status (status),
  CONSTRAINT fk_ags_grade FOREIGN KEY (grade_id) REFERENCES master_grades(id) ON DELETE CASCADE,
  CONSTRAINT fk_ags_subject FOREIGN KEY (subject_id) REFERENCES master_subjects(id) ON DELETE CASCADE,
  CONSTRAINT fk_ags_year FOREIGN KEY (academic_year_id) REFERENCES master_academic_years(id) ON DELETE CASCADE,
  CONSTRAINT fk_ags_cby FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_ags_uby FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_ags_dby FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4b) admin_subject_grade_map (legacy simple mapping retained under admin scope)
CREATE TABLE admin_subject_grade_map (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  subject_id BIGINT UNSIGNED NOT NULL,
  grade_id BIGINT UNSIGNED NOT NULL,
  UNIQUE KEY uk_subject_grade (subject_id, grade_id),
  INDEX idx_subject_id (subject_id),
  INDEX idx_grade_id (grade_id),
  CONSTRAINT fk_asgm_subject FOREIGN KEY (subject_id) REFERENCES master_subjects(id) ON DELETE CASCADE,
  CONSTRAINT fk_asgm_grade FOREIGN KEY (grade_id) REFERENCES master_grades(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5) admin_period_time_slots  (with checks/uniques)
CREATE TABLE admin_period_time_slots (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  period_code VARCHAR(50) NOT NULL,
  start_time TIME NOT NULL,
  end_time TIME NOT NULL,
  academic_year_id BIGINT UNSIGNED NOT NULL,
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  INDEX idx_period_code (period_code),
  INDEX idx_academic_year_id (academic_year_id),
  UNIQUE KEY uk_year_period_code (academic_year_id, period_code),
  UNIQUE KEY uk_year_start (academic_year_id, start_time),
  UNIQUE KEY uk_year_end (academic_year_id, end_time),
  CONSTRAINT chk_time_order CHECK (start_time < end_time),
  CONSTRAINT fk_apts_year FOREIGN KEY (academic_year_id) REFERENCES master_academic_years(id) ON DELETE CASCADE,
  CONSTRAINT fk_apts_cby FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_apts_uby FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_apts_dby FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6) admin_staff_assignments
CREATE TABLE admin_staff_assignments (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  staff_id BIGINT UNSIGNED NOT NULL,
  post_id BIGINT UNSIGNED NOT NULL,
  academic_year_id BIGINT UNSIGNED NOT NULL,
  department_id BIGINT UNSIGNED NULL,
  from_date DATE NULL,
  to_date DATE NULL,
  status ENUM('active', 'completed') DEFAULT 'active',
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_staff_post_year (staff_id, post_id, academic_year_id),
  INDEX idx_staff_id (staff_id),
  INDEX idx_post_id (post_id),
  INDEX idx_academic_year_id (academic_year_id),
  INDEX idx_department_id (department_id),
  INDEX idx_from_date (from_date),
  INDEX idx_to_date (to_date),
  CONSTRAINT fk_asa_staff FOREIGN KEY (staff_id) REFERENCES master_staff(id) ON DELETE CASCADE,
  CONSTRAINT fk_asa_post FOREIGN KEY (post_id) REFERENCES master_posts(id) ON DELETE CASCADE,
  CONSTRAINT fk_asa_year FOREIGN KEY (academic_year_id) REFERENCES master_academic_years(id) ON DELETE CASCADE,
  CONSTRAINT fk_asa_dept FOREIGN KEY (department_id) REFERENCES master_departments(id) ON DELETE SET NULL,
  CONSTRAINT fk_asa_cby FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_asa_uby FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_asa_dby FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7) admin_class_subjects
CREATE TABLE admin_class_subjects (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  class_allocation_id BIGINT UNSIGNED NOT NULL,
  subject_id BIGINT UNSIGNED NOT NULL,
  academic_year_id BIGINT UNSIGNED NOT NULL,
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_class_subject_year (class_allocation_id, subject_id, academic_year_id),
  INDEX idx_class_allocation_id (class_allocation_id),
  INDEX idx_subject_id (subject_id),
  INDEX idx_academic_year_id (academic_year_id),
  CONSTRAINT fk_acs_class FOREIGN KEY (class_allocation_id) REFERENCES admin_class_allocations(id) ON DELETE CASCADE,
  CONSTRAINT fk_acs_subject FOREIGN KEY (subject_id) REFERENCES master_subjects(id) ON DELETE CASCADE,
  CONSTRAINT fk_acs_year FOREIGN KEY (academic_year_id) REFERENCES master_academic_years(id) ON DELETE CASCADE,
  CONSTRAINT fk_acs_cby FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_acs_uby FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_acs_dby FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8) admin_teacher_subject_allocations
CREATE TABLE admin_teacher_subject_allocations (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  staff_id BIGINT UNSIGNED NOT NULL,
  subject_id BIGINT UNSIGNED NOT NULL,
  class_allocation_id BIGINT UNSIGNED NOT NULL,
  academic_year_id BIGINT UNSIGNED NOT NULL,
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_teacher_subject_class_year (staff_id, subject_id, class_allocation_id, academic_year_id),
  INDEX idx_staff_id (staff_id),
  INDEX idx_subject_id (subject_id),
  INDEX idx_class_allocation_id (class_allocation_id),
  INDEX idx_academic_year_id (academic_year_id),
  CONSTRAINT fk_atsa_staff FOREIGN KEY (staff_id) REFERENCES master_staff(id) ON DELETE CASCADE,
  CONSTRAINT fk_atsa_subject FOREIGN KEY (subject_id) REFERENCES master_subjects(id) ON DELETE CASCADE,
  CONSTRAINT fk_atsa_class FOREIGN KEY (class_allocation_id) REFERENCES admin_class_allocations(id) ON DELETE CASCADE,
  CONSTRAINT fk_atsa_year FOREIGN KEY (academic_year_id) REFERENCES master_academic_years(id) ON DELETE CASCADE,
  CONSTRAINT fk_atsa_cby FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_atsa_uby FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_atsa_dby FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9) admin_timetables  (guards for staff/room clashes + weekday)
CREATE TABLE admin_timetables (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  class_allocation_id BIGINT UNSIGNED NOT NULL,
  subject_id BIGINT UNSIGNED NOT NULL,
  staff_id BIGINT UNSIGNED NOT NULL,
  period_time_slot_id BIGINT UNSIGNED NOT NULL,
  room_id BIGINT UNSIGNED NULL, -- optional, to prevent room clashes
  week_day TINYINT UNSIGNED NOT NULL, -- 1=Mon ... 7=Sun (enforced by CHECK)
  version TINYINT UNSIGNED NOT NULL DEFAULT 1, -- timetable iteration per academic year
  academic_year_id BIGINT UNSIGNED NOT NULL,
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_class_period_weekday_version (class_allocation_id, period_time_slot_id, week_day, version),
  UNIQUE KEY uk_staff_period_weekday_year_version (staff_id, period_time_slot_id, week_day, academic_year_id, version),
  UNIQUE KEY uk_room_period_weekday_year_version (room_id, period_time_slot_id, week_day, academic_year_id, version),
  INDEX idx_class_allocation_id (class_allocation_id),
  INDEX idx_subject_id (subject_id),
  INDEX idx_staff_id (staff_id),
  INDEX idx_period_time_slot_id (period_time_slot_id),
  INDEX idx_week_day (week_day),
  INDEX idx_version (version),
  INDEX idx_academic_year_id (academic_year_id),
  CONSTRAINT chk_week_day CHECK (week_day BETWEEN 1 AND 7),
  CONSTRAINT fk_att_class FOREIGN KEY (class_allocation_id) REFERENCES admin_class_allocations(id) ON DELETE CASCADE,
  CONSTRAINT fk_att_subject FOREIGN KEY (subject_id) REFERENCES master_subjects(id) ON DELETE CASCADE,
  CONSTRAINT fk_att_staff FOREIGN KEY (staff_id) REFERENCES master_staff(id) ON DELETE CASCADE,
  CONSTRAINT fk_att_period FOREIGN KEY (period_time_slot_id) REFERENCES admin_period_time_slots(id) ON DELETE CASCADE,
  CONSTRAINT fk_att_room FOREIGN KEY (room_id) REFERENCES master_resources(id) ON DELETE SET NULL,
  CONSTRAINT fk_att_year FOREIGN KEY (academic_year_id) REFERENCES master_academic_years(id) ON DELETE CASCADE,
  CONSTRAINT fk_att_cby FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_att_uby FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_att_dby FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10) admin_school_visions  (per year; parallel Unicode + TTF fields)
CREATE TABLE admin_school_visions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  school_id BIGINT UNSIGNED NOT NULL,
  academic_year_id BIGINT UNSIGNED NOT NULL,
  vision_en TEXT NULL,
  vision_ta TEXT NULL,
  vision_si TEXT NULL,
  vision_ta_ttf TEXT NULL,
  vision_si_ttf TEXT NULL,
  mission_en TEXT NULL,
  mission_ta TEXT NULL,
  mission_si TEXT NULL,
  mission_ta_ttf TEXT NULL,
  mission_si_ttf TEXT NULL,
  motto_en TEXT NULL,
  motto_ta TEXT NULL,
  motto_si TEXT NULL,
  motto_ta_ttf TEXT NULL,
  motto_si_ttf TEXT NULL,
  logo_url TEXT NULL,
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_school_year (school_id, academic_year_id),
  INDEX idx_school_id (school_id),
  INDEX idx_academic_year_id (academic_year_id),
  CONSTRAINT fk_asv_school FOREIGN KEY (school_id) REFERENCES master_schools(id) ON DELETE CASCADE,
  CONSTRAINT fk_asv_year FOREIGN KEY (academic_year_id) REFERENCES master_academic_years(id) ON DELETE CASCADE,
  CONSTRAINT fk_asv_cby FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_asv_uby FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_asv_dby FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11) admin_events  (+end_time, all_day, event_type)
CREATE TABLE admin_events (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  event_code VARCHAR(50) NOT NULL,
  school_id BIGINT UNSIGNED NOT NULL,
  academic_year_id BIGINT UNSIGNED NOT NULL,
  title VARCHAR(200) NOT NULL,
  description TEXT NULL,
  event_date DATE NOT NULL,
  event_time TIME NULL,
  end_time TIME NULL,
  all_day BOOLEAN DEFAULT FALSE,
  venue_id BIGINT UNSIGNED NULL,
  organizer_staff_id BIGINT UNSIGNED NULL,
  responsibility VARCHAR(200) NULL,
  event_type ENUM('academic','exam','sports','meeting','ceremony','other') DEFAULT 'other',
  status ENUM('planned', 'ongoing', 'completed', 'cancelled') DEFAULT 'planned',
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  INDEX idx_event_code (event_code),
  INDEX idx_school_id (school_id),
  INDEX idx_academic_year_id (academic_year_id),
  INDEX idx_event_date (event_date),
  INDEX idx_status (status),
  INDEX idx_venue_id (venue_id),
  INDEX idx_organizer_staff_id (organizer_staff_id),
  UNIQUE KEY uk_event_code_year (event_code, academic_year_id),
  CONSTRAINT fk_aevt_school FOREIGN KEY (school_id) REFERENCES master_schools(id) ON DELETE CASCADE,
  CONSTRAINT fk_aevt_year FOREIGN KEY (academic_year_id) REFERENCES master_academic_years(id) ON DELETE CASCADE,
  CONSTRAINT fk_aevt_venue FOREIGN KEY (venue_id) REFERENCES master_resources(id) ON DELETE SET NULL,
  CONSTRAINT fk_aevt_staff FOREIGN KEY (organizer_staff_id) REFERENCES master_staff(id) ON DELETE SET NULL,
  CONSTRAINT fk_aevt_cby FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_aevt_uby FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_aevt_dby FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11a) admin_event_participants (suggested)
CREATE TABLE admin_event_participants (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  event_id BIGINT UNSIGNED NOT NULL,
  participant_type ENUM('staff','student','club') NOT NULL,
  participant_id BIGINT UNSIGNED NOT NULL,
  role VARCHAR(100) NULL,
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_event_participant (event_id, participant_type, participant_id),
  INDEX idx_event_id (event_id),
  CONSTRAINT fk_aep_event FOREIGN KEY (event_id) REFERENCES admin_events(id) ON DELETE CASCADE,
  CONSTRAINT fk_aep_cby FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_aep_uby FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_aep_dby FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 12) admin_club_assignments_staff
CREATE TABLE admin_club_assignments_staff (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  staff_id BIGINT UNSIGNED NOT NULL,
  club_id BIGINT UNSIGNED NOT NULL,
  academic_year_id BIGINT UNSIGNED NOT NULL,
  role ENUM('coordinator', 'assistant', 'advisor', 'member') NOT NULL,
  from_date DATE NULL,
  to_date DATE NULL,
  status ENUM('active', 'completed') DEFAULT 'active',
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_staff_club_year_role (staff_id, club_id, academic_year_id, role),
  INDEX idx_staff_id (staff_id),
  INDEX idx_club_id (club_id),
  INDEX idx_academic_year_id (academic_year_id),
  INDEX idx_from_date (from_date),
  INDEX idx_to_date (to_date),
  CONSTRAINT fk_acas_staff FOREIGN KEY (staff_id) REFERENCES master_staff(id) ON DELETE CASCADE,
  CONSTRAINT fk_acas_club FOREIGN KEY (club_id) REFERENCES master_clubs(id) ON DELETE CASCADE,
  CONSTRAINT fk_acas_year FOREIGN KEY (academic_year_id) REFERENCES master_academic_years(id) ON DELETE CASCADE,
  CONSTRAINT fk_acas_cby FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_acas_uby FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_acas_dby FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 13) admin_club_assignments_students
CREATE TABLE admin_club_assignments_students (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  student_id BIGINT UNSIGNED NOT NULL,
  club_id BIGINT UNSIGNED NOT NULL,
  academic_year_id BIGINT UNSIGNED NOT NULL,
  role ENUM('president', 'vice_president', 'secretary', 'treasurer', 'member') NOT NULL,
  from_date DATE NULL,
  to_date DATE NULL,
  status ENUM('active', 'completed') DEFAULT 'active',
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_student_club_year_role (student_id, club_id, academic_year_id, role),
  INDEX idx_student_id (student_id),
  INDEX idx_club_id (club_id),
  INDEX idx_academic_year_id (academic_year_id),
  INDEX idx_from_date (from_date),
  INDEX idx_to_date (to_date),
  CONSTRAINT fk_acast_student FOREIGN KEY (student_id) REFERENCES master_students(id) ON DELETE CASCADE,
  CONSTRAINT fk_acast_club FOREIGN KEY (club_id) REFERENCES master_clubs(id) ON DELETE CASCADE,
  CONSTRAINT fk_acast_year FOREIGN KEY (academic_year_id) REFERENCES master_academic_years(id) ON DELETE CASCADE,
  CONSTRAINT fk_acast_cby FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_acast_uby FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_acast_dby FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 14) admin_resource_allocations  (polymorphic target with date check)
CREATE TABLE admin_resource_allocations (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  resource_id BIGINT UNSIGNED NOT NULL,
  academic_year_id BIGINT UNSIGNED NOT NULL,
  allocated_to_type ENUM('class', 'staff', 'club', 'event') NOT NULL,
  allocated_to_id BIGINT UNSIGNED NOT NULL,
  allocated_from DATE NOT NULL,
  allocated_to DATE NULL,
  purpose TEXT NULL,
  status ENUM('allocated', 'returned', 'overdue') DEFAULT 'allocated',
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  INDEX idx_resource_id (resource_id),
  INDEX idx_academic_year_id (academic_year_id),
  INDEX idx_allocated_to (allocated_to_type, allocated_to_id),
  INDEX idx_allocated_from (allocated_from),
  INDEX idx_allocated_to_date (allocated_to),
  INDEX idx_status (status),
  CONSTRAINT chk_alloc_dates CHECK (allocated_from <= IFNULL(allocated_to, allocated_from)),
  CONSTRAINT fk_ara_resource FOREIGN KEY (resource_id) REFERENCES master_resources(id) ON DELETE CASCADE,
  CONSTRAINT fk_ara_year FOREIGN KEY (academic_year_id) REFERENCES master_academic_years(id) ON DELETE CASCADE,
  CONSTRAINT fk_ara_cby FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_ara_uby FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_ara_dby FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 15) admin_daily_substitutions  (guard against self-substitution)
CREATE TABLE admin_daily_substitutions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  substitution_date DATE NOT NULL,
  class_allocation_id BIGINT UNSIGNED NOT NULL,
  period_time_slot_id BIGINT UNSIGNED NOT NULL,
  original_staff_id BIGINT UNSIGNED NOT NULL,
  substitute_staff_id BIGINT UNSIGNED NOT NULL,
  reason TEXT NULL,
  status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_date_class_period (substitution_date, class_allocation_id, period_time_slot_id),
  INDEX idx_substitution_date (substitution_date),
  INDEX idx_class_allocation_id (class_allocation_id),
  INDEX idx_period_time_slot_id (period_time_slot_id),
  INDEX idx_original_staff_id (original_staff_id),
  INDEX idx_substitute_staff_id (substitute_staff_id),
  INDEX idx_status (status),
  CONSTRAINT chk_not_same_staff CHECK (original_staff_id <> substitute_staff_id),
  CONSTRAINT fk_ads_class FOREIGN KEY (class_allocation_id) REFERENCES admin_class_allocations(id) ON DELETE CASCADE,
  CONSTRAINT fk_ads_period FOREIGN KEY (period_time_slot_id) REFERENCES admin_period_time_slots(id) ON DELETE CASCADE,
  CONSTRAINT fk_ads_orig_staff FOREIGN KEY (original_staff_id) REFERENCES master_staff(id) ON DELETE CASCADE,
  CONSTRAINT fk_ads_sub_staff FOREIGN KEY (substitute_staff_id) REFERENCES master_staff(id) ON DELETE CASCADE,
  CONSTRAINT fk_ads_cby FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_ads_uby FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_ads_dby FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Helpful composite indexes for common queries
-- ------------------------------------------------------------
CREATE INDEX idx_tt_year_version_week_period ON admin_timetables (academic_year_id, version, week_day, period_time_slot_id);
CREATE INDEX idx_tsa_year_staff ON admin_teacher_subject_allocations (academic_year_id, staff_id);
CREATE INDEX idx_cs_year_class ON admin_class_subjects (academic_year_id, class_allocation_id);
CREATE INDEX idx_enr_year_student ON admin_student_enrollments (academic_year_id, student_id);

COMMIT;

SET FOREIGN_KEY_CHECKS = @OLD_FOREIGN_KEY_CHECKS;
