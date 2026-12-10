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
use Illuminate\Database\Eloquent\Model;
use Simplysmart\Polygon\Models\Contractor;

/**
 * Liczba rekordów zapytania na klienta (kolumna `contractor_id`) — wspólne dla projektów i zgłoszeń listy klientów.
 */
final class ClientCounts
{
    /**
     * @template TModel of Model
     *
     * @param Builder<TModel> $query
     * @param list<int> $clientIds
     * @return array<int, int> Id kontrahenta => liczba.
     */
    public static function of(Builder $query, array $clientIds): array
    {
        if ($clientIds === []) {
            return [];
        }

        /** @var array<int, int> $counts */
        $counts = $query->whereIn(Contractor::FOREIGN_KEY, $clientIds)
            ->selectRaw(Contractor::FOREIGN_KEY . ', count(*) as aggregate')
            ->groupBy(Contractor::FOREIGN_KEY)
            ->pluck('aggregate', Contractor::FOREIGN_KEY)
            ->map(static fn(mixed $count): int => is_numeric($count) ? (int) $count : 0)
            ->all();

        return $counts;
    }
}
