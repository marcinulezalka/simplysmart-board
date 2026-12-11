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
use Simplysmart\Board\Clients\AddClient;
use Simplysmart\Board\Http\Requests\ClientRequest;
use Simplysmart\Board\Queries\ProjectList;
use Simplysmart\Board\Queries\TicketList;
use Simplysmart\Board\Support\BoardContext;
use Simplysmart\Polygon\Http\RequestInput;
use Simplysmart\Polygon\Http\StatusMessage;
use Simplysmart\Polygon\Models\ContractorContact;
use Simplysmart\Polygon\Queries\Contractors\ContractorSearch;

/**
 * Klienci (C9) — kontrahenci polygonu organizacji i jej przodków: lista z wyszukiwaniem (`?q=` — nazwa albo początek
 * NIP-u), kontaktem głównym i liczbą projektów; nowy klient z opcjonalną osobą kontaktową (kontakt główny). Uprawnienia:
 * `clients.view`, zapis `clients.manage`.
 */
final readonly class ClientsController
{
    public const string SEARCH = 'q';

    public function __construct(
        private BoardContext $context,
        private ContractorSearch $clients,
    ) {}

    public function index(Request $request, ProjectList $projects, TicketList $tickets): View
    {
        $organization = $this->context->organization();
        $term = RequestInput::text($request, self::SEARCH);
        $clients = $this->clients->in($organization, $term);
        $clients->load(['contacts' => static fn($query) => $query->where(ContractorContact::IS_PRIMARY, true)]);
        $clientIds = array_values(array_filter($clients->modelKeys(), is_int(...)));

        return view('board::clients.index', [
            'term' => $term,
            'clients' => $clients,
            'projectCounts' => $projects->countsByClient($organization, $clientIds),
            'ticketCounts' => $tickets->countsByClient($organization, $clientIds),
        ]);
    }

    public function create(): View
    {
        return view('board::clients.form');
    }

    public function store(ClientRequest $request, AddClient $add): RedirectResponse
    {
        $add->add(
            $this->context->organization(),
            $request->toClientData(),
            RequestInput::text($request, ClientRequest::CONTACT_NAME),
            RequestInput::text($request, ClientRequest::CONTACT_PHONE),
            RequestInput::text($request, ClientRequest::CONTACT_EMAIL),
        );

        return redirect()->route($this->context->route('clients.index'))->with(StatusMessage::KEY, text('board::clients.created'));
    }
}
