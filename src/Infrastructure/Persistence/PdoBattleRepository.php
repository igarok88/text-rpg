<?php

namespace App\Infrastructure\Persistence;

use App\Domain\Battle\Battle;
use App\Domain\Repository\BattleRepositoryInterface;
use Ramsey\Uuid\UuidInterface;
use PDO;

class PdoBattleRepository implements BattleRepositoryInterface
{
    public function __construct(private PDO $pdo) {}

    public function save(Battle $battle, UuidInterface $heroId): void
    {
        $serializedData = serialize($battle);

        // ИСПРАВЛЕНИЕ:
        // Добавляем "AS new_battle" и в UPDATE ссылаемся на "new_battle.state"
        $stmt = $this->pdo->prepare("
            INSERT INTO battles (hero_uuid, state) 
            VALUES (:uuid, :state)
            AS new_battle
            ON DUPLICATE KEY UPDATE state = new_battle.state
        ");

        $stmt->execute([
            ':uuid' => $heroId->toString(),
            ':state' => $serializedData
        ]);
    }

    public function findByHeroId(UuidInterface $heroId): ?Battle
    {
        $stmt = $this->pdo->prepare("SELECT state FROM battles WHERE hero_uuid = :uuid");
        $stmt->execute([':uuid' => $heroId->toString()]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        // Магия PHP: восстанавливаем объект из строки
        // Он будет помнить, чей был ход и сколько HP у монстра
        return unserialize($row['state']);
    }
}
