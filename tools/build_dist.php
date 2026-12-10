<?php
/**
 * Production Dist & cPanel Packager
 * Generates the production-ready /dist directory and a deployable ZIP archive for cPanel.
 */
declare(strict_types=1);

define('APP_ROOT', dirname(__DIR__));
require_once APP_ROOT . '/config/config.php';

$distDir = APP_ROOT . '/dist';
$zipFile = $distDir . '/vjn-cpanel-production.zip';

echo "========================================================\n";
echo "VJN PRODUCTION /DIST BUILDER & CPANEL PACKAGER\n";
echo "========================================================\n\n";

// 1. Export fresh production SQL database dump
echo "[1/4] Exporting complete database dump to database/vjn_production_complete.sql...\n";
require_once __DIR__ . '/export_production_db.php';

// 2. Clean or create /dist directory
echo "\n[2/4] Initializing /dist directory: {$distDir}...\n";
if (is_dir($distDir)) {
    // Clean old files except if zip is locking
    echo "  Cleaning existing /dist directory...\n";
    deleteDirectoryRecursively($distDir);
}
mkdir($distDir, 0755, true);

// 3. Folders to copy
$includeDirs = [
    'config',
    'database',
    'includes',
    'locales',
    'logs',
    'public',
    'repositories',
    'services',
    'uploads'
];

// Single root files to copy
$includeRootFiles = [
    'index.php' => 'index.php',
    '.htaccess.production' => '.htaccess',
    '.env.production.example' => '.env.example',
    'CPANEL_DEPLOYMENT_GUIDE.md' => 'CPANEL_DEPLOYMENT_GUIDE.md'
];

// Excluded patterns
$excludePatterns = [
    '#(^|/)\.git#',
    '#(^|/)\.gemini#',
    '#(^|/)\.claude#',
    '#(^|/)\.kilo#',
    '#(^|/)scratch#',
    '#(^|/)tools#',
    '#(^|/)\.env$#',
    '#(^|/)error\.log$#',
    '#(^|/)\.DS_Store$#',
    '#(^|/)Thumbs\.db$#',
    '#uploads/backups/.*\.sql$#' // Exclude old sql backup files inside uploads
];

echo "\n[3/4] Copying production files to /dist...\n";
$copiedFiles = 0;
$totalBytes = 0;

// Copy root files
foreach ($includeRootFiles as $srcName => $destName) {
    $srcPath = APP_ROOT . '/' . $srcName;
    $destPath = $distDir . '/' . $destName;
    if (file_exists($srcPath)) {
        copy($srcPath, $destPath);
        $copiedFiles++;
        $totalBytes += filesize($destPath);
    }
}

// Copy directories recursively
foreach ($includeDirs as $dir) {
    $srcDirPath = APP_ROOT . '/' . $dir;
    $destDirPath = $distDir . '/' . $dir;

    if (!is_dir($srcDirPath)) {
        mkdir($destDirPath, 0755, true);
        continue;
    }

    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($srcDirPath, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );

    foreach ($iterator as $item) {
        $fullPath = str_replace('\\', '/', $item->getRealPath());
        $relPath = substr($fullPath, strlen(str_replace('\\', '/', APP_ROOT)) + 1);

        // Check exclusions
        $skip = false;
        foreach ($excludePatterns as $pattern) {
            if (preg_match($pattern, $relPath)) {
                $skip = true;
                break;
            }
        }
        if ($skip) continue;

        $targetPath = $distDir . '/' . $relPath;

        if ($item->isDir()) {
            if (!is_dir($targetPath)) {
                mkdir($targetPath, 0755, true);
            }
        } elseif ($item->isFile()) {
            $parentDir = dirname($targetPath);
            if (!is_dir($parentDir)) {
                mkdir($parentDir, 0755, true);
            }
            copy($fullPath, $targetPath);
            $copiedFiles++;
            $totalBytes += $item->getSize();
        }
    }
}

// Ensure logs directory exists with empty .gitkeep
if (!is_dir($distDir . '/logs')) {
    mkdir($distDir . '/logs', 0755, true);
}
file_put_contents($distDir . '/logs/.gitkeep', '');

echo "  Copied {$copiedFiles} production files (" . round($totalBytes / 1024 / 1024, 2) . " MB) into /dist.\n";

// 4. Generate deployment ZIP inside /dist
echo "\n[4/4] Creating cPanel ZIP archive: {$zipFile}...\n";
if (file_exists($zipFile)) {
    @unlink($zipFile);
}

$zip = new ZipArchive();
if ($zip->open($zipFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
    $distIterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($distDir, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );

    foreach ($distIterator as $distItem) {
        $distItemPath = str_replace('\\', '/', $distItem->getRealPath());
        $relPath = substr($distItemPath, strlen(str_replace('\\', '/', $distDir)) + 1);

        // Don't zip the zip file itself!
        if ($relPath === 'vjn-cpanel-production.zip' || $distItemPath === str_replace('\\', '/', $zipFile)) {
            continue;
        }

        if ($distItem->isDir()) {
            $zip->addEmptyDir($relPath);
        } elseif ($distItem->isFile()) {
            $zip->addFile($distItemPath, $relPath);
        }
    }
    $zip->close();
    $zipMb = round(filesize($zipFile) / 1024 / 1024, 2);
    echo "  ZIP archive generated: {$zipMb} MB\n";
} else {
    echo "  [WARNING] Could not create zip archive, but all files in /dist are ready.\n";
}

echo "\n========================================================\n";
echo "BUILD SUCCESSFUL!\n";
echo "Production directory: " . $distDir . "\n";
if (file_exists($zipFile)) {
    echo "cPanel ZIP Archive  : " . $zipFile . " (" . round(filesize($zipFile) / 1024 / 1024, 2) . " MB)\n";
}
echo "========================================================\n";

function deleteDirectoryRecursively(string $dir): void {
    if (!is_dir($dir)) return;
    $items = scandir($dir);
    if ($items === false) return;
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') continue;
        $path = $dir . '/' . $item;
        if (is_dir($path)) {
            deleteDirectoryRecursively($path);
        } else {
            @unlink($path);
        }
    }
    @rmdir($dir);
}
