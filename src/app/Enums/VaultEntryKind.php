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
 * Rodzaj wpisu sejfu (kolumna `kind` tabeli `board_vault_entries`). Etykiety: `board::enums.vault_entry_kind.*`.
 */
enum VaultEntryKind: string
{
    case Ftp = 'ftp';
    case Ssh = 'ssh';
    case Panel = 'panel';
    case Database = 'database';
    case Other = 'other';

    public function label(): string
    {
        return text('board::enums.vault_entry_kind.' . $this->value);
    }
}
