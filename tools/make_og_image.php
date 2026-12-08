<?php
/**
 * Global SEO share image (Open Graph / Twitter summary_large_image).
 *
 * 1200x630 is the size both Facebook and Twitter expect for a large card.
 * Same visual language as the auth panels: dark #212129 field, brand red
 * #e62e04 wedge, ghosted gauge arcs, mascot logo, checkered strip.
 *
 * Content is kept well inside the frame because some surfaces re-crop the
 * card to a squarer ratio.
 */

const W = 1200;
const H = 630;

$FONT_BOLD = '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf';
$FONT_REG  = '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf';
$LOGO      = __DIR__ . '/../public/assets/img/steve_autoparts_logo.png';

$RED       = [0xE6, 0x2E, 0x04];
$DARK      = [0x21, 0x21, 0x29];
$DARK_DEEP = [0x12, 0x12, 0x18];

$im = imagecreatetruecolor(W, H);
imagealphablending($im, true);
imageantialias($im, true);

// Base gradient
for ($y = 0; $y < H; $y++) {
    $t = $y / (H - 1);
    imageline($im, 0, $y, W, $y, imagecolorallocate(
        $im,
        (int) round($DARK_DEEP[0] + ($DARK[0] - $DARK_DEEP[0]) * $t),
        (int) round($DARK_DEEP[1] + ($DARK[1] - $DARK_DEEP[1]) * $t),
        (int) round($DARK_DEEP[2] + ($DARK[2] - $DARK_DEEP[2]) * $t)
    ));
}

// Ghosted gauge arcs, bleeding off the right edge
imagesetthickness($im, 3);
$arc = imagecolorallocatealpha($im, 255, 255, 255, 108);
foreach ([200, 280, 360, 440] as $r) {
    imagearc($im, W - 90, 150, $r * 2, $r * 2, 0, 360, $arc);
}
imagesetthickness($im, 1);

// Red wedge along the foot
$edgeL = H - 90;
$edgeR = H - 170;
$red   = imagecolorallocate($im, $RED[0], $RED[1], $RED[2]);
imagefilledpolygon($im, [0, $edgeL, W, $edgeR, W, H, 0, H], 4, $red);
imagesetthickness($im, 2);
imageline($im, 0, $edgeL, W, $edgeR, imagecolorallocatealpha($im, 255, 255, 255, 80));
imagesetthickness($im, 1);

$white = imagecolorallocate($im, 255, 255, 255);
$soft  = imagecolorallocatealpha($im, 255, 255, 255, 44);

// Mascot logo on the left
$logoSize = 210;
if (is_file($LOGO)) {
    $logo = imagecreatefrompng($LOGO);
    imagecopyresampled($im, $logo, 80, 130, 0, 0, $logoSize, $logoSize,
        imagesx($logo), imagesy($logo));
    imagedestroy($logo);
}

$textLeft = 80 + $logoSize + 60;

// Checkered strip
$cell = 13;
for ($r = 0; $r < 2; $r++) {
    for ($c = 0; $c < 9; $c++) {
        imagefilledrectangle(
            $im,
            $textLeft + $c * $cell, 150 + $r * $cell,
            $textLeft + ($c + 1) * $cell - 1, 150 + ($r + 1) * $cell - 1,
            (($r + $c) % 2 === 0) ? $white : imagecolorallocatealpha($im, 0, 0, 0, 92)
        );
    }
}

imagettftext($im, 44, 0, $textLeft, 250, $white, $FONT_BOLD, 'Auto Parts for Every');
imagettftext($im, 44, 0, $textLeft, 310, $white, $FONT_BOLD, 'Make & Model');

imagefilledrectangle($im, $textLeft, 348, $textLeft + 78, 352, $white);

// Double-quoted so \u{} is interpreted; single quotes emit the escape literally
imagettftext($im, 21, 0, $textLeft, 405, $soft, $FONT_REG,
    "33,000+ parts  \u{00B7}  Fast delivery  \u{00B7}  Easy returns");
imagettftext($im, 19, 0, $textLeft, 445, $soft, $FONT_REG,
    'Search by year, make and model');

imagettftext($im, 18, 0, 80, H - 32, $white, $FONT_BOLD,
    implode(' ', str_split('STEVEAUTOPARTS.COM')));

$out = $argv[1] ?? __DIR__ . '/../public/uploads/all';
if (!is_dir($out)) {
    fwrite(STDERR, "Output directory not found: $out\n");
    exit(1);
}

$path = "$out/steve-og-share.jpg";
imagejpeg($im, $path, 90);
imagedestroy($im);

echo basename($path) . '  ' . number_format(filesize($path) / 1024, 1) . " KB\n";
