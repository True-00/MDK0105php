<!DOCTYPE html>
<html lang="ru">
<meta charset="UTF-8">
<title>Программирование на языке PHP</title>
<body>

	<h1>Константы</h1>
	
	<?php
		// значение константы - строка 
		define("CONSTANT", "Здравствуй, мир!");
		echo CONSTANT;
		echo "<p>";
		
		// значение константы - массив
		define('WEB', array(
		'PYTHON',
		'PHP',
		'PERL'
		)); 
		echo WEB[1];
		echo "<p>"; 
		
		// значение константы - выражение
		define("RADIUS", 3.14 * 9);
		echo RADIUS;
	?>
	
</body>
</html>