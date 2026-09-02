<?php
/**
 * Official X (Twitter) Content Discovery Service
 *
 * Secure, authorized X API v2 integration and manual fallback handler for Vision Jeunesse Nouvelle.
 * 
 * Rules:
 * - Uses official API endpoints only; strictly no scraping, no browser automation, no session hijacking.
 * - Extracts credentials securely from environment (X_BEARER_TOKEN) or settings; never leaks tokens.
 * - Enforces rate limiting, cooldown protection, and sync audit logging.
 * - Supports manual URL import fallback when API is unconfigured.
 */

declare(strict_types=1);

if (!defined('APP_ROOT')) die('Configuration not loaded.');

class XDiscoveryService {

    /**
     * Get the configured official VJN X profile URL
     */
    public static function getProfileUrl(): string {
        $url = (string)getSetting('social_x_url', 'https://x.com/visionjeunesse2');
        if (empty($url)) {
            // Fallback to social_links table
            $row = Database::fetchOne("SELECT url FROM social_links WHERE platform IN ('Twitter', 'X') AND is_active = 1 LIMIT 1");
            if (!empty($row['url'])) {
                $url = (string)$row['url'];
            }
        }
        return $url ?: 'https://x.com/visionjeunesse2';
    }

    /**
     * Get the official VJN X username handle (without @)
     */
    public static function getAccountHandle(): string {
        $handle = (string)getSetting('social_x_handle', '');
        if (!empty($handle)) {
            return ltrim($handle, '@');
        }

        $url = self::getProfileUrl();
        // Parse from URL e.g. https://x.com/visionjeunesse2 -> visionjeunesse2
        if (preg_match('~(?:x\.com|twitter\.com)/([a-zA-Z0-9_]{1,50})~i', $url, $matches)) {
            return $matches[1];
        }

        return 'visionjeunesse2';
    }

    /**
     * Securely get the X API Bearer Token
     */
    public static function getBearerToken(): ?string {
        // Priority 1: Environment variable
        $envToken = $_ENV['X_BEARER_TOKEN'] ?? getenv('X_BEARER_TOKEN') ?: null;
        if (!empty($envToken)) {
            return trim((string)$envToken);
        }

        // Priority 2: Stored setting
        $settingToken = getSetting('x_bearer_token', '');
        if (!empty($settingToken)) {
            return trim((string)$settingToken);
        }

        return null;
    }

    /**
     * Check if official X API integration is configured
     */
    public static function isConfigured(): bool {
        $token = self::getBearerToken();
        return !empty($token) && strlen($token) > 20;
    }

    /**
     * Check rate limiting cooldown (Minimum 60 seconds between API checks)
     */
    public static function getRateLimitCooldownRemaining(): int {
        $lastLog = Database::fetchOne("
            SELECT created_at 
            FROM x_sync_logs 
            WHERE sync_type = 'api_check' 
            ORDER BY created_at DESC 
            LIMIT 1
        ");

        if (!$lastLog) return 0;

        $lastTime = strtotime($lastLog['created_at']);
        $cooldown = (int)getSetting('x_sync_interval', 60);
        $diff = time() - $lastTime;

        return max(0, $cooldown - $diff);
    }

    /**
     * Fetch recent public posts from the official VJN X account via official X API v2
     *
     * @param int $count Number of posts to fetch (10, 20, 50)
     * @param string|null $userId Executing user ID for audit log
     * @return array Result array with success, count, new_count, message
     */
    public static function fetchRecentPosts(int $count = 20, ?string $userId = null): array {
        $count = in_array($count, [10, 20, 50], true) ? $count : 20;
        $handle = self::getAccountHandle();

        if (!self::isConfigured()) {
            self::logSync($handle, 'api_check', 'unconfigured', 0, 0, 'X API credentials are not configured.', $userId);
            return [
                'success' => false,
                'status' => 'unconfigured',
                'message' => 'X API is not configured. Please provide an authorized X Bearer Token in Settings or .env.',
                'new_posts' => 0,
                'posts_fetched' => 0
            ];
        }

        // Rate limit check
        $cooldownRemaining = self::getRateLimitCooldownRemaining();
        if ($cooldownRemaining > 0) {
            self::logSync($handle, 'api_check', 'rate_limited', 0, 0, "Rate limit cooldown active ($cooldownRemaining s).", $userId);
            return [
                'success' => false,
                'status' => 'rate_limited',
                'message' => "Rate limit protection active. Please wait $cooldownRemaining seconds before checking X again.",
                'cooldown' => $cooldownRemaining,
                'new_posts' => 0,
                'posts_fetched' => 0
            ];
        }

        $token = self::getBearerToken();

        // 1. Get X User ID by Username
        $userLookupUrl = "https://api.twitter.com/2/users/by/username/" . urlencode($handle);
        $userResponse = self::executeHttpRequest($userLookupUrl, $token);

        if (!$userResponse['success']) {
            $errMsg = $userResponse['error'] ?? 'Failed to look up X account ID';
            self::logSync($handle, 'api_check', 'failed', 0, 0, $errMsg, $userId);
            return [
                'success' => false,
                'status' => 'failed',
                'message' => "Unable to communicate with X API: " . htmlspecialchars($errMsg),
                'new_posts' => 0,
                'posts_fetched' => 0
            ];
        }

        $userData = json_decode($userResponse['body'], true);
        $xUserId = $userData['data']['id'] ?? null;
        $authorName = $userData['data']['name'] ?? 'Vision Jeunesse Nouvelle';

        if (!$xUserId) {
            $apiError = $userData['errors'][0]['message'] ?? 'Official VJN account not found on X.';
            self::logSync($handle, 'api_check', 'failed', 0, 0, $apiError, $userId);
            return [
                'success' => false,
                'status' => 'failed',
                'message' => "X Account Lookup Failed: " . htmlspecialchars($apiError),
                'new_posts' => 0,
                'posts_fetched' => 0
            ];
        }

        // 2. Fetch User Tweets
        $tweetsUrl = "https://api.twitter.com/2/users/{$xUserId}/tweets?" . http_build_query([
            'max_results' => $count,
            'tweet.fields' => 'created_at,public_metrics,entities,attachments,context_annotations',
            'expansions' => 'attachments.media_keys',
            'media.fields' => 'url,preview_image_url,type,width,height,alt_text'
        ]);

        $tweetsResponse = self::executeHttpRequest($tweetsUrl, $token);

        if (!$tweetsResponse['success']) {
            $errMsg = $tweetsResponse['error'] ?? 'Failed to retrieve tweets from X API';
            self::logSync($handle, 'api_check', 'failed', 0, 0, $errMsg, $userId);
            return [
                'success' => false,
                'status' => 'failed',
                'message' => "Unable to fetch tweets from X API: " . htmlspecialchars($errMsg),
                'new_posts' => 0,
                'posts_fetched' => 0
            ];
        }

        $tweetsData = json_decode($tweetsResponse['body'], true);
        $tweets = $tweetsData['data'] ?? [];
        $mediaIncludes = [];
        if (!empty($tweetsData['includes']['media'])) {
            foreach ($tweetsData['includes']['media'] as $mediaItem) {
                $mediaIncludes[$mediaItem['media_key']] = $mediaItem;
            }
        }

        $postsFetched = count($tweets);
        $newPostsCount = 0;

        // 3. Process and stage posts in x_social_posts
        foreach ($tweets as $tweet) {
            $postId = (string)$tweet['id'];
            $postText = trim($tweet['text'] ?? '');
            $publishedAt = !empty($tweet['created_at']) ? date('Y-m-d H:i:s', strtotime($tweet['created_at'])) : date('Y-m-d H:i:s');
            $postUrl = "https://x.com/{$handle}/status/{$postId}";

            // Extract media previews
            $mediaList = [];
            if (!empty($tweet['attachments']['media_keys'])) {
                foreach ($tweet['attachments']['media_keys'] as $key) {
                    if (isset($mediaIncludes[$key])) {
                        $m = $mediaIncludes[$key];
                        $mediaList[] = [
                            'type' => $m['type'] ?? 'photo',
                            'url' => $m['url'] ?? $m['preview_image_url'] ?? '',
                            'alt_text' => $m['alt_text'] ?? ''
                        ];
                    }
                }
            }

            // Metrics
            $metrics = $tweet['public_metrics'] ?? [];

            // Intelligent Suggestion
            $suggestion = XPostRepository::analyzePostTextForCategory($postText);

            // Insert or ignore
            $existing = Database::fetchOne(
                "SELECT id, status FROM x_social_posts WHERE platform = 'x' AND external_post_id = ? LIMIT 1",
                [$postId]
            );

            if (!$existing) {
                Database::insert('x_social_posts', [
                    'platform' => 'x',
                    'account_handle' => $handle,
                    'external_post_id' => $postId,
                    'post_url' => $postUrl,
                    'post_text' => $postText,
                    'published_at' => $publishedAt,
                    'author_name' => $authorName,
                    'author_username' => $handle,
                    'media_data' => !empty($mediaList) ? json_encode($mediaList) : null,
                    'metrics_data' => !empty($metrics) ? json_encode($metrics) : null,
                    'status' => 'new',
                    'suggested_category_id' => $suggestion['category_id'] ?? null,
                    'suggested_category_name' => $suggestion['category_name'] ?? null,
                    'suggested_program_id' => $suggestion['program_id'] ?? null,
                    'is_manual_import' => 0,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
                $newPostsCount++;
            } else {
                // Update metrics and last_seen
                Database::query("
                    UPDATE x_social_posts 
                    SET metrics_data = ?, last_seen_at = NOW() 
                    WHERE id = ?
                ", [json_encode($metrics), $existing['id']]);
            }
        }

        $statusStr = $newPostsCount > 0 ? 'success' : 'no_change';
        self::logSync($handle, 'api_check', $statusStr, $postsFetched, $newPostsCount, null, $userId);

        return [
            'success' => true,
            'status' => $statusStr,
            'posts_fetched' => $postsFetched,
            'new_posts' => $newPostsCount,
            'message' => "Checked X account @{$handle}. Fetched {$postsFetched} updates ({$newPostsCount} new posts discovered)."
        ];
    }

    /**
     * Manual X Post Import Fallback (when API is unconfigured or for a specific post URL)
     *
     * @param string $postUrl Direct X post URL
     * @param string $manualText Optional pasted text content
     * @param string|null $userId Current admin user ID
     * @return array
     */
    public static function importFromUrl(string $postUrl, string $manualText = '', ?string $userId = null): array {
        $postUrl = trim($postUrl);
        $manualText = trim($manualText);

        if (empty($postUrl)) {
            return ['success' => false, 'message' => 'Please enter a valid X post URL.'];
        }

        // Validate and extract status ID from URL
        // Patterns: https://x.com/username/status/123456789 or https://twitter.com/username/status/123456789
        if (!preg_match('~(?:x\.com|twitter\.com)/([a-zA-Z0-9_]+)/status/([0-9]+)~i', $postUrl, $matches)) {
            return [
                'success' => false,
                'message' => 'Invalid X Post URL format. Expected: https://x.com/username/status/123456789'
            ];
        }

        $handle = $matches[1];
        $externalPostId = $matches[2];
        $canonicalUrl = "https://x.com/{$handle}/status/{$externalPostId}";

        // Duplicate Check in x_social_posts
        $existing = Database::fetchOne(
            "SELECT id, status, article_id FROM x_social_posts WHERE platform = 'x' AND external_post_id = ? LIMIT 1",
            [$externalPostId]
        );

        if ($existing) {
            $msg = 'This X post has already been imported.';
            if ($existing['status'] === 'draft_created' && !empty($existing['article_id'])) {
                $msg .= ' A news draft has already been created for it.';
            }
            return [
                'success' => false,
                'status' => 'already_exists',
                'post_id' => $existing['id'],
                'article_id' => $existing['article_id'],
                'message' => $msg
            ];
        }

        // Duplicate Check in news table directly
        $existingNews = Database::fetchOne(
            "SELECT id, title, slug FROM news WHERE source_type = 'x' AND source_post_id = ? LIMIT 1",
            [$externalPostId]
        );

        if ($existingNews) {
            return [
                'success' => false,
                'status' => 'already_in_news',
                'article_id' => $existingNews['id'],
                'message' => "An article already exists for this post: \"{$existingNews['title']}\""
            ];
        }

        if (empty($manualText)) {
            return [
                'success' => false,
                'requires_text' => true,
                'handle' => $handle,
                'external_post_id' => $externalPostId,
                'message' => 'Please paste the factual text of the X post to complete manual import.'
            ];
        }

        // Analyze suggestions
        $suggestion = XPostRepository::analyzePostTextForCategory($manualText);

        // Insert into x_social_posts
        $newId = Database::insert('x_social_posts', [
            'platform' => 'x',
            'account_handle' => $handle,
            'external_post_id' => $externalPostId,
            'post_url' => $canonicalUrl,
            'post_text' => $manualText,
            'published_at' => date('Y-m-d H:i:s'),
            'author_name' => 'Vision Jeunesse Nouvelle',
            'author_username' => $handle,
            'media_data' => null,
            'metrics_data' => null,
            'status' => 'new',
            'suggested_category_id' => $suggestion['category_id'] ?? null,
            'suggested_category_name' => $suggestion['category_name'] ?? null,
            'suggested_program_id' => $suggestion['program_id'] ?? null,
            'is_manual_import' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        self::logSync($handle, 'manual_import', 'success', 1, 1, null, $userId);
        if (function_exists('logActivity')) {
            logActivity('import', 'x_social_posts', "Manually imported X post #{$externalPostId} (@{$handle})");
        }

        return [
            'success' => true,
            'post_id' => $newId,
            'handle' => $handle,
            'external_post_id' => $externalPostId,
            'message' => "Successfully imported X post #{$externalPostId} into discovery feed."
        ];
    }

    /**
     * Log synchronization event for audit and rate-limit tracking
     */
    public static function logSync(
        string $handle, 
        string $syncType, 
        string $status, 
        int $fetched = 0, 
        int $newPosts = 0, 
        ?string $error = null, 
        ?string $userId = null
    ): void {
        try {
            Database::insert('x_sync_logs', [
                'account_handle' => $handle,
                'sync_type' => $syncType,
                'status' => $status,
                'posts_fetched' => $fetched,
                'new_posts' => $newPosts,
                'error_message' => $error ? substr($error, 0, 1000) : null,
                'executed_by' => $userId ?: (function_exists('currentUserId') ? currentUserId() : null),
                'created_at' => date('Y-m-d H:i:s')
            ]);
        } catch (Exception $e) {
            error_log("Failed to write x_sync_log: " . $e->getMessage());
        }
    }

    /**
     * Execute authorized HTTP request with timeout and security controls
     */
    private static function executeHttpRequest(string $url, string $bearerToken): array {
        if (!function_exists('curl_init')) {
            return ['success' => false, 'error' => 'cURL PHP extension is not enabled.'];
        }

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $bearerToken,
                'User-Agent: VJNCMS-XDiscovery/1.0',
                'Accept: application/json'
            ],
            CURLOPT_TIMEOUT => 15,
            CURLOPT_CONNECTTIMEOUT => 7,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_FOLLOWLOCATION => false
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            return ['success' => false, 'error' => 'cURL Error: ' . $error];
        }

        if ($httpCode === 401) {
            return ['success' => false, 'error' => 'X API 401 Unauthorized: Invalid or expired Bearer Token.'];
        } elseif ($httpCode === 429) {
            return ['success' => false, 'error' => 'X API 429 Rate Limit Exceeded: Please wait before retrying.'];
        } elseif ($httpCode !== 200) {
            return ['success' => false, 'error' => "X API HTTP {$httpCode}: " . substr((string)$response, 0, 200)];
        }

        return [
            'success' => true,
            'status_code' => $httpCode,
            'body' => $response
        ];
    }
}
