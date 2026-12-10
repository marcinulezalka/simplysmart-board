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

use Simplysmart\Board\Models\TimeSegment;
use Simplysmart\Board\Models\TimeTask;

/**
 * Wynik startu licznika: zadanie, nowy segment i czy segment dopisano do zadania z dziś.
 */
final readonly class TimerStarted
{
    public function __construct(
        public TimeTask $task,
        public TimeSegment $segment,
        public bool $appended,
    ) {}
}
