-- Document Management Schema
-- Tables: doc_types, circulars, doc_locations, doc_tags, circular_tag, circular_attachments
-- Includes audit columns (created_by, updated_by, deleted_by), timestamps, PK/UK/FK constraints, and indexes.

-- 1. Document Types
CREATE TABLE IF NOT EXISTS doc_types (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    type_name ENUM('letter', 'circular', 'handbook') NOT NULL,
    description VARCHAR(255) NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL DEFAULT NULL,
    created_by BIGINT UNSIGNED NULL,
    updated_by BIGINT UNSIGNED NULL,
    deleted_by BIGINT UNSIGNED NULL,
    CONSTRAINT uk_doc_types_type_name UNIQUE (type_name),
    CONSTRAINT fk_doc_types_created_by FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    CONSTRAINT fk_doc_types_updated_by FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
    CONSTRAINT fk_doc_types_deleted_by FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_doc_types_is_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Circulars (core document table)
CREATE TABLE IF NOT EXISTS circulars (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    doc_type_id BIGINT UNSIGNED NOT NULL,
    circular_code VARCHAR(64) NOT NULL,
    date_issued DATE NOT NULL,
    title_en VARCHAR(255) NOT NULL,
    title_ta_ui VARCHAR(255) NULL,
    title_si_ui VARCHAR(255) NULL,
    title_ta_ttf VARCHAR(255) NULL,
    title_si_ttf VARCHAR(255) NULL,
    signed_by VARCHAR(191) NULL,
    ministry_id BIGINT UNSIGNED NULL,
    source_url VARCHAR(500) NULL,
    is_amended ENUM('yes', 'no') NOT NULL DEFAULT 'no',
    tags_for_search JSON NULL,
    summary TEXT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL DEFAULT NULL,
    created_by BIGINT UNSIGNED NULL,
    updated_by BIGINT UNSIGNED NULL,
    deleted_by BIGINT UNSIGNED NULL,
    CONSTRAINT uk_circulars_code UNIQUE (circular_code),
    CONSTRAINT fk_circulars_doc_type_id FOREIGN KEY (doc_type_id) REFERENCES doc_types(id) ON DELETE RESTRICT,
    CONSTRAINT fk_circulars_ministry_id FOREIGN KEY (ministry_id) REFERENCES doc_ministries(id) ON DELETE SET NULL,
    CONSTRAINT fk_circulars_created_by FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    CONSTRAINT fk_circulars_updated_by FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
    CONSTRAINT fk_circulars_deleted_by FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_circulars_date_issued (date_issued),
    INDEX idx_circulars_signed_by (signed_by),
    INDEX idx_circulars_is_amended (is_amended),
    FULLTEXT INDEX ft_circulars_titles (title_en, title_ta_ui, title_si_ui)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Ministries (supporting reference table)
CREATE TABLE IF NOT EXISTS doc_ministries (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ministry_name VARCHAR(191) NOT NULL,
    ministry_code VARCHAR(32) NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL DEFAULT NULL,
    created_by BIGINT UNSIGNED NULL,
    updated_by BIGINT UNSIGNED NULL,
    deleted_by BIGINT UNSIGNED NULL,
    CONSTRAINT uk_doc_ministries_name UNIQUE (ministry_name),
    CONSTRAINT fk_doc_ministries_created_by FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    CONSTRAINT fk_doc_ministries_updated_by FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
    CONSTRAINT fk_doc_ministries_deleted_by FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_doc_ministries_code (ministry_code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Physical Storage Locations
CREATE TABLE IF NOT EXISTS doc_locations (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    circular_id BIGINT UNSIGNED NOT NULL,
    almirah_no VARCHAR(50) NOT NULL,
    track_no VARCHAR(50) NULL,
    shelf_label VARCHAR(50) NULL,
    notes VARCHAR(255) NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL DEFAULT NULL,
    created_by BIGINT UNSIGNED NULL,
    updated_by BIGINT UNSIGNED NULL,
    deleted_by BIGINT UNSIGNED NULL,
    CONSTRAINT uk_doc_locations_unique UNIQUE (almirah_no, track_no, circular_id),
    CONSTRAINT fk_doc_locations_circular_id FOREIGN KEY (circular_id) REFERENCES circulars(id) ON DELETE CASCADE,
    CONSTRAINT fk_doc_locations_created_by FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    CONSTRAINT fk_doc_locations_updated_by FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
    CONSTRAINT fk_doc_locations_deleted_by FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_doc_locations_almirah (almirah_no)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Document Tags (normalized tag vocabulary)
CREATE TABLE IF NOT EXISTS doc_tags (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tag_name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL DEFAULT NULL,
    created_by BIGINT UNSIGNED NULL,
    updated_by BIGINT UNSIGNED NULL,
    deleted_by BIGINT UNSIGNED NULL,
    CONSTRAINT uk_doc_tags_slug UNIQUE (slug),
    CONSTRAINT uk_doc_tags_tag_name UNIQUE (tag_name),
    CONSTRAINT fk_doc_tags_created_by FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    CONSTRAINT fk_doc_tags_updated_by FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
    CONSTRAINT fk_doc_tags_deleted_by FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Pivot table between circulars and tags
CREATE TABLE IF NOT EXISTS circular_tag (
    circular_id BIGINT UNSIGNED NOT NULL,
    doc_tag_id BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    created_by BIGINT UNSIGNED NULL,
    PRIMARY KEY (circular_id, doc_tag_id),
    CONSTRAINT fk_circular_tag_circular_id FOREIGN KEY (circular_id) REFERENCES circulars(id) ON DELETE CASCADE,
    CONSTRAINT fk_circular_tag_doc_tag_id FOREIGN KEY (doc_tag_id) REFERENCES doc_tags(id) ON DELETE CASCADE,
    CONSTRAINT fk_circular_tag_created_by FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Attachments metadata for circulars (optional digital copies)
CREATE TABLE IF NOT EXISTS circular_attachments (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    circular_id BIGINT UNSIGNED NOT NULL,
    storage_disk VARCHAR(50) NOT NULL DEFAULT 'public',
    file_path VARCHAR(255) NOT NULL,
    original_filename VARCHAR(255) NULL,
    mime_type VARCHAR(100) NULL,
    file_size BIGINT UNSIGNED NULL,
    checksum VARCHAR(64) NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL DEFAULT NULL,
    created_by BIGINT UNSIGNED NULL,
    updated_by BIGINT UNSIGNED NULL,
    deleted_by BIGINT UNSIGNED NULL,
    CONSTRAINT fk_circular_attachments_circular_id FOREIGN KEY (circular_id) REFERENCES circulars(id) ON DELETE CASCADE,
    CONSTRAINT fk_circular_attachments_created_by FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    CONSTRAINT fk_circular_attachments_updated_by FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
    CONSTRAINT fk_circular_attachments_deleted_by FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_circular_attachments_circular (circular_id),
    INDEX idx_circular_attachments_file_path (file_path)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
