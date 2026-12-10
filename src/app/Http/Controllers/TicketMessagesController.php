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
use Simplysmart\Board\Enums\MessageDirection;
use Simplysmart\Board\Http\Requests\TicketMessageRequest;
use Simplysmart\Board\Models\TicketMessage;
use Simplysmart\Board\Support\BoardContext;
use Simplysmart\Board\Tickets\TicketReplies;
use Simplysmart\Polygon\Http\RequestInput;
use Simplysmart\Polygon\Http\StatusMessage;

/**
 * Wątek zgłoszenia (C5): „Wyślij odpowiedź” (mail do zgłaszającego) albo notatka wewnętrzna zespołu.
 */
final readonly class TicketMessagesController
{
    public function __construct(
        private BoardContext $context,
        private TicketsController $tickets,
    ) {}

    public function store(TicketMessageRequest $request, string $ticket, TicketReplies $replies): RedirectResponse
    {
        $model = $this->tickets->find($ticket);
        $body = RequestInput::required($request, TicketMessage::BODY);
        $author = $this->context->account();

        if ($request->direction() === MessageDirection::Note) {
            $replies->note($model, $author, $body);
            $message = text('board::tickets.thread.noted');
        } elseif ($replies->reply($model, $author, $body)) {
            $message = text('board::tickets.thread.sent');
        } else {
            $message = text($model->requester_email === null ? 'board::tickets.thread.saved_no_email' : 'board::tickets.thread.not_sent');
        }

        return redirect()->route($this->context->route('tickets.show'), $model->token)->with(StatusMessage::KEY, $message);
    }
}
