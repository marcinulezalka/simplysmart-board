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
use Simplysmart\Board\Models\TicketQueue;
use Simplysmart\Polygon\Database\ColumnNames;
use Simplysmart\Polygon\Models\Organization;

/**
 * Odczyt kolejek zgłoszeń organizacji: aktywne do formularzy, wszystkie do ustawień i kolejka po tokenie.
 */
final readonly class QueueList
{
    /**
     * @return Collection<int, TicketQueue>
     */
    public function in(Organization $organization): Collection
    {
        $query = $this->query($organization);
        $query->where(ColumnNames::IS_ACTIVE, true)->orderBy(ColumnNames::NAME);

        return $query->get();
    }

    /**
     * @return Collection<int, TicketQueue>
     */
    public function all(Organization $organization): Collection
    {
        $query = $this->query($organization);
        $query->orderByDesc(ColumnNames::IS_ACTIVE)->orderBy(ColumnNames::NAME);

        return $query->get();
    }

    public function findByToken(Organization $organization, string $token): ?TicketQueue
    {
        return $this->query($organization)->where(ColumnNames::TOKEN, $token)->first();
    }

    /**
     * @return Builder<TicketQueue>
     */
    private function query(Organization $organization): Builder
    {
        return TicketQueue::query()->where(Organization::FOREIGN_KEY, $organization->id);
    }
}
