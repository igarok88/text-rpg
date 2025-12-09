<?php

namespace App\Domain\Battle\State;

use App\Domain\Battle\Battle;


// Interface (Интерфейс) в PHP — это контракт или свод правил. Это не код, который что-то делает. Это описание того, что класс должен уметь делать. Простыми словами: Интерфейс отвечает на вопрос «ЧТО?», а класс отвечает на вопрос «КАК?».

//Интерфейс BattleState — это общая инструкция для всех этих режимов. Он говорит: «Любой режим боя ОБЯЗАН уметь делать две вещи: войти в него и обработать нажатия кнопок».
interface BattleState
{
    // Срабатывает автоматически при входе в этот ход
    public function enter(Battle $battle): void;

    // Срабатывает, когда игрок что-то нажимает (Attack, Heal и т.д.)
    public function handleInput(Battle $battle, string $action): void;
}
