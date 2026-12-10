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

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Simplysmart\Board\Enums\TicketPriority;
use Simplysmart\Board\Enums\TicketStatus;
use Simplysmart\Board\Http\Requests\TicketRequest;
use Simplysmart\Board\Models\Ticket;
use Simplysmart\Board\Queries\OrganizationMailbox;
use Simplysmart\Board\Queries\ProjectList;
use Simplysmart\Board\Queries\QueueList;
use Simplysmart\Board\Queries\TeamAccounts;
use Simplysmart\Board\Queries\TicketList;
use Simplysmart\Board\Support\BoardContext;
use Simplysmart\Board\Tickets\OpenTicket;
use Simplysmart\Polygon\Http\StatusMessage;
use Simplysmart\Polygon\Queries\Contractors\ContractorSearch;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Zgłoszenia organizacji (C4, C5): lista z filtrem stanu (`?status=`, domyślnie nierozwiązane), formularz nowego
 * zgłoszenia (`?project=` wybiera projekt) i widok zgłoszenia z wątkiem. Uprawnienia tras: podgląd `tickets.view`,
 * zapis `tickets.manage` (routes/zone.php).
 */
final readonly class TicketsController
{
    public function __construct(
        private BoardContext $context,
        private TicketList $tickets,
        private ContractorSearch $clients,
        private ProjectList $projects,
        private QueueList $queues,
        private TeamAccounts $team,
    ) {}

    public function index(Request $request, OrganizationMailbox $mailboxes): View
    {
        $status = TicketStatus::tryFrom($request->string(TicketStatus::PARAMETER)->value());

        $organization = $this->context->organization();
        $hasMailbox = $mailboxes->of($organization) !== null;

        return view('board::tickets.index', [
            'status' => $status,
            'tickets' => $this->tickets->in($organization, $status),
            'fromMail' => $hasMailbox ? $this->tickets->newFromMailCount($organization) : null,
        ]);
    }

    public function create(Request $request): View
    {
        $organization = $this->context->organization();
        $projects = $this->projects->in($organization);

        return view('board::tickets.form', [
            'clients' => $this->clients->in($organization),
            'projects' => $projects,
            'queues' => $this->queues->in($organization),
            'team' => $this->team->of($organization),
            'priorities' => TicketPriority::cases(),
            'selectedProject' => $request->string(TicketRequest::PROJECT)->value(),
        ]);
    }

    public function store(TicketRequest $request, OpenTicket $open): RedirectResponse
    {
        $ticket = $open->open($this->context->organization(), $request->toTicketData(), $this->context->account());

        return redirect()->route($this->context->route('tickets.show'), $ticket->token)
            ->with(StatusMessage::KEY, text('board::tickets.created', ['number' => $ticket->reference()]));
    }

    public function show(string $ticket): View
    {
        $model = $this->find($ticket);
        $model->load(['client', 'project', 'queue', 'assignee', 'messages.author']);

        return view('board::tickets.show', [
            'ticket' => $model,
            'team' => $this->team->of($this->context->organization()),
        ]);
    }

    /**
     * Zgłoszenie organizacji kontekstu po tokenie; spoza niej — 404.
     */
    public function find(string $token): Ticket
    {
        return $this->tickets->findByToken($this->context->organization(), $token) ?? throw new NotFoundHttpException();
    }
}
