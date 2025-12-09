# ⚔️ Text RPG (Clean Architecture & DDD)

Пошаговая текстовая RPG игра, реализованная на **чистом PHP 8.2** (без фреймворков) с использованием принципов **Domain-Driven Design (DDD)** и **Clean Architecture**.

Проект демонстрирует профессиональный подход к разработке: от настройки Docker-окружения до реализации сложных паттернов проектирования и SPA-фронтенда.

## 🚀 Технологический стек

- **Backend:** PHP 8.2 (Pure, No Frameworks)
- **Database:** MySQL 8.0
- **Frontend:** Vanilla JavaScript (ES6+), Fetch API
- **Infrastructure:** Docker, Docker Compose, Nginx
- **Testing:** PHPUnit (TDD approach)

## 🏗 Архитектура и Паттерны

В проекте не используются ORM (как Eloquent) или MVC-фреймворки (как Laravel). Вся архитектура построена с нуля для демонстрации понимания внутренних процессов:

- **Clean Architecture:** Разделение на слои `Domain` (бизнес-логика), `Application` (контроллеры) и `Infrastructure` (база данных).
- **DDD (Domain-Driven Design):**

  - **Entities:** `Hero`, `Item` (имеют идентичность).
  - **Value Objects:** `Health`, `Stats` (иммутабельные объекты, валидирующие сами себя).

- **State Pattern:** Управление ходом боя (`PlayerTurn` ↔ `EnemyTurn`). Логика переходов инкапсулирована в классах состояний.
- **Data Mapper / Repository:** Полное отделение логики сохранения от бизнес-объектов (в отличие от Active Record).
- **Single Table Inheritance:** Полиморфное хранение предметов (`Weapon`, `Potion`) в одной таблице базы данных.
- **Front Controller:** Единая точка входа (`index.php`) с кастомным роутингом.

## 🛠 Установка и запуск

1.  **Клонировать репозиторий:**

    Bash

        git clone https://github.com/igarok88/text-rpg.git
        cd text-rpg

2.  **Запустить контейнеры Docker:**

    Bash

        docker-compose up -d --build

3.  **Установить зависимости (Composer):**

    Bash

        docker-compose exec app composer install

4.  **Инициализировать Базу Данных:** Выполните следующую команду в терминале для создания таблиц и добавления предметов:

    Bash

        docker-compose exec db mysql -u root -proot rpg -e "
        CREATE TABLE IF NOT EXISTS heroes (
            uuid CHAR(36) PRIMARY KEY,
            name VARCHAR(255),
            strength INT,
            agility INT,
            intelligence INT
        );

        CREATE TABLE IF NOT EXISTS battles (
            hero_uuid CHAR(36) PRIMARY KEY,
            state LONGTEXT NOT NULL
        );

        CREATE TABLE IF NOT EXISTS items (
            id INT AUTO_INCREMENT PRIMARY KEY,
            type VARCHAR(32) NOT NULL,
            name VARCHAR(255) NOT NULL,
            effect_value INT NOT NULL
        );
        "

5.  **Создать героя:**

    Bash

        # Создаст тестового героя и вернет его UUID
        curl http://localhost:8080/test_db.php

    _Скопируйте полученный UUID._

6.  **Настроить Frontend:** Откройте файл `public/game.js` и вставьте UUID вашего героя в первую строку:

    JavaScript

        const HERO_ID = 'ваши-цифры-uuid';

## 🎮 Как играть

1.  Откройте в браузере: `http://localhost:8080/index.html`
2.  Нажмите кнопку **ATTACK**.
3.  **Геймплей:**

    - Вы атакуете монстра.
    - Монстр атакует в ответ (если выжил).
    - Весь процесс сохраняется в БД после каждого действия.
    - При перезагрузке страницы бой продолжается с того же места.

4.  **Победа:**
    - Герой полностью восстанавливает здоровье.
    - При следующей атаке появляется новый монстр со случайным именем.

## 📂 Структура проекта

```
├── config/
│ └── database.php # Настройки подключения к БД
├── database/
│ └── schema.sql # SQL для создания таблиц
├── docker/
│ └── nginx/
│ ├── default.conf # Конфиг Nginx
│ └── Dockerfile # Сборка образа Nginx
├── public/ # Публичная папка (доступна из браузера)
│ ├── game.js # Логика фронтенда (SPA)
│ ├── index.html # Главная страница
│ ├── index.php # Точка входа (Front Controller)
│ └── test_db.php # Скрипт проверки БД
├── src/ # Исходный код (Clean Architecture)
│ ├── Application/
│ │ └── Controller/
│ │ └── BattleController.php # Обработка API запросов
│ ├── Domain/ # Бизнес-логика (Ядро)
│ │ ├── Battle/
│ │ │ ├── State/ # Паттерн "Состояние"
│ │ │ │ ├── BattleState.php
│ │ │ │ ├── EnemyTurn.php
│ │ │ │ └── PlayerTurn.php
│ │ │ └── Battle.php # Агрегат Битвы
│ │ ├── Entity/
│ │ │ └── Hero.php # Сущность Героя
│ │ ├── Repository/ # Интерфейсы репозиториев
│ │ │ ├── BattleRepositoryInterface.php
│ │ │ └── HeroRepositoryInterface.php
│ │ └── ValueObject/ # Объекты-значения
│ │ ├── Health.php
│ │ └── Stats.php
│ └── Infrastructure/ # Работа с базой данных
│ └── Persistence/
│ ├── PdoBattleRepository.php
│ └── PdoHeroRepository.php
├── tests/ # Тесты
│ └── Unit/
│ ├── BattleTest.php
│ ├── EnvironmentTest.php
│ ├── HealthTest.php
│ ├── HeroTest.php
│ └── StatsTest.php
├── composer.json # Зависимости проекта
├── composer.lock
├── docker-compose.yml # Описание контейнеров
├── phpunit.xml # Настройки тестов
└── README.md # Документация
```
