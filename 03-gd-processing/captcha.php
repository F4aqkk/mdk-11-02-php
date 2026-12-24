<?php
session_start();
$chars = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';
$code = '';
for ($i = 0; $i < 5; $i++) {
    $code .= $chars[random_int(0, strlen($chars) - 1)];
}
$_SESSION['captcha'] = $code;
$img = imagecreatetruecolor(180, 60);
$bg = imagecolorallocate($img, 240, 244, 248);
$ink = imagecolorallocate($img, 25, 50, 90);
$noise = imagecolorallocate($img, 175, 190, 204);
imagefill($img, 0, 0, $bg);
for ($i = 0; $i < 8; $i++) {
    imageline($img, random_int(0, 179), random_int(0, 59), random_int(0, 179), random_int(0, 59), $noise);
}
for ($i = 0; $i < 5; $i++) {
    imagestring($img, 5, 25 + $i * 30, random_int(12, 28), $code[$i], $ink);
}
header('Cache-Control: no-store');
header('Content-Type: image/png');
imagepng($img);
imagedestroy($img);
