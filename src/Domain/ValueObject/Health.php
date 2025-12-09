<?php

namespace App\Domain\ValueObject;


//readonly class - это значит, что свойства класса можно записать только один раз (при создании), и никто не сможет их случайно изменить снаружи.
readonly class Health
{
    public function __construct(
        public int $current,
        public int $max
    ) {
        // Валидация: защита от некорректных данных прямо на входе
        if ($max <= 0) {
            throw new \InvalidArgumentException("Max health must be positive.");
        }

        if ($current > $max) {
            throw new \InvalidArgumentException("Current health cannot exceed max health.");
        }
    }

    // Метод получения урона

    //self - Этот метод вернет объект этого же класса. В данном случае self = Health.
    public function takeDamage(int $amount): self
    {
        // Умная логика: если здоровье уйдет в минус, ставим 0
        $newCurrent = max(0, $this->current - $amount);

        // Возвращаем НОВЫЙ объект (self), а не меняем текущий
        return new self($newCurrent, $this->max);
    }
}
