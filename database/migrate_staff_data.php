<?php
/**
 * Staff Data Migration — Vision Jeunesse Nouvelle
 * ============================================================================
 * Populates the new relational structure (migration 006) from the 52
 * existing free-text `staff` rows, WITHOUT reinterpreting or correcting the
 * underlying data:
 *
 *   - department/position free text -> Department / Position rows, created
 *     VERBATIM from the distinct values actually found. No merging, no
 *     spelling correction — including known-messy values like
 *     "Finance and Administration Assistant" stored as a department for 4
 *     people. VJN can rename/reassign these through the new admin UI in
 *     seconds; this script does not get to guess their org chart for them.
 *
 *   - `name` -> `full_name` verbatim. The existing data mixes "First LAST"
 *     and "LAST First" ordering inconsistently (e.g. "Patrick NTAWUSENYURWE"
 *     vs "IRADUKUNDA  Diane"), so automatically splitting into
 *     first/middle/last would silently fabricate wrong structured data for
 *     some records. first_name/middle_name/last_name are left NULL for
 *     migrated records; new staff created going forward can use the split
 *     fields and get full_name generated automatically.
 *
 *   - is_senior_management -> is_leadership (carried forward as-is).
 *   - is_active -> status ('active' vs 'inactive').
 *   - is_public defaults to 1 (matches current behavior: every active
 *     record is public today).
 *
 * Run:  php database/migrate_staff_data.php
 * Idempotent — safe to re-run (matches departments/positions by slug,
 * staff by id).
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    die("This script must be run from the command line.\n");
}

define('APP_ROOT', dirname(__DIR__));
define('CONFIG_DIR', APP_ROOT . '/config');
define('INCLUDES_DIR', APP_ROOT . '/includes');
define('PUBLIC_DIR', APP_ROOT . '/public');
define('UPLOADS_DIR', APP_ROOT . '/uploads');

require_once CONFIG_DIR . '/config.php';

echo "VJN Staff Data Migration\n" . str_repeat('=', 66) . "\n\n";

// ── 1. Departments — one row per distinct raw value, verbatim ─────────────
$deptValues = Database::fetchAll(
    "SELECT DISTINCT department FROM staff WHERE department IS NOT NULL AND department <> '' ORDER BY department"
);

$deptMap = []; // raw text -> department id
$order = 10;
echo "Departments (from " . count($deptValues) . " distinct values found in staff.department):\n";
foreach ($deptValues as $row) {
    $name = trim($row['department']);
    $slug = slugify($name);
    $existing = Database::fetchOne("SELECT id FROM departments WHERE slug = ?", [$slug]);
    if ($existing) {
        $deptMap[$name] = (int)$existing['id'];
        printf("  = %-45s (existing, id %d)\n", $name, $existing['id']);
        continue;
    }
    $id = Database::insert('departments', [
        'name'          => $name,
        'slug'          => $slug,
        'display_order' => $order,
        'status'        => 'active',
        'created_at'    => date('Y-m-d H:i:s'),
        'updated_at'    => date('Y-m-d H:i:s'),
    ]);
    $deptMap[$name] = (int)$id;
    printf("  + %-45s (created, id %d)\n", $name, $id);
    $order += 10;
}

// ── 2. Positions — one row per distinct raw value, verbatim ───────────────
$posValues = Database::fetchAll(
    "SELECT DISTINCT position FROM staff WHERE position IS NOT NULL AND position <> '' ORDER BY position"
);

$posMap = [];
$order = 10;
echo "\nPositions (from " . count($posValues) . " distinct values found in staff.position):\n";
foreach ($posValues as $row) {
    $title = trim($row['position']);
    $slug = slugify($title);
    $existing = Database::fetchOne("SELECT id FROM staff_positions WHERE slug = ?", [$slug]);
    if ($existing) {
        $posMap[$title] = (int)$existing['id'];
        printf("  = %-45s (existing, id %d)\n", $title, $existing['id']);
        continue;
    }
    $id = Database::insert('staff_positions', [
        'title'         => $title,
        'slug'          => $slug,
        'display_order' => $order,
        'status'        => 'active',
        'created_at'    => date('Y-m-d H:i:s'),
        'updated_at'    => date('Y-m-d H:i:s'),
    ]);
    $posMap[$title] = (int)$id;
    printf("  + %-45s (created, id %d)\n", $title, $id);
    $order += 10;
}

// ── 3. Staff — link FKs, generate full_name/slug, carry forward flags ─────
$staff = Database::fetchAll("SELECT * FROM staff ORDER BY id");
$usedSlugs = [];
// Preload slugs already assigned in a previous run so a re-run doesn't
// collide with itself when appending -2/-3 suffixes.
foreach (Database::fetchAll("SELECT id, slug FROM staff WHERE slug IS NOT NULL") as $row) {
    if (!empty($row['slug'])) {
        $usedSlugs[$row['slug']] = (int)$row['id'];
    }
}

echo "\nStaff records (" . count($staff) . "):\n";
$updated = 0;
foreach ($staff as $s) {
    $fullName = trim($s['name']);
    $baseSlug = slugify($fullName);
    $slug = $baseSlug;
    $n = 2;
    while (isset($usedSlugs[$slug]) && $usedSlugs[$slug] !== (int)$s['id']) {
        $slug = $baseSlug . '-' . $n;
        $n++;
    }
    $usedSlugs[$slug] = (int)$s['id'];

    $deptId = !empty($s['department']) ? ($deptMap[trim($s['department'])] ?? null) : null;
    $posId  = !empty($s['position']) ? ($posMap[trim($s['position'])] ?? null) : null;

    $update = [
        'full_name'     => $fullName,
        'slug'          => $slug,
        'department_id' => $deptId,
        'position_id'   => $posId,
        'is_leadership' => (int)$s['is_senior_management'],
        'is_public'     => 1,
        'status'        => ((int)$s['is_active'] === 1) ? 'active' : 'inactive',
    ];

    Database::update('staff', $update, 'id = ?', [$s['id']]);
    $updated++;
    printf("  #%-3d %-32s dept=%-40s pos=%-30s slug=%s\n",
        $s['id'], $fullName,
        $s['department'] ?: '(none)',
        $s['position'] ?: '(none)',
        $slug
    );
}

echo "\n" . str_repeat('=', 66) . "\n";
echo "Departments: " . count($deptMap) . "   Positions: " . count($posMap) . "   Staff updated: $updated\n";

// ── Data-quality notes surfaced for VJN, not silently fixed ───────────────
$mojibake = Database::fetchAll("SELECT id, name FROM staff WHERE name LIKE '%?%'");
if ($mojibake) {
    echo "\nNAMES WITH LOST CHARACTERS (byte-level '?' already in the database\n";
    echo "before this migration — not recoverable by SQL; please correct via\n";
    echo "Admin -> Staff -> Edit once the correct spelling is confirmed):\n";
    foreach ($mojibake as $m) {
        printf("  #%-3d %s\n", $m['id'], $m['name']);
    }
}

echo "\nDone.\n";
