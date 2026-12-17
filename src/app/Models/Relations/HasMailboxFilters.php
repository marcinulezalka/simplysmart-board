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

namespace Simplysmart\Board\Models\Relations;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Simplysmart\Board\Models\Mailbox;
use Simplysmart\Board\Models\MailboxFilter;

/**
 * Reguły filtra skrzynki.
 */
trait HasMailboxFilters
{
    /**
     * @return HasMany<MailboxFilter, $this>
     */
    public function filters(): HasMany
    {
        return $this->hasMany(MailboxFilter::class, Mailbox::FOREIGN_KEY);
    }
}
