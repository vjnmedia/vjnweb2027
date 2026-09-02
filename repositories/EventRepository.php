<?php
/**
 * Event Repository
 * Handles event calendar & listings database operations
 */

class EventRepository {
    /**
     * Get upcoming events
     */
    public static function getUpcoming($limit = 20) {
        $today = date('Y-m-d');
        $sql = "SELECT * FROM events
                WHERE (event_date >= ? OR status = 'upcoming')
                AND status != 'past' AND status != 'cancelled'
                ORDER BY event_date ASC, start_time ASC
                LIMIT " . (int)$limit;
        return Database::fetchAll($sql, [$today]);
    }

    /**
     * Get past events
     */
    public static function getPast($limit = 20) {
        $today = date('Y-m-d');
        $sql = "SELECT * FROM events
                WHERE event_date < ? OR status = 'past'
                ORDER BY event_date DESC, start_time DESC
                LIMIT " . (int)$limit;
        return Database::fetchAll($sql, [$today]);
    }

    /**
     * Get featured events
     */
    public static function getFeatured($limit = 3) {
        $today = date('Y-m-d');
        $sql = "SELECT * FROM events
                WHERE (event_date >= ? OR status = 'upcoming')
                AND status != 'past'
                ORDER BY event_date ASC
                LIMIT " . (int)$limit;
        return Database::fetchAll($sql, [$today]);
    }

    /**
     * Get single event by slug
     */
    public static function getBySlug($slug) {
        $sql = "SELECT * FROM events WHERE slug = ? LIMIT 1";
        return Database::fetchOne($sql, [$slug]);
    }

    /**
     * Get single event by ID
     */
    public static function getById($id) {
        $sql = "SELECT * FROM events WHERE id = ? LIMIT 1";
        return Database::fetchOne($sql, [$id]);
    }

    /**
     * Get event counts by status
     */
    public static function getStats() {
        $row = Database::fetchOne(
            "SELECT COUNT(*) AS total,
                    SUM(status = 'upcoming') AS upcoming,
                    SUM(status = 'past') AS past,
                    SUM(status = 'cancelled') AS cancelled
             FROM events"
        );
        return [
            'total'     => (int)($row['total'] ?? 0),
            'upcoming'  => (int)($row['upcoming'] ?? 0),
            'past'      => (int)($row['past'] ?? 0),
            'cancelled' => (int)($row['cancelled'] ?? 0),
        ];
    }
}
