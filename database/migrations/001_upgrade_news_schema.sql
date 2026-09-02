-- ============================================================================
-- NEWS/BLOG TABLE SCHEMA UPGRADE
-- Add professional CMS fields for complete editorial workflow
-- ============================================================================

-- Add missing columns to news table if they don't exist
ALTER TABLE news
ADD COLUMN IF NOT EXISTS featured_image VARCHAR(500),
ADD COLUMN IF NOT EXISTS image_alt VARCHAR(255),
ADD COLUMN IF NOT EXISTS image_caption TEXT,
ADD COLUMN IF NOT EXISTS category_id INT(10) UNSIGNED,
ADD COLUMN IF NOT EXISTS is_featured BOOLEAN DEFAULT 0,
ADD COLUMN IF NOT EXISTS scheduled_at TIMESTAMP NULL,
ADD COLUMN IF NOT EXISTS published_at TIMESTAMP NULL,
ADD COLUMN IF NOT EXISTS author_id VARCHAR(36),
ADD COLUMN IF NOT EXISTS seo_title VARCHAR(255),
ADD COLUMN IF NOT EXISTS seo_description TEXT,
ADD COLUMN IF NOT EXISTS seo_keywords VARCHAR(500),
ADD COLUMN IF NOT EXISTS og_title VARCHAR(255),
ADD COLUMN IF NOT EXISTS og_description TEXT,
ADD COLUMN IF NOT EXISTS og_image VARCHAR(500),
ADD COLUMN IF NOT EXISTS reading_time INT,
ADD COLUMN IF NOT EXISTS word_count INT,
ADD COLUMN IF NOT EXISTS created_by VARCHAR(36),
ADD COLUMN IF NOT EXISTS updated_by VARCHAR(36),
ADD COLUMN IF NOT EXISTS visibility ENUM('public', 'private', 'scheduled') DEFAULT 'public';

-- Sync published_at from publication_date for legacy records if publication_date exists
UPDATE news SET published_at = publication_date WHERE published_at IS NULL AND publication_date IS NOT NULL;
UPDATE news SET visibility = 'public' WHERE visibility IS NULL;
UPDATE news SET is_featured = 0 WHERE is_featured IS NULL;

-- Create categories table for news articles
CREATE TABLE IF NOT EXISTS `news_categories` (
  `id` INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(100) NOT NULL UNIQUE,
  `description` TEXT,
  `icon` VARCHAR(50),
  `color` VARCHAR(7),
  `display_order` INT DEFAULT 0,
  `is_active` BOOLEAN DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_slug (slug),
  INDEX idx_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Ensure columns exist in news_categories if table was pre-existing
ALTER TABLE news_categories
ADD COLUMN IF NOT EXISTS icon VARCHAR(50),
ADD COLUMN IF NOT EXISTS color VARCHAR(7),
ADD COLUMN IF NOT EXISTS updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;

-- Create tags table for news articles
CREATE TABLE IF NOT EXISTS `news_tags` (
  `id` INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(100) NOT NULL UNIQUE,
  `description` TEXT,
  `color` VARCHAR(7),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Ensure columns exist in news_tags if table was pre-existing
ALTER TABLE news_tags
ADD COLUMN IF NOT EXISTS description TEXT,
ADD COLUMN IF NOT EXISTS color VARCHAR(7),
ADD COLUMN IF NOT EXISTS updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;

-- Create article-tags junction table
CREATE TABLE IF NOT EXISTS `news_article_tags` (
  `article_id` INT(10) UNSIGNED NOT NULL,
  `tag_id` INT(10) UNSIGNED NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (article_id, tag_id),
  FOREIGN KEY (article_id) REFERENCES news(id) ON DELETE CASCADE,
  FOREIGN KEY (tag_id) REFERENCES news_tags(id) ON DELETE CASCADE,
  INDEX idx_tag (tag_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create article revisions table for version control
CREATE TABLE IF NOT EXISTS `news_revisions` (
  `id` INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `article_id` INT(10) UNSIGNED NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `content` LONGTEXT NOT NULL,
  `excerpt` TEXT,
  `status` VARCHAR(50),
  `created_by` VARCHAR(36),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (article_id) REFERENCES news(id) ON DELETE CASCADE,
  INDEX idx_article (article_id),
  INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create media library for images
CREATE TABLE IF NOT EXISTS `media_library` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `filename` VARCHAR(255) NOT NULL,
  `original_filename` VARCHAR(255) NOT NULL,
  `file_path` VARCHAR(500) NOT NULL,
  `file_size` INT,
  `mime_type` VARCHAR(100),
  `width` INT,
  `height` INT,
  `alt_text` TEXT,
  `description` TEXT,
  `uploaded_by` VARCHAR(36),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_date (created_at),
  INDEX idx_user (uploaded_by)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed default news categories
INSERT IGNORE INTO `news_categories` (name, slug, icon, color, display_order) VALUES
('Youth', 'youth', 'bi-people-fill', '#3b82f6', 1),
('Education', 'education', 'bi-book-fill', '#10b981', 2),
('Sports', 'sports', 'bi-trophy-fill', '#f59e0b', 3),
('Culture & Arts', 'culture', 'bi-palette-fill', '#ec4899', 4),
('Economic Empowerment', 'economic', 'bi-briefcase-fill', '#8b5cf6', 5),
('Peacebuilding', 'peace', 'bi-hand-thumbs-up-fill', '#06b6d4', 6),
('Health', 'health', 'bi-heart-fill', '#ef4444', 7),
('VTC', 'vtc', 'bi-tools', '#6b7280', 8),
('Community', 'community', 'bi-building', '#14b8a6', 9),
('Events', 'events', 'bi-calendar-event-fill', '#f97316', 10),
('Organizational News', 'org-news', 'bi-newspaper', '#6366f1', 11);

-- Add indexes for better query performance
ALTER TABLE news ADD INDEX IF NOT EXISTS idx_featured (is_featured);
ALTER TABLE news ADD INDEX IF NOT EXISTS idx_scheduled (scheduled_at);
ALTER TABLE news ADD INDEX IF NOT EXISTS idx_published (published_at);
ALTER TABLE news ADD INDEX IF NOT EXISTS idx_category (category_id);
ALTER TABLE news ADD INDEX IF NOT EXISTS idx_visibility (visibility);
ALTER TABLE news ADD INDEX IF NOT EXISTS idx_author (author_id);
