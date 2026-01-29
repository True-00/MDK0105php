<!DOCTYPE html>
<html lang="ru">
<meta charset="UTF-8">
<title>Программирование на языке PHP</title>
<body>

	<h1>Отправка форм</h1>
	
	<?php
		/* 
		загружая форму, не забудьте передать GET-параметр view ...
		не расстраивайте ослика
		
		?view=dump  -> отобразим данные формы объектом PHP
		?view=json  -> отобразим данные формы объектом JSON
		*/

		// ...
	?>

	<form action="server.php?view=<?php // GET-параметр  ?>" method="post">
		Название: <input type="text" name="name"><p>
		Алиас: <input type="text" name="alias"><p>
		Страна: <input type="text" name="country"><p>
		Год основания: <input type="text" name="date"><p>
		Стиль: <input type="text" name="style"><p>
		Изображение: <input type="text" name="path"><p>
		Контент: <textarea name="content"></textarea><p>
		Примечание: <input type="text" name="note"><p>

		<input type="submit">
	</form>

</body>
</html>