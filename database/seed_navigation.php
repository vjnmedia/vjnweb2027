<?php
/**
 * Navigation Seeder — Vision Jeunesse Nouvelle
 * ============================================================================
 * `menu_items` exists in the schema but has always been empty — the navbar
 * has been fully hardcoded in includes/navbar.php. This seeds the "Main
 * Header Navigation" menu (menu_id 1) with rows that exactly match what's
 * currently hardcoded there (including "Gallery", which the original
 * migration 007 draft seed omitted), so switching navbar.php over to render
 * from these rows changes nothing visually until an editor edits the menu.
 *
 * The Donate button, Admin link, language switcher, and login/user menu stay
 * hardcoded — they're functional chrome, not editorial navigation content.
 *
 * Run:  php database/seed_navigation.php
 *
 * Idempotent — matches on (menu_id, parent_id, title), so re-running updates
 * rather than duplicating.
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

const MENU_ID = 1;

function upsertMenuItem(?int $parentId, string $title, string $titleFr, string $url, string $icon, int $order): int {
    $existing = Database::fetchOne(
        "SELECT id FROM menu_items WHERE menu_id = ? AND title = ? AND " . ($parentId === null ? "parent_id IS NULL" : "parent_id = ?"),
        $parentId === null ? [MENU_ID, $title] : [MENU_ID, $title, $parentId]
    );

    $data = [
        'menu_id'       => MENU_ID,
        'parent_id'     => $parentId,
        'title'         => $title,
        'title_fr'      => $titleFr,
        'url'           => $url,
        'target'        => '_self',
        'icon'          => $icon,
        'display_order' => $order,
        'is_active'     => 1,
    ];

    if ($existing) {
        Database::update('menu_items', $data, 'id = ?', [$existing['id']]);
        echo "  updated '{$title}' (#{$existing['id']}).\n";
        return (int)$existing['id'];
    }

    $id = (int)Database::insert('menu_items', $data);
    echo "  created '{$title}' (#{$id}).\n";
    return $id;
}

echo "Seeding main navigation...\n";

upsertMenuItem(null, 'Home', 'Accueil', '', 'bi-house-door', 1);

$aboutId = upsertMenuItem(null, 'About Us', 'À Propos', 'about', 'bi-info-circle', 2);
upsertMenuItem($aboutId, 'About Vision Jeunesse Nouvelle', 'À Propos de Vision Jeunesse Nouvelle', 'about', 'bi-info-circle', 1);
upsertMenuItem($aboutId, 'Our Team & Staff', 'Notre Équipe & Personnel', 'staff', 'bi-people', 2);
upsertMenuItem($aboutId, 'Our Partners & Donors', 'Nos Partenaires', 'partners', 'bi-buildings-fill', 3);
upsertMenuItem($aboutId, 'Volunteer With Us', 'Devenir Bénévole', 'volunteer', 'bi-heart', 4);

upsertMenuItem(null, 'Programs', 'Programmes', 'programs', 'bi-layers', 3);
upsertMenuItem(null, 'Events', 'Événements', 'events', 'bi-calendar-event', 4);
upsertMenuItem(null, 'News', 'Actualités', 'news', 'bi-newspaper', 5);
upsertMenuItem(null, 'Publications', 'Publications', 'publications', 'bi-file-pdf', 6);
upsertMenuItem(null, 'Gallery', 'Galerie', 'gallery', 'bi-camera-fill', 7);
upsertMenuItem(null, 'Contact', 'Contact', 'contact', 'bi-envelope', 8);

echo "Done.\n";
