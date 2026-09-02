-- ============================================================================
-- Migration 004: Realign activity_logs with the application's identity table
-- ============================================================================
-- activity_logs was created against the vestigial `users` table (INT ids),
-- but every authentication path in the application resolves identities from
-- `profiles` (VARCHAR(36) UUID ids). Every audit write therefore failed:
-- the UUID could not be coerced into `user_id INT UNSIGNED`, and the foreign
-- key to users(id) could not be satisfied.
--
-- This migration repoints the audit trail at `profiles` and adds the
-- `entity_type` column the application code writes to.
--
-- Safe to re-run.
-- ============================================================================

-- 1. Drop the foreign key to the vestigial users table --------------------
SET @fk := (
    SELECT CONSTRAINT_NAME
    FROM information_schema.KEY_COLUMN_USAGE
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'activity_logs'
      AND COLUMN_NAME = 'user_id'
      AND REFERENCED_TABLE_NAME IS NOT NULL
    LIMIT 1
);
SET @sql := IF(@fk IS NULL,
    'SELECT "no FK to drop"',
    CONCAT('ALTER TABLE `activity_logs` DROP FOREIGN KEY `', @fk, '`'));
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;

-- 2. Discard rows seeded against the old INT user ids ----------------------
--    (3 stale seed rows; they reference users(id)=1, which is not a profile)
DELETE FROM `activity_logs`
WHERE `user_id` IS NOT NULL
  AND CAST(`user_id` AS CHAR) NOT IN (SELECT `id` FROM `profiles`);

-- 3. Widen user_id to hold a profiles UUID --------------------------------
ALTER TABLE `activity_logs`
    MODIFY COLUMN `user_id` VARCHAR(36) NULL;

-- 4. Add entity_type, which the application writes but the table lacked ----
SET @col := (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'activity_logs'
      AND COLUMN_NAME = 'entity_type'
);
SET @sql := IF(@col > 0,
    'SELECT "entity_type already present"',
    'ALTER TABLE `activity_logs` ADD COLUMN `entity_type` VARCHAR(100) NULL AFTER `action`');
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;

-- 5. Allow anonymous (pre-authentication) audit rows ----------------------
--    Failed logins have no user_id but are the most important thing to audit.
ALTER TABLE `activity_logs`
    MODIFY COLUMN `action` VARCHAR(50) NOT NULL,
    MODIFY COLUMN `description` VARCHAR(255) NULL;

-- 6. Re-establish referential integrity against profiles ------------------
ALTER TABLE `activity_logs`
    ADD CONSTRAINT `fk_activity_logs_profile`
    FOREIGN KEY (`user_id`) REFERENCES `profiles` (`id`) ON DELETE SET NULL;

-- 7. Index the column the code filters on ---------------------------------
SET @idx := (
    SELECT COUNT(*) FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'activity_logs'
      AND INDEX_NAME = 'idx_entity_type'
);
SET @sql := IF(@idx > 0,
    'SELECT "idx_entity_type already present"',
    'CREATE INDEX `idx_entity_type` ON `activity_logs` (`entity_type`)');
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;
