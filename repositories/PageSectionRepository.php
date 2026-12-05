<?php
/**
 * Page Section Repository
 * Backs the editable content slots (hero, mission, stats, cta, ...) inside a
 * `pages` row. `content_json` shape depends on `section_type`; a `stats`
 * section's numbers live as child rows in `impact_stats` instead of JSON,
 * per the "structured data, not arbitrary HTML" rule for statistics.
 */

if (!defined('APP_ROOT')) {
    die('Configuration not loaded.');
}

class PageSectionRepository {

    /** Section types implemented in this phase. */
    const TYPES = ['hero', 'text', 'text_image', 'stats', 'cta', 'quote'];

    private static function decorate(array $row) {
        $row['content'] = json_decode($row['content_json'] ?? '', true) ?: [];
        return $row;
    }

    /**
     * json_encode() returns false (not an exception) on invalid UTF-8 or an
     * unrepresentable value. Failing loudly here beats silently writing an
     * empty content_json and wiping the section's saved copy.
     */
    private static function encodeContent(array $content): string {
        $json = json_encode($content, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($json === false) {
            throw new Exception('Could not encode section content: ' . json_last_error_msg());
        }
        return $json;
    }

    public static function getForPage($pageId) {
        $rows = Database::fetchAll(
            "SELECT * FROM page_sections WHERE page_id = ? ORDER BY display_order ASC, id ASC",
            [(int)$pageId]
        );
        return array_map([self::class, 'decorate'], $rows);
    }

    public static function getById($id) {
        $row = Database::fetchOne("SELECT * FROM page_sections WHERE id = ? LIMIT 1", [(int)$id]);
        return $row ? self::decorate($row) : null;
    }

    public static function getByKey($pageId, $sectionKey) {
        $row = Database::fetchOne(
            "SELECT * FROM page_sections WHERE page_id = ? AND section_key = ? LIMIT 1",
            [(int)$pageId, $sectionKey]
        );
        return $row ? self::decorate($row) : null;
    }

    public static function create($pageId, $sectionKey, $sectionType, $title, array $content, $order = null, $isVisible = true) {
        if ($order === null) {
            $order = self::nextOrder($pageId);
        }
        return (int)Database::insert('page_sections', [
            'page_id'       => (int)$pageId,
            'section_key'   => $sectionKey,
            'section_type'  => $sectionType,
            'title'         => $title,
            'content_json'  => self::encodeContent($content),
            'display_order' => $order,
            'is_visible'    => $isVisible ? 1 : 0,
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);
    }

    public static function update($id, array $fields) {
        $data = [];
        if (array_key_exists('title', $fields)) {
            $data['title'] = $fields['title'];
        }
        if (array_key_exists('content', $fields)) {
            $data['content_json'] = self::encodeContent($fields['content']);
        }
        if (array_key_exists('is_visible', $fields)) {
            $data['is_visible'] = $fields['is_visible'] ? 1 : 0;
        }
        $data['updated_at'] = now();
        return Database::update('page_sections', $data, 'id = ?', [(int)$id]);
    }

    public static function toggleVisibility($id) {
        $section = Database::fetchOne("SELECT is_visible FROM page_sections WHERE id = ?", [(int)$id]);
        if (!$section) {
            return false;
        }
        return Database::update('page_sections', ['is_visible' => $section['is_visible'] ? 0 : 1, 'updated_at' => now()], 'id = ?', [(int)$id]);
    }

    public static function delete($id) {
        return Database::delete('page_sections', 'id = ?', [(int)$id]);
    }

    public static function nextOrder($pageId) {
        $row = Database::fetchOne("SELECT COALESCE(MAX(display_order), -1) + 1 AS next FROM page_sections WHERE page_id = ?", [(int)$pageId]);
        return (int)($row['next'] ?? 0);
    }

    /** Move a section one place up or down within its page. */
    public static function nudge($pageId, $id, $direction) {
        $ids = array_column(
            Database::fetchAll("SELECT id FROM page_sections WHERE page_id = ? ORDER BY display_order ASC, id ASC", [(int)$pageId]),
            'id'
        );
        $index = array_search((int)$id, array_map('intval', $ids), true);
        if ($index === false) {
            return false;
        }
        $swapWith = $direction === 'up' ? $index - 1 : $index + 1;
        if ($swapWith < 0 || $swapWith >= count($ids)) {
            return false;
        }
        [$ids[$index], $ids[$swapWith]] = [$ids[$swapWith], $ids[$index]];
        return self::reorder($ids);
    }

    public static function reorder(array $orderedIds) {
        $position = 0;
        foreach ($orderedIds as $id) {
            $id = (int)$id;
            if ($id > 0) {
                Database::update('page_sections', ['display_order' => $position], 'id = ?', [$id]);
                $position++;
            }
        }
        return true;
    }

    /**
     * Duplicate a section (and its stats rows, if any) directly after the
     * original within the same page.
     */
    public static function duplicate($id) {
        $source = self::getById($id);
        if (!$source) {
            throw new Exception('Section not found.');
        }

        $newKey = $source['section_key'] . '-copy-' . substr(bin2hex(random_bytes(3)), 0, 5);
        $newId = self::create(
            $source['page_id'],
            $newKey,
            $source['section_type'],
            trim($source['title'] . ' (Copy)'),
            $source['content'],
            $source['display_order'] + 1,
            false // duplicated sections start hidden until reviewed
        );

        // Shift everything after the original down one, then slot the copy in
        Database::query(
            "UPDATE page_sections SET display_order = display_order + 1 WHERE page_id = ? AND display_order > ? AND id != ?",
            [$source['page_id'], $source['display_order'], $newId]
        );

        if ($source['section_type'] === 'stats') {
            $stats = self::getStats($source['id']);
            if ($stats) {
                self::saveStats($newId, $stats);
            }
        }

        return $newId;
    }

    // ── Statistics child rows (impact_stats, scoped by section_id) ────────

    public static function getStats($sectionId) {
        return Database::fetchAll(
            "SELECT * FROM impact_stats WHERE section_id = ? ORDER BY display_order ASC, id ASC",
            [(int)$sectionId]
        );
    }

    /** Replace-all: the admin form posts the full, ordered set of rows each save. */
    public static function saveStats($sectionId, array $rows) {
        Database::delete('impact_stats', 'section_id = ?', [(int)$sectionId]);

        $order = 0;
        foreach ($rows as $row) {
            $number = trim((string)($row['number'] ?? ''));
            $label = trim((string)($row['label'] ?? ''));
            if ($number === '' && $label === '') {
                continue; // skip blank repeater rows
            }
            Database::insert('impact_stats', [
                'section_id'     => (int)$sectionId,
                'number'         => $number,
                'label'          => $label,
                'label_fr'       => trim((string)($row['label_fr'] ?? '')) ?: null,
                'description'    => trim((string)($row['description'] ?? '')) ?: null,
                'description_fr' => trim((string)($row['description_fr'] ?? '')) ?: null,
                'icon'           => trim((string)($row['icon'] ?? '')) ?: null,
                'display_order'  => $order++,
                'is_active'      => !empty($row['is_active']) ? 1 : 0,
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);
        }
    }
}
