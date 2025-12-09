<?php

namespace App\Application\Controller;

use App\Domain\Battle\Battle;
use App\Domain\Battle\State\PlayerTurn;
use App\Domain\Entity\Hero;
use App\Domain\Repository\BattleRepositoryInterface; // <-- Новый
use App\Domain\Repository\HeroRepositoryInterface;
use App\Domain\ValueObject\Stats;
use Ramsey\Uuid\Uuid;

class BattleController
{
    public function __construct(
        private HeroRepositoryInterface $heroRepository,
        private BattleRepositoryInterface $battleRepository // <-- Добавили зависимость
    ) {}

    public function getStatus(): void
    {
        if (!isset($_GET['id'])) {
            $this->jsonResponse(['error' => 'No ID'], 400);
            return;
        }

        $uuid = Uuid::fromString($_GET['id']);
        $hero = $this->heroRepository->findById($uuid);

        if (!$hero) {
            $this->jsonResponse(['error' => 'Not found'], 404);
            return;
        }

        // --- ВАЖНО: УПАКОВЫВАЕМ В heroState ---
        $response = [
            'heroState' => [ // <--- Вот этой "обертки" не хватало!
                'name' => $hero->getName(),
                'hp' => $hero->getHealth()->current,
                'max_hp' => $hero->getHealth()->max,
            ]
        ];

        // --- ДОБАВЛЯЕМ МОНСТРА (ЕСЛИ ЕСТЬ БОЙ) ---
        $battle = $this->battleRepository->findByHeroId($uuid);

        if ($battle) {
            $response['monsterState'] = [
                'name' => $battle->monster->getName(),
                'hp' => $battle->monster->getHealth()->current,
                'max_hp' => $battle->monster->getHealth()->max
            ];
            $response['message'] = "Бой продолжается...";
        } else {
            $response['message'] = "Врагов не видно.";
        }

        $this->jsonResponse($response);
    }

    public function attack(): void
    {
        $input = json_decode(file_get_contents('php://input'), true);
        $heroId = Uuid::fromString($input['hero_id']);

        $heroFromDb = $this->heroRepository->findById($heroId);
        $battle = $this->battleRepository->findByHeroId($heroId);

        if (!$heroFromDb) {
            $this->jsonResponse(['error' => 'Hero not found'], 404);
            return;
        }

        // 1. Создаем битву, если её совсем нет (первый запуск)
        if (!$battle) {
            $monster = new Hero(Uuid::uuid4(), 'Гоблин', new Stats(8, 5, 5));
            $battle = new Battle($heroFromDb, $monster, new PlayerTurn());
        }

        try {
            // 2. БОЙ (Наносим урон текущему монстру)
            $battle->handleInput('attack');
            $logMessage = "Раунд завершен.";

            // 3. ПРОВЕРКА СМЕРТИ
            if ($battle->monster->getHealth()->current <= 0) {

                $oldName = $battle->monster->getName();

                // А) ЛЕЧИМ ГЕРОЯ
                $battle->hero->heal(1000); // Полное здоровье

                // Б) СОЗДАЕМ НОВОГО МОНСТРА (Мгновенно!)
                $names = ['Орк', 'Злой Дух', 'Бандит', 'Скелет', 'Тролль', 'Вампир'];
                $newName = $names[array_rand($names)];

                $newMonster = new Hero(Uuid::uuid4(), $newName, new Stats(8, 5, 5));

                // В) ПОДМЕНЯЕМ БИТВУ
                // Мы берем нашего вылеченного героя и кидаем его в бой с новым монстром
                // Переменная $battle теперь содержит НОВУЮ битву
                $battle = new Battle($battle->hero, $newMonster, new PlayerTurn());

                $logMessage = "☠️ {$oldName} погиб! Вы восстановили здоровье. Появился {$newName}!";
            }

            // 4. СОХРАНЕНИЕ
            // Если монстр выжил — мы сохраняем старую битву.
            // Если умер — мы сохраняем НОВУЮ (она перезапишет старую в базе, так как hero_uuid тот же)
            $this->battleRepository->save($battle, $heroId);
            $this->heroRepository->save($battle->hero);

            // 5. ОТВЕТ
            // Здесь уже данные НОВОГО монстра (если старый умер)
            $this->jsonResponse([
                'message' => $logMessage,
                'heroState' => [
                    'name' => $battle->hero->getName(),
                    'hp' => $battle->hero->getHealth()->current,
                    'max_hp' => $battle->hero->getHealth()->max
                ],
                'monsterState' => [
                    'name' => $battle->monster->getName(), // <-- Тут будет уже новое имя
                    'hp' => $battle->monster->getHealth()->current, // <-- Тут будет 100% ХП
                    'max_hp' => $battle->monster->getHealth()->max
                ]
            ]);
        } catch (\Throwable $e) {
            $this->jsonResponse(['error' => $e->getMessage()], 500);
        }
    }

    private function jsonResponse(array $data, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode($data);
    }
}
