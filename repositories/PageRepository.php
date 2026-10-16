<?php
/**
 * Page Repository
 * Backs the CMS-driven editorial content of hand-built public page
 * templates (About, Contact, ...). A page owns a curated set of
 * `page_sections` plus a `seo_settings` row and a `page_revisions` history.
 */

if (!defined('APP_ROOT')) {
    die('Configuration not loaded.');
}

class PageRepository {

    /** Status values an editor may assign. */
    const STATUSES = ['draft', 'published', 'archived'];

    public static function getAllForAdmin($search = null, $status = null) {
        $conditions = [];
        $params = [];

        if (!empty($status) && in_array($status, self::STATUSES, true)) {
            $conditions[] = "status = ?";
            $params[] = $status;
        }

        if (!empty($search)) {
            $conditions[] = "(title LIKE ? OR slug LIKE ?)";
            $term = '%' . $search . '%';
            $params[] = $term;
            $params[] = $term;
        }

        $sql = "SELECT * FROM pages";
        if ($conditions) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }
        $sql .= " ORDER BY title ASC";

        $pages = Database::fetchAll($sql, $params);

        // Resolve "Updated By" to a display name in one extra query rather
        // than N+1 per row.
        $userIds = array_filter(array_unique(array_column($pages, 'updated_by')));
        $names = [];
        if ($userIds) {
            $placeholders = implode(',', array_fill(0, count($userIds), '?'));
            foreach (Database::fetchAll("SELECT id, name FROM profiles WHERE id IN ($placeholders)", array_values($userIds)) as $u) {
                $names[$u['id']] = $u['name'];
            }
        }
        foreach ($pages as &$p) {
            $p['updated_by_name'] = $names[$p['updated_by']] ?? null;
            $p['section_count'] = (int)Database::fetchColumn("SELECT COUNT(*) FROM page_sections WHERE page_id = ?", [$p['id']]);
        }

        return $pages;
    }

    public static function getById($id) {
        return Database::fetchOne("SELECT * FROM pages WHERE id = ? LIMIT 1", [(int)$id]);
    }

    public static function getBySlug($slug) {
        return Database::fetchOne("SELECT * FROM pages WHERE slug = ? LIMIT 1", [$slug]);
    }

    public static function create($data) {
        $data['created_at'] = now();
        $data['updated_at'] = now();
        $id = Database::insert('pages', $data);

        // Seed a blank SEO row using the global defaults as placeholders
        // (spec: page-level values override global defaults).
        Database::insert('seo_settings', [
            'page_slug'         => $data['slug'],
            'meta_title'        => getSetting('seo_site_title', ''),
            'meta_description'  => getSetting('seo_default_description', ''),
            'og_title'          => getSetting('seo_og_title', ''),
            'og_description'    => getSetting('seo_og_description', ''),
            'og_image'          => getSetting('seo_og_image', ''),
            'robots'            => getSetting('seo_robots', 'index, follow'),
        ]);

        return (int)$id;
    }

    public static function update($id, $data) {
        $data['updated_at'] = now();
        return Database::update('pages', $data, 'id = ?', [(int)$id]);
    }

    public static function publish($id, $userId = null) {
        return Database::update('pages', [
            'status'       => 'published',
            'published_at' => now(),
            'updated_by'   => $userId,
            'updated_at'   => now(),
        ], 'id = ?', [(int)$id]);
    }

    public static function unpublish($id, $userId = null) {
        return Database::update('pages', [
            'status'     => 'draft',
            'updated_by' => $userId,
            'updated_at' => now(),
        ], 'id = ?', [(int)$id]);
    }

    public static function archive($id, $userId = null) {
        return Database::update('pages', [
            'status'     => 'archived',
            'updated_by' => $userId,
            'updated_at' => now(),
        ], 'id = ?', [(int)$id]);
    }

    public static function restore($id, $userId = null) {
        return Database::update('pages', [
            'status'     => 'draft',
            'updated_by' => $userId,
            'updated_at' => now(),
        ], 'id = ?', [(int)$id]);
    }

    public static function delete($id) {
        $page = self::getById($id);
        if ($page) {
            Database::delete('seo_settings', 'page_slug = ?', [$page['slug']]);
            return (bool)Database::delete('pages', 'id = ?', [(int)$id]);
        }
        return false;
    }

    /**
     * Deep-copy a page: its row, every section (and each stats section's
     * child rows), and its SEO settings. Always lands as a draft under a
     * fresh, unique slug so it can never collide with the source's route.
     */
    public static function duplicate($id, $userId = null) {
        $source = self::getById($id);
        if (!$source) {
            throw new Exception('Source page not found.');
        }

        $newTitle = $source['title'] . ' Copy';
        $newSlug = self::ensureUniqueSlug(slugify($newTitle));

        $newId = self::create([
            'title'       => $newTitle,
            'slug'        => $newSlug,
            'template'    => $source['template'],
            'status'      => 'draft',
            'created_by'  => $userId,
            'updated_by'  => $userId,
        ]);

        foreach (PageSectionRepository::getForPage($id) as $section) {
            $newSectionId = PageSectionRepository::create(
                $newId,
                $section['section_key'],
                $section['section_type'],
                $section['title'],
                $section['content'],
                $section['display_order']
            );
            if ($section['section_type'] === 'stats') {
                $stats = PageSectionRepository::getStats($section['id']);
                if ($stats) {
                    PageSectionRepository::saveStats($newSectionId, $stats);
                }
            }
        }

        $sourceSeo = self::getSeo($source['slug']);
        if ($sourceSeo) {
            self::saveSeo($newSlug, $sourceSeo);
        }

        if (function_exists('logActivity')) {
            logActivity('create', 'page', "Duplicated page #{$id} to new page #{$newId} ({$newTitle})", $newId);
        }

        return $newId;
    }

    public static function ensureUniqueSlug($slug, $excludeId = null) {
        $original = $slug ?: 'page';
        $slug = $original;
        $counter = 2;

        while (true) {
            $sql = "SELECT id FROM pages WHERE slug = ?";
            $params = [$slug];
            if ($excludeId !== null) {
                $sql .= " AND id != ?";
                $params[] = $excludeId;
            }
            if (!Database::fetchOne($sql, $params)) {
                return $slug;
            }
            $slug = $original . '-' . $counter;
            $counter++;
        }
    }

    // ── SEO (seo_settings, keyed by page slug) ─────────────────────────────

    public static function getSeo($slug) {
        $row = Database::fetchOne("SELECT * FROM seo_settings WHERE page_slug = ? LIMIT 1", [$slug]);
        return $row ?: [];
    }

    public static function saveSeo($slug, array $data) {
        $fields = [
            'meta_title'       => trim($data['meta_title'] ?? '') ?: null,
            'meta_description' => trim($data['meta_description'] ?? '') ?: null,
            'keywords'         => trim($data['keywords'] ?? '') ?: null,
            'canonical_url'    => trim($data['canonical_url'] ?? '') ?: null,
            'og_title'         => trim($data['og_title'] ?? '') ?: null,
            'og_description'   => trim($data['og_description'] ?? '') ?: null,
            'og_image'         => trim($data['og_image'] ?? '') ?: null,
            'robots'           => trim($data['robots'] ?? '') ?: 'index, follow',
        ];

        $existing = Database::fetchOne("SELECT id FROM seo_settings WHERE page_slug = ?", [$slug]);
        if ($existing) {
            return Database::update('seo_settings', $fields, 'page_slug = ?', [$slug]);
        }
        $fields['page_slug'] = $slug;
        return Database::insert('seo_settings', $fields);
    }

    // ── Revisions ───────────────────────────────────────────────────────────

    /**
     * Snapshot the page's current sections + stats + SEO. Called on every
     * publish (and available on demand for draft saves too).
     */
    public static function saveRevision($pageId, $userId = null) {
        $sections = PageSectionRepository::getForPage($pageId);
        foreach ($sections as &$s) {
            if ($s['section_type'] === 'stats') {
                $s['stats'] = PageSectionRepository::getStats($s['id']);
            }
        }
        $page = self::getById($pageId);
        $snapshot = [
            'sections' => $sections,
            'seo'      => self::getSeo($page['slug'] ?? ''),
        ];

        $snapshotJson = json_encode($snapshot, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($snapshotJson === false) {
            throw new Exception('Could not encode page revision: ' . json_last_error_msg());
        }

        $lastVersion = (int)Database::fetchColumn("SELECT COALESCE(MAX(version), 0) FROM page_revisions WHERE page_id = ?", [$pageId]);
        $version = $lastVersion + 1;

        Database::insert('page_revisions', [
            'page_id'          => $pageId,
            'version'          => $version,
            'content_snapshot' => $snapshotJson,
            'created_by'       => $userId,
            'created_at'       => now(),
        ]);

        // Keep the last 20 revisions per page — enough history without
        // unbounded growth on a page edited for years.
        $old = Database::fetchAll("SELECT id FROM page_revisions WHERE page_id = ? ORDER BY version DESC LIMIT 1000 OFFSET 20", [$pageId]);
        foreach ($old as $row) {
            Database::delete('page_revisions', 'id = ?', [$row['id']]);
        }

        return $version;
    }

    public static function getRevisions($pageId) {
        return Database::fetchAll("SELECT id, version, created_by, created_at FROM page_revisions WHERE page_id = ? ORDER BY version DESC", [$pageId]);
    }

    public static function getRevision($pageId, $version) {
        $row = Database::fetchOne("SELECT * FROM page_revisions WHERE page_id = ? AND version = ?", [$pageId, (int)$version]);
        if (!$row) {
            return null;
        }
        $row['snapshot'] = json_decode($row['content_snapshot'], true) ?: ['sections' => [], 'seo' => []];
        return $row;
    }

    /**
     * Replace the page's current sections + stats + SEO with an earlier
     * revision's snapshot, then record the restore as a new revision so the
     * history stays a straight, undoable timeline (never overwritten).
     */
    public static function restoreRevision($pageId, $version, $userId = null) {
        $revision = self::getRevision($pageId, $version);
        if (!$revision) {
            throw new Exception('Revision not found.');
        }
        $page = self::getById($pageId);
        if (!$page) {
            throw new Exception('Page not found.');
        }

        foreach (PageSectionRepository::getForPage($pageId) as $existing) {
            PageSectionRepository::delete($existing['id']);
        }

        foreach ($revision['snapshot']['sections'] ?? [] as $section) {
            $newSectionId = PageSectionRepository::create(
                $pageId,
                $section['section_key'],
                $section['section_type'],
                $section['title'],
                $section['content'],
                $section['display_order'],
                !empty($section['is_visible'])
            );
            if (!empty($section['stats'])) {
                PageSectionRepository::saveStats($newSectionId, $section['stats']);
            }
        }

        if (!empty($revision['snapshot']['seo'])) {
            self::saveSeo($page['slug'], $revision['snapshot']['seo']);
        }

        Database::update('pages', ['updated_by' => $userId, 'updated_at' => now()], 'id = ?', [$pageId]);

        if (function_exists('logActivity')) {
            logActivity('update', 'page', "Restored page #{$pageId} to revision v{$version}", $pageId);
        }

        return self::saveRevision($pageId, $userId);
    }
}
