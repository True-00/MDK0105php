<!DOCTYPE html>
<html lang="ru">
<meta charset="UTF-8">
<title>Программирование на языке PHP</title>
<body>
	
	<h1>Переменные</h1>
	<h2>Магические числа</h2>
	
	<?php
		$dollarPerEuro = 1.1342;
		$rublePerDollar = 74.71;

		$eurosCount = 40;
		$dollarsCount = $eurosCount * $dollarPerEuro;
		$rublesCount = $dollarsCount * $rublePerDollar;

		echo "50 EUR = ", ($rublesCount),  " RUB";
		
	?>
	
</body>
</html>