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
use Simplysmart\Board\Http\Requests\MilestoneRequest;
use Simplysmart\Board\Models\Milestone;
use Simplysmart\Board\Projects\ProjectMilestones;
use Simplysmart\Board\Support\BoardContext;
use Simplysmart\Polygon\Database\ColumnNames;
use Simplysmart\Polygon\Http\RequestInput;
use Simplysmart\Polygon\Http\StatusMessage;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Kamienie milowe projektu (uprawnienie `projects.manage`): dodanie i przełączenie ukończenia; wracają do widoku
 * projektu.
 */
final readonly class MilestonesController
{
    public function __construct(
        private BoardContext $context,
        private ProjectsController $projects,
        private ProjectMilestones $milestones,
    ) {}

    public function store(MilestoneRequest $request, string $project): RedirectResponse
    {
        $model = $this->projects->find($project);
        $this->milestones->add($model, RequestInput::required($request, ColumnNames::NAME), $request->date(Milestone::DUE_ON)?->toImmutable());

        return $this->back($model->token, 'board::projects.milestones.added');
    }

    public function toggle(string $project, string $milestone): RedirectResponse
    {
        $model = $this->projects->find($project);
        $entry = $model->milestones()->where(ColumnNames::TOKEN, $milestone)->first() ?? throw new NotFoundHttpException();
        $this->milestones->toggle($entry);

        return $this->back($model->token, $entry->isCompleted() ? 'board::projects.milestones.completed' : 'board::projects.milestones.reopened');
    }

    private function back(string $project, string $message): RedirectResponse
    {
        return redirect()->route($this->context->route('projects.show'), $project)->with(StatusMessage::KEY, text($message));
    }
}
