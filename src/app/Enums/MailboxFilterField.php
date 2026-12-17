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
 * Pole wiadomości, które reguła filtra skrzynki sprawdza (kolumna `field` tabeli `board_mailbox_filters`):
 * nadawca, temat albo odbiorca (nagłówek `To` — przydatne, gdy jedna skrzynka IMAP odbiera na kilka adresów).
 * Dopasowanie: Mail\Inbox\MatchMailboxFilters. Etykiety: `board::enums.mailbox_filter_field.*`.
 */
enum MailboxFilterField: string
{
    case Sender = 'sender';
    case Subject = 'subject';
    case Recipient = 'recipient';

    public function label(): string
    {
        return text('board::enums.mailbox_filter_field.' . $this->value);
    }
}
