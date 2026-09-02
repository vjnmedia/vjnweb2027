<?php
/**
 * Program Brochure Download Handler
 * Routes /programs/{slug}/brochure directly to PDF stream — no redirect chain.
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');

$programSlug = $id ?? $_GET['slug'] ?? '';
if (empty($programSlug)) {
    redirect('programs');
}

$program = ProgramRepository::getBySlug($programSlug, true);
if (!$program) {
    redirect('programs');
}

$brochure = ProgramRepository::getBrochure($program['id']);
if (!$brochure || empty($brochure['document_file'])) {
    $_SESSION['flash_warning'] = 'The official brochure for this program will be available soon.';
    redirect('programs/' . $program['slug']);
}

// ── Resolve file path (same dual-path logic as publication-download-by-id.php) ──
$storedPath  = $brochure['document_file'];
$realFilePath = false;

if (strpos($storedPath, 'assets/') === 0) {
    // Static file living inside public/assets/
    $publicBase = realpath(PUBLIC_DIR);
    $candidate  = realpath($publicBase . DIRECTORY_SEPARATOR . $storedPath);
    if ($candidate !== false && strpos($candidate, $publicBase) === 0) {
        $realFilePath = $candidate;
    }
} else {
    // Uploaded file inside uploads/publications/
    $uploadsBase = realpath(APP_ROOT . '/uploads/publications');
    if ($uploadsBase !== false) {
        $candidate = realpath($uploadsBase . DIRECTORY_SEPARATOR . basename($storedPath));
        if ($candidate !== false && strpos($candidate, $uploadsBase) === 0) {
            $realFilePath = $candidate;
        }
    }
}

if ($realFilePath === false || !is_file($realFilePath)) {
    // File path stored but not on disk — fall back to direct asset URL
    header('Location: ' . url($storedPath), true, 302);
    exit;
}

// ── Block executables ──
$ext = strtolower(pathinfo($realFilePath, PATHINFO_EXTENSION));
$blockedExts = ['php', 'php3', 'php4', 'php5', 'phtml', 'phar', 'cgi', 'pl', 'exe', 'sh', 'bat', 'cmd', 'asp', 'aspx'];
if (in_array($ext, $blockedExts)) {
    http_response_code(403);
    die('Access denied.');
}

// ── Increment download counter ──
try {
    if (!empty($brochure['id'])) {
        PublicationRepository::recordDownload((int)$brochure['id']);
    }
} catch (Exception $e) {
    error_log("Brochure download count error: " . $e->getMessage());
}

// ── Build safe download filename ──
$downloadName = !empty($brochure['document_name'])
    ? preg_replace('/[^A-Za-z0-9._-]/', '-', $brochure['document_name'])
    : 'VJN-' . $program['slug'] . '-brochure.pdf';

$mime     = $brochure['document_mime_type'] ?: 'application/pdf';
$fileSize = filesize($realFilePath);

// ── Stream file ──
if (ob_get_level()) ob_end_clean();

header('Content-Type: ' . $mime);
header('Content-Disposition: attachment; filename="' . $downloadName . '"');
header('Content-Length: ' . $fileSize);
header('Cache-Control: no-cache, must-revalidate');
header('Pragma: no-cache');
header('X-Content-Type-Options: nosniff');

$handle = fopen($realFilePath, 'rb');
if ($handle === false) {
    http_response_code(500);
    die('Unable to read document.');
}

while (!feof($handle)) {
    echo fread($handle, 8192);
    flush();
}
fclose($handle);
exit;
