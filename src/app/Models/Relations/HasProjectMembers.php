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
use Simplysmart\Board\Models\Project;
use Simplysmart\Board\Models\ProjectMember;

/**
 * Zespół projektu (członkowie z rolą w projekcie).
 */
trait HasProjectMembers
{
    /**
     * @return HasMany<ProjectMember, $this>
     */
    public function members(): HasMany
    {
        return $this->hasMany(ProjectMember::class, Project::FOREIGN_KEY);
    }
}
