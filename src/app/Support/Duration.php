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
 * Krótki zapis czasu z minut do plakietek i list: „2 d 3 h”, „3 h 20 min”, „45 min” (jednostki z `board::layout.units`).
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
}
