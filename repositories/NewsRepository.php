<?php
/**
 * Professional News/Blog Repository
 *
 * Complete data access layer for professional CMS publishing workflow
 * Handles articles, categories, tags, media, revisions, and advanced queries
 */

class NewsRepository {

    // =========================================================================
    // READ OPERATIONS
    // =========================================================================

    /**
     * Get all published articles with pagination and rich category/author joins
     *
     * @param int $page Current page number
     * @param int $perPage Number of items per page
     * @param string $search Search query
     * @param mixed $category Category ID (int) or slug (string)
     * @param int|null $excludeId Optional article ID to exclude (e.g., lead featured story)
     * @return array
     */
    public static function getPublished($page = 1, $perPage = 9, $search = '', $category = null, $excludeId = null) {
        $offset = ($page - 1) * $perPage;
        $conditions = ["n.status = 'published' AND n.visibility = 'public'"];
        $params = [];

        // Exclude specific ID if requested (e.g. Lead Story on page 1)
        if (!empty($excludeId) && (int)$excludeId > 0) {
            $conditions[] = "n.id != ?";
            $params[] = (int)$excludeId;
        }

        // Fulltext / keyword search across title, excerpt, content, and category name
        if (!empty($search)) {
            $conditions[] = "(n.title LIKE ? OR n.content LIKE ? OR n.excerpt LIKE ? OR nc.name LIKE ?)";
            $searchTerm = "%$search%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        // Category filter by ID or slug
        if (!empty($category)) {
            if (is_numeric($category)) {
                $conditions[] = "n.category_id = ?";
                $params[] = (int)$category;
            } else {
                $conditions[] = "nc.slug = ?";
                $params[] = trim((string)$category);
            }
        }

        $where = implode(' AND ', $conditions);
        $query = "SELECT n.*,
                         nc.name as category_name,
                         nc.slug as category_slug,
                         nc.color as category_color,
                         nc.icon as category_icon,
                         COALESCE(NULLIF(n.author, ''), NULLIF(u.name, ''), 'Communications Team') as author_name
                  FROM news n
                  LEFT JOIN news_categories nc ON n.category_id = nc.id
                  LEFT JOIN profiles u ON n.author_id = u.id
                  WHERE $where
                  ORDER BY n.published_at DESC, n.created_at DESC
                  LIMIT " . (int)$perPage . " OFFSET " . (int)$offset;

        $articles = Database::fetchAll($query, $params);
        foreach ($articles as &$art) {
            if (empty($art['reading_time']) || (int)$art['reading_time'] === 0) {
                $art['reading_time'] = self::calculateReadingTime($art['content'] ?? '');
            }
        }
        return $articles;
    }

    /**
     * Calculate human reading time in minutes (~200 words per minute)
     */
    public static function calculateReadingTime($content, $wpm = 200) {
        $cleanText = strip_tags((string)$content);
        $wordCount = str_word_count($cleanText);
        return max(1, (int)ceil($wordCount / $wpm));
    }

    /**
     * Get article by ID
     */
    public static function getById($id) {
        $query = "SELECT n.*,
                         nc.name as category_name,
                         nc.slug as category_slug,
                         nc.color as category_color,
                         nc.icon as category_icon,
                         COALESCE(NULLIF(n.author, ''), NULLIF(u.name, ''), 'Communications Team') as author_name,
                         GROUP_CONCAT(nt.name SEPARATOR ',') as tags_list
                  FROM news n
                  LEFT JOIN news_categories nc ON n.category_id = nc.id
                  LEFT JOIN profiles u ON n.author_id = u.id
                  LEFT JOIN news_article_tags nat ON n.id = nat.article_id
                  LEFT JOIN news_tags nt ON nat.tag_id = nt.id
                  WHERE n.id = ?
                  GROUP BY n.id
                  LIMIT 1";
        $article = Database::fetchOne($query, [$id]);
        if ($article && (empty($article['reading_time']) || (int)$article['reading_time'] === 0)) {
            $article['reading_time'] = self::calculateReadingTime($article['content'] ?? '');
        }
        return $article;
    }

    /**
     * Get article by slug (public)
     */
    public static function getBySlug($slug) {
        $query = "SELECT n.*,
                         nc.name as category_name,
                         nc.slug as category_slug,
                         nc.color as category_color,
                         nc.icon as category_icon,
                         COALESCE(NULLIF(n.author, ''), NULLIF(u.name, ''), 'Communications Team') as author_name,
                         GROUP_CONCAT(nt.name SEPARATOR ',') as tags_list
                  FROM news n
                  LEFT JOIN news_categories nc ON n.category_id = nc.id
                  LEFT JOIN profiles u ON n.author_id = u.id
                  LEFT JOIN news_article_tags nat ON n.id = nat.article_id
                  LEFT JOIN news_tags nt ON nat.tag_id = nt.id
                  WHERE n.slug = ? AND n.status = 'published' AND n.visibility = 'public'
                  GROUP BY n.id
                  LIMIT 1";
        $article = Database::fetchOne($query, [$slug]);
        if ($article && (empty($article['reading_time']) || (int)$article['reading_time'] === 0)) {
            $article['reading_time'] = self::calculateReadingTime($article['content'] ?? '');
        }
        return $article;
    }

    /**
     * Get all articles for admin (with all statuses)
     */
    public static function getAllForAdmin($page = 1, $perPage = 20, $status = null, $search = '') {
        $offset = ($page - 1) * $perPage;
        $conditions = [];
        $params = [];

        if (!empty($status)) {
            $conditions[] = "n.status = ?";
            $params[] = $status;
        }

        if (!empty($search)) {
            $conditions[] = "(n.title LIKE ? OR n.excerpt LIKE ? OR n.author LIKE ? OR nc.name LIKE ?)";
            $searchTerm = "%$search%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        $where = !empty($conditions) ? ' WHERE ' . implode(' AND ', $conditions) : '';
        $query = "SELECT n.*,
                         nc.name as category_name,
                         nc.slug as category_slug,
                         COALESCE(u.name, n.author, 'Vision Jeunesse Nouvelle Staff') as author_name
                  FROM news n
                  LEFT JOIN news_categories nc ON n.category_id = nc.id
                  LEFT JOIN profiles u ON n.author_id = u.id
                  $where
                  ORDER BY n.created_at DESC
                  LIMIT " . (int)$perPage . " OFFSET " . (int)$offset;

        return Database::fetchAll($query, $params);
    }

    /**
     * Get total articles count for admin
     */
    public static function getTotalCount($status = null, $search = '') {
        $conditions = [];
        $params = [];

        if (!empty($status)) {
            $conditions[] = "n.status = ?";
            $params[] = $status;
        }

        if (!empty($search)) {
            $conditions[] = "(n.title LIKE ? OR n.excerpt LIKE ? OR n.author LIKE ? OR nc.name LIKE ?)";
            $searchTerm = "%$search%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        $where = !empty($conditions) ? ' WHERE ' . implode(' AND ', $conditions) : '';
        $query = "SELECT COUNT(*) as c FROM news n LEFT JOIN news_categories nc ON n.category_id = nc.id $where";
        return (int)(Database::fetchOne($query, $params)['c'] ?? 0);
    }

    /**
     * Get total published articles count with search/category support
     */
    public static function getPublishedCount($search = '', $category = null, $excludeId = null) {
        $conditions = ["n.status = 'published' AND n.visibility = 'public'"];
        $params = [];

        if (!empty($excludeId) && (int)$excludeId > 0) {
            $conditions[] = "n.id != ?";
            $params[] = (int)$excludeId;
        }

        if (!empty($search)) {
            $conditions[] = "(n.title LIKE ? OR n.content LIKE ? OR n.excerpt LIKE ? OR nc.name LIKE ?)";
            $searchTerm = "%$search%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        if (!empty($category)) {
            if (is_numeric($category)) {
                $conditions[] = "n.category_id = ?";
                $params[] = (int)$category;
            } else {
                $conditions[] = "nc.slug = ?";
                $params[] = trim((string)$category);
            }
        }

        $where = implode(' AND ', $conditions);
        $query = "SELECT COUNT(*) as c 
                  FROM news n 
                  LEFT JOIN news_categories nc ON n.category_id = nc.id
                  WHERE $where";
        return (int)(Database::fetchOne($query, $params)['c'] ?? 0);
    }

    /**
     * Get single lead/featured editorial story
     * Selection order: 
     * 1. Published + is_featured = 1 ordered by published_at DESC
     * 2. Fallback to latest published article
     */
    public static function getLeadStory($category = null) {
        $conditions = ["n.status = 'published' AND n.visibility = 'public'"];
        $params = [];

        if (!empty($category)) {
            if (is_numeric($category)) {
                $conditions[] = "n.category_id = ?";
                $params[] = (int)$category;
            } else {
                $conditions[] = "nc.slug = ?";
                $params[] = trim((string)$category);
            }
        }

        $where = implode(' AND ', $conditions);

        // 1. Try to find a featured story first
        $queryFeatured = "SELECT n.*,
                                 nc.name as category_name,
                                 nc.slug as category_slug,
                                 nc.color as category_color,
                                 nc.icon as category_icon,
                                 COALESCE(u.name, n.author, 'Vision Jeunesse Nouvelle Editorial Team') as author_name
                          FROM news n
                          LEFT JOIN news_categories nc ON n.category_id = nc.id
                          LEFT JOIN profiles u ON n.author_id = u.id
                          WHERE $where AND n.is_featured = 1
                          ORDER BY n.published_at DESC, n.created_at DESC
                          LIMIT 1";
        $lead = Database::fetchOne($queryFeatured, $params);

        // 2. Fallback to latest published story if no featured flag
        if (!$lead) {
            $queryLatest = "SELECT n.*,
                                   nc.name as category_name,
                                   nc.slug as category_slug,
                                   nc.color as category_color,
                                   nc.icon as category_icon,
                                   COALESCE(u.name, n.author, 'Vision Jeunesse Nouvelle Editorial Team') as author_name
                            FROM news n
                            LEFT JOIN news_categories nc ON n.category_id = nc.id
                            LEFT JOIN profiles u ON n.author_id = u.id
                            WHERE $where
                            ORDER BY n.published_at DESC, n.created_at DESC
                            LIMIT 1";
            $lead = Database::fetchOne($queryLatest, $params);
        }

        if ($lead && (empty($lead['reading_time']) || (int)$lead['reading_time'] === 0)) {
            $lead['reading_time'] = self::calculateReadingTime($lead['content'] ?? '');
        }

        return $lead;
    }

    /**
     * Get featured articles list
     */
    public static function getFeatured($limit = 3) {
        $query = "SELECT n.*,
                         nc.name as category_name,
                         nc.slug as category_slug,
                         nc.color as category_color,
                         nc.icon as category_icon,
                         COALESCE(u.name, n.author, 'Vision Jeunesse Nouvelle Editorial Team') as author_name
                  FROM news n
                  LEFT JOIN news_categories nc ON n.category_id = nc.id
                  LEFT JOIN profiles u ON n.author_id = u.id
                  WHERE n.status = 'published' AND n.visibility = 'public' AND n.is_featured = 1
                  ORDER BY n.published_at DESC, n.created_at DESC
                  LIMIT " . (int)$limit;
        $items = Database::fetchAll($query);
        foreach ($items as &$it) {
            if (empty($it['reading_time']) || (int)$it['reading_time'] === 0) {
                $it['reading_time'] = self::calculateReadingTime($it['content'] ?? '');
            }
        }
        return $items;
    }

    /**
     * Get articles for the Magazine Hero Slider (featured first, then recent published)
     */
    public static function getFeaturedSlider($limit = 5) {
        $query = "SELECT n.*,
                         nc.name as category_name,
                         nc.slug as category_slug,
                         nc.color as category_color,
                         nc.icon as category_icon,
                         COALESCE(u.name, n.author, 'Vision Jeunesse Nouvelle') as author_name
                  FROM news n
                  LEFT JOIN news_categories nc ON n.category_id = nc.id
                  LEFT JOIN profiles u ON n.author_id = u.id
                  WHERE n.status = 'published' AND n.visibility = 'public'
                  ORDER BY n.is_featured DESC, n.published_at DESC, n.created_at DESC
                  LIMIT " . (int)$limit;
        $items = Database::fetchAll($query);
        foreach ($items as &$it) {
            if (empty($it['reading_time']) || (int)$it['reading_time'] === 0) {
                $it['reading_time'] = self::calculateReadingTime($it['content'] ?? '');
            }
        }
        return $items;
    }

    /**
     * Get latest headlines for the Breaking News Ticker
     */
    public static function getLatestForTicker($limit = 8) {
        $query = "SELECT n.id, n.title, n.slug, n.published_at, nc.name as category_name, nc.color as category_color
                  FROM news n
                  LEFT JOIN news_categories nc ON n.category_id = nc.id
                  WHERE n.status = 'published' AND n.visibility = 'public'
                  ORDER BY n.published_at DESC, n.created_at DESC
                  LIMIT " . (int)$limit;
        return Database::fetchAll($query);
    }

    /**
     * Get trending / most viewed articles for magazine spotlight
     */
    public static function getTrending($limit = 5) {
        $query = "SELECT n.*,
                         nc.name as category_name,
                         nc.slug as category_slug,
                         nc.color as category_color,
                         nc.icon as category_icon,
                         COALESCE(u.name, n.author, 'VJN Editorial') as author_name
                  FROM news n
                  LEFT JOIN news_categories nc ON n.category_id = nc.id
                  LEFT JOIN profiles u ON n.author_id = u.id
                  WHERE n.status = 'published' AND n.visibility = 'public'
                  ORDER BY COALESCE(n.views, 0) DESC, n.published_at DESC
                  LIMIT " . (int)$limit;
        $items = Database::fetchAll($query);
        foreach ($items as &$it) {
            if (empty($it['reading_time']) || (int)$it['reading_time'] === 0) {
                $it['reading_time'] = self::calculateReadingTime($it['content'] ?? '');
            }
        }
        return $items;
    }

    /**
     * Get related articles with fallback
     */
    public static function getRelated($articleId, $limit = 3) {
        $article = self::getById($articleId);
        if (!$article) return [];

        $results = [];
        $params = [(int)$articleId];

        // First attempt: same category
        if (!empty($article['category_id'])) {
            $query = "SELECT n.*,
                             nc.name as category_name,
                             nc.slug as category_slug,
                             nc.color as category_color,
                             COALESCE(u.name, n.author, 'Vision Jeunesse Nouvelle Staff') as author_name
                      FROM news n
                      LEFT JOIN news_categories nc ON n.category_id = nc.id
                      LEFT JOIN profiles u ON n.author_id = u.id
                      WHERE n.id != ? AND n.category_id = ? AND n.status = 'published' AND n.visibility = 'public'
                      ORDER BY n.published_at DESC
                      LIMIT " . (int)$limit;
            $results = Database::fetchAll($query, [$articleId, (int)$article['category_id']]);
        }

        // Backfill with other latest articles if needed
        if (count($results) < $limit) {
            $needed = $limit - count($results);
            $excluded = array_merge([(int)$articleId], array_column($results, 'id'));
            $placeholders = implode(',', array_fill(0, count($excluded), '?'));
            
            $queryBackfill = "SELECT n.*,
                                     nc.name as category_name,
                                     nc.slug as category_slug,
                                     nc.color as category_color,
                                     COALESCE(u.name, n.author, 'Vision Jeunesse Nouvelle Staff') as author_name
                              FROM news n
                              LEFT JOIN news_categories nc ON n.category_id = nc.id
                              LEFT JOIN profiles u ON n.author_id = u.id
                              WHERE n.id NOT IN ($placeholders) AND n.status = 'published' AND n.visibility = 'public'
                              ORDER BY n.published_at DESC
                              LIMIT " . (int)$needed;
            $backfill = Database::fetchAll($queryBackfill, $excluded);
            $results = array_merge($results, $backfill);
        }

        foreach ($results as &$r) {
            if (empty($r['reading_time']) || (int)$r['reading_time'] === 0) {
                $r['reading_time'] = self::calculateReadingTime($r['content'] ?? '');
            }
        }

        return $results;
    }

    /**
     * Resolve category by ID or slug
     */
    public static function getCategoryBySlugOrId($val) {
        if (empty($val)) return null;
        if (is_numeric($val)) {
            return Database::fetchOne("SELECT * FROM news_categories WHERE id = ? LIMIT 1", [(int)$val]);
        }
        return Database::fetchOne("SELECT * FROM news_categories WHERE slug = ? LIMIT 1", [trim((string)$val)]);
    }

    /**
     * Get all categories with article counts
     */
    public static function getCategoriesWithCounts($activeOnly = true) {
        $where = $activeOnly ? "WHERE nc.is_active = 1" : "";
        $query = "SELECT nc.*,
                         (SELECT COUNT(*) 
                          FROM news n 
                          WHERE n.category_id = nc.id 
                            AND n.status = 'published' 
                            AND n.visibility = 'public') as articles_count,
                         (SELECT COUNT(*) 
                          FROM news n 
                          WHERE n.category_id = nc.id 
                            AND n.status = 'published' 
                            AND n.visibility = 'public') as article_count
                  FROM news_categories nc
                  $where
                  ORDER BY nc.display_order ASC, nc.name ASC";
        return Database::fetchAll($query);
    }

    /**
     * Check if slug already exists
     */
    public static function slugExists($slug, $excludeId = null) {
        $query = "SELECT id FROM news WHERE slug = ?";
        $params = [$slug];

        if ($excludeId) {
            $query .= " AND id != ?";
            $params[] = $excludeId;
        }

        return Database::fetchOne($query, $params) !== false;
    }

    /**
     * Get articles by category
     */
    public static function getByCategory($categoryId, $limit = 10, $excludeId = null) {
        $query = "SELECT n.* FROM news n
                  WHERE n.category_id = ? AND n.status = 'published' AND n.visibility = 'public'";
        $params = [(int)$categoryId];

        if ($excludeId) {
            $query .= " AND n.id != ?";
            $params[] = $excludeId;
        }

        $query .= " ORDER BY n.published_at DESC LIMIT " . (int)$limit;
        return Database::fetchAll($query, $params);
    }

    /**
     * Get tags for an article
     */
    public static function getArticleTags($articleId) {
        $query = "SELECT nt.id, nt.name, nt.slug, nt.color
                  FROM news_tags nt
                  JOIN news_article_tags nat ON nt.id = nat.tag_id
                  WHERE nat.article_id = ?
                  ORDER BY nt.name ASC";
        return Database::fetchAll($query, [$articleId]);
    }

    /**
     * Get all categories
     */
    public static function getCategories($activeOnly = true) {
        $query = "SELECT * FROM news_categories";
        if ($activeOnly) {
            $query .= " WHERE is_active = 1";
        }
        $query .= " ORDER BY display_order ASC, name ASC";
        return Database::fetchAll($query);
    }

    /**
     * Get all tags
     */
    public static function getTags() {
        $query = "SELECT id, name, slug, color FROM news_tags ORDER BY name ASC";
        return Database::fetchAll($query);
    }

    /**
     * Get or create tag
     */
    public static function getOrCreateTag($tagName) {
        $slug = self::createSlug($tagName);

        $existing = Database::fetchOne("SELECT id FROM news_tags WHERE slug = ?", [$slug]);
        if ($existing) {
            return $existing['id'];
        }

        return Database::insert('news_tags', [
            'name' => $tagName,
            'slug' => $slug,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    // =========================================================================
    // CREATE OPERATIONS
    // =========================================================================

    /**
     * Create new article
     */
    public static function create($data) {
        $defaults = [
            'status' => 'draft',
            'visibility' => 'public',
            'is_featured' => 0,
            'views' => 0,
            'word_count' => 0,
            'reading_time' => 0,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $data = array_merge($defaults, $data);

        // Validate required fields
        if (empty($data['title'])) {
            throw new Exception("Article title is required");
        }

        // Generate slug if not provided
        if (empty($data['slug'])) {
            $data['slug'] = self::createSlug($data['title']);
        }

        // Ensure unique slug
        if (self::slugExists($data['slug'])) {
            $data['slug'] .= '-' . time();
        }

        // Calculate reading time
        if (!empty($data['content'])) {
            $wordCount = str_word_count(strip_tags($data['content']));
            $data['word_count'] = $wordCount;
            $data['reading_time'] = max(1, ceil($wordCount / 200));
        }

        // Handle publication date
        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = date('Y-m-d H:i:s');
        }

        $id = Database::insert('news', $data);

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
     * Update article
     */
    public static function update($id, $data) {
        if (empty($id)) {
            throw new Exception("Article ID is required");
        }

        $data['updated_at'] = date('Y-m-d H:i:s');

        // Calculate reading time if content changed
        if (!empty($data['content'])) {
            $wordCount = str_word_count(strip_tags($data['content']));
            $data['word_count'] = $wordCount;
            $data['reading_time'] = max(1, ceil($wordCount / 200));
        }

        // Handle publication date
        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = date('Y-m-d H:i:s');
        }

        // Prevent duplicate slug
        if (!empty($data['slug'])) {
            if (self::slugExists($data['slug'], $id)) {
                throw new Exception("This URL slug is already in use by another article");
            }
        }

        // Create revision before updating
        self::createRevision($id);

        Database::update('news', $data, 'id = ?', [$id]);

        return Database::fetchOne("SELECT id FROM news WHERE id = ?", [$id]) !== false;
    }

    /**
     * Publish article
     */
    public static function publish($id, $scheduleFor = null) {
        if (empty($id)) {
            throw new Exception("Article ID is required");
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

        return Database::update('news', $data, 'id = ?', [$id]) > 0;
    }

    /**
     * Save as draft
     */
    public static function saveDraft($id) {
        if (empty($id)) {
            throw new Exception("Article ID is required");
        }

        return Database::update('news', [
            'status' => 'draft',
            'updated_at' => date('Y-m-d H:i:s')
        ], 'id = ?', [$id]) > 0;
    }

    /**
     * Toggle featured status
     */
    public static function toggleFeatured($id, $featured = true) {
        if (empty($id)) {
            throw new Exception("Article ID is required");
        }

        if ($featured) {
            Database::query("UPDATE news SET is_featured = 0 WHERE is_featured = 1");
        }

        return Database::update('news', [
            'is_featured' => $featured ? 1 : 0,
            'updated_at' => date('Y-m-d H:i:s')
        ], 'id = ?', [$id]) > 0;
    }

    /**
     * Update tags for article
     */
    public static function updateTags($articleId, $tagIds = []) {
        if (empty($articleId)) {
            throw new Exception("Article ID is required");
        }

        // Remove existing tags
        Database::delete('news_article_tags', 'article_id = ?', [$articleId]);

        // Add new tags
        if (!empty($tagIds)) {
            self::attachTags($articleId, $tagIds);
        }

        return true;
    }

    /**
     * Increment view count
     */
    public static function incrementViews($id) {
        $query = "UPDATE news SET views = views + 1 WHERE id = ?";
        return Database::query($query, [$id]);
    }

    // =========================================================================
    // DELETE OPERATIONS
    // =========================================================================

    /**
     * Delete article
     */
    public static function delete($id) {
        if (empty($id)) {
            throw new Exception("Article ID is required");
        }

        // Delete associated tags
        Database::delete('news_article_tags', 'article_id = ?', [$id]);

        // Delete revisions
        Database::delete('news_revisions', 'article_id = ?', [$id]);

        // Delete article
        return Database::delete('news', 'id = ?', [$id]) > 0;
    }

    /**
     * Archive article
     */
    public static function archive($id) {
        if (empty($id)) {
            throw new Exception("Article ID is required");
        }

        return Database::update('news', [
            'status' => 'archived',
            'updated_at' => date('Y-m-d H:i:s')
        ], 'id = ?', [$id]) > 0;
    }

    // =========================================================================
    // REVISION/VERSION CONTROL
    // =========================================================================

    /**
     * Create article revision
     */
    public static function createRevision($articleId) {
        $article = self::getById($articleId);
        if (!$article) return false;

        return Database::insert('news_revisions', [
            'article_id' => $articleId,
            'title' => $article['title'],
            'content' => $article['content'],
            'excerpt' => $article['excerpt'],
            'status' => $article['status'],
            'created_by' => $_SESSION['user_id'] ?? null,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Get article revisions
     */
    public static function getRevisions($articleId, $limit = 10) {
        $query = "SELECT nr.*, u.name as created_by_name
                  FROM news_revisions nr
                  LEFT JOIN profiles u ON nr.created_by = u.id
                  WHERE nr.article_id = ?
                  ORDER BY nr.created_at DESC
                  LIMIT " . (int)$limit;
        return Database::fetchAll($query, [$articleId]);
    }

    /**
     * Restore from revision
     */
    public static function restoreRevision($revisionId) {
        $revision = Database::fetchOne("SELECT * FROM news_revisions WHERE id = ?", [$revisionId]);
        if (!$revision) {
            throw new Exception("Revision not found");
        }

        return self::update($revision['article_id'], [
            'title' => $revision['title'],
            'content' => $revision['content'],
            'excerpt' => $revision['excerpt'],
            'status' => $revision['status']
        ]);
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
     * Attach tags to article
     */
    private static function attachTags($articleId, $tagIds) {
        foreach ($tagIds as $tagId) {
            Database::insert('news_article_tags', [
                'article_id' => $articleId,
                'tag_id' => (int)$tagId,
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }
        return true;
    }

    /**
     * Get article stats
     */
    public static function getStats() {
        return [
            'total' => self::getTotalCount(),
            'published' => self::getTotalCount('published'),
            'draft' => self::getTotalCount('draft'),
            'scheduled' => self::getTotalCount('scheduled'),
            'archived' => self::getTotalCount('archived'),
            'total_views' => (int)(Database::fetchOne("SELECT COALESCE(SUM(views), 0) as s FROM news WHERE status = 'published'")['s'] ?? 0)
        ];
    }
}
