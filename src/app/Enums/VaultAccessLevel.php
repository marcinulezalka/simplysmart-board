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

namespace Simplysmart\Board\Enums;

/**
 * Poziom dostępu osoby do wpisu sejfu (kolumna `level` tabeli `board_vault_grants`): podgląd albo edycja.
 * Etykiety: `board::enums.vault_access_level.*`.
 */
enum VaultAccessLevel: string
{
    case View = 'view';
    case Edit = 'edit';

    public function label(): string
    {
        return text('board::enums.vault_access_level.' . $this->value);
    }
}
