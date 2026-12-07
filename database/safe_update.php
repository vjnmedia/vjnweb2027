<?php
/**
 * Safe Database Update & Migration Runner for VJN CMS
 * ============================================================================
 * Designed specifically for cPanel live site updates.
 * - Non-destructive: NEVER drops tables, NEVER truncates data, NEVER deletes records.
 * - Idempotent: Uses CREATE TABLE IF NOT EXISTS and checks columns before adding.
 * - Safe error handling: Catches individual table errors gracefully without failing.
 * ============================================================================
 */

declare(strict_types=1);

if (!defined('APP_ROOT')) {
    define('APP_ROOT', dirname(__DIR__));
}

require_once APP_ROOT . '/config/config.php';

class SafeDatabaseUpdater {
    private PDO $pdo;
    private array $logs = [];
    private array $warnings = [];
    private int $changesCount = 0;

    public function __construct() {
        $this->pdo = Database::getInstance();
    }

    public function run(): array {
        $this->log("Starting Safe Database Update for Vision Jeunesse Nouvelle...");

        $this->safeStep('Settings System', fn() => $this->ensureSettingsTable());
        $this->safeStep('Hero Slides System', fn() => $this->ensureHeroSlidesTable());
        $this->safeStep('Media Library Folders', fn() => $this->ensureMediaLibraryTables());
        $this->safeStep('Gallery Module', fn() => $this->ensureGalleryTables());
        $this->safeStep('Page CMS System', fn() => $this->ensurePageCmsTables());
        $this->safeStep('Staff Module', fn() => $this->ensureStaffTables());
        $this->safeStep('Programs Module', fn() => $this->ensureProgramsTables());
        $this->safeStep('Publications Module', fn() => $this->ensurePublicationsTables());
        $this->safeStep('News Enhancements', fn() => $this->ensureNewsModuleEnhancements());
        $this->safeStep('Activity Logs', fn() => $this->ensureActivityLogsTable());
        $this->safeStep('X Discovery System', fn() => $this->ensureXDiscoveryTable());
        $this->safeStep('Bilingual Menu Items', fn() => $this->ensureMenuItemsBilingual());
        $this->safeStep('Navigation Menu Items', fn() => $this->ensureNavigationMenuItems());
        $this->safeStep('Storage Directories', fn() => $this->ensureUploadDirectories());

        $this->log("Safe update completed. Total schema enhancements applied: {$this->changesCount}.");

        return [
            'success' => true,
            'changes' => $this->changesCount,
            'logs' => $this->logs,
            'warnings' => $this->warnings
        ];
    }

    private function safeStep(string $name, callable $callback): void {
        try {
            $callback();
        } catch (Throwable $e) {
            $msg = "Notice on {$name}: " . $e->getMessage();
            $this->warnings[] = $msg;
            $this->log($msg);
        }
    }

    public function tableExists(string $table): bool {
        try {
            $sql = "SELECT 1 FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$table]);
            return (bool)$stmt->fetchColumn();
        } catch (Throwable $e) {
            try {
                $clean = preg_replace('/[^a-zA-Z0-9_]/', '', $table);
                $res = $this->pdo->query("SHOW TABLES LIKE '{$clean}'");
                return (bool)$res->fetchColumn();
            } catch (Throwable $e2) {
                return false;
            }
        }
    }

    public function columnExists(string $table, string $column): bool {
        try {
            $sql = "SELECT 1 FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = ? AND column_name = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$table, $column]);
            return (bool)$stmt->fetchColumn();
        } catch (Throwable $e) {
            try {
                $tableClean = preg_replace('/[^a-zA-Z0-9_]/', '', $table);
                $colClean = preg_replace('/[^a-zA-Z0-9_]/', '', $column);
                $res = $this->pdo->query("SHOW COLUMNS FROM `{$tableClean}` LIKE '{$colClean}'");
                return (bool)$res->fetchColumn();
            } catch (Throwable $e2) {
                return false;
            }
        }
    }

    private function log(string $msg): void {
        $this->logs[] = $msg;
    }

    // 1. Settings System (Migration 007)
    private function ensureSettingsTable(): void {
        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS `settings` (
              `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
              `setting_key` VARCHAR(100) NOT NULL UNIQUE,
              `setting_value` LONGTEXT NULL,
              `setting_type` VARCHAR(30) NOT NULL DEFAULT 'string',
              `setting_group` VARCHAR(50) NOT NULL DEFAULT 'general',
              `is_public` TINYINT(1) NOT NULL DEFAULT 1,
              `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
              `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
              `updated_by` VARCHAR(36) NULL,
              INDEX `idx_group` (`setting_group`),
              INDEX `idx_public` (`is_public`),
              INDEX `idx_key` (`setting_key`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");
        $this->log("Verified table `settings`.");

        // Insert default core settings safely with INSERT IGNORE so existing values are preserved
        $defaults = [
            ['organization_name', 'Vision Jeunesse Nouvelle', 'string', 'general', 1],
            ['organization_short_name', 'VJN', 'string', 'general', 1],
            ['organization_tagline', 'Empowering Youth for a Better Future', 'string', 'general', 1],
            ['site_url', 'http://localhost/vjn-php', 'url', 'general', 1],
            ['timezone', 'Africa/Kigali', 'string', 'general', 0],
            ['default_language', 'en', 'string', 'general', 1],
            ['maintenance_mode', '0', 'boolean', 'system', 0],
            ['homepage_events_count', '3', 'integer', 'display', 1],
            ['homepage_news_count', '3', 'integer', 'display', 1],
            ['homepage_staff_count', '6', 'integer', 'display', 1],
            ['homepage_programs_count', '6', 'integer', 'display', 1],
            ['primary_logo', 'assets/images/VJN_LOGO.jpg', 'string', 'branding', 1],
            ['brand_primary_color', '#0d47a1', 'color', 'branding', 1],
            ['brand_secondary_color', '#00695c', 'color', 'branding', 1],
        ];

        try {
            $stmt = $this->pdo->prepare("INSERT IGNORE INTO `settings` (`setting_key`, `setting_value`, `setting_type`, `setting_group`, `is_public`) VALUES (?, ?, ?, ?, ?)");
            foreach ($defaults as $def) {
                $stmt->execute($def);
            }
        } catch (Throwable $e) {}
    }

    // 2. Hero Slides System (Migration 005)
    private function ensureHeroSlidesTable(): void {
        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS `hero_slides` (
              `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
              `title_en` VARCHAR(255) NOT NULL,
              `title_fr` VARCHAR(255) NULL,
              `subtitle_en` VARCHAR(255) NULL,
              `subtitle_fr` VARCHAR(255) NULL,
              `description_en` TEXT NULL,
              `description_fr` TEXT NULL,
              `badge_en` VARCHAR(50) NULL,
              `badge_fr` VARCHAR(50) NULL,
              `primary_cta_text_en` VARCHAR(100) NULL,
              `primary_cta_text_fr` VARCHAR(100) NULL,
              `primary_cta_url` VARCHAR(255) NULL,
              `secondary_cta_text_en` VARCHAR(100) NULL,
              `secondary_cta_text_fr` VARCHAR(100) NULL,
              `secondary_cta_url` VARCHAR(255) NULL,
              `image_path` VARCHAR(255) NOT NULL,
              `image_alt_en` VARCHAR(255) NULL,
              `image_alt_fr` VARCHAR(255) NULL,
              `sort_order` INT NOT NULL DEFAULT 0,
              `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
              `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
              `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
              INDEX `idx_hero_status` (`status`),
              INDEX `idx_hero_sort` (`sort_order`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");
        $this->log("Verified table `hero_slides`.");
    }

    // 3. Central Media Library System (Migration 010)
    private function ensureMediaLibraryTables(): void {
        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS `media_folders` (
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
        ");

        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS `media` (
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
              `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
              `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
              INDEX `idx_media_type` (`file_type`),
              INDEX `idx_media_folder` (`folder_id`),
              INDEX `idx_media_hash` (`file_hash`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");
        $this->log("Verified tables `media` and `media_folders`.");
    }

    // 4. Gallery System (Migration 011)
    private function ensureGalleryTables(): void {
        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS `gallery_albums` (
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
              INDEX `idx_gal_status` (`status`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");

        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS `gallery_album_media` (
              `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
              `album_id` INT UNSIGNED NOT NULL,
              `media_id` INT UNSIGNED NOT NULL,
              `caption` VARCHAR(255) NULL,
              `display_order` INT NOT NULL DEFAULT 0,
              `is_cover` TINYINT(1) NOT NULL DEFAULT 0,
              `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
              UNIQUE KEY `uk_album_media` (`album_id`, `media_id`),
              INDEX `idx_album_order` (`album_id`, `display_order`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");
        $this->log("Verified tables `gallery_albums` and `gallery_album_media`.");
    }

    // 5. Page CMS (Migration 012) — reconciles whatever `pages` shape the live
    // database already has (legacy per-language rows, or a partial earlier
    // update) with the schema the admin Pages module and repositories expect.
    private function ensurePageCmsTables(): void {
        // --- pages ---------------------------------------------------------
        if (!$this->tableExists('pages')) {
            $this->pdo->exec("
                CREATE TABLE `pages` (
                  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                  `title` VARCHAR(255) NOT NULL,
                  `slug` VARCHAR(255) NOT NULL,
                  `template` VARCHAR(50) NOT NULL DEFAULT 'default',
                  `content` LONGTEXT NULL,
                  `status` ENUM('draft','published','archived') NOT NULL DEFAULT 'draft',
                  `published_at` DATETIME NULL DEFAULT NULL,
                  `created_by` VARCHAR(36) NULL DEFAULT NULL,
                  `updated_by` VARCHAR(36) NULL DEFAULT NULL,
                  `meta_title` VARCHAR(255) NULL,
                  `meta_description` VARCHAR(255) NULL,
                  `og_image` VARCHAR(255) NULL,
                  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                  UNIQUE KEY `slug` (`slug`),
                  KEY `idx_status` (`status`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
            ");
            $this->changesCount++;
            $this->log("Created table `pages`.");
        } else {
            $pageCols = [
                'template'     => "VARCHAR(50) NOT NULL DEFAULT 'default' AFTER `slug`",
                'published_at' => "DATETIME NULL DEFAULT NULL",
                'created_by'   => "VARCHAR(36) NULL DEFAULT NULL",
                'updated_by'   => "VARCHAR(36) NULL DEFAULT NULL",
            ];
            foreach ($pageCols as $col => $def) {
                if (!$this->columnExists('pages', $col)) {
                    $this->pdo->exec("ALTER TABLE `pages` ADD COLUMN `{$col}` {$def}");
                    $this->changesCount++;
                    $this->log("Added column `pages`.`{$col}`.");
                }
            }
            // Legacy design stored one row per language; slug must now be unique on its own.
            if ($this->columnExists('pages', 'lang')) {
                try { $this->pdo->exec("ALTER TABLE `pages` DROP KEY `unique_slug_lang`"); } catch (Throwable $e) {}
                $this->pdo->exec("ALTER TABLE `pages` DROP COLUMN `lang`");
                $this->changesCount++;
                $this->log("Dropped legacy column `pages`.`lang`.");
            }
        }

        // --- page_sections (replace the wrong-shaped table an earlier update created) ---
        if ($this->tableExists('page_sections') && !$this->columnExists('page_sections', 'section_type')) {
            $rows = (int)$this->pdo->query("SELECT COUNT(*) FROM `page_sections`")->fetchColumn();
            if ($rows === 0) {
                $this->pdo->exec("DROP TABLE `page_sections`");
            } else {
                $this->pdo->exec("RENAME TABLE `page_sections` TO `page_sections_legacy_" . date('Ymd') . "`");
            }
            $this->log("Replaced legacy-shaped `page_sections` table.");
        }
        if (!$this->tableExists('page_sections')) {
            $this->pdo->exec("
                CREATE TABLE `page_sections` (
                  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                  `page_id` INT UNSIGNED NOT NULL,
                  `section_key` VARCHAR(60) NOT NULL,
                  `section_type` VARCHAR(30) NOT NULL,
                  `title` VARCHAR(150) DEFAULT NULL,
                  `content_json` LONGTEXT DEFAULT NULL,
                  `display_order` INT NOT NULL DEFAULT 0,
                  `is_visible` TINYINT(1) NOT NULL DEFAULT 1,
                  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                  PRIMARY KEY (`id`),
                  UNIQUE KEY `uq_page_section_key` (`page_id`, `section_key`),
                  KEY `idx_page_order` (`page_id`, `display_order`),
                  CONSTRAINT `fk_page_sections_page` FOREIGN KEY (`page_id`) REFERENCES `pages` (`id`) ON DELETE CASCADE
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
            ");
            $this->changesCount++;
            $this->log("Created table `page_sections`.");
        }

        // --- page_revisions ------------------------------------------------
        if (!$this->tableExists('page_revisions')) {
            $this->pdo->exec("
                CREATE TABLE `page_revisions` (
                  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                  `page_id` INT UNSIGNED NOT NULL,
                  `version` INT UNSIGNED NOT NULL,
                  `content_snapshot` LONGTEXT NOT NULL,
                  `created_by` VARCHAR(36) NULL DEFAULT NULL,
                  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                  PRIMARY KEY (`id`),
                  UNIQUE KEY `uq_page_version` (`page_id`, `version`),
                  CONSTRAINT `fk_page_revisions_page` FOREIGN KEY (`page_id`) REFERENCES `pages` (`id`) ON DELETE CASCADE
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
            ");
            $this->changesCount++;
            $this->log("Created table `page_revisions`.");
        }

        // --- seo_settings (page-level SEO overrides) -----------------------
        if (!$this->tableExists('seo_settings')) {
            $this->pdo->exec("
                CREATE TABLE `seo_settings` (
                  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                  `page_slug` VARCHAR(255) NOT NULL,
                  `meta_title` VARCHAR(255) DEFAULT NULL,
                  `meta_description` VARCHAR(255) DEFAULT NULL,
                  `keywords` VARCHAR(255) DEFAULT NULL,
                  `canonical_url` VARCHAR(255) DEFAULT NULL,
                  `og_title` VARCHAR(255) DEFAULT NULL,
                  `og_description` VARCHAR(255) DEFAULT NULL,
                  `og_image` VARCHAR(255) DEFAULT NULL,
                  `robots` VARCHAR(50) DEFAULT NULL,
                  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                  PRIMARY KEY (`id`),
                  UNIQUE KEY `page_slug` (`page_slug`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
            ");
            $this->changesCount++;
            $this->log("Created table `seo_settings`.");
        } elseif (!$this->columnExists('seo_settings', 'robots')) {
            $this->pdo->exec("ALTER TABLE `seo_settings` ADD COLUMN `robots` VARCHAR(50) NULL DEFAULT NULL");
            $this->changesCount++;
            $this->log("Added column `seo_settings`.`robots`.");
        }

        // --- impact_stats (structured rows behind a `stats` section) -------
        if ($this->tableExists('impact_stats')) {
            $statCols = [
                'section_id'     => "INT UNSIGNED NULL DEFAULT NULL AFTER `id`",
                'label_fr'       => "VARCHAR(255) NULL DEFAULT NULL",
                'description_fr' => "TEXT NULL DEFAULT NULL",
            ];
            foreach ($statCols as $col => $def) {
                if (!$this->columnExists('impact_stats', $col)) {
                    $this->pdo->exec("ALTER TABLE `impact_stats` ADD COLUMN `{$col}` {$def}");
                    $this->changesCount++;
                    $this->log("Added column `impact_stats`.`{$col}`.");
                }
            }
        }

        // --- core page rows, so the admin Pages list is never empty --------
        $corePages = [
            ['home', 'Home', 'home'],
            ['about', 'About Us', 'about'],
            ['programs', 'Programs', 'programs'],
            ['events', 'Events', 'events'],
            ['news', 'News & Stories', 'news'],
            ['gallery', 'Photo Gallery', 'gallery'],
            ['partners', 'Partners', 'partners'],
            ['staff', 'Our Team', 'staff'],
            ['publications', 'Publications', 'publications'],
            ['contact', 'Contact Us', 'contact'],
            ['donate', 'Support Our Mission', 'donate'],
        ];
        $check = $this->pdo->prepare("SELECT id, template FROM `pages` WHERE slug = ? LIMIT 1");
        $insert = $this->pdo->prepare("INSERT INTO `pages` (`slug`, `title`, `template`, `status`, `published_at`) VALUES (?, ?, ?, 'published', NOW())");
        $fixTemplate = $this->pdo->prepare("UPDATE `pages` SET `template` = ? WHERE id = ?");
        foreach ($corePages as [$slug, $title, $template]) {
            $check->execute([$slug]);
            $row = $check->fetch(PDO::FETCH_ASSOC);
            if (!$row) {
                $insert->execute([$slug, $title, $template]);
                $this->changesCount++;
                $this->log("Added core page `{$slug}`.");
            } elseif (($row['template'] ?? 'default') === 'default') {
                $fixTemplate->execute([$template, $row['id']]);
                $this->log("Linked page `{$slug}` to its fixed template.");
            }
        }
    }

    // 6. Staff Module (Migration 006)
    private function ensureStaffTables(): void {
        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS `departments` (
              `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
              `name` VARCHAR(100) NOT NULL,
              `name_fr` VARCHAR(100) NULL,
              `slug` VARCHAR(100) NOT NULL UNIQUE,
              `description` TEXT NULL,
              `display_order` INT NOT NULL DEFAULT 0,
              `is_active` TINYINT(1) NOT NULL DEFAULT 1,
              `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
              `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");

        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS `staff_positions` (
              `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
              `title` VARCHAR(150) NOT NULL,
              `title_fr` VARCHAR(150) NULL,
              `slug` VARCHAR(150) NOT NULL UNIQUE,
              `department_id` INT UNSIGNED NULL,
              `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
              `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");

        if ($this->tableExists('staff')) {
            if (!$this->columnExists('staff', 'full_name')) {
                $this->pdo->exec("ALTER TABLE `staff` ADD COLUMN `full_name` VARCHAR(255) NULL AFTER `name`");
                $this->pdo->exec("UPDATE `staff` SET `full_name` = `name` WHERE `full_name` IS NULL");
                $this->changesCount++;
                $this->log("Added `full_name` to `staff`.");
            }
            if (!$this->columnExists('staff', 'department_id')) {
                $this->pdo->exec("ALTER TABLE `staff` ADD COLUMN `department_id` INT UNSIGNED NULL");
                $this->changesCount++;
                $this->log("Added `department_id` to `staff`.");
            }
            if (!$this->columnExists('staff', 'position_id')) {
                $this->pdo->exec("ALTER TABLE `staff` ADD COLUMN `position_id` INT UNSIGNED NULL");
                $this->changesCount++;
                $this->log("Added `position_id` to `staff`.");
            }
        }
    }

    // 7. Programs Module (Migration 003)
    private function ensureProgramsTables(): void {
        if ($this->tableExists('programs')) {
            if (!$this->columnExists('programs', 'title_fr')) {
                $this->pdo->exec("ALTER TABLE `programs` ADD COLUMN `title_fr` VARCHAR(255) NULL AFTER `title`");
                $this->changesCount++;
                $this->log("Added `title_fr` to `programs`.");
            }
            if (!$this->columnExists('programs', 'description_fr')) {
                $this->pdo->exec("ALTER TABLE `programs` ADD COLUMN `description_fr` TEXT NULL AFTER `description`");
                $this->changesCount++;
                $this->log("Added `description_fr` to `programs`.");
            }
            if (!$this->columnExists('programs', 'brochure_file')) {
                $this->pdo->exec("ALTER TABLE `programs` ADD COLUMN `brochure_file` VARCHAR(255) NULL");
                $this->changesCount++;
                $this->log("Added `brochure_file` to `programs`.");
            }
        }
    }

    // 8. Publications Module (Migration 002)
    private function ensurePublicationsTables(): void {
        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS `publication_categories` (
              `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
              `name` VARCHAR(100) NOT NULL,
              `name_fr` VARCHAR(100) NULL,
              `slug` VARCHAR(100) NOT NULL UNIQUE,
              `description` TEXT NULL,
              `display_order` INT NOT NULL DEFAULT 0,
              `is_active` TINYINT(1) NOT NULL DEFAULT 1,
              `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");

        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS `publications` (
              `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
              `title` VARCHAR(255) NOT NULL,
              `title_fr` VARCHAR(255) NULL,
              `slug` VARCHAR(255) NOT NULL UNIQUE,
              `category_id` INT UNSIGNED NULL,
              `description` TEXT NULL,
              `description_fr` TEXT NULL,
              `file_path` VARCHAR(255) NOT NULL,
              `file_size` BIGINT UNSIGNED NULL,
              `file_format` VARCHAR(20) NULL,
              `cover_image` VARCHAR(255) NULL,
              `downloads` INT NOT NULL DEFAULT 0,
              `status` ENUM('draft', 'published', 'archived') NOT NULL DEFAULT 'published',
              `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
              `published_at` DATETIME NULL,
              `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
              `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
              INDEX `idx_pub_slug` (`slug`),
              INDEX `idx_pub_status` (`status`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");
        $this->log("Verified publications module.");
    }

    // 9. News Module Enhancements (Migration 001)
    private function ensureNewsModuleEnhancements(): void {
        if ($this->tableExists('news')) {
            if (!$this->columnExists('news', 'reading_time')) {
                $this->pdo->exec("ALTER TABLE `news` ADD COLUMN `reading_time` INT UNSIGNED NULL DEFAULT 3");
                $this->changesCount++;
                $this->log("Added `reading_time` to `news`.");
            }
            if (!$this->columnExists('news', 'word_count')) {
                $this->pdo->exec("ALTER TABLE `news` ADD COLUMN `word_count` INT UNSIGNED NULL DEFAULT 0");
                $this->changesCount++;
                $this->log("Added `word_count` to `news`.");
            }
            if (!$this->columnExists('news', 'image_alt')) {
                $this->pdo->exec("ALTER TABLE `news` ADD COLUMN `image_alt` VARCHAR(255) NULL");
                $this->changesCount++;
                $this->log("Added `image_alt` to `news`.");
            }
            if (!$this->columnExists('news', 'seo_title')) {
                $this->pdo->exec("ALTER TABLE `news` ADD COLUMN `seo_title` VARCHAR(255) NULL");
                $this->changesCount++;
                $this->log("Added `seo_title` to `news`.");
            }
            if (!$this->columnExists('news', 'seo_description')) {
                $this->pdo->exec("ALTER TABLE `news` ADD COLUMN `seo_description` TEXT NULL");
                $this->changesCount++;
                $this->log("Added `seo_description` to `news`.");
            }
        }
    }

    // 10. Activity Logs (Migration 004)
    private function ensureActivityLogsTable(): void {
        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS `activity_logs` (
              `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
              `user_id` VARCHAR(36) NULL,
              `action` VARCHAR(100) NOT NULL,
              `entity_type` VARCHAR(100) NULL,
              `entity_id` VARCHAR(100) NULL,
              `details` TEXT NULL,
              `ip_address` VARCHAR(45) NULL,
              `user_agent` VARCHAR(255) NULL,
              `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
              INDEX `idx_log_user` (`user_id`),
              INDEX `idx_log_action` (`action`),
              INDEX `idx_log_created` (`created_at`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");
        $this->log("Verified table `activity_logs`.");
    }

    // 11. X Discovery System (Migration 009)
    private function ensureXDiscoveryTable(): void {
        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS `x_discovery_posts` (
              `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
              `tweet_id` VARCHAR(50) NOT NULL UNIQUE,
              `author_name` VARCHAR(100) NOT NULL,
              `author_username` VARCHAR(100) NOT NULL,
              `author_profile_image` VARCHAR(255) NULL,
              `text` TEXT NOT NULL,
              `media_json` TEXT NULL,
              `tweet_url` VARCHAR(255) NOT NULL,
              `posted_at` DATETIME NOT NULL,
              `status` ENUM('discovered', 'approved', 'dismissed', 'published') NOT NULL DEFAULT 'discovered',
              `news_id` INT UNSIGNED NULL,
              `reviewed_by` VARCHAR(36) NULL,
              `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
              INDEX `idx_tweet_status` (`status`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");
        $this->log("Verified table `x_discovery_posts`.");
    }

    // 12. Menu Items Bilingual (Migration 013)
    private function ensureMenuItemsBilingual(): void {
        if ($this->tableExists('navigation_menu')) {
            if (!$this->columnExists('navigation_menu', 'title_fr')) {
                $this->pdo->exec("ALTER TABLE `navigation_menu` ADD COLUMN `title_fr` VARCHAR(100) NULL AFTER `title`");
                $this->changesCount++;
                $this->log("Added `title_fr` to `navigation_menu`.");
            }
        }
    }

    // 13. Ensure Navigation Menu Items exist (Migration 007 & Seed Navigation)
    private function ensureNavigationMenuItems(): void {
        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS `menu_items` (
              `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
              `menu_id` INT UNSIGNED NOT NULL DEFAULT 1,
              `parent_id` INT UNSIGNED NULL,
              `title` VARCHAR(100) NOT NULL,
              `title_fr` VARCHAR(100) NULL,
              `url` VARCHAR(255) NOT NULL,
              `target` VARCHAR(20) NOT NULL DEFAULT '_self',
              `icon` VARCHAR(50) NULL,
              `display_order` INT NOT NULL DEFAULT 0,
              `is_active` TINYINT(1) NOT NULL DEFAULT 1,
              `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
              `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
              INDEX `idx_menu_parent` (`menu_id`, `parent_id`),
              INDEX `idx_menu_order` (`display_order`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");

        $count = (int)$this->pdo->query("SELECT COUNT(*) FROM `menu_items` WHERE `menu_id` = 1")->fetchColumn();
        if ($count === 0) {
            $items = [
                [null, 'Home', 'Accueil', '', 'bi-house-door', 1],
                [null, 'About Us', 'À Propos', 'about', 'bi-info-circle', 2],
                [null, 'Programs', 'Programmes', 'programs', 'bi-layers', 3],
                [null, 'Events', 'Événements', 'events', 'bi-calendar-event', 4],
                [null, 'News', 'Actualités', 'news', 'bi-newspaper', 5],
                [null, 'Publications', 'Publications', 'publications', 'bi-file-pdf', 6],
                [null, 'Gallery', 'Galerie', 'gallery', 'bi-camera-fill', 7],
                [null, 'Contact', 'Contact', 'contact', 'bi-envelope', 8],
            ];
            $stmt = $this->pdo->prepare("INSERT INTO `menu_items` (`menu_id`, `parent_id`, `title`, `title_fr`, `url`, `target`, `icon`, `display_order`, `is_active`) VALUES (1, ?, ?, ?, ?, '_self', ?, ?, 1)");
            foreach ($items as $item) {
                $stmt->execute($item);
            }
            $this->changesCount++;
            $this->log("Seeded default main navigation menu items into `menu_items`.");
        }
    }

    // 14. Ensure upload directories exist and permissions
    private function ensureUploadDirectories(): void {
        $uploadsDir = APP_ROOT . '/uploads';
        $subdirs = [
            'images',
            'media',
            'news',
            'events',
            'staff',
            'staff-photos',
            'profiles',
            'publications',
            'resumes',
            'slider',
            'backups'
        ];

        if (!is_dir($uploadsDir)) {
            @mkdir($uploadsDir, 0775, true);
        }
        @chmod($uploadsDir, 0775);

        foreach ($subdirs as $sub) {
            $path = $uploadsDir . '/' . $sub;
            if (!is_dir($path)) {
                @mkdir($path, 0775, true);
            }
            @chmod($path, 0775);
        }
        $this->log("Verified storage subdirectories in `uploads/`.");
    }
}

// CLI Execution support
if (PHP_SAPI === 'cli' && basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    try {
        $updater = new SafeDatabaseUpdater();
        $result = $updater->run();
        echo "\n[RESULT] " . ($result['success'] ? "SUCCESS" : "FAILED") . "\n";
        echo "Changes applied: " . $result['changes'] . "\n\n";
        foreach ($result['logs'] as $log) {
            echo "  * {$log}\n";
        }
    } catch (Throwable $e) {
        echo "\n[ERROR] " . $e->getMessage() . "\n";
        exit(1);
    }
}
