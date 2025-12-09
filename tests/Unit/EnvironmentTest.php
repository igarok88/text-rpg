<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class EnvironmentTest extends TestCase
{
    // Тест проверяет, что версия PHP 8.2 или выше
    public function testPhpVersionIsEightTwoOrHigher(): void
    {
        $this->assertGreaterThanOrEqual(
            '8.2.0',
            phpversion(),
            'The application requires PHP 8.2+ for readonly classes.'
        );
    }
}
