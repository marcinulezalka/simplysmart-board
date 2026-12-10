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

namespace Simplysmart\Board\Queries;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Simplysmart\Board\Enums\ProjectStatus;
use Simplysmart\Board\Models\Project;
use Simplysmart\Polygon\Database\ColumnNames;
use Simplysmart\Polygon\Models\Contractor;
use Simplysmart\Polygon\Models\Organization;

/**
 * Odczyt projektów organizacji: lista z filtrem stanu i klienta (z klientem, etapem, opiekunem i zespołem), projekt po
 * tokenie i liczba projektów klientów.
 */
final readonly class ProjectList
{
    /**
     * Projekty organizacji od najbliższego terminu (bez terminu na końcu), potem po nazwie.
     *
     * @return Collection<int, Project>
     */
    public function in(Organization $organization, ?ProjectStatus $status = null, ?int $clientId = null): Collection
    {
        $query = $this->query($organization)->with(['client', 'stage', 'manager', 'members.account']);

        if ($status !== null) {
            $query->where(ColumnNames::STATUS, $status->value);
        }

        if ($clientId !== null) {
            $query->where(Contractor::FOREIGN_KEY, $clientId);
        }

        $query->orderByRaw(Project::DUE_ON . ' is null')->orderBy(Project::DUE_ON)->orderBy(ColumnNames::NAME);

        return $query->get();
    }

    public function findByToken(Organization $organization, string $token): ?Project
    {
        return $this->query($organization)->where(ColumnNames::TOKEN, $token)->first();
    }

    /**
     * Liczba projektów każdego klienta organizacji (id kontrahenta => liczba).
     *
     * @param list<int> $clientIds
     * @return array<int, int>
     */
    public function countsByClient(Organization $organization, array $clientIds): array
    {
        if ($clientIds === []) {
            return [];
        }

        /** @var array<int, int> $counts */
        $counts = $this->query($organization)
            ->whereIn(Contractor::FOREIGN_KEY, $clientIds)
            ->selectRaw(Contractor::FOREIGN_KEY . ', count(*) as aggregate')
            ->groupBy(Contractor::FOREIGN_KEY)
            ->pluck('aggregate', Contractor::FOREIGN_KEY)
            ->map(static fn(mixed $count): int => is_numeric($count) ? (int) $count : 0)
            ->all();

        return $counts;
    }

    /**
     * @return Builder<Project>
     */
    private function query(Organization $organization): Builder
    {
        return Project::query()->where(Organization::FOREIGN_KEY, $organization->id);
    }
}
