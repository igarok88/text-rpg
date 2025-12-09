<?php

namespace App\Domain\Repository;

use App\Domain\Battle\Battle;
use Ramsey\Uuid\UuidInterface;

interface BattleRepositoryInterface
{
    public function save(Battle $battle, UuidInterface $heroId): void;
    public function findByHeroId(UuidInterface $heroId): ?Battle;
}
