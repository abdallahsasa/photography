<?php
$im = imagecreatefromjpeg(__DIR__ . '/../public/images/camera_body.png');
for ($y = 0; $y < 20; $y += 5) {
    for ($x = 0; $x < 20; $x += 5) {
        $rgb = imagecolorat($im, $x, $y);
        $colors = imagecolorsforindex($im, $rgb);
        echo "Pixel at ($x, $y): R={$colors['red']}, G={$colors['green']}, B={$colors['blue']}, A={$colors['alpha']}\n";
    }
}
