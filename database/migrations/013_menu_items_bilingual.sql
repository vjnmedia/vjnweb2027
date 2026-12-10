-- ============================================================================
-- Migration 013: Bilingual navigation menu items
-- ============================================================================
-- `menu_items` (created by 007) has no French counterpart column, unlike
-- every other editorial table in this schema (`_fr`-suffixed columns). The
-- table is currently empty — migration 007's seed INSERTs never actually
-- landed in this database — so this just adds the column ahead of a fresh
-- seed (see database/seed_navigation.php) rather than migrating real rows.
-- ============================================================================

ALTER TABLE `menu_items`
    ADD COLUMN `title_fr` VARCHAR(255) NULL DEFAULT NULL AFTER `title`;
