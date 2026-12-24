<?php
// Визитная карточка 600×300
$img = imagecreatetruecolor(600, 300);
$font = __DIR__ . '/fonts/DejaVuSans.ttf';
if (!is_file($font)) {
    $font = PHP_OS_FAMILY === 'Windows' ? 'C:/Windows/Fonts/arial.ttf' : '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf';
}
imagealphablending($img, true);
imagesavealpha($img, true);

// Вертикальный градиент
for ($y = 0; $y < 300; $y++) {
    $color = imagecolorallocate($img, 250 - (int)($y / 14), 251 - (int)($y / 20), 255 - (int)($y / 30));
    imageline($img, 0, $y, 599, $y, $color);
}
$navy = imagecolorallocate($img, 27, 44, 70);
$blue = imagecolorallocate($img, 48, 99, 140);
$teal = imagecolorallocate($img, 28, 141, 129);
$gold = imagecolorallocate($img, 222, 165, 73);
$gray = imagecolorallocate($img, 118, 133, 150);
$white = imagecolorallocate($img, 255, 255, 255);
$shadow = imagecolorallocatealpha($img, 22, 38, 65, 90);
$accent = imagecolorallocatealpha($img, 28, 141, 129, 25);

imagerectangle($img, 18, 18, 581, 281, $navy);
imagerectangle($img, 24, 24, 575, 275, $blue);
for ($x = 460; $x <= 560; $x += 12) {
    for ($y = 36; $y <= 84; $y += 12) {
        imagefilledellipse($img, $x, $y, 4, 4, $gray);
    }
}
imagefilledellipse($img, 102, 141, 112, 112, $shadow);
imagefilledellipse($img, 96, 135, 112, 112, $accent);
imagefilledellipse($img, 96, 135, 92, 92, $blue);
imagefilledellipse($img, 96, 135, 72, 72, $navy);
imagettftext($img, 27, 0, 69, 150, $white, $font, 'ИИ');

$name = 'Иванов Иван Иванович';
imagettftext($img, 21, 0, 169, 112, $shadow, $font, $name);
imagettftext($img, 21, 0, 167, 110, $navy, $font, $name);
imageline($img, 167, 126, 547, 126, $teal);
imagettftext($img, 13, 0, 167, 155, $blue, $font, 'Группа ИС-31 | 09.02.07');
imagettftext($img, 13, 0, 167, 182, $navy, $font, 'Информационные системы');
imagettftext($img, 13, 0, 167, 224, $navy, $font, 'student@example.com');
imagefilledrectangle($img, 167, 238, 182, 244, $gold);
imagefilledrectangle($img, 187, 238, 202, 244, $teal);
imagefilledrectangle($img, 207, 238, 222, 244, $blue);
imagepng($img, __DIR__ . '/card.png');
imagejpeg($img, __DIR__ . '/card.jpg', 90);
header('Content-Type: image/png');
imagepng($img);
imagedestroy($img);
