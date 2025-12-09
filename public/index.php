<?php

use App\Application\Controller\BattleController;
use App\Infrastructure\Persistence\PdoBattleRepository; // <-- Импорт
use App\Infrastructure\Persistence\PdoHeroRepository;

require __DIR__ . '/../vendor/autoload.php';

$pdo = require __DIR__ . '/../config/database.php';

// Создаем ДВА репозитория
$heroRepo = new PdoHeroRepository($pdo);
$battleRepo = new PdoBattleRepository($pdo); // <-- Новый

// Передаем оба в контроллер
$controller = new BattleController($heroRepo, $battleRepo);

// ... Дальше код роутера без изменений ...
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

if ($uri === '/api/hero' && $method === 'GET') {
    $controller->getStatus();
} elseif ($uri === '/api/battle/attack' && $method === 'POST') {
    $controller->attack();
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Not Found']);
}
