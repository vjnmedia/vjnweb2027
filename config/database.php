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
            die("Database connection failed. Please check your configuration.");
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
