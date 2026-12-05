<?php
/**
 * Staff Repository
 *
 * The public Staff Directory and the Admin -> Staff CRUD module both read
 * through this class. Staff records are deliberately independent of the
 * admin-login `profiles` table (see database/migrations/006) — someone can
 * be listed in the public directory without ever having a system account.
 */

class StaffRepository {

    const STATUSES = ['active', 'inactive', 'on_leave', 'former', 'archived'];
    const EMPLOYMENT_STATUSES = ['full_time', 'part_time', 'contract', 'intern', 'volunteer', 'former'];

    /** Statuses that should never appear in the public directory, even if is_public=1. */
    const PUBLIC_HIDDEN_STATUSES = ['former', 'archived'];

    // =========================================================================
    // PUBLIC READ (directory + profile)
    // =========================================================================

    private static function publicBaseSql() {
        return "SELECT s.*, d.name AS department_name, d.slug AS department_slug,
                       p.title AS position_title
                FROM staff s
                LEFT JOIN departments d ON d.id = s.department_id
                LEFT JOIN staff_positions p ON p.id = s.position_id
                WHERE s.is_public = 1 AND s.status = 'active'";
    }

    public static function getPublicDirectory($filters = []) {
        $sql = self::publicBaseSql();
        $params = [];

        if (!empty($filters['department_id'])) {
            $sql .= " AND s.department_id = ?";
            $params[] = (int)$filters['department_id'];
        }
        if (!empty($filters['program_id'])) {
            $sql .= " AND EXISTS (SELECT 1 FROM staff_programs sp WHERE sp.staff_id = s.id AND sp.program_id = ?)";
            $params[] = (int)$filters['program_id'];
        }
        if (!empty($filters['position_id'])) {
            $sql .= " AND s.position_id = ?";
            $params[] = (int)$filters['position_id'];
        }
        if (!empty($filters['search'])) {
            $sql .= " AND (s.full_name LIKE ? OR p.title LIKE ? OR d.name LIKE ?)";
            $term = '%' . $filters['search'] . '%';
            array_push($params, $term, $term, $term);
        }

        $sql .= " ORDER BY s.is_leadership DESC, s.display_order ASC, s.full_name ASC";
        return Database::fetchAll($sql, $params);
    }

    public static function getLeadership() {
        $sql = self::publicBaseSql() . " AND s.is_leadership = 1 ORDER BY s.display_order ASC, s.full_name ASC";
        return Database::fetchAll($sql);
    }

    public static function getFeatured($limit = 6) {
        $sql = self::publicBaseSql() . " AND s.is_featured = 1 AND s.photo IS NOT NULL AND s.photo != '' ORDER BY s.display_order ASC, s.full_name ASC LIMIT " . (int)$limit;
        $items = Database::fetchAll($sql);
        if (count($items) < 4) {
            $sql = self::publicBaseSql() . " AND (s.is_featured = 1 OR s.is_leadership = 1) AND s.photo IS NOT NULL AND s.photo != '' ORDER BY s.is_featured DESC, s.display_order ASC, s.full_name ASC LIMIT " . (int)$limit;
            $items = Database::fetchAll($sql);
        }
        return $items;
    }

    /** Public directory grouped by department, for the default "browse" view. */
    public static function getGroupedByDepartment() {
        $staff = self::getPublicDirectory();
        $groups = [];
        $unassigned = [];
        foreach ($staff as $s) {
            if ($s['is_leadership']) {
                continue; // shown separately in the leadership band
            }
            if (empty($s['department_id'])) {
                $unassigned[] = $s;
                continue;
            }
            $key = (int)$s['department_id'];
            if (!isset($groups[$key])) {
                $groups[$key] = ['name' => $s['department_name'], 'slug' => $s['department_slug'], 'staff' => []];
            }
            $groups[$key]['staff'][] = $s;
        }
        if ($unassigned) {
            $groups[0] = ['name' => null, 'slug' => null, 'staff' => $unassigned];
        }
        // Order groups by the department's own display_order
        $deptOrder = array_column(DepartmentRepository::getAll(true), 'display_order', 'id');
        uksort($groups, function ($a, $b) use ($deptOrder) {
            return ($deptOrder[$a] ?? 999) <=> ($deptOrder[$b] ?? 999);
        });
        return $groups;
    }

    public static function getBySlugPublic($slug) {
        $sql = self::publicBaseSql() . " AND s.slug = ? LIMIT 1";
        return Database::fetchOne($sql, [$slug]);
    }

    public static function getByProgram($programId, $publicOnly = true) {
        $sql = "SELECT s.*, d.name AS department_name, p.title AS position_title
                FROM staff s
                INNER JOIN staff_programs sp ON sp.staff_id = s.id
                LEFT JOIN departments d ON d.id = s.department_id
                LEFT JOIN staff_positions p ON p.id = s.position_id
                WHERE sp.program_id = ?";
        if ($publicOnly) {
            $sql .= " AND s.is_public = 1 AND s.status = 'active'";
        }
        $sql .= " ORDER BY s.is_leadership DESC, s.display_order ASC, s.full_name ASC";
        return Database::fetchAll($sql, [(int)$programId]);
    }

    public static function getByProject($projectId, $publicOnly = true) {
        $sql = "SELECT s.*, sp.role, d.name AS department_name, p.title AS position_title
                FROM staff s
                INNER JOIN staff_projects sp ON sp.staff_id = s.id
                LEFT JOIN departments d ON d.id = s.department_id
                LEFT JOIN staff_positions p ON p.id = s.position_id
                WHERE sp.project_id = ?";
        if ($publicOnly) {
            $sql .= " AND s.is_public = 1 AND s.status = 'active'";
        }
        $sql .= " ORDER BY s.display_order ASC, s.full_name ASC";
        return Database::fetchAll($sql, [(int)$projectId]);
    }

    /** Programs a staff member is associated with (for their profile page). */
    public static function getProgramsForStaff($staffId) {
        $sql = "SELECT pr.id, pr.title, pr.slug, pr.icon
                FROM staff_programs sp
                INNER JOIN programs pr ON pr.id = sp.program_id
                WHERE sp.staff_id = ? AND pr.status = 'published'
                ORDER BY pr.display_order ASC";
        return Database::fetchAll($sql, [(int)$staffId]);
    }

    /** Projects a staff member is associated with (for their profile page). */
    public static function getProjectsForStaff($staffId) {
        $sql = "SELECT pj.*, sp.role
                FROM staff_projects sp
                INNER JOIN projects pj ON pj.id = sp.project_id
                WHERE sp.staff_id = ?
                ORDER BY pj.status ASC, pj.start_date DESC";
        return Database::fetchAll($sql, [(int)$staffId]);
    }

    // =========================================================================
    // ADMIN READ
    // =========================================================================

    public static function getAllForAdmin($filters = [], $page = 1, $perPage = 20) {
        $conditions = [];
        $params = [];

        if (!empty($filters['status'])) {
            $conditions[] = "s.status = ?";
            $params[] = $filters['status'];
        }
        if (!empty($filters['department_id'])) {
            $conditions[] = "s.department_id = ?";
            $params[] = (int)$filters['department_id'];
        }
        if (!empty($filters['position_id'])) {
            $conditions[] = "s.position_id = ?";
            $params[] = (int)$filters['position_id'];
        }
        if (isset($filters['is_leadership']) && $filters['is_leadership'] !== '') {
            $conditions[] = "s.is_leadership = ?";
            $params[] = (int)$filters['is_leadership'];
        }
        if (isset($filters['is_featured']) && $filters['is_featured'] !== '') {
            $conditions[] = "s.is_featured = ?";
            $params[] = (int)$filters['is_featured'];
        }
        if (!empty($filters['search'])) {
            $conditions[] = "(s.full_name LIKE ? OR s.email LIKE ?)";
            $term = '%' . $filters['search'] . '%';
            array_push($params, $term, $term);
        }

        $where = $conditions ? ('WHERE ' . implode(' AND ', $conditions)) : '';

        $sort = $filters['sort'] ?? 'display_order';
        $sortMap = [
            'display_order' => 's.display_order ASC, s.full_name ASC',
            'name'           => 's.full_name ASC',
            'department'     => 'd.name ASC, s.full_name ASC',
            'updated'        => 's.updated_at DESC',
        ];
        $orderBy = $sortMap[$sort] ?? $sortMap['display_order'];

        $offset = max(0, ((int)$page - 1) * (int)$perPage);

        $sql = "SELECT s.*, d.name AS department_name, p.title AS position_title
                FROM staff s
                LEFT JOIN departments d ON d.id = s.department_id
                LEFT JOIN staff_positions p ON p.id = s.position_id
                $where
                ORDER BY $orderBy
                LIMIT " . (int)$perPage . " OFFSET " . (int)$offset;

        return Database::fetchAll($sql, $params);
    }

    public static function countForAdmin($filters = []) {
        $conditions = [];
        $params = [];

        if (!empty($filters['status'])) {
            $conditions[] = "status = ?";
            $params[] = $filters['status'];
        }
        if (!empty($filters['department_id'])) {
            $conditions[] = "department_id = ?";
            $params[] = (int)$filters['department_id'];
        }
        if (!empty($filters['position_id'])) {
            $conditions[] = "position_id = ?";
            $params[] = (int)$filters['position_id'];
        }
        if (!empty($filters['search'])) {
            $conditions[] = "(full_name LIKE ? OR email LIKE ?)";
            $term = '%' . $filters['search'] . '%';
            array_push($params, $term, $term);
        }
        $where = $conditions ? ('WHERE ' . implode(' AND ', $conditions)) : '';
        $row = Database::fetchOne("SELECT COUNT(*) AS c FROM staff $where", $params);
        return (int)($row['c'] ?? 0);
    }

    public static function getStats() {
        $row = Database::fetchOne(
            "SELECT
                COUNT(*) AS total,
                SUM(status = 'active') AS active,
                SUM(is_leadership = 1) AS leadership,
                SUM(is_featured = 1) AS featured,
                SUM(status = 'archived') AS archived
             FROM staff"
        );
        return [
            'total'      => (int)($row['total'] ?? 0),
            'active'     => (int)($row['active'] ?? 0),
            'leadership' => (int)($row['leadership'] ?? 0),
            'featured'   => (int)($row['featured'] ?? 0),
            'archived'   => (int)($row['archived'] ?? 0),
        ];
    }

    public static function getById($id) {
        $sql = "SELECT s.*, d.name AS department_name, p.title AS position_title
                FROM staff s
                LEFT JOIN departments d ON d.id = s.department_id
                LEFT JOIN staff_positions p ON p.id = s.position_id
                WHERE s.id = ? LIMIT 1";
        return Database::fetchOne($sql, [(int)$id]);
    }

    // =========================================================================
    // WRITE
    // =========================================================================

    public static function slugExists($slug, $excludeId = null) {
        $sql = "SELECT id FROM staff WHERE slug = ?";
        $params = [$slug];
        if ($excludeId) {
            $sql .= " AND id != ?";
            $params[] = (int)$excludeId;
        }
        return (bool)Database::fetchOne($sql, $params);
    }

    private static function uniqueSlug($base, $excludeId = null) {
        $base = $base !== '' ? $base : 'staff-member';
        $slug = $base;
        $n = 2;
        while (self::slugExists($slug, $excludeId)) {
            $slug = $base . '-' . $n++;
        }
        return $slug;
    }

    /** first/middle/last -> "First Middle Last", collapsing missing parts cleanly. */
    public static function buildFullName($first, $middle, $last) {
        return trim(preg_replace('/\s+/', ' ', implode(' ', array_filter([$first, $middle, $last], fn($p) => trim((string)$p) !== ''))));
    }

    public static function nextDisplayOrder() {
        $row = Database::fetchOne("SELECT COALESCE(MAX(display_order), 0) + 10 AS next FROM staff");
        return (int)($row['next'] ?? 10);
    }

    /**
     * @param array $programIds Program IDs to link (staff_programs).
     * @param array $projectIds Project IDs to link (staff_projects).
     */
    public static function create($data, array $programIds = [], array $projectIds = []) {
        if (empty($data['full_name'])) {
            throw new Exception('Full name is required');
        }

        $slugBase = !empty($data['slug']) ? slugify($data['slug']) : slugify($data['full_name']);
        $data['slug'] = self::uniqueSlug($slugBase);

        $data = array_merge([
            'display_order'     => self::nextDisplayOrder(),
            'status'            => 'active',
            'employment_status' => 'full_time',
            'is_leadership'     => 0,
            'is_featured'       => 0,
            'is_public'         => 1,
            'show_phone_publicly' => 0,
            'created_at'        => date('Y-m-d H:i:s'),
            'updated_at'        => date('Y-m-d H:i:s'),
        ], $data);

        $id = Database::insert('staff', $data);
        self::syncPrograms((int)$id, $programIds);
        self::syncProjects((int)$id, $projectIds);
        return $id;
    }

    public static function update($id, $data, ?array $programIds = null, ?array $projectIds = null) {
        if (isset($data['slug']) || isset($data['full_name'])) {
            $base = !empty($data['slug']) ? slugify($data['slug']) : slugify($data['full_name'] ?? '');
            if ($base !== '') {
                $data['slug'] = self::uniqueSlug($base, $id);
            } else {
                unset($data['slug']);
            }
        }
        $data['updated_at'] = date('Y-m-d H:i:s');
        Database::update('staff', $data, 'id = ?', [(int)$id]);

        if ($programIds !== null) {
            self::syncPrograms((int)$id, $programIds);
        }
        if ($projectIds !== null) {
            self::syncProjects((int)$id, $projectIds);
        }
        return true;
    }

    private static function syncPrograms($staffId, array $programIds) {
        Database::delete('staff_programs', 'staff_id = ?', [$staffId]);
        foreach (array_unique(array_map('intval', $programIds)) as $pid) {
            if ($pid > 0) {
                Database::insert('staff_programs', ['staff_id' => $staffId, 'program_id' => $pid]);
            }
        }
    }

    private static function syncProjects($staffId, array $projectIds) {
        Database::delete('staff_projects', 'staff_id = ?', [$staffId]);
        foreach (array_unique(array_map('intval', $projectIds)) as $pid) {
            if ($pid > 0) {
                Database::insert('staff_projects', ['staff_id' => $staffId, 'project_id' => $pid]);
            }
        }
    }

    public static function setStatus($id, $status) {
        if (!in_array($status, self::STATUSES, true)) {
            throw new InvalidArgumentException('Invalid status: ' . $status);
        }
        return self::update($id, ['status' => $status]);
    }

    public static function togglePublic($id, $public) {
        return self::update($id, ['is_public' => $public ? 1 : 0]);
    }

    public static function toggleFeatured($id, $featured) {
        return self::update($id, ['is_featured' => $featured ? 1 : 0]);
    }

    public static function toggleLeadership($id, $leadership) {
        return self::update($id, ['is_leadership' => $leadership ? 1 : 0]);
    }

    /** Archive (soft-remove from public directory, record + relationships preserved). */
    public static function archive($id) {
        return self::update($id, ['status' => 'archived', 'is_public' => 0]);
    }

    public static function restore($id) {
        return self::update($id, ['status' => 'active']);
    }

    /**
     * Permanent delete. staff_programs/staff_projects rows cascade via FK;
     * departments.head_staff_id is set NULL via FK (ON DELETE SET NULL).
     */
    public static function delete($id) {
        return Database::delete('staff', 'id = ?', [(int)$id]);
    }

    public static function duplicate($id) {
        $original = self::getById($id);
        if (!$original) {
            throw new Exception('Staff member not found');
        }
        unset($original['id'], $original['created_at'], $original['updated_at'], $original['department_name'], $original['position_title']);
        $original['full_name'] = $original['full_name'] . ' (Copy)';
        $original['name'] = $original['full_name'];
        $original['slug'] = null; // force regeneration
        $original['is_featured'] = 0;
        $original['is_public'] = 0; // duplicates start hidden until reviewed
        $original['status'] = 'inactive';

        $programIds = array_column(self::getProgramsForStaff($id), 'id');
        $projectIds = array_column(self::getProjectsForStaff($id), 'id');

        return self::create($original, $programIds, $projectIds);
    }

    public static function reorder(array $orderedIds) {
        $position = 10;
        foreach ($orderedIds as $id) {
            $id = (int)$id;
            if ($id > 0) {
                Database::update('staff', ['display_order' => $position], 'id = ?', [$id]);
                $position += 10;
            }
        }
        return true;
    }

    public static function nudge($id, $direction) {
        $rows = Database::fetchAll("SELECT id FROM staff ORDER BY display_order ASC, id ASC");
        $ids = array_map('intval', array_column($rows, 'id'));
        $index = array_search((int)$id, $ids, true);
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

    // =========================================================================
    // BULK ACTIONS
    // =========================================================================

    public static function bulkSetStatus(array $ids, $status) {
        if (!in_array($status, self::STATUSES, true)) {
            throw new InvalidArgumentException('Invalid status: ' . $status);
        }
        $ids = array_filter(array_map('intval', $ids));
        foreach ($ids as $id) {
            self::update($id, ['status' => $status]);
        }
        return count($ids);
    }

    public static function bulkTogglePublic(array $ids, $public) {
        $ids = array_filter(array_map('intval', $ids));
        foreach ($ids as $id) {
            self::togglePublic($id, $public);
        }
        return count($ids);
    }

    // =========================================================================
    // CSV EXPORT (non-sensitive fields only — no phone/email)
    // =========================================================================

    public static function exportCsvRows() {
        $sql = "SELECT s.full_name, p.title AS position_title, d.name AS department_name,
                       s.status, s.is_public, s.is_leadership, s.is_featured
                FROM staff s
                LEFT JOIN departments d ON d.id = s.department_id
                LEFT JOIN staff_positions p ON p.id = s.position_id
                ORDER BY s.display_order ASC, s.full_name ASC";
        return Database::fetchAll($sql);
    }
}
