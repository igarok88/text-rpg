<?php

namespace Tests\Unit; //Это как почтовый адрес: PHP знает, что класс HeroTest живет по адресу Tests\Unit.

use App\Domain\ValueObject\Health; //эта запись говорит PHP: «В этом файле, когда я пишу просто Health, я имею в виду класс, который находится по адресу App\Domain\ValueObject\Health».
use PHPUnit\Framework\TestCase;

class HealthTest extends TestCase
{
    // Тест 1: Проверяем, что здоровье создается корректно
    public function testCanCreateHealth(): void //void - сообщает, что ф-ция ничего не возвращает
    {
        $health = new Health(100, 100);

        // AssertEquals проверяет, совпадают ли значения. 
        // Мы ожидаем, что current (текущее) здоровье = 100
        $this->assertEquals(100, $health->current);
    }

    // Тест 2: Проверяем, что нельзя создать здоровье больше максимума
    public function testCannotCreateCurrentHealthGreaterThanMax(): void
    {

        //InvalidArgumentException — это стандартный тип ошибки в PHP, который переводится как «Передан неправильный аргумент».
        //expectException — это команда в тестах (PHPUnit), которая говорит: «Я жду, что сейчас произойдет ошибка. Если ошибки не будет — значит, тест провален».

        //::class - берет класс InvalidArgumentException и превращает его в строку "InvalidArgumentException". Если вы решите переименовать класс, редактор сам обновит это название везде, где использовано ::class. PHP сам подставит полный путь (Namespace).
        $this->expectException(\InvalidArgumentException::class);
        new Health(150, 100); // 150 > 100, должно выбросить ошибку
    }

    // Тест 3: Логика урона. Здоровье не должно падать ниже нуля.
    public function testTakeDamage(): void
    {
        $health = new Health(100, 100);
        $newHealth = $health->takeDamage(120); // Наносим 120 урона

        // Старый объект не изменился (иммутабельность)
        $this->assertEquals(100, $health->current);
        // Новый объект равен 0 (а не -20)
        $this->assertEquals(0, $newHealth->current);
    }
}
