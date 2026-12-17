<?php

declare(strict_types=1);

/**
 * This file is part of simplysmart/board.
 *
 * Copyright (c) 2026 Marcin Ulezalka <marcin.ulezalka@simplysmart.pl>
 *
 * Licensed under the Simplysmart Restricted Source License 1.0.
 * See the LICENSE file distributed with this source code.
 */

namespace Simplysmart\Board\Tests\Integration\Support;

use PHPUnit\Framework\TestCase;
use Simplysmart\Board\Providers\BoardServiceProvider;

/**
 * Wartości configu `board.php` czytane przez `Repository::integer()` (`BoardServiceProvider`, `SyncMailbox`,
 * `TimeClock`) muszą być natywnym `int` — `env()` nie rzutuje liczbowego stringa z `.env`. Regresja: ustawienie
 * `BOARD_MAIL_SYNC_MINUTES` w `.env` serwera wywalało `schedule:run` co minutę błędem „must be an integer,
 * string given”, bo wartość z `.env` trafiała do configu bez rzutowania.
 */
class BoardConfigTest extends TestCase
{
    private const array ENV_VARS = [
        'BOARD_MAIL_SYNC_MINUTES',
        'BOARD_MAIL_INITIAL_DAYS',
        'BOARD_MAIL_BATCH',
        'BOARD_TIME_MAX_RUNNING_HOURS',
    ];

    protected function tearDown(): void
    {
        foreach (self::ENV_VARS as $variable) {
            putenv($variable);
        }

        parent::tearDown();
    }

    public function test_integer_settings_stay_integers_when_the_env_variable_is_a_string(): void
    {
        putenv('BOARD_MAIL_SYNC_MINUTES=15');
        putenv('BOARD_MAIL_INITIAL_DAYS=3');
        putenv('BOARD_MAIL_BATCH=50');
        putenv('BOARD_TIME_MAX_RUNNING_HOURS=12');

        $config = require BoardServiceProvider::ROOT . '/config/board.php';

        $this->assertSame(15, $config['mail']['sync_minutes']);
        $this->assertSame(3, $config['mail']['initial_days']);
        $this->assertSame(50, $config['mail']['batch']);
        $this->assertSame(12, $config['time']['max_running_hours']);
    }
}
