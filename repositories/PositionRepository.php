<?php
/**
 * Staff Position Repository
 *
 * A controlled, flat list of job titles. Deliberately NOT scoped to a single
 * department: the live data shows the same title (e.g. "Field Officer")
 * held by staff in four different departments, so a per-department position
 * list would misrepresent the organization rather than describe it.
 */

class PositionRepository {

    const STATUSES = ['active', 'archived'];

    public static function getAll($activeOnly = false) {
        $sql = "SELECT p.*,
                       (SELECT COUNT(*) FROM staff s WHERE s.position_id = p.id) AS staff_count
                FROM staff_positions p";
        if ($activeOnly) {
            $sql .= " WHERE p.status = 'active'";
        }
        $sql .= " ORDER BY p.display_order ASC, p.title ASC";
        return Database::fetchAll($sql);
    }

    public static function getById($id) {
        return Database::fetchOne("SELECT * FROM staff_positions WHERE id = ? LIMIT 1", [(int)$id]);
    }

    public static function slugExists($slug, $excludeId = null) {
        $sql = "SELECT id FROM staff_positions WHERE slug = ?";
        $params = [$slug];
        if ($excludeId) {
            $sql .= " AND id != ?";
            $params[] = (int)$excludeId;
        }
        return (bool)Database::fetchOne($sql, $params);
    }

    public static function create($data) {
        if (empty($data['title'])) {
            throw new Exception('Position title is required');
        }
        if (empty($data['slug'])) {
            $data['slug'] = slugify($data['title']);
        }
        $base = $data['slug'];
        $n = 2;
        while (self::slugExists($data['slug'])) {
            $data['slug'] = $base . '-' . $n++;
        }

        $data = array_merge([
            'display_order' => 0,
            'status'        => 'active',
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ], $data);

        return Database::insert('staff_positions', $data);
    }

    public static function update($id, $data) {
        if (isset($data['slug'])) {
            $base = $data['slug'] ?: slugify($data['title'] ?? '');
            $data['slug'] = $base;
            $n = 2;
            while (self::slugExists($data['slug'], $id)) {
                $data['slug'] = $base . '-' . $n++;
            }
        }
        $data['updated_at'] = date('Y-m-d H:i:s');
        return Database::update('staff_positions', $data, 'id = ?', [(int)$id]);
    }

    public static function archive($id) {
        return self::update($id, ['status' => 'archived']);
    }

    public static function restore($id) {
        return self::update($id, ['status' => 'active']);
    }

    public static function delete($id) {
        return Database::delete('staff_positions', 'id = ?', [(int)$id]);
    }

    public static function staffCount($id) {
        $row = Database::fetchOne("SELECT COUNT(*) AS c FROM staff WHERE position_id = ?", [(int)$id]);
        return (int)($row['c'] ?? 0);
    }
}
