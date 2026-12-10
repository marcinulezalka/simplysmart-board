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

namespace Simplysmart\Board\Vault;

use Illuminate\Database\Eloquent\Builder;
use Simplysmart\Board\Enums\BoardPermission;
use Simplysmart\Board\Enums\VaultAccessLevel;
use Simplysmart\Board\Models\BoardAccount;
use Simplysmart\Board\Models\Project;
use Simplysmart\Board\Models\ProjectMember;
use Simplysmart\Board\Models\VaultEntry;
use Simplysmart\Board\Models\VaultGrant;
use Simplysmart\Polygon\Models\Organization;

/**
 * Kto widzi i zmienia wpis sejfu: `vault.manage` — wszystkie wpisy organizacji; `vault.view` — wpisy projektów, w których
 * konto jest w zespole, i wpisy z dostępem osoby (`board_vault_grants`); zmiana — `vault.manage` albo dostęp „edycja”.
 */
final readonly class VaultAccessPolicy
{
    /**
     * Wpisy organizacji widoczne dla konta (z projektem i klientem), od projektu.
     *
     * @return Builder<VaultEntry>
     */
    public function visible(Organization $organization, BoardAccount $account): Builder
    {
        $query = VaultEntry::query();
        $query->where(Organization::FOREIGN_KEY, $organization->id);

        if (! $account->can(BoardPermission::VaultManage->value)) {
            $accountId = $account->getKey();
            $query->where(static function (Builder $visible) use ($accountId): void {
                $visible->whereIn(Project::FOREIGN_KEY, ProjectMember::query()->select(Project::FOREIGN_KEY)->where(ProjectMember::ACCOUNT_ID, $accountId));
                $visible->orWhereHas('grants', static fn(Builder $grant) => $grant->where(VaultGrant::ACCOUNT_ID, $accountId));
            });
        }

        return $query;
    }

    public function canSee(Organization $organization, BoardAccount $account, VaultEntry $entry): bool
    {
        return $this->visible($organization, $account)->whereKey($entry->id)->exists();
    }

    public function canEdit(BoardAccount $account, VaultEntry $entry): bool
    {
        if ($account->can(BoardPermission::VaultManage->value)) {
            return true;
        }

        return $entry->grants()->where(VaultGrant::ACCOUNT_ID, $account->getKey())->where(VaultGrant::LEVEL, VaultAccessLevel::Edit->value)->exists();
    }
}
