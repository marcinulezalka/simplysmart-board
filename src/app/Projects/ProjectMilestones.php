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

namespace Simplysmart\Board\Projects;

use Carbon\CarbonImmutable;
use Simplysmart\Board\Models\Milestone;
use Simplysmart\Board\Models\Project;
use Simplysmart\Polygon\Database\ColumnNames;

/**
 * Kamienie milowe projektu: dodanie (nazwa, termin) i przełączenie ukończenia (chwila ukończenia albo ponowne otwarcie).
 */
final readonly class ProjectMilestones
{
    public function add(Project $project, string $name, ?CarbonImmutable $dueOn): Milestone
    {
        $milestone = new Milestone();
        $milestone->forceFill([Project::FOREIGN_KEY => $project->id, ColumnNames::NAME => trim($name), Milestone::DUE_ON => $dueOn])->save();

        return $milestone;
    }

    public function toggle(Milestone $milestone): Milestone
    {
        $milestone->forceFill([Milestone::COMPLETED_AT => $milestone->isCompleted() ? null : CarbonImmutable::now()])->save();

        return $milestone;
    }
}
