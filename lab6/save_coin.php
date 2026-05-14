<?php
session_start();

$data = json_decode(file_get_contents('php://input'), true);

$errors = [];

if(strlen($data['coinName']) < 2)
{
$errors['coinNameError'] = 'Название слишком короткое';
}

if($data['coinYear'] < 1000)
{
$errors['coinYearError'] = 'Некорректный год';
}

if(empty($data['coinMaterial']))
{
$errors['coinMaterialError'] = 'Выберите материал';
}

if(!empty($errors))
{
echo json_encode([
'success' => false,
'errors' => $errors
]);
exit();
}

$coins = [];

if(file_exists('coins.json'))
{
$coins = json_decode(file_get_contents('coins.json'), true);
}

foreach($coins as $coin)
{
if(
$coin['user'] === $_SESSION['user'] &&
$coin['coinName'] === $data['coinName']
)
{
echo json_encode([
'success' => false,
'errors' => [
'coinNameError' => 'Такая монета уже существует'
]
]);

exit();
}
}

$data['user'] = $_SESSION['user'];

$coins[] = $data;

file_put_contents('coins.json', json_encode($coins));

echo json_encode([
'success' => true
]);