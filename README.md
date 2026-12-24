# МДК 11.02 — практические работы PHP

Каждую работу можно скачать отдельно в ZIP. В архиве исходники, инструкция запуска и готовые примеры (где предусмотрены заданием).

| Работа | Исходники | Скачать |
|---|---|---|
| 1. Передача данных из HTML в PHP, работа с веб-формами | [Папка](01-html-php/) | [ZIP](https://github.com/F4aqkk/mdk-11-02-php/raw/refs/heads/main/downloads/01-html-php.zip) |
| 2. GD: визитная карточка | [Папка](02-gd-card/) | [ZIP](https://github.com/F4aqkk/mdk-11-02-php/raw/refs/heads/main/downloads/02-gd-card.zip) |
| 3. GD: обработка изображений, диаграмма и CAPTCHA | [Папка](03-gd-processing/) | [ZIP](https://github.com/F4aqkk/mdk-11-02-php/raw/refs/heads/main/downloads/03-gd-processing.zip) |

## Запуск

PHP 8 с расширением GD (для работ 2 и 3), поддержка FreeType для визитки.
Из корня репозитория:

```bash
php -S 127.0.0.1:8000
```

- http://127.0.0.1:8000/01-html-php/form.html
- http://127.0.0.1:8000/02-gd-card/index.html
- http://127.0.0.1:8000/03-gd-processing/index.php

Проверено на PHP 8.4.29: синтаксис всех PHP-скриптов, отправка GET/POST, валидация, генерация PNG/JPEG, масштабирование, загрузка файла, диаграмма, вход с одноразовой CAPTCHA, выход. Данные в работах демонстрационные.
