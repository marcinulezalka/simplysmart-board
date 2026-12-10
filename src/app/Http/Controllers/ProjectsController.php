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

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Simplysmart\Board\Enums\ProjectStatus;
use Simplysmart\Board\Http\Requests\ProjectRequest;
use Simplysmart\Board\Models\Project;
use Simplysmart\Board\Models\ProjectStage;
use Simplysmart\Board\Projects\SaveProject;
use Simplysmart\Board\Queries\ProjectList;
use Simplysmart\Board\Queries\QueueList;
use Simplysmart\Board\Queries\TeamAccounts;
use Simplysmart\Board\Queries\TicketList;
use Simplysmart\Board\Support\BoardContext;
use Simplysmart\Polygon\Database\ColumnNames;
use Simplysmart\Polygon\Http\StatusMessage;
use Simplysmart\Polygon\Queries\Contractors\ContractorSearch;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Projekty organizacji (C2, C3, C10): lista z filtrem stanu (`?status=`), widok projektu z kamieniami milowymi,
 * zespołem i notatkami, formularz nowego projektu („Zapisz szkic” albo „Utwórz projekt”) i zmiany projektu. Uprawnienia
 * tras: podgląd `projects.view`, zapis `projects.manage` (routes/zone.php).
 */
final readonly class ProjectsController
{
    public function __construct(
        private BoardContext $context,
        private ProjectList $projects,
        private ContractorSearch $clients,
        private QueueList $queues,
        private TeamAccounts $team,
    ) {}

    public function index(Request $request): View
    {
        $status = ProjectStatus::tryFrom($request->string(ProjectStatus::PARAMETER)->value());

        return view('board::projects.index', [
            'status' => $status,
            'projects' => $this->projects->in($this->context->organization(), $status),
        ]);
    }

    public function create(): View
    {
        return $this->form(new Project());
    }

    public function store(ProjectRequest $request, SaveProject $save): RedirectResponse
    {
        $project = $save->save($this->context->organization(), $request->toProjectData(ProjectStatus::Active));

        return $this->saved($project, $project->status === ProjectStatus::Draft ? 'board::projects.saved_draft' : 'board::projects.created');
    }

    public function show(string $project, TicketList $tickets): View
    {
        $model = $this->find($project);
        $model->load(['client', 'stage', 'manager', 'queue', 'members.account', 'milestones', 'notes.author']);

        return view('board::projects.show', ['project' => $model, 'tickets' => $tickets->ofProject($model)]);
    }

    public function edit(string $project): View
    {
        return $this->form($this->find($project));
    }

    public function update(ProjectRequest $request, string $project, SaveProject $save): RedirectResponse
    {
        $model = $this->find($project);

        return $this->saved($save->save($this->context->organization(), $request->toProjectData($model->status), $model), 'board::projects.updated');
    }

    /**
     * Projekt organizacji kontekstu po tokenie; spoza niej — 404.
     */
    public function find(string $token): Project
    {
        return $this->projects->findByToken($this->context->organization(), $token) ?? throw new NotFoundHttpException();
    }

    private function form(Project $project): View
    {
        $organization = $this->context->organization();
        $project->loadMissing(['client', 'members']);

        return view('board::projects.form', [
            'project' => $project,
            'clients' => $this->clients->in($organization),
            'stages' => ProjectStage::query()->where(ColumnNames::IS_ACTIVE, true)->orderBy(ColumnNames::SORT_ORDER)->get(),
            'team' => $this->team->of($organization),
            'queues' => $this->queues->in($organization),
        ]);
    }

    private function saved(Project $project, string $message): RedirectResponse
    {
        return redirect()->route($this->context->route('projects.show'), $project->token)->with(StatusMessage::KEY, text($message));
    }
}
