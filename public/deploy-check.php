<?php
/**
 * Vision Jeunesse Nouvelle — Production Deployment & Health Checker
 * Access this script after extracting files on cPanel to verify hosting environment and DB connectivity.
 * IMPORTANT: Delete this file after successful deployment verification!
 */

// Basic self-destruction handler if requested
if (isset($_POST['action']) && $_POST['action'] === 'self_destruct') {
    @unlink(__FILE__);
    echo '<div style="font-family:sans-serif; text-align:center; padding:50px;"><h2>deploy-check.php removed successfully.</h2><p>Your site is ready. <a href="./">Go to Homepage</a></p></div>';
    exit;
}

$appRoot = dirname(__DIR__);
$envFile = $appRoot . '/.env';
$logsDir = $appRoot . '/logs';
$uploadsDir = $appRoot . '/uploads';

// Test results
$checks = [];

// 1. PHP Version Check
$phpVersion = PHP_VERSION;
$phpOk = version_compare($phpVersion, '8.1.0', '>=');
$checks[] = [
    'title' => 'PHP Version',
    'status' => $phpOk,
    'message' => "PHP {$phpVersion} detected. " . ($phpOk ? "(Meets requirement PHP 8.1+)" : "(Requires PHP 8.1 or higher. Switch version in cPanel -> Select PHP Version)"),
];

// 2. Required PHP Extensions
$requiredExts = ['pdo', 'pdo_mysql', 'mbstring', 'fileinfo', 'gd', 'curl', 'json', 'openssl'];
$missingExts = [];
foreach ($requiredExts as $ext) {
    if (!extension_loaded($ext)) {
        $missingExts[] = $ext;
    }
}
$checks[] = [
    'title' => 'PHP Extensions',
    'status' => empty($missingExts),
    'message' => empty($missingExts) ? 'All required extensions enabled (' . implode(', ', $requiredExts) . ').' : 'Missing extensions: ' . implode(', ', $missingExts) . ' (Enable in cPanel -> Select PHP Version -> Extensions).',
];

// 3. Environment File (.env)
$hasEnv = file_exists($envFile);
$envReadable = $hasEnv && is_readable($envFile);
$checks[] = [
    'title' => 'Environment File (.env)',
    'status' => $envReadable,
    'message' => $envReadable ? '.env file is present and readable.' : '.env file missing or not readable. Copy .env.production.example to .env and configure credentials.',
];

// 4. Directory Permissions
$uploadsWritable = is_dir($uploadsDir) && is_writable($uploadsDir);
$logsWritable = is_dir($logsDir) && is_writable($logsDir);

$checks[] = [
    'title' => 'Uploads Directory Writable',
    'status' => $uploadsWritable,
    'message' => $uploadsWritable ? 'uploads/ directory is writable (permissions 755/775).' : 'uploads/ directory is not writable. Set permissions to 755 or 775 in cPanel File Manager.',
];

$checks[] = [
    'title' => 'Logs Directory Writable',
    'status' => $logsWritable,
    'message' => $logsWritable ? 'logs/ directory is writable (permissions 755/775).' : 'logs/ directory is not writable. Set permissions to 755 or 775 in cPanel File Manager.',
];

// 5. Database Connection
$dbOk = false;
$dbMsg = '';
$tableCount = 0;

if ($envReadable) {
    // Parse .env manually without crashing if config.php isn't loaded
    $envLines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $env = [];
    foreach ($envLines as $line) {
        if (strpos(trim($line), '#') === 0 || strpos($line, '=') === false) continue;
        list($k, $v) = explode('=', $line, 2);
        $v = trim($v, " \t\n\r\0\x0B\"'");
        $env[trim($k)] = $v;
    }

    $dbHost = $env['DB_HOST'] ?? 'localhost';
    $dbPort = $env['DB_PORT'] ?? 3306;
    $dbName = $env['DB_NAME'] ?? '';
    $dbUser = $env['DB_USER'] ?? '';
    $dbPass = $env['DB_PASS'] ?? '';

    try {
        $dsn = "mysql:host={$dbHost}:{$dbPort};dbname={$dbName};charset=utf8mb4";
        $pdo = new PDO($dsn, $dbUser, $dbPass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_TIMEOUT => 5
        ]);
        $dbOk = true;
        $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
        $tableCount = count($tables);
        $dbMsg = "Successfully connected to MySQL database `{$dbName}` on {$dbHost}. Found {$tableCount} tables.";
    } catch (Exception $ex) {
        $dbOk = false;
        $dbMsg = "Database connection failed: " . $ex->getMessage() . " (Verify DB_NAME, DB_USER, DB_PASS in .env).";
    }
} else {
    $dbMsg = "Cannot test database connection because .env file is missing.";
}

$checks[] = [
    'title' => 'MySQL Database Connection',
    'status' => $dbOk,
    'message' => $dbMsg,
];

// Calculate overall score
$allPassed = !in_array(false, array_column($checks, 'status'), true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VJN Deployment Health Check</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <style>
        body { background: #f8fafc; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; color: #1e293b; }
        .hero-banner { background: linear-gradient(135deg, #0d47a1, #1e3a8a); color: white; border-radius: 16px; }
        .check-card { background: white; border-radius: 12px; border: 1px solid #e2e8f0; transition: transform 0.2s ease; }
        .check-card:hover { transform: translateY(-2px); box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05); }
    </style>
</head>
<body class="py-5">
<div class="container" style="max-width: 800px;">

    <div class="hero-banner p-4 p-md-5 mb-4 shadow-sm">
        <div class="d-flex align-items-center gap-3 mb-2">
            <i class="bi bi-shield-check display-5 text-warning"></i>
            <div>
                <h1 class="h3 fw-bold mb-0">Vision Jeunesse Nouvelle</h1>
                <div class="opacity-75">Production cPanel Deployment Health Check</div>
            </div>
        </div>
        <p class="mb-0 small opacity-75">Automated environment diagnostic tool for verifying web hosting configuration, PHP extensions, directory permissions, and MySQL database connection.</p>
    </div>

    <!-- Overall Status Banner -->
    <?php if ($allPassed): ?>
        <div class="alert alert-success border-0 shadow-sm rounded-4 p-4 mb-4 d-flex align-items-center gap-3">
            <i class="bi bi-check-circle-fill display-5 text-success"></i>
            <div>
                <h4 class="fw-bold text-success mb-1">Deployment Ready! Everything looks good.</h4>
                <p class="mb-0 small text-dark">All server requirements, directory permissions, and MySQL connections are active and validated.</p>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-warning border-0 shadow-sm rounded-4 p-4 mb-4 d-flex align-items-center gap-3">
            <i class="bi bi-exclamation-triangle-fill display-5 text-warning"></i>
            <div>
                <h4 class="fw-bold text-dark mb-1">Attention Required</h4>
                <p class="mb-0 small text-secondary">Please review and resolve the flagged items below before going live.</p>
            </div>
        </div>
    <?php endif; ?>

    <!-- Diagnostic Checks Grid -->
    <div class="d-flex flex-column gap-3 mb-4">
        <?php foreach ($checks as $chk): ?>
            <div class="check-card p-3 p-md-4">
                <div class="d-flex align-items-start justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: <?php echo $chk['status'] ? '#dcfce7; color: #16a34a;' : '#fee2e2; color: #dc2626;'; ?>">
                            <i class="bi <?php echo $chk['status'] ? 'bi-check-lg' : 'bi-x-lg'; ?> fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1"><?php echo htmlspecialchars($chk['title']); ?></h6>
                            <div class="small text-muted"><?php echo htmlspecialchars($chk['message']); ?></div>
                        </div>
                    </div>
                    <span class="badge rounded-pill px-3 py-2 <?php echo $chk['status'] ? 'bg-success' : 'bg-danger'; ?>">
                        <?php echo $chk['status'] ? 'PASSED' : 'ACTION REQUIRED'; ?>
                    </span>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Quick Navigation & Self-Destruct Actions -->
    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
        <h5 class="fw-bold text-dark mb-3">Next Steps</h5>
        <div class="d-flex flex-wrap gap-2 mb-3">
            <a href="./" class="btn btn-primary rounded-pill px-4 fw-semibold">
                <i class="bi bi-globe me-1"></i> Visit Public Homepage
            </a>
            <a href="./admin/login" class="btn btn-outline-primary rounded-pill px-4 fw-semibold">
                <i class="bi bi-lock-fill me-1"></i> Go to Admin CMS Login
            </a>
        </div>

        <hr class="my-3 text-muted">

        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="small text-muted">
                <i class="bi bi-shield-lock me-1"></i> For security, delete this file once deployment is verified.
            </div>
            <form method="POST" onsubmit="return confirm('Are you sure you want to delete deploy-check.php?');">
                <input type="hidden" name="action" value="self_destruct">
                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                    <i class="bi bi-trash me-1"></i> Delete deploy-check.php
                </button>
            </form>
        </div>
    </div>

    <div class="text-center mt-4 small text-muted">
        &copy; <?php echo date('Y'); ?> Vision Jeunesse Nouvelle. All rights reserved.
    </div>

</div>
</body>
</html>
