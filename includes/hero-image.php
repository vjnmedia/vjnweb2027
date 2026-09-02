<?php
/**
 * Hero Image Pipeline
 *
 * The hero sits above the fold, so its imagery is the single heaviest thing
 * on the homepage. Source photography here runs up to 6720x4480 / 36 MB —
 * far too big to ship. This module derives a small ladder of responsive
 * WebP + JPEG variants once, and renders the <picture> element that lets the
 * browser pick the smallest adequate file.
 *
 * Used by both the seeder and the admin upload handler so that an
 * editor-uploaded image gets exactly the same treatment as a seeded one.
 */

if (!defined('APP_ROOT')) {
    die('Configuration not loaded.');
}

/** Widths generated for the full-bleed desktop image. */
const HERO_DESKTOP_WIDTHS = [1280, 1920, 2560];

/** Widths generated for the portrait-friendly mobile crop. */
const HERO_MOBILE_WIDTHS = [640, 900];

/** Where derivatives live, relative to public/. */
const HERO_IMAGE_DIR = 'assets/images/hero';

/**
 * Build responsive derivatives from a source image.
 *
 * @param string $sourceAbs Absolute path to the source image.
 * @param string $baseName  Slug used to name the outputs, e.g. "youth".
 * @param array  $widths    Target widths; sources smaller than a target are
 *                          not upscaled.
 * @param float|null $aspect Crop to this aspect ratio (w/h) before scaling.
 * @param array  $focal     ['x' => 0-100, 'y' => 0-100] crop anchor.
 * @return array{ok:bool,stored:string,written:array,error:string}
 */
function generateHeroDerivatives($sourceAbs, $baseName, $widths = HERO_DESKTOP_WIDTHS, $aspect = null, $focal = ['x' => 50, 'y' => 50]) {
    if (!extension_loaded('gd')) {
        return ['ok' => false, 'error' => 'GD extension is not available', 'written' => [], 'stored' => ''];
    }
    if (!is_file($sourceAbs)) {
        return ['ok' => false, 'error' => 'Source image not found: ' . $sourceAbs, 'written' => [], 'stored' => ''];
    }

    $info = @getimagesize($sourceAbs);
    if (!$info) {
        return ['ok' => false, 'error' => 'Source is not a readable image', 'written' => [], 'stored' => ''];
    }

    // A 6720x4480 source needs ~120 MB decoded; give it room, then put the
    // limit back so a big hero upload cannot raise the ceiling for the
    // rest of the request.
    $originalLimit = ini_get('memory_limit');
    ini_set('memory_limit', '768M');

    try {
        $src = @imagecreatefromstring(file_get_contents($sourceAbs));
        if (!$src) {
            return ['ok' => false, 'error' => 'Could not decode source image', 'written' => [], 'stored' => ''];
        }

        $sw = imagesx($src);
        $sh = imagesy($src);

        // Work out the crop rectangle inside the source
        $cropW = $sw;
        $cropH = $sh;
        if ($aspect !== null && $aspect > 0) {
            if ($sw / $sh > $aspect) {
                $cropW = (int)round($sh * $aspect);
                $cropH = $sh;
            } else {
                $cropW = $sw;
                $cropH = (int)round($sw / $aspect);
            }
        }

        // Anchor the crop on the focal point, clamped inside the image
        $fx = max(0, min(100, (int)($focal['x'] ?? 50))) / 100;
        $fy = max(0, min(100, (int)($focal['y'] ?? 50))) / 100;
        $cropX = (int)round(($sw - $cropW) * $fx);
        $cropY = (int)round(($sh - $cropH) * $fy);

        $outDirAbs = PUBLIC_DIR . '/' . HERO_IMAGE_DIR;
        if (!is_dir($outDirAbs) && !mkdir($outDirAbs, 0755, true) && !is_dir($outDirAbs)) {
            return ['ok' => false, 'error' => 'Could not create ' . $outDirAbs, 'written' => [], 'stored' => ''];
        }

        $written = [];
        $largestJpeg = '';

        foreach ($widths as $targetW) {
            // Never upscale — a blown-up file is bigger and looks worse
            $outW = min($targetW, $cropW);
            $outH = (int)round($outW * $cropH / $cropW);

            $dst = imagecreatetruecolor($outW, $outH);
            imagecopyresampled($dst, $src, 0, 0, $cropX, $cropY, $outW, $outH, $cropW, $cropH);

            $jpegPath = $outDirAbs . '/' . $baseName . '-' . $targetW . '.jpg';
            $webpPath = $outDirAbs . '/' . $baseName . '-' . $targetW . '.webp';

            if (imagejpeg($dst, $jpegPath, 82)) {
                chmod($jpegPath, 0644);
                $written[] = basename($jpegPath);
                $largestJpeg = HERO_IMAGE_DIR . '/' . basename($jpegPath);
            }
            if (function_exists('imagewebp') && imagewebp($dst, $webpPath, 80)) {
                chmod($webpPath, 0644);
                $written[] = basename($webpPath);
            }

            imagedestroy($dst);

            // Source smaller than the remaining targets — nothing more to make
            if ($outW < $targetW) {
                break;
            }
        }

        imagedestroy($src);

        return [
            'ok'      => !empty($written),
            'stored'  => $largestJpeg,
            'written' => $written,
            'error'   => empty($written) ? 'No derivatives could be written' : '',
        ];
    } finally {
        ini_set('memory_limit', $originalLimit);
    }
}

/**
 * Resolve the responsive variants that exist for a stored image path.
 *
 * Accepts either a generated path ("assets/images/hero/youth-1920.jpg"), in
 * which case its siblings are discovered, or a plain uploaded file, which is
 * returned as a single source. Editors are therefore never blocked by the
 * absence of derivatives.
 *
 * @return array{srcset_webp:string,srcset_jpeg:string,fallback:string,width:?int,height:?int}
 */
function heroImageSources($storedPath, $widths = HERO_DESKTOP_WIDTHS) {
    $empty = ['srcset_webp' => '', 'srcset_jpeg' => '', 'fallback' => '', 'width' => null, 'height' => null];

    $storedPath = trim((string)$storedPath);
    if ($storedPath === '') {
        return $empty;
    }

    // Absolute URLs are passed straight through
    if (preg_match('#^(https?:)?//#i', $storedPath)) {
        return array_merge($empty, ['fallback' => $storedPath]);
    }

    $rel = ltrim($storedPath, '/');
    $base = preg_replace('/-\d+\.(jpe?g|png|webp)$/i', '', $rel);
    $isDerivative = ($base !== $rel);

    $webp = [];
    $jpeg = [];
    $fallback = media_url($rel);
    $dims = null;

    if ($isDerivative) {
        foreach ($widths as $w) {
            $jpgRel  = $base . '-' . $w . '.jpg';
            $webpRel = $base . '-' . $w . '.webp';
            $jpgAbs  = PUBLIC_DIR . '/' . $jpgRel;
            $webpAbs = PUBLIC_DIR . '/' . $webpRel;

            if (is_file($jpgAbs)) {
                $jpeg[] = media_url($jpgRel) . ' ' . $w . 'w';
                $fallback = media_url($jpgRel);
                if ($dims === null) {
                    $dims = @getimagesize($jpgAbs);
                }
            }
            if (is_file($webpAbs)) {
                $webp[] = media_url($webpRel) . ' ' . $w . 'w';
            }
        }
    }

    // Plain upload, or derivatives missing from disk
    if (!$jpeg) {
        $abs = PUBLIC_DIR . '/' . $rel;
        if ($dims === null && is_file($abs)) {
            $dims = @getimagesize($abs);
        }
    }

    return [
        'srcset_webp' => implode(', ', $webp),
        'srcset_jpeg' => implode(', ', $jpeg),
        'fallback'    => $fallback,
        'width'       => $dims[0] ?? null,
        'height'      => $dims[1] ?? null,
    ];
}

/**
 * Render the <picture> element for one slide.
 *
 * Only the first slide is eager and high priority (§26): the rest are lazy so
 * the homepage does not pull five large photographs before first paint.
 */
function heroPicture(array $slide, $isFirst = false) {
    $desktop = heroImageSources($slide['desktop_image'] ?? '', HERO_DESKTOP_WIDTHS);
    $mobile  = heroImageSources($slide['mobile_image']  ?? '', HERO_MOBILE_WIDTHS);

    if ($desktop['fallback'] === '' && $mobile['fallback'] === '') {
        return '';
    }

    // Fall back to the desktop art if no dedicated mobile crop was supplied
    if ($mobile['fallback'] === '') {
        $mobile = $desktop;
    }
    if ($desktop['fallback'] === '') {
        $desktop = $mobile;
    }

    $alt = trim((string)($slide['alt_text'] ?? ''));
    if ($alt === '') {
        // Never leave a decorative-looking empty alt on meaningful editorial
        // photography; fall back to the headline.
        $alt = trim(strip_tags((string)($slide['title'] ?? '')));
    }

    $focalX = max(0, min(100, (int)($slide['focal_x'] ?? 50)));
    $focalY = max(0, min(100, (int)($slide['focal_y'] ?? 50)));

    $loading  = $isFirst ? 'eager' : 'lazy';
    $priority = $isFirst ? ' fetchpriority="high"' : ' fetchpriority="low"';
    $decoding = $isFirst ? 'sync' : 'async';

    $out  = '<picture class="hero-slide__picture">';

    // Mobile art direction first — the browser takes the first matching source
    if ($mobile['srcset_webp']) {
        $out .= '<source media="(max-width: 767.98px)" type="image/webp" srcset="' . attr($mobile['srcset_webp']) . '" sizes="100vw">';
    }
    if ($mobile['srcset_jpeg']) {
        $out .= '<source media="(max-width: 767.98px)" type="image/jpeg" srcset="' . attr($mobile['srcset_jpeg']) . '" sizes="100vw">';
    } elseif ($mobile['fallback'] !== $desktop['fallback']) {
        $out .= '<source media="(max-width: 767.98px)" srcset="' . attr($mobile['fallback']) . '">';
    }

    if ($desktop['srcset_webp']) {
        $out .= '<source type="image/webp" srcset="' . attr($desktop['srcset_webp']) . '" sizes="100vw">';
    }
    if ($desktop['srcset_jpeg']) {
        $out .= '<source type="image/jpeg" srcset="' . attr($desktop['srcset_jpeg']) . '" sizes="100vw">';
    }

    $out .= '<img src="' . attr($desktop['fallback']) . '"'
          . ' alt="' . attr($alt) . '"'
          . ' loading="' . $loading . '" decoding="' . $decoding . '"' . $priority
          . ($desktop['width'] ? ' width="' . (int)$desktop['width'] . '"' : '')
          . ($desktop['height'] ? ' height="' . (int)$desktop['height'] . '"' : '')
          . ' style="object-position: ' . $focalX . '% ' . $focalY . '%;">';

    $out .= '</picture>';

    return $out;
}

/**
 * The <link rel="preload"> for the first slide's image, so the largest
 * contentful paint does not wait on CSS and markup parsing.
 */
function heroPreloadTag(array $slide) {
    $desktop = heroImageSources($slide['desktop_image'] ?? '', HERO_DESKTOP_WIDTHS);
    if ($desktop['srcset_webp']) {
        return '<link rel="preload" as="image" type="image/webp" imagesrcset="' . attr($desktop['srcset_webp']) . '" imagesizes="100vw" fetchpriority="high">';
    }
    if ($desktop['fallback']) {
        return '<link rel="preload" as="image" href="' . attr($desktop['fallback']) . '" fetchpriority="high">';
    }
    return '';
}
