<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><title>Обработка графики GD</title><style>body{font:16px Arial;max-width:700px;margin:30px auto;padding:12px}section{border:1px solid #ddd;padding:18px;margin:15px 0}img{max-width:100%}</style></head><body><h1>Обработка изображений</h1><section>
<h2>Масштабирование и водяной знак</h2>
<form action="resize.php" method="post" enctype="multipart/form-data">
<input type="file" name="photo" accept="image/png,image/jpeg" required><button>Уменьшить до 300 px</button></form>
<p><a href="resize.php?width=300">Пример 300 px</a> | <a href="resize.php?width=450">Пример 450 px</a></p>
</section><section><h2>Средний балл пяти студентов</h2><img src="chart.php" alt="Диаграмма"></section>
<section><h2>Вход в учебный журнал</h2><a href="login.php">Открыть форму с CAPTCHA</a></section></body></html>