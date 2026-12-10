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

namespace Simplysmart\Board\Http\Controllers\Portal;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Simplysmart\Board\Http\Requests\PortalTicketRequest;
use Simplysmart\Board\Models\Project;
use Simplysmart\Board\Models\Ticket;
use Simplysmart\Board\Models\TicketMessage;
use Simplysmart\Board\Portal\PortalContext;
use Simplysmart\Board\Portal\PortalTickets;
use Simplysmart\Polygon\Database\ColumnNames;
use Simplysmart\Polygon\Http\StatusMessage;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Zgłoszenia w portalu klienta: lista zgłoszeń kontrahenta (strona startowa), nowe zgłoszenie, wątek bez notatek
 * wewnętrznych i odpowiedź. Zgłoszenie innego klienta — 404.
 */
final readonly class PortalTicketsController
{
    public function __construct(
        private PortalContext $context,
        private PortalTickets $tickets,
    ) {}

    public function index(): View
    {
        $access = $this->context->access();

        return view('board::portal.tickets.index', ['access' => $access, 'tickets' => $this->tickets->tickets($access)]);
    }

    public function create(): View
    {
        return view('board::portal.tickets.form', ['projects' => $this->tickets->projects($this->context->access())]);
    }

    public function store(PortalTicketRequest $request): RedirectResponse
    {
        $access = $this->context->access();
        $token = $request->string(PortalTicketRequest::PROJECT)->trim()->value();
        $project = $token === '' ? null : $this->tickets->project($access, $token);

        if ($token !== '' && ! $project instanceof Project) {
            throw ValidationException::withMessages([PortalTicketRequest::PROJECT => text('board::tickets.project_unknown')]);
        }

        $ticket = $this->tickets->open($access, $this->context->account(), $request->string(ColumnNames::NAME)->trim()->value(), $request->string(PortalTicketRequest::BODY)->value(), $project);

        return redirect()->route($this->context->route('tickets.show'), $ticket->token)
            ->with(StatusMessage::KEY, text('board::portal.created', ['number' => $ticket->reference()]));
    }

    public function show(string $ticket): View
    {
        return view('board::portal.tickets.show', ['ticket' => $this->find($ticket)]);
    }

    public function reply(Request $request, string $ticket): RedirectResponse
    {
        $request->validate([PortalTicketRequest::BODY => ['required', 'string', 'max:' . TicketMessage::BODY_MAX_LENGTH]], attributes: [PortalTicketRequest::BODY => text('board::portal.body')]);
        $model = $this->find($ticket);
        $this->tickets->reply($model, $this->context->account(), $request->string(PortalTicketRequest::BODY)->value());

        return redirect()->route($this->context->route('tickets.show'), $model->token)->with(StatusMessage::KEY, text('board::portal.replied'));
    }

    private function find(string $token): Ticket
    {
        return $this->tickets->ticket($this->context->access(), $token) ?? throw new NotFoundHttpException();
    }
}
