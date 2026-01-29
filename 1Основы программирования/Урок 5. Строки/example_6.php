<!DOCTYPE html>
<html lang="ru">
<meta charset="UTF-8">
<title>Программирование на языке PHP</title>
<body>

	<h1>Строки</h1>
	<h2>Nowdoc синтаксис</h2>
	
	<?php
		// определим переменные
		$city = "Рим";
		$car = "Range Rover";
		$book = "Мастер и Маргарита";
		$team = "Pink Floyd";
		$symbol = "$";	
		
		echo <<<'HERE'
		<h3>В программе мы определили следующие переменные:</h3>
		$city = "Рим" <br />
		$car = "Range Rover" <br />
		$book = "Мастер и Маргарита" <br />
		$team = "Pink Floyd" <br />
		$symbol = "$";
HERE;
	?>
	
</body>
</html>