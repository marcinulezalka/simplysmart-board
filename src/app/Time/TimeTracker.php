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

namespace Simplysmart\Board\Time;

use Carbon\CarbonImmutable;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Database\Eloquent\Builder;
use Simplysmart\Board\Models\BoardAccount;
use Simplysmart\Board\Models\Project;
use Simplysmart\Board\Models\TimeSegment;
use Simplysmart\Board\Models\TimeTask;
use Simplysmart\Polygon\Database\ColumnNames;
use Simplysmart\Polygon\Models\Organization;

/**
 * Licznik czasu konta: jeden trwający segment na konto (start zatrzymuje poprzedni), start zadania o tym samym tytule
 * i projekcie tego samego dnia dopisuje segment, segmenty po limicie (Time\TimeClock) kończą się przy każdym odczycie
 * licznika, edycja godzin segmentu w obrębie jego dnia i usunięcie segmentu (z ostatnim — także zadania).
 */
final readonly class TimeTracker
{
    public function __construct(
        private ConnectionInterface $db,
        private TimeClock $clock,
    ) {}

    public function start(Organization $organization, BoardAccount $account, Project $project, string $title, ?CarbonImmutable $at = null): TimerStarted
    {
        $at ??= $this->clock->now();

        return $this->db->transaction(function () use ($organization, $account, $project, $title, $at): TimerStarted {
            $this->stopRunning($account, $at);

            $workDate = $this->clock->workDate($at);
            $query = TimeTask::query();
            $query->where(TimeTask::ACCOUNT_ID, $account->getKey());
            $query->where(Project::FOREIGN_KEY, $project->id);
            $query->whereDate(TimeTask::WORK_DATE, $workDate);
            $query->where(TimeTask::TITLE_KEY, TimeTask::titleKey($title));
            $task = $query->first();
            $appended = $task !== null;

            if ($task === null) {
                $task = new TimeTask();
                $task->forceFill([
                    Organization::FOREIGN_KEY => $organization->id,
                    TimeTask::ACCOUNT_ID => $account->getKey(),
                    Project::FOREIGN_KEY => $project->id,
                    TimeTask::WORK_DATE => $workDate,
                    ColumnNames::NAME => trim($title),
                    TimeTask::TITLE_KEY => TimeTask::titleKey($title),
                ])->save();
            }

            $segment = new TimeSegment();
            $segment->forceFill([TimeTask::FOREIGN_KEY => $task->id, ColumnNames::NAME => $task->name, TimeSegment::STARTED_AT => $at])->save();

            return new TimerStarted($task, $segment, $appended);
        });
    }

    /**
     * Zatrzymuje trwający segment konta; false — licznik nie działał.
     */
    public function stop(BoardAccount $account, ?CarbonImmutable $at = null): bool
    {
        return $this->db->transaction(fn(): bool => $this->stopRunning($account, $at ?? $this->clock->now()));
    }

    /**
     * Trwający segment konta (z zadaniem i projektem) po zamknięciu segmentów po limicie.
     */
    public function running(BoardAccount $account, ?CarbonImmutable $at = null): ?TimeSegment
    {
        $at ??= $this->clock->now();
        $query = $this->runningQuery($account);
        $query->with('task.project.client');
        $segment = $query->first();

        if ($segment !== null && $this->clock->limitFor($segment->started_at) <= $at) {
            $this->close($segment, $at);

            return null;
        }

        return $segment;
    }

    /**
     * Nowe godziny segmentu („HH:MM” w dniu zadania); trwającemu zmienia się tylko początek.
     *
     * @throws TimeRejected Gdy początek nie jest przed końcem albo początek trwającego segmentu jest w przyszłości.
     */
    public function retime(TimeSegment $segment, string $from, ?string $to, ?CarbonImmutable $at = null): void
    {
        $at ??= $this->clock->now();
        $day = $segment->task->work_date->setTimezone($this->clock->timezone())->startOfDay();
        $start = $this->timeOn($day, $from);
        $end = $segment->isRunning() || $to === null ? $segment->ended_at : $this->timeOn($day, $to);

        if ($segment->isRunning() && $start > $at) {
            throw new TimeRejected('from', text('board::time.errors.future'));
        }

        if ($end !== null && $end <= $start) {
            throw new TimeRejected('to', text('board::time.errors.order'));
        }

        $segment->forceFill([TimeSegment::STARTED_AT => $start, TimeSegment::ENDED_AT => $end])->save();
    }

    public function delete(TimeSegment $segment): void
    {
        $this->db->transaction(static function () use ($segment): void {
            $task = $segment->task;
            $segment->delete();

            if (! $task->segments()->exists()) {
                $task->delete();
            }
        });
    }

    private function stopRunning(BoardAccount $account, CarbonImmutable $at): bool
    {
        $stopped = false;

        $query = $this->runningQuery($account);
        $query->lockForUpdate();

        foreach ($query->get() as $segment) {
            $this->close($segment, $at);
            $stopped = true;
        }

        return $stopped;
    }

    /**
     * Koniec segmentu: chwila zatrzymania, najpóźniej limit segmentu (północ albo maksymalny czas).
     */
    private function close(TimeSegment $segment, CarbonImmutable $at): void
    {
        $segment->forceFill([TimeSegment::ENDED_AT => $at->min($this->clock->limitFor($segment->started_at))->max($segment->started_at)])->save();
    }

    /**
     * @return Builder<TimeSegment>
     */
    private function runningQuery(BoardAccount $account): Builder
    {
        $query = TimeSegment::query();
        $query->whereNull(TimeSegment::ENDED_AT);
        $query->whereHas('task', static fn(Builder $task) => $task->where(TimeTask::ACCOUNT_ID, $account->getKey()));

        return $query;
    }

    private function timeOn(CarbonImmutable $day, string $time): CarbonImmutable
    {
        [$hours, $minutes] = array_map('intval', explode(':', $time) + [0, 0]);

        return $day->setTime($hours, $minutes);
    }
}
