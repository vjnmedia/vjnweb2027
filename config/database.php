<?php
/**
 * Database Connection & PDO Factory
 *
 * Provides PDO instance for database operations.
 * All queries use prepared statements to prevent SQL injection.
 */

class Database {
    private static $instance = null;
    private $pdo = null;
    private $lastError = null;

    /**
     * Private constructor - use getInstance() instead
     */
    private function __construct() {
        $this->connect();
    }

    /**
     * Establish database connection
     */
    private function connect() {
        try {
            $this->pdo = new PDO(
                DB_DSN,
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES " . DB_CHARSET,
                ]
            );

            // Synchronize MySQL session timezone with PHP's active timezone
            try {
                $tzNow = new DateTime('now', new DateTimeZone(date_default_timezone_get() ?: 'UTC'));
                $tzOffset = $tzNow->format('P');
                $this->pdo->exec("SET time_zone = '{$tzOffset}'");
            } catch (Throwable $tzEx) {
                // Silently fallback if host restricts session timezone
            }
        } catch (PDOException $e) {
            $this->lastError = $e->getMessage();
            error_log("Database connection error: " . $e->getMessage());

            if (!empty($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false) {
                http_response_code(500);
                header('Content-Type: application/json');
                echo json_encode(['error' => 'Database connection failed. Check your configuration.']);
                exit;
            }

            http_response_code(503);
            ?>
            <!DOCTYPE html>
            <html lang="en">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Database Connection — Vision Jeunesse Nouvelle</title>
                <style>
                    body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: #f8fafc; color: #1e293b; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; padding: 20px; box-sizing: border-box; }
                    .card { background: white; border: 1px solid #e2e8f0; border-radius: 16px; padding: 40px; max-width: 540px; width: 100%; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05); text-align: center; }
                    .icon { color: #dc2626; margin-bottom: 16px; }
                    h2 { margin: 0 0 10px 0; color: #0f172a; font-size: 1.4rem; font-weight: 700; }
                    p { color: #64748b; line-height: 1.6; margin: 0 0 20px 0; font-size: 0.95rem; }
                    .btn { display: inline-block; background: #0d47a1; color: white; padding: 10px 24px; border-radius: 50px; text-decoration: none; font-weight: 500; font-size: 0.9rem; }
                    .details { background: #fef2f2; border: 1px solid #fee2e2; padding: 12px; border-radius: 8px; font-family: monospace; font-size: 0.85rem; color: #991b1b; text-align: left; margin-bottom: 20px; word-break: break-all; }
                </style>
            </head>
            <body>
                <div class="card">
                    <div class="icon">
                        <svg width="48" height="48" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                            <path d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 4.995z"/>
                        </svg>
                    </div>
                    <h2>Database Connection Error</h2>
                    <p>The system was unable to establish a connection to MySQL. Please verify your database credentials in <code>.env</code> or run the update diagnostics tool.</p>
                    <?php if (defined('APP_DEBUG') && APP_DEBUG): ?>
                        <div class="details"><?= htmlspecialchars($e->getMessage()) ?></div>
                    <?php endif; ?>
                    <div>
                        <a href="./update-check.php" class="btn">Run Diagnostics (update-check.php)</a>
                    </div>
                </div>
            </body>
            </html>
            <?php
            exit;
        }
    }

    /**
     * Get singleton PDO instance
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance->getPDO();
    }

    /**
     * Get PDO object
     */
    public function getPDO() {
        if ($this->pdo === null) {
            $this->connect();
        }
        return $this->pdo;
    }

    /**
     * Execute prepared statement
     *
     * @param string $sql SQL query with ? or :param placeholders
     * @param array $params Parameter values to bind
     * @return PDOStatement
     */
    public static function query($sql, $params = []) {
        try {
            $pdo = self::getInstance();
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            error_log("Query error: " . $e->getMessage() . " | SQL: $sql");
            throw $e;
        }
    }

    /**
     * Fetch single row
     */
    public static function fetchOne($sql, $params = []) {
        $stmt = self::query($sql, $params);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Fetch all rows
     */
    public static function fetchAll($sql, $params = []) {
        $stmt = self::query($sql, $params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Fetch single column value
     */
    public static function fetchColumn($sql, $params = [], $columnIndex = 0) {
        $stmt = self::query($sql, $params);
        return $stmt->fetchColumn($columnIndex);
    }

    /**
     * Insert record
     *
     * @return int Last insert ID
     */
    public static function insert($table, $data) {
        $columns = array_keys($data);
        $placeholders = array_fill(0, count($columns), '?');

        $sql = sprintf(
            "INSERT INTO %s (%s) VALUES (%s)",
            $table,
            implode(', ', $columns),
            implode(', ', $placeholders)
        );

        $stmt = self::query($sql, array_values($data));
        return self::getInstance()->lastInsertId();
    }

    /**
     * Update record
     *
     * @return int Number of affected rows
     */
    public static function update($table, $data, $where, $whereParams = []) {
        $set = [];
        foreach ($data as $column => $value) {
            $set[] = "$column = ?";
        }

        $sql = sprintf(
            "UPDATE %s SET %s WHERE %s",
            $table,
            implode(', ', $set),
            $where
        );

        $params = array_merge(array_values($data), $whereParams);
        $stmt = self::query($sql, $params);
        return $stmt->rowCount();
    }

    /**
     * Delete record
     *
     * @return int Number of affected rows
     */
    public static function delete($table, $where, $params = []) {
        $sql = "DELETE FROM $table WHERE $where";
        $stmt = self::query($sql, $params);
        return $stmt->rowCount();
    }

    /**
     * Count records
     */
    public static function count($table, $where = null, $params = []) {
        $sql = "SELECT COUNT(*) FROM $table";
        if ($where) {
            $sql .= " WHERE $where";
        }
        return (int) self::fetchColumn($sql, $params);
    }

    /**
     * Begin transaction
     */
    public static function beginTransaction() {
        return self::getInstance()->beginTransaction();
    }

    /**
     * Commit transaction
     */
    public static function commit() {
        return self::getInstance()->commit();
    }

    /**
     * Rollback transaction
     */
    public static function rollback() {
        return self::getInstance()->rollback();
    }

    /**
     * Get last error
     */
    public function getLastError() {
        return $this->lastError;
    }
}

// Allow direct instantiation via Database::getInstance()
return Database::class;
