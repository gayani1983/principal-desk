-- This schema assumes the following tables already exist:
-- 1. `users` (PK: id) - For audit columns
-- 2. `master_academic_years` (PK: id) - The "Blueprint"
-- 3. `master_staff` (PK: id) - For event organizers
-- 4. `master_resources` (PK: id) - For event venues

-- --------------------------------------------------------
--
-- Table 1: `admin_ministry_circular_logs`
-- Purpose: Stores the Ministry Circular "Plan" header.
-- This is the main "Plan" table. It links a `master_academic_year` (e.g., "2026")
-- to a specific `circular_number` (e.g., "30/2025") and `school_type`.
-- This allows storing both "Sinhala/Tamil" and "Muslim" school plans for the same year.
-- The `replaced_circular_log_id` provides an audit trail for amendments.
--
-- --------------------------------------------------------

CREATE TABLE `admin_ministry_circular_logs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `master_academic_year_id` bigint(20) UNSIGNED NOT NULL,
  `circular_number` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `school_type` enum('sinhala_tamil','muslim') COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('active','archived') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `replaced_circular_log_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_year_school_type` (`master_academic_year_id`,`school_type`),
  KEY `idx_status` (`status`),
  KEY `idx_circular_log_created_by` (`created_by`),
  KEY `idx_circular_log_updated_by` (`updated_by`),
  KEY `idx_circular_log_deleted_by` (`deleted_by`),
  CONSTRAINT `fk_circular_log_to_academic_year` FOREIGN KEY (`master_academic_year_id`) REFERENCES `master_academic_years` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_circular_log_to_self` FOREIGN KEY (`replaced_circular_log_id`) REFERENCES `admin_ministry_circular_logs` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_circular_log_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_circular_log_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_circular_log_deleted_by` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
--
-- Table 2: `admin_academic_terms`
-- Purpose: Stores the term "Phases" (date ranges) from the active circular.
-- Example: Term 1, Phase 1 (2026-01-01 to 2026-02-13).
-- This is one of the "Plan" tables used to generate the 365-day master calendars.
--
-- --------------------------------------------------------

CREATE TABLE `admin_academic_terms` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `circular_log_id` bigint(20) UNSIGNED NOT NULL,
  `term_number` tinyint(4) NOT NULL,
  `phase_number` tinyint(4) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_circular_term_phase` (`circular_log_id`,`term_number`,`phase_number`),
  KEY `idx_start_date` (`start_date`),
  KEY `idx_end_date` (`end_date`),
  KEY `idx_term_created_by` (`created_by`),
  KEY `idx_term_updated_by` (`updated_by`),
  KEY `idx_term_deleted_by` (`deleted_by`),
  CONSTRAINT `fk_term_to_circular_log` FOREIGN KEY (`circular_log_id`) REFERENCES `admin_ministry_circular_logs` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_term_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_term_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_term_deleted_by` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
--
-- Table 3: `admin_holidays`
-- Purpose: Stores the official list of public holidays from the circular's annex.
-- This is the second "Plan" table used to generate the 365-day master calendars.
--
-- --------------------------------------------------------

CREATE TABLE `admin_holidays` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `circular_log_id` bigint(20) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `holiday_type` enum('public','poya','bank','special_event') COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_en` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_ta` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name_si` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name_ta_ttf` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name_si_ttf` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_circular_date` (`circular_log_id`,`date`),
  KEY `idx_holiday_created_by` (`created_by`),
  KEY `idx_holiday_updated_by` (`updated_by`),
  KEY `idx_holiday_deleted_by` (`deleted_by`),
  CONSTRAINT `fk_holiday_to_circular_log` FOREIGN KEY (`circular_log_id`) REFERENCES `admin_ministry_circular_logs` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_holiday_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_holiday_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_holiday_deleted_by` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
--
-- Table 4a: `master_calendar_days_tamil_sinhala` (GENERATED)
-- Purpose: The 365-day calculated "Base Calendar" (Blueprint) for Sinhala/Tamil schools.
-- This table is GENERATED by a script from the "Plan" tables.
-- It is the "source of truth" for the UI and other modules.
-- It is not edited manually; `admin_calendar_overrides` is used for changes.
--
-- --------------------------------------------------------

CREATE TABLE `master_calendar_days_tamil_sinhala` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `master_academic_year_id` bigint(20) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `day_of_week` tinyint(4) NOT NULL COMMENT '1=Monday, 7=Sunday',
  `is_school_day` tinyint(1) NOT NULL DEFAULT '0',
  `day_type` enum('school_day','weekend','public_holiday','term_vacation') COLLATE utf8mb4_unicode_ci NOT NULL,
  `term_number` tinyint(4) DEFAULT NULL,
  `phase_number` tinyint(4) DEFAULT NULL,
  `week_of_year` tinyint(4) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_year_date` (`master_academic_year_id`,`date`),
  KEY `idx_date` (`date`),
  KEY `idx_day_type` (`day_type`),
  CONSTRAINT `fk_cal_ts_to_academic_year` FOREIGN KEY (`master_academic_year_id`) REFERENCES `master_academic_years` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
--
-- Table 4b: `master_calendar_days_muslim` (GENERATED)
-- Purpose: The 365-day calculated "Base Calendar" (Blueprint) for Muslim schools.
-- This table is GENERATED by a script.
-- It provides the specific calendar for Muslim schools, which differs from the main one.
--
-- --------------------------------------------------------

CREATE TABLE `master_calendar_days_muslim` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `master_academic_year_id` bigint(20) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `day_of_week` tinyint(4) NOT NULL COMMENT '1=Monday, 7=Sunday',
  `is_school_day` tinyint(1) NOT NULL DEFAULT '0',
  `day_type` enum('school_day','weekend','public_holiday','term_vacation') COLLATE utf8mb4_unicode_ci NOT NULL,
  `term_number` tinyint(4) DEFAULT NULL,
  `phase_number` tinyint(4) DEFAULT NULL,
  `week_of_year` tinyint(4) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_year_date` (`master_academic_year_id`,`date`),
  KEY `idx_date` (`date`),
  KEY `idx_day_type` (`day_type`),
  CONSTRAINT `fk_cal_m_to_academic_year` FOREIGN KEY (`master_academic_year_id`) REFERENCES `master_academic_years` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
--
-- Table 5: `admin_calendar_overrides`
-- Purpose: Stores all amendments, disaster closures, or compensatory school days.
-- This is the "Exception" table. A row here has the HIGHEST priority and
-- overrides the generated `master_calendar_days` tables.
-- Example: Add a row with `is_school_day = FALSE` for a "Flood Closure".
--
-- --------------------------------------------------------

CREATE TABLE `admin_calendar_overrides` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `master_academic_year_id` bigint(20) UNSIGNED NOT NULL,
  `school_type` enum('All','Muslim','Sinhala_Tamil') COLLATE utf8mb4_unicode_ci NOT NULL,
  `date` date NOT NULL,
  `is_school_day` tinyint(1) NOT NULL,
  `reason_en` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reason_ta` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reason_si` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reason_ta_ttf` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reason_si_ttf` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_year_type_date` (`master_academic_year_id`,`school_type`,`date`),
  KEY `idx_date` (`date`),
  KEY `idx_override_created_by` (`created_by`),
  KEY `idx_override_updated_by` (`updated_by`),
  KEY `idx_override_deleted_by` (`deleted_by`),
  CONSTRAINT `fk_override_to_academic_year` FOREIGN KEY (`master_academic_year_id`) REFERENCES `master_academic_years` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_override_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_override_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_override_deleted_by` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
--
-- Table 6: `admin_school_calender`
-- Purpose: Stores the unique school's specific events (diary) like "Staff Meeting".
-- This table is for "Admin", "Curriculum", and "Co-Curriculum" events.
-- The UI uses the `master_calendar_days_*` tables to validate that the `date` is a school day.
--
-- --------------------------------------------------------

CREATE TABLE `admin_school_calender` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `date` date NOT NULL,
  `type` enum('curriculum','co_curriculum','administration','other') COLLATE utf8mb4_unicode_ci NOT NULL,
  `title_en` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title_ta` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title_si` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title_ta_ttf` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title_si_ttf` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `organizer_staff_id` bigint(20) UNSIGNED DEFAULT NULL,
  `venue_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_date` (`date`),
  KEY `idx_type` (`type`),
  KEY `idx_event_created_by` (`created_by`),
  KEY `idx_event_updated_by` (`updated_by`),
  KEY `idx_event_deleted_by` (`deleted_by`),
  CONSTRAINT `fk_event_to_staff` FOREIGN KEY (`organizer_staff_id`) REFERENCES `master_staff` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_event_to_resource` FOREIGN KEY (`venue_id`) REFERENCES `master_resources` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_event_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_event_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_event_deleted_by` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
--
-- Table 7: `admin_moe_events` (PREFIX CHANGED)
-- Purpose: Stores Ministry-level, multi-day events like "Reading Month" or "Science Week".
-- This is a flexible alternative to adding many columns to the base calendar tables.
--
-- --------------------------------------------------------

CREATE TABLE `admin_moe_events` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `master_academic_year_id` bigint(20) UNSIGNED NOT NULL,
  `school_type` enum('All','Muslim','Sinhala_Tamil') COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `title_en` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title_ta` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title_si` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title_ta_ttf` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title_si_ttf` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `details_en` text COLLATE utf8mb4_unicode_ci,
  `details_ta` text COLLATE utf8mb4_unicode_ci,
  `details_si` text COLLATE utf8mb4_unicode_ci,
  `details_ta_ttf` text COLLATE utf8mb4_unicode_ci,
  `details_si_ttf` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_date_range` (`start_date`,`end_date`),
  KEY `idx_school_type` (`school_type`),
  KEY `idx_moe_event_created_by` (`created_by`),
  KEY `idx_moe_event_updated_by` (`updated_by`),
  KEY `idx_moe_event_deleted_by` (`deleted_by`),
  CONSTRAINT `fk_moe_event_to_academic_year` FOREIGN KEY (`master_academic_year_id`) REFERENCES `master_academic_years` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_moe_event_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_moe_event_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_moe_event_deleted_by` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
