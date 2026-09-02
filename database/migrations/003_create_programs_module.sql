-- ============================================================================
-- PROGRAMS MODULE SCHEMA
-- Adds programs, activities, impacts, and brochure linking
-- ============================================================================

-- Programs Table
CREATE TABLE IF NOT EXISTS `programs` (
  `id` INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL UNIQUE,
  `subtitle` VARCHAR(500),
  `description` LONGTEXT,
  `icon` VARCHAR(50),
  `official_brochure_id` INT(10) UNSIGNED NULL,
  `color` VARCHAR(7),
  `areas_of_work` JSON,
  `who_we_serve` JSON,
  `status` ENUM('draft', 'published', 'archived') DEFAULT 'published',
  `is_featured` BOOLEAN DEFAULT 0,
  `display_order` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_slug (slug),
  INDEX idx_status (status),
  INDEX idx_featured (is_featured),
  INDEX idx_brochure (official_brochure_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Program Activities Table
CREATE TABLE IF NOT EXISTS `program_activities` (
  `id` INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `program_id` INT(10) UNSIGNED NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `icon` VARCHAR(50),
  `is_active` BOOLEAN DEFAULT 1,
  `display_order` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (program_id) REFERENCES programs(id) ON DELETE CASCADE,
  INDEX idx_program (program_id),
  INDEX idx_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Program Impacts Table
CREATE TABLE IF NOT EXISTS `program_impacts` (
  `id` INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `program_id` INT(10) UNSIGNED NOT NULL,
  `metric_title` VARCHAR(255) NOT NULL,
  `metric_value` VARCHAR(100),
  `metric_description` TEXT,
  `icon` VARCHAR(50),
  `is_active` BOOLEAN DEFAULT 1,
  `display_order` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (program_id) REFERENCES programs(id) ON DELETE CASCADE,
  INDEX idx_program (program_id),
  INDEX idx_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Projects Table
CREATE TABLE IF NOT EXISTS `projects` (
  `id` INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `program_id` INT(10) UNSIGNED NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL UNIQUE,
  `description` LONGTEXT,
  `location` VARCHAR(255),
  `start_date` DATE,
  `end_date` DATE,
  `status` ENUM('planning', 'active', 'completed', 'archived') DEFAULT 'active',
  `image_url` VARCHAR(500),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (program_id) REFERENCES programs(id) ON DELETE CASCADE,
  INDEX idx_slug (slug),
  INDEX idx_program (program_id),
  INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Stories Table
CREATE TABLE IF NOT EXISTS `stories` (
  `id` INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `program_id` INT(10) UNSIGNED,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL UNIQUE,
  `excerpt` TEXT,
  `content` LONGTEXT,
  `featured_image` VARCHAR(500),
  `author` VARCHAR(255),
  `status` ENUM('draft', 'published', 'archived') DEFAULT 'draft',
  `published_at` TIMESTAMP NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (program_id) REFERENCES programs(id) ON DELETE SET NULL,
  INDEX idx_slug (slug),
  INDEX idx_program (program_id),
  INDEX idx_status (status),
  INDEX idx_published (published_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed Default Programs
INSERT IGNORE INTO `programs` (id, title, slug, icon, color, status, display_order) VALUES
(1, 'Education & Scholarships', 'education-scholarships', 'bi-book-fill', '#10b981', 'published', 1),
(2, 'Economic Empowerment', 'economic-empowerment', 'bi-briefcase-fill', '#8b5cf6', 'published', 2),
(3, 'Health & Wellness', 'health-wellness', 'bi-heart-fill', '#ef4444', 'published', 3),
(4, 'Peace & Community Building', 'peace-community', 'bi-handshake-fill', '#06b6d4', 'published', 4),
(5, 'Sports, Culture & Arts', 'sports-culture-arts', 'bi-palette-fill', '#f59e0b', 'published', 5);

-- Seed Sample Publications as Brochures (if publications table exists)
-- These will become the official program brochures
INSERT IGNORE INTO `publication_types` (id, name, slug, icon, display_order) VALUES
(99, 'Program Brochure', 'program-brochure', 'bi-file-pdf', 99);

-- Add indexes for performance
ALTER TABLE `programs` ADD INDEX IF NOT EXISTS idx_display_order (display_order);
ALTER TABLE `programs` ADD INDEX IF NOT EXISTS idx_created (created_at);
ALTER TABLE `program_activities` ADD INDEX IF NOT EXISTS idx_display_order (display_order);
ALTER TABLE `program_impacts` ADD INDEX IF NOT EXISTS idx_display_order (display_order);
ALTER TABLE `projects` ADD INDEX IF NOT EXISTS idx_created (created_at);
ALTER TABLE `stories` ADD INDEX IF NOT EXISTS idx_created (created_at);
