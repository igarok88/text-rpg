<?php

namespace App\Domain\ValueObject;


//readonly - это значит, что после создания объекта $stats, изменить его свойства (например, $stats->strength = 999) будет невозможно технически. PHP сам выдаст ошибку. Поэтому нам не нужно писать тест на попытку изменения данных — язык PHP гарантирует это сам.
readonly class Stats
{
    public function __construct(
        public int $strength,
        public int $agility,
        public int $intelligence
    ) {}

    // Пример логики: Сила влияет на урон
    public function calculatePhysicalPower(): int
    {
        return $this->strength * 2;
    }
}
