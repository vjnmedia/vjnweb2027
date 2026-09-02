<?php
/**
 * Media Repository
 *
 * Provides database access, filtering, search, sorting, statistics,
 * folder management, multi-table usage resolution, and trash recovery.
 */

require_once CONFIG_DIR . '/config.php';

class MediaRepository {

    /**
     * Get paginated media items with multi-criteria filtering
     */
    public static function getAll(
        int $page = 1,
        int $perPage = 24,
        ?string $type = null,
        ?int $folderId = null,
        string $search = '',
        string $sort = 'newest',
        bool $isTrash = false
    ): array {
        $offset = max(0, ($page - 1) * $perPage);
        $conditions = [];
        $params = [];

        // Trash filter
        if ($isTrash) {
            $conditions[] = "m.deleted_at IS NOT NULL";
        } else {
            $conditions[] = "m.deleted_at IS NULL";
        }

        // File Type Filter
        if (!empty($type) && $type !== 'all') {
            $conditions[] = "m.file_type = ?";
            $params[] = $type;
        }

        // Folder Filter
        if ($folderId !== null && $folderId > 0) {
            $conditions[] = "m.folder_id = ?";
            $params[] = $folderId;
        } elseif ($folderId === 0) {
            // Uncategorized / Root
            $conditions[] = "m.folder_id IS NULL";
        }

        // Search across title, original_name, stored_name, alt_text, caption, description
        if (!empty($search)) {
            $conditions[] = "(m.title LIKE ? OR m.original_name LIKE ? OR m.stored_name LIKE ? OR m.alt_text LIKE ? OR m.caption LIKE ? OR m.description LIKE ?)";
            $term = "%{$search}%";
            $params = array_merge($params, [$term, $term, $term, $term, $term, $term]);
        }

        // Sorting
        $orderBy = "m.created_at DESC";
        switch ($sort) {
            case 'oldest':
                $orderBy = "m.created_at ASC";
                break;
            case 'name_asc':
                $orderBy = "m.title ASC, m.original_name ASC";
                break;
            case 'name_desc':
                $orderBy = "m.title DESC, m.original_name DESC";
                break;
            case 'size_desc':
                $orderBy = "m.file_size DESC";
                break;
            case 'size_asc':
                $orderBy = "m.file_size ASC";
                break;
            case 'newest':
            default:
                $orderBy = "m.created_at DESC";
                break;
        }

        $where = !empty($conditions) ? 'WHERE ' . implode(' AND ', $conditions) : '';

        $query = "SELECT m.*,
                         f.name AS folder_name,
                         f.slug AS folder_slug,
                         f.color AS folder_color,
                         COALESCE(u.name, 'Admin') AS uploader_name
                  FROM media m
                  LEFT JOIN media_folders f ON m.folder_id = f.id
                  LEFT JOIN profiles u ON m.uploaded_by = u.id
                  {$where}
                  ORDER BY {$orderBy}
                  LIMIT " . (int)$perPage . " OFFSET " . (int)$offset;

        return Database::fetchAll($query, $params);
    }

    /**
     * Get total count for paginated results
     */
    public static function getTotalCount(
        ?string $type = null,
        ?int $folderId = null,
        string $search = '',
        bool $isTrash = false
    ): int {
        $conditions = [];
        $params = [];

        if ($isTrash) {
            $conditions[] = "m.deleted_at IS NOT NULL";
        } else {
            $conditions[] = "m.deleted_at IS NULL";
        }

        if (!empty($type) && $type !== 'all') {
            $conditions[] = "m.file_type = ?";
            $params[] = $type;
        }

        if ($folderId !== null && $folderId > 0) {
            $conditions[] = "m.folder_id = ?";
            $params[] = $folderId;
        } elseif ($folderId === 0) {
            $conditions[] = "m.folder_id IS NULL";
        }

        if (!empty($search)) {
            $conditions[] = "(m.title LIKE ? OR m.original_name LIKE ? OR m.stored_name LIKE ? OR m.alt_text LIKE ? OR m.caption LIKE ? OR m.description LIKE ?)";
            $term = "%{$search}%";
            $params = array_merge($params, [$term, $term, $term, $term, $term, $term]);
        }

        $where = !empty($conditions) ? 'WHERE ' . implode(' AND ', $conditions) : '';
        $query = "SELECT COUNT(*) as c FROM media m {$where}";
        $row = Database::fetchOne($query, $params);

        return (int)($row['c'] ?? 0);
    }

    /**
     * Get real-time media statistics and storage analytics
     */
    public static function getStatistics(): array {
        $stats = Database::fetchOne("
            SELECT 
                COUNT(*) AS total_files,
                SUM(CASE WHEN file_type = 'image' THEN 1 ELSE 0 END) AS images_count,
                SUM(CASE WHEN file_type = 'document' THEN 1 ELSE 0 END) AS documents_count,
                SUM(CASE WHEN file_type = 'video' THEN 1 ELSE 0 END) AS videos_count,
                SUM(CASE WHEN file_type = 'audio' THEN 1 ELSE 0 END) AS audio_count,
                COALESCE(SUM(file_size), 0) AS storage_used_bytes
            FROM media
            WHERE deleted_at IS NULL
        ");

        $trashCount = Database::fetchOne("SELECT COUNT(*) AS c FROM media WHERE deleted_at IS NOT NULL")['c'] ?? 0;

        $bytes = (int)($stats['storage_used_bytes'] ?? 0);

        return [
            'total_files'            => (int)($stats['total_files'] ?? 0),
            'images_count'           => (int)($stats['images_count'] ?? 0),
            'documents_count'        => (int)($stats['documents_count'] ?? 0),
            'videos_count'           => (int)($stats['videos_count'] ?? 0),
            'audio_count'            => (int)($stats['audio_count'] ?? 0),
            'storage_used_bytes'     => $bytes,
            'storage_used_formatted' => self::formatBytes($bytes),
            'trash_count'            => (int)$trashCount
        ];
    }

    /**
     * Count published images missing alt text (accessibility health check)
     */
    public static function getMissingAltTextCount(): int {
        $row = Database::fetchOne("
            SELECT COUNT(*) AS c FROM media
            WHERE file_type = 'image' AND deleted_at IS NULL
              AND (alt_text IS NULL OR alt_text = '')
        ");
        return (int)($row['c'] ?? 0);
    }

    /**
     * Format bytes into readable format (KB, MB, GB)
     */
    public static function formatBytes(int $bytes, int $precision = 2): string {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= (1 << (10 * $pow));
        return round($bytes, $precision) . ' ' . $units[$pow];
    }

    /**
     * Get single media item by ID
     */
    public static function getById(int $id): ?array {
        $query = "SELECT m.*,
                         f.name AS folder_name,
                         f.slug AS folder_slug,
                         f.color AS folder_color,
                         COALESCE(u.name, 'Admin') AS uploader_name
                  FROM media m
                  LEFT JOIN media_folders f ON m.folder_id = f.id
                  LEFT JOIN profiles u ON m.uploaded_by = u.id
                  WHERE m.id = ?
                  LIMIT 1";
        return Database::fetchOne($query, [$id]);
    }

    /**
     * Get single media item by UUID
     */
    public static function getByUuid(string $uuid): ?array {
        $query = "SELECT m.*,
                         f.name AS folder_name,
                         f.slug AS folder_slug,
                         f.color AS folder_color,
                         COALESCE(u.name, 'Admin') AS uploader_name
                  FROM media m
                  LEFT JOIN media_folders f ON m.folder_id = f.id
                  LEFT JOIN profiles u ON m.uploaded_by = u.id
                  WHERE m.uuid = ?
                  LIMIT 1";
        return Database::fetchOne($query, [$uuid]);
    }

    /**
     * Find media by SHA256 file hash
     */
    public static function findByHash(string $hash): ?array {
        return Database::fetchOne("SELECT * FROM media WHERE file_hash = ? AND deleted_at IS NULL LIMIT 1", [$hash]);
    }

    /**
     * Get all organization folders with media counts
     */
    public static function getFolders(): array {
        $query = "SELECT f.*,
                         COUNT(m.id) AS media_count
                  FROM media_folders f
                  LEFT JOIN media m ON f.id = m.folder_id AND m.deleted_at IS NULL
                  GROUP BY f.id
                  ORDER BY f.id ASC";
        return Database::fetchAll($query);
    }

    /**
     * Create a new folder
     */
    public static function createFolder(string $name, ?string $color = '#0d47a1', ?int $parentId = null, ?string $userId = null): array {
        $name = trim($name);
        if (empty($name)) {
            return ['success' => false, 'error' => 'Folder name is required.'];
        }

        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name), '-'));
        $origSlug = $slug;
        $counter = 1;
        while (Database::fetchOne("SELECT id FROM media_folders WHERE slug = ?", [$slug])) {
            $slug = "{$origSlug}-{$counter}";
            $counter++;
        }

        Database::query(
            "INSERT INTO media_folders (name, slug, color, parent_id, created_by, created_at, updated_at) VALUES (?, ?, ?, ?, ?, NOW(), NOW())",
            [$name, $slug, $color ?? '#0d47a1', $parentId, $userId]
        );

        $folderId = (int)Database::getInstance()->lastInsertId();
        return ['success' => true, 'folder_id' => $folderId, 'name' => $name, 'slug' => $slug];
    }

    /**
     * Update an existing folder
     */
    public static function updateFolder(int $id, string $name, ?string $color = null): array {
        $name = trim($name);
        if (empty($name)) {
            return ['success' => false, 'error' => 'Folder name cannot be empty.'];
        }

        $folder = Database::fetchOne("SELECT * FROM media_folders WHERE id = ?", [$id]);
        if (!$folder) {
            return ['success' => false, 'error' => 'Folder not found.'];
        }

        $color = $color ?? $folder['color'];

        Database::query(
            "UPDATE media_folders SET name = ?, color = ?, updated_at = NOW() WHERE id = ?",
            [$name, $color, $id]
        );

        return ['success' => true, 'message' => 'Folder updated successfully.'];
    }

    /**
     * Delete an empty folder
     */
    public static function deleteFolder(int $id): array {
        $mediaCount = (int)(Database::fetchOne("SELECT COUNT(*) AS c FROM media WHERE folder_id = ? AND deleted_at IS NULL", [$id])['c'] ?? 0);
        if ($mediaCount > 0) {
            return ['success' => false, 'error' => "Cannot delete folder: It currently contains {$mediaCount} active media assets. Move or remove assets first."];
        }

        Database::query("DELETE FROM media_folders WHERE id = ?", [$id]);
        return ['success' => true, 'message' => 'Folder deleted successfully.'];
    }

    /**
     * Dynamic Media Usage Inspector across 10 CMS content tables
     */
    public static function getUsage(int $mediaId): array {
        $media = self::getById($mediaId);
        if (!$media) {
            return [];
        }

        $usages = [];
        $relPath = $media['file_path'];
        $filename = basename($relPath);
        $url = $media['file_url'];

        // Helper search matches
        $likePath = "%{$relPath}%";
        $likeFilename = "%{$filename}%";

        // 1. News Articles
        $newsArticles = Database::fetchAll("
            SELECT id, title, slug, status
            FROM news
            WHERE featured_image LIKE ? OR featured_image LIKE ? OR featured_image = ?
        ", [$likePath, $likeFilename, (string)$mediaId]);

        foreach ($newsArticles as $n) {
            $usages[] = [
                'module' => 'News Article',
                'title'  => $n['title'],
                'url'    => url("admin/blog/editor?id={$n['id']}"),
                'field'  => 'Featured Image',
                'status' => $n['status']
            ];
        }

        // 2. Publications
        $publications = Database::fetchAll("
            SELECT id, title, slug, status
            FROM publications
            WHERE featured_image LIKE ? OR featured_image LIKE ? OR document_file LIKE ? OR document_file LIKE ?
        ", [$likePath, $likeFilename, $likePath, $likeFilename]);

        foreach ($publications as $pub) {
            $usages[] = [
                'module' => 'Publication',
                'title'  => $pub['title'],
                'url'    => url("admin/publications/editor?id={$pub['id']}"),
                'field'  => 'Document / Cover',
                'status' => $pub['status']
            ];
        }

        // 3. Programs
        $programs = Database::fetchAll("
            SELECT id, title, slug, status
            FROM programs
            WHERE featured_image LIKE ? OR featured_image LIKE ? OR hero_image LIKE ? OR hero_image LIKE ? OR official_brochure_id = ?
        ", [$likePath, $likeFilename, $likePath, $likeFilename, $mediaId]);

        foreach ($programs as $prog) {
            $usages[] = [
                'module' => 'Program Pillar',
                'title'  => $prog['title'],
                'url'    => url("admin/programs/editor?id={$prog['id']}"),
                'field'  => 'Featured / Hero Image / Brochure',
                'status' => $prog['status']
            ];
        }

        // 4. Projects
        $projects = Database::fetchAll("
            SELECT id, name, slug, status
            FROM projects
            WHERE featured_image LIKE ? OR featured_image LIKE ?
        ", [$likePath, $likeFilename]);

        foreach ($projects as $prj) {
            $usages[] = [
                'module' => 'Project',
                'title'  => $prj['name'],
                'url'    => url("admin/projects/editor?id={$prj['id']}"),
                'field'  => 'Featured Image',
                'status' => $prj['status']
            ];
        }

        // 5. Events
        $events = Database::fetchAll("
            SELECT id, title, slug, status
            FROM events
            WHERE featured_image LIKE ? OR featured_image LIKE ?
        ", [$likePath, $likeFilename]);

        foreach ($events as $ev) {
            $usages[] = [
                'module' => 'Event',
                'title'  => $ev['title'],
                'url'    => url("admin/events/editor?id={$ev['id']}"),
                'field'  => 'Featured Image',
                'status' => $ev['status']
            ];
        }

        // 6. Staff Directory
        $staff = Database::fetchAll("
            SELECT id, name, position
            FROM staff
            WHERE photo LIKE ? OR photo LIKE ? OR photo = ?
        ", [$likePath, $likeFilename, $filename]);

        foreach ($staff as $st) {
            $usages[] = [
                'module' => 'Staff Directory',
                'title'  => $st['name'] . ' (' . $st['position'] . ')',
                'url'    => url("admin/staff/editor?id={$st['id']}"),
                'field'  => 'Profile Portrait',
                'status' => 'active'
            ];
        }

        // 7. Hero Slides
        $slides = Database::fetchAll("
            SELECT id, title, status
            FROM hero_slides
            WHERE desktop_image LIKE ? OR desktop_image LIKE ? OR mobile_image LIKE ? OR mobile_image LIKE ?
        ", [$likePath, $likeFilename, $likePath, $likeFilename]);

        foreach ($slides as $sl) {
            $usages[] = [
                'module' => 'Homepage Hero Slider',
                'title'  => $sl['title'] ?: 'Slide #' . $sl['id'],
                'url'    => url("admin/hero/editor?id={$sl['id']}"),
                'field'  => 'Slide Image',
                'status' => $sl['status']
            ];
        }

        // 8. Gallery Albums & Album Media
        $galleryAlbumPhotos = Database::fetchAll("
            SELECT gam.album_id, gam.is_cover, a.title AS album_title, a.status AS album_status
            FROM gallery_album_media gam
            INNER JOIN gallery_albums a ON gam.album_id = a.id
            WHERE gam.media_id = ?
        ", [$mediaId]);

        foreach ($galleryAlbumPhotos as $gap) {
            $usages[] = [
                'module' => 'Gallery Album Photo',
                'title'  => $gap['album_title'],
                'url'    => url("admin/gallery/photos?id={$gap['album_id']}"),
                'field'  => $gap['is_cover'] ? 'Album Photo & Cover' : 'Album Photo Asset',
                'status' => $gap['album_status']
            ];
        }

        $galleryCoverAlbums = Database::fetchAll("
            SELECT id, title, status
            FROM gallery_albums
            WHERE cover_media_id = ?
        ", [$mediaId]);

        foreach ($galleryCoverAlbums as $gca) {
            // Only add if not already listed as cover
            $alreadyAdded = false;
            foreach ($usages as $u) {
                if ($u['module'] === 'Gallery Album Photo' && $u['title'] === $gca['title'] && strpos($u['field'], 'Cover') !== false) {
                    $alreadyAdded = true;
                    break;
                }
            }
            if (!$alreadyAdded) {
                $usages[] = [
                    'module' => 'Gallery Album Cover',
                    'title'  => $gca['title'],
                    'url'    => url("admin/gallery/editor?id={$gca['id']}"),
                    'field'  => 'Cover Photo',
                    'status' => $gca['status']
                ];
            }
        }

        // 9. Partners
        $partners = Database::fetchAll("
            SELECT id, name
            FROM partners
            WHERE logo LIKE ? OR logo LIKE ?
        ", [$likePath, $likeFilename]);

        foreach ($partners as $pt) {
            $usages[] = [
                'module' => 'Partner Logo',
                'title'  => $pt['name'],
                'url'    => url("admin/partners"),
                'field'  => 'Logo Image',
                'status' => 'active'
            ];
        }

        return $usages;
    }

    /**
     * Update media metadata
     */
    public static function updateMetadata(int $id, array $data): bool {
        $title = trim($data['title'] ?? '');
        $altText = trim($data['alt_text'] ?? '');
        $caption = trim($data['caption'] ?? '');
        $description = trim($data['description'] ?? '');
        $folderId = !empty($data['folder_id']) ? (int)$data['folder_id'] : null;

        $res = Database::query(
            "UPDATE media SET title = ?, alt_text = ?, caption = ?, description = ?, folder_id = ?, updated_at = NOW() WHERE id = ?",
            [$title, $altText, $caption, $description, $folderId, $id]
        );

        if (function_exists('logActivity')) {
            logActivity('update', 'media', "Updated metadata for media asset #{$id} ({$title})");
        }

        return $res !== false;
    }

    /**
     * Soft delete media asset (Move to Trash)
     */
    public static function softDelete(int $id, ?string $userId = null): bool {
        $res = Database::query(
            "UPDATE media SET deleted_at = NOW(), deleted_by = ? WHERE id = ?",
            [$userId, $id]
        );

        if (function_exists('logActivity')) {
            logActivity('delete', 'media', "Moved media asset #{$id} to Trash");
        }

        return $res !== false;
    }

    /**
     * Restore soft-deleted media from Trash
     */
    public static function restore(int $id): bool {
        $res = Database::query(
            "UPDATE media SET deleted_at = NULL, deleted_by = NULL WHERE id = ?",
            [$id]
        );

        if (function_exists('logActivity')) {
            logActivity('restore', 'media', "Restored media asset #{$id} from Trash");
        }

        return $res !== false;
    }

    /**
     * Permanently delete media file and remove from database
     */
    public static function forceDelete(int $id): bool {
        $media = self::getById($id);
        if (!$media) {
            return false;
        }

        // Only delete file physically if stored inside uploads/
        $filePath = APP_ROOT . '/' . ltrim($media['file_path'], '/');
        if (strpos($media['file_path'], 'uploads/') === 0 && file_exists($filePath) && is_file($filePath)) {
            @unlink($filePath);

            // Delete thumbnail if exists
            $thumbPath = dirname($filePath) . '/thumb_' . basename($filePath);
            if (file_exists($thumbPath) && is_file($thumbPath)) {
                @unlink($thumbPath);
            }
        }

        Database::query("DELETE FROM media WHERE id = ?", [$id]);

        if (function_exists('logActivity')) {
            logActivity('permanent_delete', 'media', "Permanently deleted media asset #{$id} ({$media['original_name']})");
        }

        return true;
    }

    /**
     * Move multiple media items to a folder
     */
    public static function moveToFolder(array $mediaIds, ?int $folderId): int {
        if (empty($mediaIds)) {
            return 0;
        }

        $folderId = ($folderId !== null && $folderId > 0) ? $folderId : null;
        $count = 0;
        foreach ($mediaIds as $id) {
            $id = (int)$id;
            if ($id > 0) {
                Database::query("UPDATE media SET folder_id = ?, updated_at = NOW() WHERE id = ?", [$folderId, $id]);
                $count++;
            }
        }

        return $count;
    }

    /**
     * Bulk delete items
     */
    public static function bulkDelete(array $mediaIds, bool $force = false, ?string $userId = null): int {
        $count = 0;
        foreach ($mediaIds as $id) {
            $id = (int)$id;
            if ($id > 0) {
                if ($force) {
                    if (self::forceDelete($id)) $count++;
                } else {
                    if (self::softDelete($id, $userId)) $count++;
                }
            }
        }
        return $count;
    }
}
