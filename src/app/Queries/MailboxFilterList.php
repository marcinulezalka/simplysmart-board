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
use Simplysmart\Board\Models\Mailbox;
use Simplysmart\Board\Models\MailboxFilter;
use Simplysmart\Polygon\Database\ColumnNames;

/**
 * Odczyt reguł filtra skrzynki: lista (kolejność dodania) i reguła po id w skrzynce.
 */
final readonly class MailboxFilterList
{
    /**
     * @return Collection<int, MailboxFilter>
     */
    public function of(Mailbox $mailbox): Collection
    {
        $query = $this->query($mailbox);
        $query->orderBy(ColumnNames::ID);

        return $query->get();
    }

    public function find(Mailbox $mailbox, int $id): ?MailboxFilter
    {
        return $this->query($mailbox)->whereKey($id)->first();
    }

    /**
     * @return Builder<MailboxFilter>
     */
    private function query(Mailbox $mailbox): Builder
    {
        return MailboxFilter::query()->where(Mailbox::FOREIGN_KEY, $mailbox->id);
    }
}
