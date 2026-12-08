<?php
/**
 * Login / registration side panels for Steve Autoparts.
 *
 * Palette comes straight from the project: brand red #e62e04 (base_color) and
 * the dark #212129 used by the site footer, with the mascot logo composited in.
 * The checkered strip and gauge arcs echo the racing styling already used on
 * the store banners.
 *
 * The panels are mirrored: login is dark-dominant with a red wedge at the foot,
 * registration is red-dominant with a dark wedge. Same family, clearly distinct.
 *
 * ---------------------------------------------------------------------------
 * SAFE ZONE - why the layout is centred and heavily inset
 * ---------------------------------------------------------------------------
 * The panel is rendered with `.img-fit` (object-fit: cover), so the browser
 * always fills the column and throws away the overflow. The column is narrow
 * and its height changes between the two pages, which means the crop is
 * unpredictable in BOTH axes:
 *
 *   - column narrower than the image  -> left and right are cut
 *   - column shorter  than the image  -> top and bottom are cut
 *
 * An earlier version left-aligned everything against x=84 and put the brand
 * line at the very foot; both got sliced off as soon as the viewport narrowed.
 *
 * So all content lives inside a centred box: SAFE_W wide, between SAFE_TOP and
 * SAFE_BOTTOM. Across every column ratio the store actually renders - about
 * 0.40 (md two-column on a cramped viewport) up to 1.20 (the short login card)
 * against this image's 0.667 - the visible region never shrinks inside that
 * box, so nothing readable is ever clipped. Only the gradient, the gauge arcs
 * and the wedge - all deliberately edge-to-edge - get cropped.
 *
 * Below the lg breakpoint the panel stacks under the form at auto height, so
 * no cropping happens there at all.
 */

const W = 800;
const H = 1200;   // 0.667 ratio, close to the tall narrow column it sits in

// Sized so nothing readable is clipped between column ratios 0.40 and 1.20,
// which covers the md two-column layout (narrowest, ~0.43 with devtools open)
// through to the short login card. Verified by simulating object-fit: cover.
const SAFE_W      = 460;              // centred content width
const SAFE_TOP    = 300;
const SAFE_BOTTOM = 900;

$FONT_BOLD = '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf';
$FONT_REG  = '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf';
$LOGO      = __DIR__ . '/../public/assets/img/steve_autoparts_logo.png';

$RED       = [0xE6, 0x2E, 0x04];
$RED_DEEP  = [0xA8, 0x1F, 0x02];
$DARK      = [0x21, 0x21, 0x29];
$DARK_DEEP = [0x12, 0x12, 0x18];

function vgrad($im, $top, $bottom, $h) {
    for ($y = 0; $y < $h; $y++) {
        $t = $y / ($h - 1);
        imageline($im, 0, $y, W, $y, imagecolorallocate(
            $im,
            (int) round($top[0] + ($bottom[0] - $top[0]) * $t),
            (int) round($top[1] + ($bottom[1] - $top[1]) * $t),
            (int) round($top[2] + ($bottom[2] - $top[2]) * $t)
        ));
    }
}

/** Concentric arcs suggesting a rev counter, ghosted into a corner. */
function gauge($im, $cx, $cy, $alpha = 104) {
    imagesetthickness($im, 3);
    $c = imagecolorallocatealpha($im, 255, 255, 255, $alpha);
    foreach ([260, 350, 440, 530, 620] as $r) {
        imagearc($im, $cx, $cy, $r * 2, $r * 2, 0, 360, $c);
    }
    imagesetthickness($im, 1);
}

/** Two-row checkered strip - the flag motif from the store banners. */
function checkerCentred($im, $cy, $cell, $cols, $rows = 2) {
    $a = imagecolorallocate($im, 255, 255, 255);
    $b = imagecolorallocatealpha($im, 0, 0, 0, 92);
    $x = (int) round((W - $cols * $cell) / 2);
    $y = (int) round($cy - ($rows * $cell) / 2);
    for ($r = 0; $r < $rows; $r++) {
        for ($c = 0; $c < $cols; $c++) {
            imagefilledrectangle(
                $im,
                $x + $c * $cell, $y + $r * $cell,
                $x + ($c + 1) * $cell - 1, $y + ($r + 1) * $cell - 1,
                (($r + $c) % 2 === 0) ? $a : $b
            );
        }
    }
}

function placeLogoCentred($im, $y, $size) {
    global $LOGO;
    if (!is_file($LOGO)) return;
    $logo = imagecreatefrompng($LOGO);
    imagecopyresampled($im, $logo, (int) round((W - $size) / 2), $y, 0, 0,
        $size, $size, imagesx($logo), imagesy($logo));
    imagedestroy($logo);
}

/** Draw TTF text horizontally centred on the canvas, return its width. */
function centredText($im, $size, $y, $color, $font, $text) {
    $box = imagettfbbox($size, 0, $font, $text);
    $w   = $box[2] - $box[0];
    imagettftext($im, $size, 0, (int) round((W - $w) / 2), $y, $color, $font, $text);
    return $w;
}

function wrap($font, $size, $text, $maxWidth) {
    $lines = [];
    $line  = '';
    foreach (explode(' ', $text) as $word) {
        $try = $line === '' ? $word : "$line $word";
        $box = imagettfbbox($size, 0, $font, $try);
        if (($box[2] - $box[0]) > $maxWidth && $line !== '') {
            $lines[] = $line;
            $line = $word;
        } else {
            $line = $try;
        }
    }
    if ($line !== '') $lines[] = $line;
    return $lines;
}

/**
 * @param string $variant 'dark' = dark field, red wedge at the foot
 *                        'red'  = red field, dark wedge at the foot
 */
function build($path, $variant, $eyebrow, $headline, $sub) {
    global $FONT_BOLD, $FONT_REG, $RED, $RED_DEEP, $DARK, $DARK_DEEP;

    $im = imagecreatetruecolor(W, H);
    imagealphablending($im, true);
    imageantialias($im, true);

    if ($variant === 'dark') {
        vgrad($im, $DARK_DEEP, $DARK, H);
        $wTop = $RED_DEEP; $wBot = $RED;
        $edgeL = H - 150; $edgeR = H - 260;
        $gaugeX = W + 90;
    } else {
        vgrad($im, $RED_DEEP, $RED, H);
        $wTop = $DARK; $wBot = $DARK_DEEP;
        $edgeL = H - 260; $edgeR = H - 150;
        $gaugeX = -90;
    }

    gauge($im, $gaugeX, 250);

    // Wedge: render the gradient separately, then copy only the region below
    // the diagonal. Purely decorative, so it is allowed to run off the edges.
    $band = imagecreatetruecolor(W, H);
    vgrad($band, $wTop, $wBot, H);
    for ($y = 0; $y < H; $y++) {
        for ($x = 0; $x < W; $x++) {
            if ($y >= $edgeL + ($edgeR - $edgeL) * ($x / (W - 1))) {
                imagesetpixel($im, $x, $y, imagecolorat($band, $x, $y));
            }
        }
    }
    imagedestroy($band);

    imagesetthickness($im, 2);
    imageline($im, 0, (int) $edgeL, W, (int) $edgeR,
        imagecolorallocatealpha($im, 255, 255, 255, 72));
    imagesetthickness($im, 1);

    $white = imagecolorallocate($im, 255, 255, 255);
    $soft  = imagecolorallocatealpha($im, 255, 255, 255, 46);

    // ---- everything below stays inside the safe zone ----
    $logoSize = 150;
    placeLogoCentred($im, SAFE_TOP, $logoSize);
    checkerCentred($im, SAFE_TOP + $logoSize + 46, 12, 9);

    $eyeY = SAFE_TOP + $logoSize + 118;
    centredText($im, 16, $eyeY, $soft, $FONT_BOLD,
        implode(' ', str_split(strtoupper($eyebrow))));

    // Headline lines are explicit so the ragging is designed, not accidental.
    $hSize = 37;
    $hLead = 52;

    $y = $eyeY + 74;
    foreach ($headline as $l) {
        centredText($im, $hSize, $y, $white, $FONT_BOLD, $l);
        $y += $hLead;
    }

    // Short centred rule instead of the old left-edge bar, which cropped away
    $ruleY = $y + 6;
    imagefilledrectangle($im, (int) (W / 2 - 34), $ruleY,
        (int) (W / 2 + 34), $ruleY + 4, $white);

    $y = $ruleY + 54;
    foreach (wrap($FONT_REG, 18, $sub, SAFE_W) as $l) {
        centredText($im, 18, $y, $soft, $FONT_REG, $l);
        $y += 30;
    }

    // No wordmark line here on purpose - the logo above already carries
    // "STEVE AUTOPARTS", and a second one collided with the subtitle.

    imagejpeg($im, $path, 90);
    imagedestroy($im);

    return filesize($path);
}

// Writes into public/uploads/all by default; pass a directory to override.
// Regenerating does NOT repoint the settings - if you change the filenames you
// must re-upload via Admin > Website Setup > Appearance, or update the matching
// rows in `uploads` and `business_settings` by hand.
$out = $argv[1] ?? __DIR__ . '/../public/uploads/all';

if (!is_dir($out)) {
    fwrite(STDERR, "Output directory not found: $out\n");
    exit(1);
}

$a = build("$out/steve-login-panel-v3.jpg", 'dark', 'Welcome back',
    ['Genuine parts.', 'Right fit.', 'Every time.'],
    'Track orders and check out faster.');

$b = build("$out/steve-register-panel-v3.jpg", 'red', 'Join us',
    ['Find the exact', 'part for your', 'vehicle.'],
    'Save your vehicles and track orders.');

echo "steve-login-panel-v3.jpg     " . number_format($a / 1024, 1) . " KB\n";
echo "steve-register-panel-v3.jpg  " . number_format($b / 1024, 1) . " KB\n";
