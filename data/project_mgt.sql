-- projects_schema.sql
-- DOMAIN: PROJECTS
-- Integrates with master, plan, and users tables.
-- Follows all conventions: multi-lingual, soft-deletes, and audit stamps.
-- Safe to run on MySQL 8+ AFTER master_schema.sql and plan_schema.sql have been applied.
-- ------------------------------------------------------------
-- Usage:
--   mysql -u <user> -p <database> < projects_schema.sql
-- ------------------------------------------------------------

SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;
SET @OLD_FOREIGN_KEY_CHECKS = @@FOREIGN_KEY_CHECKS;
SET FOREIGN_KEY_CHECKS = 0;

START TRANSACTION;

-- ------------------------------------------------------------
-- DROP (children first; reverse dependency order)
-- ------------------------------------------------------------
DROP TABLE IF EXISTS projects_members;
DROP TABLE IF EXISTS projects_reports;
DROP TABLE IF EXISTS projects_budgets;
DROP TABLE IF EXISTS projects_main;

-- ------------------------------------------------------------
-- 1) projects_main
-- Central table for all school projects.
-- Links to the academic year and the strategic plan (optional).
-- ------------------------------------------------------------
CREATE TABLE projects_main (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  master_academic_year_id BIGINT UNSIGNED NOT NULL,
  plan_activity_id BIGINT UNSIGNED NULL,
  project_lead_staff_id BIGINT UNSIGNED NULL,

  -- Multi-lingual Title
  title_en VARCHAR(191) NOT NULL,
  title_ta_uni VARCHAR(191) NULL,
  title_si_uni VARCHAR(191) NULL,
  title_ta_ttf VARCHAR(191) NULL,
  title_si_ttf VARCHAR(191) NULL,

  -- Multi-lingual Description
  description_en TEXT NULL,
  description_ta_uni TEXT NULL,
  description_si_uni TEXT NULL,
  description_ta_ttf TEXT NULL,
  description_si_ttf TEXT NULL,

  start_date DATE NOT NULL,
  completion_date DATE NULL,
  status ENUM('pending', 'approved', 'rejected', 'in_progress', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
  participation_mode ENUM('individual', 'group') NOT NULL DEFAULT 'individual',
  participant_category ENUM('students', 'teachers', 'mixed', 'external') NOT NULL DEFAULT 'students',
  gantt_chart_json JSON NULL,

  -- Audit Fields
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,

  -- Constraints
  CONSTRAINT fk_proj_year FOREIGN KEY (master_academic_year_id) REFERENCES master_academic_years(id) ON DELETE CASCADE,
  CONSTRAINT fk_proj_plan_activity FOREIGN KEY (plan_activity_id) REFERENCES plan_activities(id) ON DELETE SET NULL,
  CONSTRAINT fk_proj_lead_staff FOREIGN KEY (project_lead_staff_id) REFERENCES master_staff(id) ON DELETE SET NULL,
  CONSTRAINT fk_proj_cby FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_proj_uby FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_proj_dby FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL,

  -- Indexes
  INDEX idx_status (status),
  INDEX idx_start_date (start_date),
  INDEX idx_completion_date (completion_date),
  INDEX idx_deleted_at (deleted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 2) projects_budgets
-- Stores budget line items for a project.
-- Links to the master expense codes from plan_schema.sql.
-- ------------------------------------------------------------
CREATE TABLE projects_budgets (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  project_id BIGINT UNSIGNED NOT NULL,
  plan_expense_source_id BIGINT UNSIGNED NOT NULL,
  budget_details_json JSON NULL,
  proposed_amount DECIMAL(15, 2) NOT NULL DEFAULT 0.00,
  approved_amount DECIMAL(15, 2) NULL,

  -- Multi-lingual Remarks
  remarks_en VARCHAR(191) NULL,
  remarks_ta_uni VARCHAR(191) NULL,
  remarks_si_uni VARCHAR(191) NULL,
  remarks_ta_ttf VARCHAR(191) NULL,
  remarks_si_ttf VARCHAR(191) NULL,

  -- Audit Fields
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,

  -- Constraints
  UNIQUE KEY uk_project_expense (project_id, plan_expense_source_id),
  CONSTRAINT fk_pbud_project FOREIGN KEY (project_id) REFERENCES projects_main(id) ON DELETE CASCADE,
  CONSTRAINT fk_pbud_expense_src FOREIGN KEY (plan_expense_source_id) REFERENCES plan_expense_sources(id) ON DELETE CASCADE,
  CONSTRAINT fk_pbud_cby FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_pbud_uby FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_pbud_dby FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL,

  -- Indexes
  INDEX idx_deleted_at (deleted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 3) projects_reports
-- Stores progress, milestone, or completion reports.
-- ------------------------------------------------------------
CREATE TABLE projects_reports (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  project_id BIGINT UNSIGNED NOT NULL,
  report_date DATE NOT NULL,

  -- Multi-lingual Title
  title_en VARCHAR(191) NOT NULL,
  title_ta_uni VARCHAR(191) NULL,
  title_si_uni VARCHAR(191) NULL,
  title_ta_ttf VARCHAR(191) NULL,
  title_si_ttf VARCHAR(191) NULL,

  -- Multi-lingual Body
  body_en TEXT NULL,
  body_ta_uni TEXT NULL,
  body_si_uni TEXT NULL,
  body_ta_ttf TEXT NULL,
  body_si_ttf TEXT NULL,

  -- Audit Fields
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,

  -- Constraints
  CONSTRAINT fk_prep_project FOREIGN KEY (project_id) REFERENCES projects_main(id) ON DELETE CASCADE,
  CONSTRAINT fk_prep_cby FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_prep_uby FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_prep_dby FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL,

  -- Indexes
  INDEX idx_report_date (report_date),
  INDEX idx_deleted_at (deleted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 4) projects_members
-- Junction table linking members (Staff or Students) to projects.
-- Uses a polymorphic relationship.
-- ------------------------------------------------------------
CREATE TABLE projects_members (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  project_id BIGINT UNSIGNED NOT NULL,

  -- Polymorphic relation
  member_type VARCHAR(191) NOT NULL COMMENT 'e.g., App\\Models\\Master\\MasterStaff',
  member_id BIGINT UNSIGNED NOT NULL,

  role_in_project VARCHAR(191) NULL COMMENT 'e.g., Team Lead, Member, Observer',
  is_group_leader TINYINT(1) NOT NULL DEFAULT 0,

  -- Audit Fields (junction table still tracks removals)
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,

  -- Constraints
  UNIQUE KEY uk_project_member (project_id, member_type, member_id),
  CONSTRAINT fk_pmem_project FOREIGN KEY (project_id) REFERENCES projects_main(id) ON DELETE CASCADE,
  CONSTRAINT fk_pmem_cby FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_pmem_uby FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_pmem_dby FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL,

  -- Indexes
  INDEX idx_polymorphic_member (member_type, member_id),
  INDEX idx_deleted_at (deleted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ------------------------------------------------------------
-- SETTINGS & COMMIT
-- ------------------------------------------------------------
COMMIT;
SET FOREIGN_KEY_CHECKS = @OLD_FOREIGN_KEY_CHECKS;
