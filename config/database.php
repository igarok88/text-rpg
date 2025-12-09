<?php
// Возвращает готовое подключение PDO
$dsn = "mysql:host=db;dbname=rpg;charset=utf8mb4";
$user = "root"; // В продакшене так делать нельзя, пароли в ENV!
$pass = "root";

$pdo = new PDO($dsn, $user, $pass);

// Включаем строгий режим ошибок и отключаем эмуляцию (защита от SQL Injection)
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

return $pdo;
