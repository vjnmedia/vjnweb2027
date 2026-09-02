<?php
/**
 * Media Upload & Asset Processing Service
 *
 * Handles file validation, security filtering, image optimization,
 * thumbnail generation, SVG sanitization, and duplicate detection.
 */

require_once CONFIG_DIR . '/config.php';
require_once APP_ROOT . '/repositories/SettingRepository.php';

class MediaUploadService {

    // Forbidden executable extensions
    private static $blacklistedExtensions = [
        'php', 'php3', 'php4', 'php5', 'php7', 'php8', 'phtml', 'phar',
        'cgi', 'pl', 'py', 'sh', 'bash', 'exe', 'bat', 'cmd', 'js', 'vbs',
        'msi', 'bin', 'jar', 'app', 'htaccess', 'htpasswd', 'env', 'config'
    ];

    // Allowed MIME mappings
    private static $allowedMimes = [
        // Images
        'image/jpeg' => ['type' => 'image', 'ext' => ['jpg', 'jpeg']],
        'image/png'  => ['type' => 'image', 'ext' => ['png']],
        'image/webp' => ['type' => 'image', 'ext' => ['webp']],
        'image/gif'  => ['type' => 'image', 'ext' => ['gif']],
        'image/svg+xml' => ['type' => 'image', 'ext' => ['svg']],
        // Documents
        'application/pdf' => ['type' => 'document', 'ext' => ['pdf']],
        'application/msword' => ['type' => 'document', 'ext' => ['doc']],
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => ['type' => 'document', 'ext' => ['docx']],
        'application/vnd.ms-excel' => ['type' => 'document', 'ext' => ['xls']],
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => ['type' => 'document', 'ext' => ['xlsx']],
        'application/vnd.ms-powerpoint' => ['type' => 'document', 'ext' => ['ppt']],
        'application/vnd.openxmlformats-officedocument.presentationml.presentation' => ['type' => 'document', 'ext' => ['pptx']],
        'text/plain' => ['type' => 'document', 'ext' => ['txt']],
        // Videos
        'video/mp4' => ['type' => 'video', 'ext' => ['mp4']],
        'video/webm' => ['type' => 'video', 'ext' => ['webm']],
        // Audio
        'audio/mpeg' => ['type' => 'audio', 'ext' => ['mp3']],
        'audio/wav' => ['type' => 'audio', 'ext' => ['wav']],
        'audio/x-wav' => ['type' => 'audio', 'ext' => ['wav']],
        'audio/mp4' => ['type' => 'audio', 'ext' => ['m4a']],
        'audio/x-m4a' => ['type' => 'audio', 'ext' => ['m4a']],
    ];

    /**
     * Generate standard UUID v4
     */
    public static function generateUuid(): string {
        $data = random_bytes(16);
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40); // set version to 0100
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80); // set bits 6-7 to 10
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }

    /**
     * Get maximum size allowed for file type in bytes
     */
    public static function getMaxSizeBytes(string $fileType): int {
        switch ($fileType) {
            case 'image':
                $mb = (int)getSetting('media_max_image_size_mb', 10);
                return $mb * 1024 * 1024;
            case 'document':
                $mb = (int)getSetting('media_max_document_size_mb', 25);
                return $mb * 1024 * 1024;
            case 'video':
                $mb = (int)getSetting('media_max_video_size_mb', 250);
                return $mb * 1024 * 1024;
            case 'audio':
                $mb = (int)getSetting('media_max_audio_size_mb', 50);
                return $mb * 1024 * 1024;
            default:
                return 10 * 1024 * 1024;
        }
    }

    /**
     * Validate an uploaded file structure
     */
    public static function validateFile(array $file): array {
        if (!isset($file['error']) || is_array($file['error'])) {
            return ['valid' => false, 'error' => 'Invalid upload parameters.'];
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errorMap = [
                UPLOAD_ERR_INI_SIZE   => 'The uploaded file exceeds the server upload_max_filesize limit.',
                UPLOAD_ERR_FORM_SIZE  => 'The uploaded file exceeds the MAX_FILE_SIZE directive in the form.',
                UPLOAD_ERR_PARTIAL    => 'The file was only partially uploaded. Please try again.',
                UPLOAD_ERR_NO_FILE    => 'No file was uploaded.',
                UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder on server.',
                UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk.',
                UPLOAD_ERR_EXTENSION  => 'A PHP extension stopped the file upload.',
            ];
            return ['valid' => false, 'error' => $errorMap[$file['error']] ?? 'Unknown upload error.'];
        }

        // Validate original name and extension
        $originalName = trim($file['name']);
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        if (empty($ext) || in_array($ext, self::$blacklistedExtensions, true)) {
            return ['valid' => false, 'error' => "Security alert: Files with extension '.$ext' are strictly prohibited."];
        }

        // Double extension check (e.g. image.php.jpg or image.jpg.php)
        $parts = explode('.', $originalName);
        if (count($parts) > 2) {
            foreach ($parts as $part) {
                if (in_array(strtolower($part), self::$blacklistedExtensions, true)) {
                    return ['valid' => false, 'error' => "Security alert: Prohibited executable signature detected in filename."];
                }
            }
        }

        // Validate MIME type with finfo
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);

        // Fallback for SVG if finfo returns text/plain or text/xml
        if (($mime === 'text/plain' || $mime === 'text/xml') && $ext === 'svg') {
            $mime = 'image/svg+xml';
        }

        if (!isset(self::$allowedMimes[$mime])) {
            return ['valid' => false, 'error' => "Unsupported or unsafe file MIME type ($mime)."];
        }

        $typeInfo = self::$allowedMimes[$mime];
        $fileType = $typeInfo['type'];

        if (!in_array($ext, $typeInfo['ext'], true)) {
            return ['valid' => false, 'error' => "File extension '.$ext' does not match its detected content type ($mime)."];
        }

        // Size limit check
        $maxSize = self::getMaxSizeBytes($fileType);
        if ($file['size'] > $maxSize) {
            $maxMb = round($maxSize / (1024 * 1024), 1);
            return ['valid' => false, 'error' => "File size exceeds the configured maximum limit for {$fileType}s ({$maxMb} MB)."];
        }

        // SVG security sanitization check
        if ($ext === 'svg') {
            $svgContent = file_get_contents($file['tmp_name']);
            if (self::isDangerousSvg($svgContent)) {
                return ['valid' => false, 'error' => "Security alert: SVG file contains potentially malicious scripts or embedded active content."];
            }
        }

        return [
            'valid'         => true,
            'file_type'     => $fileType,
            'mime_type'     => $mime,
            'extension'     => $ext,
            'original_name' => $originalName,
            'size'          => $file['size']
        ];
    }

    /**
     * Check if SVG content contains malicious script tags or events
     */
    private static function isDangerousSvg(string $svg): bool {
        $dangerousPatterns = [
            '/<script/i',
            '/javascript:/i',
            '/onload=/i',
            '/onclick=/i',
            '/onerror=/i',
            '/onmouseover=/i',
            '/onfocus=/i',
            '/xlink:href\s*=\s*["\']javascript:/i',
            '/<foreignObject/i',
            '/<iframe/i',
            '/<object/i',
            '/<embed/i'
        ];
        foreach ($dangerousPatterns as $pattern) {
            if (preg_match($pattern, $svg)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Process and store an uploaded file
     *
     * @param array $file $_FILES item
     * @param int|null $folderId
     * @param string|null $userId
     * @param bool $allowDuplicate
     * @return array
     */
    public static function processUpload(array $file, ?int $folderId = null, ?string $userId = null, bool $allowDuplicate = false): array {
        $validation = self::validateFile($file);
        if (!$validation['valid']) {
            return ['success' => false, 'error' => $validation['error']];
        }

        // Calculate SHA256 file hash for duplicate detection
        $fileHash = hash_file('sha256', $file['tmp_name']);

        if (!$allowDuplicate) {
            $existing = Database::fetchOne("SELECT id, uuid, original_name, file_url, thumbnail_url FROM media WHERE file_hash = ? AND deleted_at IS NULL LIMIT 1", [$fileHash]);
            if ($existing) {
                return [
                    'success' => false,
                    'status' => 'duplicate_detected',
                    'existing_media' => $existing,
                    'message' => "A similar file (\"{$existing['original_name']}\") already exists in the Media Library."
                ];
            }
        }

        // Generate partition folder: uploads/media/YYYY/MM/
        $year = date('Y');
        $month = date('m');
        $relDir = "uploads/media/{$year}/{$month}";
        $targetDir = APP_ROOT . '/' . $relDir;

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $uuid = self::generateUuid();
        $ext = $validation['extension'];
        $hexId = substr(bin2hex(random_bytes(6)), 0, 8);
        $storedName = "media_{$hexId}_" . date('Ymd_His') . '.' . $ext;
        $targetFilePath = $targetDir . '/' . $storedName;
        $relFilePath = $relDir . '/' . $storedName;

        $moved = false;
        if (is_uploaded_file($file['tmp_name'])) {
            $moved = move_uploaded_file($file['tmp_name'], $targetFilePath);
        } else {
            $moved = copy($file['tmp_name'], $targetFilePath);
        }

        if (!$moved) {
            return ['success' => false, 'error' => 'Failed to move uploaded file to destination storage.'];
        }

        chmod($targetFilePath, 0644);

        $width = null;
        $height = null;
        $thumbnailUrl = null;

        // Image optimization & thumbnail generation
        if ($validation['file_type'] === 'image' && $ext !== 'svg') {
            $imageInfo = @getimagesize($targetFilePath);
            if ($imageInfo) {
                $width = $imageInfo[0];
                $height = $imageInfo[1];

                // Generate thumbnail (400x300 max)
                $thumbName = "thumb_{$storedName}";
                $thumbPath = $targetDir . '/' . $thumbName;
                if (self::createThumbnail($targetFilePath, $thumbPath, 400, 300)) {
                    $thumbnailUrl = url("{$relDir}/{$thumbName}");
                }
            }
        }

        $fileUrl = url($relFilePath);
        if ($thumbnailUrl === null && $validation['file_type'] === 'image') {
            $thumbnailUrl = $fileUrl;
        }

        // Default title from original name
        $cleanTitle = trim(pathinfo($validation['original_name'], PATHINFO_FILENAME));
        $cleanTitle = preg_replace('/[-_]+/', ' ', $cleanTitle);
        $cleanTitle = ucwords($cleanTitle);

        // Insert into database
        $insertQuery = "INSERT INTO media (
            uuid, original_name, stored_name, file_path, file_url, thumbnail_url,
            mime_type, file_type, file_size, extension, width, height, file_hash,
            title, alt_text, folder_id, uploaded_by, created_at, updated_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())";

        Database::query($insertQuery, [
            $uuid,
            $validation['original_name'],
            $storedName,
            $relFilePath,
            $fileUrl,
            $thumbnailUrl,
            $validation['mime_type'],
            $validation['file_type'],
            $validation['size'],
            $ext,
            $width,
            $height,
            $fileHash,
            $cleanTitle,
            $cleanTitle,
            $folderId,
            $userId
        ]);

        $mediaId = (int)Database::getInstance()->lastInsertId();

        if (function_exists('logActivity')) {
            logActivity('upload', 'media', "Uploaded media asset #{$mediaId} ({$validation['original_name']})");
        }

        return [
            'success' => true,
            'id' => $mediaId,
            'media_id' => $mediaId,
            'uuid' => $uuid,
            'original_name' => $validation['original_name'],
            'file_path' => $relFilePath,
            'file_url' => $fileUrl,
            'thumbnail_url' => $thumbnailUrl,
            'file_type' => $validation['file_type'],
            'extension' => $ext,
            'width' => $width,
            'height' => $height,
            'size' => $validation['size'],
            'title' => $cleanTitle,
            'media' => [
                'id' => $mediaId,
                'uuid' => $uuid,
                'file_path' => $relFilePath,
                'file_url' => $fileUrl,
                'thumbnail_url' => $thumbnailUrl,
                'file_type' => $validation['file_type'],
                'width' => $width,
                'height' => $height,
                'original_name' => $validation['original_name'],
                'title' => $cleanTitle
            ],
            'message' => 'Media file uploaded and processed successfully.'
        ];
    }

    /**
     * Generate an image thumbnail preserving aspect ratio
     */
    public static function createThumbnail(string $sourcePath, string $destPath, int $maxWidth = 400, int $maxHeight = 300): bool {
        if (!extension_loaded('gd')) {
            return false;
        }

        $imageInfo = @getimagesize($sourcePath);
        if (!$imageInfo) {
            return false;
        }

        $srcWidth = $imageInfo[0];
        $srcHeight = $imageInfo[1];
        $mime = $imageInfo['mime'];

        switch ($mime) {
            case 'image/jpeg':
                $srcImage = @imagecreatefromjpeg($sourcePath);
                break;
            case 'image/png':
                $srcImage = @imagecreatefrompng($sourcePath);
                break;
            case 'image/webp':
                $srcImage = @imagecreatefromwebp($sourcePath);
                break;
            case 'image/gif':
                $srcImage = @imagecreatefromgif($sourcePath);
                break;
            default:
                return false;
        }

        if (!$srcImage) {
            return false;
        }

        // Calculate aspect-preserving dimensions
        $ratio = $srcWidth / $srcHeight;
        $targetWidth = $maxWidth;
        $targetHeight = (int)($maxWidth / $ratio);

        if ($targetHeight > $maxHeight) {
            $targetHeight = $maxHeight;
            $targetWidth = (int)($maxHeight * $ratio);
        }

        $destImage = imagecreatetruecolor($targetWidth, $targetHeight);

        // Alpha channel handling
        if ($mime === 'image/png' || $mime === 'image/webp' || $mime === 'image/gif') {
            imagealphablending($destImage, false);
            imagesavealpha($destImage, true);
            $transparent = imagecolorallocatealpha($destImage, 255, 255, 255, 127);
            imagefilledrectangle($destImage, 0, 0, $targetWidth, $targetHeight, $transparent);
        }

        imagecopyresampled($destImage, $srcImage, 0, 0, 0, 0, $targetWidth, $targetHeight, $srcWidth, $srcHeight);

        $saved = false;
        $ext = strtolower(pathinfo($destPath, PATHINFO_EXTENSION));
        if ($ext === 'png') {
            $saved = imagepng($destImage, $destPath, 8);
        } elseif ($ext === 'webp') {
            $saved = imagewebp($destImage, $destPath, 85);
        } else {
            $saved = imagejpeg($destImage, $destPath, 85);
        }

        imagedestroy($srcImage);
        imagedestroy($destImage);

        return $saved;
    }

    /**
     * Index an existing physical asset into the media library without duplicating physical file
     */
    public static function indexExistingAsset(string $relativePath, ?int $folderId = null): ?int {
        $cleanRel = ltrim($relativePath, '/');
        $fullPath = APP_ROOT . '/' . $cleanRel;

        if (!file_exists($fullPath) || is_dir($fullPath)) {
            return null;
        }

        $fileHash = hash_file('sha256', $fullPath);
        $existing = Database::fetchOne("SELECT id FROM media WHERE file_path = ? OR file_hash = ?", [$cleanRel, $fileHash]);
        if ($existing) {
            return (int)$existing['id'];
        }

        $originalName = basename($fullPath);
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $size = filesize($fullPath);

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($fullPath);
        if (($mime === 'text/plain' || $mime === 'text/xml') && $ext === 'svg') {
            $mime = 'image/svg+xml';
        }

        $typeInfo = self::$allowedMimes[$mime] ?? ['type' => 'other'];
        $fileType = $typeInfo['type'];

        $width = null;
        $height = null;
        if ($fileType === 'image' && $ext !== 'svg') {
            $imageInfo = @getimagesize($fullPath);
            if ($imageInfo) {
                $width = $imageInfo[0];
                $height = $imageInfo[1];
            }
        }

        $uuid = self::generateUuid();
        $fileUrl = url($cleanRel);
        $cleanTitle = trim(pathinfo($originalName, PATHINFO_FILENAME));
        $cleanTitle = preg_replace('/[-_]+/', ' ', $cleanTitle);
        $cleanTitle = ucwords($cleanTitle);

        Database::query("INSERT INTO media (
            uuid, original_name, stored_name, file_path, file_url, thumbnail_url,
            mime_type, file_type, file_size, extension, width, height, file_hash,
            title, alt_text, folder_id, is_public, created_at, updated_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, NOW(), NOW())", [
            $uuid,
            $originalName,
            $originalName,
            $cleanRel,
            $fileUrl,
            $fileUrl,
            $mime,
            $fileType,
            $size,
            $ext,
            $width,
            $height,
            $fileHash,
            $cleanTitle,
            $cleanTitle,
            $folderId
        ]);

        return (int)Database::getInstance()->lastInsertId();
    }
}
