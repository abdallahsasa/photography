<?php
ini_set('memory_limit', '512M');

// Background condition
function isBackground($r, $g, $b) {
    $max_diff = max(abs($r - $g), abs($g - $b), abs($r - $b));
    $avg = ($r + $g + $b) / 3;
    return ($avg > 185 && $max_diff < 15);
}

function removeBackground($inputPath, $outputPath) {
    $im = imagecreatefromjpeg($inputPath);
    if (!$im) {
        echo "Failed to load $inputPath\n";
        return;
    }
    
    $width = imagesx($im);
    $height = imagesy($im);
    
    // Create new truecolor image with alpha channel
    $out = imagecreatetruecolor($width, $height);
    imagealphablending($out, false);
    imagesavealpha($out, true);
    
    // Fill with transparent color
    $transparent = imagecolorallocatealpha($out, 0, 0, 0, 127);
    imagefill($out, 0, 0, $transparent);
    
    // Visited map as a flat string to save memory
    $visited = str_repeat("\0", $width * $height);
    
    // Queue for flood fill - flat array of 1D offsets to save memory
    $queue = [];
    
    // Initialize border pixels
    // Top and bottom borders
    for ($x = 0; $x < $width; $x++) {
        foreach ([0, $height - 1] as $y) {
            $offset = $y * $width + $x;
            if ($visited[$offset] === "\0") {
                $rgb = imagecolorat($im, $x, $y);
                $colors = imagecolorsforindex($im, $rgb);
                if (isBackground($colors['red'], $colors['green'], $colors['blue'])) {
                    $queue[] = $offset;
                    $visited[$offset] = "\1";
                }
            }
        }
    }
    // Left and right borders
    for ($y = 0; $y < $height; $y++) {
        foreach ([0, $width - 1] as $x) {
            $offset = $y * $width + $x;
            if ($visited[$offset] === "\0") {
                $rgb = imagecolorat($im, $x, $y);
                $colors = imagecolorsforindex($im, $rgb);
                if (isBackground($colors['red'], $colors['green'], $colors['blue'])) {
                    $queue[] = $offset;
                    $visited[$offset] = "\1";
                }
            }
        }
    }
    
    // BFS Flood Fill
    $head = 0;
    while ($head < count($queue)) {
        $offset = $queue[$head++];
        $cx = $offset % $width;
        $cy = (int)($offset / $width);
        
        // Check 4 neighbors
        $neighbors = [];
        if ($cx > 0) $neighbors[] = $offset - 1;
        if ($cx < $width - 1) $neighbors[] = $offset + 1;
        if ($cy > 0) $neighbors[] = $offset - $width;
        if ($cy < $height - 1) $neighbors[] = $offset + $width;
        
        foreach ($neighbors as $n_offset) {
            if ($visited[$n_offset] === "\0") {
                $nx = $n_offset % $width;
                $ny = (int)($n_offset / $width);
                
                $rgb = imagecolorat($im, $nx, $ny);
                $colors = imagecolorsforindex($im, $rgb);
                
                if (isBackground($colors['red'], $colors['green'], $colors['blue'])) {
                    $visited[$n_offset] = "\1";
                    $queue[] = $n_offset;
                }
            }
        }
    }
    
    // Copy pixels to output
    for ($y = 0; $y < $height; $y++) {
        for ($x = 0; $x < $width; $x++) {
            $offset = $y * $width + $x;
            if ($visited[$offset] === "\1") {
                imagesetpixel($out, $x, $y, $transparent);
            } else {
                $rgb = imagecolorat($im, $x, $y);
                imagesetpixel($out, $x, $y, $rgb);
            }
        }
    }
    
    imagepng($out, $outputPath);
    imagedestroy($im);
    imagedestroy($out);
    echo "Processed $inputPath -> $outputPath\n";
}

removeBackground(__DIR__ . '/../public/images/camera_body.png', __DIR__ . '/../public/images/camera_body_transparent.png');
removeBackground(__DIR__ . '/../public/images/camera_lens.png', __DIR__ . '/../public/images/camera_lens_transparent.png');
