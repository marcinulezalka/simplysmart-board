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
use Simplysmart\Board\Portal\PortalContext;
use Simplysmart\Board\Portal\PortalTickets;

/**
 * Projekty klienta w portalu: kod, nazwa, stan i termin (bez budżetu, stawek i notatek zespołu).
 */
final readonly class PortalProjectsController
{
    public function __invoke(PortalContext $context, PortalTickets $tickets): View
    {
        return view('board::portal.projects', ['projects' => $tickets->projects($context->access())]);
    }
}
