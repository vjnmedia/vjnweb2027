-- ============================================================================
-- Migration 012: Page Content CMS
-- ============================================================================
-- Lets admins edit the editorial copy (hero, intro, mission/vision, CTAs,
-- stats, ...) of the hand-built public page templates without touching PHP.
--
-- IMPORTANT — this migration ADAPTS three tables that already existed in the
-- schema (`pages`, `seo_settings`, `impact_stats`) but were never wired up to
-- any code (confirmed: zero references anywhere in the app). Rather than
-- creating a second, competing set of "pages"-shaped tables, we finish
-- wiring these up:
--   - `pages`        → one row per editable page (about, contact, ...)
--   - `seo_settings` → becomes the page-level SEO override store
--   - `impact_stats` → becomes the structured store for a page's "stats"
--                      section (existing 4 rows are untouched, left
--                      unscoped/legacy with section_id = NULL)
-- `page_sections` and `page_revisions` are new — no prior table covered them.
--
-- This is a one-time developer-run migration against the current schema
-- state, not a repeatable no-op like some earlier migrations.
-- ============================================================================

-- ----------------------------------------------------------------------------
-- 1. `pages` — drop the unused per-language-row design (this project's
--    bilingual convention is `_fr`-suffixed columns/keys in one row, not a
--    separate row per language), add the columns an editable page needs.
-- ----------------------------------------------------------------------------
ALTER TABLE `pages`
    DROP KEY `unique_slug_lang`,
    DROP COLUMN `lang`,
    ADD COLUMN `template` VARCHAR(50) NOT NULL DEFAULT 'default' AFTER `slug`,
    ADD COLUMN `published_at` DATETIME NULL DEFAULT NULL AFTER `status`,
    ADD COLUMN `created_by` VARCHAR(36) NULL DEFAULT NULL AFTER `published_at`,
    ADD COLUMN `updated_by` VARCHAR(36) NULL DEFAULT NULL AFTER `created_by`,
    ALTER `status` SET DEFAULT 'draft';

-- `content`, `meta_title`, `meta_description`, `og_image` are left in place
-- but unused by the new code (SEO now lives in `seo_settings`; section copy
-- lives in `page_sections`) — reserved/legacy, harmless to keep.

-- ----------------------------------------------------------------------------
-- 2. `page_sections` — the curated, developer-defined editable slots on a
--    page (hero, mission_vision, cta, ...). `section_key` is the stable slot
--    name a fixed-template page's PHP looks up; for a future generic page
--    (template = 'default') admins may add/remove/reorder freely instead.
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `page_sections` (
    `id`             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `page_id`        INT UNSIGNED NOT NULL,
    `section_key`    VARCHAR(60)  NOT NULL,
    `section_type`   VARCHAR(30)  NOT NULL,
    `title`          VARCHAR(150) DEFAULT NULL COMMENT 'Internal admin-facing label, e.g. "Mission & Vision"',
    `content_json`   LONGTEXT     DEFAULT NULL COMMENT 'Field shape depends on section_type; bilingual via _fr-suffixed keys',
    `display_order`  INT NOT NULL DEFAULT 0,
    `is_visible`     TINYINT(1) NOT NULL DEFAULT 1,
    `created_at`     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_page_section_key` (`page_id`, `section_key`),
    KEY `idx_page_order` (`page_id`, `display_order`),
    CONSTRAINT `fk_page_sections_page` FOREIGN KEY (`page_id`) REFERENCES `pages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 3. `impact_stats` — scope it to a `stats`-type section. Existing 4 rows
--    (seeded from an earlier scaffold, never activated) are left untouched
--    with section_id = NULL.
-- ----------------------------------------------------------------------------
ALTER TABLE `impact_stats`
    ADD COLUMN `section_id` INT UNSIGNED NULL DEFAULT NULL AFTER `id`,
    ADD COLUMN `label_fr` VARCHAR(255) NULL DEFAULT NULL AFTER `label`,
    ADD COLUMN `description_fr` TEXT NULL DEFAULT NULL AFTER `description`,
    ADD KEY `idx_section` (`section_id`),
    ADD CONSTRAINT `fk_impact_stats_section` FOREIGN KEY (`section_id`) REFERENCES `page_sections` (`id`) ON DELETE CASCADE;

-- ----------------------------------------------------------------------------
-- 4. `seo_settings` — page-level SEO override store (defaults still come
--    from the `settings` table's `seo_*` keys via SettingRepository).
-- ----------------------------------------------------------------------------
ALTER TABLE `seo_settings`
    ADD COLUMN `robots` VARCHAR(50) NULL DEFAULT NULL AFTER `og_image`;

-- ----------------------------------------------------------------------------
-- 5. `page_revisions` — a full sections+SEO snapshot on every publish, so an
--    admin can restore an earlier version instead of re-typing lost content.
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `page_revisions` (
    `id`                INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `page_id`           INT UNSIGNED NOT NULL,
    `version`           INT UNSIGNED NOT NULL,
    `content_snapshot`  LONGTEXT NOT NULL COMMENT 'JSON: {sections:[...], seo:{...}}',
    `created_by`        VARCHAR(36) NULL DEFAULT NULL,
    `created_at`        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_page_version` (`page_id`, `version`),
    CONSTRAINT `fk_page_revisions_page` FOREIGN KEY (`page_id`) REFERENCES `pages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
