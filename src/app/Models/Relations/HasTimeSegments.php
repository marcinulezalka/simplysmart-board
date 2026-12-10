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

namespace Simplysmart\Board\Models\Relations;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Simplysmart\Board\Models\TimeSegment;
use Simplysmart\Board\Models\TimeTask;

/**
 * Segmenty czasu zadania.
 */
trait HasTimeSegments
{
    /**
     * @return HasMany<TimeSegment, $this>
     */
    public function segments(): HasMany
    {
        return $this->hasMany(TimeSegment::class, TimeTask::FOREIGN_KEY);
    }
}
