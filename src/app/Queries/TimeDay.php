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

namespace Simplysmart\Board\Queries;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Simplysmart\Board\Models\BoardAccount;
use Simplysmart\Board\Models\TimeTask;
use Simplysmart\Polygon\Models\Organization;

/**
 * Odczyt czasu pracy dnia: zadania konta (monitoring na pulpicie, panel czasu) i zadania całego zespołu organizacji
 * (C8), z segmentami, projektem i klientem; suma w sekundach.
 */
final readonly class TimeDay
{
    /**
     * @return Collection<int, TimeTask>
     */
    public function ofAccount(Organization $organization, BoardAccount $account, CarbonImmutable $day): Collection
    {
        $query = $this->query($organization, $day);
        $query->where(TimeTask::ACCOUNT_ID, $account->getKey());

        return $query->get();
    }

    /**
     * @return Collection<int, TimeTask>
     */
    public function ofTeam(Organization $organization, CarbonImmutable $day): Collection
    {
        $query = $this->query($organization, $day);
        $query->with('account');

        return $query->get();
    }

    /**
     * Suma czasu zadań w sekundach (trwające segmenty do `$now`).
     *
     * @param iterable<TimeTask> $tasks
     */
    public static function seconds(iterable $tasks, ?CarbonImmutable $now = null): int
    {
        $total = 0;

        foreach ($tasks as $task) {
            foreach ($task->segments as $segment) {
                $total += $segment->seconds($now);
            }
        }

        return $total;
    }

    /**
     * @return Builder<TimeTask>
     */
    private function query(Organization $organization, CarbonImmutable $day): Builder
    {
        $query = TimeTask::query();
        $query->where(Organization::FOREIGN_KEY, $organization->id);
        $query->whereDate(TimeTask::WORK_DATE, $day);
        $query->with(['segments' => static fn($segments) => $segments->orderBy('started_at'), 'project.client']);
        $query->orderBy('id');

        return $query;
    }
}
