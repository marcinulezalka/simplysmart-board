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
use Illuminate\Validation\ValidationException;
use Simplysmart\Board\Http\Requests\PortalAccessRequest;
use Simplysmart\Board\Models\PortalAccess;
use Simplysmart\Board\Portal\PortalAccounts;
use Simplysmart\Board\Support\BoardContext;
use Simplysmart\Polygon\Auth\AccountAlreadyExists;
use Simplysmart\Polygon\Database\ColumnNames;
use Simplysmart\Polygon\Http\StatusMessage;
use Simplysmart\Polygon\Models\Contractor;
use Simplysmart\Polygon\Models\Organization;
use Simplysmart\Polygon\Queries\Contractors\ContractorSearch;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Ustawienia → Portal klienta: konta osób klientów z dostępem do portalu, nadanie (konto strefy `board_client`
 * przypisane do kontrahenta) i odebranie dostępu.
 */
final readonly class PortalAccessController
{
    public function __construct(
        private BoardContext $context,
        private PortalAccounts $accounts,
    ) {}

    public function index(ContractorSearch $clients): View
    {
        $organization = $this->context->organization();

        return view('board::settings.portal', ['accesses' => $this->accounts->of($organization), 'clients' => $clients->in($organization)]);
    }

    public function store(PortalAccessRequest $request): RedirectResponse
    {
        $client = Contractor::query()->findOrFail($request->clientId());

        try {
            $this->accounts->grant($this->context->organization(), $client, $request->string(ColumnNames::NAME)->trim()->value(), $request->string(PortalAccessRequest::EMAIL)->trim()->lower()->value());
        } catch (AccountAlreadyExists) {
            throw ValidationException::withMessages([PortalAccessRequest::EMAIL => text('board::portal.access.exists')]);
        }

        return redirect()->route($this->context->route('settings.portal.index'))->with(StatusMessage::KEY, text('board::portal.access.granted'));
    }

    public function destroy(int $access): RedirectResponse
    {
        $query = PortalAccess::query();
        $query->where(Organization::FOREIGN_KEY, $this->context->organization()->id)->whereKey($access);
        $this->accounts->revoke($query->first() ?? throw new NotFoundHttpException());

        return redirect()->route($this->context->route('settings.portal.index'))->with(StatusMessage::KEY, text('board::portal.access.revoked'));
    }
}
