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

namespace Simplysmart\Board\Enums;

/**
 * Zegar terminu SLA kolejki (kolumna `sla_clock` tabeli `board_queues`): godziny kalendarzowe (zegar biegnie całą
 * dobę, każdego dnia) albo godziny pracy (tylko w `board.work_hours` w dni robocze, bez dni wolnych kraju aplikacji
 * z polygonu). Domyślny zegar nowej kolejki: `board.sla.default_clock`. Etykiety: `board::enums.sla_clock.*`.
 */
enum SlaClock: string
{
    case Calendar = 'calendar';
    case Business = 'business';

    public function label(): string
    {
        return text('board::enums.sla_clock.' . $this->value);
    }
}
