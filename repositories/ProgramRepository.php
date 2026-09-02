<?php
/**
 * Program Repository
 * Handles all database operations and relational queries for VJN Programs, Activities, Impacts, and Brochures.
 */

class ProgramRepository {
    /**
     * Get all published programs for public views
     */
    public static function getAllPublished() {
        $sql = "SELECT p.*, 
                       pub.document_file AS brochure_file,
                       pub.document_name AS brochure_name,
                       pub.document_size AS brochure_size,
                       pub.slug AS brochure_slug
                FROM programs p
                LEFT JOIN publications pub ON p.official_brochure_id = pub.id
                WHERE p.status = 'published'
                ORDER BY p.display_order ASC, p.id ASC";
        return Database::fetchAll($sql);
    }

    /**
     * Get all programs for Admin management with relational counts
     */
    public static function getAllForAdmin($search = null, $status = null) {
        $conditions = [];
        $params = [];

        if (!empty($status) && $status !== 'All') {
            $conditions[] = "p.status = ?";
            $params[] = $status;
        }

        if (!empty($search)) {
            $conditions[] = "(p.title LIKE ? OR p.slug LIKE ? OR p.subtitle LIKE ?)";
            $term = "%" . $search . "%";
            $params[] = $term;
            $params[] = $term;
            $params[] = $term;
        }

        $sql = "SELECT p.*,
                       pub.title AS brochure_title,
                       pub.document_file AS brochure_file,
                       (SELECT COUNT(*) FROM program_activities pa WHERE pa.program_id = p.id) AS activities_count,
                       (SELECT COUNT(*) FROM program_impacts pi WHERE pi.program_id = p.id) AS impacts_count,
                       (SELECT COUNT(*) FROM projects prj WHERE prj.program_id = p.id) AS projects_count,
                       (SELECT COUNT(*) FROM publications pb WHERE pb.program_id = p.id) AS publications_count
                FROM programs p
                LEFT JOIN publications pub ON p.official_brochure_id = pub.id";

        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }

        $sql .= " ORDER BY p.display_order ASC, p.id ASC";

        return Database::fetchAll($sql, $params);
    }

    /**
     * Get program by Slug
     */
    public static function getBySlug($slug, $publishedOnly = true) {
        $params = [$slug];
        $sql = "SELECT p.*,
                       pub.id AS brochure_id,
                       pub.title AS brochure_title,
                       pub.short_description AS brochure_description,
                       pub.document_file AS brochure_file,
                       pub.document_name AS brochure_name,
                       pub.document_size AS brochure_size,
                       pub.document_mime_type AS brochure_mime_type,
                       pub.version AS brochure_version,
                       pub.publication_date AS brochure_date,
                       pub.download_count AS brochure_downloads,
                       pub.slug AS brochure_slug
                FROM programs p
                LEFT JOIN publications pub ON p.official_brochure_id = pub.id
                WHERE p.slug = ?";

        if ($publishedOnly) {
            $sql .= " AND p.status = 'published'";
        }
        $sql .= " LIMIT 1";

        $program = Database::fetchOne($sql, $params);
        if (!$program) return null;

        // Decode JSON arrays
        $program['areas_of_work_array'] = !empty($program['areas_of_work']) ? json_decode($program['areas_of_work'], true) : [];
        $program['who_we_serve_array'] = !empty($program['who_we_serve']) ? json_decode($program['who_we_serve'], true) : [];

        return $program;
    }

    /**
     * Get program by ID
     */
    public static function getById($id) {
        $sql = "SELECT p.*,
                       pub.title AS brochure_title,
                       pub.document_file AS brochure_file
                FROM programs p
                LEFT JOIN publications pub ON p.official_brochure_id = pub.id
                WHERE p.id = ? LIMIT 1";
        $program = Database::fetchOne($sql, [$id]);
        if (!$program) return null;

        $program['areas_of_work_array'] = !empty($program['areas_of_work']) ? json_decode($program['areas_of_work'], true) : [];
        $program['who_we_serve_array'] = !empty($program['who_we_serve']) ? json_decode($program['who_we_serve'], true) : [];

        return $program;
    }

    /**
     * Get activities for a program
     */
    public static function getActivities($programId, $activeOnly = true) {
        $sql = "SELECT * FROM program_activities WHERE program_id = ?";
        if ($activeOnly) {
            $sql .= " AND is_active = 1";
        }
        $sql .= " ORDER BY display_order ASC, id ASC";
        return Database::fetchAll($sql, [$programId]);
    }

    /**
     * Get verified impact stats for a program
     */
    public static function getImpacts($programId, $activeOnly = true) {
        $sql = "SELECT * FROM program_impacts WHERE program_id = ?";
        if ($activeOnly) {
            $sql .= " AND is_active = 1";
        }
        $sql .= " ORDER BY display_order ASC, id ASC";
        return Database::fetchAll($sql, [$programId]);
    }

    /**
     * Get projects for a program
     */
    public static function getProjects($programId, $limit = 10) {
        $sql = "SELECT * FROM projects WHERE program_id = ? ORDER BY status ASC, id DESC LIMIT " . (int)$limit;
        return Database::fetchAll($sql, [$programId]);
    }

    /**
     * Get stories for a program
     */
    public static function getStories($programId, $limit = 6) {
        $sql = "SELECT * FROM stories WHERE program_id = ? AND status = 'published' ORDER BY created_at DESC LIMIT " . (int)$limit;
        return Database::fetchAll($sql, [$programId]);
    }

    /**
     * Get news for a program
     */
    public static function getNews($programId, $limit = 3) {
        $sql = "SELECT * FROM news WHERE program_id = ? AND status = 'published' ORDER BY publication_date DESC, created_at DESC LIMIT " . (int)$limit;
        return Database::fetchAll($sql, [$programId]);
    }

    /**
     * Get events for a program
     */
    public static function getEvents($programId, $limit = 3) {
        $sql = "SELECT * FROM events WHERE program_id = ? AND status = 'upcoming' ORDER BY event_date ASC LIMIT " . (int)$limit;
        return Database::fetchAll($sql, [$programId]);
    }

    /**
     * Get related publications for a program
     */
    public static function getPublications($programId, $limit = 6) {
        $sql = "SELECT p.*, pt.name AS publication_type_name
                FROM publications p
                LEFT JOIN publication_types pt ON p.publication_type_id = pt.id
                WHERE p.program_id = ? AND p.status = 'published'
                ORDER BY p.publication_date DESC, p.created_at DESC
                LIMIT " . (int)$limit;
        return Database::fetchAll($sql, [$programId]);
    }

    /**
     * Get official program brochure
     */
    public static function getBrochure($programId) {
        // First check official_brochure_id on program
        $sql = "SELECT pub.*, pt.name AS publication_type_name
                FROM programs prg
                INNER JOIN publications pub ON prg.official_brochure_id = pub.id
                LEFT JOIN publication_types pt ON pub.publication_type_id = pt.id
                WHERE prg.id = ? AND pub.status = 'published'
                LIMIT 1";
        $brochure = Database::fetchOne($sql, [$programId]);
        if ($brochure) return $brochure;

        // Fallback: lookup by Program Brochure type and program_id
        $sql = "SELECT pub.*, pt.name AS publication_type_name
                FROM publications pub
                INNER JOIN publication_types pt ON pub.publication_type_id = pt.id
                WHERE pub.program_id = ? AND pt.slug = 'program-brochure' AND pub.status = 'published'
                ORDER BY pub.publication_date DESC
                LIMIT 1";
        return Database::fetchOne($sql, [$programId]);
    }

    /**
     * Get other programs for cross-navigation
     */
    public static function getOtherPrograms($excludeId, $limit = 4) {
        $sql = "SELECT * FROM programs WHERE id != ? AND status = 'published' ORDER BY display_order ASC, id ASC LIMIT " . (int)$limit;
        return Database::fetchAll($sql, [$excludeId]);
    }

    /**
     * Create new program
     */
    public static function create($data) {
        $defaults = [
            'status' => 'draft',
            'display_order' => 0,
            'is_featured' => 0,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        $data = array_merge($defaults, $data);

        if (empty($data['slug'])) {
            $data['slug'] = slugify($data['title']);
        }

        return Database::insert('programs', $data);
    }

    /**
     * Update program
     */
    public static function update($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return Database::update('programs', $data, 'id = ?', [$id]);
    }

    /**
     * Delete program
     */
    public static function delete($id) {
        return Database::delete('programs', 'id = ?', [$id]);
    }

    /**
     * Activity Management CRUD
     */
    public static function createActivity($data) {
        $defaults = [
            'display_order' => 0,
            'is_active' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        $data = array_merge($defaults, $data);
        return Database::insert('program_activities', $data);
    }

    public static function updateActivity($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return Database::update('program_activities', $data, 'id = ?', [$id]);
    }

    public static function deleteActivity($id) {
        return Database::delete('program_activities', 'id = ?', [$id]);
    }

    /**
     * Impact Stats Management CRUD
     */
    public static function createImpact($data) {
        $defaults = [
            'display_order' => 0,
            'is_active' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        $data = array_merge($defaults, $data);
        return Database::insert('program_impacts', $data);
    }

    public static function updateImpact($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return Database::update('program_impacts', $data, 'id = ?', [$id]);
    }

    public static function deleteImpact($id) {
        return Database::delete('program_impacts', 'id = ?', [$id]);
    }

    /**
     * Set official brochure for program
     */
    public static function setBrochure($programId, $publicationId) {
        return self::update($programId, ['official_brochure_id' => $publicationId]);
    }
}
