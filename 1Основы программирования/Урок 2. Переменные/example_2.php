<!DOCTYPE html>
<html lang="ru">
<meta charset="UTF-8">
<title>Программирование на языке PHP</title>
<body>

	<h1>Переменные</h1>
	<h2>Выражения</h2>

	<?php
		// переводим евро в доллары
		$dollarsCount = 50 * 1.1342; // => 56,71
		
		// переводим доллары в рубли
		$rublesCount = $dollarsCount * 74.71;
		
		echo "50 EUR = ";
		echo $rublesCount;
		echo " RUB";
	?>
	
</body>
</html>