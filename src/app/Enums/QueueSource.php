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
 * Źródło zgłoszeń kolejki (kolumna `source` tabeli `board_queues`): zakładane ręcznie przez zespół, importowane
 * ze skrzynki pocztowej (etap 6) albo z formularza dopasowania landingu (Landing\LandingTickets). Etykiety: `board::enums.queue_source.*`.
 */
enum QueueSource: string
{
    case Manual = 'manual';
    case Email = 'email';
    case Landing = 'landing';

    public function label(): string
    {
        return text('board::enums.queue_source.' . $this->value);
    }
}
