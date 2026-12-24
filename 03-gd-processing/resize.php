<?php
// Используем только изображения JPEG или PNG.
$width = filter_var($_GET['width'] ?? 300, FILTER_VALIDATE_INT);
if ($width === false || $width < 100 || $width > 1000) {
    http_response_code(400);
    exit('Ширина должна быть от 100 до 1000.');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $file = $_FILES['photo'] ?? [];
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK ||
        ($file['size'] ?? 0) > 5 * 1024 * 1024 || !is_uploaded_file($file['tmp_name'])) {
        http_response_code(400);
        exit('Загрузите PNG/JPEG до 5 МБ.');
    }
    $path = $file['tmp_name'];
} else {
    $path = __DIR__ . '/sample.png';
}
$info = @getimagesize($path);
if (!$info || $info[0] < 1 || $info[1] < 1 || $info[0] * $info[1] > 12000000 ||
    !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG], true)) {
    http_response_code(400);
    exit('Неподдерживаемое изображение.');
}
[$w, $h, $type] = $info;
$src = $type === IMAGETYPE_JPEG ? @imagecreatefromjpeg($path) : @imagecreatefrompng($path);
if (!$src) { http_response_code(400); exit('Файл повреждён.'); }
$newH = max(1, (int) round($h * $width / $w));
if ($newH > 4000) { http_response_code(400); exit('Слишком большое соотношение сторон.'); }
$img = imagecreatetruecolor($width, $newH);
imagealphablending($img, false);
imagesavealpha($img, true);
imagecopyresampled($img, $src, 0, 0, 0, 0, $width, $newH, $w, $h);
imagealphablending($img, true);
$dark = imagecolorallocatealpha($img, 0, 0, 0, 35);
$white = imagecolorallocate($img, 255, 255, 255);
$text = 'journal.local';
$x = max(0, $width - imagefontwidth(3) * strlen($text) - 10);
$y = max(0, $newH - 24);
imagefilledrectangle($img, max(0, $x - 4), $y, $width - 1, $newH - 1, $dark);
imagestring($img, 3, $x, $y + 3, $text, $white);
if (!is_dir(__DIR__ . '/uploads')) mkdir(__DIR__ . '/uploads', 0755, true);
imagepng($img, __DIR__ . '/uploads/resized.png');
header('Content-Type: image/png');
imagepng($img);
imagedestroy($src);
imagedestroy($img);
