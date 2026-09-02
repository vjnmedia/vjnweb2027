<?php
/**
 * Setting Repository
 *
 * Centralized configuration access layer for Vision Jeunesse Nouvelle.
 * Provides typed getters, in-memory caching, group management, audit logging,
 * system diagnostics, backup operations, and cache controls.
 */

declare(strict_types=1);

if (!defined('APP_ROOT')) {
    die('Configuration not loaded.');
}

class SettingRepository {

    /** @var array<string, array>|null In-memory cache of all settings */
    private static ?array $cache = null;

    /** @var array<string, mixed> Sensitive keys that must NEVER be logged or exported in plaintext */
    private static array $sensitiveKeys = [
        'smtp_password',
        'api_secret',
        'db_pass',
        'app_key',
        'secret_key'
    ];

    /**
     * Load all settings into in-memory cache
     *
     * @param bool $forceReload
     * @return array<string, array>
     */
    public static function getAll(bool $forceReload = false): array {
        if (self::$cache !== null && !$forceReload) {
            return self::$cache;
        }

        try {
            $rows = Database::fetchAll("SELECT * FROM settings ORDER BY setting_group ASC, id ASC");
            self::$cache = [];
            foreach ($rows as $row) {
                self::$cache[$row['setting_key']] = $row;
            }
            return self::$cache;
        } catch (Throwable $e) {
            error_log("SettingRepository::getAll failed: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get a setting value with automatic type casting
     *
     * @param string $key Setting key
     * @param mixed $default Fallback value if setting not found or null
     * @return mixed
     */
    public static function get(string $key, $default = null) {
        $all = self::getAll();

        if (!isset($all[$key]) || $all[$key]['setting_value'] === null) {
            return $default;
        }

        $row = $all[$key];
        $val = $row['setting_value'];
        $type = strtolower($row['setting_type'] ?? 'string');

        switch ($type) {
            case 'boolean':
            case 'bool':
                return ($val === '1' || $val === 'true' || $val === true || $val === 1);
            case 'integer':
            case 'int':
                return (int)$val;
            case 'float':
            case 'double':
                return (float)$val;
            case 'json':
            case 'array':
                $decoded = json_decode($val, true);
                return (json_last_error() === JSON_ERROR_NONE) ? $decoded : $default;
            default:
                return (string)$val;
        }
    }

    /**
     * Get all settings in a specific group
     *
     * @param string $group
     * @return array<string, mixed> Key => Typed Value
     */
    public static function getByGroup(string $group): array {
        $all = self::getAll();
        $groupSettings = [];

        foreach ($all as $key => $row) {
            if (($row['setting_group'] ?? '') === $group) {
                $groupSettings[$key] = self::get($key);
            }
        }

        return $groupSettings;
    }

    /**
     * Get all public settings (safe for frontend rendering)
     *
     * @return array<string, mixed>
     */
    public static function getPublic(): array {
        $all = self::getAll();
        $publicSettings = [];

        foreach ($all as $key => $row) {
            if (!empty($row['is_public'])) {
                $publicSettings[$key] = self::get($key);
            }
        }

        return $publicSettings;
    }

    /**
     * Set a single setting
     *
     * @param string $key
     * @param mixed $value
     * @param string|null $group
     * @param string|null $type
     * @param int|null $isPublic
     * @param string|null $updatedBy
     * @return bool
     */
    public static function set(string $key, $value, ?string $group = null, ?string $type = null, ?int $isPublic = null, ?string $updatedBy = null): bool {
        try {
            $existing = self::getAll();
            $current = $existing[$key] ?? null;

            // Format value according to type
            $storageType = $type ?? ($current['setting_type'] ?? 'string');
            $storageGroup = $group ?? ($current['setting_group'] ?? 'general');
            $storagePublic = $isPublic !== null ? $isPublic : (int)($current['is_public'] ?? 1);

            $storageValue = $value;
            if (is_bool($value)) {
                $storageValue = $value ? '1' : '0';
            } elseif (is_array($value)) {
                $storageValue = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                $storageType = 'json';
            } elseif ($value === null) {
                $storageValue = null;
            } else {
                $storageValue = (string)$value;
            }

            if ($current) {
                Database::query(
                    "UPDATE settings SET setting_value = ?, setting_type = ?, setting_group = ?, is_public = ?, updated_by = ?, updated_at = NOW() WHERE setting_key = ?",
                    [$storageValue, $storageType, $storageGroup, $storagePublic, $updatedBy, $key]
                );
            } else {
                Database::query(
                    "INSERT INTO settings (setting_key, setting_value, setting_type, setting_group, is_public, updated_by, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())",
                    [$key, $storageValue, $storageType, $storageGroup, $storagePublic, $updatedBy]
                );
            }

            self::$cache = null; // Clear cache
            return true;
        } catch (Throwable $e) {
            error_log("SettingRepository::set error for key '$key': " . $e->getMessage());
            return false;
        }
    }

    /**
     * Set multiple settings in a batch
     *
     * @param array<string, mixed> $settings
     * @param string|null $group
     * @param string|null $updatedBy
     * @return bool
     */
    public static function setMultiple(array $settings, ?string $group = null, ?string $updatedBy = null): bool {
        $db = Database::getInstance();
        $db->beginTransaction();

        try {
            foreach ($settings as $key => $value) {
                self::set($key, $value, $group, null, null, $updatedBy);
            }
            $db->commit();
            self::$cache = null;

            // Audit log
            if (function_exists('logActivity')) {
                $safeGroup = $group ? ucfirst($group) : 'General';
                logActivity('update', 'settings', "Updated {$safeGroup} settings");
            }

            return true;
        } catch (Throwable $e) {
            $db->rollBack();
            error_log("SettingRepository::setMultiple failed: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete a setting
     */
    public static function delete(string $key): bool {
        try {
            Database::query("DELETE FROM settings WHERE setting_key = ?", [$key]);
            self::$cache = null;
            return true;
        } catch (Throwable $e) {
            error_log("SettingRepository::delete failed: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Reset a specific settings group to default factory values
     */
    public static function resetGroup(string $group, ?string $updatedBy = null): bool {
        $migrationFile = APP_ROOT . '/database/migrations/007_create_settings_system.sql';
        if (!file_exists($migrationFile)) {
            return false;
        }

        try {
            // Re-run migration SQL specifically for default settings
            $sql = file_get_contents($migrationFile);
            Database::getInstance()->exec($sql);
            self::$cache = null;

            if (function_exists('logActivity')) {
                logActivity('update', 'settings', "Reset {$group} settings to defaults");
            }

            return true;
        } catch (Throwable $e) {
            error_log("SettingRepository::resetGroup failed: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Clear system cache (Opcache, settings in-memory cache, query cache)
     */
    public static function clearSystemCache(): array {
        $results = [
            'opcache_cleared' => false,
            'memory_cleared' => true,
            'temporary_files_cleared' => 0,
            'timestamp' => date('Y-m-d H:i:s')
        ];

        // Clear PHP in-memory cache
        self::$cache = null;

        // Clear Zend OPcache if enabled
        if (function_exists('opcache_reset')) {
            try {
                $results['opcache_cleared'] = @opcache_reset();
            } catch (Throwable $e) {
                $results['opcache_cleared'] = false;
            }
        }

        if (function_exists('logActivity')) {
            logActivity('clear', 'cache', 'System and application cache cleared');
        }

        return $results;
    }

    /**
     * Create a secure database backup (.sql) in uploads/backups/
     */
    public static function createBackup(): array {
        $backupDir = APP_ROOT . '/uploads/backups';
        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0750, true);
        }

        // Protect directory with .htaccess
        $htaccess = $backupDir . '/.htaccess';
        if (!file_exists($htaccess)) {
            file_put_contents($htaccess, "Order Allow,Deny\nDeny from all\n");
        }

        $filename = 'vjn_backup_' . date('Y-m-d_His') . '_' . bin2hex(random_bytes(4)) . '.sql';
        $filepath = $backupDir . '/' . $filename;

        try {
            $pdo = Database::getInstance();
            $tables = [];
            $stmt = $pdo->query("SHOW TABLES");
            while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
                $tables[] = $row[0];
            }

            $handle = fopen($filepath, 'w');
            if (!$handle) {
                throw new Exception("Unable to open backup file for writing: $filepath");
            }

            fwrite($handle, "-- ========================================================\n");
            fwrite($handle, "-- Vision Jeunesse Nouvelle (VJN) CMS Database Backup\n");
            fwrite($handle, "-- Generated: " . date('Y-m-d H:i:s') . "\n");
            fwrite($handle, "-- Database: " . DB_NAME . "\n");
            fwrite($handle, "-- ========================================================\n\n");
            fwrite($handle, "SET FOREIGN_KEY_CHECKS=0;\n");
            fwrite($handle, "SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';\n");
            fwrite($handle, "SET NAMES utf8mb4;\n\n");

            foreach ($tables as $table) {
                // Table schema
                $createStmt = $pdo->query("SHOW CREATE TABLE `{$table}`");
                $createRow = $createStmt->fetch(PDO::FETCH_NUM);
                fwrite($handle, "\n-- --------------------------------------------------------\n");
                fwrite($handle, "-- Table structure for `{$table}`\n");
                fwrite($handle, "-- --------------------------------------------------------\n");
                fwrite($handle, "DROP TABLE IF EXISTS `{$table}`;\n");
                fwrite($handle, $createRow[1] . ";\n\n");

                // Table data
                $rowsStmt = $pdo->query("SELECT * FROM `{$table}`");
                $rows = $rowsStmt->fetchAll(PDO::FETCH_ASSOC);

                if (!empty($rows)) {
                    fwrite($handle, "-- Dumping data for table `{$table}`\n");
                    foreach ($rows as $row) {
                        $keys = array_keys($row);
                        $escapedKeys = array_map(fn($k) => "`" . str_replace("`", "``", $k) . "`", $keys);
                        $escapedValues = array_map(function($val) use ($pdo) {
                            if ($val === null) return "NULL";
                            return $pdo->quote((string)$val);
                        }, array_values($row));

                        $sqlLine = "INSERT INTO `{$table}` (" . implode(", ", $escapedKeys) . ") VALUES (" . implode(", ", $escapedValues) . ");\n";
                        fwrite($handle, $sqlLine);
                    }
                    fwrite($handle, "\n");
                }
            }

            fwrite($handle, "SET FOREIGN_KEY_CHECKS=1;\n");
            fclose($handle);

            $filesize = filesize($filepath);

            if (function_exists('logActivity')) {
                logActivity('create', 'backup', "Created database backup: {$filename} (" . readableFileSize($filesize) . ")");
            }

            return [
                'success' => true,
                'filename' => $filename,
                'filesize' => $filesize,
                'formatted_size' => readableFileSize($filesize),
                'created_at' => date('Y-m-d H:i:s')
            ];
        } catch (Throwable $e) {
            if (file_exists($filepath)) {
                @unlink($filepath);
            }
            error_log("Database backup error: " . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * List all existing backups
     */
    public static function listBackups(): array {
        $backupDir = APP_ROOT . '/uploads/backups';
        if (!is_dir($backupDir)) {
            return [];
        }

        $files = glob($backupDir . '/*.sql');
        $backups = [];

        foreach ($files as $file) {
            $filename = basename($file);
            $size = filesize($file);
            $mtime = filemtime($file);

            $backups[] = [
                'filename' => $filename,
                'filepath' => $file,
                'size' => $size,
                'formatted_size' => readableFileSize($size),
                'created_at' => date('Y-m-d H:i:s', $mtime),
                'timestamp' => $mtime
            ];
        }

        // Sort latest first
        usort($backups, fn($a, $b) => $b['timestamp'] <=> $a['timestamp']);
        return $backups;
    }

    /**
     * Delete a backup file
     */
    public static function deleteBackup(string $filename): bool {
        // Sanitize filename to prevent path traversal
        $safeName = basename($filename);
        if ($safeName !== $filename || !str_ends_with($safeName, '.sql')) {
            return false;
        }

        $filepath = APP_ROOT . '/uploads/backups/' . $safeName;
        if (file_exists($filepath)) {
            $deleted = @unlink($filepath);
            if ($deleted && function_exists('logActivity')) {
                logActivity('delete', 'backup', "Deleted database backup: {$safeName}");
            }
            return $deleted;
        }
        return false;
    }

    /**
     * Get system environment and server diagnostics
     */
    public static function getDiagnostics(): array {
        $pdo = Database::getInstance();
        $mysqlVersion = 'Unknown';
        try {
            $mysqlVersion = $pdo->query("SELECT VERSION()")->fetchColumn() ?: 'Unknown';
        } catch (Throwable $e) {}

        $opcacheEnabled = function_exists('opcache_get_status') && !empty(opcache_get_status(false));

        return [
            'php_version' => PHP_VERSION,
            'mysql_version' => $mysqlVersion,
            'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? php_uname('s'),
            'os' => PHP_OS,
            'timezone' => date_default_timezone_get(),
            'upload_max_filesize' => ini_get('upload_max_filesize'),
            'post_max_size' => ini_get('post_max_size'),
            'memory_limit' => ini_get('memory_limit'),
            'max_execution_time' => ini_get('max_execution_time') . 's',
            'opcache_enabled' => $opcacheEnabled,
            'extensions' => [
                'pdo_mysql' => extension_loaded('pdo_mysql'),
                'mbstring' => extension_loaded('mbstring'),
                'gd' => extension_loaded('gd'),
                'curl' => extension_loaded('curl'),
                'openssl' => extension_loaded('openssl'),
                'json' => extension_loaded('json'),
                'fileinfo' => extension_loaded('fileinfo'),
            ],
            'storage_writable' => [
                'uploads' => is_writable(APP_ROOT . '/uploads'),
                'uploads/backups' => is_writable(APP_ROOT . '/uploads/backups'),
                'logs' => is_writable(APP_ROOT . '/logs'),
            ]
        ];
    }
}
