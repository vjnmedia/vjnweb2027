-- ============================================================
-- Migration 011: VJN Gallery Module & Central Media Library Integration
-- Upgrades gallery_albums and creates gallery_album_media
-- ============================================================

-- 1. Upgrade gallery_albums Table if needed or recreate with full columns
CREATE TABLE IF NOT EXISTS `gallery_albums_new` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `uuid` VARCHAR(36) NOT NULL UNIQUE,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL UNIQUE,
  `description` TEXT NULL,
  `cover_media_id` INT UNSIGNED NULL,
  `cover_image` VARCHAR(255) NULL,
  `category` VARCHAR(100) NULL,
  `program_id` INT UNSIGNED NULL,
  `project_id` INT UNSIGNED NULL,
  `event_id` INT UNSIGNED NULL,
  `album_date` DATE NULL,
  `location` VARCHAR(255) NULL,
  `photographer` VARCHAR(255) NULL,
  `status` ENUM('draft', 'published', 'archived') NOT NULL DEFAULT 'published',
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `display_order` INT NOT NULL DEFAULT 0,
  `views` INT NOT NULL DEFAULT 0,
  `seo_title` VARCHAR(255) NULL,
  `seo_description` TEXT NULL,
  `created_by` VARCHAR(36) NULL,
  `updated_by` VARCHAR(36) NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_gal_slug` (`slug`),
  INDEX `idx_gal_status` (`status`),
  INDEX `idx_gal_featured` (`is_featured`),
  INDEX `idx_gal_date` (`album_date`),
  INDEX `idx_gal_cat` (`category`),
  INDEX `idx_gal_program` (`program_id`),
  INDEX `idx_gal_project` (`project_id`),
  INDEX `idx_gal_event` (`event_id`),
  INDEX `idx_gal_cover` (`cover_media_id`),
  CONSTRAINT `fk_gal_cover_media` FOREIGN KEY (`cover_media_id`) REFERENCES `media` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_gal_program` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_gal_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_gal_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Create gallery_album_media Table (Relational Junction Table)
CREATE TABLE IF NOT EXISTS `gallery_album_media` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `album_id` INT UNSIGNED NOT NULL,
  `media_id` INT UNSIGNED NOT NULL,
  `display_order` INT NOT NULL DEFAULT 0,
  `caption` TEXT NULL,
  `is_cover` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uk_album_media` (`album_id`, `media_id`),
  INDEX `idx_gam_album_order` (`album_id`, `display_order`),
  INDEX `idx_gam_media` (`media_id`),
  CONSTRAINT `fk_gam_album` FOREIGN KEY (`album_id`) REFERENCES `gallery_albums` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_gam_media` FOREIGN KEY (`media_id`) REFERENCES `media` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
