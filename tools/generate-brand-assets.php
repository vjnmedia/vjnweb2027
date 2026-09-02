<?php
/**
 * Brand Asset Generator - Vision Jeunesse Nouvelle
 * ============================================================================
 * Derives the site's icon/logo set from the single master brand image.
 *
 * The templates reference logo.png, logo-white.png, favicon.png,
 * apple-touch-icon.png and og-image.png, none of which were ever produced.
 * Rather than hand-maintaining five files, this script generates all of them
 * from one source so they stay consistent.
 *
 * Run:   php tools/generate-brand-assets.php
 *
 * Re-run this after replacing the master logo with a higher-resolution
 * original — the source here is only 336x336, so the large derivatives are
 * upscaled and will sharpen for free once a bigger master is dropped in.
 *
 * Requires the GD extension (extension=gd in php.ini).
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    die("This script must be run from the command line.\n");
}
if (!extension_loaded('gd')) {
    die("ERROR: the GD extension is required. Enable extension=gd in php.ini.\n");
}

$root   = dirname(__DIR__);
$srcPath = $root . '/public/assets/images/VJN_LOGO.jpg';
$outDir  = $root . '/public/assets/images';

// Brand palette, taken from the hero gradient used across the public pages
$BRAND_NAVY = [0x09, 0x20, 0x47];

if (!is_file($srcPath)) {
    die("ERROR: master logo not found at $srcPath\n");
}

/** Report a generated file. */
function done(string $path): void {
    printf("  %-24s %s\n", basename($path), is_file($path) ? number_format(filesize($path) / 1024, 1) . ' KB' : 'FAILED');
}

/** True when a pixel is close enough to white to count as background. */
function isBackground(int $r, int $g, int $b, int $tolerance = 26): bool {
    return $r >= 255 - $tolerance && $g >= 255 - $tolerance && $b >= 255 - $tolerance;
}

echo "Reading master logo: " . basename($srcPath) . "\n";
$src = imagecreatefromjpeg($srcPath);
$sw  = imagesx($src);
$sh  = imagesy($src);
echo "  {$sw}x{$sh}\n\n";

// ---------------------------------------------------------------------------
// 1. Knock out the background
// ---------------------------------------------------------------------------
// Flood from the four corners rather than keying every white pixel, so the
// white panels *inside* the football are preserved instead of punched through.
echo "Removing background (corner flood fill)...\n";

$alpha = imagecreatetruecolor($sw, $sh);
imagealphablending($alpha, false);
imagesavealpha($alpha, true);
imagecopy($alpha, $src, 0, 0, 0, 0, $sw, $sh);

$transparent = imagecolorallocatealpha($alpha, 255, 255, 255, 127);
$seen  = array_fill(0, $sw * $sh, false);
$queue = [];

foreach ([[0, 0], [$sw - 1, 0], [0, $sh - 1], [$sw - 1, $sh - 1]] as [$cx, $cy]) {
    $queue[] = $cy * $sw + $cx;
}

$removed = 0;
while ($queue) {
    $idx = array_pop($queue);
    if ($idx < 0 || $idx >= $sw * $sh || $seen[$idx]) {
        continue;
    }
    $seen[$idx] = true;

    $x = $idx % $sw;
    $y = intdiv($idx, $sw);

    $rgb = imagecolorat($alpha, $x, $y);
    if (!isBackground(($rgb >> 16) & 0xFF, ($rgb >> 8) & 0xFF, $rgb & 0xFF)) {
        continue;
    }

    imagesetpixel($alpha, $x, $y, $transparent);
    $removed++;

    if ($x > 0)       $queue[] = $idx - 1;
    if ($x < $sw - 1) $queue[] = $idx + 1;
    if ($y > 0)       $queue[] = $idx - $sw;
    if ($y < $sh - 1) $queue[] = $idx + $sw;
}
printf("  %s background pixels made transparent\n\n", number_format($removed));

// ---------------------------------------------------------------------------
// 2. Crop to the emblem
// ---------------------------------------------------------------------------
// The master carries a wide white margin. Trimming it means the mark fills the
// frame at small sizes instead of shrinking into a 32px box.
$minX = $sw; $minY = $sh; $maxX = 0; $maxY = 0;
for ($y = 0; $y < $sh; $y++) {
    for ($x = 0; $x < $sw; $x++) {
        if ((imagecolorat($alpha, $x, $y) >> 24) < 100) { // not transparent
            if ($x < $minX) $minX = $x;
            if ($x > $maxX) $maxX = $x;
            if ($y < $minY) $minY = $y;
            if ($y > $maxY) $maxY = $y;
        }
    }
}
$cw = max(1, $maxX - $minX + 1);
$ch = max(1, $maxY - $minY + 1);

// Keep it square so nothing distorts when it lands in square icon frames
$side = max($cw, $ch);
$offX = $minX - intdiv($side - $cw, 2);
$offY = $minY - intdiv($side - $ch, 2);

$mark = imagecreatetruecolor($side, $side);
imagealphablending($mark, false);
imagesavealpha($mark, true);
imagefilledrectangle($mark, 0, 0, $side, $side, imagecolorallocatealpha($mark, 255, 255, 255, 127));
imagealphablending($mark, true);
imagecopy($mark, $alpha, 0, 0, $offX, $offY, $side, $side);
echo "Cropped to emblem: {$side}x{$side} (from {$sw}x{$sh})\n\n";

/** A transparent square holding an opaque circle, edges smoothed by supersampling. */
// This GD build has no imagesetantialias(), and it would not smooth filled
// ellipses anyway, so the disc is drawn large and resampled down instead.
function discImage(int $size, array $rgb) {
    $ss  = 4;
    $big = $size * $ss;

    $hi = imagecreatetruecolor($big, $big);
    imagealphablending($hi, false);
    imagesavealpha($hi, true);
    imagefilledrectangle($hi, 0, 0, $big, $big, imagecolorallocatealpha($hi, 255, 255, 255, 127));
    imagealphablending($hi, true);
    imagefilledellipse($hi, intdiv($big, 2), intdiv($big, 2), $big, $big, imagecolorallocate($hi, ...$rgb));

    $out = imagecreatetruecolor($size, $size);
    imagealphablending($out, false);
    imagesavealpha($out, true);
    imagefilledrectangle($out, 0, 0, $size, $size, imagecolorallocatealpha($out, 255, 255, 255, 127));
    imagecopyresampled($out, $hi, 0, 0, 0, 0, $size, $size, $big, $big);
    imagedestroy($hi);

    return $out;
}

/** Scale the transparent emblem to an exact square. */
function markAt(int $size) {
    global $mark, $side;
    $out = imagecreatetruecolor($size, $size);
    imagealphablending($out, false);
    imagesavealpha($out, true);
    imagefilledrectangle($out, 0, 0, $size, $size, imagecolorallocatealpha($out, 255, 255, 255, 127));
    imagealphablending($out, true);
    imagecopyresampled($out, $mark, 0, 0, 0, 0, $size, $size, $side, $side);
    return $out;
}

echo "Generating derivatives:\n";

// ---------------------------------------------------------------------------
// logo.png - transparent, for the light headers and auth screens
// ---------------------------------------------------------------------------
$logo = markAt(512);
imagepng($logo, "$outDir/logo.png", 9);
done("$outDir/logo.png");

// ---------------------------------------------------------------------------
// favicon.png - 32x32 browser tab icon
// ---------------------------------------------------------------------------
$fav = markAt(32);
imagepng($fav, "$outDir/favicon.png", 9);
done("$outDir/favicon.png");

// ---------------------------------------------------------------------------
// apple-touch-icon.png - 180x180, opaque
// ---------------------------------------------------------------------------
// iOS composites transparency onto black, so this one gets a solid ground and
// breathing room; the OS applies its own rounded mask.
$apple = imagecreatetruecolor(180, 180);
imagefilledrectangle($apple, 0, 0, 180, 180, imagecolorallocate($apple, 255, 255, 255));
$inner = markAt(152);
imagecopy($apple, $inner, 14, 14, 0, 0, 152, 152);
imagepng($apple, "$outDir/apple-touch-icon.png", 9);
done("$outDir/apple-touch-icon.png");

// ---------------------------------------------------------------------------
// logo-white.png - for the dark footer
// ---------------------------------------------------------------------------
// The wordmark inside the emblem is dark blue and would vanish against the
// navy footer, so the mark sits on a white disc that keeps it legible.
$badge = 512;
$wl = discImage($badge, [255, 255, 255]);
imagealphablending($wl, true);
$wlInner = markAt(456);
imagecopy($wl, $wlInner, 28, 28, 0, 0, 456, 456);
imagepng($wl, "$outDir/logo-white.png", 9);
done("$outDir/logo-white.png");

// ---------------------------------------------------------------------------
// og-image.png - 1200x630 social share card
// ---------------------------------------------------------------------------
$ogW = 1200; $ogH = 630;
$og = imagecreatetruecolor($ogW, $ogH);

// Vertical wash of the brand navy so the card is not a flat block
for ($y = 0; $y < $ogH; $y++) {
    $t = $y / $ogH;
    imagefilledrectangle($og, 0, $y, $ogW, $y + 1, imagecolorallocate(
        $og,
        (int)($BRAND_NAVY[0] + (0x0d - $BRAND_NAVY[0]) * $t),
        (int)($BRAND_NAVY[1] + (0x47 - $BRAND_NAVY[1]) * $t),
        (int)($BRAND_NAVY[2] + (0x7a - $BRAND_NAVY[2]) * $t)
    ));
}

// Emblem on a white disc, left of the wordmark
$discD = 340;
$discX = 210;
$discY = intdiv($ogH, 2);
$ogDisc = discImage($discD, [255, 255, 255]);
imagecopy($og, $ogDisc, $discX - intdiv($discD, 2), $discY - intdiv($discD, 2), 0, 0, $discD, $discD);
$ogMark = markAt(300);
imagecopy($og, $ogMark, $discX - 150, $discY - 150, 0, 0, 300, 300);

// Wordmark
$fontBold = 'C:/Windows/Fonts/arialbd.ttf';
$fontReg  = 'C:/Windows/Fonts/arial.ttf';
if (is_file($fontBold) && function_exists('imagettftext')) {
    $white = imagecolorallocate($og, 255, 255, 255);
    $amber = imagecolorallocate($og, 0xFF, 0xC1, 0x07);
    imagettftext($og, 54, 0, 430, 275, $white, $fontBold, 'Vision Jeunesse');
    imagettftext($og, 54, 0, 430, 345, $amber, $fontBold, 'Nouvelle');
    if (is_file($fontReg)) {
        $muted   = imagecolorallocate($og, 0xB6, 0xC6, 0xDE);
        $tagline = 'Empowering youth for sustainable development in Rwanda';

        // Shrink until the tagline clears the right edge, so a longer strapline
        // can be swapped in here without silently running off the card.
        $avail = $ogW - 434 - 56;
        $pt    = 23;
        while ($pt > 12) {
            $bbox = imagettfbbox($pt, 0, $fontReg, $tagline);
            if (($bbox[2] - $bbox[0]) <= $avail) {
                break;
            }
            $pt--;
        }
        imagettftext($og, $pt, 0, 434, 405, $muted, $fontReg, $tagline);
    }
} else {
    echo "  (FreeType/font unavailable - og-image rendered without text)\n";
}

imagepng($og, "$outDir/og-image.png", 9);
done("$outDir/og-image.png");

// ---------------------------------------------------------------------------
// staff/avatar.png - neutral fallback portrait
// ---------------------------------------------------------------------------
// Referenced as the default when a story or staff member has no photo.
$avDir = $outDir . '/staff';
if (!is_dir($avDir)) {
    mkdir($avDir, 0755, true);
}
// Drawn at 4x and resampled down, since this GD build cannot antialias.
$ss = 4;
$avBig = imagecreatetruecolor(256 * $ss, 256 * $ss);
imagefilledrectangle($avBig, 0, 0, 256 * $ss, 256 * $ss, imagecolorallocate($avBig, 0xE2, 0xE8, 0xF0));
$fig = imagecolorallocate($avBig, 0x94, 0xA3, 0xB8);
imagefilledellipse($avBig, 128 * $ss, 100 * $ss, 88 * $ss, 88 * $ss, $fig);    // head
imagefilledellipse($avBig, 128 * $ss, 250 * $ss, 180 * $ss, 170 * $ss, $fig);  // shoulders

$av = imagecreatetruecolor(256, 256);
imagecopyresampled($av, $avBig, 0, 0, 0, 0, 256, 256, 256 * $ss, 256 * $ss);
imagedestroy($avBig);
imagepng($av, "$avDir/avatar.png", 9);
done("$avDir/avatar.png");

echo "\nDone.\n";
