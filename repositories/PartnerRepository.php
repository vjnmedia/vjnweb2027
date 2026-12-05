<?php
/**
 * Partner Repository
 * Handles partner organizations database operations
 */

class PartnerRepository {
    /**
     * Get all partners with optional category filter
     */
    public static function getAll($activeOnly = true, $category = null) {
        $conditions = [];
        $params = [];

        if ($activeOnly) {
            $conditions[] = "is_active = 1";
        }

        if (!empty($category) && $category !== 'All') {
            $conditions[] = "category = ?";
            $params[] = $category;
        }

        $sql = "SELECT * FROM partners";
        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }
        $sql .= " ORDER BY display_order ASC, name ASC";

        return Database::fetchAll($sql, $params);
    }

    /**
     * Get list of partner categories
     */
    public static function getCategories() {
        $sql = "SELECT DISTINCT category FROM partners WHERE is_active = 1 AND category IS NOT NULL AND category != '' ORDER BY category ASC";
        $results = Database::fetchAll($sql);
        return array_column($results, 'category');
    }

    /**
     * Get partners for home page or footer preview
     */
    public static function getFeatured($limit = 12) {
        $sql = "SELECT * FROM partners WHERE is_active = 1 AND (category != 'Past Partners' OR category IS NULL) AND logo IS NOT NULL AND logo != '' ORDER BY display_order ASC, id ASC LIMIT " . (int)$limit;
        return Database::fetchAll($sql);
    }

    /**
     * Get partner by ID
     */
    public static function getById($id) {
        $sql = "SELECT * FROM partners WHERE id = ? LIMIT 1";
        return Database::fetchOne($sql, [$id]);
    }
}
