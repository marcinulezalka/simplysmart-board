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

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Simplysmart\Board\Models\TicketQueue;

/**
 * Kolejka zgłoszeń rekordu (kolumna `queue_id`).
 */
trait BelongsToQueue
{
    /**
     * @return BelongsTo<TicketQueue, $this>
     */
    public function queue(): BelongsTo
    {
        return $this->belongsTo(TicketQueue::class, TicketQueue::FOREIGN_KEY);
    }
}
