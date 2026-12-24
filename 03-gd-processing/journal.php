<?php
session_start();
if (empty($_SESSION['student'])) {
    header('Location: login.php');
    exit;
}
?><!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><title>Журнал</title></head><body><h1>Учебный журнал</h1><p>Вход выполнен.</p><img src="chart.php" alt="Средний балл" style="max-width:100%"><form action="logout.php" method="post"><button>Выйти</button></form></body></html>