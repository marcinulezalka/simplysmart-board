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

use Simplysmart\Board\Models\TicketQueue;
use Simplysmart\Polygon\Database\ColumnNames;
use Simplysmart\Polygon\Models\Organization;

/**
 * Zakłada albo zmienia kolejkę zgłoszeń organizacji. Nowy czas SLA działa dla zgłoszeń zakładanych po zmianie —
 * terminy otwartych zgłoszeń zostają.
 */
final readonly class SaveQueue
{
    public function save(Organization $organization, QueueData $data, ?TicketQueue $queue = null): TicketQueue
    {
        $queue ??= new TicketQueue();
        $queue->forceFill([
            Organization::FOREIGN_KEY => $organization->id,
            ColumnNames::NAME => trim($data->name),
            TicketQueue::SOURCE => $data->source,
            TicketQueue::SLA_CLOCK => $data->clock,
            TicketQueue::SLA_RESPONSE_MINUTES => $data->responseMinutes,
            TicketQueue::SLA_RESOLVE_MINUTES => $data->resolveMinutes,
            ColumnNames::IS_ACTIVE => $data->active,
        ])->save();

        return $queue;
    }
}
