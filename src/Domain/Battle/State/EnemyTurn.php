<?php

namespace App\Domain\Battle\State;

use App\Domain\Battle\Battle;
use App\Domain\Battle\State\PlayerTurn;

class EnemyTurn implements BattleState
{
    public function enter(Battle $battle): void
    {
        // Монстр бьет героя мгновенно
        $battle->monster->attack($battle->hero);

        // TODO: Здесь будет проверка на победу/поражение

        // Возвращаем ход игроку
        $battle->transitionTo(new PlayerTurn());
    }

    public function handleInput(Battle $battle, string $action): void
    {
        // Если игрок пытается нажать кнопки, пока ходит враг -> Ошибка
        throw new \Exception("Not your turn!");
    }
}
