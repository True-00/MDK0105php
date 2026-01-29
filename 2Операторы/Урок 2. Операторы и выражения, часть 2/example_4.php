<!DOCTYPE html>
<html lang="ru">
<meta charset="UTF-8">
<title>Программирование на языке PHP</title>
<body>

	<h1>Операторы и выражения часть 2</h1>
	<h2>Оператор подавления ошибок</h2>

	<?php
		// пытаемся подключить файл которого не существует
		$content = @include "content.txt";

		// пытаемся сделать то, что делать нельзя
		$res = @(2 + 'z6');  
		echo '$res = ', $res;
	?>

</body>
</html>