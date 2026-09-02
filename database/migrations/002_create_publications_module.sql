-- ============================================================================
-- PUBLICATIONS / DOCUMENT LIBRARY MODULE
-- Complete professional document management system for VJN
-- ============================================================================

-- Publication Types Table
CREATE TABLE IF NOT EXISTS `publication_types` (
  `id` INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(100) NOT NULL UNIQUE,
  `description` TEXT,
  `icon` VARCHAR(50),
  `display_order` INT DEFAULT 0,
  `is_active` BOOLEAN DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_slug (slug),
  INDEX idx_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Publications Table
CREATE TABLE IF NOT EXISTS `publications` (
  `id` INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL UNIQUE,
  `short_description` TEXT,
  `description` LONGTEXT,
  `publication_type_id` INT(10) UNSIGNED NOT NULL,
  `program` VARCHAR(100),
  `project` VARCHAR(100),
  `author` VARCHAR(255),
  `publication_date` DATE NOT NULL,
  `year` YEAR,
  `language` VARCHAR(5) NOT NULL DEFAULT 'en',
  `version` VARCHAR(20) DEFAULT '1.0',
  `reference_number` VARCHAR(100),
  `featured_image` VARCHAR(500),
  `document_file` VARCHAR(500),
  `document_name` VARCHAR(255),
  `document_size` INT,
  `document_mime_type` VARCHAR(100),
  `status` ENUM('draft', 'published', 'scheduled', 'archived') DEFAULT 'draft',
  `visibility` ENUM('public', 'private', 'authenticated') DEFAULT 'public',
  `published_at` TIMESTAMP NULL,
  `scheduled_at` TIMESTAMP NULL,
  `is_featured` BOOLEAN DEFAULT 0,
  `download_count` INT DEFAULT 0,
  `seo_title` VARCHAR(255),
  `seo_description` TEXT,
  `seo_keywords` VARCHAR(500),
  `og_title` VARCHAR(255),
  `og_description` TEXT,
  `og_image` VARCHAR(500),
  `created_by` VARCHAR(36),
  `updated_by` VARCHAR(36),
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_slug (slug),
  INDEX idx_status (status),
  INDEX idx_type (publication_type_id),
  INDEX idx_published (published_at),
  INDEX idx_featured (is_featured),
  INDEX idx_visibility (visibility),
  INDEX idx_year (year),
  INDEX idx_program (program),
  FOREIGN KEY (publication_type_id) REFERENCES publication_types(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Publication Tags Table
CREATE TABLE IF NOT EXISTS `publication_tags` (
  `id` INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(100) NOT NULL UNIQUE,
  `description` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Publication-Tags Junction Table
CREATE TABLE IF NOT EXISTS `publication_tag_relations` (
  `publication_id` INT(10) UNSIGNED NOT NULL,
  `tag_id` INT(10) UNSIGNED NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (publication_id, tag_id),
  FOREIGN KEY (publication_id) REFERENCES publications(id) ON DELETE CASCADE,
  FOREIGN KEY (tag_id) REFERENCES publication_tags(id) ON DELETE CASCADE,
  INDEX idx_tag (tag_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Publication Downloads Table (for tracking)
CREATE TABLE IF NOT EXISTS `publication_downloads` (
  `id` INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `publication_id` INT(10) UNSIGNED NOT NULL,
  `ip_address` VARCHAR(45),
  `user_agent` TEXT,
  `downloaded_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (publication_id) REFERENCES publications(id) ON DELETE CASCADE,
  INDEX idx_publication (publication_id),
  INDEX idx_date (downloaded_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed default publication types
INSERT IGNORE INTO `publication_types` (name, slug, icon, display_order) VALUES
('Annual Report', 'annual-report', 'bi-book', 1),
('Project Report', 'project-report', 'bi-clipboard-data', 2),
('Research', 'research', 'bi-search', 3),
('Policy', 'policy', 'bi-file-text', 4),
('Strategy', 'strategy', 'bi-diagram-3', 5),
('Manual', 'manual', 'bi-book-half', 6),
('Guideline', 'guideline', 'bi-signpost-2', 7),
('Training Material', 'training-material', 'bi-journal-text', 8),
('Study', 'study', 'bi-file-earmark-pdf', 9),
('Assessment', 'assessment', 'bi-clipboard-check', 10),
('Evaluation', 'evaluation', 'bi-bar-chart', 11),
('Press Release', 'press-release', 'bi-megaphone', 12),
('Announcement', 'announcement', 'bi-loudspeaker', 13),
('Call for Applications', 'call-for-applications', 'bi-envelope-open', 14),
('Call for Proposals', 'call-for-proposals', 'bi-envelope-exclamation', 15),
('Procurement Notice', 'procurement-notice', 'bi-tag', 16),
('Newsletter', 'newsletter', 'bi-newspaper', 17),
('Brochure', 'brochure', 'bi-file-image', 18),
('Factsheet', 'factsheet', 'bi-file-text', 19),
('Event Document', 'event-document', 'bi-calendar-event', 20),
('Other', 'other', 'bi-file-earmark', 21);

-- Add indexes for better performance
ALTER TABLE publications ADD INDEX IF NOT EXISTS idx_created (created_at);
ALTER TABLE publications ADD INDEX IF NOT EXISTS idx_author (author);
ALTER TABLE publication_downloads ADD INDEX IF NOT EXISTS idx_user (ip_address);
