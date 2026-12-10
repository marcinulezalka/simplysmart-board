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
use Simplysmart\Board\Models\Ticket;
use Simplysmart\Board\Models\TicketMessage;

/**
 * Wątek zgłoszenia.
 */
trait HasTicketMessages
{
    /**
     * @return HasMany<TicketMessage, $this>
     */
    public function messages(): HasMany
    {
        return $this->hasMany(TicketMessage::class, Ticket::FOREIGN_KEY);
    }
}
