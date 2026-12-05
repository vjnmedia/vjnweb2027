<?php
/**
 * Menu Repository
 * Backs the site's main navigation (`menus` / `menu_items`). Only one menu
 * ("Main Header Navigation", id 1) exists in this phase — the Donate button,
 * admin link, language switcher, and login/user menu in the navbar stay
 * hardcoded, since they're functional chrome rather than editorial content.
 */

if (!defined('APP_ROOT')) {
    die('Configuration not loaded.');
}

class MenuRepository {

    const MAIN_MENU_ID = 1;

    /** Flat list for the admin list view, parents before their children. */
    public static function getAllFlat($menuId = self::MAIN_MENU_ID) {
        $rows = Database::fetchAll(
            "SELECT * FROM menu_items WHERE menu_id = ? ORDER BY parent_id IS NOT NULL, parent_id ASC, display_order ASC, id ASC",
            [$menuId]
        );
        // Re-sort so each parent is immediately followed by its own children,
        // rather than all top-level rows then all children in id order.
        $byParent = [];
        foreach ($rows as $row) {
            $byParent[$row['parent_id'] ?? 0][] = $row;
        }
        $ordered = [];
        $walk = function ($parentId) use (&$walk, &$byParent, &$ordered) {
            foreach ($byParent[$parentId] ?? [] as $row) {
                $ordered[] = $row;
                $walk($row['id']);
            }
        };
        $walk(0);
        return $ordered;
    }

    /** Nested tree (top-level items with a `children` array) for public rendering. */
    public static function getTree($menuId = self::MAIN_MENU_ID, $activeOnly = true) {
        $sql = "SELECT * FROM menu_items WHERE menu_id = ?" . ($activeOnly ? " AND is_active = 1" : "") . " ORDER BY display_order ASC, id ASC";
        $rows = Database::fetchAll($sql, [$menuId]);

        $childrenByParent = [];
        foreach ($rows as $row) {
            if (!empty($row['parent_id'])) {
                $childrenByParent[$row['parent_id']][] = $row;
            }
        }

        $tree = [];
        foreach ($rows as $row) {
            if (empty($row['parent_id'])) {
                $row['children'] = $childrenByParent[$row['id']] ?? [];
                $tree[] = $row;
            }
        }
        return $tree;
    }

    public static function getById($id) {
        return Database::fetchOne("SELECT * FROM menu_items WHERE id = ? LIMIT 1", [(int)$id]);
    }

    /** Top-level items only, for the admin "parent" picker (no nested dropdowns). */
    public static function getTopLevel($menuId = self::MAIN_MENU_ID) {
        return Database::fetchAll(
            "SELECT * FROM menu_items WHERE menu_id = ? AND parent_id IS NULL ORDER BY display_order ASC, id ASC",
            [$menuId]
        );
    }

    public static function create($data) {
        $data['menu_id'] = $data['menu_id'] ?? self::MAIN_MENU_ID;
        if (empty($data['display_order'])) {
            $data['display_order'] = self::nextOrder($data['menu_id'], $data['parent_id'] ?? null);
        }
        return (int)Database::insert('menu_items', $data);
    }

    public static function update($id, $data) {
        return Database::update('menu_items', $data, 'id = ?', [(int)$id]);
    }

    public static function delete($id) {
        return Database::delete('menu_items', 'id = ?', [(int)$id]);
    }

    public static function toggleActive($id) {
        $item = self::getById($id);
        if (!$item) {
            return false;
        }
        return Database::update('menu_items', ['is_active' => $item['is_active'] ? 0 : 1], 'id = ?', [(int)$id]);
    }

    public static function nextOrder($menuId, $parentId = null) {
        $sql = "SELECT COALESCE(MAX(display_order), -1) + 1 AS next FROM menu_items WHERE menu_id = ? AND " . ($parentId ? "parent_id = ?" : "parent_id IS NULL");
        $params = $parentId ? [$menuId, $parentId] : [$menuId];
        $row = Database::fetchOne($sql, $params);
        return (int)($row['next'] ?? 0);
    }

    /** Move an item one place up or down among its siblings (same parent). */
    public static function nudge($id, $direction) {
        $item = self::getById($id);
        if (!$item) {
            return false;
        }
        $siblings = Database::fetchAll(
            "SELECT id FROM menu_items WHERE menu_id = ? AND " . ($item['parent_id'] ? "parent_id = ?" : "parent_id IS NULL") . " ORDER BY display_order ASC, id ASC",
            $item['parent_id'] ? [$item['menu_id'], $item['parent_id']] : [$item['menu_id']]
        );
        $ids = array_column($siblings, 'id');
        $index = array_search((int)$id, array_map('intval', $ids), true);
        if ($index === false) {
            return false;
        }
        $swapWith = $direction === 'up' ? $index - 1 : $index + 1;
        if ($swapWith < 0 || $swapWith >= count($ids)) {
            return false;
        }
        [$ids[$index], $ids[$swapWith]] = [$ids[$swapWith], $ids[$index]];
        $position = 0;
        foreach ($ids as $itemId) {
            Database::update('menu_items', ['display_order' => $position], 'id = ?', [$itemId]);
            $position++;
        }
        return true;
    }
}
