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
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Simplysmart\Board\Enums\BoardPermission;
use Simplysmart\Board\Http\Requests\StartTimerRequest;
use Simplysmart\Board\Http\Requests\TimeSegmentRequest;
use Simplysmart\Board\Models\TimeSegment;
use Simplysmart\Board\Models\TimeTask;
use Simplysmart\Board\Queries\TimeDay;
use Simplysmart\Board\Support\BoardContext;
use Simplysmart\Board\Support\Duration;
use Simplysmart\Board\Time\TimeClock;
use Simplysmart\Board\Time\TimeTracker;
use Simplysmart\Polygon\Http\StatusMessage;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Czas pracy (C8, D1, monitoring C1): dzień konta i — z `time.team` — całego zespołu, stan licznika w JSON, start
 * i stop (JSON dla panelu czasu, przekierowanie bez JS), godziny i usunięcie własnego segmentu. Uprawnienie tras:
 * `time.track` (routes/zone.php).
 */
final readonly class TimeController
{
    public function __construct(
        private BoardContext $context,
        private TimeTracker $tracker,
        private TimeClock $clock,
        private TimeDay $days,
    ) {}

    public function index(): View
    {
        $organization = $this->context->organization();
        $today = $this->clock->workDate($this->clock->now());
        $this->tracker->running($this->context->account());

        return view('board::time.index', [
            'today' => $today,
            'team' => $this->context->can(BoardPermission::TimeTeam) ? $this->days->ofTeam($organization, $today)->groupBy(TimeTask::ACCOUNT_ID) : null,
        ]);
    }

    public function state(): JsonResponse
    {
        $running = $this->tracker->running($this->context->account());
        $tasks = $this->days->ofAccount($this->context->organization(), $this->context->account(), $this->clock->workDate($this->clock->now()));

        return new JsonResponse([
            'running' => $running === null ? null : [
                'title' => $running->task->name,
                'project' => $running->task->project?->code,
                'started_at' => $running->started_at->toIso8601String(),
            ],
            'today_seconds' => TimeDay::seconds($tasks),
            'today' => Duration::hours(TimeDay::seconds($tasks)),
        ]);
    }

    public function start(StartTimerRequest $request): JsonResponse|RedirectResponse
    {
        $started = $this->tracker->start($this->context->organization(), $this->context->account(), $request->project(), $request->title());
        $message = text($started->appended ? 'board::time.appended' : 'board::time.started');

        return $request->expectsJson()
            ? new JsonResponse(['message' => $message, 'appended' => $started->appended, 'started_at' => $started->segment->started_at->toIso8601String()])
            : back()->with(StatusMessage::KEY, $message);
    }

    public function stop(Request $request): JsonResponse|RedirectResponse
    {
        $this->tracker->stop($this->context->account());
        $message = text('board::time.stopped');

        return $request->expectsJson() ? new JsonResponse(['message' => $message]) : back()->with(StatusMessage::KEY, $message);
    }

    public function update(TimeSegmentRequest $request, string $segment): RedirectResponse
    {
        $this->tracker->retime($this->find($segment), $request->from(), $request->to());

        return back()->with(StatusMessage::KEY, text('board::time.updated'));
    }

    public function destroy(string $segment): RedirectResponse
    {
        $this->tracker->delete($this->find($segment));

        return back()->with(StatusMessage::KEY, text('board::time.deleted'));
    }

    /**
     * Segment własnego zadania konta w organizacji kontekstu; cudzy — 404.
     */
    private function find(string $token): TimeSegment
    {
        $query = TimeSegment::query();
        $query->where('token', $token)->whereHas('task', fn($task) => $task->where(TimeTask::ACCOUNT_ID, $this->context->account()->getKey())->where('organization_id', $this->context->organization()->id));

        return $query->with('task')->first() ?? throw new NotFoundHttpException();
    }
}
