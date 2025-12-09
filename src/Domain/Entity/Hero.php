<?php

namespace App\Domain\Entity;

use App\Domain\ValueObject\Health;
use App\Domain\ValueObject\Stats;
use Ramsey\Uuid\UuidInterface;

class Hero
{
    private Health $health; //Строка private Health $health; читается так: "Я создаю приватное свойство с именем $health, которое обязано быть типа Health". аналогия с привычными типами: private int $age; — переменная $age (имя) должна быть Числом (тип). 
    private Stats $stats;

    public function __construct(
        private UuidInterface $id,
        private string $name,
        Stats $startingStats //к примеру new Stats(10, 5, 5)
    ) {
        $this->health = new Health(100, 100); // Все рождаются здоровыми
        $this->stats = $startingStats; //передача объекта по ссылке (Reference).
    }

    // Геттер для тестов и UI (чтение разрешено)
    public function getHealth(): Health
    {
        return $this->health;
    }

    public function attack(Hero $target): int
    {
        // Бизнес-логика: считаем урон на основе статов
        $damage = $this->stats->calculatePhysicalPower();

        // Мы говорим цели: "Получи урон!"
        $target->receiveDamage($damage);

        return $damage;
    }

    // ВНИМАНИЕ: Этот метод приватный (или protected). 
    // Снаружи нельзя просто так ранить героя, не пройдя через логику боя.
    // Но PHP не дает вызвать private метод другого объекта того же класса.
    // Трюк: В PHP объекты одного класса имеют доступ к private методам друг друга!
    private function receiveDamage(int $amount): void
    {
        // Мутация состояния через Value Object
        //получаем новый экземпляр класса Health, с новым значением (после выполнения takeDamage()), и ложим новый экземпляр класса в переменную health
        $this->health = $this->health->takeDamage($amount);
    }

    public function getId(): UuidInterface
    {
        return $this->id;
    }
    public function getName(): string
    {
        return $this->name;
    }
    public function getStats(): Stats
    {
        return $this->stats;
    }

    public function heal(int $amount): void
    {
        $newCurrent = min($this->health->max, $this->health->current + $amount);
        $this->health = new \App\Domain\ValueObject\Health($newCurrent, $this->health->max);
    }
}
