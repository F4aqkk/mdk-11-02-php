<?php
session_start();
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $answer = is_string($_POST['captcha'] ?? null) ? strtoupper(trim($_POST['captcha'])) : '';
    $stored = $_SESSION['captcha'] ?? '';
    unset($_SESSION['captcha']); // код одноразовый даже при ошибке
    if ($stored === '' || !hash_equals($stored, $answer)) {
        $message = 'Неверный код CAPTCHA.';
    } elseif (($_POST['login'] ?? '') === 'student' && ($_POST['password'] ?? '') === 'demo123') {
        session_regenerate_id(true);
        $_SESSION['student'] = true;
        header('Location: journal.php');
        exit;
    } else {
        $message = 'Неверный логин или пароль.';
    }
}
?><!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><title>Вход в журнал</title></head><body style="font-family:Arial;max-width:420px;margin:36px auto">
<h1>Учебный журнал</h1>
<p>Демонстрационные данные: student / demo123</p>
<p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
<form method="post" action="login.php">
<p><label>Логин <input name="login" required></label></p>
<p><label>Пароль <input type="password" name="password" required></label></p>
<img src="captcha.php" alt="Код CAPTCHA">
<p><label>Код <input name="captcha" maxlength="5" required></label></p>
<button>Войти</button><a href="login.php">Обновить код</a>
</form><p><a href="index.php">Назад</a></p></body></html>