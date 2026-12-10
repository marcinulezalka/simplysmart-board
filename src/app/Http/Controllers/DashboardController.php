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
use Illuminate\Http\Request;
use Simplysmart\Board\Enums\BoardPermission;
use Simplysmart\Board\Enums\ProjectStatus;
use Simplysmart\Board\Navigation\BoardNavigation;
use Simplysmart\Board\Queries\ProjectList;
use Simplysmart\Board\Queries\TicketList;
use Simplysmart\Board\Support\BoardContext;

/**
 * Pulpit (C1): kafelki sekcji konta, a z podglądem zgłoszeń — kolejka SLA (najbliższe terminy) i ostatnie zgłoszenia;
 * z podglądem projektów — projekty w toku, z `time.track` — monitoring czasu pracy. Konto bez organizacji widzi same
 * kafelki.
 */
final readonly class DashboardController
{
    /** Wierszy w każdej karcie pulpitu. */
    public const int CARD_ROWS = 6;

    public function __construct(
        private BoardContext $context,
        private BoardNavigation $navigation,
    ) {}

    public function __invoke(Request $request, TicketList $tickets, ProjectList $projects): View
    {
        $organization = $this->context->organizationOrNull();
        $seesTickets = $organization !== null && $this->context->can(BoardPermission::TicketsView);
        $seesProjects = $organization !== null && $this->context->can(BoardPermission::ProjectsView);

        return view('board::home.dashboard', [
            'navigation' => $this->navigation->groups($request),
            'tracksTime' => $organization !== null && $this->context->can(BoardPermission::TimeTrack),
            'slaQueue' => $seesTickets ? $tickets->slaQueue($organization, self::CARD_ROWS) : null,
            'recentTickets' => $seesTickets ? $tickets->recent($organization, self::CARD_ROWS) : null,
            'activeProjects' => $seesProjects ? $projects->in($organization, ProjectStatus::Active)->take(self::CARD_ROWS) : null,
        ]);
    }
}
