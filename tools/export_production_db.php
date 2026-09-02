<?php
/**
 * Production Database Export Utility
 * Generates a complete, single-file SQL dump ready for import on cPanel phpMyAdmin or MySQL CLI.
 */

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/config/database.php';

$pdo = Database::getInstance();
$outputFile = dirname(__DIR__) . '/database/vjn_production_complete.sql';

echo "Exporting database tables to: {$outputFile}\n";

$tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);

$sqlDump = "-- ============================================================================\n";
$sqlDump .= "-- Vision Jeunesse Nouvelle - Production Database Dump\n";
$sqlDump .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
$sqlDump .= "-- Compatibility: MySQL 5.7+ / MariaDB 10.3+ / MySQL 8.0+\n";
$sqlDump .= "-- ============================================================================\n\n";

$sqlDump .= "SET FOREIGN_KEY_CHECKS = 0;\n";
$sqlDump .= "SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';\n";
$sqlDump .= "SET time_zone = '+00:00';\n\n";
$sqlDump .= "/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;\n";
$sqlDump .= "/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;\n";
$sqlDump .= "/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;\n";
$sqlDump .= "/*!40101 SET NAMES utf8mb4 */;\n\n";

foreach ($tables as $table) {
    echo "Processing table: {$table}...\n";

    // Drop table if exists
    $sqlDump .= "-- ----------------------------------------------------------------------------\n";
    $sqlDump .= "-- Table structure for table `{$table}`\n";
    $sqlDump .= "-- ----------------------------------------------------------------------------\n";
    $sqlDump .= "DROP TABLE IF EXISTS `{$table}`;\n";

    // Create table statement
    $createStmt = $pdo->query("SHOW CREATE TABLE `{$table}`")->fetch(PDO::FETCH_ASSOC);
    $createSql = $createStmt['Create Table'] ?? '';
    
    // Ensure CREATE TABLE uses IF NOT EXISTS and utf8mb4
    $createSql = str_replace('CREATE TABLE', 'CREATE TABLE IF NOT EXISTS', $createSql);
    $sqlDump .= $createSql . ";\n\n";

    // Table rows
    $rows = $pdo->query("SELECT * FROM `{$table}`")->fetchAll(PDO::FETCH_ASSOC);
    if (!empty($rows)) {
        $sqlDump .= "-- Dumping data for table `{$table}` (" . count($rows) . " rows)\n";
        $columns = array_keys($rows[0]);
        $escapedCols = array_map(function($c) { return "`" . str_replace("`", "``", $c) . "`"; }, $columns);
        $colList = implode(', ', $escapedCols);

        // Chunk inserts for optimal memory and packet size
        $chunks = array_chunk($rows, 100);
        foreach ($chunks as $chunk) {
            $valueStrings = [];
            foreach ($chunk as $row) {
                $escapedVals = [];
                foreach ($columns as $col) {
                    $val = $row[$col];
                    if ($val === null) {
                        $escapedVals[] = 'NULL';
                    } elseif (is_numeric($val) && !preg_match('/^0\d+/', (string)$val)) {
                        $escapedVals[] = $val;
                    } else {
                        $escapedVals[] = $pdo->quote($val);
                    }
                }
                $valueStrings[] = "(" . implode(', ', $escapedVals) . ")";
            }
            $sqlDump .= "INSERT INTO `{$table}` ({$colList}) VALUES\n" . implode(",\n", $valueStrings) . ";\n";
        }
        $sqlDump .= "\n";
    }
}

$sqlDump .= "SET FOREIGN_KEY_CHECKS = 1;\n\n";
$sqlDump .= "/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;\n";
$sqlDump .= "/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;\n";
$sqlDump .= "/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;\n";

file_put_contents($outputFile, $sqlDump);

$sizeMb = round(filesize($outputFile) / 1024 / 1024, 2);
echo "\n[SUCCESS] Production SQL dump created at {$outputFile} ({$sizeMb} MB, " . count($tables) . " tables).\n";
