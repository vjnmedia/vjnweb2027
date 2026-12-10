<?php
/**
 * Hero Slide Repository
 * Backs the CMS-driven homepage hero slider.
 */

class HeroSlideRepository {

    /** Status values an editor may assign. */
    const STATUSES = ['published', 'draft', 'archived'];

    /** How many live slides the homepage rotates through, in display order. */
    const HOMEPAGE_LIMIT = 8;

    /**
     * Whether the table has the key-facts columns (added by
     * database/migrations/016_hero_highlights_and_slides.sql).
     */
    public static function supportsHighlights() {
        return (bool)Database::fetchOne("SHOW COLUMNS FROM hero_slides LIKE 'highlights'");
    }

    /**
     * Slides that should be visible to the public right now.
     *
     * Scheduling is resolved in SQL rather than in the template so an expired
     * or not-yet-started campaign can never reach the page, whatever the
     * caller does with the result.
     */
    public static function getActive(?int $limit = self::HOMEPAGE_LIMIT) {
        $sql = "SELECT * FROM hero_slides
                WHERE status = 'published'
                  AND (start_at IS NULL OR start_at <= NOW())
                  AND (end_at   IS NULL OR end_at   >= NOW())
                ORDER BY display_order ASC, id ASC";
        if ($limit !== null && $limit > 0) {
            $sql .= " LIMIT " . (int)$limit;
        }
        return Database::fetchAll($sql);
    }

    /**
     * Every slide, for the admin list. Annotated with the reason a slide is
     * or is not currently live, so the editor does not have to work it out.
     */
    public static function getAllForAdmin($search = null, $status = null) {
        $conditions = [];
        $params = [];

        if (!empty($status) && in_array($status, self::STATUSES, true)) {
            $conditions[] = "status = ?";
            $params[] = $status;
        }

        if (!empty($search)) {
            $conditions[] = "(title LIKE ? OR eyebrow LIKE ? OR description LIKE ?)";
            $term = '%' . $search . '%';
            $params[] = $term;
            $params[] = $term;
            $params[] = $term;
        }

        $sql = "SELECT * FROM hero_slides";
        if ($conditions) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }
        $sql .= " ORDER BY display_order ASC, id ASC";

        $slides = Database::fetchAll($sql, $params);
        foreach ($slides as &$slide) {
            $slide['live_state'] = self::liveState($slide);
        }
        return $slides;
    }

    public static function getById($id) {
        return Database::fetchOne("SELECT * FROM hero_slides WHERE id = ? LIMIT 1", [(int)$id]);
    }

    /**
     * Why a slide is (or is not) on the homepage right now.
     *
     * @return array{state:string,label:string,tone:string}
     */
    public static function liveState(array $slide) {
        $now = time();

        if ($slide['status'] === 'archived') {
            return ['state' => 'archived', 'label' => 'Archived', 'tone' => 'secondary'];
        }
        if ($slide['status'] === 'draft') {
            return ['state' => 'draft', 'label' => 'Draft', 'tone' => 'warning'];
        }
        if (!empty($slide['start_at']) && strtotime($slide['start_at']) > $now) {
            return ['state' => 'scheduled', 'label' => 'Scheduled', 'tone' => 'info'];
        }
        if (!empty($slide['end_at']) && strtotime($slide['end_at']) < $now) {
            return ['state' => 'expired', 'label' => 'Expired', 'tone' => 'danger'];
        }
        return ['state' => 'live', 'label' => 'Live', 'tone' => 'success'];
    }

    /**
     * Pick the caller's language, falling back to English when the
     * translation has not been filled in.
     */
    public static function localize(array $slide, $isFr) {
        $pick = function ($fr, $en) use ($isFr) {
            if ($isFr && isset($fr) && trim((string)$fr) !== '') {
                return $fr;
            }
            return $en;
        };

        $slide['l_eyebrow']       = $pick($slide['eyebrow_fr']            ?? null, $slide['eyebrow']            ?? '');
        $slide['l_title']         = $pick($slide['title_fr']              ?? null, $slide['title']              ?? '');
        $slide['l_description']   = $pick($slide['description_fr']        ?? null, $slide['description']        ?? '');
        $slide['l_primary_text']  = $pick($slide['primary_cta_text_fr']   ?? null, $slide['primary_cta_text']   ?? '');
        $slide['l_secondary_text']= $pick($slide['secondary_cta_text_fr'] ?? null, $slide['secondary_cta_text'] ?? '');
        $slide['l_highlights']    = $pick($slide['highlights_fr']         ?? null, $slide['highlights']         ?? '');

        return $slide;
    }

    public static function create($data) {
        $data = array_merge([
            'status'        => 'draft',
            'display_order' => self::nextOrder(),
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ], $data);

        return Database::insert('hero_slides', $data);
    }

    public static function update($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return Database::update('hero_slides', $data, 'id = ?', [(int)$id]);
    }

    public static function delete($id) {
        return Database::delete('hero_slides', 'id = ?', [(int)$id]);
    }

    public static function nextOrder() {
        $row = Database::fetchOne("SELECT COALESCE(MAX(display_order), 0) + 1 AS next FROM hero_slides");
        return (int)($row['next'] ?? 1);
    }

    /**
     * Persist a full ordering, as sent by the admin drag-and-drop list.
     */
    public static function reorder(array $orderedIds) {
        $position = 1;
        foreach ($orderedIds as $id) {
            $id = (int)$id;
            if ($id > 0) {
                Database::update('hero_slides', ['display_order' => $position], 'id = ?', [$id]);
                $position++;
            }
        }
        return true;
    }

    /** Move a slide one place up or down in the running order. */
    public static function nudge($id, $direction) {
        $slides = Database::fetchAll("SELECT id FROM hero_slides ORDER BY display_order ASC, id ASC");
        $ids = array_column($slides, 'id');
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
}
