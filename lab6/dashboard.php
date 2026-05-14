<?php
session_start();

if(!isset($_SESSION['user']))
{
header('Location: index.php');
exit();
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>Личный кабинет</title>
<link rel="stylesheet" href="css/style.css">
<script src="js/script.js" defer></script>
</head>
<body>

<header>
<h1>Добро пожаловать, <?php echo $_SESSION['user']; ?></h1>
</header>

<a href="logout.php">
<button>Выход</button>
</a>

<section class="tabs">

<h2>Добавление монеты</h2>

<input type="text" id="coinName" placeholder="Название монеты">
<div class="error" id="coinNameError"></div>

<input type="number" id="coinYear" placeholder="Год выпуска">
<div class="error" id="coinYearError"></div>

<input type="text" id="coinCountry" placeholder="Страна">
<div class="error" id="coinCountryError"></div>

<select id="coinMaterial">
<option value="">Материал</option>
<option>Серебро</option>
<option>Золото</option>
<option>Медь</option>
</select>
<div class="error" id="coinMaterialError"></div>

<input type="number" id="coinPrice" placeholder="Стоимость">
<div class="error" id="coinPriceError"></div>

<button onclick="saveCoin()">Добавить монету</button>

<h2>Мои заявки</h2>

<table id="coinsTable">
<tr>
<th>Название</th>
<th>Год</th>
<th>Страна</th>
<th>Материал</th>
<th>Стоимость</th>
</tr>
</table>

</section>

</body>
</html>