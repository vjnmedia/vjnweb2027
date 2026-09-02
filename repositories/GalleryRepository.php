<?php
/**
 * Gallery Repository
 *
 * Provides database access, filtering, search, pagination, statistics,
 * relational joins with Media Library, and admin album curation.
 */

require_once CONFIG_DIR . '/config.php';

class GalleryRepository {

    /**
     * Get paginated published albums for public gallery page
     */
    public static function getAllPublished(
        int $page = 1,
        int $perPage = 12,
        ?string $category = null,
        ?int $year = null,
        string $search = '',
        string $sort = 'newest'
    ): array {
        $offset = max(0, ($page - 1) * $perPage);
        $conditions = ["a.status = 'published'", "a.is_active = 1"];
        $params = [];

        // Category filter
        if (!empty($category) && $category !== 'all') {
            $conditions[] = "a.category = ?";
            $params[] = $category;
        }

        // Year filter
        if (!empty($year) && $year > 2000) {
            $conditions[] = "(YEAR(a.album_date) = ? OR (a.album_date IS NULL AND YEAR(a.created_at) = ?))";
            $params[] = $year;
            $params[] = $year;
        }

        // Search in title, description, location, category
        if (!empty($search)) {
            $conditions[] = "(a.title LIKE ? OR a.description LIKE ? OR a.location LIKE ? OR a.category LIKE ?)";
            $term = "%{$search}%";
            $params = array_merge($params, [$term, $term, $term, $term]);
        }

        // Sorting
        $orderBy = "a.is_featured DESC, a.display_order ASC, COALESCE(a.album_date, a.created_at) DESC";
        switch ($sort) {
            case 'oldest':
                $orderBy = "COALESCE(a.album_date, a.created_at) ASC";
                break;
            case 'title_asc':
            case 'a-z':
                $orderBy = "a.title ASC";
                break;
            case 'title_desc':
            case 'z-a':
                $orderBy = "a.title DESC";
                break;
            case 'photos_desc':
            case 'most_photos':
                $orderBy = "photo_count DESC, a.created_at DESC";
                break;
            case 'views_desc':
                $orderBy = "a.views DESC, a.created_at DESC";
                break;
            case 'newest':
            default:
                $orderBy = "a.is_featured DESC, a.display_order ASC, COALESCE(a.album_date, a.created_at) DESC";
                break;
        }

        $where = !empty($conditions) ? 'WHERE ' . implode(' AND ', $conditions) : '';

        $query = "
            SELECT a.*,
                   COALESCE(cm.file_url, first_m.file_url) AS cover_url,
                   COALESCE(cm.thumbnail_url, first_m.thumbnail_url, cm.file_url, first_m.file_url) AS cover_thumbnail,
                   COALESCE(cm.alt_text, cm.title, first_m.alt_text, a.title) AS cover_alt,
                   COUNT(DISTINCT gam.media_id) AS photo_count,
                   p.title AS program_title,
                   p.slug AS program_slug,
                   prj.name AS project_name,
                   prj.slug AS project_slug,
                   e.title AS event_title,
                   e.slug AS event_slug
            FROM gallery_albums a
            LEFT JOIN media cm ON a.cover_media_id = cm.id AND cm.deleted_at IS NULL
            LEFT JOIN gallery_album_media gam ON a.id = gam.album_id
            LEFT JOIN media first_m ON gam.media_id = first_m.id AND first_m.deleted_at IS NULL
            LEFT JOIN programs p ON a.program_id = p.id
            LEFT JOIN projects prj ON a.project_id = prj.id
            LEFT JOIN events e ON a.event_id = e.id
            {$where}
            GROUP BY a.id
            ORDER BY {$orderBy}
            LIMIT " . (int)$perPage . " OFFSET " . (int)$offset;

        return Database::fetchAll($query, $params);
    }

    /**
     * Count total published albums for pagination
     */
    public static function getTotalPublishedCount(
        ?string $category = null,
        ?int $year = null,
        string $search = ''
    ): int {
        $conditions = ["a.status = 'published'", "a.is_active = 1"];
        $params = [];

        if (!empty($category) && $category !== 'all') {
            $conditions[] = "a.category = ?";
            $params[] = $category;
        }

        if (!empty($year) && $year > 2000) {
            $conditions[] = "(YEAR(a.album_date) = ? OR (a.album_date IS NULL AND YEAR(a.created_at) = ?))";
            $params[] = $year;
            $params[] = $year;
        }

        if (!empty($search)) {
            $conditions[] = "(a.title LIKE ? OR a.description LIKE ? OR a.location LIKE ? OR a.category LIKE ?)";
            $term = "%{$search}%";
            $params = array_merge($params, [$term, $term, $term, $term]);
        }

        $where = !empty($conditions) ? 'WHERE ' . implode(' AND ', $conditions) : '';
        $row = Database::fetchOne("SELECT COUNT(*) AS c FROM gallery_albums a {$where}", $params);
        return (int)($row['c'] ?? 0);
    }

    /**
     * Get the featured album (or latest published album)
     */
    public static function getFeaturedAlbum(): ?array {
        $query = "
            SELECT a.*,
                   COALESCE(cm.file_url, first_m.file_url) AS cover_url,
                   COALESCE(cm.thumbnail_url, first_m.thumbnail_url, cm.file_url, first_m.file_url) AS cover_thumbnail,
                   COALESCE(cm.alt_text, cm.title, first_m.alt_text, a.title) AS cover_alt,
                   COUNT(DISTINCT gam.media_id) AS photo_count,
                   p.title AS program_title,
                   p.slug AS program_slug,
                   prj.name AS project_name,
                   prj.slug AS project_slug,
                   e.title AS event_title,
                   e.slug AS event_slug
            FROM gallery_albums a
            LEFT JOIN media cm ON a.cover_media_id = cm.id AND cm.deleted_at IS NULL
            LEFT JOIN gallery_album_media gam ON a.id = gam.album_id
            LEFT JOIN media first_m ON gam.media_id = first_m.id AND first_m.deleted_at IS NULL
            LEFT JOIN programs p ON a.program_id = p.id
            LEFT JOIN projects prj ON a.project_id = prj.id
            LEFT JOIN events e ON a.event_id = e.id
            WHERE a.status = 'published' AND a.is_active = 1
            GROUP BY a.id
            ORDER BY a.is_featured DESC, a.display_order ASC, COALESCE(a.album_date, a.created_at) DESC
            LIMIT 1
        ";
        $row = Database::fetchOne($query);
        return $row ?: null;
    }

    /**
     * Get single album by slug
     */
    public static function getBySlug(string $slug, bool $publishedOnly = true): ?array {
        $where = "a.slug = ?";
        $params = [$slug];

        if ($publishedOnly) {
            $where .= " AND a.status = 'published' AND a.is_active = 1";
        }

        $query = "
            SELECT a.*,
                   COALESCE(cm.file_url, first_m.file_url) AS cover_url,
                   COALESCE(cm.thumbnail_url, first_m.thumbnail_url, cm.file_url, first_m.file_url) AS cover_thumbnail,
                   COALESCE(cm.alt_text, cm.title, first_m.alt_text, a.title) AS cover_alt,
                   COUNT(DISTINCT gam.media_id) AS photo_count,
                   p.title AS program_title,
                   p.slug AS program_slug,
                   prj.name AS project_name,
                   prj.slug AS project_slug,
                   e.title AS event_title,
                   e.slug AS event_slug,
                   COALESCE(u.name, 'VJN Communications') AS creator_name
            FROM gallery_albums a
            LEFT JOIN media cm ON a.cover_media_id = cm.id AND cm.deleted_at IS NULL
            LEFT JOIN gallery_album_media gam ON a.id = gam.album_id
            LEFT JOIN media first_m ON gam.media_id = first_m.id AND first_m.deleted_at IS NULL
            LEFT JOIN programs p ON a.program_id = p.id
            LEFT JOIN projects prj ON a.project_id = prj.id
            LEFT JOIN events e ON a.event_id = e.id
            LEFT JOIN profiles u ON a.created_by = u.id
            WHERE {$where}
            GROUP BY a.id
            LIMIT 1
        ";

        $row = Database::fetchOne($query, $params);
        return $row ?: null;
    }

    /**
     * Get single album by ID
     */
    public static function getById(int $id): ?array {
        $query = "
            SELECT a.*,
                   cm.file_url AS cover_url,
                   cm.thumbnail_url AS cover_thumbnail,
                   cm.alt_text AS cover_alt,
                   cm.title AS cover_media_title,
                   COUNT(DISTINCT gam.media_id) AS photo_count,
                   p.title AS program_title,
                   prj.name AS project_name,
                   e.title AS event_title,
                   COALESCE(u.name, 'Admin') AS creator_name
            FROM gallery_albums a
            LEFT JOIN media cm ON a.cover_media_id = cm.id AND cm.deleted_at IS NULL
            LEFT JOIN gallery_album_media gam ON a.id = gam.album_id
            LEFT JOIN programs p ON a.program_id = p.id
            LEFT JOIN projects prj ON a.project_id = prj.id
            LEFT JOIN events e ON a.event_id = e.id
            LEFT JOIN profiles u ON a.created_by = u.id
            WHERE a.id = ?
            GROUP BY a.id
            LIMIT 1
        ";
        $row = Database::fetchOne($query, [$id]);
        return $row ?: null;
    }

    /**
     * Get single album by UUID
     */
    public static function getByUuid(string $uuid): ?array {
        $query = "SELECT * FROM gallery_albums WHERE uuid = ? LIMIT 1";
        $row = Database::fetchOne($query, [$uuid]);
        return $row ?: null;
    }

    /**
     * Get photos in an album ordered by display_order
     */
    public static function getAlbumPhotos(int $albumId, int $page = 1, int $perPage = 100): array {
        $offset = max(0, ($page - 1) * $perPage);
        $query = "
            SELECT gam.id AS album_media_id,
                   gam.album_id,
                   gam.media_id,
                   gam.display_order,
                   gam.caption AS custom_caption,
                   gam.is_cover,
                   m.uuid,
                   m.original_name,
                   m.stored_name,
                   m.file_path,
                   m.file_url,
                   COALESCE(m.thumbnail_url, m.file_url) AS thumbnail_url,
                   m.mime_type,
                   m.file_size,
                   m.width,
                   m.height,
                   m.alt_text,
                   m.title AS media_title,
                   m.caption AS media_caption,
                   m.description,
                   COALESCE(NULLIF(gam.caption, ''), NULLIF(m.caption, ''), NULLIF(m.title, '')) AS display_caption,
                   COALESCE(NULLIF(m.alt_text, ''), NULLIF(gam.caption, ''), NULLIF(m.title, ''), 'Vision Jeunesse Nouvelle photograph') AS display_alt
            FROM gallery_album_media gam
            INNER JOIN media m ON gam.media_id = m.id
            WHERE gam.album_id = ? AND m.deleted_at IS NULL
            ORDER BY gam.display_order ASC, gam.id ASC
            LIMIT " . (int)$perPage . " OFFSET " . (int)$offset;

        return Database::fetchAll($query, [$albumId]);
    }

    /**
     * Get distinct categories with album count
     */
    public static function getCategoriesWithCount(): array {
        $query = "
            SELECT a.category, COUNT(a.id) AS album_count
            FROM gallery_albums a
            WHERE a.status = 'published' AND a.is_active = 1 AND a.category IS NOT NULL AND a.category != ''
            GROUP BY a.category
            ORDER BY album_count DESC, a.category ASC
        ";
        return Database::fetchAll($query);
    }

    /**
     * Get distinct years with album count
     */
    public static function getYearsWithCount(): array {
        $query = "
            SELECT COALESCE(YEAR(a.album_date), YEAR(a.created_at)) AS album_year,
                   COUNT(a.id) AS album_count
            FROM gallery_albums a
            WHERE a.status = 'published' AND a.is_active = 1
            GROUP BY album_year
            ORDER BY album_year DESC
        ";
        return Database::fetchAll($query);
    }

    /**
     * Get related albums for bottom of detail page
     */
    public static function getRelatedAlbums(int $currentAlbumId, ?string $category = null, ?int $programId = null, int $limit = 3): array {
        $conditions = ["a.status = 'published'", "a.is_active = 1", "a.id != ?"];
        $params = [$currentAlbumId];

        if (!empty($category)) {
            $conditions[] = "a.category = ?";
            $params[] = $category;
        } elseif (!empty($programId)) {
            $conditions[] = "a.program_id = ?";
            $params[] = $programId;
        }

        $where = implode(' AND ', $conditions);

        $query = "
            SELECT a.*,
                   COALESCE(cm.file_url, first_m.file_url) AS cover_url,
                   COALESCE(cm.thumbnail_url, first_m.thumbnail_url, cm.file_url, first_m.file_url) AS cover_thumbnail,
                   COALESCE(cm.alt_text, cm.title, first_m.alt_text, a.title) AS cover_alt,
                   COUNT(DISTINCT gam.media_id) AS photo_count
            FROM gallery_albums a
            LEFT JOIN media cm ON a.cover_media_id = cm.id AND cm.deleted_at IS NULL
            LEFT JOIN gallery_album_media gam ON a.id = gam.album_id
            LEFT JOIN media first_m ON gam.media_id = first_m.id AND first_m.deleted_at IS NULL
            WHERE {$where}
            GROUP BY a.id
            ORDER BY a.is_featured DESC, a.created_at DESC
            LIMIT " . (int)$limit;

        $results = Database::fetchAll($query, $params);

        // Fallback: If not enough related albums by category, fetch latest published
        if (count($results) < $limit) {
            $existingIds = array_merge([$currentAlbumId], array_column($results, 'id'));
            $placeholders = implode(',', array_fill(0, count($existingIds), '?'));
            $fallbackQuery = "
                SELECT a.*,
                       COALESCE(cm.file_url, first_m.file_url) AS cover_url,
                       COALESCE(cm.thumbnail_url, first_m.thumbnail_url, cm.file_url, first_m.file_url) AS cover_thumbnail,
                       COALESCE(cm.alt_text, cm.title, first_m.alt_text, a.title) AS cover_alt,
                       COUNT(DISTINCT gam.media_id) AS photo_count
                FROM gallery_albums a
                LEFT JOIN media cm ON a.cover_media_id = cm.id AND cm.deleted_at IS NULL
                LEFT JOIN gallery_album_media gam ON a.id = gam.album_id
                LEFT JOIN media first_m ON gam.media_id = first_m.id AND first_m.deleted_at IS NULL
                WHERE a.status = 'published' AND a.is_active = 1 AND a.id NOT IN ({$placeholders})
                GROUP BY a.id
                ORDER BY a.created_at DESC
                LIMIT " . (int)($limit - count($results));

            $fallback = Database::fetchAll($fallbackQuery, $existingIds);
            $results = array_merge($results, $fallback);
        }

        return $results;
    }

    /**
     * Increment album view counter
     */
    public static function incrementViews(int $albumId): void {
        Database::query("UPDATE gallery_albums SET views = views + 1 WHERE id = ?", [$albumId]);
    }

    // =========================================================================
    // ADMIN CMS METHODS
    // =========================================================================

    /**
     * Get paginated albums for admin panel
     */
    public static function getAllForAdmin(
        int $page = 1,
        int $perPage = 20,
        ?string $status = null,
        ?string $category = null,
        string $search = '',
        string $sort = 'newest'
    ): array {
        $offset = max(0, ($page - 1) * $perPage);
        $conditions = [];
        $params = [];

        if (!empty($status) && $status !== 'all') {
            $conditions[] = "a.status = ?";
            $params[] = $status;
        }

        if (!empty($category) && $category !== 'all') {
            $conditions[] = "a.category = ?";
            $params[] = $category;
        }

        if (!empty($search)) {
            $conditions[] = "(a.title LIKE ? OR a.description LIKE ? OR a.location LIKE ? OR a.slug LIKE ?)";
            $term = "%{$search}%";
            $params = array_merge($params, [$term, $term, $term, $term]);
        }

        $orderBy = "a.created_at DESC";
        switch ($sort) {
            case 'oldest':
                $orderBy = "a.created_at ASC";
                break;
            case 'title_asc':
                $orderBy = "a.title ASC";
                break;
            case 'title_desc':
                $orderBy = "a.title DESC";
                break;
            case 'photos_desc':
                $orderBy = "photo_count DESC";
                break;
            case 'views_desc':
                $orderBy = "a.views DESC";
                break;
            case 'newest':
            default:
                $orderBy = "a.created_at DESC";
                break;
        }

        $where = !empty($conditions) ? 'WHERE ' . implode(' AND ', $conditions) : '';

        $query = "
            SELECT a.*,
                   COALESCE(cm.file_url, first_m.file_url) AS cover_url,
                   COALESCE(cm.thumbnail_url, first_m.thumbnail_url, cm.file_url, first_m.file_url) AS cover_thumbnail,
                   COUNT(DISTINCT gam.media_id) AS photo_count,
                   p.title AS program_title,
                   prj.name AS project_name,
                   e.title AS event_title,
                   COALESCE(u.name, 'Admin') AS creator_name
            FROM gallery_albums a
            LEFT JOIN media cm ON a.cover_media_id = cm.id AND cm.deleted_at IS NULL
            LEFT JOIN gallery_album_media gam ON a.id = gam.album_id
            LEFT JOIN media first_m ON gam.media_id = first_m.id AND first_m.deleted_at IS NULL
            LEFT JOIN programs p ON a.program_id = p.id
            LEFT JOIN projects prj ON a.project_id = prj.id
            LEFT JOIN events e ON a.event_id = e.id
            LEFT JOIN profiles u ON a.created_by = u.id
            {$where}
            GROUP BY a.id
            ORDER BY {$orderBy}
            LIMIT " . (int)$perPage . " OFFSET " . (int)$offset;

        return Database::fetchAll($query, $params);
    }

    /**
     * Count total albums for admin panel
     */
    public static function getTotalAdminCount(
        ?string $status = null,
        ?string $category = null,
        string $search = ''
    ): int {
        $conditions = [];
        $params = [];

        if (!empty($status) && $status !== 'all') {
            $conditions[] = "a.status = ?";
            $params[] = $status;
        }

        if (!empty($category) && $category !== 'all') {
            $conditions[] = "a.category = ?";
            $params[] = $category;
        }

        if (!empty($search)) {
            $conditions[] = "(a.title LIKE ? OR a.description LIKE ? OR a.location LIKE ? OR a.slug LIKE ?)";
            $term = "%{$search}%";
            $params = array_merge($params, [$term, $term, $term, $term]);
        }

        $where = !empty($conditions) ? 'WHERE ' . implode(' AND ', $conditions) : '';
        $row = Database::fetchOne("SELECT COUNT(*) AS c FROM gallery_albums a {$where}", $params);
        return (int)($row['c'] ?? 0);
    }

    /**
     * Create a new gallery album
     */
    public static function createAlbum(array $data, ?string $userId = null): array {
        $title = trim($data['title'] ?? '');
        if (empty($title)) {
            return ['success' => false, 'error' => 'Album title is required.'];
        }

        // Generate clean slug
        $slug = !empty($data['slug']) ? trim($data['slug']) : self::generateSlug($title);
        $slug = self::ensureUniqueSlug($slug);

        $uuid = sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000, mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
        );

        $description = trim($data['description'] ?? '');
        $coverMediaId = !empty($data['cover_media_id']) ? (int)$data['cover_media_id'] : null;
        $category = trim($data['category'] ?? '');
        $programId = !empty($data['program_id']) ? (int)$data['program_id'] : null;
        $projectId = !empty($data['project_id']) ? (int)$data['project_id'] : null;
        $eventId = !empty($data['event_id']) ? (int)$data['event_id'] : null;
        $albumDate = !empty($data['album_date']) ? $data['album_date'] : null;
        $location = trim($data['location'] ?? '');
        $photographer = trim($data['photographer'] ?? '');
        $status = in_array($data['status'] ?? '', ['draft', 'published', 'archived']) ? $data['status'] : 'published';
        $isFeatured = !empty($data['is_featured']) ? 1 : 0;
        $displayOrder = isset($data['display_order']) ? (int)$data['display_order'] : 0;
        $seoTitle = trim($data['seo_title'] ?? '');
        $seoDescription = trim($data['seo_description'] ?? '');

        $sql = "
            INSERT INTO gallery_albums (
                uuid, title, slug, description, cover_media_id, category,
                program_id, project_id, event_id, album_date, location,
                photographer, status, is_featured, is_active, display_order,
                seo_title, seo_description, created_by, updated_by,
                created_at, updated_at
            ) VALUES (
                ?, ?, ?, ?, ?, ?,
                ?, ?, ?, ?, ?,
                ?, ?, ?, 1, ?,
                ?, ?, ?, ?,
                NOW(), NOW()
            )
        ";

        Database::query($sql, [
            $uuid, $title, $slug, $description, $coverMediaId, $category,
            $programId, $projectId, $eventId, $albumDate, $location,
            $photographer, $status, $isFeatured, $displayOrder,
            $seoTitle, $seoDescription, $userId, $userId
        ]);

        $albumId = (int)Database::getInstance()->lastInsertId();

        if (function_exists('logActivity')) {
            logActivity('create', 'gallery', "Created gallery album #{$albumId} ({$title})");
        }

        return ['success' => true, 'album_id' => $albumId, 'slug' => $slug];
    }

    /**
     * Update an existing gallery album
     */
    public static function updateAlbum(int $id, array $data, ?string $userId = null): array {
        $album = self::getById($id);
        if (!$album) {
            return ['success' => false, 'error' => 'Album not found.'];
        }

        $title = trim($data['title'] ?? '');
        if (empty($title)) {
            return ['success' => false, 'error' => 'Album title cannot be empty.'];
        }

        $slug = !empty($data['slug']) ? trim($data['slug']) : self::generateSlug($title);
        $slug = self::ensureUniqueSlug($slug, $id);

        $description = trim($data['description'] ?? '');
        $coverMediaId = !empty($data['cover_media_id']) ? (int)$data['cover_media_id'] : null;
        $category = trim($data['category'] ?? '');
        $programId = !empty($data['program_id']) ? (int)$data['program_id'] : null;
        $projectId = !empty($data['project_id']) ? (int)$data['project_id'] : null;
        $eventId = !empty($data['event_id']) ? (int)$data['event_id'] : null;
        $albumDate = !empty($data['album_date']) ? $data['album_date'] : null;
        $location = trim($data['location'] ?? '');
        $photographer = trim($data['photographer'] ?? '');
        $status = in_array($data['status'] ?? '', ['draft', 'published', 'archived']) ? $data['status'] : $album['status'];
        $isFeatured = isset($data['is_featured']) ? (!empty($data['is_featured']) ? 1 : 0) : $album['is_featured'];
        $displayOrder = isset($data['display_order']) ? (int)$data['display_order'] : $album['display_order'];
        $seoTitle = trim($data['seo_title'] ?? '');
        $seoDescription = trim($data['seo_description'] ?? '');

        $sql = "
            UPDATE gallery_albums SET
                title = ?,
                slug = ?,
                description = ?,
                cover_media_id = ?,
                category = ?,
                program_id = ?,
                project_id = ?,
                event_id = ?,
                album_date = ?,
                location = ?,
                photographer = ?,
                status = ?,
                is_featured = ?,
                display_order = ?,
                seo_title = ?,
                seo_description = ?,
                updated_by = ?,
                updated_at = NOW()
            WHERE id = ?
        ";

        Database::query($sql, [
            $title, $slug, $description, $coverMediaId, $category,
            $programId, $projectId, $eventId, $albumDate, $location,
            $photographer, $status, $isFeatured, $displayOrder,
            $seoTitle, $seoDescription, $userId, $id
        ]);

        if (function_exists('logActivity')) {
            logActivity('update', 'gallery', "Updated gallery album #{$id} ({$title})");
        }

        return ['success' => true, 'slug' => $slug];
    }

    /**
     * Delete album (deletes album & relationships; NEVER deletes media files)
     */
    public static function deleteAlbum(int $id, ?string $userId = null): bool {
        $album = self::getById($id);
        if (!$album) {
            return false;
        }

        // Relationships in gallery_album_media are deleted automatically by ON DELETE CASCADE
        Database::query("DELETE FROM gallery_albums WHERE id = ?", [$id]);

        if (function_exists('logActivity')) {
            logActivity('delete', 'gallery', "Deleted gallery album #{$id} ({$album['title']})");
        }

        return true;
    }

    /**
     * Duplicate an album and its photo relationships
     */
    public static function duplicateAlbum(int $id, ?string $userId = null): array {
        $album = self::getById($id);
        if (!$album) {
            return ['success' => false, 'error' => 'Source album not found.'];
        }

        $newTitle = $album['title'] . ' (Copy)';
        $newSlug = self::ensureUniqueSlug(self::generateSlug($newTitle));

        $uuid = sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000, mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
        );

        $sql = "
            INSERT INTO gallery_albums (
                uuid, title, slug, description, cover_media_id, category,
                program_id, project_id, event_id, album_date, location,
                photographer, status, is_featured, is_active, display_order,
                seo_title, seo_description, created_by, updated_by,
                created_at, updated_at
            ) VALUES (
                ?, ?, ?, ?, ?, ?,
                ?, ?, ?, ?, ?,
                ?, 'draft', 0, 1, ?,
                ?, ?, ?, ?,
                NOW(), NOW()
            )
        ";

        Database::query($sql, [
            $uuid, $newTitle, $newSlug, $album['description'], $album['cover_media_id'], $album['category'],
            $album['program_id'], $album['project_id'], $album['event_id'], $album['album_date'], $album['location'],
            $album['photographer'], $album['display_order'], $album['seo_title'], $album['seo_description'],
            $userId, $userId
        ]);

        $newAlbumId = (int)Database::getInstance()->lastInsertId();

        // Copy photo relations
        $photos = self::getAlbumPhotos($id);
        foreach ($photos as $p) {
            Database::query("
                INSERT INTO gallery_album_media (album_id, media_id, display_order, caption, is_cover, created_at)
                VALUES (?, ?, ?, ?, ?, NOW())
            ", [$newAlbumId, $p['media_id'], $p['display_order'], $p['custom_caption'], $p['is_cover']]);
        }

        if (function_exists('logActivity')) {
            logActivity('create', 'gallery', "Duplicated gallery album #{$id} to new album #{$newAlbumId} ({$newTitle})");
        }

        return ['success' => true, 'album_id' => $newAlbumId, 'slug' => $newSlug];
    }

    /**
     * Add multiple photos from Media Library to an album
     */
    public static function addPhotosToAlbum(int $albumId, array $mediaIds): int {
        if (empty($mediaIds)) {
            return 0;
        }

        $album = self::getById($albumId);
        if (!$album) {
            return 0;
        }

        // Get current max display order
        $maxOrderRow = Database::fetchOne("SELECT MAX(display_order) AS max_o FROM gallery_album_media WHERE album_id = ?", [$albumId]);
        $order = (int)($maxOrderRow['max_o'] ?? 0) + 1;

        $addedCount = 0;
        $firstAddedMediaId = null;

        foreach ($mediaIds as $mId) {
            $mId = (int)$mId;
            if ($mId <= 0) continue;

            // Check if already in album
            $exists = Database::fetchOne("SELECT id FROM gallery_album_media WHERE album_id = ? AND media_id = ?", [$albumId, $mId]);
            if (!$exists) {
                // Verify media exists and is active
                $media = Database::fetchOne("SELECT id FROM media WHERE id = ? AND deleted_at IS NULL", [$mId]);
                if ($media) {
                    Database::query("
                        INSERT INTO gallery_album_media (album_id, media_id, display_order, is_cover, created_at)
                        VALUES (?, ?, ?, 0, NOW())
                    ", [$albumId, $mId, $order]);
                    $order++;
                    $addedCount++;
                    if ($firstAddedMediaId === null) {
                        $firstAddedMediaId = $mId;
                    }
                }
            }
        }

        // If album had no cover photo, set the first added photo as cover
        if (empty($album['cover_media_id']) && $firstAddedMediaId !== null) {
            self::setCoverPhoto($albumId, $firstAddedMediaId);
        }

        if ($addedCount > 0 && function_exists('logActivity')) {
            logActivity('update', 'gallery', "Added {$addedCount} photos to album #{$albumId}");
        }

        return $addedCount;
    }

    /**
     * Remove photo from album (Removes relationship ONLY; never deletes media)
     */
    public static function removePhotoFromAlbum(int $albumId, int $mediaId): bool {
        $res = Database::query("DELETE FROM gallery_album_media WHERE album_id = ? AND media_id = ?", [$albumId, $mediaId]);

        // If this was the cover media, reset cover_media_id to next available photo or null
        $album = self::getById($albumId);
        if ($album && $album['cover_media_id'] == $mediaId) {
            $nextPhoto = Database::fetchOne("SELECT media_id FROM gallery_album_media WHERE album_id = ? ORDER BY display_order ASC LIMIT 1", [$albumId]);
            $newCoverId = $nextPhoto ? (int)$nextPhoto['media_id'] : null;
            Database::query("UPDATE gallery_albums SET cover_media_id = ? WHERE id = ?", [$newCoverId, $albumId]);
        }

        if (function_exists('logActivity')) {
            logActivity('update', 'gallery', "Removed photo #{$mediaId} from album #{$albumId}");
        }

        return $res !== false;
    }

    /**
     * Reorder photos in album
     */
    public static function reorderPhotos(int $albumId, array $orderedMediaIds): bool {
        $order = 1;
        foreach ($orderedMediaIds as $mId) {
            $mId = (int)$mId;
            if ($mId > 0) {
                Database::query("UPDATE gallery_album_media SET display_order = ? WHERE album_id = ? AND media_id = ?", [$order, $albumId, $mId]);
                $order++;
            }
        }
        return true;
    }

    /**
     * Set photo as album cover
     */
    public static function setCoverPhoto(int $albumId, int $mediaId): bool {
        Database::query("UPDATE gallery_albums SET cover_media_id = ?, updated_at = NOW() WHERE id = ?", [$mediaId, $albumId]);
        Database::query("UPDATE gallery_album_media SET is_cover = (CASE WHEN media_id = ? THEN 1 ELSE 0 END) WHERE album_id = ?", [$mediaId, $albumId]);

        if (function_exists('logActivity')) {
            logActivity('update', 'gallery', "Set cover photo for album #{$albumId} to media #{$mediaId}");
        }

        return true;
    }

    /**
     * Update custom caption for a photo in an album
     */
    public static function updatePhotoCaption(int $albumId, int $mediaId, string $caption): bool {
        $res = Database::query("UPDATE gallery_album_media SET caption = ? WHERE album_id = ? AND media_id = ?", [trim($caption), $albumId, $mediaId]);
        return $res !== false;
    }

    /**
     * Toggle featured status
     */
    public static function toggleFeatured(int $albumId): bool {
        $album = self::getById($albumId);
        if (!$album) return false;

        $newVal = $album['is_featured'] ? 0 : 1;
        Database::query("UPDATE gallery_albums SET is_featured = ?, updated_at = NOW() WHERE id = ?", [$newVal, $albumId]);

        if (function_exists('logActivity')) {
            logActivity('update', 'gallery', "Toggled featured status for album #{$albumId} to {$newVal}");
        }

        return true;
    }

    /**
     * Get statistics for admin dashboard
     */
    public static function getStats(): array {
        $stats = Database::fetchOne("
            SELECT 
                COUNT(*) AS total_albums,
                SUM(CASE WHEN status = 'published' THEN 1 ELSE 0 END) AS published_albums,
                SUM(CASE WHEN status = 'draft' THEN 1 ELSE 0 END) AS draft_albums,
                SUM(CASE WHEN status = 'archived' THEN 1 ELSE 0 END) AS archived_albums,
                SUM(CASE WHEN is_featured = 1 THEN 1 ELSE 0 END) AS featured_albums,
                COALESCE(SUM(views), 0) AS total_views
            FROM gallery_albums
        ");

        $totalPhotosLinked = (int)(Database::fetchOne("SELECT COUNT(*) AS c FROM gallery_album_media gam INNER JOIN media m ON gam.media_id = m.id WHERE m.deleted_at IS NULL")['c'] ?? 0);

        return [
            'total_albums'        => (int)($stats['total_albums'] ?? 0),
            'published_albums'    => (int)($stats['published_albums'] ?? 0),
            'draft_albums'        => (int)($stats['draft_albums'] ?? 0),
            'archived_albums'     => (int)($stats['archived_albums'] ?? 0),
            'featured_albums'     => (int)($stats['featured_albums'] ?? 0),
            'total_photos_linked' => $totalPhotosLinked,
            'total_views'         => (int)($stats['total_views'] ?? 0)
        ];
    }

    // =========================================================================
    // CROSS-SITE CONTENT INTEGRATIONS
    // =========================================================================

    /**
     * Get albums for a specific program
     */
    public static function getAlbumsForProgram(int $programId, int $limit = 4): array {
        $query = "
            SELECT a.*,
                   COALESCE(cm.file_url, first_m.file_url) AS cover_url,
                   COALESCE(cm.thumbnail_url, first_m.thumbnail_url, cm.file_url, first_m.file_url) AS cover_thumbnail,
                   COALESCE(cm.alt_text, cm.title, first_m.alt_text, a.title) AS cover_alt,
                   COUNT(DISTINCT gam.media_id) AS photo_count
            FROM gallery_albums a
            LEFT JOIN media cm ON a.cover_media_id = cm.id AND cm.deleted_at IS NULL
            LEFT JOIN gallery_album_media gam ON a.id = gam.album_id
            LEFT JOIN media first_m ON gam.media_id = first_m.id AND first_m.deleted_at IS NULL
            WHERE a.program_id = ? AND a.status = 'published' AND a.is_active = 1
            GROUP BY a.id
            ORDER BY a.is_featured DESC, a.created_at DESC
            LIMIT " . (int)$limit;

        return Database::fetchAll($query, [$programId]);
    }

    /**
     * Get albums for a specific project
     */
    public static function getAlbumsForProject(int $projectId, int $limit = 4): array {
        $query = "
            SELECT a.*,
                   COALESCE(cm.file_url, first_m.file_url) AS cover_url,
                   COALESCE(cm.thumbnail_url, first_m.thumbnail_url, cm.file_url, first_m.file_url) AS cover_thumbnail,
                   COALESCE(cm.alt_text, cm.title, first_m.alt_text, a.title) AS cover_alt,
                   COUNT(DISTINCT gam.media_id) AS photo_count
            FROM gallery_albums a
            LEFT JOIN media cm ON a.cover_media_id = cm.id AND cm.deleted_at IS NULL
            LEFT JOIN gallery_album_media gam ON a.id = gam.album_id
            LEFT JOIN media first_m ON gam.media_id = first_m.id AND first_m.deleted_at IS NULL
            WHERE a.project_id = ? AND a.status = 'published' AND a.is_active = 1
            GROUP BY a.id
            ORDER BY a.is_featured DESC, a.created_at DESC
            LIMIT " . (int)$limit;

        return Database::fetchAll($query, [$projectId]);
    }

    /**
     * Get albums for a specific event
     */
    public static function getAlbumsForEvent(int $eventId, int $limit = 4): array {
        $query = "
            SELECT a.*,
                   COALESCE(cm.file_url, first_m.file_url) AS cover_url,
                   COALESCE(cm.thumbnail_url, first_m.thumbnail_url, cm.file_url, first_m.file_url) AS cover_thumbnail,
                   COALESCE(cm.alt_text, cm.title, first_m.alt_text, a.title) AS cover_alt,
                   COUNT(DISTINCT gam.media_id) AS photo_count
            FROM gallery_albums a
            LEFT JOIN media cm ON a.cover_media_id = cm.id AND cm.deleted_at IS NULL
            LEFT JOIN gallery_album_media gam ON a.id = gam.album_id
            LEFT JOIN media first_m ON gam.media_id = first_m.id AND first_m.deleted_at IS NULL
            WHERE a.event_id = ? AND a.status = 'published' AND a.is_active = 1
            GROUP BY a.id
            ORDER BY a.is_featured DESC, a.created_at DESC
            LIMIT " . (int)$limit;

        return Database::fetchAll($query, [$eventId]);
    }

    /**
     * Get recent curated photos for Homepage Visual Stories section
     */
    public static function getRecentPhotosForHomepage(int $limit = 6): array {
        $query = "
            SELECT gam.id AS album_media_id,
                   gam.album_id,
                   a.title AS album_title,
                   a.slug AS album_slug,
                   a.category AS album_category,
                   m.id AS media_id,
                   m.file_url,
                   COALESCE(m.thumbnail_url, m.file_url) AS thumbnail_url,
                   COALESCE(NULLIF(gam.caption, ''), NULLIF(m.caption, ''), NULLIF(m.title, ''), a.title) AS photo_caption,
                   COALESCE(NULLIF(m.alt_text, ''), a.title) AS photo_alt
            FROM gallery_album_media gam
            INNER JOIN gallery_albums a ON gam.album_id = a.id
            INNER JOIN media m ON gam.media_id = m.id
            WHERE a.status = 'published' AND a.is_active = 1 AND m.deleted_at IS NULL
            ORDER BY a.is_featured DESC, gam.is_cover DESC, a.created_at DESC, gam.display_order ASC
            LIMIT " . (int)$limit;

        return Database::fetchAll($query);
    }

    // =========================================================================
    // SLUG HELPERS
    // =========================================================================

    public static function generateSlug(string $text): string {
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        $text = preg_replace('~[^\\pL\d]+~u', '-', $text);
        $text = trim($text, '-');
        $text = strtolower($text);
        return empty($text) ? 'album-' . time() : $text;
    }

    public static function ensureUniqueSlug(string $slug, ?int $excludeId = null): string {
        $origSlug = $slug;
        $counter = 1;

        while (true) {
            $sql = "SELECT id FROM gallery_albums WHERE slug = ?";
            $params = [$slug];

            if ($excludeId !== null) {
                $sql .= " AND id != ?";
                $params[] = $excludeId;
            }

            $existing = Database::fetchOne($sql, $params);
            if (!$existing) {
                return $slug;
            }

            $slug = "{$origSlug}-{$counter}";
            $counter++;
        }
    }
}
