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

use Illuminate\Database\Eloquent\Collection;
use Simplysmart\Board\Models\BoardAccount;
use Simplysmart\Polygon\Models\Organization;

/**
 * Konta strefy `board` należące do organizacji — opiekunowie i zespół projektów do wyboru w formularzach.
 */
final readonly class TeamAccounts
{
    /**
     * @return Collection<int, BoardAccount>
     */
    public function of(Organization $organization): Collection
    {
        $query = BoardAccount::query();
        $query->whereHas('organizations', static fn($organizations) => $organizations->whereKey($organization->id))->orderBy('name');

        return $query->get();
    }

    /**
     * Czy konto należy do organizacji.
     */
    public function includes(Organization $organization, int $accountId): bool
    {
        return BoardAccount::query()->whereKey($accountId)->whereHas('organizations', static fn($query) => $query->whereKey($organization->id))->exists();
    }
}
