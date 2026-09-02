<?php
/**
 * Contact Repository
 * Handles public contact-form submissions and their admin inbox workflow.
 */

class ContactRepository {

    const STATUSES = ['new', 'read', 'replied', 'archived'];

    const SUBJECTS = ['general', 'partnership', 'feedback', 'volunteer', 'other'];

    /**
     * How many seconds must pass before the same IP can submit again.
     * Blocks accidental double-clicks and crude spam floods without
     * requiring a CAPTCHA for a legitimate visitor.
     */
    const RATE_LIMIT_SECONDS = 60;

    /**
     * True if this IP submitted a message within the rate-limit window.
     */
    public static function hasRecentSubmission($ipAddress) {
        if (empty($ipAddress)) {
            return false;
        }
        $row = Database::fetchOne(
            "SELECT id FROM contact_messages
             WHERE ip_address = ? AND created_at > DATE_SUB(NOW(), INTERVAL ? SECOND)
             LIMIT 1",
            [$ipAddress, self::RATE_LIMIT_SECONDS]
        );
        return !empty($row);
    }

    public static function create(array $data) {
        $data = array_merge([
            'status'     => 'new',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ], $data);

        return Database::insert('contact_messages', $data);
    }

    public static function getById($id) {
        return Database::fetchOne("SELECT * FROM contact_messages WHERE id = ? LIMIT 1", [(int)$id]);
    }

    public static function getAllForAdmin($status = null, $search = '') {
        $conditions = [];
        $params = [];

        if (!empty($status) && in_array($status, self::STATUSES, true)) {
            $conditions[] = "status = ?";
            $params[] = $status;
        }

        if (!empty($search)) {
            $conditions[] = "(name LIKE ? OR email LIKE ? OR subject LIKE ? OR message LIKE ?)";
            $term = '%' . $search . '%';
            array_push($params, $term, $term, $term, $term);
        }

        $sql = "SELECT * FROM contact_messages";
        if ($conditions) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }
        $sql .= " ORDER BY FIELD(status, 'new', 'read', 'replied', 'archived'), created_at DESC";

        return Database::fetchAll($sql, $params);
    }

    public static function countByStatus() {
        $rows = Database::fetchAll("SELECT status, COUNT(*) AS c FROM contact_messages GROUP BY status");
        $counts = array_fill_keys(self::STATUSES, 0);
        $total = 0;
        foreach ($rows as $r) {
            $counts[$r['status']] = (int)$r['c'];
            $total += (int)$r['c'];
        }
        $counts['all'] = $total;
        return $counts;
    }

    public static function updateStatus($id, $status) {
        if (!in_array($status, self::STATUSES, true)) {
            throw new InvalidArgumentException('Invalid status: ' . $status);
        }
        return Database::update('contact_messages', [
            'status'     => $status,
            'updated_at' => date('Y-m-d H:i:s'),
        ], 'id = ?', [(int)$id]);
    }

    public static function delete($id) {
        return Database::delete('contact_messages', 'id = ?', [(int)$id]);
    }
}
