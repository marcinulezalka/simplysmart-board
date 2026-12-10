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

namespace Simplysmart\Board\Http\Requests\Concerns;

use Simplysmart\Board\Models\Project;
use Simplysmart\Board\Queries\ProjectList;
use Simplysmart\Board\Queries\TeamAccounts;
use Simplysmart\Board\Support\BoardContext;
use Simplysmart\Polygon\Http\RequestInput;
use Simplysmart\Polygon\Queries\Contractors\ContractorSearch;

/**
 * Rekordy formularza wskazane tokenem albo id, sprawdzane w organizacji kontekstu: klient (kontrahent polygonu),
 * projekt i konta zespołu. Rekord z innej organizacji to błąd pola, nie cichy zapis.
 */
trait ResolvesTeamRecords
{
    /**
     * Id klienta z tokenu pola: null — puste pole, false — token spoza organizacji.
     */
    protected function clientIdFrom(string $field): int|false|null
    {
        $token = RequestInput::text($this, $field);

        if ($token === null) {
            return null;
        }

        $client = app(ContractorSearch::class)->findByToken($this->context()->organization(), $token);

        return $client === null ? false : $client->id;
    }

    /**
     * Projekt z tokenu pola: null — puste pole, false — token spoza organizacji.
     */
    protected function projectFrom(string $field): Project|false|null
    {
        $token = RequestInput::text($this, $field);

        if ($token === null) {
            return null;
        }

        return app(ProjectList::class)->findByToken($this->context()->organization(), $token) ?? false;
    }

    /**
     * Każde z kont należy do zespołu organizacji.
     *
     * @param list<int> $accountIds
     */
    protected function inTeam(array $accountIds): bool
    {
        $team = app(TeamAccounts::class);
        $organization = $this->context()->organization();

        foreach (array_filter($accountIds) as $accountId) {
            if (! $team->includes($organization, $accountId)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Id z pola liczbowego; puste pole — null.
     */
    protected function optionalId(string $field): ?int
    {
        return $this->filled($field) ? $this->integer($field) : null;
    }

    protected function context(): BoardContext
    {
        return app(BoardContext::class);
    }
}
