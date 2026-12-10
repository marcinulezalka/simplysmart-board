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

use Carbon\CarbonImmutable;
use Simplysmart\Board\Enums\TicketStatus;
use Simplysmart\Board\Models\Ticket;
use Simplysmart\Polygon\Database\ColumnNames;

/**
 * Przejścia zgłoszenia: przypisanie osoby (nowe → w toku; zdjęcie osoby z nowego zostawia nowe), rozwiązanie
 * (z chwilą rozwiązania), ponowne otwarcie (w toku, chwila rozwiązania znika, termin SLA zostaje) i odpowiedź
 * zgłaszającego mailem (oczekujące albo rozwiązane wraca do „w toku”, nowe zostaje nowe).
 */
final readonly class TicketWorkflow
{
    public function assign(Ticket $ticket, ?int $accountId): void
    {
        $status = $ticket->status;

        if ($status === TicketStatus::New && $accountId !== null) {
            $status = TicketStatus::Open;
        }

        $ticket->forceFill([Ticket::ASSIGNEE_ID => $accountId, ColumnNames::STATUS => $status])->save();
    }

    public function resolve(Ticket $ticket, ?CarbonImmutable $at = null): void
    {
        $ticket->forceFill([ColumnNames::STATUS => TicketStatus::Resolved, Ticket::RESOLVED_AT => $at ?? CarbonImmutable::now()])->save();
    }

    public function reopen(Ticket $ticket): void
    {
        $ticket->forceFill([ColumnNames::STATUS => TicketStatus::Open, Ticket::RESOLVED_AT => null])->save();
    }

    /**
     * Po wysłanej odpowiedzi: pierwsza odpowiedź zapisuje swoją chwilę, a otwarte zgłoszenie czeka na klienta.
     */
    public function requesterReplied(Ticket $ticket): void
    {
        if ($ticket->status !== TicketStatus::New) {
            $this->reopen($ticket);
        }
    }

    public function replied(Ticket $ticket, CarbonImmutable $at): void
    {
        $ticket->forceFill([
            Ticket::FIRST_RESPONSE_AT => $ticket->first_response_at ?? $at,
            ColumnNames::STATUS => $ticket->isResolved() ? TicketStatus::Resolved : TicketStatus::Waiting,
        ])->save();
    }
}
