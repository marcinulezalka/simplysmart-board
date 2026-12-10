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
 * Priorytet zgłoszenia (kolumna `priority` tabeli `board_tickets`). Etykiety: `board::enums.ticket_priority.*`.
 */
enum TicketPriority: string
{
    case Low = 'low';
    case Normal = 'normal';
    case High = 'high';
    case Urgent = 'urgent';

    public function label(): string
    {
        return text('board::enums.ticket_priority.' . $this->value);
    }

    /**
     * Ton plakietki priorytetu (klasa `bd-badge--<ton>`).
     */
    public function tone(): string
    {
        return match ($this) {
            self::Low, self::Normal => 'neutral',
            self::High => 'warning',
            self::Urgent => 'danger',
        };
    }
}
