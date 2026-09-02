<?php
/**
 * File Upload Handler
 *
 * Handles file uploads with validation, sanitization, and safe storage.
 */

require_once CONFIG_DIR . '/config.php';

/**
 * Validate uploaded file
 *
 * @param array $file $_FILES['fieldname'] array
 * @param array $options Array of validation options:
 *   - 'maxSize': Maximum file size in bytes
 *   - 'allowedMimes': Array of allowed MIME types
 *   - 'allowedExts': Array of allowed extensions
 * @return array|null Error message on failure, null on success
 */
function validateUploadedFile($file, $options = []) {
    // Check for upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors = [
            UPLOAD_ERR_INI_SIZE => 'File is too large (server limit)',
            UPLOAD_ERR_FORM_SIZE => 'File is too large (form limit)',
            UPLOAD_ERR_PARTIAL => 'File upload was incomplete',
            UPLOAD_ERR_NO_FILE => 'No file was uploaded',
            UPLOAD_ERR_NO_TMP_DIR => 'No temporary directory available',
            UPLOAD_ERR_CANT_WRITE => 'Could not write file to disk',
            UPLOAD_ERR_EXTENSION => 'File upload blocked by PHP extension',
        ];
        return $errors[$file['error']] ?? 'Unknown upload error';
    }

    // Validate file size
    $maxSize = $options['maxSize'] ?? UPLOAD_MAX_SIZE_IMAGE;
    if ($file['size'] > $maxSize) {
        return 'File is too large (maximum ' . readableFileSize($maxSize) . ')';
    }

    // Validate MIME type
    $allowedMimes = $options['allowedMimes'] ?? ['image/jpeg', 'image/png', 'image/webp'];
    $fileMime = mime_content_type($file['tmp_name']);
    if (!in_array($fileMime, $allowedMimes)) {
        return 'File type is not allowed. Allowed types: ' . implode(', ', $allowedMimes);
    }

    // Validate extension
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowedExts = $options['allowedExts'] ?? ['jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($ext, $allowedExts)) {
        return 'File extension is not allowed. Allowed extensions: ' . implode(', ', $allowedExts);
    }

    return null;
}

/**
 * Handle image upload with optional resizing
 *
 * @param array $file $_FILES['fieldname'] array
 * @param string $bucket Destination bucket name (e.g., 'slider', 'events')
 * @param array $options Validation and processing options
 * @return array Result: ['success' => bool, 'path' => string, 'url' => string, 'error' => string]
 */
function handleImageUpload($file, $bucket = 'images', $options = []) {
    // Set defaults
    $options = array_merge([
        'maxSize' => UPLOAD_MAX_SIZE_IMAGE,
        'allowedMimes' => ['image/jpeg', 'image/png', 'image/webp', 'image/gif'],
        'allowedExts' => ['jpg', 'jpeg', 'png', 'webp', 'gif'],
    ], $options);

    // Validate file
    $error = validateUploadedFile($file, $options);
    if ($error) {
        return ['success' => false, 'error' => $error];
    }

    // Create upload directory if needed
    $uploadDir = UPLOADS_DIR . '/' . $bucket;
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    // Generate safe filename
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $filename = md5(uniqid()) . '.' . $ext;
    $filepath = $uploadDir . '/' . $filename;

    // Move uploaded file
    if (!move_uploaded_file($file['tmp_name'], $filepath)) {
        return ['success' => false, 'error' => 'Failed to save file'];
    }

    // Set proper permissions
    chmod($filepath, 0644);

    // Generate URL
    $url = uploadUrl($bucket, $filename);

    return [
        'success' => true,
        'filename' => $filename,
        'path' => $filepath,
        'url' => $url,
    ];
}

/**
 * Handle document upload (PDF, DOC, etc.)
 *
 * @param array $file $_FILES['fieldname'] array
 * @param string $bucket Destination bucket name
 * @return array Result array
 */
function handleDocumentUpload($file, $bucket = 'documents') {
    $options = [
        'maxSize' => 20971520, // 20MB
        'allowedMimes' => ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'],
        'allowedExts' => ['pdf', 'doc', 'docx', 'xls', 'xlsx'],
    ];

    return handleImageUpload($file, $bucket, $options);
}

/**
 * Handle resume upload
 *
 * @param array $file $_FILES['fieldname'] array
 * @return array Result array
 */
function handleResumeUpload($file) {
    $options = [
        'maxSize' => UPLOAD_MAX_SIZE_RESUME,
        'allowedMimes' => ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
        'allowedExts' => ['pdf', 'doc', 'docx'],
    ];

    return handleImageUpload($file, 'resumes', $options);
}

/**
 * Handle a staff portrait upload.
 *
 * Restricted to the exact formats the staff module allows (JPG/PNG/WEBP —
 * no GIF, no SVG), then capped to a sane max size so a raw 10+ MB phone
 * photo doesn't ship to every visitor of the staff directory.
 *
 * @param array $file $_FILES['fieldname'] array
 * @return array ['success'=>bool, 'path'=>string relative to uploads/, 'error'=>string]
 */
function handleStaffPhotoUpload($file) {
    $result = handleImageUpload($file, 'staff', [
        'maxSize'      => UPLOAD_MAX_SIZE_IMAGE,
        'allowedMimes' => ['image/jpeg', 'image/png', 'image/webp'],
        'allowedExts'  => ['jpg', 'jpeg', 'png', 'webp'],
    ]);

    if (!empty($result['success'])) {
        resizeImage($result['path'], 800, 800);
        // Store the path relative to uploads/, matching the convention
        // media_url()/staffPhotoUrl() expect for anything not a bare legacy
        // filename.
        $result['stored'] = 'uploads/staff/' . $result['filename'];
    }

    return $result;
}

/**
 * Delete uploaded file
 *
 * @param string $filename Filename to delete
 * @param string $bucket Bucket name
 * @return bool Success
 */
function deleteUploadedFile($filename, $bucket = 'images') {
    $filepath = UPLOADS_DIR . '/' . $bucket . '/' . basename($filename);

    // Prevent directory traversal attacks
    $realpath = realpath($filepath);
    $uploadDir = realpath(UPLOADS_DIR . '/' . $bucket);

    if ($realpath === false || strpos($realpath, $uploadDir) !== 0) {
        return false;
    }

    if (file_exists($filepath)) {
        return unlink($filepath);
    }

    return false;
}

/**
 * Resize image to fit dimensions (maintaining aspect ratio)
 * Requires GD library
 *
 * @param string $filepath Path to image file
 * @param int $maxWidth Maximum width
 * @param int $maxHeight Maximum height
 * @return bool Success
 */
function resizeImage($filepath, $maxWidth, $maxHeight) {
    if (!extension_loaded('gd')) {
        error_log('GD library not available for image resizing');
        return false;
    }

    if (!file_exists($filepath)) {
        return false;
    }

    $ext = strtolower(pathinfo($filepath, PATHINFO_EXTENSION));

    // Load image based on type
    switch ($ext) {
        case 'jpg':
        case 'jpeg':
            $image = imagecreatefromjpeg($filepath);
            break;
        case 'png':
            $image = imagecreatefrompng($filepath);
            break;
        case 'webp':
            $image = imagecreatefromwebp($filepath);
            break;
        case 'gif':
            $image = imagecreatefromgif($filepath);
            break;
        default:
            return false;
    }

    if (!$image) {
        return false;
    }

    $width = imagesx($image);
    $height = imagesy($image);

    // Calculate new dimensions
    $ratio = $width / $height;
    $newWidth = $maxWidth;
    $newHeight = (int)($maxWidth / $ratio);

    if ($newHeight > $maxHeight) {
        $newHeight = $maxHeight;
        $newWidth = (int)($maxHeight * $ratio);
    }

    // Create resized image
    $resized = imagecreatetruecolor($newWidth, $newHeight);

    // Preserve transparency for PNG
    if ($ext === 'png' || $ext === 'gif') {
        imagealphablending($resized, false);
        imagesavealpha($resized, true);
        $transparent = imagecolorallocatealpha($resized, 255, 255, 255, 127);
        imagefill($resized, 0, 0, $transparent);
    }

    imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

    // Save resized image
    switch ($ext) {
        case 'jpg':
        case 'jpeg':
            imagejpeg($resized, $filepath, 90);
            break;
        case 'png':
            imagepng($resized, $filepath, 9);
            break;
        case 'webp':
            imagewebp($resized, $filepath, 90);
            break;
        case 'gif':
            imagegif($resized, $filepath);
            break;
    }

    imagedestroy($image);
    imagedestroy($resized);

    return true;
}

/**
 * Convert image to WebP format
 * Requires GD library with WebP support
 *
 * @param string $filepath Path to image file
 * @param int $quality WebP quality (1-100)
 * @return string|null Path to new WebP file or null on failure
 */
function convertToWebP($filepath, $quality = 80) {
    if (!extension_loaded('gd') || !function_exists('imagewebp')) {
        return null;
    }

    if (!file_exists($filepath)) {
        return null;
    }

    $ext = strtolower(pathinfo($filepath, PATHINFO_EXTENSION));

    // Load image
    switch ($ext) {
        case 'jpg':
        case 'jpeg':
            $image = imagecreatefromjpeg($filepath);
            break;
        case 'png':
            $image = imagecreatefrompng($filepath);
            break;
        case 'gif':
            $image = imagecreatefromgif($filepath);
            break;
        case 'webp':
            return $filepath; // Already WebP
        default:
            return null;
    }

    if (!$image) {
        return null;
    }

    // Generate WebP filename
    $webpPath = pathinfo($filepath, PATHINFO_DIRNAME) . '/' . pathinfo($filepath, PATHINFO_FILENAME) . '.webp';

    // Save as WebP
    if (imagewebp($image, $webpPath, $quality)) {
        imagedestroy($image);
        return $webpPath;
    }

    imagedestroy($image);
    return null;
}

/**
 * Clean up old temporary files
 */
function cleanupOldUploads($bucket = 'images', $ageInDays = 30) {
    $uploadDir = UPLOADS_DIR . '/' . $bucket;
    if (!is_dir($uploadDir)) {
        return;
    }

    $cutoffTime = time() - ($ageInDays * 86400);

    $files = scandir($uploadDir);
    foreach ($files as $file) {
        if ($file === '.' || $file === '..') {
            continue;
        }

        $filepath = $uploadDir . '/' . $file;
        if (is_file($filepath) && filemtime($filepath) < $cutoffTime) {
            unlink($filepath);
        }
    }
}
