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
 * Konto strefy rekordu (kolumna `account_id`).
 */
trait BelongsToAccount
{
    /**
     * @return BelongsTo<BoardAccount, $this>
     */
    public function account(): BelongsTo
    {
        return $this->belongsTo(BoardAccount::class, 'account_id');
    }
}
