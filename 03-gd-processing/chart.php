<?php
$data = ['Ivanov' => 4.5, 'Petrov' => 3.8, 'Sidorov' => 5.0, 'Smirnov' => 4.2, 'Orlov' => 4.7];
$img = imagecreatetruecolor(600, 330);
$white = imagecolorallocate($img, 255, 255, 255);
$blue = imagecolorallocate($img, 48, 99, 140);
$black = imagecolorallocate($img, 28, 41, 57);
$gray = imagecolorallocate($img, 218, 225, 232);
imagefill($img, 0, 0, $white);
imagestring($img, 5, 200, 20, 'Average grade', $black);
for ($i = 0; $i <= 5; $i++) {
    $y = 275 - $i * 43;
    imageline($img, 42, $y, 575, $y, $gray);
    imagestring($img, 3, 20, $y - 8, (string)$i, $black);
}
imageline($img, 42, 60, 42, 275, $black);
imageline($img, 42, 275, 575, 275, $black);
$x = 65;
foreach ($data as $name => $value) {
    $y = 275 - (int) round($value * 43);
    imagefilledrectangle($img, $x, $y, $x + 62, 274, $blue);
    imagestring($img, 4, $x + 17, $y - 19, number_format($value, 1), $black);
    imagestring($img, 3, $x, 285, $name, $black);
    $x += 104;
}
if (!is_dir(__DIR__ . '/uploads')) mkdir(__DIR__ . '/uploads', 0755, true);
imagepng($img, __DIR__ . '/uploads/chart.png');
header('Content-Type: image/png');
imagepng($img);
imagedestroy($img);
