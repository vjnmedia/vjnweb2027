-- ============================================================================
-- MIGRATION 009: X (TWITTER) CONTENT DISCOVERY & SOURCE TRACEABILITY SYSTEM
-- Creates tables and columns for discovering, staging, and converting X updates
-- ============================================================================

-- 1. Add source traceability columns to news table if not already present
ALTER TABLE `news`
ADD COLUMN IF NOT EXISTS `source_type` VARCHAR(50) NULL AFTER `updated_by`,
ADD COLUMN IF NOT EXISTS `source_url` VARCHAR(500) NULL AFTER `source_type`,
ADD COLUMN IF NOT EXISTS `source_post_id` VARCHAR(100) NULL AFTER `source_url`,
ADD COLUMN IF NOT EXISTS `x_post_text` TEXT NULL AFTER `source_post_id`,
ADD COLUMN IF NOT EXISTS `ai_assisted` TINYINT(1) DEFAULT 0 AFTER `x_post_text`,
ADD COLUMN IF NOT EXISTS `sync_batch_id` VARCHAR(100) NULL AFTER `ai_assisted`;

-- Add index for duplicate detection on news
ALTER TABLE `news`
ADD INDEX IF NOT EXISTS `idx_news_source` (`source_type`, `source_post_id`);

-- 2. Create x_social_posts table for staging discovered posts
CREATE TABLE IF NOT EXISTS `x_social_posts` (
  `id` INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `platform` VARCHAR(50) NOT NULL DEFAULT 'x',
  `account_handle` VARCHAR(100) NOT NULL,
  `external_post_id` VARCHAR(100) NOT NULL,
  `post_url` VARCHAR(500) NOT NULL,
  `post_text` TEXT NOT NULL,
  `published_at` DATETIME NULL,
  `author_name` VARCHAR(150) NULL DEFAULT 'Vision Jeunesse Nouvelle',
  `author_username` VARCHAR(100) NULL DEFAULT 'visionjeunesse2',
  `media_data` LONGTEXT NULL COMMENT 'JSON array of media objects with urls and types',
  `metrics_data` TEXT NULL COMMENT 'JSON object with reposts, likes, replies, quotes',
  `status` ENUM('new', 'reviewed', 'draft_created', 'ignored', 'imported') NOT NULL DEFAULT 'new',
  `article_id` INT(10) UNSIGNED NULL,
  `suggested_category_id` INT(10) UNSIGNED NULL,
  `suggested_category_name` VARCHAR(100) NULL,
  `suggested_program_id` INT(10) UNSIGNED NULL,
  `is_manual_import` TINYINT(1) DEFAULT 0,
  `raw_data` LONGTEXT NULL COMMENT 'Sanitized raw response excluding sensitive tokens',
  `first_seen_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `last_seen_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `unique_platform_post` (`platform`, `external_post_id`),
  INDEX `idx_x_status` (`status`),
  INDEX `idx_x_published` (`published_at`),
  INDEX `idx_x_account` (`account_handle`),
  INDEX `idx_x_article` (`article_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Create x_sync_logs table for audit trail and rate limit tracking
CREATE TABLE IF NOT EXISTS `x_sync_logs` (
  `id` INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `account_handle` VARCHAR(100) NOT NULL,
  `sync_type` ENUM('api_check', 'manual_import', 'scheduled_cron') NOT NULL DEFAULT 'api_check',
  `status` ENUM('success', 'failed', 'rate_limited', 'unconfigured', 'no_change') NOT NULL,
  `posts_fetched` INT DEFAULT 0,
  `new_posts` INT DEFAULT 0,
  `error_message` TEXT NULL,
  `executed_by` VARCHAR(36) NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_sync_created` (`created_at`),
  INDEX `idx_sync_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Seed initial default settings for X integration if not existing
INSERT IGNORE INTO `settings` (`setting_key`, `setting_value`, `setting_group`, `is_public`, `created_at`, `updated_at`)
VALUES
('social_x_url', 'https://x.com/visionjeunesse2', 'social', 1, NOW(), NOW()),
('social_x_handle', 'visionjeunesse2', 'social', 1, NOW(), NOW()),
('x_fetch_count', '20', 'social', 0, NOW(), NOW()),
('x_sync_interval', '60', 'social', 0, NOW(), NOW()),
('x_bearer_token', '', 'social', 0, NOW(), NOW());
