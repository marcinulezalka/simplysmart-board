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
use Simplysmart\Board\Models\InboxEntry;
use Simplysmart\Board\Models\Ticket;
use Simplysmart\Polygon\Models\Organization;

/**
 * Odczyt dziennika Inbox organizacji: lista (najnowsze pierwsze) i wpis po id.
 */
final readonly class InboxList
{
    /**
     * @return Collection<int, InboxEntry>
     */
    public function in(Organization $organization): Collection
    {
        $query = $this->query($organization)->with(['mailbox', 'ticket']);
        $query->orderByDesc(InboxEntry::NUMBER);

        return $query->get();
    }

    public function find(Organization $organization, int $id): ?InboxEntry
    {
        return $this->query($organization)->whereKey($id)->first();
    }

    /**
     * Liczba wpisów bez zgłoszenia (czekają na ręczną decyzję) — licznik paska bocznego.
     */
    public function pendingCount(Organization $organization): int
    {
        return $this->query($organization)->whereNull(Ticket::FOREIGN_KEY)->count();
    }

    /**
     * @return Builder<InboxEntry>
     */
    private function query(Organization $organization): Builder
    {
        return InboxEntry::query()->where(Organization::FOREIGN_KEY, $organization->id);
    }
}
