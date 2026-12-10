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
use Simplysmart\Board\Models\Ticket;
use Simplysmart\Board\Support\Duration;

/**
 * Stan terminu SLA zgłoszenia do plakietki: pozostały czas albo przekroczenie (od terminu do teraz). Zgłoszenie
 * rozwiązane albo bez terminu nie ma stanu.
 */
final readonly class SlaStatus
{
    /** Ile minut przed terminem plakietka ostrzega. */
    public const int WARNING_MINUTES = 240;

    public function __construct(
        public string $tone,
        public string $label,
        public bool $overdue,
    ) {}

    public static function of(Ticket $ticket, ?CarbonImmutable $now = null): ?self
    {
        if ($ticket->isResolved() || $ticket->sla_due_at === null) {
            return null;
        }

        $now ??= CarbonImmutable::now();
        $minutes = (int) floor($now->diffInMinutes($ticket->sla_due_at));

        if ($minutes < 0) {
            return new self('danger', text('board::tickets.sla.overdue', ['time' => Duration::short(-$minutes)]), true);
        }

        return new self($minutes <= self::WARNING_MINUTES ? 'warning' : 'neutral', text('board::tickets.sla.left', ['time' => Duration::short($minutes)]), false);
    }
}
