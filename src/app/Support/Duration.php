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

/**
 * Zapis czasu do plakietek i list (jednostki z `board::layout.units`): krótki z minut („2 d 3 h”, „3 h 20 min”,
 * „45 min”), suma pracy z sekund („1 h 05”) i licznik („01:05:09”).
 */
final class Duration
{
    private const int MINUTES_PER_HOUR = 60;

    private const int MINUTES_PER_DAY = 1440;

    public static function short(int $minutes): string
    {
        $minutes = max(0, $minutes);
        $days = intdiv($minutes, self::MINUTES_PER_DAY);
        $hours = intdiv($minutes % self::MINUTES_PER_DAY, self::MINUTES_PER_HOUR);
        $rest = $minutes % self::MINUTES_PER_HOUR;

        if ($days > 0) {
            return trim($days . ' ' . text('board::layout.units.day') . ($hours > 0 ? ' ' . $hours . ' ' . text('board::layout.units.hour') : ''));
        }

        if ($hours > 0) {
            return trim($hours . ' ' . text('board::layout.units.hour') . ($rest > 0 ? ' ' . $rest . ' ' . text('board::layout.units.minute') : ''));
        }

        return $rest . ' ' . text('board::layout.units.minute');
    }

    /**
     * Suma czasu pracy z sekund: „{h} h {mm}” (np. „1 h 05”, „0 h 40”).
     */
    public static function hours(int $seconds): string
    {
        $minutes = intdiv(max(0, $seconds), self::MINUTES_PER_HOUR);

        return intdiv($minutes, self::MINUTES_PER_HOUR) . ' ' . text('board::layout.units.hour') . ' ' . str_pad((string) ($minutes % self::MINUTES_PER_HOUR), 2, '0', STR_PAD_LEFT);
    }

    /**
     * Licznik z sekund: „hh:mm:ss”.
     */
    public static function clock(int $seconds): string
    {
        $seconds = max(0, $seconds);

        return sprintf('%02d:%02d:%02d', intdiv($seconds, 3600), intdiv($seconds % 3600, 60), $seconds % 60);
    }
}
