<?php
/**
 * Automated cPanel Production Deployment Packager
 * Generates a clean, ready-to-upload ZIP archive for cPanel hosting with fresh database dump and production configurations.
 */

require_once dirname(__DIR__) . '/config/config.php';

$appRoot = dirname(__DIR__);
$zipFile = $appRoot . '/vjn-cpanel-deployment.zip';

echo "========================================================\n";
echo "VJN CPANEL PRODUCTION PACKAGER\n";
echo "========================================================\n\n";

// 1. Export fresh production SQL database dump
echo "[1/3] Exporting complete database dump...\n";
require_once __DIR__ . '/export_production_db.php';

// 2. Prepare ZipArchive
echo "\n[2/3] Building deployment archive: {$zipFile}...\n";

if (file_exists($zipFile)) {
    @unlink($zipFile);
}

$zip = new ZipArchive();
if ($zip->open($zipFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
    die("[ERROR] Could not create zip archive at {$zipFile}\n");
}

// Folders to include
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

// Single root files to include
$includeRootFiles = [
    'index.php',
    '.htaccess.production' => '.htaccess',
    '.env.production.example' => '.env.example',
    'CPANEL_DEPLOYMENT_GUIDE.md'
];

// Excluded patterns / filenames
$excludePatterns = [
    '/\.git/',
    '/\.gemini/',
    '/\.claude/',
    '/scratch/',
    '/\.DS_Store/',
    '/Thumbs\.db/',
    '/\.env$/',           // Exclude local dev .env with local passwords
    '/error\.log$/'       // Exclude local dev error logs
];

$fileCount = 0;
$uncompressedBytes = 0;

// Add directories recursively
foreach ($includeDirs as $dir) {
    $fullDirPath = $appRoot . '/' . $dir;
    if (!is_dir($fullDirPath)) continue;

    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($fullDirPath, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );

    foreach ($iterator as $item) {
        $filePath = str_replace('\\', '/', $item->getRealPath());
        $relPath = substr($filePath, strlen(str_replace('\\', '/', $appRoot)) + 1);

        // Check exclusions
        $skip = false;
        foreach ($excludePatterns as $pattern) {
            if (preg_match($pattern, $filePath) || preg_match($pattern, $relPath)) {
                $skip = true;
                break;
            }
        }
        if ($skip) continue;

        if ($item->isDir()) {
            $zip->addEmptyDir($relPath);
        } elseif ($item->isFile()) {
            $zip->addFile($filePath, $relPath);
            $fileCount++;
            $uncompressedBytes += $item->getSize();
        }
    }
}

// Add root files
foreach ($includeRootFiles as $src => $dest) {
    $srcFile = is_int($src) ? $dest : $src;
    $destName = $dest;
    $fullSrcPath = $appRoot . '/' . $srcFile;

    if (file_exists($fullSrcPath)) {
        $zip->addFile($fullSrcPath, $destName);
        $fileCount++;
        $uncompressedBytes += filesize($fullSrcPath);
    }
}

// Ensure logs directory has an empty placeholder
$zip->addFromString('logs/.gitkeep', '');

$zip->close();

$zipSizeMb = round(filesize($zipFile) / 1024 / 1024, 2);
$uncompressedMb = round($uncompressedBytes / 1024 / 1024, 2);

echo "\n[3/3] Packaging Complete!\n";
echo "--------------------------------------------------------\n";
echo "Total Files Packaged : {$fileCount}\n";
echo "Uncompressed Size    : {$uncompressedMb} MB\n";
echo "ZIP Archive Size     : {$zipSizeMb} MB\n";
echo "Archive Location     : {$zipFile}\n";
echo "========================================================\n";
