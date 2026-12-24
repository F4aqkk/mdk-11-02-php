# Визитная карточка (GD)

Слайд 12: холст 600×300, градиент, две рамки, декоративная линия, скруглённый акцент с полупрозрачностью и тенью, текст TrueType с тенью, узор, несколько цветов. Карточка выводится в браузер и сохраняется в PNG и JPEG. Данные студента демонстрационные; измените переменную $name и подписи при необходимости.

Нужен PHP 8 с GD и поддержкой FreeType. Из этой папки: `php -S 127.0.0.1:8000`, открыть http://127.0.0.1:8000/index.html.

Функции: imagecreatetruecolor, imagecolorallocate, imagecolorallocatealpha, imageline, imagerectangle, imagefilledellipse, imagefilledrectangle, imagettftext, imagepng, imagejpeg, imagedestroy.

Размеры готовых файлов: PNG — 17 378 байт; JPEG — 45 670 байт (качество 90). PNG здесь компактнее, потому что рисунок состоит из простых фигур и градиента.
