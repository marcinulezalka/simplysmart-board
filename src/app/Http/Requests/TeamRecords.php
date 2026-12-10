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

namespace Simplysmart\Board\Http\Requests;

use Simplysmart\Board\Models\Project;
use Simplysmart\Board\Models\TicketQueue;
use Simplysmart\Board\Queries\ProjectList;
use Simplysmart\Board\Queries\QueueList;
use Simplysmart\Board\Queries\TeamAccounts;
use Simplysmart\Board\Support\BoardContext;
use Simplysmart\Polygon\Models\Organization;
use Simplysmart\Polygon\Queries\Contractors\ContractorSearch;

/**
 * Rekordy organizacji bieżącego konta wskazane w formularzu tokenem albo id: klient, projekt, kolejka i osoby zespołu.
 * Wynik `null` — puste pole, `false` — token spoza organizacji (błąd pola).
 */
final readonly class TeamRecords
{
    public function __construct(
        private BoardContext $context,
        private ContractorSearch $clients,
        private ProjectList $projects,
        private QueueList $queues,
        private TeamAccounts $team,
    ) {}

    public function organization(): Organization
    {
        return $this->context->organization();
    }

    public function clientId(?string $token): int|false|null
    {
        if ($token === null) {
            return null;
        }

        return $this->clients->findByToken($this->organization(), $token)->id ?? false;
    }

    public function project(?string $token): Project|false|null
    {
        return $token === null ? null : ($this->projects->findByToken($this->organization(), $token) ?? false);
    }

    public function queue(?string $token): TicketQueue|false|null
    {
        return $token === null ? null : ($this->queues->findByToken($this->organization(), $token) ?? false);
    }

    /**
     * Każde z kont (puste pomijane) należy do zespołu organizacji.
     *
     * @param array<int|null> $accountIds
     */
    public function inTeam(array $accountIds): bool
    {
        foreach (array_filter($accountIds) as $accountId) {
            if (! $this->team->includes($this->organization(), $accountId)) {
                return false;
            }
        }

        return true;
    }
}
