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
use Illuminate\Database\ConnectionInterface;
use Simplysmart\Board\Enums\MessageDirection;
use Simplysmart\Board\Enums\TicketStatus;
use Simplysmart\Board\Models\BoardAccount;
use Simplysmart\Board\Models\Project;
use Simplysmart\Board\Models\Ticket;
use Simplysmart\Board\Models\TicketQueue;
use Simplysmart\Polygon\Database\ColumnNames;
use Simplysmart\Polygon\Models\Contractor;
use Simplysmart\Polygon\Models\Organization;

/**
 * Zakłada zgłoszenie w jednej transakcji: kolejny numer w organizacji (z blokadą, także po usuniętych), klient
 * i kolejka z projektu, gdy formularz ich nie podał, termin SLA rozwiązania z kolejki (Tickets\SlaCalendar), stan
 * „w toku” od razu z osobą przypisaną, a treść jako pierwsza wiadomość wątku od zgłaszającego.
 */
final readonly class OpenTicket
{
    /** Pierwszy numer zgłoszenia organizacji. */
    public const int FIRST_NUMBER = 1;

    public function __construct(
        private ConnectionInterface $db,
        private SlaCalendar $calendar,
        private TicketThread $thread,
    ) {}

    public function open(Organization $organization, TicketData $data, ?BoardAccount $author = null, ?CarbonImmutable $at = null): Ticket
    {
        $at ??= CarbonImmutable::now();

        return $this->db->transaction(function () use ($organization, $data, $author, $at): Ticket {
            $project = $data->projectId === null ? null : Project::query()->find($data->projectId);
            $queueId = $data->queueId ?? $project?->queue_id;
            $queue = $queueId === null ? null : TicketQueue::query()->find($queueId);

            $ticket = new Ticket();
            $ticket->forceFill([
                Organization::FOREIGN_KEY => $organization->id,
                Ticket::NUMBER => $this->nextNumber($organization),
                ColumnNames::NAME => trim($data->subject),
                Contractor::FOREIGN_KEY => $data->clientId ?? $project?->contractor_id,
                Project::FOREIGN_KEY => $project?->id,
                TicketQueue::FOREIGN_KEY => $queue?->id,
                Ticket::PRIORITY => $data->priority,
                Ticket::ASSIGNEE_ID => $data->assigneeId,
                Ticket::REQUESTER_EMAIL => $data->requesterEmail,
                Ticket::SLA_DUE_AT => $queue?->sla_resolve_minutes === null ? null : $this->calendar->dueAt($at, $queue->sla_resolve_minutes, $queue->sla_clock),
                ColumnNames::STATUS => $data->assigneeId === null ? TicketStatus::New : TicketStatus::Open,
            ])->save();

            $this->thread->add($ticket, MessageDirection::Incoming, $data->body, $author, $data->requesterEmail, $data->messageId);

            return $ticket;
        });
    }

    /**
     * Kolejny numer zgłoszenia organizacji (od FIRST_NUMBER); wołać w transakcji.
     */
    private function nextNumber(Organization $organization): int
    {
        $last = Ticket::withTrashed()->where(Organization::FOREIGN_KEY, $organization->id)->lockForUpdate()->max(Ticket::NUMBER);

        return is_numeric($last) ? (int) $last + 1 : self::FIRST_NUMBER;
    }
}
