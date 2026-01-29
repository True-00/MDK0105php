<!DOCTYPE html>
<html lang="ru">
<meta charset="UTF-8">
<title>Программирование на языке PHP</title>
<body>
	
	<h1>Регулярные выражения, часть 2</h1>

	<?php
		// 
		$user = "Сумароков Эльстон Иван Иванович";
		// $user = "Марков Виталий Александрович";

		// шаблон 
		// ... 
		 
		preg_match_all($pattern, $user, $matches);

		// echo "<pre>";
		// print_r($matches);

		echo "<h3>Данные о пользователе</h3>";

		echo "<b>Имя:</b> " . $matches[2][0] . "<br />";
		echo "<b>Отчество:</b> " . $matches[3][0] . "<br />";
		echo "<b>Фамилия:</b> " . $matches[1][0] . "<br />";
	?>

</body>
</html>