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

use Illuminate\Support\Str;
use Simplysmart\Board\Models\BoardAccount;
use Simplysmart\Board\Models\Project;
use Simplysmart\Board\Models\ProjectNote;
use Simplysmart\Polygon\Database\ColumnNames;

/**
 * Dopisuje notatkę do projektu: autor to konto strefy, nazwa to początek treści.
 */
final readonly class AddProjectNote
{
    public function add(Project $project, BoardAccount $author, string $body): ProjectNote
    {
        $body = trim($body);
        $note = new ProjectNote();
        $note->forceFill([
            Project::FOREIGN_KEY => $project->id,
            ProjectNote::AUTHOR_ID => $author->getKey(),
            ProjectNote::BODY => $body,
            ColumnNames::NAME => Str::limit(Str::squish($body), ProjectNote::NAME_LENGTH),
        ])->save();

        return $note;
    }
}
