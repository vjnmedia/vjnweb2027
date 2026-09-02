-- ============================================================================
-- Migration 005: Homepage hero slider
-- ============================================================================
-- Backs the CMS-driven homepage hero. No existing table covers this: `media`
-- and `media_library` are empty asset stores with no editorial fields, and
-- gallery_items is album-scoped, so a dedicated table is the right home.
--
-- French columns are optional. The site is bilingual and the hero is its most
-- visible copy, so each text field has an FR counterpart that falls back to
-- English when left empty.
--
-- Safe to re-run.
-- ============================================================================

CREATE TABLE IF NOT EXISTS `hero_slides` (
    `id`                  INT UNSIGNED NOT NULL AUTO_INCREMENT,

    -- Editorial copy (EN)
    `eyebrow`             VARCHAR(120)  DEFAULT NULL,
    `title`               VARCHAR(255)  NOT NULL,
    `description`         VARCHAR(500)  DEFAULT NULL,

    -- Editorial copy (FR — optional, falls back to EN)
    `eyebrow_fr`          VARCHAR(120)  DEFAULT NULL,
    `title_fr`            VARCHAR(255)  DEFAULT NULL,
    `description_fr`      VARCHAR(500)  DEFAULT NULL,

    -- Imagery
    `desktop_image`       VARCHAR(500)  DEFAULT NULL,
    `mobile_image`        VARCHAR(500)  DEFAULT NULL,
    `alt_text`            VARCHAR(255)  DEFAULT NULL,

    -- Art direction: where to anchor the crop, and how hard to shade the
    -- text side. Lets an editor keep a face clear of the headline without
    -- re-cropping the source file.
    `focal_x`             TINYINT UNSIGNED NOT NULL DEFAULT 50,
    `focal_y`             TINYINT UNSIGNED NOT NULL DEFAULT 50,
    `text_align`          ENUM('left','right') NOT NULL DEFAULT 'left',
    `overlay_strength`    TINYINT UNSIGNED NOT NULL DEFAULT 70,

    -- Calls to action
    `primary_cta_text`    VARCHAR(80)   DEFAULT NULL,
    `primary_cta_url`     VARCHAR(500)  DEFAULT NULL,
    `primary_cta_text_fr` VARCHAR(80)   DEFAULT NULL,
    `secondary_cta_text`  VARCHAR(80)   DEFAULT NULL,
    `secondary_cta_url`   VARCHAR(500)  DEFAULT NULL,
    `secondary_cta_text_fr` VARCHAR(80) DEFAULT NULL,

    -- Optional micro-metadata badge (verified facts only, e.g. "SINCE 2002")
    `badge`               VARCHAR(80)   DEFAULT NULL,

    -- Publication control
    `display_order`       INT NOT NULL DEFAULT 0,
    `status`              ENUM('published','draft','archived') NOT NULL DEFAULT 'draft',
    `start_at`            DATETIME DEFAULT NULL,
    `end_at`              DATETIME DEFAULT NULL,

    `created_at`          TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`          TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    KEY `idx_status` (`status`),
    KEY `idx_display_order` (`display_order`),
    KEY `idx_window` (`start_at`, `end_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
