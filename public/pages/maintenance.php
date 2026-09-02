<?php
/**
 * Maintenance Mode Page - Vision Jeunesse Nouvelle
 * Displayed to public visitors when site maintenance is enabled.
 */

if (!defined('APP_ROOT')) {
    die('Configuration not loaded.');
}

http_response_code(503);
header('Retry-After: 3600');

$lang = $_SESSION['language'] ?? 'en';
$isFr = ($lang === 'fr');

$orgName = getSetting('organization_name', 'Vision Jeunesse Nouvelle');
$logo = getSetting('primary_logo', 'assets/images/VJN_LOGO.jpg');
$title = $isFr 
    ? getSetting('maintenance_title_fr', 'Site Web en Maintenance') 
    : getSetting('maintenance_title', 'Website Under Maintenance');
$message = $isFr 
    ? getSetting('maintenance_message_fr', 'Vision Jeunesse Nouvelle effectue actuellement une maintenance système programmée pour mieux vous servir. Nous serons de retour très bientôt.') 
    : getSetting('maintenance_message', 'Vision Jeunesse Nouvelle is currently undergoing scheduled system maintenance to serve you better. We will be back online shortly.');
$estimatedReturn = getSetting('maintenance_estimated_return', '');
$phone = getSetting('contact_phone', '+250 784 847 218');
$email = getSetting('contact_email', 'info@vjn.rw');
$address = getSetting('contact_address', 'Rubavu District, Western Province, Rwanda');
?>
<!DOCTYPE html>
<html lang="<?php echo e($lang); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($title); ?> - <?php echo e($orgName); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary: #092047;
            --accent: #f59e0b;
        }
        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: linear-gradient(135deg, #092047 0%, #0d47a1 50%, #00695c 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            padding: 24px;
            position: relative;
            overflow-x: hidden;
        }
        .pattern-overlay {
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, 0.12) 1.5px, transparent 1.5px);
            background-size: 28px 28px;
            opacity: 0.6;
            pointer-events: none;
        }
        .maintenance-card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
            max-width: 680px;
            width: 100%;
            padding: 48px 40px;
            position: relative;
            z-index: 2;
            text-align: center;
        }
        .gear-badge {
            width: 84px;
            height: 84px;
            background: rgba(245, 158, 11, 0.2);
            border: 2px solid var(--accent);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            color: var(--accent);
            margin-bottom: 24px;
            animation: pulse-ring 2.5s infinite;
        }
        @keyframes pulse-ring {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.4); }
            70% { transform: scale(1); box-shadow: 0 0 0 16px rgba(245, 158, 11, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(245, 158, 11, 0); }
        }
        .contact-box {
            background: rgba(0, 0, 0, 0.2);
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 20px;
            margin-top: 32px;
            text-align: left;
        }
    </style>
</head>
<body>
    <div class="pattern-overlay"></div>

    <div class="maintenance-card">
        <div class="gear-badge">
            <i class="bi bi-tools"></i>
        </div>

        <h1 class="fw-bold mb-2 display-6" style="font-family: 'Poppins', sans-serif;"><?php echo e($title); ?></h1>
        <p class="text-warning fw-semibold mb-3 fs-6"><?php echo e($orgName); ?></p>

        <p class="lead text-white-50 fs-6 mb-4" style="line-height: 1.7;">
            <?php echo e($message); ?>
        </p>

        <?php if (!empty($estimatedReturn)): ?>
        <div class="d-inline-flex align-items-center gap-2 bg-white bg-opacity-10 rounded-pill px-4 py-2 mb-4 border border-white border-opacity-25">
            <i class="bi bi-clock-history text-warning"></i>
            <span class="small text-white"><?php echo $isFr ? 'Retour estimé :' : 'Estimated return:'; ?> <strong><?php echo e($estimatedReturn); ?></strong></span>
        </div>
        <?php endif; ?>

        <div class="contact-box">
            <div class="fw-bold text-white small mb-2"><i class="bi bi-headset me-2 text-warning"></i><?php echo $isFr ? 'Besoin d\'assistance immédiate ?' : 'Need urgent assistance?'; ?></div>
            <div class="row g-2 small text-white-50">
                <div class="col-sm-6">
                    <i class="bi bi-telephone-fill text-warning me-1"></i> <a href="tel:<?php echo attr($phone); ?>" class="text-white text-decoration-none"><?php echo e($phone); ?></a>
                </div>
                <div class="col-sm-6">
                    <i class="bi bi-envelope-fill text-warning me-1"></i> <a href="mailto:<?php echo attr($email); ?>" class="text-white text-decoration-none"><?php echo e($email); ?></a>
                </div>
                <div class="col-12 mt-2">
                    <i class="bi bi-geo-alt-fill text-warning me-1"></i> <?php echo e($address); ?>
                </div>
            </div>
        </div>

        <div class="mt-4 pt-2 d-flex justify-content-between align-items-center">
            <a href="?lang=<?php echo $isFr ? 'en' : 'fr'; ?>" class="btn btn-sm btn-outline-light rounded-pill px-3">
                <i class="bi bi-globe me-1"></i> <?php echo $isFr ? 'English' : 'Français'; ?>
            </a>
            <a href="<?php echo url('login'); ?>" class="small text-white-50 text-decoration-none hover-white">
                <i class="bi bi-shield-lock me-1"></i> Staff Login
            </a>
        </div>
    </div>
</body>
</html>
