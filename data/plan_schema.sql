-- DOMAIN 3: PLAN (no year) – KTMV Principal Desk
-- Multilingual (EN/TA/SI + TTF), audit, status, order
-- Run AFTER master tables like users, master_staff, etc.

SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;
SET @OLD_FOREIGN_KEY_CHECKS = @@FOREIGN_KEY_CHECKS;
SET FOREIGN_KEY_CHECKS = 0;
START TRANSACTION;

-- -------------------- Drops (children → parents) --------------------
DROP TABLE IF EXISTS plan_activities;
DROP TABLE IF EXISTS plan_outputs;
DROP TABLE IF EXISTS plan_outcomes;
DROP TABLE IF EXISTS plan_impacts;
DROP TABLE IF EXISTS plan_components;
DROP TABLE IF EXISTS plan_thrust_areas;
DROP TABLE IF EXISTS plan_risks;
DROP TABLE IF EXISTS plan_data_sources;
DROP TABLE IF EXISTS plan_kpis;
DROP TABLE IF EXISTS plan_income_sources;
DROP TABLE IF EXISTS plan_expense_sources;

-- ==================== Reference catalogs (no year) ====================

-- KPIs
CREATE TABLE plan_kpis (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  kpi_code VARCHAR(50) NOT NULL,
  name_en VARCHAR(200) NOT NULL,
  name_ta VARCHAR(200) NULL,
  name_si VARCHAR(200) NULL,
  name_ta_ttf VARCHAR(200) NULL,
  name_si_ttf VARCHAR(200) NULL,
  unit VARCHAR(50) NOT NULL,
  status ENUM('draft','active','archived') DEFAULT 'active',
  order_no SMALLINT UNSIGNED NULL,
  created_by BIGINT UNSIGNED NULL, updated_by BIGINT UNSIGNED NULL, deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL, deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_kpi_code (kpi_code),
  INDEX idx_kpi_code (kpi_code),
  INDEX idx_kpi_deleted (deleted_at),
  CONSTRAINT fk_kpi_cby FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_kpi_uby FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_kpi_dby FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data Sources
CREATE TABLE plan_data_sources (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  data_source_code VARCHAR(50) NOT NULL,
  name_en VARCHAR(200) NOT NULL,
  name_ta VARCHAR(200) NULL,
  name_si VARCHAR(200) NULL,
  name_ta_ttf VARCHAR(200) NULL,
  name_si_ttf VARCHAR(200) NULL,
  description_en TEXT NULL,
  description_ta TEXT NULL,
  description_si TEXT NULL,
  description_ta_ttf TEXT NULL,
  description_si_ttf TEXT NULL,
  status ENUM('draft','active','archived') DEFAULT 'active',
  order_no SMALLINT UNSIGNED NULL,
  created_by BIGINT UNSIGNED NULL, updated_by BIGINT UNSIGNED NULL, deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL, deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_ds_code (data_source_code),
  INDEX idx_ds_code (data_source_code),
  INDEX idx_ds_deleted (deleted_at),
  CONSTRAINT fk_ds_cby FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_ds_uby FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_ds_dby FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Risks
CREATE TABLE plan_risks (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  risk_code VARCHAR(50) NOT NULL,
  name_en VARCHAR(200) NOT NULL,
  name_ta VARCHAR(200) NULL,
  name_si VARCHAR(200) NULL,
  name_ta_ttf VARCHAR(200) NULL,
  name_si_ttf VARCHAR(200) NULL,
  category VARCHAR(100) NULL,
  description_en TEXT NULL,
  description_ta TEXT NULL,
  description_si TEXT NULL,
  description_ta_ttf TEXT NULL,
  description_si_ttf TEXT NULL,
  status ENUM('draft','active','archived') DEFAULT 'active',
  order_no SMALLINT UNSIGNED NULL,
  created_by BIGINT UNSIGNED NULL, updated_by BIGINT UNSIGNED NULL, deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL, deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_risk_code (risk_code),
  INDEX idx_risk_code (risk_code),
  INDEX idx_risk_category (category),
  INDEX idx_risk_deleted (deleted_at),
  CONSTRAINT fk_risk_cby FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_risk_uby FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_risk_dby FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Income Sources (S1..)
CREATE TABLE plan_income_sources (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(50) NOT NULL,
  title_en VARCHAR(200) NOT NULL,
  title_ta VARCHAR(200) NULL,
  title_si VARCHAR(200) NULL,
  title_ta_ttf VARCHAR(200) NULL,
  title_si_ttf VARCHAR(200) NULL,
  description_en TEXT NULL,
  description_ta TEXT NULL,
  description_si TEXT NULL,
  description_ta_ttf TEXT NULL,
  description_si_ttf TEXT NULL,
  status ENUM('draft','active','archived') DEFAULT 'active',
  order_no SMALLINT UNSIGNED NULL,
  created_by BIGINT UNSIGNED NULL, updated_by BIGINT UNSIGNED NULL, deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL, deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_income_code (code),
  INDEX idx_income_code (code),
  INDEX idx_income_deleted (deleted_at),
  CONSTRAINT fk_income_cby FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_income_uby FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_income_dby FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Expense Sources / Heads (REX/CEX..)
CREATE TABLE plan_expense_sources (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(50) NOT NULL,
  title_en VARCHAR(200) NOT NULL,
  title_ta VARCHAR(200) NULL,
  title_si VARCHAR(200) NULL,
  title_ta_ttf VARCHAR(200) NULL,
  title_si_ttf VARCHAR(200) NULL,
  description_en TEXT NULL,
  description_ta TEXT NULL,
  description_si TEXT NULL,
  description_ta_ttf TEXT NULL,
  description_si_ttf TEXT NULL,
  status ENUM('draft','active','archived') DEFAULT 'active',
  order_no SMALLINT UNSIGNED NULL,
  created_by BIGINT UNSIGNED NULL, updated_by BIGINT UNSIGNED NULL, deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL, deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_expense_code (code),
  INDEX idx_expense_code (code),
  INDEX idx_expense_deleted (deleted_at),
  CONSTRAINT fk_expense_cby FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_expense_uby FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_expense_dby FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==================== Hierarchy (top → bottom) ====================

-- Thrust Areas
CREATE TABLE plan_thrust_areas (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(50) NOT NULL,
  title_en VARCHAR(200) NOT NULL,
  title_ta VARCHAR(200) NULL,
  title_si VARCHAR(200) NULL,
  title_ta_ttf VARCHAR(200) NULL,
  title_si_ttf VARCHAR(200) NULL,
  description_en TEXT NULL,
  description_ta TEXT NULL,
  description_si TEXT NULL,
  description_ta_ttf TEXT NULL,
  description_si_ttf TEXT NULL,
  status ENUM('draft','active','archived') DEFAULT 'active',
  order_no SMALLINT UNSIGNED NULL,
  created_by BIGINT UNSIGNED NULL, updated_by BIGINT UNSIGNED NULL, deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL, deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_ta_code (code),
  INDEX idx_ta_code (code), INDEX idx_ta_deleted (deleted_at),
  CONSTRAINT fk_ta_cby FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_ta_uby FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_ta_dby FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Components
CREATE TABLE plan_components (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  thrust_area_id BIGINT UNSIGNED NOT NULL,
  code VARCHAR(50) NOT NULL,
  title_en VARCHAR(200) NOT NULL,
  title_ta VARCHAR(200) NULL,
  title_si VARCHAR(200) NULL,
  title_ta_ttf VARCHAR(200) NULL,
  title_si_ttf VARCHAR(200) NULL,
  description_en TEXT NULL,
  description_ta TEXT NULL,
  description_si TEXT NULL,
  description_ta_ttf TEXT NULL,
  description_si_ttf TEXT NULL,
  status ENUM('draft','active','archived') DEFAULT 'active',
  order_no SMALLINT UNSIGNED NULL,
  created_by BIGINT UNSIGNED NULL, updated_by BIGINT UNSIGNED NULL, deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL, deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_comp_code_scope (thrust_area_id, code),
  INDEX idx_comp_code (code), INDEX idx_comp_thrust (thrust_area_id), INDEX idx_comp_deleted (deleted_at),
  CONSTRAINT fk_comp_thrust FOREIGN KEY (thrust_area_id)
    REFERENCES plan_thrust_areas(id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_comp_cby FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_comp_uby FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_comp_dby FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Impacts
CREATE TABLE plan_impacts (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  component_id BIGINT UNSIGNED NOT NULL,
  code VARCHAR(50) NOT NULL,
  title_en VARCHAR(200) NOT NULL,
  title_ta VARCHAR(200) NULL,
  title_si VARCHAR(200) NULL,
  title_ta_ttf VARCHAR(200) NULL,
  title_si_ttf VARCHAR(200) NULL,
  status ENUM('draft','active','archived') DEFAULT 'active',
  order_no SMALLINT UNSIGNED NULL,
  created_by BIGINT UNSIGNED NULL, updated_by BIGINT UNSIGNED NULL, deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL, deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_imp_code_scope (component_id, code),
  INDEX idx_imp_code (code), INDEX idx_imp_component (component_id), INDEX idx_imp_deleted (deleted_at),
  CONSTRAINT fk_imp_component FOREIGN KEY (component_id)
    REFERENCES plan_components(id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_imp_cby FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_imp_uby FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_imp_dby FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Outcomes (FKs to KPI/DS/Risk now that refs exist)
CREATE TABLE plan_outcomes (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  impact_id BIGINT UNSIGNED NOT NULL,
  kpi_id BIGINT UNSIGNED NULL,
  data_source_id BIGINT UNSIGNED NULL,
  risk_id BIGINT UNSIGNED NULL,
  code VARCHAR(50) NOT NULL,
  title_en VARCHAR(200) NOT NULL,
  title_ta VARCHAR(200) NULL,
  title_si VARCHAR(200) NULL,
  title_ta_ttf VARCHAR(200) NULL,
  title_si_ttf VARCHAR(200) NULL,
  status ENUM('draft','active','archived') DEFAULT 'active',
  order_no SMALLINT UNSIGNED NULL,
  created_by BIGINT UNSIGNED NULL, updated_by BIGINT UNSIGNED NULL, deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL, deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_out_code_scope (impact_id, code),
  INDEX idx_out_code (code), INDEX idx_out_impact (impact_id),
  INDEX idx_out_kpi (kpi_id), INDEX idx_out_ds (data_source_id), INDEX idx_out_risk (risk_id),
  INDEX idx_out_deleted (deleted_at),
  CONSTRAINT fk_out_impact FOREIGN KEY (impact_id)
    REFERENCES plan_impacts(id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_out_kpi FOREIGN KEY (kpi_id) REFERENCES plan_kpis(id) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_out_ds FOREIGN KEY (data_source_id) REFERENCES plan_data_sources(id) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_out_risk FOREIGN KEY (risk_id) REFERENCES plan_risks(id) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_out_cby FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_out_uby FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_out_dby FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Outputs
CREATE TABLE plan_outputs (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  outcome_id BIGINT UNSIGNED NOT NULL,
  kpi_id BIGINT UNSIGNED NULL,
  data_source_id BIGINT UNSIGNED NULL,
  risk_id BIGINT UNSIGNED NULL,
  code VARCHAR(50) NOT NULL,
  title_en VARCHAR(200) NOT NULL,
  title_ta VARCHAR(200) NULL,
  title_si VARCHAR(200) NULL,
  title_ta_ttf VARCHAR(200) NULL,
  title_si_ttf VARCHAR(200) NULL,
  status ENUM('draft','active','archived') DEFAULT 'active',
  order_no SMALLINT UNSIGNED NULL,
  created_by BIGINT UNSIGNED NULL, updated_by BIGINT UNSIGNED NULL, deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL, deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_outp_code_scope (outcome_id, code),
  INDEX idx_outp_code (code), INDEX idx_outp_outcome (outcome_id),
  INDEX idx_outp_kpi (kpi_id), INDEX idx_outp_ds (data_source_id), INDEX idx_outp_risk (risk_id),
  INDEX idx_outp_deleted (deleted_at),
  CONSTRAINT fk_outp_outcome FOREIGN KEY (outcome_id)
    REFERENCES plan_outcomes(id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_outp_kpi FOREIGN KEY (kpi_id) REFERENCES plan_kpis(id) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_outp_ds FOREIGN KEY (data_source_id) REFERENCES plan_data_sources(id) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_outp_risk FOREIGN KEY (risk_id) REFERENCES plan_risks(id) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_outp_cby FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_outp_uby FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_outp_dby FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Activities
CREATE TABLE plan_activities (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  output_id BIGINT UNSIGNED NOT NULL,
  kpi_id BIGINT UNSIGNED NULL,
  data_source_id BIGINT UNSIGNED NULL,
  risk_id BIGINT UNSIGNED NULL,
  code VARCHAR(50) NOT NULL,
  title_en VARCHAR(200) NOT NULL,
  title_ta VARCHAR(200) NULL,
  title_si VARCHAR(200) NULL,
  title_ta_ttf VARCHAR(200) NULL,
  title_si_ttf VARCHAR(200) NULL,
  expense_code VARCHAR(50) NULL,
  income_code VARCHAR(50) NULL,
  expense_source_id BIGINT UNSIGNED NULL,
  income_source_id BIGINT UNSIGNED NULL,
  responsibility VARCHAR(200) NULL,
  status ENUM('draft','active','archived') DEFAULT 'active',
  order_no SMALLINT UNSIGNED NULL,
  created_by BIGINT UNSIGNED NULL, updated_by BIGINT UNSIGNED NULL, deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL, deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_act_code_scope (output_id, code),
  INDEX idx_act_code (code), INDEX idx_act_output (output_id),
  INDEX idx_act_kpi (kpi_id), INDEX idx_act_ds (data_source_id), INDEX idx_act_risk (risk_id),
  INDEX idx_act_income_src (income_source_id), INDEX idx_act_expense_src (expense_source_id),
  INDEX idx_act_deleted (deleted_at),
  CONSTRAINT fk_act_output FOREIGN KEY (output_id)
    REFERENCES plan_outputs(id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_act_kpi FOREIGN KEY (kpi_id) REFERENCES plan_kpis(id) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_act_ds FOREIGN KEY (data_source_id) REFERENCES plan_data_sources(id) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_act_risk FOREIGN KEY (risk_id) REFERENCES plan_risks(id) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_act_income_src FOREIGN KEY (income_source_id) REFERENCES plan_income_sources(id) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_act_expense_src FOREIGN KEY (expense_source_id) REFERENCES plan_expense_sources(id) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_act_cby FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_act_uby FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_act_dby FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Reporting helpers (composite indexes)
CREATE INDEX idx_comp_thrust   ON plan_components (thrust_area_id);
CREATE INDEX idx_imp_comp      ON plan_impacts (component_id);
CREATE INDEX idx_out_impact    ON plan_outcomes (impact_id);
CREATE INDEX idx_outp_outcome  ON plan_outputs (outcome_id);
CREATE INDEX idx_act_output    ON plan_activities (output_id);

COMMIT;
SET FOREIGN_KEY_CHECKS = @OLD_FOREIGN_KEY_CHECKS;
