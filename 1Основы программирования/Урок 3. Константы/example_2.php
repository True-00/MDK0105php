<!DOCTYPE html>
<html lang="ru">
<meta charset="UTF-8">
<title>Программирование на языке PHP</title>
<body>

	<h1>Константы</h1>
	
	<?php
		// скалярное значение
		const CONSTANT = 'Земля прощай!';
		echo CONSTANT;
		echo "<br />";
		
		// скалярное выражение
		const ANOTHER_CONST = CONSTANT . ' В добрый путь!';
		echo ANOTHER_CONST;
		echo "<br />";
		
		// массив скалярных значений
		const AUTHOR = array('Довлатов', 'Чехов', 'Ерофеев');
		echo AUTHOR[1];
	?>
	
</body>
</html>