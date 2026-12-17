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

namespace Simplysmart\Board\Mail\Inbox;

use Illuminate\Database\ConnectionInterface;
use LogicException;
use Simplysmart\Board\Models\InboxEntry;
use Simplysmart\Board\Models\Mailbox;
use Simplysmart\Board\Models\Ticket;
use Simplysmart\Board\Tickets\OpenTicket;
use Simplysmart\Board\Tickets\TicketData;
use Simplysmart\Polygon\Models\Organization;

/**
 * Ręcznie zakłada zgłoszenie z wpisu Inbox, który nie dopasował żadnej reguły filtra skrzynki: zgłoszenie w kolejce
 * skrzynki wpisu, z zapisaną treścią i nadawcą jako pierwszą wiadomością wątku (Tickets\OpenTicket), i dopisuje jego
 * `ticket_id` do wpisu. Wpis już zarejestrowany (`ticket_id` ustawiony) nie wywołuje tej akcji — Http\Controllers\InboxController
 * sprawdza to przed wywołaniem.
 */
final readonly class RegisterInboxEntry
{
    public function __construct(
        private ConnectionInterface $db,
        private OpenTicket $open,
    ) {}

    public function register(InboxEntry $entry): Ticket
    {
        if ($entry->isRegistered()) {
            throw new LogicException('Wpis Inbox ma już założone zgłoszenie.');
        }

        return $this->db->transaction(function () use ($entry): Ticket {
            $organization = Organization::query()->findOrFail($entry->organization_id);
            $mailbox = Mailbox::query()->findOrFail($entry->mailbox_id);

            $ticket = $this->open->open($organization, new TicketData(
                subject: $entry->subject,
                body: $entry->body,
                queueId: $mailbox->queue_id,
                requesterEmail: $entry->sender_email,
                messageId: $entry->message_id,
            ), at: $entry->received_at);

            $entry->forceFill([Ticket::FOREIGN_KEY => $ticket->id])->save();

            return $ticket;
        });
    }
}
