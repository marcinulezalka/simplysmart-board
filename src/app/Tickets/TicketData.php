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

namespace Simplysmart\Board\Tickets;

use Simplysmart\Board\Enums\TicketPriority;

/**
 * Dane nowego zgłoszenia (Http\Requests\TicketRequest → Tickets\OpenTicket): klient, projekt, kolejka i osoba jako id
 * sprawdzone w organizacji; treść to pierwsza wiadomość wątku, `messageId` — nagłówek maila zgłoszenia z poczty.
 */
final readonly class TicketData
{
    public function __construct(
        public string $subject,
        public string $body,
        public TicketPriority $priority = TicketPriority::Normal,
        public ?int $clientId = null,
        public ?int $projectId = null,
        public ?int $queueId = null,
        public ?int $assigneeId = null,
        public ?string $requesterEmail = null,
        public ?string $messageId = null,
    ) {}
}
