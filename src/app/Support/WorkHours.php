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

namespace Simplysmart\Board\Support;

use Carbon\CarbonImmutable;
use Illuminate\Config\Repository;

/**
 * Godziny pracy zespołu z `board.work_hours` (`BOARD_WORK_HOURS_START`, `BOARD_WORK_HOURS_END`, `BOARD_WORK_DAYS`):
 * okno dnia w minutach od północy i dni tygodnia ISO (1 = poniedziałek). Wartość spoza formatu wraca do domyślnej
 * (08:00–16:00, pn–pt), więc literówka w `.env` nie zatrzymuje liczenia SLA.
 */
final readonly class WorkHours
{
    public const string DEFAULT_START = '08:00';

    public const string DEFAULT_END = '16:00';

    public const string DEFAULT_DAYS = '1,2,3,4,5';

    /**
     * @param list<int> $days
     */
    public function __construct(
        public int $startMinute,
        public int $endMinute,
        public array $days,
    ) {}

    public static function fromConfig(Repository $config): self
    {
        $start = self::minuteOf($config->string('board.work_hours.start', self::DEFAULT_START)) ?? self::minuteOf(self::DEFAULT_START) ?? 0;
        $end = self::minuteOf($config->string('board.work_hours.end', self::DEFAULT_END)) ?? self::minuteOf(self::DEFAULT_END) ?? 0;
        $days = self::daysOf($config->string('board.work_hours.days', self::DEFAULT_DAYS));

        if ($end <= $start || $days === []) {
            return new self(self::minuteOf(self::DEFAULT_START) ?? 0, self::minuteOf(self::DEFAULT_END) ?? 0, self::daysOf(self::DEFAULT_DAYS));
        }

        return new self($start, $end, $days);
    }

    /**
     * Dzień tygodnia daty jest dniem pracy (bez sprawdzania świąt).
     */
    public function isWorkDay(CarbonImmutable $date): bool
    {
        return in_array($date->dayOfWeekIso, $this->days, true);
    }

    /**
     * Minuty od północy z „HH:MM”; null — zły format.
     */
    private static function minuteOf(string $time): ?int
    {
        if (preg_match('/^([01]\d|2[0-3]):([0-5]\d)$/', trim($time), $match) !== 1) {
            return null;
        }

        return (int) $match[1] * 60 + (int) $match[2];
    }

    /**
     * @return list<int>
     */
    private static function daysOf(string $days): array
    {
        $list = array_map(static fn(string $day): int => (int) trim($day), explode(',', $days));

        return array_values(array_unique(array_filter($list, static fn(int $day): bool => $day >= 1 && $day <= 7)));
    }
}
