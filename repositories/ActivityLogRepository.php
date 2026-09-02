<?php
/**
 * Activity Log Repository
 * Read access to the audit trail written by logActivity()
 */

class ActivityLogRepository {
    /**
     * Get most recent activity log entries, with the acting user's name joined in
     */
    public static function getRecent($limit = 8) {
        $sql = "SELECT al.*, p.name AS user_name
                FROM activity_logs al
                LEFT JOIN profiles p ON al.user_id = p.id
                ORDER BY al.created_at DESC
                LIMIT " . (int)$limit;
        return Database::fetchAll($sql);
    }
}
