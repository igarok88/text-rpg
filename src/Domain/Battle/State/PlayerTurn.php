<?php

namespace App\Domain\Battle\State;

use App\Domain\Battle\Battle;

class PlayerTurn implements BattleState
{
    public function enter(Battle $battle): void
    {
        // Здесь можно отправить событие на фронтенд: "Покажи кнопки атаки"
    }

    public function handleInput(Battle $battle, string $action): void
    {
        if ($action === 'attack') {
            $battle->hero->attack($battle->monster);

            // ПРОВЕРКА: Жив ли монстр?
            if ($battle->monster->getHealth()->current > 0) {
                // Если жив — передаем ход врагу
                $battle->transitionTo(new EnemyTurn());
            } else {
                // Если мертв — ничего не делаем (или переходим в состояние Victory)
                // Ход остается у игрока, но бой считается законченным
            }
        }
    }
}
