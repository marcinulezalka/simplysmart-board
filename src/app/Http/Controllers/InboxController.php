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
use Simplysmart\Board\Mail\Inbox\RegisterInboxEntry;
use Simplysmart\Board\Queries\InboxList;
use Simplysmart\Board\Support\BoardContext;
use Simplysmart\Polygon\Http\StatusMessage;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Dziennik Inbox (C11): wszystkie nowe wątki maili skrzynki, dopasowane do reguły filtra (zgłoszenie już założone,
 * link do niego) albo nie (ręczna rejestracja). Uprawnienia tras: podgląd `tickets.view`, rejestracja
 * `tickets.manage` — jak zgłoszenia.
 */
final readonly class InboxController
{
    public function __construct(
        private BoardContext $context,
        private InboxList $entries,
        private RegisterInboxEntry $register,
    ) {}

    public function index(): View
    {
        return view('board::inbox.index', ['entries' => $this->entries->in($this->context->organization())]);
    }

    public function register(int $entry): RedirectResponse
    {
        $model = $this->entries->find($this->context->organization(), $entry) ?? throw new NotFoundHttpException();

        if ($model->isRegistered()) {
            throw new NotFoundHttpException();
        }

        $ticket = $this->register->register($model);

        return redirect()->route($this->context->route('tickets.show'), $ticket->token)
            ->with(StatusMessage::KEY, text('board::inbox.registered', ['number' => $ticket->reference()]));
    }
}
