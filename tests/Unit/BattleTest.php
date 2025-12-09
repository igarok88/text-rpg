<?php

namespace Tests\Unit;

use App\Domain\Battle\Battle;
use App\Domain\Battle\State\EnemyTurn;
use App\Domain\Battle\State\PlayerTurn;
use App\Domain\Entity\Hero;
use App\Domain\ValueObject\Stats;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\Uuid;

class BattleTest extends TestCase
{
    public function testBattleTransitionsFromPlayerToEnemyTurnOnAttack(): void
    {
        // 1. Создаем манекенов (Героя и Монстра)
        $hero = new Hero(Uuid::uuid4(), 'Hero', new Stats(10, 10, 10));
        $monster = new Hero(Uuid::uuid4(), 'Monster', new Stats(10, 10, 10));

        // 2. Начинаем бой. Первый ход — Игрока.
        $battle = new Battle($hero, $monster, new PlayerTurn());

        // Проверяем, что сейчас действительно ход игрока
        $this->assertInstanceOf(PlayerTurn::class, $battle->getState());

        // 3. Игрок атакует
        $battle->handleInput('attack');

        // 4. Ожидаем, что состояние сменилось на Ход Врага
        $this->assertInstanceOf(EnemyTurn::class, $battle->getState());
    }
}
