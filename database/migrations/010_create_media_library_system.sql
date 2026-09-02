-- ============================================================
-- Migration 010: VJN CMS Central Media Library System
-- Creates comprehensive media, media_folders, and indexes
-- ============================================================

-- Drop old empty media tables if they exist
DROP TABLE IF EXISTS `media_library`;
DROP TABLE IF EXISTS `media`;
DROP TABLE IF EXISTS `media_folders`;

-- 1. Media Folders Table
CREATE TABLE `media_folders` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(100) NOT NULL UNIQUE,
  `color` VARCHAR(20) DEFAULT '#0d47a1',
  `parent_id` INT UNSIGNED NULL,
  `created_by` VARCHAR(36) NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_folder_slug` (`slug`),
  INDEX `idx_folder_parent` (`parent_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Pre-seed Default Organization Folders
INSERT INTO `media_folders` (`id`, `name`, `slug`, `color`) VALUES
(1, 'General', 'general', '#475569'),
(2, 'News & Articles', 'news', '#0284c7'),
(3, 'Programs & Pillars', 'programs', '#16a34a'),
(4, 'Projects & Grants', 'projects', '#0d9488'),
(5, 'Events & Activities', 'events', '#f59e0b'),
(6, 'Publications & Reports', 'publications', '#7c3aed'),
(7, 'Staff & Leadership', 'staff', '#4f46e5'),
(8, 'Hero Slider', 'hero-slider', '#ea580c'),
(9, 'Gallery & Photo Albums', 'gallery', '#db2777'),
(10, 'Documents & Brochures', 'documents', '#64748b');

-- 3. Comprehensive Media Table
CREATE TABLE `media` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `uuid` VARCHAR(36) NOT NULL UNIQUE,
  `original_name` VARCHAR(255) NOT NULL,
  `stored_name` VARCHAR(255) NOT NULL,
  `file_path` VARCHAR(500) NOT NULL,
  `file_url` VARCHAR(500) NOT NULL,
  `thumbnail_url` VARCHAR(500) NULL,
  `mime_type` VARCHAR(100) NOT NULL,
  `file_type` ENUM('image', 'document', 'video', 'audio', 'other') NOT NULL DEFAULT 'image',
  `file_size` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `extension` VARCHAR(20) NOT NULL,
  `width` INT UNSIGNED NULL,
  `height` INT UNSIGNED NULL,
  `file_hash` VARCHAR(64) NULL,
  `alt_text` VARCHAR(500) NULL,
  `title` VARCHAR(255) NULL,
  `caption` TEXT NULL,
  `description` TEXT NULL,
  `folder_id` INT UNSIGNED NULL,
  `is_public` TINYINT(1) NOT NULL DEFAULT 1,
  `uploaded_by` VARCHAR(36) NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_by` VARCHAR(36) NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_media_uuid` (`uuid`),
  INDEX `idx_media_type` (`file_type`),
  INDEX `idx_media_mime` (`mime_type`),
  INDEX `idx_media_folder` (`folder_id`),
  INDEX `idx_media_hash` (`file_hash`),
  INDEX `idx_media_deleted` (`deleted_at`),
  INDEX `idx_media_uploaded_by` (`uploaded_by`),
  INDEX `idx_media_created` (`created_at`),
  CONSTRAINT `fk_media_folder` FOREIGN KEY (`folder_id`) REFERENCES `media_folders` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
