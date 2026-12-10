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
 * Kierunek wiadomości wątku zgłoszenia (kolumna `direction` tabeli `board_ticket_messages`): od zgłaszającego,
 * odpowiedź zespołu wysłana mailem albo notatka wewnętrzna widoczna tylko dla zespołu. Etykiety:
 * `board::enums.message_direction.*`.
 */
enum MessageDirection: string
{
    case Incoming = 'incoming';
    case Outgoing = 'outgoing';
    case Note = 'note';

    public function label(): string
    {
        return text('board::enums.message_direction.' . $this->value);
    }
}
