<?php
/**
 * API: Internal Link Search
 * Powers the admin Link Picker — searches across internal Pages, Programs,
 * News, Publications, Gallery albums and Events so an editor can select a
 * real destination instead of hand-typing (and possibly breaking) a URL.
 */

header('Content-Type: application/json');

require_once dirname(dirname(dirname(__DIR__))) . '/config/config.php';

if (!isLoggedIn() || !canEdit()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Unauthorized access.']);
    exit;
}

$q = trim($_GET['q'] ?? '');
$typeFilter = trim($_GET['type'] ?? '');
$limitPerType = $typeFilter ? 20 : 6;

function matches($haystack, $needle) {
    return $needle === '' || stripos((string)$haystack, $needle) !== false;
}

$results = [];

// Internal Pages (published only — a link to a draft would 404 for visitors)
if (!$typeFilter || $typeFilter === 'pages') {
    $pages = PageRepository::getAllForAdmin($q, 'published');
    foreach (array_slice($pages, 0, $limitPerType) as $p) {
        $results[] = ['type' => 'Page', 'label' => $p['title'], 'sublabel' => '/' . $p['slug'], 'url' => $p['slug']];
    }
}

// Programs
if ((!$typeFilter || $typeFilter === 'programs') && class_exists('ProgramRepository')) {
    $items = array_filter(ProgramRepository::getAllPublished(), fn($p) => matches($p['title'], $q));
    foreach (array_slice(array_values($items), 0, $limitPerType) as $p) {
        $results[] = ['type' => 'Program', 'label' => $p['title'], 'sublabel' => '/programs/' . $p['slug'], 'url' => 'programs/' . $p['slug']];
    }
}

// News articles
if ((!$typeFilter || $typeFilter === 'news') && class_exists('NewsRepository')) {
    $items = NewsRepository::getPublished(1, $limitPerType, $q);
    foreach ($items as $n) {
        $results[] = ['type' => 'News', 'label' => $n['title'], 'sublabel' => '/news/' . $n['slug'], 'url' => 'news/' . $n['slug']];
    }
}

// Publications
if ((!$typeFilter || $typeFilter === 'publications') && class_exists('PublicationRepository')) {
    $items = PublicationRepository::getPublished(1, $limitPerType, ['search' => $q]);
    foreach ($items as $pub) {
        $results[] = ['type' => 'Publication', 'label' => $pub['title'], 'sublabel' => '/publications/' . $pub['slug'], 'url' => 'publications/' . $pub['slug']];
    }
}

// Gallery albums
if ((!$typeFilter || $typeFilter === 'gallery') && class_exists('GalleryRepository')) {
    $items = GalleryRepository::getAllPublished(1, $limitPerType, null, null, $q);
    foreach ($items as $g) {
        $results[] = ['type' => 'Gallery', 'label' => $g['title'], 'sublabel' => '/gallery/' . $g['slug'], 'url' => 'gallery/' . $g['slug']];
    }
}

// Events
if ((!$typeFilter || $typeFilter === 'events') && class_exists('EventRepository')) {
    $items = array_filter(
        array_merge(EventRepository::getUpcoming(50), EventRepository::getPast(50)),
        fn($e) => matches($e['title'], $q)
    );
    foreach (array_slice(array_values($items), 0, $limitPerType) as $e) {
        $slug = $e['slug'] ?: $e['id'];
        $results[] = ['type' => 'Event', 'label' => $e['title'], 'sublabel' => '/events/' . $slug, 'url' => 'events/' . $slug];
    }
}

echo json_encode(['success' => true, 'results' => $results]);
