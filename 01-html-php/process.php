<?php
header('Content-Type: text/html; charset=UTF-8');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Откройте <a href="form.html">форму</a>.');
}
$name = is_string($_POST['fname'] ?? null) ? trim($_POST['fname']) : '';
$group = is_string($_POST['group'] ?? null) ? trim($_POST['group']) : '';
$age = filter_var($_POST['fage'] ?? '', FILTER_VALIDATE_INT);
if ($name === '' || $group === '' || $age === false || $age < 16 || $age > 100) {
    echo 'Введите имя, группу и возраст от 16 до 100 лет.';
} else {
    echo 'Студент ' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') .
        ' (гр. ' . htmlspecialchars($group, ENT_QUOTES, 'UTF-8') .
        '), возраст ' . $age . '.';
}
echo '<p><a href="form.html">Назад</a></p>';
