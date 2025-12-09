<?php

namespace App\Infrastructure\Persistence;

use App\Domain\Entity\Hero;
use App\Domain\Repository\HeroRepositoryInterface;
use App\Domain\ValueObject\Stats;
use Ramsey\Uuid\Uuid;
use Ramsey\Uuid\UuidInterface;

class PdoHeroRepository implements HeroRepositoryInterface
{
    // Мы получаем готовое подключение к БД (PDO) через конструктор.
    // Это называется внедрением зависимости (Dependency Injection).
    public function __construct(
        private \PDO $pdo
    ) {}

    public function save(Hero $hero): void
    {
        // В реальном коде нам нужно получить доступ к приватным свойствам.
        // Пока сделаем допущение, что у нас есть геттеры или мы используем Reflection.
        // Для простоты обучения, давай добавим геттеры в Hero (см. задание ниже),
        // или используем Reflection (более сложно).
        // Пойдем простым путем: предположим, что вы добавите getStats() и getName() в Hero.

        // Используем синтаксис "AS new_hero" (MySQL 8.0+).
        // Это позволяет в UPDATE части брать значения, которые мы уже передали в VALUES,
        // не дублируя параметры :str, :agi и т.д.
        $sql = "
            INSERT INTO heroes (uuid, name, strength, agility, intelligence)
            VALUES (:uuid, :name, :str, :agi, :int)
            AS new_hero
            ON DUPLICATE KEY UPDATE
            strength = new_hero.strength,
            agility = new_hero.agility,
            intelligence = new_hero.intelligence
        ";

        $stmt = $this->pdo->prepare($sql);

        $stats = $hero->getStats(); // Нам понадобится этот метод

        $stmt->execute([
            ':uuid' => $hero->getId()->toString(), // И этот
            ':name' => $hero->getName(),           // И этот
            ':str'  => $stats->strength,
            ':agi'  => $stats->agility,
            ':int'  => $stats->intelligence,
        ]);
    }

    public function findById(UuidInterface $id): ?Hero
    {
        $stmt = $this->pdo->prepare("SELECT * FROM heroes WHERE uuid = :uuid");
        $stmt->execute([':uuid' => $id->toString()]);

        $row = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        // ВОССОЗДАНИЕ: Превращаем массив из БД обратно в Объект
        return new Hero(
            Uuid::fromString($row['uuid']), // Статический метод (::). Возьми текст из базы данных и восстанови из него тот самый уникальный идентификатор (объект), который был у героя раньше
            $row['name'],
            new Stats(
                (int)$row['strength'],
                (int)$row['agility'],
                (int)$row['intelligence']
            )
        );
    }
}
