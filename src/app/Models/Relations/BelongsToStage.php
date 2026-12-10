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

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Simplysmart\Board\Models\ProjectStage;

/**
 * Etap projektu (kolumna `stage_id`).
 */
trait BelongsToStage
{
    /**
     * @return BelongsTo<ProjectStage, $this>
     */
    public function stage(): BelongsTo
    {
        return $this->belongsTo(ProjectStage::class, ProjectStage::FOREIGN_KEY);
    }
}
