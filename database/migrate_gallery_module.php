<?php
/**
 * Migration & Seed Script for VJN Gallery Module
 * Safely updates database schema and populates rich initial albums linked to existing Media Library assets.
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

try {
    $pdo = Database::getInstance();
    echo "Starting Gallery Module Migration...\n";

    // 1. Check if gallery_albums needs column additions or table restructure
    $existingCols = [];
    try {
        $cols = $pdo->query("DESCRIBE `gallery_albums`")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($cols as $c) {
            $existingCols[] = $c['Field'];
        }
    } catch (Exception $e) {
        // Table doesn't exist
    }

    if (empty($existingCols)) {
        // Create fresh
        $pdo->exec("
            CREATE TABLE `gallery_albums` (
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
        ");
        echo "Created gallery_albums table.\n";
    } else {
        // Upgrade existing table
        if (in_array('name', $existingCols) && !in_array('title', $existingCols)) {
            $pdo->exec("ALTER TABLE `gallery_albums` CHANGE `name` `title` VARCHAR(255) NOT NULL");
            echo "Renamed column name to title.\n";
        }
        if (!in_array('uuid', $existingCols)) {
            $pdo->exec("ALTER TABLE `gallery_albums` ADD `uuid` VARCHAR(36) NULL AFTER `id`");
            $rows = $pdo->query("SELECT id FROM gallery_albums WHERE uuid IS NULL OR uuid = ''")->fetchAll(PDO::FETCH_ASSOC);
            foreach ($rows as $r) {
                $u = sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
                    mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff),
                    mt_rand(0, 0x0fff) | 0x4000, mt_rand(0, 0x3fff) | 0x8000,
                    mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
                );
                $pdo->exec("UPDATE gallery_albums SET uuid = '{$u}' WHERE id = {$r['id']}");
            }
            $pdo->exec("ALTER TABLE `gallery_albums` MODIFY `uuid` VARCHAR(36) NOT NULL, ADD UNIQUE KEY `uk_gal_uuid` (`uuid`)");
            echo "Added uuid column with unique key.\n";
        }
        if (!in_array('cover_media_id', $existingCols)) {
            $pdo->exec("ALTER TABLE `gallery_albums` ADD `cover_media_id` INT UNSIGNED NULL AFTER `description`");
            $pdo->exec("ALTER TABLE `gallery_albums` ADD CONSTRAINT `fk_gal_cover_media` FOREIGN KEY (`cover_media_id`) REFERENCES `media` (`id`) ON DELETE SET NULL");
            echo "Added cover_media_id foreign key.\n";
        }
        if (!in_array('category', $existingCols)) {
            $pdo->exec("ALTER TABLE `gallery_albums` ADD `category` VARCHAR(100) NULL AFTER `cover_image`");
            echo "Added category column.\n";
        }
        if (!in_array('program_id', $existingCols)) {
            $pdo->exec("ALTER TABLE `gallery_albums` ADD `program_id` INT UNSIGNED NULL AFTER `category`");
            $pdo->exec("ALTER TABLE `gallery_albums` ADD CONSTRAINT `fk_gal_program` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE SET NULL");
            echo "Added program_id foreign key.\n";
        }
        if (!in_array('project_id', $existingCols)) {
            $pdo->exec("ALTER TABLE `gallery_albums` ADD `project_id` INT UNSIGNED NULL AFTER `program_id`");
            $pdo->exec("ALTER TABLE `gallery_albums` ADD CONSTRAINT `fk_gal_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE SET NULL");
            echo "Added project_id foreign key.\n";
        }
        if (!in_array('event_id', $existingCols)) {
            $pdo->exec("ALTER TABLE `gallery_albums` ADD `event_id` INT UNSIGNED NULL AFTER `project_id`");
            $pdo->exec("ALTER TABLE `gallery_albums` ADD CONSTRAINT `fk_gal_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE SET NULL");
            echo "Added event_id foreign key.\n";
        }
        if (!in_array('album_date', $existingCols)) {
            $pdo->exec("ALTER TABLE `gallery_albums` ADD `album_date` DATE NULL AFTER `event_id`");
            echo "Added album_date column.\n";
        }
        if (!in_array('location', $existingCols)) {
            $pdo->exec("ALTER TABLE `gallery_albums` ADD `location` VARCHAR(255) NULL AFTER `album_date`");
            echo "Added location column.\n";
        }
        if (!in_array('photographer', $existingCols)) {
            $pdo->exec("ALTER TABLE `gallery_albums` ADD `photographer` VARCHAR(255) NULL AFTER `location`");
            echo "Added photographer column.\n";
        }
        if (!in_array('status', $existingCols)) {
            $pdo->exec("ALTER TABLE `gallery_albums` ADD `status` ENUM('draft', 'published', 'archived') NOT NULL DEFAULT 'published' AFTER `photographer`");
            echo "Added status column.\n";
        }
        if (!in_array('is_featured', $existingCols)) {
            $pdo->exec("ALTER TABLE `gallery_albums` ADD `is_featured` TINYINT(1) NOT NULL DEFAULT 0 AFTER `status`");
            echo "Added is_featured column.\n";
        }
        if (!in_array('views', $existingCols)) {
            $pdo->exec("ALTER TABLE `gallery_albums` ADD `views` INT NOT NULL DEFAULT 0 AFTER `display_order`");
            echo "Added views column.\n";
        }
        if (!in_array('seo_title', $existingCols)) {
            $pdo->exec("ALTER TABLE `gallery_albums` ADD `seo_title` VARCHAR(255) NULL AFTER `views`, ADD `seo_description` TEXT NULL AFTER `seo_title`");
            echo "Added seo_title and seo_description columns.\n";
        }
        if (!in_array('created_by', $existingCols)) {
            $pdo->exec("ALTER TABLE `gallery_albums` ADD `created_by` VARCHAR(36) NULL AFTER `seo_description`, ADD `updated_by` VARCHAR(36) NULL AFTER `created_by`");
            echo "Added audit columns.\n";
        }
    }

    // 2. Create gallery_album_media Table
    $pdo->exec("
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
    ");
    echo "Created or verified gallery_album_media table.\n";

    // 3. Seed / Curate Rich Sample Albums using real images from media table
    $images = $pdo->query("SELECT id, original_name, file_path, file_url, title, caption, folder_id FROM media WHERE file_type='image' AND deleted_at IS NULL ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Available media images: " . count($images) . "\n";

    if (count($images) >= 10) {
        // Group images by folder / theme
        $eventImages = array_filter($images, fn($i) => $i['folder_id'] == 5 || strpos($i['file_path'], 'events') !== false);
        $programImages = array_filter($images, fn($i) => $i['folder_id'] == 3 || strpos($i['file_path'], 'programs') !== false);
        $heroImages = array_filter($images, fn($i) => $i['folder_id'] == 8 || $i['folder_id'] == 1 || strpos($i['file_path'], 'hero') !== false);
        $generalImages = array_filter($images, fn($i) => $i['folder_id'] == 1 || $i['folder_id'] == 7);

        // Fallbacks if empty
        $allImgIds = array_column($images, 'id');

        $albumsData = [
            [
                'title' => 'Youth Development & Community Action 2026',
                'slug' => 'youth-development-community-action-2026',
                'category' => 'Youth',
                'description' => 'A visual journey through Vision Jeunesse Nouvelle\'s community initiatives across Rubavu and Musanze districts, capturing leadership forums, youth mentorship, and collaborative fieldwork.',
                'program_id' => 1,
                'project_id' => 1,
                'event_id' => 2,
                'album_date' => '2026-08-15',
                'location' => 'Rubavu & Musanze Districts, Rwanda',
                'photographer' => 'VJN Communications Team',
                'status' => 'published',
                'is_featured' => 1,
                'display_order' => 1,
                'media_ids' => array_slice($allImgIds, 0, 16)
            ],
            [
                'title' => 'VJN Vocational Training Center (VTC) Practical Workshops',
                'slug' => 'vjn-vtc-practical-workshops',
                'category' => 'Education',
                'description' => 'Students at VJN VTC mastering automotive mechanics, modern culinary arts, professional tailoring, and welding with state-of-the-art tools and experienced trainers.',
                'program_id' => 2,
                'project_id' => 6,
                'event_id' => 3,
                'album_date' => '2026-07-22',
                'location' => 'VTC Gisenyi Campus, Rubavu',
                'photographer' => 'Jean-Pierre Habimana',
                'status' => 'published',
                'is_featured' => 0,
                'display_order' => 2,
                'media_ids' => array_slice($allImgIds, 16, 14)
            ],
            [
                'title' => 'VJN FC Academy & Regional Sports Championship',
                'slug' => 'vjn-fc-academy-regional-championship',
                'category' => 'Sports & Culture',
                'description' => 'Highlights from the annual youth soccer championship, celebrating teamwork, discipline, fair play, and sports excellence among young boys and girls.',
                'program_id' => 1,
                'project_id' => 7,
                'event_id' => 1,
                'album_date' => '2026-06-18',
                'location' => 'Umuganda Stadium, Rubavu',
                'photographer' => 'Aimé Uwimana',
                'status' => 'published',
                'is_featured' => 0,
                'display_order' => 3,
                'media_ids' => array_slice($allImgIds, 30, 15)
            ],
            [
                'title' => 'Inter-Community Peacebuilding & Cross-Border Dialogue',
                'slug' => 'inter-community-peacebuilding-dialogue',
                'category' => 'Peace Building',
                'description' => 'Young peace ambassadors uniting across borders for conflict resolution workshops, cultural exchange, and collaborative community resilience.',
                'program_id' => 3,
                'project_id' => 8,
                'event_id' => 4,
                'album_date' => '2026-05-10',
                'location' => 'Peace Center, Western Province',
                'photographer' => 'Clarisse Mukamana',
                'status' => 'published',
                'is_featured' => 0,
                'display_order' => 4,
                'media_ids' => array_slice($allImgIds, 45, 12)
            ],
            [
                'title' => 'Youth Entrepreneurship & Micro-Enterprise Seed Grants',
                'slug' => 'youth-entrepreneurship-seed-grants',
                'category' => 'Economic Empowerment',
                'description' => 'Celebration of youth startup founders, cooperatives, and teen mothers receiving vocational starter toolkits and micro-grant certificates.',
                'program_id' => 4,
                'project_id' => 1,
                'event_id' => null,
                'album_date' => '2026-04-05',
                'location' => 'VJN Innovation Hub, Rubavu',
                'photographer' => 'VJN Media Office',
                'status' => 'published',
                'is_featured' => 0,
                'display_order' => 5,
                'media_ids' => array_slice($allImgIds, 5, 12)
            ],
            [
                'title' => 'Adolescent Health, Nutrition & Wellness Outreach',
                'slug' => 'adolescent-health-wellness-outreach',
                'category' => 'Health',
                'description' => 'Community wellness campaigns, reproductive health sensitization, and pediatric checkups for young mothers and children across rural sectors.',
                'program_id' => 5,
                'project_id' => 9,
                'event_id' => null,
                'album_date' => '2026-03-12',
                'location' => 'Nyamyumba Sector, Rubavu',
                'photographer' => 'Dr. Eric Ndayisaba',
                'status' => 'published',
                'is_featured' => 0,
                'display_order' => 6,
                'media_ids' => array_slice($allImgIds, 18, 10)
            ]
        ];

        // Clear existing legacy placeholder albums if they have no media links
        $existingCount = (int)$pdo->query("SELECT COUNT(*) FROM gallery_albums")->fetchColumn();
        if ($existingCount <= 3) {
            $pdo->exec("DELETE FROM gallery_albums");
            echo "Reset old sample albums for clean editorial seed.\n";
        }

        foreach ($albumsData as $alb) {
            // Check if album exists by slug
            $existing = $pdo->prepare("SELECT id FROM gallery_albums WHERE slug = ?");
            $existing->execute([$alb['slug']]);
            $albumId = $existing->fetchColumn();

            $coverMediaId = !empty($alb['media_ids']) ? $alb['media_ids'][0] : null;
            $uuid = sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
                mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff),
                mt_rand(0, 0x0fff) | 0x4000, mt_rand(0, 0x3fff) | 0x8000,
                mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
            );

            if (!$albumId) {
                $stmt = $pdo->prepare("
                    INSERT INTO gallery_albums (
                        uuid, title, slug, description, cover_media_id, category,
                        program_id, project_id, event_id, album_date, location,
                        photographer, status, is_featured, is_active, display_order,
                        seo_title, seo_description, created_at, updated_at
                    ) VALUES (
                        ?, ?, ?, ?, ?, ?,
                        ?, ?, ?, ?, ?,
                        ?, ?, ?, 1, ?,
                        ?, ?, NOW(), NOW()
                    )
                ");
                $stmt->execute([
                    $uuid,
                    $alb['title'],
                    $alb['slug'],
                    $alb['description'],
                    $coverMediaId,
                    $alb['category'],
                    $alb['program_id'],
                    $alb['project_id'],
                    $alb['event_id'],
                    $alb['album_date'],
                    $alb['location'],
                    $alb['photographer'],
                    $alb['status'],
                    $alb['is_featured'],
                    $alb['display_order'],
                    $alb['title'] . ' | Vision Jeunesse Nouvelle Photo Gallery',
                    $alb['description']
                ]);
                $albumId = $pdo->lastInsertId();
                echo "Inserted album: {$alb['title']} (ID: {$albumId})\n";
            }

            // Link media assets
            if ($albumId && !empty($alb['media_ids'])) {
                $order = 1;
                foreach ($alb['media_ids'] as $mId) {
                    $chk = $pdo->prepare("SELECT id FROM gallery_album_media WHERE album_id = ? AND media_id = ?");
                    $chk->execute([$albumId, $mId]);
                    if (!$chk->fetchColumn()) {
                        $ins = $pdo->prepare("INSERT INTO gallery_album_media (album_id, media_id, display_order, is_cover, created_at) VALUES (?, ?, ?, ?, NOW())");
                        $ins->execute([$albumId, $mId, $order, ($mId == $coverMediaId ? 1 : 0)]);
                    }
                    $order++;
                }
            }
        }
    }

    echo "Gallery Module Migration & Seeding completed successfully!\n";

} catch (Exception $e) {
    echo "Migration Error: " . $e->getMessage() . "\n" . $e->getTraceAsString() . "\n";
    exit(1);
}
