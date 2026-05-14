<?php
session_start();

$coins = [];

if(file_exists('coins.json'))
{
$coins = json_decode(file_get_contents('coins.json'), true);
}

$result = [];

foreach($coins as $coin)
{
if($coin['user'] === $_SESSION['user'])
{
$result[] = $coin;
}
}

echo json_encode($result);