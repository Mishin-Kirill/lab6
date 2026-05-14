<?php
session_start();

$data = json_decode(file_get_contents('php://input'), true);

$login = trim($data['login']);
$password = trim($data['password']);

$users = [];

if(file_exists('users.json'))
{
$users = json_decode(file_get_contents('users.json'), true);
}

foreach($users as $user)
{
if($user['login'] === $login && $user['password'] === $password)
{
$_SESSION['user'] = $login;

echo json_encode([
'success' => true
]);

exit();
}
}

echo json_encode([
'success' => false,
'loginError' => 'Неверный логин или пароль'
]);
