<?php
header('Content-Type: text/html; charset=UTF-8');
$query = is_string($_GET['search'] ?? null) ? trim($_GET['search']) : '';
echo 'Поисковый запрос: ' . htmlspecialchars($query, ENT_QUOTES, 'UTF-8');
echo '<p><a href="form.html">Назад</a></p>';
