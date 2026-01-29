<!DOCTYPE html>
<html lang="ru">
<meta charset="UTF-8">
<title>Программирование на языке PHP</title>
<body>

	<h1>Строки</h1>
	<h2>Использование фигурных скобок</h2>
	
	<?php
		$juice = "apple";
		
		echo "He drank some $juice juice.<p>";
		
		// некорректно, 's' - верный символ для имени переменной, но переменная имеет имя $juice но не $juices
		echo "He drank some juice made of $juices.<p>";
		
		// корректно, строго указан конец имени переменной с помощью фигурных скобок
		echo "He drank some juice made of ${juice}s.<p>";
	?>
	
</body>
</html>