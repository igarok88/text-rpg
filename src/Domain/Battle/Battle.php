<?php

namespace App\Domain\Battle;

use App\Domain\Entity\Hero;
use App\Domain\Battle\State\BattleState;

class Battle
{
    private BattleState $state;

    public function __construct(
        public readonly Hero $hero,
        public readonly Hero $monster,
        BattleState $initialState
    ) {
        // Устанавливаем начальное состояние (обычно Ход Игрока)
        $this->transitionTo($initialState);
    }

    // Главный метод переключения "светофора"
    public function transitionTo(BattleState $newState): void
    {
        $this->state = $newState;
        // Как только переключили — запускаем логику входа (enter)
        $this->state->enter($this);
    }

    // Передаем управление текущему состоянию
    public function handleInput(string $action): void
    {
        // Мы передаем САМОГО СЕБЯ (объект Battle) внутрь состояния
        $this->state->handleInput($this, $action);
    }

    // Метод для тестов, чтобы узнать, чей сейчас ход
    public function getState(): BattleState
    {
        return $this->state;
    }
}
