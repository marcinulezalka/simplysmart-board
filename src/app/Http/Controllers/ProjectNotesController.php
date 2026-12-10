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

use Illuminate\Http\RedirectResponse;
use Simplysmart\Board\Http\Requests\ProjectNoteRequest;
use Simplysmart\Board\Models\ProjectNote;
use Simplysmart\Board\Projects\AddProjectNote;
use Simplysmart\Board\Support\BoardContext;
use Simplysmart\Polygon\Http\RequestInput;
use Simplysmart\Polygon\Http\StatusMessage;

/**
 * Notatki projektu: dopisuje je każde konto z podglądem projektów (`projects.view`) — zespół komentuje projekt.
 */
final readonly class ProjectNotesController
{
    public function __construct(
        private BoardContext $context,
        private ProjectsController $projects,
    ) {}

    public function store(ProjectNoteRequest $request, string $project, AddProjectNote $notes): RedirectResponse
    {
        $model = $this->projects->find($project);
        $notes->add($model, $this->context->account(), RequestInput::required($request, ProjectNote::BODY));

        return redirect()->route($this->context->route('projects.show'), $model->token)->with(StatusMessage::KEY, text('board::projects.notes.added'));
    }
}
