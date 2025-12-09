<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Domain\Entity\Hero;
use App\Domain\ValueObject\Stats;
use App\Infrastructure\Persistence\PdoHeroRepository;
use Ramsey\Uuid\Uuid;

$pdo = require __DIR__ . '/../config/database.php';
$repo = new PdoHeroRepository($pdo);

// 1. Создаем героя
$uuid = Uuid::uuid4();
$hero = new Hero($uuid, "ConanDB", new Stats(20, 10, 10));

// 2. Сохраняем
echo "Saving hero...\n";
$repo->save($hero);

// 3. Загружаем обратно
echo "Loading hero...\n";
$loadedHero = $repo->findById($uuid);

if ($loadedHero->getName() === 'ConanDB') {
    echo "SUCCESS! Hero saved and loaded from MySQL.";
} else {
    echo "FAIL.";
}
