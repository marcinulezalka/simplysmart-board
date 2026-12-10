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

use Simplysmart\Board\Models\Mailbox;
use Simplysmart\Polygon\Models\Organization;
use Illuminate\Contracts\View\View;
use Simplysmart\Board\Queries\QueueList;
use Simplysmart\Board\Support\BoardContext;

/**
 * Ustawienia strefy (C12, uprawnienie `settings.manage`): karta „Zasady sejfu”, „Integracja poczty” (skrzynka organizacji)
 * i „Kolejki zgłoszeń” z nazwą, źródłem i SLA.
 */
final readonly class SettingsController
{
    public function __construct(
        private BoardContext $context,
    ) {}

    public function index(QueueList $queues): View
    {
        $organization = $this->context->organization();

        return view('board::settings.index', [
            'queues' => $queues->all($organization),
            'mailbox' => Mailbox::query()->where(Organization::FOREIGN_KEY, $organization->id)->first(),
        ]);
    }
}
