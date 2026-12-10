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
use Simplysmart\Board\Queries\QueueList;
use Simplysmart\Board\Support\BoardContext;

/**
 * Ustawienia strefy (C12, uprawnienie `settings.manage`): karta „Kolejki zgłoszeń” z nazwą, źródłem i SLA. Zasady sejfu
 * i integracja poczty dochodzą w etapach 5 i 6.
 */
final readonly class SettingsController
{
    public function __construct(
        private BoardContext $context,
    ) {}

    public function index(QueueList $queues): View
    {
        return view('board::settings.index', ['queues' => $queues->all($this->context->organization())]);
    }
}
