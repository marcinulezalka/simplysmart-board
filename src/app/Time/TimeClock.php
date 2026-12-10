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

namespace Simplysmart\Board\Time;

use Carbon\CarbonImmutable;
use Illuminate\Config\Repository;

/**
 * Reguła segmentu czasu (etap 4): dzień pracy liczony w strefie aplikacji, a trwający segment kończy się sam
 * o najbliższej północy albo po `board.time.max_running_hours` (`BOARD_TIME_MAX_RUNNING_HOURS`, domyślnie 10 h) —
 * co nastąpi pierwsze.
 */
final readonly class TimeClock
{
    /** Limit, gdy konfiguracja nie ma dodatniej liczby godzin. */
    public const int DEFAULT_MAX_RUNNING_HOURS = 10;

    public function __construct(
        private Repository $config,
    ) {}

    public function now(): CarbonImmutable
    {
        return CarbonImmutable::now($this->timezone());
    }

    /**
     * Dzień pracy chwili (data w strefie aplikacji).
     */
    public function workDate(CarbonImmutable $at): CarbonImmutable
    {
        return $at->setTimezone($this->timezone())->startOfDay();
    }

    /**
     * Najpóźniejszy koniec segmentu rozpoczętego o `$start`.
     */
    public function limitFor(CarbonImmutable $start): CarbonImmutable
    {
        $start = $start->setTimezone($this->timezone());

        return $start->addHours($this->maxRunningHours())->min($start->startOfDay()->addDay());
    }

    public function maxRunningHours(): int
    {
        $hours = $this->config->integer('board.time.max_running_hours', self::DEFAULT_MAX_RUNNING_HOURS);

        return $hours > 0 ? $hours : self::DEFAULT_MAX_RUNNING_HOURS;
    }

    public function timezone(): string
    {
        return $this->config->string('app.timezone', 'UTC');
    }
}
