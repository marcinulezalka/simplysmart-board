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

namespace Simplysmart\Board\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Simplysmart\Polygon\Models\DataModel;

/**
 * Segment czasu zadania (`board_time_segments`): początek i koniec (null — licznik trwa); `name` to tytuł zadania.
 * Segment nie przechodzi przez północ i kończy się sam po limicie `board.time.max_running_hours` (Time\TimeClock).
 *
 * @property int $task_id
 * @property CarbonImmutable $started_at
 * @property CarbonImmutable|null $ended_at
 * @property-read TimeTask $task
 */
final class TimeSegment extends DataModel
{
    public const string TABLE = 'board_time_segments';

    public const string STARTED_AT = 'started_at';

    public const string ENDED_AT = 'ended_at';

    protected $table = self::TABLE;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = ['is_active' => true];

    /**
     * @return BelongsTo<TimeTask, $this>
     */
    public function task(): BelongsTo
    {
        return $this->belongsTo(TimeTask::class, TimeTask::FOREIGN_KEY);
    }

    public function isRunning(): bool
    {
        return $this->ended_at === null;
    }

    /**
     * Czas segmentu w sekundach (trwający — do chwili `$now`).
     */
    public function seconds(?CarbonImmutable $now = null): int
    {
        $end = $this->ended_at ?? $now ?? CarbonImmutable::now();

        return max(0, (int) $this->started_at->diffInSeconds($end));
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [TimeTask::FOREIGN_KEY => 'integer', self::STARTED_AT => 'immutable_datetime', self::ENDED_AT => 'immutable_datetime'];
    }
}
