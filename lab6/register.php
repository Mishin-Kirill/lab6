<?php
session_start();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>Регистрация</title>
<link rel="stylesheet" href="css/style.css">
<script src="js/script.js" defer></script>
</head>
<body>

<header>
<h1>Регистрация пользователя</h1>
</header>

<section class="form-block">

<input type="text" id="name" placeholder="Имя">
<div class="error" id="nameError"></div>

<input type="text" id="email" placeholder="Email">
<div class="error" id="emailError"></div>

<input type="text" id="loginReg" placeholder="Логин">
<div class="error" id="loginRegError"></div>

<input type="password" id="passwordReg" placeholder="Пароль">
<div class="error" id="passwordRegError"></div>

<select id="country">
<option value="">Выберите страну</option>
<option>Россия</option>
<option>Китай</option>
<option>США</option>
</select>
<div class="error" id="countryError"></div>

<button onclick="registerUser()">Зарегистрироваться</button>
<a href="index.php">
<button>Отмена</button>
</a>

</section>

</body>
</html>