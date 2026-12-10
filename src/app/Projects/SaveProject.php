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

use Illuminate\Database\ConnectionInterface;
use Simplysmart\Board\Models\Project;
use Simplysmart\Board\Models\ProjectMember;
use Simplysmart\Board\Models\ProjectStage;
use Simplysmart\Board\Models\TicketQueue;
use Simplysmart\Polygon\Database\ColumnNames;
use Simplysmart\Polygon\Models\Contractor;
use Simplysmart\Polygon\Models\Organization;

/**
 * Zakłada albo zmienia projekt organizacji w jednej transakcji: kod wielkimi literami, unikalny w organizacji (także
 * wśród usuniętych), zespół zastępowany listą z formularza (opiekun zawsze w zespole).
 */
final readonly class SaveProject
{
    public function __construct(
        private ConnectionInterface $db,
    ) {}

    /**
     * @throws ProjectRejected Gdy kod ma już inny projekt organizacji.
     */
    public function save(Organization $organization, ProjectData $data, ?Project $project = null): Project
    {
        $code = mb_strtoupper(trim($data->code));

        if ($this->codeTaken($organization, $code, $project)) {
            throw new ProjectRejected(Project::CODE, text('board::projects.code_taken'));
        }

        return $this->db->transaction(function () use ($organization, $data, $code, $project): Project {
            $project ??= new Project();
            $project->forceFill([
                Organization::FOREIGN_KEY => $organization->id,
                ColumnNames::NAME => trim($data->name),
                Project::CODE => $code,
                ColumnNames::STATUS => $data->status,
                Contractor::FOREIGN_KEY => $data->clientId,
                ProjectStage::FOREIGN_KEY => $data->stageId,
                Project::MANAGER_ID => $data->managerId,
                TicketQueue::FOREIGN_KEY => $data->queueId,
                Project::STARTS_ON => $data->startsOn,
                Project::DUE_ON => $data->dueOn,
                Project::BUDGET => $data->budget,
                Project::HOURLY_RATE => $data->hourlyRate,
                Project::DESCRIPTION => $data->description,
            ])->save();

            $this->syncMembers($project, array_values(array_unique([...$data->memberIds, ...($data->managerId === null ? [] : [$data->managerId])])));

            return $project;
        });
    }

    /**
     * @param list<int> $accountIds
     */
    private function syncMembers(Project $project, array $accountIds): void
    {
        $project->members()->whereNotIn(ProjectMember::ACCOUNT_ID, $accountIds)->delete();
        $existing = $project->members()->pluck(ProjectMember::ACCOUNT_ID)->map(static fn(mixed $id): int => is_numeric($id) ? (int) $id : 0)->all();

        foreach (array_diff($accountIds, $existing) as $accountId) {
            $project->members()->make()->forceFill([ProjectMember::ACCOUNT_ID => $accountId])->save();
        }
    }

    private function codeTaken(Organization $organization, string $code, ?Project $project): bool
    {
        $query = Project::withTrashed()->where(Organization::FOREIGN_KEY, $organization->id)->where(Project::CODE, $code);

        if ($project !== null && $project->exists) {
            $query->whereKeyNot($project->id);
        }

        return $query->exists();
    }
}
