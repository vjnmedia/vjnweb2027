<?php
/**
 * Page Header Template
 *
 * Reusable HTML head section for all pages.
 * Include this at the top of every page before any HTML output.
 */

// Ensure config is loaded
if (!defined('APP_ROOT')) {
    die('Configuration not loaded.');
}

// Get organization branding & metadata from centralized settings
$siteName = getSetting('organization_name', SITE_NAME);
$pageTitle = $pageTitle ?? getSetting('seo_site_title', $siteName);
$pageDescription = $pageDescription ?? getSetting('seo_default_description', SITE_DESCRIPTION);
$canonicalBase = rtrim((string)(getSetting('seo_canonical_base_url') ?: SITE_URL), '/');
$canonicalPath = currentPath();
$canonicalUrl = $canonicalUrl ?? (($canonicalPath === '/' || $canonicalPath === '') ? $canonicalBase . '/' : $canonicalBase . '/' . ltrim($canonicalPath, '/'));
$ogImage = $ogImage ?? media_url(getSetting('default_og_image', 'assets/images/og-image.png'));
$twitterCard = $twitterCard ?? 'summary_large_image';
$robots = $robots ?? getSetting('seo_robots', 'index, follow');

$favicon = media_url(getSetting('favicon', 'assets/images/favicon.png'));
$appleTouchIcon = media_url(getSetting('apple_touch_icon', 'assets/images/apple-touch-icon.png'));

$googleAnalyticsId = getSetting('analytics_google_id');
$gtmId = getSetting('analytics_gtm_id');
$googleVerification = getSetting('search_console_google_verification');
$bingVerification = getSetting('search_console_bing_verification');

$primaryColor = getSetting('brand_primary_color', '#0d47a1');
$secondaryColor = getSetting('brand_secondary_color', '#00695c');
$accentColor = getSetting('brand_accent_color', '#f59e0b');
$textColor = getSetting('brand_text_color', '#1e293b');
$headingColor = getSetting('brand_heading_color', '#0f172a');
$bgColor = getSetting('brand_bg_color', '#ffffff');
$fontHeading = getSetting('font_heading', 'Poppins');
$fontBody = getSetting('font_body', 'Inter');

// Language
$lang = $_SESSION['language'] ?? $_GET['lang'] ?? 'en';
if (!in_array($lang, ['en', 'fr'])) {
    $lang = 'en';
}
?>
<!DOCTYPE html>
<html lang="<?php echo e($lang); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!-- Title & Meta -->
    <title><?php echo e($pageTitle); ?></title>
    <meta name="description" content="<?php echo e($pageDescription); ?>">
    <meta name="keywords" content="<?php echo e($pageKeywords ?? ''); ?>">
    <meta name="author" content="<?php echo attr($siteName); ?>">
    <meta name="robots" content="<?php echo attr($robots); ?>">

    <?php if (!empty($googleVerification)): ?>
    <meta name="google-site-verification" content="<?php echo attr($googleVerification); ?>">
    <?php endif; ?>
    <?php if (!empty($bingVerification)): ?>
    <meta name="msvalidate.01" content="<?php echo attr($bingVerification); ?>">
    <?php endif; ?>

    <!-- Canonical URL -->
    <link rel="canonical" href="<?php echo e($canonicalUrl); ?>">

    <!-- Open Graph (Facebook, LinkedIn, etc.) -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo e($pageTitle); ?>">
    <meta property="og:description" content="<?php echo e($pageDescription); ?>">
    <meta property="og:image" content="<?php echo e($ogImage); ?>">
    <meta property="og:url" content="<?php echo e($canonicalUrl); ?>">
    <meta property="og:site_name" content="<?php echo attr($siteName); ?>">
    <meta property="og:locale" content="<?php echo $lang === 'fr' ? 'fr_FR' : 'en_US'; ?>">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="<?php echo e($twitterCard); ?>">
    <meta name="twitter:site" content="@visionjeunesse2">
    <meta name="twitter:creator" content="@visionjeunesse2">
    <meta name="twitter:title" content="<?php echo e($pageTitle); ?>">
    <meta name="twitter:description" content="<?php echo e($pageDescription); ?>">
    <meta name="twitter:image" content="<?php echo e($ogImage); ?>">

    <!-- Theme & Branding -->
    <meta name="theme-color" content="<?php echo attr($primaryColor); ?>">
    <meta name="msapplication-TileColor" content="<?php echo attr($primaryColor); ?>">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="<?php echo attr($siteName); ?>">

    <!-- Location -->
    <meta name="geo.region" content="RW">
    <meta name="geo.country" content="Rwanda">
    <meta name="geo.placename" content="<?php echo attr(getSetting('contact_district', 'Rubavu District')); ?>">

    <!-- Favicons -->
    <link rel="icon" type="image/png" href="<?php echo attr($favicon); ?>">
    <link rel="apple-touch-icon" href="<?php echo attr($appleTouchIcon); ?>">
    <link rel="manifest" href="<?php echo url('site.webmanifest'); ?>">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap" rel="preconnect">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons (CDN) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <!-- Custom CSS -->
    <?php $styleVersion = @filemtime(PUBLIC_DIR . '/assets/css/style.css'); ?>
    <link rel="stylesheet" href="<?php echo asset('css/style.css') . ($styleVersion ? '?v=' . $styleVersion : ''); ?>">

    <!-- Dynamic Brand Color & Typography Injection -->
    <style id="vjn-dynamic-theme">
        :root {
            --vjn-primary: <?php echo $primaryColor; ?>;
            --vjn-secondary: <?php echo $secondaryColor; ?>;
            --vjn-accent: <?php echo $accentColor; ?>;
            --vjn-text: <?php echo $textColor; ?>;
            --vjn-heading: <?php echo $headingColor; ?>;
            --vjn-bg: <?php echo $bgColor; ?>;
        }
    </style>

    <?php if (!empty($pageHasHero)): ?>
    <!-- Hero slider styles (homepage only) -->
    <link rel="stylesheet" href="<?php echo asset('css/hero.css') . '?v=' . (int)@filemtime(PUBLIC_DIR . '/assets/css/hero.css'); ?>">
    <?php endif; ?>

    <?php if (!empty($pageHasPublications)): ?>
    <!-- Publications repository styles -->
    <link rel="stylesheet" href="<?php echo asset('css/publications.css'); ?>">
    <?php endif; ?>

    <?php if (!empty($pageHasContact)): ?>
    <!-- Contact page styles -->
    <link rel="stylesheet" href="<?php echo asset('css/contact.css'); ?>">
    <?php endif; ?>

    <?php if (!empty($pageHasStaff)): ?>
    <!-- Staff directory styles -->
    <link rel="stylesheet" href="<?php echo asset('css/staff.css'); ?>">
    <?php endif; ?>

    <?php if (!empty($pageHasVolunteer)): ?>
    <!-- Volunteer page styles -->
    <link rel="stylesheet" href="<?php echo asset('css/volunteer.css'); ?>">
    <?php endif; ?>

    <?php if (!empty($pageHasNews)): ?>
    <!-- Magazine Newsroom styles -->
    <link rel="stylesheet" href="<?php echo asset('css/news.css'); ?>">
    <?php endif; ?>

    <?php if (!empty($googleAnalyticsId) && preg_match('/^[A-Za-z0-9\-]+$/', $googleAnalyticsId)): ?>
    <!-- Google Analytics 4 -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo attr($googleAnalyticsId); ?>"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', '<?php echo attr($googleAnalyticsId); ?>');
    </script>
    <?php endif; ?>

    <?php if (!empty($gtmId) && preg_match('/^[A-Za-z0-9\-]+$/', $gtmId)): ?>
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','<?php echo attr($gtmId); ?>');</script>
    <?php endif; ?>

    <!-- Preload critical fonts -->
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap" as="style">

    <?php if (empty($pageHasHero)): ?>
    <!-- Preload images -->
    <link rel="preload" href="<?php echo asset('images/logo.png'); ?>" as="image">
    <?php endif; ?>
    <?php /* On hero pages the slider preloads its own above-the-fold image instead. */ ?>
</head>
<body id="top">
<?php
// Start output buffering if not already started (allows headers to be set)
if (ob_get_level() === 0) {
    ob_start();
}

// Validate session if logged in
if (isLoggedIn() && function_exists('validateSession')) {
    validateSession();
}
?>
