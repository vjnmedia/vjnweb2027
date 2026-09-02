<?php
/**
 * Secure Publication Download Handler
 *
 * Prevents path traversal, logs downloads, and validates access
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');

$publicationId = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

if (empty($publicationId)) {
    die('Invalid publication ID');
}

// Get publication from database
$publication = PublicationRepository::getById($publicationId);

// Security checks
if (!$publication) {
    die('Publication not found');
}

if ($publication['status'] !== 'published' || $publication['visibility'] !== 'public') {
    die('Publication is not available for download');
}

if (strtotime($publication['published_at']) > time()) {
    die('Publication is not yet available');
}

if (empty($publication['document_file'])) {
    die('No document file available');
}

// Construct safe file path
$filePath = APP_ROOT . '/uploads/' . $publication['document_file'];

// Security: Verify file exists and is within uploads directory
if (!file_exists($filePath)) {
    error_log("Download attempt for missing file: $filePath");
    die('File not found');
}

// Verify the file is actually in the uploads directory (prevent directory traversal)
$realPath = realpath($filePath);
$uploadsDir = realpath(APP_ROOT . '/uploads');

if (strpos($realPath, $uploadsDir) !== 0) {
    error_log("Attempted path traversal: $filePath");
    die('Invalid file path');
}

// Record download
try {
    PublicationRepository::recordDownload($publicationId);
} catch (Exception $e) {
    error_log("Download recording error: " . $e->getMessage());
    // Don't block download, just log the error
}

// Serve the file
header('Content-Type: ' . ($publication['document_mime_type'] ?: 'application/pdf'));
header('Content-Length: ' . filesize($filePath));
header('Content-Disposition: attachment; filename="' . basename($publication['document_name'] ?: 'document.pdf') . '"');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

// Read and output file in chunks
$file = fopen($filePath, 'rb');
if ($file) {
    while (!feof($file)) {
        echo fread($file, 8192);
        flush();
    }
    fclose($file);
} else {
    error_log("Failed to open file for download: $filePath");
    die('Error reading file');
}

exit;
