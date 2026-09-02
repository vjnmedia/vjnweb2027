<?php
/**
 * Department Repository
 * Manages VJN organizational departments and their relationship to staff.
 */

class DepartmentRepository {

    const STATUSES = ['active', 'archived'];

    public static function getAll($activeOnly = false) {
        $sql = "SELECT d.*,
                       (SELECT COUNT(*) FROM staff s WHERE s.department_id = d.id) AS staff_count,
                       h.full_name AS head_name
                FROM departments d
                LEFT JOIN staff h ON h.id = d.head_staff_id";
        if ($activeOnly) {
            $sql .= " WHERE d.status = 'active'";
        }
        $sql .= " ORDER BY d.display_order ASC, d.name ASC";
        return Database::fetchAll($sql);
    }

    /** Departments that currently have at least one public, active staff member. */
    public static function getWithPublicStaff() {
        $sql = "SELECT d.*
                FROM departments d
                WHERE d.status = 'active'
                  AND EXISTS (
                      SELECT 1 FROM staff s
                      WHERE s.department_id = d.id
                        AND s.status = 'active' AND s.is_public = 1
                  )
                ORDER BY d.display_order ASC, d.name ASC";
        return Database::fetchAll($sql);
    }

    public static function getById($id) {
        return Database::fetchOne("SELECT * FROM departments WHERE id = ? LIMIT 1", [(int)$id]);
    }

    public static function getBySlug($slug) {
        return Database::fetchOne("SELECT * FROM departments WHERE slug = ? LIMIT 1", [$slug]);
    }

    public static function slugExists($slug, $excludeId = null) {
        $sql = "SELECT id FROM departments WHERE slug = ?";
        $params = [$slug];
        if ($excludeId) {
            $sql .= " AND id != ?";
            $params[] = (int)$excludeId;
        }
        return (bool)Database::fetchOne($sql, $params);
    }

    public static function create($data) {
        if (empty($data['name'])) {
            throw new Exception('Department name is required');
        }
        if (empty($data['slug'])) {
            $data['slug'] = slugify($data['name']);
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

        return Database::insert('departments', $data);
    }

    public static function update($id, $data) {
        if (isset($data['slug'])) {
            $base = $data['slug'] ?: slugify($data['name'] ?? '');
            $data['slug'] = $base;
            $n = 2;
            while (self::slugExists($data['slug'], $id)) {
                $data['slug'] = $base . '-' . $n++;
            }
        }
        $data['updated_at'] = date('Y-m-d H:i:s');
        return Database::update('departments', $data, 'id = ?', [(int)$id]);
    }

    public static function archive($id) {
        return self::update($id, ['status' => 'archived']);
    }

    public static function restore($id) {
        return self::update($id, ['status' => 'active']);
    }

    /**
     * Permanently delete. Staff referencing this department have their
     * department_id set NULL (ON DELETE SET NULL) — they are never deleted
     * as a side effect of removing a department.
     */
    public static function delete($id) {
        return Database::delete('departments', 'id = ?', [(int)$id]);
    }

    public static function staffCount($id) {
        $row = Database::fetchOne("SELECT COUNT(*) AS c FROM staff WHERE department_id = ?", [(int)$id]);
        return (int)($row['c'] ?? 0);
    }
}
