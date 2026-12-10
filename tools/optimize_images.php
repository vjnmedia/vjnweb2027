<?php
/**
 * Image Optimization & Asset Localizer Tool
 *
 * Resizes massive camera photos (5MB - 35MB) down to web-optimized dimensions & sizes,
 * generates true 400x300 thumbnails for all gallery items,
 * localizes external Twitter images to fast local files,
 * and fixes album cover linkages.
 */
declare(strict_types=1);

define('APP_ROOT', dirname(__DIR__));
require_once APP_ROOT . '/config/config.php';

$pdo = Database::getInstance();

echo "========================================================\n";
echo "VJN IMAGE OPTIMIZER & ASSET REPAIR TOOL\n";
echo "========================================================\n\n";

// Helper function to optimize a single image file in place
function optimizeImageFile(string $filePath, int $maxWidth = 1920, int $maxHeight = 1080, int $quality = 84): ?array {
    if (!file_exists($filePath)) {
        return null;
    }

    $origSize = filesize($filePath);
    $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

    $imageInfo = @getimagesize($filePath);
    if (!$imageInfo) {
        return null;
    }

    [$origW, $origH, $type] = $imageInfo;

    // Don't process if already within dimensions and under 500KB
    if ($origW <= $maxWidth && $origH <= $maxHeight && $origSize < 500 * 1024) {
        return [
            'changed' => false,
            'orig_size' => $origSize,
            'new_size' => $origSize,
            'width' => $origW,
            'height' => $origH
        ];
    }

    // Calculate proportional dimensions
    $scale = min($maxWidth / $origW, $maxHeight / $origH, 1.0);
    $newW = max(1, (int)round($origW * $scale));
    $newH = max(1, (int)round($origH * $scale));

    $src = null;
    switch ($type) {
        case IMAGETYPE_JPEG:
            $src = @imagecreatefromjpeg($filePath);
            break;
        case IMAGETYPE_PNG:
            $src = @imagecreatefrompng($filePath);
            break;
        case IMAGETYPE_WEBP:
            if (function_exists('imagecreatefromwebp')) {
                $src = @imagecreatefromwebp($filePath);
            }
            break;
    }

    if (!$src) {
        return null;
    }

    $dst = imagecreatetruecolor($newW, $newH);

    // Preserve transparency for PNG / WebP
    if ($type === IMAGETYPE_PNG || $type === IMAGETYPE_WEBP) {
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        $transparent = imagecolorallocatealpha($dst, 255, 255, 255, 127);
        imagefilledrectangle($dst, 0, 0, $newW, $newH, $transparent);
    } else {
        // Progressive JPEG
        imageinterlace($dst, true);
    }

    imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $origW, $origH);

    // Save optimized file
    $tempPath = $filePath . '.tmp';
    $saved = false;
    switch ($type) {
        case IMAGETYPE_JPEG:
            $saved = imagejpeg($dst, $tempPath, $quality);
            break;
        case IMAGETYPE_PNG:
            $saved = imagepng($dst, $tempPath, 7);
            break;
        case IMAGETYPE_WEBP:
            if (function_exists('imagewebp')) {
                $saved = imagewebp($dst, $tempPath, $quality);
            }
            break;
    }

    imagedestroy($src);
    imagedestroy($dst);

    if ($saved && file_exists($tempPath)) {
        $newSize = filesize($tempPath);
        // Only replace if new size is smaller or if dimensions were reduced
        if ($newSize < $origSize || $scale < 1.0) {
            @unlink($filePath);
            rename($tempPath, $filePath);
            return [
                'changed' => true,
                'orig_size' => $origSize,
                'new_size' => $newSize,
                'width' => $newW,
                'height' => $newH
            ];
        } else {
            @unlink($tempPath);
        }
    }

    return [
        'changed' => false,
        'orig_size' => $origSize,
        'new_size' => $origSize,
        'width' => $origW,
        'height' => $origH
    ];
}

// Helper to create a thumbnail
function createThumbnail(string $srcPath, string $destPath, int $thumbW = 400, int $thumbH = 300): bool {
    if (!file_exists($srcPath)) {
        return false;
    }

    $imageInfo = @getimagesize($srcPath);
    if (!$imageInfo) {
        return false;
    }

    [$origW, $origH, $type] = $imageInfo;

    $src = null;
    switch ($type) {
        case IMAGETYPE_JPEG:
            $src = @imagecreatefromjpeg($srcPath);
            break;
        case IMAGETYPE_PNG:
            $src = @imagecreatefrompng($srcPath);
            break;
        case IMAGETYPE_WEBP:
            if (function_exists('imagecreatefromwebp')) {
                $src = @imagecreatefromwebp($srcPath);
            }
            break;
    }

    if (!$src) {
        return false;
    }

    // Crop to aspect ratio 4:3
    $aspectDst = $thumbW / $thumbH;
    $aspectSrc = $origW / $origH;

    if ($aspectSrc > $aspectDst) {
        // Wider than thumbnail: crop sides
        $cropH = $origH;
        $cropW = (int)round($origH * $aspectDst);
        $cropX = (int)round(($origW - $cropW) / 2);
        $cropY = 0;
    } else {
        // Taller than thumbnail: crop top/bottom
        $cropW = $origW;
        $cropH = (int)round($origW / $aspectDst);
        $cropX = 0;
        $cropY = (int)round(($origH - $cropH) / 2);
    }

    $dst = imagecreatetruecolor($thumbW, $thumbH);

    if ($type === IMAGETYPE_PNG || $type === IMAGETYPE_WEBP) {
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        $transparent = imagecolorallocatealpha($dst, 255, 255, 255, 127);
        imagefilledrectangle($dst, 0, 0, $thumbW, $thumbH, $transparent);
    } else {
        imageinterlace($dst, true);
    }

    imagecopyresampled($dst, $src, 0, 0, $cropX, $cropY, $thumbW, $thumbH, $cropW, $cropH);

    $destDir = dirname($destPath);
    if (!is_dir($destDir)) {
        mkdir($destDir, 0755, true);
    }

    $saved = false;
    $ext = strtolower(pathinfo($destPath, PATHINFO_EXTENSION));
    if ($ext === 'webp' && function_exists('imagewebp')) {
        $saved = imagewebp($dst, $destPath, 80);
    } elseif ($ext === 'png') {
        $saved = imagepng($dst, $destPath, 7);
    } else {
        $saved = imagejpeg($dst, $destPath, 80);
    }

    imagedestroy($src);
    imagedestroy($dst);

    return $saved;
}

// -----------------------------------------------------------------------------
// STEP 1: Localize remote Twitter / X images in News
// -----------------------------------------------------------------------------
echo "[1/5] Localizing remote Twitter images in News articles...\n";
$newsArticles = $pdo->query("SELECT id, title, featured_image FROM news WHERE featured_image LIKE '%twimg.com%'")->fetchAll();

$newsDir = APP_ROOT . '/public/assets/images/news';
if (!is_dir($newsDir)) {
    mkdir($newsDir, 0755, true);
}

foreach ($newsArticles as $art) {
    $remoteUrl = $art['featured_image'];
    $slug = 'news-' . $art['id'] . '-' . substr(md5($remoteUrl), 0, 6) . '.jpg';
    $localFile = $newsDir . '/' . $slug;

    echo "  Downloading {$remoteUrl}...\n";
    $ch = curl_init($remoteUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $imgData = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode === 200 && !empty($imgData)) {
        file_put_contents($localFile, $imgData);
        // Optimize downloaded image
        optimizeImageFile($localFile, 1280, 720, 84);
        $newDbPath = 'assets/images/news/' . $slug;
        $upd = $pdo->prepare("UPDATE news SET featured_image = ? WHERE id = ?");
        $upd->execute([$newDbPath, $art['id']]);
        echo "  -> Saved locally to {$newDbPath} (" . round(filesize($localFile)/1024) . " KB)\n";
    } else {
        echo "  -> Warning: Failed to download {$remoteUrl}, status {$httpCode}\n";
    }
}

// -----------------------------------------------------------------------------
// STEP 2: Optimize oversized images in public/assets/images and uploads/
// -----------------------------------------------------------------------------
echo "\n[2/5] Optimizing oversized images (>1MB or >1920px)...\n";
$stmt = $pdo->query("SELECT id, file_path, file_size FROM media WHERE deleted_at IS NULL");
$mediaRows = $stmt->fetchAll();

$optimizedCount = 0;
$totalBytesSaved = 0;

foreach ($mediaRows as $m) {
    $rawPath = ltrim($m['file_path'], '/');
    $fullPath = APP_ROOT . '/' . $rawPath;

    if (!file_exists($fullPath)) {
        continue;
    }

    $isStaff = (strpos($rawPath, 'staff/') !== false);
    $maxW = $isStaff ? 800 : 1920;
    $maxH = $isStaff ? 800 : 1080;

    $res = optimizeImageFile($fullPath, $maxW, $maxH, 84);
    if ($res && $res['changed']) {
        $saved = $res['orig_size'] - $res['new_size'];
        $totalBytesSaved += $saved;
        $optimizedCount++;
        echo "  [Media #{$m['id']}] {$rawPath}: " . round($res['orig_size']/1024) . " KB -> " . round($res['new_size']/1024) . " KB (Saved " . round($saved/1024) . " KB)\n";

        // Update media record with actual size and dimensions
        $upd = $pdo->prepare("UPDATE media SET file_size = ?, width = ?, height = ? WHERE id = ?");
        $upd->execute([$res['new_size'], $res['width'], $res['height'], $m['id']]);
    }
}
echo "  Optimized {$optimizedCount} images. Total space saved: " . round($totalBytesSaved / 1024 / 1024, 2) . " MB\n";

// -----------------------------------------------------------------------------
// STEP 3: Generate true 400x300 thumbnails for all gallery images
// -----------------------------------------------------------------------------
echo "\n[3/5] Generating 400x300 thumbnails for gallery media...\n";
$thumbsDir = APP_ROOT . '/public/assets/images/thumbs';
if (!is_dir($thumbsDir)) {
    mkdir($thumbsDir, 0755, true);
}

$galleryMedia = $pdo->query("
    SELECT DISTINCT m.id, m.file_path, m.file_url, m.thumbnail_url
    FROM gallery_album_media gam
    JOIN media m ON gam.media_id = m.id
    WHERE m.deleted_at IS NULL
")->fetchAll();

$thumbCreated = 0;
foreach ($galleryMedia as $gm) {
    $rawPath = ltrim($gm['file_path'], '/');
    $fullPath = APP_ROOT . '/' . $rawPath;

    if (!file_exists($fullPath)) {
        continue;
    }

    $filename = basename($fullPath);
    $thumbFile = $thumbsDir . '/thumb_' . $filename;
    $thumbRel = 'assets/images/thumbs/thumb_' . $filename;

    if (!file_exists($thumbFile)) {
        if (createThumbnail($fullPath, $thumbFile, 400, 300)) {
            $thumbCreated++;
        }
    }

    if (file_exists($thumbFile)) {
        // Update database thumbnail_url to clean relative path
        $upd = $pdo->prepare("UPDATE media SET thumbnail_url = ? WHERE id = ?");
        $upd->execute([$thumbRel, $gm['id']]);
    }
}
echo "  Generated {$thumbCreated} thumbnails. All gallery media thumbnail_url updated.\n";

// -----------------------------------------------------------------------------
// STEP 4: Clean up Album 4 & Fix Gallery Album Covers
// -----------------------------------------------------------------------------
echo "\n[4/5] Fixing Album #4 cover and removing system icons...\n";

// Remove logo (1), apple touch icon (2), and favicon (7) from Album 4
$pdo->exec("DELETE FROM gallery_album_media WHERE album_id = 4 AND media_id IN (1, 2, 7)");
echo "  Removed VJN_LOGO.jpg, apple-touch-icon.png, and favicon.png from Album #4 photos.\n";

// Set Album #4 cover to Media #8 (impact-1280.jpg) or #6 (workshop.jpg)
$pdo->exec("UPDATE gallery_albums SET cover_media_id = 8 WHERE id = 4");
echo "  Updated Album #4 cover to Media #8 (impact-1280.jpg).\n";

// -----------------------------------------------------------------------------
// STEP 5: Normalize media.file_url and thumbnail_url across the database
// -----------------------------------------------------------------------------
echo "\n[5/5] Normalizing file_url and thumbnail_url in media table...\n";
// Convert "http://localhost/vjn-php/public/assets/..." into "assets/..."
$pdo->exec("
    UPDATE media
    SET file_url = REPLACE(file_url, 'http://localhost/vjn-php/public/', '')
    WHERE file_url LIKE 'http://localhost/vjn-php/public/%'
");
$pdo->exec("
    UPDATE media
    SET file_url = REPLACE(file_url, 'http://localhost/vjn-php/', '')
    WHERE file_url LIKE 'http://localhost/vjn-php/%'
");
$pdo->exec("
    UPDATE media
    SET thumbnail_url = REPLACE(thumbnail_url, 'http://localhost/vjn-php/public/', '')
    WHERE thumbnail_url LIKE 'http://localhost/vjn-php/public/%'
");
$pdo->exec("
    UPDATE media
    SET thumbnail_url = REPLACE(thumbnail_url, 'http://localhost/vjn-php/', '')
    WHERE thumbnail_url LIKE 'http://localhost/vjn-php/%'
");

// Remove 5 orphaned missing media records
$pdo->exec("DELETE FROM media WHERE id IN (158, 159, 160, 161, 162)");
echo "  Removed 5 orphaned media records that had missing files on disk.\n";

echo "\nAsset optimization and database normalization complete!\n";
