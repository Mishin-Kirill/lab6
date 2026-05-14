<?php
session_start();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>Авторизация</title>
<link rel="stylesheet" href="css/style.css">
<script src="js/script.js" defer></script>
</head>
<body>

<header>
<h1>Лабораторная работа №6</h1>
</header>

<section class="form-block">
<h2>Вход</h2>

<input type="text" id="login" placeholder="Логин">
<div class="error" id="loginError"></div>

<input type="password" id="password" placeholder="Пароль">
<div class="error" id="passwordError"></div>

<button onclick="loginUser()">Войти</button>
<a href="register.php">
<button>Регистрация</button>
</a>
</section>

</body>
</html>