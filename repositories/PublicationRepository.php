<?php
/**
 * Publication Repository
 *
 * Data access layer for publications, documents, and document library
 */

class PublicationRepository {

    // =========================================================================
    // DOCUMENT CATEGORY TAXONOMY (public repository page)
    // =========================================================================
    //
    // Admins still file each publication under one of the 21 granular
    // publication_types rows — that table is untouched. These buckets are a
    // presentation-layer grouping over it, resolved at read time, so the
    // public /publications page can offer five broad filter tabs (matching
    // the reference design) instead of an overwhelming 21-way choice.
    //
    // Any type slug not claimed by a bucket below falls into "other" —
    // computed at runtime in getCategoryBuckets() — so a newly-added
    // publication type is never silently invisible to every filter.

    const CATEGORY_BUCKETS = [
        'reports' => [
            'label'      => 'Reports',
            'label_fr'   => 'Rapports',
            'icon'       => 'bi-clipboard-data',
            'color'      => 'blue',
            'type_slugs' => ['annual-report', 'project-report', 'research', 'study', 'assessment', 'evaluation'],
        ],
        'policies' => [
            'label'      => 'Policies',
            'label_fr'   => 'Politiques',
            'icon'       => 'bi-shield-check',
            'color'      => 'indigo',
            'type_slugs' => ['policy'],
        ],
        'strategic-plans' => [
            'label'      => 'Strategic Plans',
            'label_fr'   => 'Plans Stratégiques',
            'icon'       => 'bi-diagram-3',
            'color'      => 'teal',
            'type_slugs' => ['strategy'],
        ],
        'guidelines' => [
            'label'      => 'Guidelines',
            'label_fr'   => 'Directives',
            'icon'       => 'bi-signpost-2',
            'color'      => 'amber',
            'type_slugs' => ['guideline', 'manual', 'training-material'],
        ],
    ];

    const OTHER_BUCKET = [
        'label'    => 'Other Documents',
        'label_fr' => 'Autres Documents',
        'icon'     => 'bi-folder2-open',
        'color'    => 'slate',
    ];

    /**
     * Sanitize publication title: removes stray space before comma, converts ALL-CAPS to Title Case
     */
    public static function formatTitle(?string $title): string {
        if ($title === null || $title === '') return '';
        $t = preg_replace('/\s+,/', ',', trim($title));
        if (mb_strtoupper($t, 'UTF-8') === $t && mb_strlen($t, 'UTF-8') > 3) {
            $t = mb_convert_case(mb_strtolower($t, 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
        }
        return $t;
    }

    /**
     * Resolve the bucket taxonomy against the live publication_types table.
     *
     * @return array<string,array> bucket slug => bucket definition + type_ids
     */
    public static function getCategoryBuckets() {
        static $cached = null;
        if ($cached !== null) {
            return $cached;
        }

        $types = self::getTypes();
        $claimed = [];
        $buckets = [];

        foreach (self::CATEGORY_BUCKETS as $slug => $def) {
            $ids = [];
            foreach ($types as $t) {
                if (in_array($t['slug'], $def['type_slugs'], true)) {
                    $ids[] = (int)$t['id'];
                    $claimed[$t['slug']] = true;
                }
            }
            $buckets[$slug] = array_merge($def, ['slug' => $slug, 'type_ids' => $ids]);
        }

        $otherIds = [];
        foreach ($types as $t) {
            if (empty($claimed[$t['slug']])) {
                $otherIds[] = (int)$t['id'];
            }
        }
        if (!empty($otherIds)) {
            $buckets['other'] = array_merge(self::OTHER_BUCKET, ['slug' => 'other', 'type_ids' => $otherIds]);
        }

        return $cached = $buckets;
    }

    /**
     * Which bucket a given publication_type_id belongs to — used to color a
     * document's badge consistently with its filter tab.
     */
    public static function getBucketForTypeId($typeId) {
        static $map = null;
        if ($map === null) {
            $map = [];
            foreach (self::getCategoryBuckets() as $slug => $bucket) {
                foreach ($bucket['type_ids'] as $tid) {
                    $map[$tid] = $bucket;
                }
            }
        }
        return $map[(int)$typeId] ?? array_merge(self::OTHER_BUCKET, ['slug' => 'other', 'type_ids' => []]);
    }

    /**
     * Infer a document's file kind (extension label + icon + accent color)
     * from its MIME type, falling back to the filename extension.
     */
    public static function fileKind($mime, $filename = '') {
        $byMime = [
            'application/pdf' => ['PDF', 'bi-file-earmark-pdf', 'rose'],
            'application/msword' => ['DOC', 'bi-file-earmark-word', 'blue'],
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => ['DOCX', 'bi-file-earmark-word', 'blue'],
            'application/vnd.ms-excel' => ['XLS', 'bi-file-earmark-excel', 'green'],
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => ['XLSX', 'bi-file-earmark-excel', 'green'],
            'application/vnd.ms-powerpoint' => ['PPT', 'bi-file-earmark-ppt', 'orange'],
            'application/vnd.openxmlformats-officedocument.presentationml.presentation' => ['PPTX', 'bi-file-earmark-ppt', 'orange'],
            'application/zip' => ['ZIP', 'bi-file-earmark-zip', 'slate'],
            'image/jpeg' => ['JPG', 'bi-file-earmark-image', 'purple'],
            'image/png' => ['PNG', 'bi-file-earmark-image', 'purple'],
            'image/gif' => ['GIF', 'bi-file-earmark-image', 'purple'],
            'image/webp' => ['WEBP', 'bi-file-earmark-image', 'purple'],
        ];

        if (isset($byMime[$mime])) {
            [$ext, $icon, $color] = $byMime[$mime];
            return ['ext' => $ext, 'icon' => $icon, 'color' => $color];
        }

        $ext = strtoupper(pathinfo($filename, PATHINFO_EXTENSION));
        if ($ext !== '') {
            return ['ext' => $ext, 'icon' => 'bi-file-earmark-text', 'color' => 'slate'];
        }

        return ['ext' => 'FILE', 'icon' => 'bi-file-earmark', 'color' => 'slate'];
    }

    // =========================================================================
    // READ OPERATIONS
    // =========================================================================

    /**
     * Get all published publications with filters and pagination
     */
    public static function getPublished($page = 1, $perPage = 12, $filters = []) {
        $offset = ($page - 1) * $perPage;
        $conditions = ["p.status = 'published' AND (p.visibility = 'public' OR p.visibility IS NULL OR p.visibility = '') AND (p.published_at IS NULL OR p.published_at <= NOW())"];
        $params = [];

        if (!empty($filters['search'])) {
            $conditions[] = "(p.title LIKE ? OR p.description LIKE ? OR p.short_description LIKE ?)";
            $searchTerm = "%" . $filters['search'] . "%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        if (!empty($filters['type'])) {
            $conditions[] = "p.publication_type_id = ?";
            $params[] = (int)$filters['type'];
        } elseif (!empty($filters['bucket']) && $filters['bucket'] !== 'all') {
            self::applyBucketCondition($filters['bucket'], $conditions, $params);
        }

        if (!empty($filters['year'])) {
            $conditions[] = "p.year = ?";
            $params[] = (int)$filters['year'];
        }

        if (!empty($filters['program'])) {
            $conditions[] = "p.program = ?";
            $params[] = $filters['program'];
        }

        if (!empty($filters['project'])) {
            $conditions[] = "p.project = ?";
            $params[] = $filters['project'];
        }

        $where = implode(' AND ', $conditions);
        $query = "SELECT p.*,
                         pt.name as type_name,
                         pt.icon as type_icon
                  FROM publications p
                  LEFT JOIN publication_types pt ON p.publication_type_id = pt.id
                  WHERE $where
                  ORDER BY p.is_featured DESC, COALESCE(p.published_at, p.created_at) DESC
                  LIMIT " . (int)$perPage . " OFFSET " . (int)$offset;

        return Database::fetchAll($query, $params);
    }

    /**
     * Get publication by ID
     */
    public static function getById($id) {
        $query = "SELECT p.*,
                         pt.name as type_name,
                         pt.icon as type_icon
                  FROM publications p
                  LEFT JOIN publication_types pt ON p.publication_type_id = pt.id
                  WHERE p.id = ?
                  LIMIT 1";
        return Database::fetchOne($query, [$id]);
    }

    /**
     * Get publication by slug (public)
     */
    public static function getBySlug($slug) {
        $query = "SELECT p.*,
                         pt.name as type_name,
                         pt.icon as type_icon
                  FROM publications p
                  LEFT JOIN publication_types pt ON p.publication_type_id = pt.id
                  WHERE p.slug = ? AND p.status = 'published' AND (p.visibility = 'public' OR p.visibility IS NULL OR p.visibility = '') AND (p.published_at IS NULL OR p.published_at <= NOW())
                  LIMIT 1";
        return Database::fetchOne($query, [$slug]);
    }

    /**
     * Get all publications for admin
     */
    public static function getAllForAdmin($page = 1, $perPage = 20, $status = null, $search = '') {
        $offset = ($page - 1) * $perPage;
        $conditions = [];
        $params = [];

        if (!empty($status)) {
            $conditions[] = "p.status = ?";
            $params[] = $status;
        }

        if (!empty($search)) {
            $conditions[] = "(p.title LIKE ? OR p.reference_number LIKE ? OR p.author LIKE ?)";
            $searchTerm = "%$search%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        $where = !empty($conditions) ? ' WHERE ' . implode(' AND ', $conditions) : '';
        $query = "SELECT p.*,
                         pt.name as type_name
                  FROM publications p
                  LEFT JOIN publication_types pt ON p.publication_type_id = pt.id
                  $where
                  ORDER BY p.created_at DESC
                  LIMIT " . (int)$perPage . " OFFSET " . (int)$offset;

        return Database::fetchAll($query, $params);
    }

    /**
     * Get total published count
     */
    public static function getPublishedCount($filters = []) {
        $conditions = ["p.status = 'published' AND (p.visibility = 'public' OR p.visibility IS NULL OR p.visibility = '') AND (p.published_at IS NULL OR p.published_at <= NOW())"];
        $params = [];

        if (!empty($filters['search'])) {
            $conditions[] = "(p.title LIKE ? OR p.description LIKE ?)";
            $searchTerm = "%{$filters['search']}%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        if (!empty($filters['type'])) {
            $conditions[] = "p.publication_type_id = ?";
            $params[] = (int)$filters['type'];
        } elseif (!empty($filters['bucket']) && $filters['bucket'] !== 'all') {
            self::applyBucketCondition($filters['bucket'], $conditions, $params);
        }

        if (!empty($filters['year'])) {
            $conditions[] = "p.year = ?";
            $params[] = (int)$filters['year'];
        }

        $where = implode(' AND ', $conditions);
        $query = "SELECT COUNT(*) as c FROM publications p WHERE $where";
        return (int)(Database::fetchOne($query, $params)['c'] ?? 0);
    }

    /**
     * Append a "p.publication_type_id IN (...)" condition for a bucket slug.
     * An unrecognised bucket matches nothing rather than silently falling
     * through to "show everything".
     */
    private static function applyBucketCondition($bucketSlug, array &$conditions, array &$params) {
        $bucket = self::getCategoryBuckets()[$bucketSlug] ?? null;

        if (!$bucket || empty($bucket['type_ids'])) {
            $conditions[] = "1 = 0";
            return;
        }

        $placeholders = implode(',', array_fill(0, count($bucket['type_ids']), '?'));
        $conditions[] = "p.publication_type_id IN ($placeholders)";
        foreach ($bucket['type_ids'] as $tid) {
            $params[] = $tid;
        }
    }

    /**
     * Get total admin count
     */
    public static function getTotalCount($status = null) {
        $where = "";
        $params = [];

        if (!empty($status)) {
            $where = "WHERE status = ?";
            $params[] = $status;
        }

        $query = "SELECT COUNT(*) as c FROM publications $where";
        return (int)(Database::fetchOne($query, $params)['c'] ?? 0);
    }

    /**
     * Get featured publications
     */
    public static function getFeatured($limit = 4) {
        $query = "SELECT p.*,
                         pt.name as type_name,
                         pt.icon as type_icon
                  FROM publications p
                  LEFT JOIN publication_types pt ON p.publication_type_id = pt.id
                  WHERE p.status = 'published' AND (p.visibility = 'public' OR p.visibility IS NULL OR p.visibility = '') AND p.is_featured = 1 AND (p.published_at IS NULL OR p.published_at <= NOW())
                  ORDER BY COALESCE(p.published_at, p.created_at) DESC
                  LIMIT " . (int)$limit;
        return Database::fetchAll($query);
    }

    /**
     * Get latest publications
     */
    public static function getLatest($limit = 5) {
        $query = "SELECT p.*,
                         pt.name as type_name,
                         pt.icon as type_icon
                  FROM publications p
                  LEFT JOIN publication_types pt ON p.publication_type_id = pt.id
                  WHERE p.status = 'published' AND (p.visibility = 'public' OR p.visibility IS NULL OR p.visibility = '') AND (p.published_at IS NULL OR p.published_at <= NOW())
                  ORDER BY COALESCE(p.published_at, p.created_at) DESC
                  LIMIT " . (int)$limit;
        return Database::fetchAll($query);
    }

    /**
     * Get publications by program
     */
    public static function getByProgram($program, $limit = 10) {
        $query = "SELECT p.*,
                         pt.name as type_name,
                         pt.icon as type_icon
                  FROM publications p
                  LEFT JOIN publication_types pt ON p.publication_type_id = pt.id
                  WHERE p.program = ? AND p.status = 'published' AND (p.visibility = 'public' OR p.visibility IS NULL OR p.visibility = '') AND (p.published_at IS NULL OR p.published_at <= NOW())
                  ORDER BY COALESCE(p.published_at, p.created_at) DESC
                  LIMIT " . (int)$limit;
        return Database::fetchAll($query, [$program]);
    }

    /**
     * Get publications by type
     */
    public static function getByType($typeId, $limit = 10) {
        $query = "SELECT p.*,
                         pt.name as type_name,
                         pt.icon as type_icon
                  FROM publications p
                  LEFT JOIN publication_types pt ON p.publication_type_id = pt.id
                  WHERE p.publication_type_id = ? AND p.status = 'published' AND (p.visibility = 'public' OR p.visibility IS NULL OR p.visibility = '') AND (p.published_at IS NULL OR p.published_at <= NOW())
                  ORDER BY COALESCE(p.published_at, p.created_at) DESC
                  LIMIT " . (int)$limit;
        return Database::fetchAll($query, [$typeId]);
    }

    /**
     * Get available years
     */
    public static function getAvailableYears() {
        $query = "SELECT DISTINCT p.year FROM publications p
                  WHERE p.status = 'published' AND (p.visibility = 'public' OR p.visibility IS NULL OR p.visibility = '') AND (p.published_at IS NULL OR p.published_at <= NOW())
                  AND p.year IS NOT NULL
                  ORDER BY p.year DESC";
        $results = Database::fetchAll($query);
        return array_column($results, 'year');
    }

    /**
     * Get publication types
     */
    public static function getTypes($activeOnly = true) {
        $query = "SELECT * FROM publication_types";
        if ($activeOnly) {
            $query .= " WHERE is_active = 1";
        }
        $query .= " ORDER BY display_order ASC";
        return Database::fetchAll($query);
    }

    /**
     * Get all tags
     */
    public static function getTags() {
        $query = "SELECT id, name, slug FROM publication_tags ORDER BY name ASC";
        return Database::fetchAll($query);
    }

    /**
     * Get tags for publication
     */
    public static function getPublicationTags($publicationId) {
        $query = "SELECT pt.id, pt.name, pt.slug
                  FROM publication_tags pt
                  JOIN publication_tag_relations ptr ON pt.id = ptr.tag_id
                  WHERE ptr.publication_id = ?
                  ORDER BY pt.name ASC";
        return Database::fetchAll($query, [$publicationId]);
    }

    /**
     * Check if slug exists
     */
    public static function slugExists($slug, $excludeId = null) {
        $query = "SELECT id FROM publications WHERE slug = ?";
        $params = [$slug];

        if ($excludeId) {
            $query .= " AND id != ?";
            $params[] = $excludeId;
        }

        return Database::fetchOne($query, $params) !== false;
    }

    /**
     * Get stats for dashboard
     */
    public static function getStats() {
        return [
            'total' => self::getTotalCount(),
            'published' => self::getTotalCount('published'),
            'draft' => self::getTotalCount('draft'),
            'scheduled' => self::getTotalCount('scheduled'),
            'archived' => self::getTotalCount('archived'),
            'total_downloads' => (int)(Database::fetchOne("SELECT COALESCE(SUM(download_count), 0) as s FROM publications WHERE status = 'published'")['s'] ?? 0)
        ];
    }

    // =========================================================================
    // CREATE OPERATIONS
    // =========================================================================

    /**
     * Create new publication
     */
    public static function create($data) {
        $defaults = [
            'status' => 'draft',
            'visibility' => 'public',
            'is_featured' => 0,
            'download_count' => 0,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $data = array_merge($defaults, $data);

        // Validate required fields
        if (empty($data['title'])) {
            throw new Exception("Publication title is required");
        }

        if (empty($data['publication_type_id'])) {
            throw new Exception("Publication type is required");
        }

        // Generate slug if not provided
        if (empty($data['slug'])) {
            $data['slug'] = self::createSlug($data['title']);
        }

        // Ensure unique slug
        if (self::slugExists($data['slug'])) {
            $data['slug'] .= '-' . time();
        }

        // Set year from publication_date if not provided
        if (empty($data['year']) && !empty($data['publication_date'])) {
            $data['year'] = date('Y', strtotime($data['publication_date']));
        }

        // Handle publication date for scheduled
        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = date('Y-m-d H:i:s');
        }

        $id = Database::insert('publications', $data);

        // Handle tags if provided
        if (!empty($data['tags']) && is_array($data['tags'])) {
            self::attachTags($id, $data['tags']);
        }

        return $id;
    }

    // =========================================================================
    // UPDATE OPERATIONS
    // =========================================================================

    /**
     * Update publication
     */
    public static function update($id, $data) {
        if (empty($id)) {
            throw new Exception("Publication ID is required");
        }

        $data['updated_at'] = date('Y-m-d H:i:s');

        // Prevent duplicate slug
        if (!empty($data['slug']) && self::slugExists($data['slug'], $id)) {
            throw new Exception("This URL slug is already in use");
        }

        // Set year from publication_date if provided
        if (!empty($data['publication_date'])) {
            $data['year'] = date('Y', strtotime($data['publication_date']));
        }

        // Handle publication date for published
        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = date('Y-m-d H:i:s');
        }

        Database::update('publications', $data, 'id = ?', [$id]);
        return Database::fetchOne("SELECT id FROM publications WHERE id = ?", [$id]) !== false;
    }

    /**
     * Publish publication
     */
    public static function publish($id, $scheduleFor = null) {
        if (empty($id)) {
            throw new Exception("Publication ID is required");
        }

        $data = [
            'status' => 'published',
            'visibility' => 'public',
            'updated_at' => date('Y-m-d H:i:s')
        ];

        if ($scheduleFor) {
            $data['status'] = 'scheduled';
            $data['scheduled_at'] = $scheduleFor;
        } else {
            $data['published_at'] = date('Y-m-d H:i:s');
        }

        return Database::update('publications', $data, 'id = ?', [$id]) > 0;
    }

    /**
     * Save as draft
     */
    public static function saveDraft($id) {
        if (empty($id)) {
            throw new Exception("Publication ID is required");
        }

        return Database::update('publications', [
            'status' => 'draft',
            'updated_at' => date('Y-m-d H:i:s')
        ], 'id = ?', [$id]) > 0;
    }

    /**
     * Toggle featured status
     */
    public static function toggleFeatured($id, $featured = true) {
        if (empty($id)) {
            throw new Exception("Publication ID is required");
        }

        if ($featured) {
            Database::query("UPDATE publications SET is_featured = 0 WHERE is_featured = 1");
        }

        return Database::update('publications', [
            'is_featured' => $featured ? 1 : 0,
            'updated_at' => date('Y-m-d H:i:s')
        ], 'id = ?', [$id]) > 0;
    }

    /**
     * Increment download count
     */
    public static function recordDownload($id, $ipAddress = null, $userAgent = null) {
        if (empty($id)) {
            throw new Exception("Publication ID is required");
        }

        // Update download counter
        Database::query("UPDATE publications SET download_count = download_count + 1 WHERE id = ?", [$id]);

        // Record download in log if not from same IP in last 5 minutes
        $ipAddress = $ipAddress ?: ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
        $userAgent = $userAgent ?: ($_SERVER['HTTP_USER_AGENT'] ?? '');

        // Prevent spam by checking recent downloads
        $recent = Database::fetchOne(
            "SELECT id FROM publication_downloads WHERE publication_id = ? AND ip_address = ? AND downloaded_at > DATE_SUB(NOW(), INTERVAL 5 MINUTE)",
            [$id, $ipAddress]
        );

        if (!$recent) {
            Database::insert('publication_downloads', [
                'publication_id' => $id,
                'ip_address' => $ipAddress,
                'user_agent' => $userAgent,
                'downloaded_at' => date('Y-m-d H:i:s')
            ]);
        }

        return true;
    }

    /**
     * Update tags for publication
     */
    public static function updateTags($publicationId, $tagIds = []) {
        if (empty($publicationId)) {
            throw new Exception("Publication ID is required");
        }

        // Remove existing tags
        Database::delete('publication_tag_relations', 'publication_id = ?', [$publicationId]);

        // Add new tags
        if (!empty($tagIds)) {
            self::attachTags($publicationId, $tagIds);
        }

        return true;
    }

    // =========================================================================
    // DELETE OPERATIONS
    // =========================================================================

    /**
     * Delete publication
     */
    public static function delete($id) {
        if (empty($id)) {
            throw new Exception("Publication ID is required");
        }

        // Delete associated tags
        Database::delete('publication_tag_relations', 'publication_id = ?', [$id]);

        // Delete download records
        Database::delete('publication_downloads', 'publication_id = ?', [$id]);

        // Delete publication
        return Database::delete('publications', 'id = ?', [$id]) > 0;
    }

    /**
     * Archive publication
     */
    public static function archive($id) {
        if (empty($id)) {
            throw new Exception("Publication ID is required");
        }

        return Database::update('publications', [
            'status' => 'archived',
            'updated_at' => date('Y-m-d H:i:s')
        ], 'id = ?', [$id]) > 0;
    }

    // =========================================================================
    // HELPER METHODS
    // =========================================================================

    /**
     * Create URL-safe slug
     */
    private static function createSlug($text) {
        $text = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $text), '-'));
        return preg_replace('/-+/', '-', $text);
    }

    /**
     * Attach tags to publication
     */
    private static function attachTags($publicationId, $tagIds) {
        foreach ($tagIds as $tagId) {
            Database::insert('publication_tag_relations', [
                'publication_id' => $publicationId,
                'tag_id' => (int)$tagId,
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }
        return true;
    }

    /**
     * Get or create tag
     */
    public static function getOrCreateTag($tagName) {
        $slug = self::createSlug($tagName);

        $existing = Database::fetchOne("SELECT id FROM publication_tags WHERE slug = ?", [$slug]);
        if ($existing) {
            return $existing['id'];
        }

        return Database::insert('publication_tags', [
            'name' => $tagName,
            'slug' => $slug,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Validate file upload
     */
    public static function validateFileUpload($file) {
        // Allowed MIME types
        $allowedMimes = [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'application/vnd.ms-powerpoint',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'application/zip',
            'image/jpeg',
            'image/png',
            'image/gif',
            'image/webp'
        ];

        // Blocked extensions
        $blockedExts = ['php', 'php3', 'php4', 'php5', 'phtml', 'phar', 'cgi', 'pl', 'exe', 'sh', 'bat', 'cmd', 'com', 'asp', 'aspx'];

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $mime = mime_content_type($file['tmp_name']);

        // Check extension
        if (in_array($ext, $blockedExts)) {
            throw new Exception("File type not allowed");
        }

        // Check MIME type
        if (!in_array($mime, $allowedMimes)) {
            throw new Exception("Invalid file type. Only PDF, Office documents, and images are allowed");
        }

        // Check file size (50MB max)
        if ($file['size'] > 52428800) {
            throw new Exception("File size exceeds 50MB limit");
        }

        return true;
    }

    /**
     * Generate safe filename
     */
    public static function generateSafeFilename($originalName, $publicationId) {
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $name = pathinfo($originalName, PATHINFO_FILENAME);
        $name = preg_replace('/[^A-Za-z0-9-]/', '-', $name);
        $name = preg_replace('/-+/', '-', trim($name, '-'));

        return $publicationId . '-' . substr($name, 0, 50) . '-' . time() . '.' . $ext;
    }
}
