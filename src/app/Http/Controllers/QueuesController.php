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

use Illuminate\Config\Repository;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Simplysmart\Board\Enums\SlaClock;
use Simplysmart\Board\Http\Requests\QueueRequest;
use Simplysmart\Board\Models\TicketQueue;
use Simplysmart\Board\Queries\QueueList;
use Simplysmart\Board\Support\BoardContext;
use Simplysmart\Board\Tickets\SaveQueue;
use Simplysmart\Polygon\Http\StatusMessage;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Kolejki zgłoszeń organizacji w ustawieniach: nowa kolejka (zegar SLA domyślnie z `board.sla.default_clock`) i zmiana
 * istniejącej.
 */
final readonly class QueuesController
{
    public function __construct(
        private BoardContext $context,
        private QueueList $queues,
        private SaveQueue $save,
    ) {}

    public function create(Repository $config): View
    {
        $queue = new TicketQueue();
        $queue->sla_clock = SlaClock::tryFrom($config->string('board.sla.default_clock', SlaClock::Business->value)) ?? SlaClock::Business;

        return view('board::settings.queue-form', ['queue' => $queue]);
    }

    public function store(QueueRequest $request): RedirectResponse
    {
        $this->save->save($this->context->organization(), $request->toQueueData());

        return $this->saved('board::settings.queues.created');
    }

    public function edit(string $queue): View
    {
        return view('board::settings.queue-form', ['queue' => $this->find($queue)]);
    }

    public function update(QueueRequest $request, string $queue): RedirectResponse
    {
        $this->save->save($this->context->organization(), $request->toQueueData(), $this->find($queue));

        return $this->saved('board::settings.queues.updated');
    }

    private function find(string $token): TicketQueue
    {
        return $this->queues->findByToken($this->context->organization(), $token) ?? throw new NotFoundHttpException();
    }

    private function saved(string $message): RedirectResponse
    {
        return redirect()->route($this->context->route('settings.index'))->with(StatusMessage::KEY, text($message));
    }
}
