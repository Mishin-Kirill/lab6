<?php
$data = json_decode(file_get_contents('php://input'), true);

$errors = [];

if(strlen($data['name']) < 2)
{
$errors['nameError'] = 'Имя слишком короткое';
}

if(!filter_var($data['email'], FILTER_VALIDATE_EMAIL))
{
$errors['emailError'] = 'Некорректный email';
}

if(strlen($data['password']) < 5)
{
$errors['passwordRegError'] = 'Пароль слишком короткий';
}

if(empty($data['country']))
{
$errors['countryError'] = 'Выберите страну';
}

if(!empty($errors))
{
echo json_encode([
'success' => false,
'errors' => $errors
]);
exit();
}

$users = [];

if(file_exists('users.json'))
{
$users = json_decode(file_get_contents('users.json'), true);
}

$users[] = $data;

file_put_contents('users.json', json_encode($users));

echo json_encode([
'success' => true
]);
