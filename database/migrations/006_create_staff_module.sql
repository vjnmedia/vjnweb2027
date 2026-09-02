-- ============================================================================
-- Migration 006: Staff Directory CMS module
-- ============================================================================
-- Upgrades the existing flat `staff` table (52 real records, free-text
-- department/position) into a relational CMS: departments, a controlled
-- position list, and many-to-many links to programs and projects.
--
-- Audit findings that shaped this design (see final report for detail):
--   - "Field Officer" appears under 4 different departments in the live
--     data, so positions are NOT department-scoped (the department-scoped
--     `staff_positions.department_id` suggested in the brief does not match
--     reality) — positions are a flat, department-agnostic controlled list.
--   - department/position values are migrated to the new tables VERBATIM,
--     including known data-entry issues (e.g. "Finance and Administration
--     Assistant" stored as a department for 4 people) and irrecoverable
--     encoding loss in ~5 names (literal '?' bytes already in the DB before
--     this migration — not something SQL can undo). Nothing is silently
--     "corrected"; VJN can fix specific records via the new admin UI.
--
-- Existing `staff.id` values are preserved so any future external reference
-- keeps working. Safe to re-run.
-- ============================================================================

-- ── Departments ─────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `departments` (
    `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name`          VARCHAR(150) NOT NULL,
    `slug`          VARCHAR(150) NOT NULL,
    `description`   TEXT DEFAULT NULL,
    `head_staff_id` INT DEFAULT NULL, -- signed to match staff.id (int(11), not unsigned)
    `display_order` INT NOT NULL DEFAULT 0,
    `status`        ENUM('active','archived') NOT NULL DEFAULT 'active',
    `created_at`    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `slug` (`slug`),
    KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Idempotent type correction: an earlier run of this migration (before the
-- signedness fix below) may have created head_staff_id as UNSIGNED, which
-- cannot hold an FK to staff.id (signed int(11)). Safe to run even when the
-- column is already correct.
ALTER TABLE `departments` MODIFY COLUMN `head_staff_id` INT DEFAULT NULL;

-- ── Positions (flat, controlled — see note above on why not department-scoped) ──
CREATE TABLE IF NOT EXISTS `staff_positions` (
    `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title`         VARCHAR(150) NOT NULL,
    `slug`          VARCHAR(150) NOT NULL,
    `description`   TEXT DEFAULT NULL,
    `display_order` INT NOT NULL DEFAULT 0,
    `status`        ENUM('active','archived') NOT NULL DEFAULT 'active',
    `created_at`    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `slug` (`slug`),
    KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Upgrade the existing staff table in place ──────────────────────────────
ALTER TABLE `staff`
    ADD COLUMN IF NOT EXISTS `first_name`   VARCHAR(100) NULL AFTER `name`,
    ADD COLUMN IF NOT EXISTS `middle_name`  VARCHAR(100) NULL AFTER `first_name`,
    ADD COLUMN IF NOT EXISTS `last_name`    VARCHAR(100) NULL AFTER `middle_name`,
    ADD COLUMN IF NOT EXISTS `full_name`    VARCHAR(255) NULL AFTER `last_name`,
    ADD COLUMN IF NOT EXISTS `slug`         VARCHAR(255) NULL AFTER `full_name`,
    ADD COLUMN IF NOT EXISTS `position_id`  INT UNSIGNED NULL AFTER `position`,
    ADD COLUMN IF NOT EXISTS `department_id` INT UNSIGNED NULL AFTER `department`,
    ADD COLUMN IF NOT EXISTS `short_bio`    VARCHAR(300) NULL AFTER `bio`,
    ADD COLUMN IF NOT EXISTS `biography`    LONGTEXT NULL AFTER `short_bio`,
    ADD COLUMN IF NOT EXISTS `show_phone_publicly` TINYINT(1) NOT NULL DEFAULT 0 AFTER `phone`,
    ADD COLUMN IF NOT EXISTS `linkedin_url` VARCHAR(500) NULL AFTER `show_phone_publicly`,
    ADD COLUMN IF NOT EXISTS `website_url`  VARCHAR(500) NULL AFTER `linkedin_url`,
    ADD COLUMN IF NOT EXISTS `employment_status` ENUM('full_time','part_time','contract','intern','volunteer','former') NOT NULL DEFAULT 'full_time' AFTER `website_url`,
    ADD COLUMN IF NOT EXISTS `is_leadership` TINYINT(1) NOT NULL DEFAULT 0 AFTER `is_senior_management`,
    ADD COLUMN IF NOT EXISTS `is_featured`  TINYINT(1) NOT NULL DEFAULT 0 AFTER `is_leadership`,
    ADD COLUMN IF NOT EXISTS `is_public`    TINYINT(1) NOT NULL DEFAULT 1 AFTER `is_featured`,
    ADD COLUMN IF NOT EXISTS `status`       ENUM('active','inactive','on_leave','former','archived') NOT NULL DEFAULT 'active' AFTER `is_public`,
    ADD COLUMN IF NOT EXISTS `seo_title`       VARCHAR(255) NULL AFTER `status`,
    ADD COLUMN IF NOT EXISTS `seo_description` VARCHAR(500) NULL AFTER `seo_title`,
    ADD COLUMN IF NOT EXISTS `og_image`        VARCHAR(500) NULL AFTER `seo_description`,
    ADD COLUMN IF NOT EXISTS `created_by`    VARCHAR(36) NULL AFTER `og_image`,
    ADD COLUMN IF NOT EXISTS `updated_by`    VARCHAR(36) NULL AFTER `created_by`;

-- Composite/simple indexes and FKs, added only if not already present
SET @idx := (SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='staff' AND INDEX_NAME='slug');
SET @sql := IF(@idx>0, 'SELECT "slug idx exists"', 'ALTER TABLE `staff` ADD UNIQUE KEY `slug` (`slug`)');
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;

SET @idx := (SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='staff' AND INDEX_NAME='idx_position_id');
SET @sql := IF(@idx>0, 'SELECT "idx exists"', 'ALTER TABLE `staff` ADD KEY `idx_position_id` (`position_id`)');
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;

SET @idx := (SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='staff' AND INDEX_NAME='idx_department_id');
SET @sql := IF(@idx>0, 'SELECT "idx exists"', 'ALTER TABLE `staff` ADD KEY `idx_department_id` (`department_id`)');
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;

SET @idx := (SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='staff' AND INDEX_NAME='idx_status_new');
SET @sql := IF(@idx>0, 'SELECT "idx exists"', 'ALTER TABLE `staff` ADD KEY `idx_status_new` (`status`)');
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;

SET @fk := (SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='staff' AND CONSTRAINT_NAME='fk_staff_position');
SET @sql := IF(@fk>0, 'SELECT "fk exists"', 'ALTER TABLE `staff` ADD CONSTRAINT `fk_staff_position` FOREIGN KEY (`position_id`) REFERENCES `staff_positions` (`id`) ON DELETE SET NULL');
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;

SET @fk := (SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='staff' AND CONSTRAINT_NAME='fk_staff_department');
SET @sql := IF(@fk>0, 'SELECT "fk exists"', 'ALTER TABLE `staff` ADD CONSTRAINT `fk_staff_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL');
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;

-- Department head, added now that `staff` has everything `departments` needs to reference
SET @fk := (SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='departments' AND CONSTRAINT_NAME='fk_department_head');
SET @sql := IF(@fk>0, 'SELECT "fk exists"', 'ALTER TABLE `departments` ADD CONSTRAINT `fk_department_head` FOREIGN KEY (`head_staff_id`) REFERENCES `staff` (`id`) ON DELETE SET NULL');
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;

-- ── Many-to-many: staff <-> programs ────────────────────────────────────
CREATE TABLE IF NOT EXISTS `staff_programs` (
    `staff_id`   INT NOT NULL, -- signed to match staff.id (int(11), not unsigned)
    `program_id` INT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`staff_id`, `program_id`),
    KEY `idx_program` (`program_id`),
    CONSTRAINT `fk_staffprog_staff` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_staffprog_program` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Many-to-many: staff <-> projects ────────────────────────────────────
CREATE TABLE IF NOT EXISTS `staff_projects` (
    `staff_id`   INT NOT NULL, -- signed to match staff.id (int(11), not unsigned)
    `project_id` INT UNSIGNED NOT NULL,
    `role`       VARCHAR(150) DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`staff_id`, `project_id`),
    KEY `idx_project` (`project_id`),
    CONSTRAINT `fk_staffproj_staff` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_staffproj_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
