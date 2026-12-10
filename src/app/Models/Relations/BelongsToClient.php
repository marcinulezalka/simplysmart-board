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
use Simplysmart\Polygon\Models\Contractor;

/**
 * Klient rekordu — kontrahent polygonu (kolumna `contractor_id`).
 */
trait BelongsToClient
{
    /**
     * @return BelongsTo<Contractor, $this>
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Contractor::class, Contractor::FOREIGN_KEY);
    }
}
