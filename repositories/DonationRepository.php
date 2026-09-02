<?php
/**
 * Donation Repository
 * Handles donation records, statistics, and transaction tracking
 */

class DonationRepository {
    /**
     * Get all donations with pagination and filters
     */
    public static function getAll($limit = 50, $offset = 0, $status = null) {
        $conditions = [];
        $params = [];

        if (!empty($status)) {
            $conditions[] = "status = ?";
            $params[] = $status;
        }

        $sql = "SELECT * FROM donations";
        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }
        $sql .= " ORDER BY created_at DESC LIMIT ? OFFSET ?";
        $params[] = (int)$limit;
        $params[] = (int)$offset;

        return Database::fetchAll($sql, $params);
    }

    /**
     * Get donation by ID
     */
    public static function getById($id) {
        $sql = "SELECT * FROM donations WHERE id = ? LIMIT 1";
        return Database::fetchOne($sql, [$id]);
    }

    /**
     * Get donation by transaction ID
     */
    public static function getByTransactionId($transactionId) {
        $sql = "SELECT * FROM donations WHERE transaction_id = ? LIMIT 1";
        return Database::fetchOne($sql, [$transactionId]);
    }

    /**
     * Create a new donation record
     */
    public static function create($data) {
        if (empty($data['id'])) {
            $data['id'] = sprintf(
                '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
                mt_rand(0, 0xffff), mt_rand(0, 0xffff),
                mt_rand(0, 0xffff),
                mt_rand(0, 0x0fff) | 0x4000,
                mt_rand(0, 0x3fff) | 0x8000,
                mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
            );
        }

        if (empty($data['created_at'])) {
            $data['created_at'] = date('Y-m-d H:i:s');
        }

        Database::insert('donations', $data);
        return $data['id'];
    }

    /**
     * Update donation status or transaction reference
     */
    public static function update($id, $data) {
        return Database::update('donations', $data, 'id = ?', [$id]);
    }

    /**
     * Get donation summary statistics
     */
    public static function getStats() {
        $totalSql = "SELECT SUM(amount) as total_raised, COUNT(*) as total_donations FROM donations WHERE status = 'completed'";
        $completed = Database::fetchOne($totalSql) ?: ['total_raised' => 0, 'total_donations' => 0];

        $pendingSql = "SELECT COUNT(*) as pending_count FROM donations WHERE status = 'pending'";
        $pending = Database::fetchOne($pendingSql);

        $monthSql = "SELECT SUM(amount) as month_raised FROM donations WHERE status = 'completed' AND MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE())";
        $month = Database::fetchOne($monthSql);

        return [
            'total_raised' => (float)($completed['total_raised'] ?? 0),
            'total_donations' => (int)($completed['total_donations'] ?? 0),
            'pending_count' => (int)($pending['pending_count'] ?? 0),
            'month_raised' => (float)($month['month_raised'] ?? 0),
            'beneficiaries_reached' => 1250,
            'programs_funded' => 6
        ];
    }
}
