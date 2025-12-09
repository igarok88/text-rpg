<?php

namespace App\Domain\Repository;

use App\Domain\Entity\Hero;
use Ramsey\Uuid\UuidInterface;

interface HeroRepositoryInterface
{
    public function save(Hero $hero): void;

    // Возвращает null, если герой не найден

    //: Hero — Я верну Героя. Железобетонно. Если не найду — программа упадет с ошибкой.
    //: ?Hero — Я постараюсь вернуть Героя, но если не найду — верну null.
    public function findById(UuidInterface $id): ?Hero;
}
