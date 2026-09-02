<?php
/**
 * Volunteer Repository
 * Handles volunteer applications data layer, status workflows, and administrative querying.
 */

class VolunteerRepository {

    const STATUSES = ['pending', 'approved', 'rejected'];

    const INTERESTS_LIST = [
        'education'    => ['en' => 'Youth Education & Tutoring', 'fr' => 'Éducation & Tutorat des Jeunes', 'icon' => 'bi-book-half'],
        'health'       => ['en' => 'Health & Mental Wellbeing', 'fr' => 'Santé & Bien-être Mental', 'icon' => 'bi-heart-pulse-fill'],
        'vocational'   => ['en' => 'Vocational Skills & Enterprise', 'fr' => 'Formation Professionnelle & Entreprise', 'icon' => 'bi-tools'],
        'peace'        => ['en' => 'Peacebuilding & Social Cohesion', 'fr' => 'Consolidation de la Paix & Cohésion', 'icon' => 'bi-peace-fill'],
        'arts_sports'  => ['en' => 'Sports, Arts & Culture', 'fr' => 'Sports, Arts & Culture', 'icon' => 'bi-trophy-fill'],
        'media_tech'   => ['en' => 'Media, Design & Communications', 'fr' => 'Médias, Design & Communications', 'icon' => 'bi-camera-reels-fill'],
        'event_coord'  => ['en' => 'Event Planning & Logistics', 'fr' => 'Organisation d\'Événements & Logistique', 'icon' => 'bi-calendar-event-fill'],
        'mentorship'   => ['en' => 'Career Guidance & Mentoring', 'fr' => 'Orientation Professionnelle & Mentorat', 'icon' => 'bi-people-fill']
    ];

    /**
     * Rate limit window in seconds per IP address to prevent spam floods.
     */
    const RATE_LIMIT_SECONDS = 45;

    /**
     * Check if a recent submission was made from the same IP address.
     */
    public static function hasRecentSubmission($ipAddress) {
        if (empty($ipAddress)) {
            return false;
        }
        // Check activity logs or recent submissions if available
        $row = Database::fetchOne(
            "SELECT id FROM activity_logs 
             WHERE action = 'volunteer_application' AND ip_address = ? AND created_at > DATE_SUB(NOW(), INTERVAL ? SECOND) 
             LIMIT 1",
            [$ipAddress, self::RATE_LIMIT_SECONDS]
        );
        return !empty($row);
    }

    /**
     * Generate a standard UUID v4 string
     */
    public static function generateUuid() {
        $data = random_bytes(16);
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40); // set version to 0100
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80); // set bits 6-7 to 10
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }

    /**
     * Create a new volunteer application
     */
    public static function create(array $data) {
        $id = !empty($data['id']) ? $data['id'] : self::generateUuid();

        $interests = $data['interests'] ?? [];
        if (is_array($interests)) {
            $interestsJson = json_encode(array_values($interests), JSON_UNESCAPED_UNICODE);
        } else {
            $interestsJson = (string)$interests;
        }

        $record = [
            'id'           => $id,
            'name'         => trim((string)($data['name'] ?? '')),
            'email'        => strtolower(trim((string)($data['email'] ?? ''))),
            'phone'        => !empty($data['phone']) ? trim((string)$data['phone']) : null,
            'interests'    => $interestsJson,
            'availability' => !empty($data['availability']) ? trim((string)$data['availability']) : null,
            'bio'          => !empty($data['bio']) ? trim((string)$data['bio']) : null,
            'status'       => in_array($data['status'] ?? '', self::STATUSES, true) ? $data['status'] : 'pending',
            'created_at'   => date('Y-m-d H:i:s'),
            'updated_at'   => date('Y-m-d H:i:s'),
        ];

        Database::insert('volunteer_applications', $record);
        return $id;
    }

    /**
     * Retrieve a single application by ID
     */
    public static function getById($id) {
        $row = Database::fetchOne("SELECT * FROM volunteer_applications WHERE id = ? LIMIT 1", [(string)$id]);
        if ($row) {
            $row['interests_array'] = self::decodeInterests($row['interests']);
        }
        return $row;
    }

    /**
     * Decode interests whether stored as JSON, comma-separated string, or plain text
     */
    public static function decodeInterests($interestsRaw) {
        if (empty($interestsRaw)) {
            return [];
        }
        if (is_array($interestsRaw)) {
            return $interestsRaw;
        }
        $decoded = json_decode($interestsRaw, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return $decoded;
        }
        // Fallback if comma separated
        return array_filter(array_map('trim', explode(',', $interestsRaw)));
    }

    /**
     * Query all applications with optional status filter and search
     */
    public static function getAll($status = null, $search = '') {
        $conditions = [];
        $params = [];

        if (!empty($status) && in_array($status, self::STATUSES, true)) {
            $conditions[] = "status = ?";
            $params[] = $status;
        }

        if (!empty($search)) {
            $conditions[] = "(name LIKE ? OR email LIKE ? OR phone LIKE ? OR availability LIKE ? OR bio LIKE ? OR interests LIKE ?)";
            $term = '%' . $search . '%';
            array_push($params, $term, $term, $term, $term, $term, $term);
        }

        $sql = "SELECT * FROM volunteer_applications";
        if ($conditions) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }
        $sql .= " ORDER BY FIELD(status, 'pending', 'approved', 'rejected'), created_at DESC";

        $rows = Database::fetchAll($sql, $params);
        foreach ($rows as &$row) {
            $row['interests_array'] = self::decodeInterests($row['interests']);
        }
        unset($row);

        return $rows;
    }

    /**
     * Get status counts
     */
    public static function countByStatus() {
        $rows = Database::fetchAll("SELECT status, COUNT(*) AS c FROM volunteer_applications GROUP BY status");
        $counts = array_fill_keys(self::STATUSES, 0);
        $total = 0;
        foreach ($rows as $r) {
            $counts[$r['status']] = (int)$r['c'];
            $total += (int)$r['c'];
        }
        $counts['total'] = $total;
        return $counts;
    }

    /**
     * Update application status
     */
    public static function updateStatus($id, $status) {
        if (!in_array($status, self::STATUSES, true)) {
            throw new InvalidArgumentException('Invalid status: ' . $status);
        }
        return Database::update('volunteer_applications', [
            'status'     => $status,
            'updated_at' => date('Y-m-d H:i:s'),
        ], 'id = ?', [(string)$id]);
    }

    /**
     * Delete an application
     */
    public static function delete($id) {
        return Database::delete('volunteer_applications', 'id = ?', [(string)$id]);
    }
}
