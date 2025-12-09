<?php

namespace Tests\Unit;

use App\Domain\Entity\Hero;
use App\Domain\ValueObject\Stats;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\Uuid;

class HeroTest extends TestCase
{
    public function testHeroCanAttackAnotherHero(): void
    {
        // 1. Создаем атакующего (Сила 10)
        $attacker = new Hero(
            Uuid::uuid4(),
            'Conan',
            new Stats(10, 5, 5)
        );

        // 2. Создаем жертву (Сила 5)
        $defender = new Hero(
            Uuid::uuid4(),
            'Goblin',
            new Stats(5, 5, 5)
        );

        // 3. Атакуем!
        // Формула урона в Stats: Strength * 2. Значит 10 * 2 = 20 урона.
        $damage = $attacker->attack($defender);

        $this->assertEquals(20, $damage);

        // 4. Проверяем, что у жертвы убавилось здоровье.
        // Было 100, минус 20 = 80.
        // Мы можем читать свойство health, так как оно public readonly, но не менять его.
        $this->assertEquals(80, $defender->getHealth()->current);
    }
}
