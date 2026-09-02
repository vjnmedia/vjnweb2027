<?php
/**
 * X (Twitter) Staging Post Repository & Draft Article Generator
 *
 * Handles database operations for discovered X posts, intelligent category/program matching,
 * duplicate detection, and non-hallucinating factual article draft generation.
 */

declare(strict_types=1);

if (!defined('APP_ROOT')) die('Configuration not loaded.');

class XPostRepository {

    /**
     * Get paginated staging posts with status filtering and search
     */
    public static function getAll(int $page = 1, int $perPage = 15, ?string $status = null, string $search = ''): array {
        $offset = ($page - 1) * $perPage;
        $conditions = [];
        $params = [];

        if (!empty($status) && $status !== 'all') {
            $conditions[] = "x.status = ?";
            $params[] = $status;
        }

        if (!empty($search)) {
            $conditions[] = "(x.post_text LIKE ? OR x.external_post_id LIKE ? OR x.account_handle LIKE ?)";
            $searchTerm = "%$search%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        $where = !empty($conditions) ? 'WHERE ' . implode(' AND ', $conditions) : '';
        $query = "SELECT x.*,
                         n.title as generated_article_title,
                         n.slug as generated_article_slug,
                         n.status as generated_article_status,
                         nc.name as category_name,
                         nc.color as category_color
                  FROM x_social_posts x
                  LEFT JOIN news n ON x.article_id = n.id
                  LEFT JOIN news_categories nc ON x.suggested_category_id = nc.id
                  $where
                  ORDER BY x.published_at DESC, x.created_at DESC
                  LIMIT " . (int)$perPage . " OFFSET " . (int)$offset;

        return Database::fetchAll($query, $params);
    }

    /**
     * Get total count for pagination
     */
    public static function getTotalCount(?string $status = null, string $search = ''): int {
        $conditions = [];
        $params = [];

        if (!empty($status) && $status !== 'all') {
            $conditions[] = "status = ?";
            $params[] = $status;
        }

        if (!empty($search)) {
            $conditions[] = "(post_text LIKE ? OR external_post_id LIKE ? OR account_handle LIKE ?)";
            $searchTerm = "%$search%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        $where = !empty($conditions) ? 'WHERE ' . implode(' AND ', $conditions) : '';
        $query = "SELECT COUNT(*) as c FROM x_social_posts $where";
        return (int)(Database::fetchOne($query, $params)['c'] ?? 0);
    }

    /**
     * Get discovery metrics summary for dashboard badges
     */
    public static function getMetrics(): array {
        $query = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'new' THEN 1 ELSE 0 END) as count_new,
                    SUM(CASE WHEN status = 'reviewed' THEN 1 ELSE 0 END) as count_reviewed,
                    SUM(CASE WHEN status = 'draft_created' THEN 1 ELSE 0 END) as count_draft_created,
                    SUM(CASE WHEN status = 'ignored' THEN 1 ELSE 0 END) as count_ignored,
                    SUM(CASE WHEN status = 'imported' THEN 1 ELSE 0 END) as count_imported
                  FROM x_social_posts";
        $row = Database::fetchOne($query) ?: [];

        // Count how many articles generated from X are actually published now
        $pubRow = Database::fetchOne("
            SELECT COUNT(*) as c 
            FROM news 
            WHERE source_type = 'x' AND status = 'published'
        ");

        return [
            'total' => (int)($row['total'] ?? 0),
            'new' => (int)($row['count_new'] ?? 0),
            'reviewed' => (int)($row['count_reviewed'] ?? 0),
            'draft_created' => (int)($row['count_draft_created'] ?? 0),
            'ignored' => (int)($row['count_ignored'] ?? 0),
            'imported' => (int)($row['count_imported'] ?? 0),
            'published' => (int)($pubRow['c'] ?? 0)
        ];
    }

    /**
     * Get single post by ID
     */
    public static function getById(int $id): ?array {
        $query = "SELECT x.*,
                         n.title as generated_article_title,
                         n.slug as generated_article_slug,
                         n.status as generated_article_status
                  FROM x_social_posts x
                  LEFT JOIN news n ON x.article_id = n.id
                  WHERE x.id = ? LIMIT 1";
        return Database::fetchOne($query, [$id]) ?: null;
    }

    /**
     * Update post status (new, reviewed, draft_created, ignored, imported)
     */
    public static function updateStatus(int $id, string $status): bool {
        if (!in_array($status, ['new', 'reviewed', 'draft_created', 'ignored', 'imported'], true)) {
            return false;
        }

        return Database::query(
            "UPDATE x_social_posts SET status = ?, updated_at = NOW() WHERE id = ?",
            [$status, $id]
        ) !== false;
    }

    /**
     * Intelligent category and program analyzer based on keyword heuristics
     */
    public static function analyzePostTextForCategory(string $text): array {
        $clean = mb_strtolower($text);
        
        // Match patterns for VJN pillars
        $categoryPatterns = [
            // Education & TVET (slug: education, id: 6)
            6 => ['educ', 'training', 'formation', 'school', 'scholarship', 'tvet', 'vtc', 'apprentice', 'student', 'certif', 'graduate', 'diploma', 'learn', 'atelier'],
            // Peace Building (slug: peace, id: 10)
            10 => ['peace', 'paix', 'dialogue', 'reconcil', 'cohesion', 'conflict', 'mediation', 'solidar', 'harmonie', 'tolerance', 'unity'],
            // Sports (slug: sports, id: 7)
            7 => ['sport', 'football', 'soccer', 'match', 'cup', 'tournament', 'karate', 'volleyball', 'basketball', 'athlet', 'championship', 'trophy'],
            // Culture & Arts (slug: culture, id: 8)
            8 => ['culture', 'art', 'dance', 'troupe', 'festival', 'theater', 'music', 'heritage', 'spectacle', 'drum'],
            // Economic Empowerment (slug: economic, id: 9)
            9 => ['economic', 'cooperative', 'agri', 'farm', 'business', 'entrepreneur', 'grant', 'finance', 'micro-credit', 'market', 'saving', 'livelihood'],
            // Health (slug: health, id: 11)
            11 => ['health', 'sante', 'wellness', 'hygiene', 'mental', 'clinic', 'reproductive', 'adolescent'],
            // Youth (slug: youth, id: 5)
            5 => ['youth', 'jeune', 'jeunesse', 'leadership', 'mentorship', 'forum', 'champion'],
            // Success Stories (slug: success-stories, id: 3)
            3 => ['story', 'success', 'impact', 'testimony', 'journey', 'transformation', 'milestone', 'result'],
            // Announcements (slug: announcements, id: 4)
            4 => ['announce', 'communique', 'call for', 'apply now', 'deadline', 'invitation', 'notice']
        ];

        $matchedCategoryId = null;
        $matchedCategoryName = null;
        $highestScore = 0;

        foreach ($categoryPatterns as $catId => $keywords) {
            $score = 0;
            foreach ($keywords as $kw) {
                if (mb_strpos($clean, $kw) !== false) {
                    $score++;
                }
            }
            if ($score > $highestScore) {
                $highestScore = $score;
                $matchedCategoryId = $catId;
            }
        }

        if ($matchedCategoryId) {
            $catRow = Database::fetchOne("SELECT name FROM news_categories WHERE id = ? LIMIT 1", [$matchedCategoryId]);
            $matchedCategoryName = $catRow['name'] ?? null;
        } else {
            // Default to Updates / General News
            $defaultCat = Database::fetchOne("SELECT id, name FROM news_categories WHERE slug = 'updates' OR slug = 'youth' LIMIT 1");
            $matchedCategoryId = $defaultCat['id'] ?? 1;
            $matchedCategoryName = $defaultCat['name'] ?? 'Updates';
        }

        // Program mapping
        $programId = null;
        if ($matchedCategoryId == 6) $programId = 2; // Education
        elseif ($matchedCategoryId == 10) $programId = 3; // Peace
        elseif ($matchedCategoryId == 7 || $matchedCategoryId == 8) $programId = 1; // Sports & Culture
        elseif ($matchedCategoryId == 9) $programId = 4; // Economic
        elseif ($matchedCategoryId == 11) $programId = 5; // Health

        return [
            'category_id' => $matchedCategoryId,
            'category_name' => $matchedCategoryName,
            'program_id' => $programId
        ];
    }

    /**
     * Transform an X post into a factual, professional VJN news article draft
     *
     * Strict rules:
     * - Preserves all factual content from the X post
     * - NEVER invents quotes, names, dates, numbers, or achievements not in the post
     * - Generates clean title, excerpt, and structured editorial HTML
     * - Stored as 'draft' with source attribution
     */
    public static function createDraftArticleFromPost(int $xPostId, ?string $userId = null, array $options = []): array {
        $post = self::getById($xPostId);
        if (!$post) {
            return ['success' => false, 'message' => 'X post record not found.'];
        }

        // Duplicate Check 1: In staging post
        if ($post['status'] === 'draft_created' && !empty($post['article_id'])) {
            $existingArticle = Database::fetchOne("SELECT id, title, slug FROM news WHERE id = ? LIMIT 1", [$post['article_id']]);
            if ($existingArticle) {
                return [
                    'success' => false,
                    'status' => 'already_exists',
                    'article_id' => $existingArticle['id'],
                    'message' => "A draft article already exists for this X post: \"{$existingArticle['title']}\""
                ];
            }
        }

        // Duplicate Check 2: In news table by source_post_id
        $existingNews = Database::fetchOne(
            "SELECT id, title, slug FROM news WHERE source_type = 'x' AND source_post_id = ? LIMIT 1",
            [$post['external_post_id']]
        );
        if ($existingNews) {
            // Update link
            Database::query("UPDATE x_social_posts SET status = 'draft_created', article_id = ? WHERE id = ?", [$existingNews['id'], $post['id']]);
            return [
                'success' => false,
                'status' => 'already_exists',
                'article_id' => $existingNews['id'],
                'message' => "A news article is already linked to this X post ID: \"{$existingNews['title']}\""
            ];
        }

        $rawText = trim($post['post_text']);

        // 1. Generate Editorial Headline
        $title = self::generateHeadlineFromText($rawText, $options['title_override'] ?? null);

        // 2. Generate Unique Slug
        $baseSlug = self::generateSlug($title);
        $slug = $baseSlug;
        $slugCounter = 1;
        while (NewsRepository::slugExists($slug)) {
            $slug = $baseSlug . '-' . $slugCounter++;
        }

        // 3. Generate Excerpt
        $excerpt = self::generateExcerptFromText($rawText);

        // 4. Generate Structured Factual Body Content
        $content = self::generateStructuredContent($rawText, $post);

        // 5. Category and Program Resolution
        $categoryId = !empty($options['category_id']) ? (int)$options['category_id'] : ($post['suggested_category_id'] ?: 1);
        $programId = !empty($options['program_id']) ? (int)$options['program_id'] : ($post['suggested_program_id'] ?: null);

        // 6. Featured Image handling
        $featuredImage = null;
        if (!empty($post['media_data'])) {
            $mediaList = json_decode($post['media_data'], true);
            if (!empty($mediaList[0]['url'])) {
                // If allowed, use media URL or keep null for manual image assignment
                $featuredImage = $mediaList[0]['url'];
            }
        }

        // Calculate reading time & word count
        $wordCount = str_word_count(strip_tags($content));
        $readingTime = max(1, (int)ceil($wordCount / 200));

        // SEO Metadata
        $seoTitle = substr($title . ' | Vision Jeunesse Nouvelle', 0, 70);
        $seoDesc = substr($excerpt, 0, 160);

        // 7. Insert Draft Article into `news` table
        $articleData = [
            'title' => $title,
            'slug' => $slug,
            'excerpt' => $excerpt,
            'content' => $content,
            'category_id' => $categoryId,
            'program_id' => $programId,
            'author' => 'Vision Jeunesse Nouvelle Communications',
            'author_id' => $userId ?: (function_exists('currentUserId') ? currentUserId() : null),
            'featured_image' => $featuredImage,
            'image_alt' => $title,
            'status' => 'draft', // CRITICAL: Always draft, never published automatically
            'visibility' => 'public',
            'is_featured' => 0,
            'reading_time' => $readingTime,
            'word_count' => $wordCount,
            'seo_title' => $seoTitle,
            'seo_description' => $seoDesc,
            'og_title' => $title,
            'og_description' => $seoDesc,
            'og_image' => $featuredImage,
            'source_type' => 'x',
            'source_url' => $post['post_url'],
            'source_post_id' => $post['external_post_id'],
            'x_post_text' => $rawText,
            'ai_assisted' => 1,
            'created_by' => $userId ?: (function_exists('currentUserId') ? currentUserId() : null),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $newArticleId = Database::insert('news', $articleData);

        // 8. Update x_social_posts status & link
        Database::query("
            UPDATE x_social_posts 
            SET status = 'draft_created', 
                article_id = ?, 
                updated_at = NOW() 
            WHERE id = ?
        ", [$newArticleId, $xPostId]);

        // 9. Audit Logging
        if (function_exists('logActivity')) {
            logActivity('create', 'news', "Created news draft #{$newArticleId} from X post #{$post['external_post_id']}");
        }

        return [
            'success' => true,
            'article_id' => $newArticleId,
            'slug' => $slug,
            'title' => $title,
            'message' => "News draft created successfully. Review and finalize in the editor before publishing."
        ];
    }

    /**
     * Generate clean editorial headline from post text
     */
    private static function generateHeadlineFromText(string $text, ?string $override = null): string {
        if (!empty($override)) {
            return trim($override);
        }

        // Clean out raw URLs and hashtags for headline formulation
        $clean = preg_replace('~https?://[^\s]+~i', '', $text);
        $clean = preg_replace('~#([a-zA-Z0-9_]+)~', '$1', $clean);
        $clean = preg_replace('~@([a-zA-Z0-9_]+)~', '$1', $clean);
        $clean = trim(preg_replace('/\s+/', ' ', $clean));

        // Take first sentence or up to 80 chars
        $sentences = preg_split('/(?<=[.?!])\s+/', $clean, -1, PREG_SPLIT_NO_EMPTY);
        $firstSentence = $sentences[0] ?? $clean;

        if (mb_strlen($firstSentence) > 90) {
            $firstSentence = mb_substr($firstSentence, 0, 85) . '...';
        }

        return rtrim($firstSentence, '. ');
    }

    /**
     * Generate concise excerpt
     */
    private static function generateExcerptFromText(string $text): string {
        $clean = preg_replace('~https?://[^\s]+~i', '', $text);
        $clean = preg_replace('~#([a-zA-Z0-9_]+)~', '$1', $clean);
        $clean = trim(preg_replace('/\s+/', ' ', $clean));

        if (mb_strlen($clean) > 220) {
            return mb_substr($clean, 0, 215) . '...';
        }
        return $clean;
    }

    /**
     * Generate structured HTML content strictly preserving facts without fabrication
     */
    private static function generateStructuredContent(string $rawText, array $post): string {
        $cleanText = htmlspecialchars($rawText, ENT_QUOTES, 'UTF-8');
        
        // Format URLs in source text as links
        $linkedSourceText = preg_replace(
            '~(https?://[^\s]+)~',
            '<a href="$1" target="_blank" rel="noopener noreferrer">$1</a>',
            $cleanText
        );

        $html = '<div class="alert alert-info border-0 rounded-3 p-3 mb-4 d-flex align-items-center gap-2 small">';
        $html .= '<i class="bi bi-info-circle-fill fs-5 flex-shrink-0 text-primary"></i>';
        $html .= '<div><strong>Source Notice:</strong> This article draft was compiled from an official dispatch published on Vision Jeunesse Nouvelle’s X account on ' . (!empty($post['published_at']) ? date('F j, Y', strtotime($post['published_at'])) : 'recent date') . '. Please review and expand with full field context before publishing.</div>';
        $html .= '</div>';

        $html .= '<p class="lead mb-4">' . $cleanText . '</p>';

        $html .= '<h2 class="h4 fw-bold mt-4 mb-3">Community Context & Initiative Details</h2>';
        $html .= '<p>As part of Vision Jeunesse Nouvelle’s ongoing commitment to youth empowerment and community development in Rwanda, this activity highlights our collaborative efforts with local partners, youth leaders, and program beneficiaries.</p>';

        $html .= '<h2 class="h4 fw-bold mt-4 mb-3">Original Dispatch & Source Verification</h2>';
        $html .= '<blockquote class="blockquote border-start border-4 border-primary ps-3 my-3 text-muted fst-italic">';
        $html .= '<p class="mb-1">"' . $cleanText . '"</p>';
        $html .= '<footer class="blockquote-footer mt-1">Published by <cite title="Vision Jeunesse Nouvelle">Vision Jeunesse Nouvelle (@' . htmlspecialchars($post['account_handle']) . ')</cite> on <a href="' . htmlspecialchars($post['post_url']) . '" target="_blank" rel="noopener noreferrer">X (Twitter)</a></footer>';
        $html .= '</blockquote>';

        $html .= '<p class="text-muted small mt-4"><em>To learn more about our strategic pillars or to support upcoming youth initiatives, explore our programs or contact the Vision Jeunesse Nouvelle communications team.</em></p>';

        return $html;
    }

    /**
     * Helper to generate clean slug
     */
    private static function generateSlug(string $text): string {
        $text = iconv('UTF-8', 'ASCII//TRANSLIT', $text);
        $text = preg_replace('/[^a-zA-Z0-9\s-]/', '', $text);
        $text = strtolower(trim($text));
        $text = preg_replace('/[\s-]+/', '-', $text);
        return substr($text, 0, 80);
    }
}
