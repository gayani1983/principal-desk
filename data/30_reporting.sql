
-- 30_reporting.sql
-- DOMAIN 15: REPORTING ENGINE (Refined for UI-driven PDF/CSV generation)
-- - Multilingual + TTF fields (Tamil/Sinhala)
-- - Flexible definition-layer column/filter/sort/output configs
-- - Async job orchestration
-- Run AFTER master_schema.sql (users table & years available)
-- ------------------------------------------------------------
-- Usage:
--   mysql -u <user> -p <database> < 30_reporting.sql
-- ------------------------------------------------------------

SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;
SET @OLD_FOREIGN_KEY_CHECKS = @@FOREIGN_KEY_CHECKS;
SET FOREIGN_KEY_CHECKS = 0;

START TRANSACTION;

-- ------------------------------------------------------------
-- DROP (children first)
-- ------------------------------------------------------------
DROP TABLE IF EXISTS report_generation_jobs;
DROP TABLE IF EXISTS report_definition_sorts;
DROP TABLE IF EXISTS report_definition_filters;
DROP TABLE IF EXISTS report_definition_columns;
DROP TABLE IF EXISTS report_definitions;
DROP TABLE IF EXISTS report_template_sections;
DROP TABLE IF EXISTS report_templates;

-- ------------------------------------------------------------
-- CREATE TABLES
-- ------------------------------------------------------------

-- 1) report_templates: base layout configuration
CREATE TABLE report_templates (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  template_code VARCHAR(50) NOT NULL,
  name_en VARCHAR(200) NOT NULL,
  name_ta VARCHAR(200) NULL,
  name_si VARCHAR(200) NULL,
  name_ta_ttf VARCHAR(200) NULL,
  name_si_ttf VARCHAR(200) NULL,
  view_path VARCHAR(255) NOT NULL, -- base Blade view for body
  page_size ENUM('A5','A4','A3','Letter','Legal','Custom') DEFAULT 'A4',
  orientation ENUM('portrait','landscape') DEFAULT 'portrait',
  margin_top_mm DECIMAL(5,2) DEFAULT 10.00,
  margin_bottom_mm DECIMAL(5,2) DEFAULT 10.00,
  margin_left_mm DECIMAL(5,2) DEFAULT 10.00,
  margin_right_mm DECIMAL(5,2) DEFAULT 10.00,
  page_width_mm DECIMAL(6,2) NULL,  -- used when page_size='Custom'
  page_height_mm DECIMAL(6,2) NULL, -- used when page_size='Custom'
  options_json JSON NULL,           -- renderer-specific options (dpi, footer spacing, etc.)
  status ENUM('active','inactive') DEFAULT 'active',
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_template_code (template_code),
  INDEX idx_status (status),
  INDEX idx_page (page_size, orientation),
  CONSTRAINT fk_rtpl_cby FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_rtpl_uby FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_rtpl_dby FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2) report_template_sections: reusable header/footer/watermark/cover/appendix/custom
CREATE TABLE report_template_sections (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  template_id BIGINT UNSIGNED NOT NULL,
  section_code VARCHAR(50) NOT NULL,
  section_type ENUM('header','footer','watermark','cover','appendix','custom') NOT NULL,
  name_en VARCHAR(200) NOT NULL,
  name_ta VARCHAR(200) NULL,
  name_si VARCHAR(200) NULL,
  name_ta_ttf VARCHAR(200) NULL,
  name_si_ttf VARCHAR(200) NULL,
  view_path VARCHAR(255) NULL,  -- Blade partial path; if NULL, use content_html
  content_html LONGTEXT NULL,   -- inline HTML (supports multilingual placeholders)
  order_no INT DEFAULT 0,
  is_active BOOLEAN DEFAULT TRUE,
  options_json JSON NULL,
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_template_section (template_id, section_code),
  INDEX idx_template (template_id),
  INDEX idx_type_active (section_type, is_active, order_no),
  CONSTRAINT fk_rts_template FOREIGN KEY (template_id) REFERENCES report_templates(id) ON DELETE CASCADE,
  CONSTRAINT fk_rts_cby FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_rts_uby FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_rts_dby FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3) report_definitions: bind data source to template
CREATE TABLE report_definitions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  definition_code VARCHAR(50) NOT NULL,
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
  template_id BIGINT UNSIGNED NOT NULL,
  data_source_class VARCHAR(255) NOT NULL,   -- FQCN e.g., App\\Reports\\Timetable\\ClassDataSource
  view_path_override VARCHAR(255) NULL,      -- optional override for body view
  default_params JSON NULL,                  -- default filters/inputs for data source
  output_filename_pattern VARCHAR(255) NULL, -- e.g., 'timetable_{class}_{date}.pdf'
  render_engine ENUM('snappy','dompdf') DEFAULT 'snappy',
  status ENUM('active','inactive') DEFAULT 'active',
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_definition_code (definition_code),
  INDEX idx_template (template_id),
  INDEX idx_status_engine (status, render_engine),
  INDEX idx_datasource (data_source_class),
  CONSTRAINT fk_rdef_template FOREIGN KEY (template_id) REFERENCES report_templates(id) ON DELETE RESTRICT,
  CONSTRAINT fk_rdef_cby FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_rdef_uby FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_rdef_dby FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3a) report_definition_columns: UI-configurable columns (order/label/visibility/format)
CREATE TABLE report_definition_columns (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  definition_id BIGINT UNSIGNED NOT NULL,
  field_key VARCHAR(150) NOT NULL,              -- dot-key from data source, e.g., 'student.name_en' or 'class.code'
  label_en VARCHAR(200) NULL,
  label_ta VARCHAR(200) NULL,
  label_si VARCHAR(200) NULL,
  label_ta_ttf VARCHAR(200) NULL,
  label_si_ttf VARCHAR(200) NULL,
  visible BOOLEAN DEFAULT TRUE,
  order_no INT DEFAULT 0,
  width_mm DECIMAL(6,2) NULL,
  align ENUM('left','center','right') DEFAULT 'left',
  format ENUM('text','number','date','datetime','currency','boolean','html') DEFAULT 'text',
  options_json JSON NULL,                        -- e.g., number precision, date format, currency code
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_def_field (definition_id, field_key),
  INDEX idx_def_order (definition_id, order_no),
  CONSTRAINT fk_rdc_def FOREIGN KEY (definition_id) REFERENCES report_definitions(id) ON DELETE CASCADE,
  CONSTRAINT fk_rdc_cby FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_rdc_uby FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_rdc_dby FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3b) report_definition_filters: UI-configurable filters with JSON value(s)
CREATE TABLE report_definition_filters (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  definition_id BIGINT UNSIGNED NOT NULL,
  field_key VARCHAR(150) NOT NULL,             -- key used by data source
  operator ENUM('=','!=','>','>=','<','<=','between','in','not_in','like','ilike','starts_with','ends_with','is_null','is_not_null') NOT NULL,
  value_json JSON NULL,                        -- single or array of values; for between: { "from":..., "to":... }
  logic_group VARCHAR(50) NULL,                -- e.g., 'AND1', 'OR1' to group clauses in UI
  order_no INT DEFAULT 0,
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  INDEX idx_def_filter (definition_id, order_no),
  CONSTRAINT fk_rdf_def FOREIGN KEY (definition_id) REFERENCES report_definitions(id) ON DELETE CASCADE,
  CONSTRAINT fk_rdf_cby FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_rdf_uby FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_rdf_dby FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3c) report_definition_sorts: UI-configurable sort order
CREATE TABLE report_definition_sorts (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  definition_id BIGINT UNSIGNED NOT NULL,
  field_key VARCHAR(150) NOT NULL,
  direction ENUM('asc','desc') DEFAULT 'asc',
  order_no INT DEFAULT 0,
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  UNIQUE KEY uk_def_sort_order (definition_id, order_no),
  INDEX idx_def_field (definition_id, field_key),
  CONSTRAINT fk_rds_def FOREIGN KEY (definition_id) REFERENCES report_definitions(id) ON DELETE CASCADE,
  CONSTRAINT fk_rds_cby FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_rds_uby FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_rds_dby FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4) report_generation_jobs: async queue tracking for PDFs/CSVs
CREATE TABLE report_generation_jobs (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  definition_id BIGINT UNSIGNED NOT NULL,
  requested_by BIGINT UNSIGNED NULL,
  request_params JSON NULL,              -- effective params merged with defaults at enqueue
  priority TINYINT UNSIGNED DEFAULT 3,   -- 1=highest ... 5=lowest
  status ENUM('queued','processing','success','failed','canceled') DEFAULT 'queued',
  engine ENUM('snappy','dompdf') NULL,   -- snapshot of renderer used
  output_format ENUM('pdf','csv','xlsx','zip') DEFAULT 'pdf',
  queued_at TIMESTAMP NULL,
  started_at TIMESTAMP NULL,
  completed_at TIMESTAMP NULL,
  failed_at TIMESTAMP NULL,
  storage_path VARCHAR(500) NULL,
  file_size_bytes BIGINT UNSIGNED NULL,
  page_count INT UNSIGNED NULL,
  attempt_count SMALLINT UNSIGNED DEFAULT 0,
  last_error TEXT NULL,
  correlation_id VARCHAR(100) NULL,      -- idempotency/grouping key
  expires_at TIMESTAMP NULL,             -- optional cleanup threshold
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  deleted_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  INDEX idx_def (definition_id),
  INDEX idx_req_by (requested_by),
  INDEX idx_status_prio (status, priority),
  INDEX idx_times (queued_at, started_at, completed_at),
  INDEX idx_corr (correlation_id),
  CONSTRAINT fk_rjob_def FOREIGN KEY (definition_id) REFERENCES report_definitions(id) ON DELETE RESTRICT,
  CONSTRAINT fk_rjob_user FOREIGN KEY (requested_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_rjob_cby FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_rjob_uby FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_rjob_dby FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

COMMIT;

SET FOREIGN_KEY_CHECKS = @OLD_FOREIGN_KEY_CHECKS;
