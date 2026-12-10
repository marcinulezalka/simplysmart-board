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

namespace Simplysmart\Board\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Simplysmart\Board\Http\Requests\AssignTicketRequest;
use Simplysmart\Board\Models\Ticket;
use Simplysmart\Board\Support\BoardContext;
use Simplysmart\Board\Tickets\TicketWorkflow;
use Simplysmart\Polygon\Http\StatusMessage;

/**
 * Przejścia zgłoszenia z widoku (C5): „Przypisz”, „Rozwiąż” i ponowne otwarcie.
 */
final readonly class TicketStateController
{
    public function __construct(
        private BoardContext $context,
        private TicketsController $tickets,
        private TicketWorkflow $workflow,
    ) {}

    public function assign(AssignTicketRequest $request, string $ticket): RedirectResponse
    {
        $model = $this->tickets->find($ticket);
        $this->workflow->assign($model, $request->assigneeId());

        return $this->back($model, 'board::tickets.assigned');
    }

    public function resolve(string $ticket): RedirectResponse
    {
        $model = $this->tickets->find($ticket);
        $this->workflow->resolve($model);

        return $this->back($model, 'board::tickets.resolved');
    }

    public function reopen(string $ticket): RedirectResponse
    {
        $model = $this->tickets->find($ticket);
        $this->workflow->reopen($model);

        return $this->back($model, 'board::tickets.reopened');
    }

    private function back(Ticket $ticket, string $message): RedirectResponse
    {
        return redirect()->route($this->context->route('tickets.show'), $ticket->token)->with(StatusMessage::KEY, text($message));
    }
}
