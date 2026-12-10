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
use Simplysmart\Board\Models\BoardAccount;

/**
 * Osoba przypisana do rekordu (kolumna `assignee_id`, konto strefy).
 */
trait BelongsToAssignee
{
    /**
     * @return BelongsTo<BoardAccount, $this>
     */
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(BoardAccount::class, 'assignee_id');
    }
}
