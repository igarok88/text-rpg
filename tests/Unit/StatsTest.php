<?php

namespace Tests\Unit;

use App\Domain\ValueObject\Stats;
use PHPUnit\Framework\TestCase;

class StatsTest extends TestCase
{
    // ТЕСТ 1: Проверяем, что Характеристики сохраняются правильно
    // Это как проверка чемодана: что положили, то и должны достать.
    public function testCanCreateStats(): void
    {
        // 1. Arrange (Дано)
        $strength = 10;
        $agility = 20;
        $intelligence = 5;

        // 2. Act (Действие)
        $stats = new Stats($strength, $agility, $intelligence);

        // 3. Assert (Проверка)
        // Проверяем каждое поле отдельно
        //assertSame - это строгая проверка. Она убеждается, что вернулось именно число 20 (integer), а не строка "20" (string).
        $this->assertSame($strength, $stats->strength);
        $this->assertSame($agility, $stats->agility);
        $this->assertSame($intelligence, $stats->intelligence);
    }

    // ТЕСТ 2: Проверяем математику (Сила * 2)
    public function testPhysicalPowerCalculation(): void
    {
        // Нам важна только Сила (10), остальные параметры могут быть любыми
        $stats = new Stats(10, 5, 5);

        // Ожидаем: 10 * 2 = 20
        $this->assertSame(20, $stats->calculatePhysicalPower());
    }
}
